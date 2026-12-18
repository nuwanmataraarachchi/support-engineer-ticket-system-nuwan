<?php

namespace Database\Seeders;

use App\Models\Ticket;
use Illuminate\Database\Seeder;

class TicketSeeder extends Seeder
{
    public function run(): void
    {
        $tickets = [
            [
                'customer_name' => 'Tharindu Gamage',
                'issue_description' => 'My card was charged twice for order #10482, but I only received one order confirmation.',
                'priority' => 'high',
                'status' => 'open',
            ],
            [
                'customer_name' => 'Nuwan Thushara',
                'issue_description' => 'My package is three days late and the tracking page has not updated since Monday.',
                'priority' => 'medium',
                'status' => 'open',
            ],
            [
                'customer_name' => 'Kamal Deshppriya',
                'issue_description' => 'I received the blue headphones instead of the black pair shown on my order.',
                'priority' => 'low',
                'status' => 'closed',
            ],
            [
                'customer_name' => 'Ayesha Perera',
                'issue_description' => 'I cannot reset my password because the verification email never arrives.',
                'priority' => 'medium',
                'status' => 'open',
            ],
            [
                'customer_name' => 'Daniel Fernando',
                'issue_description' => 'Please cancel order #10517; I placed it by mistake less than an hour ago.',
                'priority' => 'medium',
                'status' => 'closed',
            ],
            [
                'customer_name' => 'Maya Silva',
                'issue_description' => 'The refund for my returned item was approved last week but has not appeared on my card.',
                'priority' => 'high',
                'status' => 'open',
            ],
            [
                'customer_name' => 'Ravi Jayasinghe',
                'issue_description' => 'The discount code WELCOME10 is not being applied at checkout, although it has not expired.',
                'priority' => 'low',
                'status' => 'open',
            ],
            [
                'customer_name' => 'Ishara Wijesinghe',
                'issue_description' => 'My account shows two active subscriptions, and I would like to confirm that I am only being billed once.',
                'priority' => 'high',
                'status' => 'open',
            ],
            [
                'customer_name' => 'Oliver Martin',
                'issue_description' => 'The item arrived with a cracked screen. Please let me know how to arrange a replacement.',
                'priority' => 'high',
                'status' => 'closed',
            ],
            [
                'customer_name' => 'Fatima Rahman',
                'issue_description' => 'I need to update the delivery address for order #10529 before it ships.',
                'priority' => 'medium',
                'status' => 'open',
            ],
            [
                'customer_name' => 'Kasun Bandara',
                'issue_description' => 'I was charged the monthly plan price after cancelling my subscription before the renewal date.',
                'priority' => 'high',
                'status' => 'open',
            ],
            [
                'customer_name' => 'Sophie Chen',
                'issue_description' => 'The product page says this model supports Bluetooth, but I cannot pair it with my phone.',
                'priority' => 'medium',
                'status' => 'closed',
            ],
            [
                'customer_name' => 'Dinesh Kumar',
                'issue_description' => 'I cannot download the invoice for my completed order; the download button returns an error.',
                'priority' => 'low',
                'status' => 'open',
            ],
            [
                'customer_name' => 'Amara Lewis',
                'issue_description' => 'The parcel was marked delivered, but it is not at my door or with the building reception.',
                'priority' => 'high',
                'status' => 'open',
            ],
            [
                'customer_name' => 'Noah Roberts',
                'issue_description' => 'Please change the email address on my account; I no longer have access to the old one.',
                'priority' => 'medium',
                'status' => 'closed',
            ],
        ];

        foreach ($tickets as $ticket) {
            Ticket::firstOrCreate($ticket);
        }
    }
}
