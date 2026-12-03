<?php

namespace App\Mail;

use App\Models\WithdrawalRequest;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class WithdrawalStatusMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public WithdrawalRequest $withdrawal, public string $decision) {}

    public function build()
    {
        return $this->subject('Withdrawal request '.$this->decision)->markdown('emails.withdrawal-status');
    }
}
