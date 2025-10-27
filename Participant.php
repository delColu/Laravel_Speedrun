<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Participant extends Model
{
       protected $fillable = ['event_id', 'name', 'email'];
}

// id, event_id (FK), name, email