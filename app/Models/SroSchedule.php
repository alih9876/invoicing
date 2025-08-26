<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class SroSchedule extends Model
{
    use HasFactory;

    protected $table = 'sro_schedules';

    protected $fillable = [
        'sro_id',
        'Desc',
    ];
}
