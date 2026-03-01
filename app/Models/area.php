<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class area extends Model
{
    protected $fillable=[
        "area_name",
        "area_code",
        "description",
        "employee_id",
    ];


    public function employee()
    {
        return $this->belongsTo(User::class, "employee_id");
    }
}
