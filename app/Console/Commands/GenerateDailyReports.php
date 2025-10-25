<?php

namespace App\Console\Commands;

use App\Models\User;
use App\Models\Branch;
use App\Models\DailyReport;
use Illuminate\Console\Command;
use App\Models\LaundryTransaction;

class GenerateDailyReports extends Command
{
    protected $signature = 'reports:generate-daily';
    protected $description = 'Generate daily reports for each branch';

    public function handle()
    {
        $date = now()->toDateString();
        $branches = Branch::all();

        foreach ($branches as $branch) {
            $transactions = LaundryTransaction::where('branch_id', $branch->id)
                ->whereDate('created_at', $date)
                ->get();

            DailyReport::updateOrCreate(
                [
                    'branch_id' => $branch->id,
                    'report_date' => $date,
                ],
                [
                    'user_id' => $branch->users()->where('role', 'staff')->first()->id ?? User::where('role', 'admin')->first()->id,
                    'total_orders' => $transactions->count(),
                    'total_sales' => $transactions->sum('amount'),
                    'notes' => 'Auto-generated report',
                ]
            );
        }

        $this->info('Daily reports generated successfully.');
    }
}