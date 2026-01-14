<?php

namespace App\Jobs;

use App\Models\ScheduledReport;
use App\Services\ReportGenerator;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;

class SendScheduledReport implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 3;
    public int $backoff = 60;

    public function __construct(
        public ScheduledReport $report
    ) {
        $this->onQueue('default');
    }

    public function handle(ReportGenerator $generator): void
    {
        // Generate the report
        $reportContent = $generator->generate($this->report);

        // Send to each recipient
        foreach ($this->report->recipients as $email) {
            Mail::send([], [], function ($message) use ($email, $reportContent) {
                $message->to($email)
                    ->subject($this->report->name . ' - ' . now()->format('M d, Y'))
                    ->html($reportContent['html']);

                if (isset($reportContent['attachment'])) {
                    $message->attachData(
                        $reportContent['attachment']['content'],
                        $reportContent['attachment']['filename'],
                        ['mime' => $reportContent['attachment']['mime']]
                    );
                }
            });
        }

        // Update report status
        $this->report->update(['last_sent_at' => now()]);
        $this->report->calculateNextScheduledAt();
    }

    public function failed(\Throwable $exception): void
    {
        // Log the failure but don't stop future reports
        \Log::error('Scheduled report failed', [
            'report_id' => $this->report->id,
            'error' => $exception->getMessage(),
        ]);
    }
}
