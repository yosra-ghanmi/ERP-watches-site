<?php

namespace App\Filament\Resources\SaleResource\Pages;

use App\Filament\Resources\SaleResource;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CreateSale extends CreateRecord
{
    protected static string $resource = SaleResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $items = $data['saleItems'] ?? [];
        $messages = [];
        $sum = 0;

        foreach ($items as $item) {
            $qty = (int) ($item['quantity'] ?? 0);
            $price = (float) ($item['unit_price'] ?? 0);
            $sum += $qty * $price;

            $productId = $item['product_id'] ?? null;
            if ($productId) {
                $stock = \App\Models\Product::query()->where('id', $productId)->value('stock_quantity');
                if ($stock === null || $qty > $stock) {
                    $name = \App\Models\Product::query()->where('id', $productId)->value('name') ?? 'product';
                    $messages[] = "Insufficient stock for {$name}. Requested {$qty}, available {$stock}.";
                }
            }
        }

        if (! empty($messages)) {
            throw ValidationException::withMessages([
                'saleItems' => implode(' ', $messages),
            ]);
        }

        $data['total_amount'] = $sum;

        return $data;
    }

    protected function afterCreate(): void
    {
        $this->record->load('saleItems.product');

        DB::transaction(function () {
            $this->record->saleItems->each(function ($saleItem) {
                if ($saleItem->product) {
                    $product = $saleItem->product;
                    $product->stock_quantity -= $saleItem->quantity;
                    $product->save();
                }
            });
        });
    }
}
