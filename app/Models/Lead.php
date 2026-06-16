<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Lead extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'leads';

    protected $fillable = [
        'account_id',
        'organisation_id',
        'team_id',
        'activity',
        'status',
        'gender',
        'firstname',
        'lastname',
        'postcode',
        'housenumber',
        'suffix',
        'streetname',
        'city',
        'country',
        'birthdate',
        'email',
        'phone',
        'business',
        'company_name',
        'contact_person',
        'data',
        'attachments',
        'history',
        'created_by',
        'created_ip',
        'planned_user_id',
        'planned_date',
        'planned_by',
        'planned_at',
        'planned_from',
        'planned_to',
        'planned_duration',
        'completed_at',
        'completed_team_id',
        'completed_by',
        'started_at',
    ];

    protected $casts = [
        'birthdate' => 'date',
        'planned_date' => 'date',
        'planned_at' => 'datetime',
        'planned_from' => 'datetime',
        'planned_to' => 'datetime',
        'completed_at' => 'datetime',
        'started_at' => 'datetime',
        'data' => 'array',
        'attachments' => 'array',
        'history' => 'array',
        'business' => 'boolean',
    ];

    // Accessor to combine firstname and lastname
    public function getFullNameAttribute(): string
    {
        return trim($this->firstname . ' ' . $this->lastname);
    }

    // Accessor for full address
    public function getFullAddressAttribute(): string
    {
        $parts = array_filter([
            $this->housenumber,
            $this->suffix,
            $this->streetname,
            $this->postcode,
            $this->city,
            $this->country
        ]);
        return implode(', ', $parts);
    }

    // Scopes for common queries
    public function scopeActive($query)
    {
        return $query->whereNull('completed_at');
    }

    public function scopeCompleted($query)
    {
        return $query->whereNotNull('completed_at');
    }

    public function scopeByStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    public function scopePlannedForToday($query)
    {
        return $query->whereDate('planned_date', today());
    }

    public function contact()
    {
        return $this->morphOne(Contact::class, 'source');
    }
}