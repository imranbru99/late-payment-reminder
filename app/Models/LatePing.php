<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LatePing extends Model
{
    protected $table = 'late_pings';

    protected $fillable = ['invoice_no', 'days_late', 'sent', 'note'];

    protected $casts = ['sent' => 'boolean'];
}
