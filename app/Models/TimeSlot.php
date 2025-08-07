<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TimeSlot extends Model
{
    protected $table = "time_slots";
    protected $fillable = ['company_id', 'time'];

    protected $casts = [
        'time' => 'datetime:H:i', // optional if using accessor below
    ];

    public function getTimeAttribute($value)
    {
        return \Carbon\Carbon::createFromFormat('H:i:s', $value)->format('H:i');
    }
    public function company()
    {
        return $this->belongsTo(Company::class);
    }
}
