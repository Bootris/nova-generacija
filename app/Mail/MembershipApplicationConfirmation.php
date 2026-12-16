<?php

namespace App\Mail;

use App\Models\MembershipApplication;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

/** Automatic confirmation to the applicant, in the language they used. */
class MembershipApplicationConfirmation extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public MembershipApplication $application)
    {
    }

    public function build()
    {
        return $this->subject(__('site.mail.join_subject'))
            ->view('emails.membership_application_confirmation');
    }
}
