<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Contact extends Model
{
    use HasFactory;

    protected $fillable = [
        'first_name',
        'last_name',
        'email',
        'phone',
        'source_type',
        'source_id',
        'metadata'
    ];

    protected $casts = [
        'metadata' => 'array',
    ];

    public function source()
    {
        return $this->morphTo();
    }
}