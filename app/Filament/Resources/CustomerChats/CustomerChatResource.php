<?php

namespace App\Filament\Resources\CustomerChats;

use App\Enums\UserRole;
use App\Filament\Resources\CustomerChats\Pages\ChatConsole;
use App\Models\User;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Support\Icons\Heroicon;
use Illuminate\Database\Eloquent\Builder;

/**
 * Bukan CRUD biasa — "record" di sini adalah pelanggan (User role
 * pelanggan). Satu-satunya halaman resource ini adalah [ChatConsole],
 * konsol dua kolom ala WhatsApp Web (daftar percakapan + thread aktif
 * dalam satu komponen). Admin membalas pelanggan dari sini; pelanggan
 * mengirim pesan lewat `POST /api/chat/messages` di aplikasi mobile —
 * kedua sisi berbagi thread yang sama lewat `customer_id`.
 */
class CustomerChatResource extends Resource
{
    protected static ?string $model = User::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedChatBubbleLeftRight;

    protected static ?string $navigationLabel = 'Chat Pelanggan';

    protected static ?string $modelLabel = 'percakapan';

    protected static ?string $pluralModelLabel = 'percakapan';

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->where('role', UserRole::Pelanggan)
            ->withMax('chatMessages', 'created_at')
            ->withCount(['chatMessages as unread_count' => function (Builder $query) {
                $query->where('is_from_admin', false)->whereNull('read_at');
            }])
            ->with('latestChatMessage');
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ChatConsole::route('/'),
        ];
    }
}
