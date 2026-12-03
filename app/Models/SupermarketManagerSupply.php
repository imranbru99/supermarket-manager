<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SupermarketManagerSupply extends Model
{
    protected $table = 'b0889_supply';

    protected $fillable = ['contact_name', 'min_order', 'warehouse_name', 'tax_number', 'lead_days', 'next_delivery'];

    protected $casts = ['next_delivery' => 'date'];
}
