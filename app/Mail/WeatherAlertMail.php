<?php

namespace App\Mail;

use App\Models\WeatherAdvisory;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class WeatherAlertMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public WeatherAdvisory $weather) {}

    public function build(): self
    {
        return $this->subject('Weather warning: '.$this->weather->district)->view('emails.weather-alert');
    }
}
