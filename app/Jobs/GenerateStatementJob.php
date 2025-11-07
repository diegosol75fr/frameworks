<?php

namespace App\Jobs;

use App\Models\Rightsholder;
use App\Models\Statement;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Storage;

class GenerateStatementJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(
        public Rightsholder $rightsholder,
        public string $periodStart,
        public string $periodEnd
    ) {}

    public function handle(): void
    {
        // Get allocations for this rightsholder in the period
        $allocations = \App\Models\Allocation::where('rightsholder_id', $this->rightsholder->id)
            ->whereHas('royaltyLine.royaltyReport', function ($query) {
                $query->whereBetween('period_start', [$this->periodStart, $this->periodEnd])
                      ->orWhereBetween('period_end', [$this->periodStart, $this->periodEnd]);
            })
            ->with(['royaltyLine.film', 'royaltyLine.royaltyReport'])
            ->get();

        // Calculate totals
        $totalAmount = $allocations->sum('amount');
        $currency = $allocations->first()?->currency ?? 'USD';

        // Generate PDF
        $pdf = Pdf::loadView('statements.default', [
            'rightsholder' => $this->rightsholder,
            'allocations' => $allocations,
            'periodStart' => $this->periodStart,
            'periodEnd' => $this->periodEnd,
            'totalAmount' => $totalAmount,
            'currency' => $currency,
        ]);

        // Save PDF
        $filename = "statement_{$this->rightsholder->id}_{$this->periodStart}_{$this->periodEnd}.pdf";
        $path = "statements/{$filename}";
        Storage::disk('public')->put($path, $pdf->output());

        // Create statement record
        Statement::create([
            'rightsholder_id' => $this->rightsholder->id,
            'period_start' => $this->periodStart,
            'period_end' => $this->periodEnd,
            'total_amount' => $totalAmount,
            'currency' => $currency,
            'pdf_path' => $path,
        ]);
    }
}
