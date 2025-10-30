<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Loan;
use App\Models\FinePolicy;
use App\Models\Fine;
use Carbon\Carbon;

class CalculateFines extends Command
{
    protected $signature = 'fines:calculate';
    protected $description = 'Calculate overdue fines automatically';

    public function handle()
    {
        $policy = FinePolicy::where('active', true)->first();

        if (!$policy) {
            $this->error('No active Fine Policy found.');
            return Command::FAILURE;
        }

        $loans = Loan::where('status', 'borrowed')
            ->whereDate('due_date', '<', Carbon::today())
            ->get();

        foreach ($loans as $loan) {
            $overdueDays = Carbon::parse($loan->due_date)->diffInDays(Carbon::today());

            $totalFine = min($overdueDays * $policy->per_day, $policy->max_per_loan);

            if ($totalFine > 0) {
                Fine::create([
                    'loan_id' => $loan->id,
                    'amount' => $totalFine,
                    'description' => "Overdue {$overdueDays} days",
                ]);

                $loan->update([
                    'status' => 'overdue',
                    'total_fine_amount' => $totalFine
                ]);
            }
        }

        $this->info('Fines calculation completed successfully.');
        return Command::SUCCESS;
    }
}

