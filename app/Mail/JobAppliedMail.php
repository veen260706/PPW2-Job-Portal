<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class JobAppliedMail extends Mailable
{
    use Queueable, SerializesModels;

    public $job;
    public $user;
    public $application;

    public function __construct($job, $user, $application)
    {
        $this->job = $job;
        $this->user = $user;
        $this->application = $application; // ← FIX PALING PENTING
    }

    public function build()
    {
        $cvUrl = asset('storage/' . $this->application->cv);

        return $this->subject('Your Application Has Been Submitted')
            ->view('emails.job_applied')
            ->with([
                'job'  => $this->job,
                'user' => $this->user,
                'cvUrl'=> $cvUrl,
            ]);
    }
}