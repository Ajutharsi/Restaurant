<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;


class ContactMail extends Mailable
{
    use Queueable, SerializesModels;

    
    public $data;

    public function __construct($data)
    {
        $this->data = $data;
    }


    public function build()

    {

        return $this->subject('Contact US '. $this->data->subject)

                    ->view('Email.Contact')
                    ->with(['data' => $this->data]);

    }
    /**
     * Get the message envelope.
     *
     * @return \Illuminate\Mail\Mailables\Envelope
     */
   
    /**
     * Get the attachments for the message.
     *
     * @return array
     */
    

}
