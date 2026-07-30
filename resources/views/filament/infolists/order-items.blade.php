<div class="overflow-x-auto rounded-lg border border-gray-200 dark:border-white/10">
    <table class="w-full text-sm">
        <thead class="bg-gray-50 dark:bg-white/5">
            <tr>
                <th class="px-3 py-2 text-start font-medium">Produk</th>
                <th class="px-3 py-2 text-end font-medium">Qty</th>
                <th class="px-3 py-2 text-end font-medium">Harga</th>
                <th class="px-3 py-2 text-end font-medium">Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($record->items as $item)
                <tr class="border-t border-gray-200 dark:border-white/10">
                    <td class="px-3 py-2">{{ $item->product->name }}</td>
                    <td class="px-3 py-2 text-end">{{ $item->quantity }}</td>
                    <td class="px-3 py-2 text-end">Rp{{ number_format($item->price, 0, ',', '.') }}</td>
                    <td class="px-3 py-2 text-end">Rp{{ number_format($item->subtotal, 0, ',', '.') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
