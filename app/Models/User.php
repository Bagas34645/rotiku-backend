<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use App\Enums\UserRole;
use Database\Factories\UserFactory;
use Filament\Models\Contracts\FilamentUser;
use Filament\Panel;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

#[Fillable(['name', 'email', 'password', 'phone', 'address', 'role'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable implements FilamentUser
{
    /** @use HasFactory<UserFactory> */
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * Only users with the "admin" role may access the Filament panel.
     */
    public function canAccessPanel(Panel $panel): bool
    {
        return $this->role === UserRole::Admin;
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'role' => UserRole::class,
        ];
    }

    /**
     * @return HasMany<Order, $this>
     */
    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    /**
     * Thread chat milik pelanggan ini (dilihat dari sisi pelanggan sebagai
     * pemilik thread — `customer_id`, bukan siapa yang menulis pesannya).
     *
     * @return HasMany<Message, $this>
     */
    public function chatMessages(): HasMany
    {
        return $this->hasMany(Message::class, 'customer_id');
    }

    /**
     * Pesan paling baru di thread chat pelanggan ini — dipakai untuk pratinjau
     * "pesan terakhir" di daftar percakapan admin tanpa perlu N+1 query.
     *
     * @return HasOne<Message, $this>
     */
    public function latestChatMessage(): HasOne
    {
        return $this->hasOne(Message::class, 'customer_id')->latestOfMany();
    }

    /**
     * Otorisasi channel realtime `chat.{customerId}` (routes/channels.php)
     * — dipisah jadi method sendiri supaya bisa di-unit-test langsung tanpa
     * lewat broadcaster HTTP auth endpoint (driver "null" yang dipakai di
     * environment testing tidak benar-benar menjalankan closure otorisasi).
     */
    public function canAccessCustomerChat(int $customerId): bool
    {
        return $this->role === UserRole::Admin || $this->id === $customerId;
    }
}
