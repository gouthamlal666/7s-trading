<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_number',
        'user_id',
        'customer_name',
        'customer_email',
        'customer_phone',
        'status',
        'total_amount',
    ];

    protected function casts(): array
    {
        return [
            'total_amount' => 'decimal:2',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function subtotalAmount(): float
    {
        if (isset($this->subtotal_amount)) {
            return (float) $this->subtotal_amount;
        }

        if ($this->relationLoaded('items')) {
            return (float) $this->items->sum(fn ($item) => (float) $item->line_total);
        }

        return (float) $this->items()->sum('line_total');
    }

    public function vatAmount(): float
    {
        return $this->subtotalAmount() * 0.20;
    }

    public function grandTotalAmount(): float
    {
        $subTotal = $this->subtotalAmount();
        $computedTotal = $subTotal + ($subTotal * 0.20);

        return $subTotal > 0 ? $computedTotal : (float) $this->total_amount;
    }
}
