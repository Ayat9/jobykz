<?php

namespace App\Filament\Resources\OrderResource\Pages;

use App\Filament\Resources\OrderResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditOrder extends EditRecord
{
    protected static string $resource = OrderResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\ViewAction::make(),
            Actions\Action::make('invoice')
                ->label('Скачать PDF')
                ->icon('heroicon-o-document-arrow-down')
                ->url(fn () => route('order.invoice', $this->record))
                ->openUrlInNewTab(),
        ];
    }
}
