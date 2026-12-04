<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Instructor extends Model
{
    protected $fillable = [
        'first_name',
        'last_name',
        'email',
        'password',
        'professional_title',
        'area_code',
        'phone_number',
        'address',
        'postal_code',
        'country',
        'state',
        'city',
        'gender',
        'facebook',
        'twitter',
        'linkedin',
        'pinterest',
        'about',
        'image',
        'status',
    ];

    protected $hidden = ['password'];

    // Instructor এর নাম full একসাথে দেখানোর জন্য
    public function getFullNameAttribute()
    {
        return $this->first_name . ' ' . $this->last_name;
    }

    public function courses()
    {
        return $this->hasMany(Product::class, 'instructor_id');
    }
}