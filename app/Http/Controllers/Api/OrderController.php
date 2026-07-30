<?php

namespace App\Http\Controllers\Api;

use App\Enums\OrderStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\CreateOrderRequest;
use App\Http\Resources\OrderResource;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class OrderController extends Controller
{
    /**
     * Create a new order for the authenticated pelanggan.
     */
    public function store(CreateOrderRequest $request): JsonResponse
    {
        $items = collect($request->validated('items'));

        $order = DB::transaction(function () use ($request, $items) {
            $products = Product::query()
                ->whereIn('id', $items->pluck('product_id'))
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            $shortages = [];

            foreach ($items as $item) {
                $product = $products->get($item['product_id']);

                if ($product->stock < $item['quantity']) {
                    $shortages[] = "{$product->name} (stok tersisa {$product->stock})";
                }
            }

            if (! empty($shortages)) {
                throw ValidationException::withMessages([
                    'items' => ['Stok tidak cukup untuk produk: '.implode(', ', $shortages).'.'],
                ]);
            }

            $totalPrice = 0;

            $order = Order::create([
                'user_id' => $request->user()->id,
                'total_price' => 0,
                'status' => OrderStatus::Diproses,
                'latitude' => $request->validated('latitude'),
                'longitude' => $request->validated('longitude'),
                'delivery_address' => $request->validated('delivery_address'),
            ]);

            foreach ($items as $item) {
                $product = $products->get($item['product_id']);
                $subtotal = $product->price * $item['quantity'];
                $totalPrice += $subtotal;

                $order->items()->create([
                    'product_id' => $product->id,
                    'quantity' => $item['quantity'],
                    'price' => $product->price,
                    'subtotal' => $subtotal,
                ]);

                $product->decrement('stock', $item['quantity']);
            }

            $order->update(['total_price' => $totalPrice]);

            return $order;
        });

        return (new OrderResource($order->load('items.product')))
            ->response()
            ->setStatusCode(201);
    }

    /**
     * List the authenticated pelanggan's own order history.
     */
    public function riwayat(Request $request): AnonymousResourceCollection
    {
        $orders = Order::query()
            ->where('user_id', $request->user()->id)
            ->with('items.product')
            ->orderByDesc('created_at')
            ->get();

        return OrderResource::collection($orders);
    }
}
