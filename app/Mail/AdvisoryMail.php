<?php

namespace App\Mail;

use App\Models\Advisory;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class AdvisoryMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Advisory $advisory) {}

    public function build(): self
    {
        return $this->subject($this->advisory->title)->view('emails.advisory');
    }
}
