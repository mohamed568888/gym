<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Member extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'phone', 'barcode', 'health_notes', 'emergency_contact', 'status', 'user_id'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
    // العضو له اشتراكات متعددة
    public function subscriptions()
    {
        return $this->hasMany(MemberSubscription::class);
    }

    // سجل حضور العضو
    public function attendances()
    {
        return $this->hasMany(Attendance::class);
    }
}
