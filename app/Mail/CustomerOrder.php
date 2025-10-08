<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use Barryvdh\DomPDF\Facade\Pdf;

class CustomerOrder extends Mailable
{
    use Queueable, SerializesModels;

    public $order;
    public $items;

    public function __construct($order, $items)
    {
        $this->order = $order;
        $this->items = $items;
    }


    // public function build()
    // {
    //     return $this->subject('Order Booking Confirmation - ' . $this->order->ReferenceNo)
    //                 ->view('Email.CustomerOrder');
    // }



    public function build()
    {
        $pdf = Pdf::loadView('Pdf.invoice', [
            'order' => $this->order,
            'items' => $this->items
        ]);

        return $this->subject('Your Invoice')
                    ->view('Pdf.invoice')
                    ->attachData($pdf->output(), "invoice.pdf", [
                        'mime' => 'application/pdf',
                    ]);
    }

    
   
    
}
