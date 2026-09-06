<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Guest extends Model
{
    protected $fillable = ['reservation_id', 'guest_number', 'full_name', 'email', 'dni', 'dni_photo_path', 'dni_photo_front_path', 'dni_photo_back_path'];

    protected $hidden = ['dni', 'dni_photo_path', 'dni_photo_front_path', 'dni_photo_back_path'];

    public function reservation()
    {
        return $this->belongsTo(Reservation::class);
    }
}
