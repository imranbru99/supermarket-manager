<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SupermarketManagerCrew extends Model
{
    protected $table = 'b0889_crew';

    protected $fillable = ['phone_no', 'active_crew', 'review_on', 'badge_code', 'crew_note', 'emergency_name'];

    protected $casts = ['active_crew' => 'boolean', 'review_on' => 'date'];
}
