<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Prediction extends Model
{
    use HasFactory;

    protected $table = 'predictions';

    protected $fillable = [
        'user_id', 'company_id', 'time_slot_id', 'number_played', 'quantity',
        'amount', 'result_status', 'result_amount',
    ];

    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    public function timeSlot()
    {
        return $this->belongsTo(TimeSlot::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
