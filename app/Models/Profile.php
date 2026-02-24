<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Profile extends Model
{
    protected $fillable = [
        'user_id',
        'full_name',
        'email',
        'phone_number',
        'address',
        'birth_date',
        'birth_place',
        'profile_picture',
        'inputted_by',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}