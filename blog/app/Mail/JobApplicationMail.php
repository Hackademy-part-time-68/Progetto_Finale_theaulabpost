<?php

namespace App\Mail;

use App\Models\JobApplication;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Storage;

class JobApplicationMail extends Mailable
{
    use Queueable, SerializesModels;

    public JobApplication $application;

    /**
     * Create a new message instance.
     */
    public function __construct(JobApplication $application)
    {
        $this->application = $application;
    }

    /**
     * Build the message.
     */
    public function build(): self
    {
        $mail = $this->subject('Nuova candidatura: ' . $this->application->name)
            ->view('emails.job-application');

        if ($this->application->cv_path) {
            $mail->attach(Storage::disk('public')->path($this->application->cv_path));
        }

        return $mail;
    }
}