<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserBalance extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'balance',
        'total_topup',
        'total_spent',
        'last_topup',
    ];

    protected $casts = [
        'balance' => 'decimal:2',
        'total_topup' => 'decimal:2',
        'total_spent' => 'decimal:2',
        'last_topup' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function topup(float $amount, string $reference = null): bool
    {
        if ($amount <= 0) {
            return false;
        }

        $this->balance += $amount;
        $this->total_topup += $amount;
        $this->last_topup = now();
        $this->save();

        // Record transaction
        BalanceTransaction::create([
            'user_id' => $this->user_id,
            'type' => 'topup',
            'amount' => $amount,
            'balance_before' => $this->balance - $amount,
            'balance_after' => $this->balance,
            'reference_type' => 'topup',
            'description' => "Top-up saldo digital",
        ]);

        return true;
    }

    public function debit(float $amount, int $referenceId = null, string $referenceType = null): bool
    {
        if ($amount <= 0 || $this->balance < $amount) {
            return false;
        }

        $balanceBefore = $this->balance;
        $this->balance -= $amount;
        $this->total_spent += $amount;
        $this->save();

        // Record transaction
        BalanceTransaction::create([
            'user_id' => $this->user_id,
            'type' => 'debit',
            'amount' => $amount,
            'balance_before' => $balanceBefore,
            'balance_after' => $this->balance,
            'reference_id' => $referenceId,
            'reference_type' => $referenceType,
            'description' => "Pembayaran pesanan menggunakan saldo digital",
        ]);

        return true;
    }

    public function refund(float $amount, int $referenceId = null): bool
    {
        if ($amount <= 0) {
            return false;
        }

        $this->balance += $amount;
        $this->save();

        // Record transaction
        BalanceTransaction::create([
            'user_id' => $this->user_id,
            'type' => 'refund',
            'amount' => $amount,
            'balance_before' => $this->balance - $amount,
            'balance_after' => $this->balance,
            'reference_id' => $referenceId,
            'reference_type' => 'order',
            'description' => "Refund pembatalan pesanan",
        ]);

        return true;
    }
}
