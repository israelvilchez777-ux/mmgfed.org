<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CoopInquiry extends Model
{
    protected $table = 'coopinquiries';

    protected $fillable = [
        'HosName',
        'Email',
        'RegNo',
        'Address',
        'ContactP',
        'ContactN'
    ];

    public $timestamps = false;
}
