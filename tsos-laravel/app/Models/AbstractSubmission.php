<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AbstractSubmission extends Model
{
    protected $table = 'abstract_submission';
    protected $primaryKey = 'id';
    public $timestamps = false;
    protected $guarded = [];
}
