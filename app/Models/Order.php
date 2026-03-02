<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 
        'customer_name', 
        'customer_phone', 
        'shipping_address',
        'shipping_method',
        'shipping_cost',
        'status', 
        'total_amount', 
        'payment_proof',
        'rating',
        'review',
        'rated_at'
    ];

    /**
     * The attributes that should be cast.
     */
    protected $casts = [
        'rated_at' => 'datetime',
    ];

    /**
     * Available shipping methods with their costs
     */
    public static function getShippingMethods()
    {
        return [
            'jne_reg' => ['name' => 'JNE Reguler', 'cost' => 15000, 'estimate' => '3-5 hari'],
            'jne_yes' => ['name' => 'JNE YES', 'cost' => 25000, 'estimate' => '1-2 hari'],
            'jnt_reg' => ['name' => 'J&T Express', 'cost' => 12000, 'estimate' => '3-5 hari'],
            'jnt_ez' => ['name' => 'J&T EZ', 'cost' => 20000, 'estimate' => '1-2 hari'],
            'sicepat_reg' => ['name' => 'SiCepat Reguler', 'cost' => 13000, 'estimate' => '3-4 hari'],
            'sicepat_best' => ['name' => 'SiCepat BEST', 'cost' => 22000, 'estimate' => '1-2 hari'],
            'anteraja_reg' => ['name' => 'AnterAja Reguler', 'cost' => 11000, 'estimate' => '3-5 hari'],
            'gosend_instant' => ['name' => 'GoSend Instant', 'cost' => 35000, 'estimate' => 'Same day'],
        ];
    }

    /**
     * Get shipping method details
     */
    public function getShippingMethodDetails()
    {
        $methods = self::getShippingMethods();
        return $methods[$this->shipping_method] ?? null;
    }

    // Relasi: Order dimiliki satu user
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relasi: Order punya banyak item detail
    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }
    
    // Alias untuk backward compatibility
    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }
}
