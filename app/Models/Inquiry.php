<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Inquiry extends Model
{
    protected $fillable = [
        'child_name',
        'child_dob',
        'parent_name',
        'email',
        'phone',
        'program_interested',
        'academic_year',
        'message',
        'status',
        'is_selected',
        'is_rejected',
    ];

    protected $casts = [
        'child_dob' => 'date',
        'is_selected' => 'boolean',
        'is_rejected' => 'boolean',
    ];
}
