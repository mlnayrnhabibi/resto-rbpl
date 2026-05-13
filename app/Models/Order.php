<?php

namespace App\Models;

use App\Enums\OrderStatus;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{

    protected $fillable = [
        'invoice_number',
        'cashier_id',
        'status',
        'total_price',
        'ordered_at',
        'completed_at',
    ];

    protected $casts = [
        'status' => OrderStatus::class,
        'ordered_at' => 'datetime',
        'completed_at' => 'datetime',
    ];

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function cashier()
    {
        return $this->belongsTo(User::class, 'cashier_id');
    }

    protected static function booted()
    {
        static::saving(function ($order) {
            $total = $order->items->sum(function ($item) {
                return $item->qty * $item->price;
            });

            $order->total_price = $total;
        });

        static::creating(function ($order) {

            $total = $order->items->sum(function ($item) {
                return $item->qty * $item->price;
            });

            $order->total_price = $total;

            $date = now()->format('Ymd');

            $lastOrder = self::whereDate('created_at', today())
                ->latest('id')
                ->first();

            $number = 1;

            if ($lastOrder && $lastOrder->invoice_number) {

                $lastNumber = (int) substr(
                    $lastOrder->invoice_number,
                    -4
                );

                $number = $lastNumber + 1;
            }

            $order->invoice_number =
                'INV-' .
                $date .
                '-' .
                str_pad($number, 4, '0', STR_PAD_LEFT);
        });
    }
}
