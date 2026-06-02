<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'price',
    ];

    public function appointments()
    {
        return $this->hasMany(Appointment::class);
    }
    public function create()
    {
        $services = Service::all();
        return view(
            'appointments.create',
            compact('services')
        );
}
}