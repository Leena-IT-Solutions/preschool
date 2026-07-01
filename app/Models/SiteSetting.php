<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SiteSetting extends Model
{
    protected $fillable = [
        'school_name',
        'contact_email',
        'contact_phone',
        'address',
        'facebook_url',
        'instagram_url',
        'logo_path',
        'google_map_url',
        'office_hours',
    ];
}
