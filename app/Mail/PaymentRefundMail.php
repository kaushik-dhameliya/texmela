<?php

namespace App\Mail;

use App\Models\PaymentTransaction;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class PaymentRefundMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public PaymentTransaction $payment, public string $reason) {}

    public function build()
    {
        return $this->subject('Your TexMela payment has been refunded')->markdown('emails.payment-refund');
    }
}
