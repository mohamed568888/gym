<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class MemberSubscription extends Model {
    use HasFactory;

    protected $fillable = ['member_id', 'package_id', 'start_date', 'end_date', 'remaining_sessions', 'status'];

    public function member() {
        return $this->belongsTo(Member::class);
    }

    public function package() {
        return $this->belongsTo(Package::class);
    }
}
