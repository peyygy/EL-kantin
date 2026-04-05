<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Menu extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'canteen_id',
        'category_id',
        'name',
        'description',
        'image',
        'price',
        'stock_available',
        'stock_warning_level',
        'status',
        'available_from',
        'available_until',
        'preparation_time',
    ];

    protected $casts = [
        'available_from' => 'datetime',
        'available_until' => 'datetime',
        'price' => 'decimal:2',
    ];

    public function canteen(): BelongsTo
    {
        return $this->belongsTo(Canteen::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function stockHistory(): HasMany
    {
        return $this->hasMany(StockHistory::class);
    }

    // Helper Methods

    public function isAvailable(): bool
    {
        if ($this->status !== 'active') {
            return false;
        }

        if ($this->stock_available <= 0) {
            return false;
        }

        if ($this->available_from && now() < $this->available_from) {
            return false;
        }

        if ($this->available_until && now() > $this->available_until) {
            return false;
        }

        return true;
    }

    public function isLowStock(): bool
    {
        return $this->stock_available <= $this->stock_warning_level;
    }

    public function decreaseStock(int $quantity): bool
    {
        if ($this->stock_available < $quantity) {
            return false;
        }

        $this->stock_available -= $quantity;
        $this->save();

        // Record to stock history
        StockHistory::create([
            'menu_id' => $this->id,
            'quantity_before' => $this->stock_available + $quantity,
            'quantity_after' => $this->stock_available,
            'quantity_changed' => -$quantity,
            'action' => 'order_placed',
        ]);

        return true;
    }

    public function increaseStock(int $quantity): void
    {
        $this->stock_available += $quantity;
        $this->save();

        StockHistory::create([
            'menu_id' => $this->id,
            'quantity_before' => $this->stock_available - $quantity,
            'quantity_after' => $this->stock_available,
            'quantity_changed' => $quantity,
            'action' => 'stock_added',
        ]);
    }
}
