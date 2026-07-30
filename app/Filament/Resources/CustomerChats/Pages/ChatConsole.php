<?php

namespace App\Filament\Resources\CustomerChats\Pages;

use App\Events\MessageSent;
use App\Filament\Resources\CustomerChats\CustomerChatResource;
use App\Models\Message;
use App\Models\User;
use Filament\Resources\Pages\Page;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Collection;
use Livewire\Attributes\Url;

/**
 * Konsol chat dua kolom ala WhatsApp Web — daftar percakapan (kiri) dan
 * thread aktif (kanan) tampil bersamaan dalam SATU komponen Livewire.
 * Ganti pelanggan aktif cukup lewat [selectCustomer] (set properti +
 * re-render), TANPA navigasi/reload halaman, supaya kolom kiri tidak perlu
 * dimuat ulang setiap pindah percakapan.
 *
 * Menggantikan pasangan halaman lama (ListCustomerChats + ChatThread) yang
 * memisah daftar dan thread jadi dua route/halaman berbeda.
 */
class ChatConsole extends Page
{
    protected static string $resource = CustomerChatResource::class;

    protected string $view = 'filament.resources.customer-chats.pages.chat-console';

    #[Url(as: 'customer')]
    public ?int $customerId = null;

    public string $search = '';

    public string $body = '';

    public function mount(): void
    {
        $this->markCustomerMessagesRead();
    }

    /**
     * @return array<string, string>
     */
    public function getListeners(): array
    {
        if (! $this->customerId) {
            return [];
        }

        return [
            "echo-private:chat.{$this->customerId},.message.sent" => '$refresh',
        ];
    }

    public function getTitle(): string
    {
        return 'Chat Pelanggan';
    }

    /**
     * Menyembunyikan breadcrumb + judul bawaan Filament — diganti UI
     * custom di dalam view supaya halaman terasa seperti WhatsApp Web,
     * bukan halaman admin biasa dengan breadcrumb.
     */
    public function getHeader(): ?View
    {
        return view('filament.resources.customer-chats.pages.blank-header');
    }

    public function selectCustomer(int $customerId): void
    {
        $this->customerId = $customerId;
        $this->body = '';
        $this->markCustomerMessagesRead();
    }

    public function closeThread(): void
    {
        $this->customerId = null;
    }

    /**
     * @return Collection<int, User>
     */
    public function customers(): Collection
    {
        return CustomerChatResource::getEloquentQuery()
            ->when($this->search !== '', fn ($query) => $query->where(
                fn ($query) => $query
                    ->where('name', 'like', "%{$this->search}%")
                    ->orWhere('email', 'like', "%{$this->search}%")
            ))
            ->orderByDesc('chat_messages_max_created_at')
            ->get();
    }

    public function activeCustomer(): ?User
    {
        if (! $this->customerId) {
            return null;
        }

        return CustomerChatResource::getEloquentQuery()->find($this->customerId);
    }

    /**
     * PENTING: jangan diberi nama `messages()` — bentrok dengan method
     * Livewire `HandlesValidation::messages()` (pesan error validasi
     * custom), lihat catatan yang sama di bekas ChatThread.
     *
     * @return Collection<int, Message>
     */
    public function threadMessages(): Collection
    {
        if (! $this->customerId) {
            return new Collection();
        }

        // Pesan dari pelanggan bisa masuk sambil admin sedang membuka
        // thread ini (lewat realtime) — tandai terbaca setiap render
        // supaya badge unread di kolom kiri langsung ikut turun.
        $this->markCustomerMessagesRead();

        return Message::query()
            ->where('customer_id', $this->customerId)
            ->with('sender')
            ->orderBy('created_at')
            ->get();
    }

    public function send(): void
    {
        $this->validate(['body' => ['required', 'string', 'max:2000']]);

        $message = Message::create([
            'customer_id' => $this->customerId,
            'sender_id' => auth()->id(),
            'is_from_admin' => true,
            'body' => $this->body,
        ]);

        event(new MessageSent($message));

        $this->body = '';
    }

    protected function markCustomerMessagesRead(): void
    {
        if (! $this->customerId) {
            return;
        }

        Message::query()
            ->where('customer_id', $this->customerId)
            ->where('is_from_admin', false)
            ->whereNull('read_at')
            ->update(['read_at' => now()]);
    }

    /**
     * Inisial untuk avatar bubble chat (mis. "Budi Santoso" -> "BS").
     */
    public function initials(string $name): string
    {
        $words = array_filter(preg_split('/\s+/', trim($name)) ?: []);
        $initials = collect($words)
            ->take(2)
            ->map(fn (string $word) => mb_strtoupper(mb_substr($word, 0, 1)))
            ->implode('');

        return $initials !== '' ? $initials : '?';
    }
}
