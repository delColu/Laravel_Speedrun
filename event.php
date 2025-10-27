<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use illuminate\Database\Eloquent\Relations\HasMany;

class event extends Model
{

    protected $fillable = ['venue_id', 'name', 'date'];

    public function participants()
    {
        return $this->hasMany(Participant::class);
    }
}




// An event has many participants.
// id, venue_id (FK), name, date