<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use illuminate\Database\Eloquent\Relations\HasMany;

class venue extends Model
{

    protected $fillable = ['name', 'location', 'capacity'];
    
    public function events()
    {
        return $this->hasMany(Event::class);
    }


    // protected $fillable = ['patient_id', 'doctor_id', 'appointment_date'];

    // public function patient(): BelongsTo
    // {
    //     return $this->hasmany(Events::class);
    // }

    // public function doctor(): BelongsTo
    // {
    //     return $this->belongsTo(doctors::class);
    // }
}

// id, name, location, capacity
// Relationships:
// A venue has many events.


