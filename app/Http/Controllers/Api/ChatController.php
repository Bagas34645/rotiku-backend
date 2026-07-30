<?php

namespace App\Http\Controllers\Api;

use App\Events\MessageSent;
use App\Http\Controllers\Controller;
use App\Http\Requests\SendMessageRequest;
use App\Http\Resources\MessageResource;
use App\Models\Message;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class ChatController extends Controller
{
    /**
     * List the authenticated pelanggan's own chat thread with admin, oldest
     * first. Any unread admin replies are marked read as a side effect of
     * opening the thread.
     */
    public function index(Request $request): AnonymousResourceCollection
    {
        $customerId = $request->user()->id;

        Message::query()
            ->where('customer_id', $customerId)
            ->where('is_from_admin', true)
            ->whereNull('read_at')
            ->update(['read_at' => now()]);

        $messages = Message::query()
            ->where('customer_id', $customerId)
            ->with('sender')
            ->orderBy('created_at')
            ->get();

        return MessageResource::collection($messages);
    }

    /**
     * Send a new message from the authenticated pelanggan to admin.
     */
    public function store(SendMessageRequest $request): JsonResponse
    {
        $message = Message::create([
            'customer_id' => $request->user()->id,
            'sender_id' => $request->user()->id,
            'is_from_admin' => false,
            'body' => $request->validated('body'),
        ]);

        event(new MessageSent($message));

        return (new MessageResource($message->load('sender')))
            ->response()
            ->setStatusCode(201);
    }
}
