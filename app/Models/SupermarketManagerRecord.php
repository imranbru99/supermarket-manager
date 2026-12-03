<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SupermarketManagerRecord extends Model
{
    protected $table = 'b0889_record';

    protected $fillable = ['job_title', 'booked_for', 'charge_amt', 'reference_code', 'handler_name', 'condition_note'];

    protected $casts = ['booked_for' => 'datetime', 'charge_amt' => 'decimal:2'];
}
