<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;

class Order extends Model
{
    use HasFactory;
    use Notifiable;

    public const STATUS_PENDING = 'Đang Xử lý';
    public const STATUS_DELIVERED = 'Đã giao hàng';
    public const STATUS_CANCELLED = 'Đơn hàng đã bị hủy';

    public const PAYMENT_COD = 'Thanh toán khi nhận hàng';
    public const PAYMENT_PAID = 'Đã thanh toán';

    protected $fillable = [
        'name',
        'email',
        'phone',
        'address',
        'user_id',
        'product_title',
        'quantity',
        'price',
        'image',
        'product_id',
        'payment_status',
        'delivery_status',
    ];

    protected $casts = [
        'quantity' => 'integer',
        'price' => 'integer',
        'user_id' => 'integer',
        'product_id' => 'integer',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function scopePending($query)
    {
        return $query->where('delivery_status', self::STATUS_PENDING);
    }

    public function scopeDelivered($query)
    {
        return $query->where('delivery_status', self::STATUS_DELIVERED);
    }

    public function scopeCancelled($query)
    {
        return $query->where('delivery_status', self::STATUS_CANCELLED);
    }

    public function scopeNotCancelled($query)
    {
        return $query->where('delivery_status', '!=', self::STATUS_CANCELLED);
    }

    public function scopePaid($query)
    {
        return $query->whereIn('payment_status', [self::PAYMENT_PAID, 'Đã Thanh toán']);
    }

    public function scopeForUser($query, $userId)
    {
        return $query->where('user_id', $userId);
    }
}
