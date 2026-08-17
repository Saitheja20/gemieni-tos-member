<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DoctorProfile extends Model
{
    protected $table = 'DoctorProfile';
    protected $primaryKey = 'Id';
    public $timestamps = false;
    protected $guarded = [];

    public function families()
    {
        return $this->hasMany(DoctorFamily::class, 'RegistrationID', 'Id');
    }

    public function professions()
    {
        return $this->hasMany(DoctorProfession::class, 'regid', 'Id');
    }

    public function publications()
    {
        return $this->hasMany(DoctorPublication::class, 'regid', 'Id');
    }

    public function awards()
    {
        return $this->hasMany(DoctorAward::class, 'regid', 'Id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'Memberid', 'lm_no');
    }
}
