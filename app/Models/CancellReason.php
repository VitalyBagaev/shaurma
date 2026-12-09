<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CancellReason extends Model
{
    protected $fillable = [
        'order_id',
        'reason',
    ];
    public function order()
    {
        return $this->belongsTo(Order::class);
    }
}
