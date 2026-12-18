<?php

namespace App\Console\Commands;

use App\Models\Ticket;
use Carbon\Carbon;
use Illuminate\Console\Command;

class TicketsReport extends Command
{
    protected $signature = 'tickets:report {--csv : Export the report to a CSV file}';

    protected $description = 'Generate a ticket statistics and performance report';

    public function handle(): int
    {
        $totalTickets = Ticket::count();

        $openTickets = Ticket::where('status', 'open')->count();

        $closedTickets = Ticket::where('status', 'closed')->count();

        // Count open tickets by priority
        $priorityCounts = Ticket::where('status', 'open')
            ->selectRaw('priority, COUNT(*) as total')
            ->groupBy('priority')
            ->pluck('total', 'priority');

        // Calculate average resolution time for closed tickets.
        // updated_at is used as an approximate closing time.
        $closedRecords = Ticket::where('status', 'closed')
            ->whereNotNull('created_at')
            ->whereNotNull('updated_at')
            ->get(['created_at', 'updated_at']);

        $averageResolutionHours = null;

        if ($closedRecords->isNotEmpty()) {
            $totalResolutionSeconds = $closedRecords->sum(
                fn ($ticket) => max(
                    0,
                    Carbon::parse($ticket->created_at)
                        ->diffInSeconds(Carbon::parse($ticket->updated_at))
                )
            );

            $averageResolutionHours =
                $totalResolutionSeconds / $closedRecords->count() / 3600;
        }

        // Find the oldest open high-priority ticket
        $oldestHighPriority = Ticket::where('status', 'open')
            ->where('priority', 'high')
            ->orderBy('created_at', 'asc')
            ->first();

        $oldestTicketAge = null;

        if ($oldestHighPriority) {
            $oldestTicketAge = Carbon::parse(
                $oldestHighPriority->created_at
            )->diffInHours(now());
        }

        // Display report
        $this->newLine();
        $this->info('==========================================');
        $this->info('       CUSTOMER SUPPORT TICKET REPORT');
        $this->info('==========================================');

        $this->table(
            ['Metric', 'Value'],
            [
                ['Total Tickets', $totalTickets],
                ['Open Tickets', $openTickets],
                ['Closed Tickets', $closedTickets],
                [
                    'Average Resolution Time',
                    $averageResolutionHours !== null
                        ? number_format($averageResolutionHours, 2) . ' hours'
                        : 'No closed tickets available',
                ],
            ]
        );

        $this->newLine();
        $this->info('OPEN TICKETS BY PRIORITY');

        $this->table(
            ['Priority', 'Open Tickets'],
            [
                ['High', $priorityCounts->get('high', 0)],
                ['Medium', $priorityCounts->get('medium', 0)],
                ['Low', $priorityCounts->get('low', 0)],
            ]
        );

        $this->newLine();
        $this->info('OLDEST OPEN HIGH-PRIORITY TICKET');

        if ($oldestHighPriority) {
            $this->line('Ticket ID: ' . $oldestHighPriority->id);
            $this->line('Customer: ' . $oldestHighPriority->customer_name);
            $this->line('Age: ' . number_format($oldestTicketAge, 2) . ' hours');
        } else {
            $this->line('No open high-priority tickets found.');
        }

        // Optional CSV export
        if ($this->option('csv')) {
            $this->exportCsv([
                ['Total Tickets', $totalTickets],
                ['Open Tickets', $openTickets],
                ['Closed Tickets', $closedTickets],
                [
                    'Average Resolution Time (Hours)',
                    $averageResolutionHours !== null
                        ? round($averageResolutionHours, 2)
                        : 'N/A',
                ],
                ['Open High Priority', $priorityCounts->get('high', 0)],
                ['Open Medium Priority', $priorityCounts->get('medium', 0)],
                ['Open Low Priority', $priorityCounts->get('low', 0)],
                [
                    'Oldest Open High Priority Ticket ID',
                    $oldestHighPriority?->id ?? 'N/A',
                ],
                [
                    'Oldest Open High Priority Age (Hours)',
                    $oldestTicketAge !== null
                        ? round($oldestTicketAge, 2)
                        : 'N/A',
                ],
            ]);
        }

        $this->newLine();
        $this->info('Report generation completed.');

        return self::SUCCESS;
    }

    private function exportCsv(array $reportData): void
    {
        $directory = storage_path('app/reports');

        if (!is_dir($directory)) {
            mkdir($directory, 0755, true);
        }

        $filename = 'tickets-report-' . now()->format('Y-m-d_H-i-s') . '.csv';

        $filePath = $directory . '/' . $filename;

        $file = fopen($filePath, 'w');

        if ($file === false) {
            $this->error('Unable to create CSV report.');

            return;
        }

        fputcsv($file, ['Report Metric', 'Value']);

        foreach ($reportData as $row) {
            fputcsv($file, $row);
        }

        fclose($file);

        $this->info('CSV report saved: ' . $filePath);
    }
}
