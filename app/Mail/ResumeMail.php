<?php

namespace App\Mail;

use App\Models\Resume;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ResumeMail extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Candidate Data
     *
     * @var array
     */
    public $data;

    /**
     * Create a new message instance.
     */
    public function __construct(Resume $resume)
    {
        $this->data = $resume->toArray();
    }

    /**
     * Build the email.
     */
    public function build()
    {
        return $this->subject('New Candidate Information Form Submission')
            ->view('emails.resume')
            ->with([
                'data' => $this->data,
            ]);
    }
}
