<?php

namespace App\Mail;

use App\Models\DesignFile;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class DesignFileReviewMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public DesignFile $file, public string $decision) {}

    public function build()
    {
        return $this->subject('Design file review: '.$this->file->original_name)->markdown('emails.design-file-review');
    }
}
