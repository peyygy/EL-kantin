<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class Order extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'order_number',
        'user_id',
        'canteen_id',
        'subtotal',
        'tax',
        'total_price',
        'status',
        'scheduled_pickup_time',
        'confirmed_at',
        'preparing_at',
        'ready_at',
        'completed_at',
        'cancelled_at',
        'cancellation_reason',
        'notes',
    ];

    protected $casts = [
        'scheduled_pickup_time' => 'datetime',
        'confirmed_at' => 'datetime',
        'preparing_at' => 'datetime',
        'ready_at' => 'datetime',
        'completed_at' => 'datetime',
        'cancelled_at' => 'datetime',
        'subtotal' => 'decimal:2',
        'tax' => 'decimal:2',
        'total_price' => 'decimal:2',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function canteen(): BelongsTo
    {
        return $this->belongsTo(Canteen::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function orderItems(): HasMany
    {
        return $this->items();
    }

    public function payment(): HasOne
    {
        return $this->hasOne(Payment::class);
    }

    // Helper Methods

    public static function generateOrderNumber(): string
    {
        $date = now()->format('Ymd');
        $count = static::whereDate('created_at', today())->count() + 1;
        return sprintf('ORD-%s-%04d', $date, $count);
    }

    public function isPending(): bool
    {
        return $this->status === 'pending';
    }

    public function isConfirmed(): bool
    {
        return $this->status === 'confirmed';
    }

    public function isPreparing(): bool
    {
        return $this->status === 'preparing';
    }

    public function isReady(): bool
    {
        return $this->status === 'ready';
    }

    public function isCompleted(): bool
    {
        return $this->status === 'completed';
    }

    public function isCancelled(): bool
    {
        return $this->status === 'cancelled';
    }

    public function canBeCancelled(): bool
    {
        return in_array($this->status, ['pending', 'confirmed']);
    }

    public function confirm(): bool
    {
        if (!$this->isPending()) {
            return false;
        }

        $this->update([
            'status' => 'confirmed',
            'confirmed_at' => now(),
        ]);

        // Create notification
        Notification::create([
            'user_id' => $this->user_id,
            'type' => 'order_confirmed',
            'title' => 'Pesanan Dikonfirmasi',
            'message' => "Pesanan Anda {$this->order_number} telah dikonfirmasi admin kantin.",
            'related_model' => 'Order',
            'related_id' => $this->id,
        ]);

        return true;
    }

    public function markAsPreparing(): bool
    {
        if (!$this->isConfirmed()) {
            return false;
        }

        $this->update([
            'status' => 'preparing',
            'preparing_at' => now(),
        ]);

        Notification::create([
            'user_id' => $this->user_id,
            'type' => 'order_preparing',
            'title' => 'Pesanan Sedang Disiapkan',
            'message' => "Pesanan Anda {$this->order_number} sedang disiapkan.",
            'related_model' => 'Order',
            'related_id' => $this->id,
        ]);

        return true;
    }

    public function markAsReady(): bool
    {
        if (!$this->isPreparing()) {
            return false;
        }

        $this->update([
            'status' => 'ready',
            'ready_at' => now(),
        ]);

        Notification::create([
            'user_id' => $this->user_id,
            'type' => 'order_ready',
            'title' => 'Pesanan Siap Diambil',
            'message' => "Pesanan Anda {$this->order_number} sudah siap diambil.",
            'related_model' => 'Order',
            'related_id' => $this->id,
        ]);

        return true;
    }

    public function markAsCompleted(): bool
    {
        if (!$this->isReady()) {
            return false;
        }

        $this->update([
            'status' => 'completed',
            'completed_at' => now(),
        ]);

        Notification::create([
            'user_id' => $this->user_id,
            'type' => 'order_completed',
            'title' => 'Pesanan Selesai',
            'message' => "Pesanan Anda {$this->order_number} telah selesai.",
            'related_model' => 'Order',
            'related_id' => $this->id,
        ]);

        return true;
    }

    public function cancel(string $reason): bool
    {
        if (!$this->canBeCancelled()) {
            return false;
        }

        // Return stock for each item
        foreach ($this->items as $item) {
            $menu = Menu::find($item->menu_id);
            if ($menu) {
                $menu->increaseStock($item->quantity);
            }
        }

        $this->update([
            'status' => 'cancelled',
            'cancelled_at' => now(),
            'cancellation_reason' => $reason,
        ]);

        Notification::create([
            'user_id' => $this->user_id,
            'type' => 'order_cancelled',
            'title' => 'Pesanan Dibatalkan',
            'message' => "Pesanan Anda {$this->order_number} telah dibatalkan. Alasan: {$reason}",
            'related_model' => 'Order',
            'related_id' => $this->id,
        ]);

        return true;
    }
}
