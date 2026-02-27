<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ProductResource\Pages;
use App\Models\Product;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Forms\Set;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Str;

class ProductResource extends Resource
{
    protected static ?string $model = Product::class;

    protected static ?string $navigationIcon = 'heroicon-o-cube';
    protected static ?string $navigationLabel = 'Товары';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('category_id')
                    ->relationship('category', 'name')
                    ->required()
                    ->searchable(),
                Forms\Components\TextInput::make('name')
                    ->required()
                    ->maxLength(255)
                    ->live(onBlur: true)
                    ->afterStateUpdated(fn (string $operation, $state, Set $set) => $operation === 'create' ? $set('slug', Str::slug($state)) : null),
                Forms\Components\TextInput::make('slug')
                    ->required()
                    ->maxLength(255)
                    ->unique(ignoreRecord: true),
                Forms\Components\TextInput::make('sku')->maxLength(255),
                Forms\Components\Textarea::make('description')->rows(4),
                Forms\Components\TextInput::make('price_per_box')
                    ->required()
                    ->numeric()
                    ->minValue(0)
                    ->prefix('₸'),
                Forms\Components\TextInput::make('units_per_box')
                    ->required()
                    ->numeric()
                    ->default(1)
                    ->minValue(1),
                Forms\Components\Section::make('Габариты коробки')->schema([
                    Forms\Components\TextInput::make('box_length_cm')->numeric()->minValue(0)->suffix('см'),
                    Forms\Components\TextInput::make('box_width_cm')->numeric()->minValue(0)->suffix('см'),
                    Forms\Components\TextInput::make('box_height_cm')->numeric()->minValue(0)->suffix('см'),
                    Forms\Components\TextInput::make('box_weight_kg')->numeric()->minValue(0)->suffix('кг'),
                ])->columns(2),
                Forms\Components\FileUpload::make('images')
                    ->image()
                    ->multiple()
                    ->directory('products')
                    ->reorderable()
                    ->columnSpanFull(),
                Forms\Components\Toggle::make('is_active')->default(true),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('category.name'),
                Tables\Columns\TextColumn::make('sku'),
                Tables\Columns\TextColumn::make('price_per_box')->money('KZT')->sortable(),
                Tables\Columns\TextColumn::make('units_per_box'),
                Tables\Columns\IconColumn::make('is_active')->boolean(),
            ])
            ->filters([])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListProducts::route('/'),
            'create' => Pages\CreateProduct::route('/create'),
            'edit' => Pages\EditProduct::route('/{record}/edit'),
        ];
    }
}
