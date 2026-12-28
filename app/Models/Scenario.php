<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Scenario extends Model
{
    protected $fillable = ['type', 'title', 'sender', 'url', 'content', 'is_scam', 'explanation', 'active'];
    protected $casts = ['is_scam' => 'boolean', 'active' => 'boolean'];

    public const TYPES = [
        'sms'     => ['label' => 'SMS', 'tip' => 'Never tap links in unexpected SMS messages and never reply with your PIN or OTP.'],
        'email'   => ['label' => 'Email', 'tip' => 'Check the sender domain carefully and never open unexpected attachments.'],
        'website' => ['label' => 'Website', 'tip' => 'Check the full URL and the padlock (https). Type the bank address yourself.'],
        'call'    => ['label' => 'Phone call', 'tip' => 'Banks never ask for your PIN, CVV or OTP by phone. Hang up and call the number on your card.'],
    ];

    public function answers()
    {
        return $this->hasMany(AttemptAnswer::class);
    }
}
