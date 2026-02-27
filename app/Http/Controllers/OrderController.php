<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Services\PdfInvoiceService;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function success(Request $request)
    {
        $orderNumber = $request->session()->get('order_number');
        return view('order.success', compact('orderNumber'));
    }

    public function invoice(Order $order, PdfInvoiceService $pdfService)
    {
        return $pdfService->stream($order);
    }
}
