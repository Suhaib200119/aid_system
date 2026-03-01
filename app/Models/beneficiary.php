<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class beneficiary extends Authenticatable
{
     protected $fillable = [
       "name",
      "national_number",
      "phone",
      "address",
      "date_of_birth",
      "id_photo",
      "area_id",
      "password",


    ];
      protected $hidden = [
        'password',
    ];


    public function area()
    {
        return $this->belongsTo(area::class,"area_id");
    }
    public function familyMembers()
    {
        return $this->hasMany(Beneficiary_family::class, 'beneficiary_id');
    }
}
