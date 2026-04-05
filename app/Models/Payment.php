<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Payment extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'payment_number',
        'order_id',
        'user_id',
        'amount',
        'payment_method',
        'status',
        'reference_code',
        'payment_details',
        'paid_at',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'payment_details' => 'array',
        'paid_at' => 'datetime',
    ];

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Helper Methods

    public static function generatePaymentNumber(): string
    {
        $date = now()->format('Ymd');
        $count = static::whereDate('created_at', today())->count() + 1;
        return sprintf('PAY-%s-%04d', $date, $count);
    }

    public function isPending(): bool
    {
        return $this->status === 'pending';
    }

    public function isCompleted(): bool
    {
        return $this->status === 'completed';
    }

    public function markAsCompleted(): bool
    {
        if (!$this->isPending()) {
            return false;
        }

        $this->update([
            'status' => 'completed',
            'paid_at' => now(),
        ]);

        // Create notification
        Notification::create([
            'user_id' => $this->user_id,
            'type' => 'payment_success',
            'title' => 'Pembayaran Berhasil',
            'message' => "Pembayaran untuk pesanan sebesar Rp " . number_format($this->amount, 0, ',', '.') . " berhasil diproses.",
            'related_model' => 'Payment',
            'related_id' => $this->id,
        ]);

        return true;
    }

    public function markAsFailed(): bool
    {
        if (!$this->isPending()) {
            return false;
        }

        $this->update([
            'status' => 'failed',
        ]);

        Notification::create([
            'user_id' => $this->user_id,
            'type' => 'payment_failed',
            'title' => 'Pembayaran Gagal',
            'message' => "Pembayaran untuk pesanan gagal diproses. Silakan coba kembali.",
            'related_model' => 'Payment',
            'related_id' => $this->id,
        ]);

        return true;
    }
}
