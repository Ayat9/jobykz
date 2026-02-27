<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CompanySetting extends Model
{
    protected $table = 'company_settings';

    protected $fillable = [
        'company_name', 'bin', 'address', 'phone', 'email',
        'instagram_url', 'tiktok_url', 'whatsapp_url',
        'map_iframe', 'admin_order_email',
    ];

    private static ?self $instance = null;

    public static function get(): self
    {
        if (self::$instance !== null) {
            return self::$instance;
        }
        self::$instance = self::first() ?? new self;
        return self::$instance;
    }
}
