<?php

namespace App\Services;

use App\Mail\OrderConfirmationToCustomer;
use App\Mail\OrderNotificationToAdmin;
use App\Models\Order;
use Illuminate\Support\Facades\Mail;

class OrderNotificationService
{
    public function send(Order $order): void
    {
        $settings = \App\Models\CompanySetting::get();

        if ($settings->admin_order_email) {
            Mail::to($settings->admin_order_email)->send(new OrderNotificationToAdmin($order));
        }

        if ($order->email) {
            Mail::to($order->email)->send(new OrderConfirmationToCustomer($order));
        }

        // Задел под Telegram/WhatsApp:
        // $this->sendTelegram($order);
        // $this->sendWhatsApp($order);
    }
}
