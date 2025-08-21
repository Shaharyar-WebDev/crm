<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    protected $fillable = [
        'company',
        'vat_number',
        'phone',
        'website',
        'address',
        'city',
        'state',
        'zip_code',
        'country',
    ];

    public function group()
    {
        return $this->belongsTo(Group::class);
    }
}
