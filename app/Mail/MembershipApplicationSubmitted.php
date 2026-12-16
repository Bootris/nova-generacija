<?php

namespace App\Mail;

use App\Models\MembershipApplication;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

/** Sent to the association when someone submits the "Pridruži se" form. */
class MembershipApplicationSubmitted extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public MembershipApplication $application)
    {
    }

    public function build()
    {
        return $this->subject('Nova prijava: ' . $this->application->full_name)
            ->replyTo($this->application->email, $this->application->full_name)
            ->view('emails.membership_application');
    }
}
