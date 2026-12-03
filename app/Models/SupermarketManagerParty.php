<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SupermarketManagerParty extends Model
{
    protected $table = 'b0889_party';

    protected $fillable = ['account_name', 'phone_no', 'city_name', 'since_on', 'account_note', 'due_on'];

    protected $casts = ['since_on' => 'date', 'due_on' => 'date'];
}
