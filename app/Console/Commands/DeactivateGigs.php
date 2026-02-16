<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Gig;
use Illuminate\Support\Facades\Log;

class DeactivateGigs extends Command
{
    protected $signature = 'gigs:deactivate';
    protected $description = 'Deactivate gigs that are expired or reached submission limit';

  public function handle()
{

    $updated = false;

    $gigs = \App\Gig::where('gigstatus', 1)->get();

    foreach ($gigs as $gig) {

        // Expired
        if ($gig->expire_date && now()->greaterThan($gig->expire_date)) {
            $gig->update(['gigstatus' => 0]);

            $this->line("❌ {$gig->campaign_title} — expired");
            $updated = true;
            continue;
        }

        // Limit reached
        if (
            $gig->submission_limit > 0 &&
            $gig->total_applicants >= $gig->submission_limit
        ) {
            $gig->update(['gigstatus' => 0]);

            $this->line("❌ {$gig->campaign_title} — limit reached");
            $updated = true;
        }
    }

    if (!$updated) {
        $this->line("ℹ️ No changes");
    }

}

}
