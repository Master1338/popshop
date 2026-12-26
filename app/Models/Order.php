<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    public const STATUSES = [
        'new' => 'Новый',
        'processing' => 'В обработке',
        'completed' => 'Выполнен',
        'cancelled' => 'Отменён',
    ];

    protected $fillable = [
        'user_id', 'customer_name', 'phone', 'address',
        'comment', 'total', 'status', 'payment_method',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function statusLabel(): string
    {
        return self::STATUSES[$this->status] ?? $this->status;
    }

    public function statusColor(): string
    {
        return match ($this->status) {
            'new' => 'primary',
            'processing' => 'warning',
            'completed' => 'success',
            'cancelled' => 'secondary',
            default => 'secondary',
        };
    }
}