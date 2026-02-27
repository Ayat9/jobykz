<?php

namespace App\Services;

use App\Models\CompanySetting;
use App\Models\Order;
use Barryvdh\DomPDF\Facade\Pdf;

class PdfInvoiceService
{
    public function generate(Order $order): string
    {
        $settings = CompanySetting::get();
        $order->load('items');

        $pdf = Pdf::loadView('pdf.invoice', [
            'order' => $order,
            'settings' => $settings,
        ]);

        $path = storage_path('app/invoices/' . $order->id . '_' . $order->number . '.pdf');
        if (!is_dir(dirname($path))) {
            mkdir(dirname($path), 0755, true);
        }
        $pdf->save($path);

        return $path;
    }

    public function stream(Order $order)
    {
        $settings = CompanySetting::get();
        $order->load('items');

        return Pdf::loadView('pdf.invoice', [
            'order' => $order,
            'settings' => $settings,
        ])->stream('invoice-' . $order->number . '.pdf');
    }

    public function download(Order $order)
    {
        $settings = CompanySetting::get();
        $order->load('items');

        return Pdf::loadView('pdf.invoice', [
            'order' => $order,
            'settings' => $settings,
        ])->download('invoice-' . $order->number . '.pdf');
    }
}
