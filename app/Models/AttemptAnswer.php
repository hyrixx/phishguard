<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AttemptAnswer extends Model
{
    protected $fillable = ['attempt_id', 'scenario_id', 'chosen_scam', 'correct'];
    protected $casts = ['chosen_scam' => 'boolean', 'correct' => 'boolean'];

    public function attempt()
    {
        return $this->belongsTo(Attempt::class);
    }

    public function scenario()
    {
        return $this->belongsTo(Scenario::class);
    }
}
