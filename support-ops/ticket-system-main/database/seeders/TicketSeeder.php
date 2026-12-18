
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
                'issue_description' => 'Customer attempted to place an order for LKR 12,500. The payment gateway displayed a payment failed message, but the amount was deducted from the customer bank account. Customer has provided the transaction reference and requests an investigation.',
                'priority' => 'high',
                'status' => 'open',
            ],
            [
                'customer_name' => 'Nuwan Thushara',
                'issue_description' => 'Order #ORD-10234 was expected to arrive three days ago, but the shipment tracking page still shows the package as being processed at the distribution center. Customer contacted support requesting an updated delivery estimate.',
                'priority' => 'high',
                'status' => 'open',
            ],
            [
                'customer_name' => 'Kamal Deshappriya',
                'issue_description' => 'Customer ordered a black wireless keyboard but received a white wired keyboard instead. The delivered product does not match the order confirmation. Customer requests a replacement with the correct item.',
                'priority' => 'medium',
                'status' => 'open',
            ],
            [
                'customer_name' => 'Dilani Perera',
                'issue_description' => 'Customer cannot log into the account despite entering the correct email and password. The application displays an invalid credentials message. Customer has already attempted the password reset process without success.',
                'priority' => 'medium',
                'status' => 'open',
            ],
            [
                'customer_name' => 'Ashan Fernando',
                'issue_description' => 'Customer successfully placed order #ORD-10235, and the payment was completed. However, the order confirmation email has not arrived. Customer checked the spam folder and confirmed that the email address is correct.',
                'priority' => 'low',
                'status' => 'open',
            ],
            [
                'customer_name' => 'Sewwandi Silva',
                'issue_description' => 'Customer cancelled order #ORD-10236 before shipment. The order status indicates cancelled, but the refund has not been credited to the original payment method after seven business days. Customer requests a refund status update.',
                'priority' => 'high',
                'status' => 'open',
            ],
            [
                'customer_name' => 'Ravindu Jayasinghe',
                'issue_description' => 'Multiple customers are reporting an Internal Server Error (HTTP 500) when accessing the checkout page. The issue occurs after clicking the Proceed to Checkout button. This appears to be a potential application-side issue requiring technical investigation.',
                'priority' => 'high',
                'status' => 'open',
            ],
            [
                'customer_name' => 'Ishara Wijesinghe',
                'issue_description' => 'Customer reports being charged twice for a single order. Both transactions appear in the bank statement with identical amounts and similar timestamps. Customer has shared transaction references and requests verification and reversal of the duplicate charge.',
                'priority' => 'high',
                'status' => 'open',
            ],
            [
                'customer_name' => 'Kasun Madushanka',
                'issue_description' => 'Customer ordered three products, but only two were included in the delivered package. The invoice and order confirmation clearly list all three items. Customer requests investigation and delivery of the missing product.',
                'priority' => 'medium',
                'status' => 'open',
            ],
            [
                'customer_name' => 'Hasini Rathnayake',
                'issue_description' => 'Customer requested a password reset, but the reset link received by email redirects to an expired token page. The issue persists after requesting multiple password reset emails. Customer is unable to access the account.',
                'priority' => 'medium',
                'status' => 'open',
            ],
            [
                'customer_name' => 'Dinesh Kumara',
                'issue_description' => 'Customer noticed that the generated invoice contains an incorrect billing address and an incorrect total amount. The actual order total is LKR 8,750, while the invoice displays LKR 9,250. Customer requests a corrected invoice.',
                'priority' => 'medium',
                'status' => 'open',
            ],
            [
                'customer_name' => 'Thilini Fernando',
                'issue_description' => 'Shipment tracking information for order #ORD-10240 has not been updated for five days. The tracking page continues to display the same dispatch status. Customer requests confirmation of the current shipment location.',
                'priority' => 'low',
                'status' => 'open',
            ],
            [
                'customer_name' => 'Mohamed Rizwan',
                'issue_description' => 'Customer entered a valid promotional discount code during checkout, but the system displays a coupon invalid message. The coupon is advertised as valid until the end of the month and the order meets the minimum purchase requirement.',
                'priority' => 'low',
                'status' => 'open',
            ],
            [
                'customer_name' => 'Piumi Abeysekara',
                'issue_description' => 'Customer reports that the account order history page displays orders belonging to a previous transaction that the customer does not recognize. Customer is concerned about incorrect account data and requests an investigation.',
                'priority' => 'high',
                'status' => 'open',
            ],
            [
                'customer_name' => 'Chathura Bandara',
                'issue_description' => 'Order #ORD-10242 is marked as delivered in the application, but the customer confirms that no package was received at the delivery address. Customer checked with household members and neighbors without locating the package.',
                'priority' => 'high',
                'status' => 'open',
            ],
        ];

        foreach ($tickets as $ticket) {
            Ticket::create($ticket);
        }
    }
}
