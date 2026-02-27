<?php

namespace App\Filament\Resources;

use App\Filament\Resources\OrderResource\Pages;
use App\Models\Order;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class OrderResource extends Resource
{
    protected static ?string $model = Order::class;

    protected static ?string $navigationIcon = 'heroicon-o-shopping-cart';
    protected static ?string $navigationLabel = 'Заказы';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('status')
                    ->options([
                        'new' => 'Новый',
                        'confirmed' => 'Подтверждён',
                        'shipped' => 'Отправлен',
                        'completed' => 'Выполнен',
                        'cancelled' => 'Отменён',
                    ]),
                Forms\Components\Section::make('Клиент')->schema([
                    Forms\Components\TextInput::make('customer_name')->disabled(),
                    Forms\Components\TextInput::make('company_name')->disabled(),
                    Forms\Components\TextInput::make('phone')->disabled(),
                    Forms\Components\TextInput::make('email')->disabled(),
                    Forms\Components\TextInput::make('city')->disabled(),
                    Forms\Components\Textarea::make('address')->disabled()->rows(2),
                    Forms\Components\Textarea::make('comment')->disabled()->rows(2),
                ])->columns(2),
                Forms\Components\Section::make('Итого')->schema([
                    Forms\Components\TextInput::make('total_boxes')->disabled(),
                    Forms\Components\TextInput::make('total_units')->disabled(),
                    Forms\Components\TextInput::make('total_weight_kg')->disabled(),
                    Forms\Components\TextInput::make('total_volume_m3')->disabled(),
                    Forms\Components\TextInput::make('subtotal')->disabled(),
                ])->columns(2),
                Forms\Components\Repeater::make('items')
                    ->relationship()
                    ->schema([
                        Forms\Components\TextInput::make('product_name_snapshot')->disabled(),
                        Forms\Components\TextInput::make('boxes')->disabled(),
                        Forms\Components\TextInput::make('total_units')->disabled(),
                        Forms\Components\TextInput::make('line_total')->disabled(),
                    ])
                    ->columns(4)
                    ->disabled(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('number')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('customer_name')->searchable(),
                Tables\Columns\TextColumn::make('phone'),
                Tables\Columns\TextColumn::make('total_boxes'),
                Tables\Columns\TextColumn::make('subtotal')->money('KZT'),
                Tables\Columns\TextColumn::make('status')->badge(),
                Tables\Columns\TextColumn::make('created_at')->dateTime()->sortable(),
            ])
            ->filters([])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\Action::make('invoice')
                    ->label('PDF')
                    ->icon('heroicon-o-document-arrow-down')
                    ->url(fn (Order $record) => route('order.invoice', $record))
                    ->openUrlInNewTab(),
            ])
            ->bulkActions([])
            ->defaultSort('created_at', 'desc');
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListOrders::route('/'),
            'view' => Pages\ViewOrder::route('/{record}'),
            'edit' => Pages\EditOrder::route('/{record}/edit'),
        ];
    }

    public static function getGloballySearchableAttributes(): array
    {
        return ['number', 'customer_name', 'phone', 'email'];
    }
}
