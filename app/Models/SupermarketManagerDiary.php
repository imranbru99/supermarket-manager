<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SupermarketManagerDiary extends Model
{
    protected $table = 'b0889_diary';

    protected $fillable = ['witness_name', 'attachment_ref', 'minutes_spent', 'public_flag', 'follow_up_on', 'severity'];

    protected $casts = ['public_flag' => 'boolean', 'follow_up_on' => 'date'];
}
