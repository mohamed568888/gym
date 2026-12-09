<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class SaleItem extends Model {
    use HasFactory;

    // السماح بإدخال هذه الحقول دفعة واحدة
    protected $fillable = ['sale_id', 'product_id', 'quantity', 'price'];

    public function sale() {
        return $this->belongsTo(Sale::class);
    }

    public function product() {
        return $this->belongsTo(Product::class);
    }
}
