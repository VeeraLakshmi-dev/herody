<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use GuzzleHttp\Client;
use Illuminate\Support\Facades\DB;

class FetchConversions extends Command
{
    protected $signature = 'conversions:fetch';
    protected $description = 'Fetch conversions from Trackier API and store them';

    public function handle()
    {
        $apiKey = "675c1ad42f98baba43c39c0f99b675c1ad42f9b6";
        $start  = "2025-08-10 00:00:00";
        $end    = "2025-12-28 23:59:59";
        $intervalDays = 7;

        $url = "https://api.trackier.com/v2/network/conversions";
        $client = new Client(['timeout' => 30, 'connect_timeout' => 10]);

        $currentStart = $start;
        $inserted = 0;
        $skipped = 0;

        while (strtotime($currentStart) < strtotime($end)) {
            $currentEnd = date('Y-m-d 23:59:59', strtotime("+$intervalDays days", strtotime($currentStart)));
            if (strtotime($currentEnd) > strtotime($end)) {
                $currentEnd = $end;
            }

            try {
                $response = $client->request('GET', $url, [
                    'query' => [
                        'apiKey'   => $apiKey,
                        'start'    => $currentStart,
                        'end'      => $currentEnd,
                        'fields[]' => ['publisher_id', 'p2', 'click_id', 'payout', 'campaign_id'],
                    ]
                ]);

                $body = json_decode($response->getBody(), true);
                $records = $body['conversions'] ?? ($body['data'] ?? []);
                $filtered = array_filter($records, fn($c) => isset($c['publisher_id']) && $c['publisher_id'] == 2);

                if (!empty($filtered)) {
                    $clickIds = array_column($filtered, 'click_id');
                    $existing = DB::table('conversions')->whereIn('click_id', $clickIds)->pluck('click_id')->toArray();
                    $existing = array_flip($existing);

                    $toInsert = [];
                    $userUpdates = [];

                    foreach ($filtered as $conversion) {
                        $userId     = $conversion['p2'] ?? null;
                        $clickId    = $conversion['click_id'] ?? null;
                        $payout     = $conversion['payout'] ?? 0;
                        $campaignId = $conversion['campaign_id'] ?? null;

                        if (empty($userId) || empty($clickId) || isset($existing[$clickId])) {
                            $skipped++;
                            continue;
                        }

                        $toInsert[] = [
                            'publisher_id' => $conversion['publisher_id'],
                            'user_id'      => $userId,
                            'click_id'     => $clickId,
                            'payout'       => $payout,
                            'campaign_id'  => $campaignId,
                            'created_at'   => now(),
                            'updated_at'   => now(),
                        ];

                        if (!isset($userUpdates[$userId])) {
                            $userUpdates[$userId] = 0;
                        }
                        $userUpdates[$userId] += $payout;
                    }

                    if (!empty($toInsert)) {
                        foreach (array_chunk($toInsert, 1000) as $chunk) {
                            DB::table('conversions')->insert($chunk);
                        }
                        $inserted += count($toInsert);
                    }

                    foreach ($userUpdates as $userId => $amount) {
                        DB::table('users')->where('id', $userId)->increment('balance', $amount);
                    }
                }
            } catch (\Exception $e) {
                \Log::error("Trackier API error: " . $e->getMessage());
            }

            $currentStart = date('Y-m-d 00:00:00', strtotime("+1 second", strtotime($currentEnd)));
        }

        $this->info("Inserted: $inserted | Skipped: $skipped");
    }
}
