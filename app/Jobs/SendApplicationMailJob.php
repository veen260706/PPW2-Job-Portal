<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;
use App\Mail\JobAppliedMail;
use App\Models\Application;

class SendApplicationMailJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $application;

    public function __construct(Application $application)
    {
        $this->application = $application; // ← object
    }

    public function handle()
    {
        $application = $this->application;

        // kirim ke user
        Mail::to($application->user->email)
            ->send(new JobAppliedMail(
                $application->job,
                $application->user,
                $application
            ));

        // kalau mau kirim ke admin
        Mail::to('admin@example.com')
            ->send(new JobAppliedMail(
                $application->job,
                $application->user,
                $application
            ));
    }
}