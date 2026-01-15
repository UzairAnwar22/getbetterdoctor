<?php

namespace App\Mail;

use Carbon\Carbon;
use App\Models\User;
use App\Models\Cases;
use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Queue\SerializesModels;
use Illuminate\Mail\Mailables\Envelope;

class CaseApprovedAndPaymentCaptureMail extends Mailable
{
    use Queueable, SerializesModels;

    protected $user;
    protected $order;
    protected $transaction;
    protected $case;

    /**
     * Create a new message instance.
     */
    public function __construct(User $user, Cases $case, Order $order)
    {
        $this->case = $case;
        $this->user = $user;
        $this->order = $order;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Order Received and Payment Confirmed',
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {

        $orderDetailsArray = [];
        foreach ($this->order->orderDetails as $detail) {
            $orderDetailsArray[] = [
                'product_name' => $detail->product_name,
                'product_form' => $detail->product_form,
                'dose' => $detail->dose,
                'frequency_times' => $detail->frequency_times,
                'frequency' => $detail->frequency,
                'no_of_months' => $detail->no_of_months,
                'shipping_frequency' => $detail->shipping_frequency,
                'doctor_visit_charges' => '$'.number_format($detail->doctor_visit_charges, 2),
                'doctor_visit_waived' => $detail->doctor_visit_waived,
                'price' => '$'.number_format($detail->price, 2),
                'amount' => '$'.number_format($detail->amount, 2),
                'sub_total' => '$'.number_format($detail->sub_total, 2),
                'net_amount' => '$'.number_format($detail->net_amount, 2),
            ];
        }


        return new Content(
            view: 'vendor.notifications.templates.order.approved',
            with: [
                'name' => $this->user->name,
                'orderNo' => $this->order->order_no,
                'orderDate' => Carbon::parse($this->order->created_date)->format('d M, Y H:i'),
                'orderDetails' => $orderDetailsArray,
                'totalAmount' => '$'.number_format($this->order->total_amount, 2),
                'shippingAddress' => [
                    'address' => $this->order->address,
                    'address2' => $this->order->address2,
                    'city' => $this->order->city,
                    'state' => $this->order->state,
                    'zipcode' => $this->order->zipcode,
                    'country' => $this->order->country
                ]
            ]
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    public function attachments(): array
    {
        return [];
    }
}
