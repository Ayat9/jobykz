<?php

namespace App\Filament\Resources\OrderResource\Pages;

use App\Filament\Resources\OrderResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;
use Illuminate\Contracts\Support\Htmlable;

class ViewOrder extends ViewRecord
{
    protected static string $resource = OrderResource::class;

    public function getTitle(): string|Htmlable
    {
        return 'Заказ #' . $this->record->number;
    }

    protected function getHeaderActions(): array
    {
        return [
            Actions\Action::make('invoice')
                ->label('Скачать накладную PDF')
                ->icon('heroicon-o-document-arrow-down')
                ->url(fn () => route('order.invoice', $this->record))
                ->openUrlInNewTab(),
        ];
    }
}
