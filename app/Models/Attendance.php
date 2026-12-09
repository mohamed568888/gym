<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Attendance extends Model {
    use HasFactory;

    // السماح بإدخال هذه الحقول
    protected $fillable = ['member_id', 'check_in_at'];

    public function member() {
        return $this->belongsTo(Member::class);
    }
}
