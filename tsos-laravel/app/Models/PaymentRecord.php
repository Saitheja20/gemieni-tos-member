<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PaymentRecord extends Model
{
    protected $table = 'MemberPaymentDetails';
    protected $primaryKey = 'id';
    public $timestamps = false;
    protected $guarded = [];
}
