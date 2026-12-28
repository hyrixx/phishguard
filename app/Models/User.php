<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    protected $fillable = ['name', 'email', 'password', 'role', 'points'];
    protected $hidden = ['password', 'remember_token'];

    public function attempts()
    {
        return $this->hasMany(Attempt::class);
    }

    public function isAdmin()
    {
        return $this->role === 'admin';
    }

    public function badges()
    {
        $count = $this->attempts->count();

        $hasPerfectScore = false;
        foreach ($this->attempts as $attempt) {
            if ($attempt->score == $attempt->total) {
                $hasPerfectScore = true;
            }
        }

        $badges = [];
        if ($count >= 1) {
            $badges[] = ['First Step', 'Completed your first quiz'];
        }
        if ($hasPerfectScore) {
            $badges[] = ['Sharp Eye', 'Perfect score in a quiz'];
        }
        if ($count >= 3) {
            $badges[] = ['Persistent', 'Completed 3 quizzes'];
        }
        if ($this->points >= 200) {
            $badges[] = ['Scam Hunter', 'Earned 200+ points'];
        }
        return $badges;
    }
}
