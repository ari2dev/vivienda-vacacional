<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reservation extends Model
{
    protected $fillable = ['guest_name', 'guest_email', 'source', 'check_in', 'check_out', 'guests_count', 'notes', 'guest_token', 'confirmed_at'];

    protected function casts(): array
    {
        return ['check_in' => 'date', 'check_out' => 'date', 'confirmed_at' => 'datetime'];
    }

    public function guest()
    {
        return $this->hasOne(Guest::class);
    }

    public function guests()
    {
        return $this->hasMany(Guest::class)->orderBy('guest_number');
    }
}
