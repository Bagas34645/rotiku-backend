<?php

namespace App\Filament\Resources\Orders\Schemas;

use App\Enums\OrderStatus;
use App\Models\Order;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Components\ViewEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Carbon;

class OrderInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Data Pelanggan')
                    ->columns(3)
                    ->schema([
                        TextEntry::make('user.name')
                            ->label('Nama'),
                        TextEntry::make('user.phone')
                            ->label('No. HP')
                            ->placeholder('-'),
                        TextEntry::make('user.email')
                            ->label('Email'),
                    ]),

                Section::make('Item Pesanan')
                    ->schema([
                        ViewEntry::make('items')
                            ->label('')
                            ->view('filament.infolists.order-items'),
                    ]),

                Section::make('Ringkasan Pesanan')
                    ->columns(3)
                    ->schema([
                        TextEntry::make('total_price')
                            ->label('Total')
                            ->formatStateUsing(fn ($state) => 'Rp'.number_format((float) $state, 0, ',', '.')),
                        TextEntry::make('status')
                            ->label('Status')
                            ->badge()
                            ->formatStateUsing(fn (OrderStatus $state) => $state->label())
                            ->color(fn (OrderStatus $state) => match ($state) {
                                OrderStatus::Diproses => 'warning',
                                OrderStatus::Dikirim => 'info',
                                OrderStatus::Selesai => 'success',
                                OrderStatus::Dibatalkan => 'danger',
                            }),
                        TextEntry::make('created_at')
                            ->label('Tanggal Pesan')
                            ->formatStateUsing(fn ($state) => Carbon::parse($state)->locale('id')->translatedFormat('d F Y H:i')),
                    ]),

                Section::make('Lokasi Pengiriman')
                    ->schema([
                        TextEntry::make('delivery_address')
                            ->label('Alamat')
                            ->placeholder('-')
                            ->columnSpanFull(),
                        TextEntry::make('latitude')
                            ->label('Latitude')
                            ->numeric(7),
                        TextEntry::make('longitude')
                            ->label('Longitude')
                            ->numeric(7),
                        TextEntry::make('maps_link')
                            ->label('')
                            ->state('Buka di Google Maps')
                            ->url(fn (Order $record) => "https://www.google.com/maps?q={$record->latitude},{$record->longitude}")
                            ->openUrlInNewTab()
                            ->icon(Heroicon::OutlinedMapPin)
                            ->color('primary'),
                        ViewEntry::make('location_map')
                            ->label('')
                            ->view('filament.infolists.order-location-map')
                            ->columnSpanFull(),
                    ]),
            ]);
    }
}
