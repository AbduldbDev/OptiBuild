<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Contractor extends Model
{
    protected $table = "contractors";

    protected $fillable = [
        'business_name',
        'description',
        'contractor_classification',
        'services_offered',
        'logo',
        'pcab_license_number',
        'pcab_status',
        'license_issued_at',
        'license_expires_at',
        'contact_person',
        'position',
        'contact_number',
        'website',
        'email',
        'facebook',
        'instagram',
        'region',
        'province',
        'city',
        'barangay',
        'street',
        'remarks'
    ];
}
