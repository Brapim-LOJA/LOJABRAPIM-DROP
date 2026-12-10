<?php

namespace App\Models;

use App\Enums\OrderStatus;
use App\Enums\PaymentMethod;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Order extends Model
{
    protected $fillable = [
        'number', 'user_id', 'status', 'customer_name', 'customer_email', 'customer_phone',
        'customer_document', 'zip', 'street', 'address_number', 'complement', 'district',
        'city', 'state', 'payment_method', 'subtotal', 'discount', 'shipping', 'total',
        'tracking_code', 'notes',
    ];

    protected function casts(): array
    {
        return [
            'status' => OrderStatus::class,
            'payment_method' => PaymentMethod::class,
            'subtotal' => 'decimal:2',
            'discount' => 'decimal:2',
            'shipping' => 'decimal:2',
            'total' => 'decimal:2',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (Order $order) {
            $order->number ??= self::generateNumber();
        });
    }

    public static function generateNumber(): string
    {
        do {
            $number = now()->format('ymd').strtoupper(Str::random(5));
        } while (self::where('number', $number)->exists());

        return $number;
    }

    public function getRouteKeyName(): string
    {
        return 'number';
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function fullAddress(): string
    {
        return collect([
            "{$this->street}, {$this->address_number}",
            $this->complement,
            $this->district,
            "{$this->city}/{$this->state}",
            "CEP {$this->zip}",
        ])->filter()->implode(' - ');
    }
}
