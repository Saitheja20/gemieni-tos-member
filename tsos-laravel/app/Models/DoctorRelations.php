<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DoctorFamily extends Model
{
    protected $table = 'DoctorFamily';
    protected $primaryKey = 'id';
    public $timestamps = false;
    protected $guarded = [];

    public function profile()
    {
        return $this->belongsTo(DoctorProfile::class, 'RegistrationID', 'Id');
    }
}

class DoctorProfession extends Model
{
    protected $table = 'DoctorPressionalDetails';
    protected $primaryKey = 'id';
    public $timestamps = false;
    protected $guarded = [];

    public function profile()
    {
        return $this->belongsTo(DoctorProfile::class, 'regid', 'Id');
    }
}

class DoctorPublication extends Model
{
    protected $table = 'DoctorPublications';
    protected $primaryKey = 'id';
    public $timestamps = false;
    protected $guarded = [];

    public function profile()
    {
        return $this->belongsTo(DoctorProfile::class, 'regid', 'Id');
    }
}

class DoctorAward extends Model
{
    protected $table = 'DoctorAwards';
    protected $primaryKey = 'id';
    public $timestamps = false;
    protected $guarded = [];

    public function profile()
    {
        return $this->belongsTo(DoctorProfile::class, 'regid', 'Id');
    }
}

class DoctorFamilyPhoto extends Model
{
    protected $table = 'DoctorfamilyPhoto';
    protected $primaryKey = 'id';
    public $timestamps = false;
    protected $guarded = [];

    public function profile()
    {
        return $this->belongsTo(DoctorProfile::class, 'regid', 'Id');
    }
}
