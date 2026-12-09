<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'address',
        'phone',
        'date',
        'payment',
        'user_id',
        'status',
    ];
    public function orderdetails()
    {
        return $this->hasMany(OrderDetail::class);
    }
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function cancellReason()
    {
        return $this->hasOne(CancellReason::class);
    }

}
