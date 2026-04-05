<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Canteen extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'description',
        'address',
        'phone',
        'owner_name',
        'operational_balance',
        'opening_time',
        'closing_time',
        'break_time_start',
        'break_time_end',
        'status',
    ];

    protected $casts = [
        'opening_time' => 'datetime:H:i:s',
        'closing_time' => 'datetime:H:i:s',
        'break_time_start' => 'datetime:H:i:s',
        'break_time_end' => 'datetime:H:i:s',
    ];

    // Relationships
    
    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    public function categories(): HasMany
    {
        return $this->hasMany(Category::class);
    }

    public function menus(): HasMany
    {
        return $this->hasMany(Menu::class);
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    public function salesReports(): HasMany
    {
        return $this->hasMany(SalesReport::class);
    }

    // Helper Methods

    public function isOpen(): bool
    {
        $now = now()->format('H:i:s');
        return $now >= $this->opening_time && $now <= $this->closing_time;
    }

    public function isDuringBreakTime(): bool
    {
        $now = now()->format('H:i:s');
        return $now >= $this->break_time_start && $now <= $this->break_time_end;
    }

    public function getMinimumPreorderTime(): int
    {
        // Return dalam menit, berapa lama sebelum break time siswa harus memesan
        return 10;
    }
}
