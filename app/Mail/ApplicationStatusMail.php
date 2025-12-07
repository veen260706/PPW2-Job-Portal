<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use App\Models\Application;

class ApplicationStatusMail extends Mailable
{
    use Queueable, SerializesModels;

    public $application;
    public $status;

    public function __construct(Application $application, $status)
    {
        $this->application = $application;
        $this->status = strtolower($status); // Pastikan lowercase
    }

    public function build()
    {
        return $this->subject('Status Lamaran Kamu: ' . ucfirst($this->status))
                    ->markdown('emails.application_status');
    }
}