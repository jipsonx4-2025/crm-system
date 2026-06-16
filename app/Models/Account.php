<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Account extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'contact_first_name',
        'contact_last_name',
        'email',
        'phone',
        'website',
        'address',
        'city',
        'country',
        'vat_number',
        'chamber_of_commerce',
    ];

    public function contact()
    {
        return $this->morphOne(Contact::class, 'source');
    }
    
    public function leads()
    {
        return $this->hasMany(Lead::class);
    }
}