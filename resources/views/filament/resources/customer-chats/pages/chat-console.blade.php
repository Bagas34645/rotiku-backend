@php
    $customers = $this->customers();
    $activeCustomer = $this->activeCustomer();
    $messages = $this->threadMessages();
@endphp

<x-filament-panels::page>
    {{-- Konsol dua kolom ala WhatsApp Web. Tinggi dihitung langsung dari
         viewport (bukan lewat rantai h-full/persentase Filament, yang di
         layout ini tidak pernah jadi definite karena leluhurnya pakai
         min-height, bukan height) dan margin negatif dipakai untuk
         "membatalkan" padding bawaan halaman Filament (py-8 di
         .fi-page-header-main-ctn, px di .fi-main) supaya konsol nempel
         penuh tanpa jarak ke background di sekitarnya. --}}
    <div
        class="-mx-4 -mt-8 -mb-8 flex h-[calc(100dvh-4rem)] overflow-hidden bg-white md:-mx-6 lg:-mx-8 dark:bg-gray-900"
    >
        {{-- Kolom kiri: daftar percakapan --}}
        <div
            @class([
                'w-full shrink-0 flex-col border-r border-gray-200 sm:flex sm:w-[360px] dark:border-white/10',
                'hidden' => $customerId,
                'flex' => ! $customerId,
            ])
        >
            <div class="shrink-0 border-b border-gray-200 px-4 py-3 dark:border-white/10">
                <h2 class="text-base font-semibold text-gray-950 dark:text-white">
                    Chat Pelanggan
                </h2>

                <div class="relative mt-2">
                    <input
                        wire:model.live.debounce.300ms="search"
                        type="text"
                        placeholder="Cari nama atau email..."
                        class="fi-input block w-full rounded-full border-none bg-gray-100 px-4 py-2 text-sm text-gray-950 shadow-none ring-0 placeholder:text-gray-400 focus:ring-2 focus:ring-primary-500 dark:bg-white/5 dark:text-white"
                    />
                </div>
            </div>

            <div wire:poll.10s="$refresh" class="min-h-0 flex-1 overflow-y-auto">
                @forelse ($customers as $c)
                    @php
                        $lastAt = $c->chat_messages_max_created_at
                            ? \Illuminate\Support\Carbon::parse($c->chat_messages_max_created_at)
                            : null;
                    @endphp

                    <button
                        type="button"
                        wire:click="selectCustomer({{ $c->id }})"
                        wire:key="customer-{{ $c->id }}"
                        @class([
                            'flex w-full items-center gap-3 border-b border-gray-100 px-4 py-3 text-left transition hover:bg-gray-50 dark:border-white/5 dark:hover:bg-white/5',
                            'bg-gray-100 dark:bg-white/10' => $customerId === $c->id,
                        ])
                    >
                        <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-primary-100 text-sm font-semibold text-primary-700 dark:bg-primary-500/20 dark:text-primary-300">
                            {{ $this->initials($c->name) }}
                        </div>

                        <div class="min-w-0 flex-1">
                            <div class="flex items-center justify-between gap-2">
                                <p
                                    @class([
                                        'truncate text-sm text-gray-950 dark:text-white',
                                        'font-semibold' => $c->unread_count > 0,
                                    ])
                                >
                                    {{ $c->name }}
                                </p>

                                @if ($lastAt)
                                    <span class="shrink-0 text-[11px] text-gray-400">
                                        {{ $lastAt->diffForHumans(short: true) }}
                                    </span>
                                @endif
                            </div>

                            <div class="flex items-center justify-between gap-2">
                                <p class="truncate text-xs text-gray-500 dark:text-gray-400">
                                    {{ $c->latestChatMessage?->body ?? 'Belum ada pesan' }}
                                </p>

                                @if ($c->unread_count > 0)
                                    <span class="flex h-5 min-w-5 shrink-0 items-center justify-center rounded-full bg-primary-600 px-1.5 text-[11px] font-semibold text-white">
                                        {{ $c->unread_count }}
                                    </span>
                                @endif
                            </div>
                        </div>
                    </button>
                @empty
                    <p class="p-4 text-center text-sm text-gray-500 dark:text-gray-400">
                        Tidak ada pelanggan ditemukan.
                    </p>
                @endforelse
            </div>
        </div>

        {{-- Kolom kanan: thread aktif --}}
        <div
            @class([
                'flex-1 flex-col sm:flex',
                'flex' => $customerId,
                'hidden' => ! $customerId,
            ])
        >
            @if ($activeCustomer)
                {{-- App bar --}}
                <div class="flex shrink-0 items-center gap-3 bg-primary-600 px-4 py-3 text-white dark:bg-primary-700">
                    <button
                        type="button"
                        wire:click="closeThread"
                        class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full transition hover:bg-white/15 active:bg-white/25 sm:hidden"
                        title="Kembali ke daftar percakapan"
                    >
                        <x-heroicon-o-chevron-left class="h-5 w-5" />
                    </button>

                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-white/20 text-sm font-semibold text-white ring-1 ring-inset ring-white/30">
                        {{ $this->initials($activeCustomer->name) }}
                    </div>

                    <div class="min-w-0 flex-1">
                        <p class="truncate text-sm font-semibold text-white">
                            {{ $activeCustomer->name }}
                        </p>
                        <p class="truncate text-xs text-white/75">
                            {{ $activeCustomer->email }}
                        </p>
                    </div>
                </div>

                {{-- Messages (tinted "wallpaper" background, like a phone chat screen) --}}
                <div
                    wire:poll.15s="$refresh"
                    class="flex min-h-0 flex-1 flex-col overflow-y-auto bg-[#EFEAE2] px-3 py-4 sm:px-5 dark:bg-gray-950/60"
                >
                    @forelse ($messages as $index => $message)
                        @php
                            $previous = $index > 0 ? $messages[$index - 1] : null;
                            $isGrouped = $previous
                                && $previous->is_from_admin === $message->is_from_admin
                                && $previous->created_at->diffInMinutes($message->created_at) < 5;
                            $isNewDay = ! $previous || ! $previous->created_at->isSameDay($message->created_at);
                        @endphp

                        @if ($isNewDay)
                            <div class="my-3 flex items-center justify-center first:mt-0">
                                <span class="rounded-full bg-black/5 px-3 py-1 text-[11px] font-medium text-gray-600 dark:bg-white/10 dark:text-gray-300">
                                    {{ $message->created_at->isToday() ? 'Hari ini' : $message->created_at->translatedFormat('d M Y') }}
                                </span>
                            </div>
                        @endif

                        <div class="flex items-end gap-2 {{ $message->is_from_admin ? 'flex-row-reverse' : '' }} {{ $isGrouped ? 'mt-0.5' : 'mt-3' }}">
                            <div
                                @class([
                                    'flex h-6 w-6 shrink-0 items-center justify-center rounded-full text-[9px] font-semibold',
                                    'bg-primary-600 text-white' => $message->is_from_admin,
                                    'bg-white text-gray-600 shadow-sm dark:bg-gray-800 dark:text-gray-300' => ! $message->is_from_admin,
                                    'invisible' => $isGrouped,
                                ])
                            >
                                {{ $this->initials($message->is_from_admin ? ($message->sender->name ?? 'Admin') : $activeCustomer->name) }}
                            </div>

                            <div
                                @class([
                                    'max-w-[78%] rounded-[18px] px-3.5 py-2 shadow-sm sm:max-w-[65%]',
                                    'rounded-br-md bg-primary-600 text-white' => $message->is_from_admin,
                                    'rounded-bl-md bg-white text-gray-950 dark:bg-gray-800 dark:text-white dark:ring-1 dark:ring-white/5' => ! $message->is_from_admin,
                                ])
                            >
                                <p class="text-sm leading-relaxed whitespace-pre-line">{{ $message->body }}</p>
                                <p
                                    @class([
                                        'mt-1 text-right text-[10px]',
                                        'text-white/70' => $message->is_from_admin,
                                        'text-gray-400' => ! $message->is_from_admin,
                                    ])
                                >
                                    {{ $message->created_at->format('H:i') }}
                                </p>
                            </div>
                        </div>
                    @empty
                        <div class="m-auto flex flex-col items-center gap-2 px-4 text-center">
                            <div class="flex h-14 w-14 items-center justify-center rounded-full bg-white text-gray-400 shadow-sm dark:bg-gray-800 dark:text-gray-500">
                                <x-heroicon-o-chat-bubble-left-right class="h-7 w-7" />
                            </div>
                            <p class="text-sm text-gray-500 dark:text-gray-400">
                                Belum ada percakapan dengan {{ $activeCustomer->name }}.
                            </p>
                        </div>
                    @endforelse
                </div>

                {{-- Composer --}}
                <div class="shrink-0 bg-white p-3 dark:bg-gray-900">
                    <form wire:submit="send" class="flex items-end gap-2">
                        <textarea
                            x-data
                            x-on:input="$el.style.height = 'auto'; $el.style.height = Math.min($el.scrollHeight, 120) + 'px'"
                            wire:model="body"
                            rows="1"
                            placeholder="Tulis balasan untuk {{ $activeCustomer->name }}..."
                            class="fi-input block max-h-[120px] flex-1 resize-none rounded-3xl border-none bg-gray-100 px-4 py-2.5 text-sm text-gray-950 shadow-none ring-0 placeholder:text-gray-400 focus:ring-2 focus:ring-primary-500 dark:bg-white/5 dark:text-white"
                        ></textarea>

                        <button
                            type="submit"
                            wire:loading.attr="disabled"
                            wire:target="send"
                            class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-primary-600 text-white shadow-sm transition hover:bg-primary-500 active:bg-primary-700 disabled:opacity-60"
                            title="Kirim"
                        >
                            <x-heroicon-s-paper-airplane class="h-5 w-5" wire:loading.remove wire:target="send" />
                            <svg wire:loading wire:target="send" class="h-5 w-5 animate-spin" viewBox="0 0 24 24" fill="none">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" />
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z" />
                            </svg>
                        </button>
                    </form>
                    @error('body')
                        <p class="fi-fo-field-wrp-error-message mt-1 px-2 text-sm text-danger-600 dark:text-danger-400">
                            {{ $message }}
                        </p>
                    @enderror
                </div>
            @else
                {{-- Empty state — belum ada percakapan yang dipilih --}}
                <div class="m-auto flex flex-col items-center gap-3 px-4 text-center">
                    <div class="flex h-20 w-20 items-center justify-center rounded-full bg-gray-100 text-gray-400 dark:bg-white/5 dark:text-gray-500">
                        <x-heroicon-o-chat-bubble-left-right class="h-10 w-10" />
                    </div>
                    <p class="text-sm text-gray-500 dark:text-gray-400">
                        Pilih percakapan di sebelah kiri untuk mulai membalas.
                    </p>
                </div>
            @endif
        </div>
    </div>
</x-filament-panels::page>
