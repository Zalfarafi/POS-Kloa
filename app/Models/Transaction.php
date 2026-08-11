<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    
    protected $guarded = [];
    public $incrementing = false;
    protected $keyType = 'string';

    public function details()
    {
        return $this->hasMany(TransactionDetail::class);
    }

    
    public function payments()
    {
        return $this->hasMany(Payment::class);
    }
}

