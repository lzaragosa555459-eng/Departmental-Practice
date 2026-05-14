<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BloodDonation extends Model
{
    protected $fillable = [
        'donor_name',
        'blood_type',
        'quantity',
        'status',
        'donation_date'
    ];
}
