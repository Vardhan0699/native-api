<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PrizeLog extends Model
{
    use HasFactory;

    protected $table = 'prize_logs';
    protected $fillable = ['prize_id', 'changed_by', 'old_value', 'new_value', 'change_date'];

    public function prize()
    {
        return $this->belongsTo(Prize::class);
    }
}
