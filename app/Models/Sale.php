<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sale extends Model {
    protected $fillable = ['total_amount', 'user_id'];

    public function items() {
        return $this->hasMany(SaleItem::class);
    }
    public function user()
{
    return $this->belongsTo(User::class, 'user_id')->withDefault([
        'name' => 'حساب محذوف'
    ]);
}
}