<?php

namespace App\Mail;

use App\Models\Design;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class DesignReviewMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Design $design, public string $decision) {}

    public function build()
    {
        return $this->subject('Design review update: '.$this->design->title)->markdown('emails.design-review');
    }
}
