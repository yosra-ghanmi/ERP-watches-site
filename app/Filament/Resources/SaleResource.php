<?php

namespace App\Filament\Resources;

use App\Filament\Resources\SaleResource\Pages;
use App\Filament\Resources\SaleResource\RelationManagers;
use App\Models\Product;
use App\Models\Sale;
use Filament\Forms;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Actions;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class SaleResource extends Resource
{
    protected static ?string $model = Sale::class;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-shopping-bag';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
                Forms\Components\Repeater::make('saleItems')
                    ->relationship('saleItems')
                    ->schema([
                        Forms\Components\Select::make('product_id')
                            ->label('Product')
                            ->options(Product::all()->pluck('name', 'id'))
                            ->required()
                            ->reactive()
                            ->afterStateUpdated(function ($state, callable $set) {
                                $product = Product::find($state);
                                if ($product) {
                                    $set('unit_price', $product->price);
                                }
                            }),
                        Forms\Components\TextInput::make('quantity')
                            ->numeric()
                            ->required()
                            ->default(1)
                            ->minValue(1),
                        Forms\Components\TextInput::make('unit_price')
                            ->numeric()
                            ->required()
                            ->disabled()
                            ->dehydrated(),
                    Forms\Components\TextInput::make('line_total')
                        ->label('Line Total')
                        ->disabled()
                        ->dehydrated(false)
                        ->reactive()
                        ->formatStateUsing(function (Get $get) {
                            $qty = (int) ($get('quantity') ?? 0);
                            $price = (float) ($get('unit_price') ?? 0);
                            return number_format($qty * $price, 2);
                        }),
                    ])
                    ->columns(3)
                    ->required()
                    ->createItemButtonLabel('Add Product')
                    ->minItems(1)
                    ->deleteAction(
                        fn (Actions\Action $action) => $action->requiresConfirmation(),
                    ),
            Forms\Components\Placeholder::make('computed_total')
                ->label('Computed Total')
                ->content(function (Get $get) {
                    $items = $get('saleItems') ?? [];
                    $sum = 0;
                    foreach ($items as $item) {
                        $sum += ((int) ($item['quantity'] ?? 0)) * ((float) ($item['unit_price'] ?? 0));
                    }
                    return '$' . number_format($sum, 2);
                }),
                Forms\Components\DateTimePicker::make('sale_date')
                    ->required()
                    ->default(now()),
                Forms\Components\TextInput::make('total_amount')
                    ->numeric()
                    ->required()
                    ->prefix('$')
                    ->default(0),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('id')
                    ->sortable(),
                Tables\Columns\TextColumn::make('total_amount')
                    ->sortable()
                    ->formatStateUsing(fn ($state) => '$' . number_format((float) $state, 2)),
                Tables\Columns\TextColumn::make('sale_date')
                    ->dateTime()
                    ->sortable(),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->actions([
                Actions\EditAction::make(),
                Actions\ViewAction::make(),
            ])
            ->bulkActions([
                Actions\BulkActionGroup::make([
                    Actions\DeleteBulkAction::make(),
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
            'index' => Pages\ListSales::route('/'),
            'create' => Pages\CreateSale::route('/create'),
            'edit' => Pages\EditSale::route('/{record}/edit'),
            'view' => Pages\ViewSale::route('/{record}'),
        ];
    }
}
