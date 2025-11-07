<?php

namespace App\Jobs;

use App\Models\Allocation;
use App\Models\RoyaltyLine;
use App\Models\RoyaltyReport;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class AllocateRoyaltiesJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(
        public RoyaltyReport $report
    ) {}

    public function handle(): void
    {
        // Get all royalty lines for this report
        $royaltyLines = $this->report->royaltyLines;

        foreach ($royaltyLines as $line) {
            // Get rightsholders for this film with their shares
            $rightsholders = $line->film->rightsholders;

            foreach ($rightsholders as $rightsholder) {
                $sharePercent = $rightsholder->pivot->share_percent;
                $allocatedAmount = ($line->net_amount * $sharePercent) / 100;

                Allocation::create([
                    'royalty_line_id' => $line->id,
                    'rightsholder_id' => $rightsholder->id,
                    'amount' => $allocatedAmount,
                    'currency' => $line->currency,
                ]);
            }
        }

        // Update report status
        $this->report->update(['status' => 'allocated']);
    }
}
