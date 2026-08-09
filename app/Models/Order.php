<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'user_id', 'order_number', 'subtotal', 'tax', 'shipping', 'total', 
        'status', 'payment_status', 'payment_method',
        'shipping_name', 'shipping_email', 'shipping_phone', 
        'shipping_address', 'shipping_city', 'shipping_state', 
        'shipping_zip', 'shipping_country'
    ];

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function updateShipmentStatus()
    {
        $items = $this->items;
        $totalItems = $items->count();
        if ($totalItems == 0) return;

        $cancelled = $items->where('status', 'cancelled')->count();
        if ($cancelled == $totalItems) {
            $this->update(['status' => 'cancelled']);
            return;
        }

        $activeItems = $totalItems - $cancelled;
        $delivered = $items->where('status', 'delivered')->count();
        $shipped = $items->where('status', 'shipped')->count();
        $processed = $items->where('status', 'processed')->count();

        if ($delivered == $activeItems) {
            $this->update(['status' => 'delivered']);
        } elseif (($shipped + $delivered) == $activeItems) {
            $this->update(['status' => 'shipped']);
        } elseif (($shipped + $delivered) > 0) {
            $this->update(['status' => 'partially_shipped']);
        } elseif (($processed + $shipped + $delivered) > 0) {
            $this->update(['status' => 'processing']);
        } else {
            $this->update(['status' => 'pending']);
        }
    }
}
