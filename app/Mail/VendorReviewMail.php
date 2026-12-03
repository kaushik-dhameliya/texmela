<?php

namespace App\Mail;

use App\Models\VendorProfile;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class VendorReviewMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public VendorProfile $profile, public string $decision) {}

    public function build()
    {
        return $this->subject('Vendor profile review: '.$this->decision)->markdown('emails.vendor-review');
    }
}
