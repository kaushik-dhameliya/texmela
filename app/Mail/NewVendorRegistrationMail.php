<?php

namespace App\Mail;

use App\Models\VendorProfile;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class NewVendorRegistrationMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public VendorProfile $profile) {}

    public function build()
    {
        return $this->subject('New vendor registration: '.$this->profile->store_name)
            ->markdown('emails.new-vendor-registration');
    }
}
