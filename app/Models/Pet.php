<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Pet extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'shelter_id',
        'name',
        'species',
        'type',
        'breed',
        'age',
        'gender',
        'status',
        'description',
        'image',
    ];

    public function shelter()
    {
        return $this->belongsTo(User::class, 'shelter_id');
    }

    public function medicalRecords()
    {
        return $this->hasMany(MedicalRecord::class);
    }

    public function adoptionRequests()
    {
        return $this->hasMany(AdoptionRequest::class);
    }

    public function favorites()
    {
        return $this->hasMany(Favorite::class);
    }
}