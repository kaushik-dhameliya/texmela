<?php

namespace App\Mail;

use App\Models\KycDocument;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class KycReviewMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public KycDocument $document, public string $decision) {}

    public function build()
    {
        return $this->subject('KYC verification update: '.$this->decision)->markdown('emails.kyc-review');
    }
}
