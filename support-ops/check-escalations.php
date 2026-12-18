
#!/usr/bin/env php
<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Contracts\Console\Kernel;
use Carbon\Carbon;

$projectDir = __DIR__ . '/ticket-system-main';

// Load Laravel
require $projectDir . '/vendor/autoload.php';

$app = require $projectDir . '/bootstrap/app.php';

$app->make(Kernel::class)->bootstrap();

echo "\n========================================\n";
echo "       TICKET ESCALATION MONITOR\n";
echo "========================================\n\n";

try {

    // Find high-priority tickets open for more than 24 hours
    $tickets = DB::table('tickets')
        ->where('priority', 'high')
        ->where('status', 'open')
        ->where('created_at', '<=', now()->subHours(24))
        ->orderBy('created_at', 'asc')
        ->get();

    if ($tickets->isEmpty()) {

        echo "No escalation alerts found.\n";
        echo "All tickets are within the 24-hour limit.\n";

        exit(0);
    }

    echo "ALERT: {$tickets->count()} overdue ticket(s) found!\n\n";

    foreach ($tickets as $ticket) {

        $hoursOpen = Carbon::parse($ticket->created_at)
            ->diffInHours(now());

        echo "Ticket ID: {$ticket->id}\n";
        echo "Customer: {$ticket->customer_name}\n";
        echo "Priority: {$ticket->priority}\n";
        echo "Status: {$ticket->status}\n";
        echo "Open for: {$hoursOpen} hours\n";
        echo "Issue: {$ticket->issue_description}\n";

        echo "----------------------------------------\n";
    }

    // Mock email notification
    echo "\n========== MOCK EMAIL ALERT ==========\n";

    echo "To: support-manager@example.com\n";
    echo "Subject: High Priority Ticket Escalation\n";

    echo "Message: {$tickets->count()} high-priority tickets "
        . "have been open for more than 24 hours.\n";

    echo "======================================\n";

} catch (Throwable $e) {

    echo "ERROR: Unable to check escalations.\n";
    echo $e->getMessage() . "\n";

    exit(1);
}
