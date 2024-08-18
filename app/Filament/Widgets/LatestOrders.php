<?php

namespace App\Filament\Widgets;

use Filament\Tables;
use Filament\Tables\Table;
use App\Filament\Resources\OrderResource;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\SelectColumn;
use Filament\Tables\Actions\Action;
use App\Models\Order;
use Filament\Widgets\TableWidget as BaseWidget;

class LatestOrders extends BaseWidget
{
    protected int | string | array $columnSpan = 'full';
    protected static ?int $sort = 2;
    public function table(Table $table): Table
    {
        return $table
            ->query(OrderResource::getEloquentQuery())
            ->defaultPaginationPageOption(5)
            ->defaultSort('created_at','desc')
            ->columns([
                TextColumn::make('user.name')
                ->label('Customer')
                ->sortable()
                ->searchable(),
                TextColumn::make('grand_total')
                ->numeric()
                ->sortable()
                ->money('LKR'),
                TextColumn::make('payment_method')
                ->sortable()
                ->searchable(),
                TextColumn::make('payment_status')
                ->sortable()
                ->searchable(),
                TextColumn::make('currency')
                ->sortable()
                ->searchable(),
                TextColumn::make('shipping_method')
                ->sortable()
                ->searchable(),
                SelectColumn::make('status')
                ->options([
                 'new'=>'New',
                 'processing'=>'Processing',
                 'shipped'=>'Shipped',
                 'delivered'=>'Delivered',
                 'canceled'=>'Canceled'
                ])
                ->sortable()
                ->searchable(),
            ])->actions([
                Action::make('View Order')
                ->url(fn(order $record): string=>OrderResource::getUrl('view',['record'=>$record]))
                ->icon('heroicon-m-eye'),
            ])
            ;
    }
}
