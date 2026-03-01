<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Aid_Beneficiary extends Model
{
    public function aid(){
        return $this->belongsTo(Aid::class, 'aid_id');
    }

    public function beneficiary(){
        return $this->belongsTo(Beneficiary::class, 'beneficiary_id');
    }
}
