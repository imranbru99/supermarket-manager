<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SupermarketManagerCash extends Model
{
    protected $table = 'b0889_cash';

    protected $fillable = ['reference_code', 'chase_on', 'receipt_sent', 'net_amount', 'paid_amount', 'money_state'];

    protected $casts = ['chase_on' => 'date', 'receipt_sent' => 'boolean', 'net_amount' => 'decimal:2', 'paid_amount' => 'decimal:2'];
}
