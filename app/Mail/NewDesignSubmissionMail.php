<?php

namespace App\Mail;

use App\Models\Design;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class NewDesignSubmissionMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Design $design, public bool $resubmission = false) {}

    public function build()
    {
        return $this->subject(($this->resubmission ? 'Design resubmitted' : 'New design submission').': '.$this->design->title)
            ->markdown('emails.new-design-submission');
    }
}
