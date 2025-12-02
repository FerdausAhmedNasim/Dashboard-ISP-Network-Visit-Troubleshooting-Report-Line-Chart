<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Technician extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'profession',
        'address',
        'phone_number',
        'email',
        'technician_name',
        'techSignature',
    ];

    public function reports()
    {
        return $this->hasMany(Report::class);
    }
}
