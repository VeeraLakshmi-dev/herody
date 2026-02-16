<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use GuzzleHttp\Client;

class ConversionController extends Controller
{
    public function fetchConversions()
    {
        $apiKey = "675c1ad42f98baba43c39c0f99b675c1ad42f9b6";
        $url = "https://api.trackier.com/v2/network/conversions";
        $client = new Client();

        $start = date('Y-m-d H:i:s', strtotime('-30 days'));
        $end   = now()->format('Y-m-d H:i:s');

        $inserted = [];
        $skipped  = [];

        try {
            $response = $client->request('GET', $url, [
                'query' => [
                    'apiKey'   => $apiKey,
                    'start'    => $start,
                    'end'      => $end,
                    'fields[]' => ['publisher_id', 'p2', 'click_id', 'payout', 'campaign_id'],
                ]
            ]);

            $body = json_decode($response->getBody(), true);
            $records = $body['conversions'] ?? ($body['data'] ?? $body);

            $filtered = array_values(array_filter($records, fn($c) =>
                isset($c['publisher_id']) && $c['publisher_id'] == 2
            ));

            foreach ($filtered as $conversion) {
                $userId     = $conversion['p2'] ?? null;
                $clickId    = $conversion['click_id'] ?? null;
                $payout     = $conversion['payout'] ?? 0;
                $campaignId = $conversion['campaign_id'] ?? null;

                if (empty($clickId) || empty($userId) || empty($campaignId)) {
                    $skipped[] = [
                        'reason' => 'Missing required fields',
                        'data'   => $conversion
                    ];
                    continue;
                }

                $exists = DB::table('conversions')->where('click_id', $clickId)->exists();
                if ($exists) {
                    $skipped[] = [
                        'reason' => 'Duplicate click_id',
                        'data'   => $conversion
                    ];
                    continue;
                }

                $offerclick = DB::table('offer_clicks')
                    ->where('campaign_id', $campaignId)
                    ->where('p2', $userId)
                    ->first();

                if (!$offerclick) {
                    $skipped[] = [
                        'reason' => "No matching offer_click for campaign=$campaignId & p2=$userId",
                        'data'   => $conversion
                    ];
                    continue;
                }

                // Insert
                DB::table('conversions')->insert([
                    'publisher_id' => $conversion['publisher_id'],
                    'user_id'      => $offerclick->p2,
                    'click_id'     => $clickId,
                    'payout'       => $payout,
                    'campaign_id'  => $campaignId,
                    'created_at'   => now(),
                    'updated_at'   => now(),
                ]);

                $inserted[] = $conversion;
            }

            return response()->json([
                'inserted_count' => count($inserted),
                'skipped_count'  => count($skipped),
                'inserted'       => $inserted,
                'skipped'        => $skipped,
                'message'        => 'Processed conversions'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'error' => 'API Error',
                'message' => $e->getMessage()
            ], 500);
        }
    }
}
