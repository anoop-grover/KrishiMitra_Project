<?php

namespace App\Mail;

use App\Models\PestReport;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class PestReportMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public PestReport $report) {}

    public function build(): self
    {
        return $this->subject('Pest report: '.$this->report->pest_name)->view('emails.pest-report');
    }
}
