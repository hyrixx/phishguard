<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Attempt extends Model
{
    protected $fillable = ['user_id', 'score', 'total', 'risk_level'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function answers()
    {
        return $this->hasMany(AttemptAnswer::class);
    }

    public static function riskLevel($score, $total)
    {
        $percent = $total > 0 ? $score / $total * 100 : 0;
        return $percent >= 85 ? 'Low' : ($percent >= 60 ? 'Medium' : 'High');
    }

    public function riskColor()
    {
        return $this->risk_level == 'Low' ? 'success' :
              ($this->risk_level == 'Medium' ? 'warning' :
              ($this->risk_level == 'High' ? 'danger' : 'secondary'));
    }
}
