<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SalesReport extends Model
{
    use HasFactory;

    protected $fillable = [
        'canteen_id',
        'report_date',
        'total_orders',
        'total_items_sold',
        'total_revenue',
        'total_digital_balance_used',
        'total_cash_collected',
        'total_qris_used',
        'category_breakdown',
        'menu_breakdown',
        'peak_hour_orders',
        'cancelled_orders',
    ];

    protected $casts = [
        'report_date' => 'date',
        'total_revenue' => 'decimal:2',
        'total_digital_balance_used' => 'decimal:2',
        'total_cash_collected' => 'decimal:2',
        'total_qris_used' => 'decimal:2',
        'category_breakdown' => 'array',
        'menu_breakdown' => 'array',
    ];

    public function canteen(): BelongsTo
    {
        return $this->belongsTo(Canteen::class);
    }
}
