<?php

namespace App\Filament\Resources\Orders;

use App\Enums\OrderStatus;
use App\Filament\Resources\Orders\Pages\ListOrders;
use App\Filament\Resources\Orders\Pages\ViewOrder;
use App\Filament\Resources\Orders\Schemas\OrderInfolist;
use App\Filament\Resources\Orders\Tables\OrdersTable;
use App\Models\Order;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Forms\Components\Select;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;

class OrderResource extends Resource
{
    protected static ?string $model = Order::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedShoppingBag;

    protected static ?string $modelLabel = 'Pesanan';

    protected static ?string $pluralModelLabel = 'Pesanan';

    public static function infolist(Schema $schema): Schema
    {
        return OrderInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return OrdersTable::configure($table);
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
            'index' => ListOrders::route('/'),
            'view' => ViewOrder::route('/{record}'),
        ];
    }

    /**
     * Orders are only ever created by pelanggan through the mobile API.
     */
    public static function canCreate(): bool
    {
        return false;
    }

    /**
     * There is no generic edit form; status is changed via the dedicated
     * "Ubah Status" action instead.
     */
    public static function canEdit(Model $record): bool
    {
        return false;
    }

    /**
     * Orders can never be deleted from the dashboard to preserve order history.
     */
    public static function canDelete(Model $record): bool
    {
        return false;
    }

    public static function canDeleteAny(): bool
    {
        return false;
    }

    /**
     * Shared "Ubah Status" action used by both the table row and the view page.
     */
    public static function updateStatusAction(): Action
    {
        return Action::make('updateStatus')
            ->label('Ubah Status')
            ->icon(Heroicon::OutlinedArrowPath)
            ->color('warning')
            ->schema(fn (Order $record): array => [
                Select::make('status')
                    ->label('Status Baru')
                    ->options(collect($record->status->allowedTransitions())
                        ->mapWithKeys(fn (OrderStatus $status) => [$status->value => $status->label()]))
                    ->required(),
            ])
            ->visible(fn (Order $record): bool => $record->status->allowedTransitions() !== [])
            ->action(function (Order $record, array $data): void {
                $newStatus = OrderStatus::from($data['status']);

                if (! $record->status->canTransitionTo($newStatus)) {
                    Notification::make()
                        ->title('Transisi status tidak valid')
                        ->body("Pesanan berstatus \"{$record->status->label()}\" tidak bisa diubah ke \"{$newStatus->label()}\".")
                        ->danger()
                        ->send();

                    return;
                }

                $record->update(['status' => $newStatus]);

                Notification::make()
                    ->title('Status pesanan berhasil diperbarui')
                    ->success()
                    ->send();
            });
    }
}
