<?php

namespace App\Http\Controllers\API;
use App\Http\Controllers\Controller;
use App\User;
use App\Transition;
use Illuminate\Http\Request;
use GuzzleHttp\Client;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class TrackierController extends Controller
{
    public function getTrackingLink($campaignId, $publisherId, $userId)
    {
        $apiKey = "675c1ad42f98baba43c39c0f99b675c1ad42f9b6";

        $url = "https://api.trackier.com/v2/trackingLink/$campaignId/$publisherId?apiKey=$apiKey";

        try {
            $client = new Client();
            $response = $client->get($url);

            $responseData = json_decode($response->getBody(), true);

            if (isset($responseData['success']) && $responseData['success']) {
                // Append userId
                $finalUrl = $responseData['url'] . "&p2=" . $userId;

                return response()->json([
                    'success'     => true,
                    'campaignId'  => $campaignId,
                    'publisherId' => $publisherId,
                    'userId'      => $userId,
                    'url'         => $finalUrl,
                    'shortLink'   => $responseData['shortLink'] ?? null
                ]);
            }

            return response()->json([
                'success' => false,
                'message' => 'Error generating link',
                'trackier_response' => $responseData
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ]);
        }
    }
    
    public function sendEvent($userId, Request $request)
    {
        try {
            $payload = [
                "app_token"        => "fd5fa56d-d527-4e8c-b0d5-dd95bca5643b",
                "s2s_key"          => "FED55594-CCEB-48A0-B36C-FFB96A7EAA9C",
                "user_id"          => $userId,
                "event_code"       => $request->event_code,
                "revenue_currency" => $request->revenue_currency ?? "INR",
                "revenue_value"    => $request->revenue_value ?? 0
            ];
    
            $client = new \GuzzleHttp\Client();
            $response = $client->post('https://api.trackmyuser.com/v1/measurement/event/s2s/create', [
                'json' => $payload
            ]);
    
            return json_decode($response->getBody(), true);
    
        } catch (\Exception $e) {
            return ['error' => $e->getMessage()];
        }
    }
    
    public function listOffers($user_id)
    {
        try {
            $client = new Client([
                'timeout' => 30,
            ]);

            $response = $client->get(
                'https://api.afferly.com/v1/incent/offers/list',
                [
                    'headers' => [
                        'Accept'  => 'application/json',
                        'api_key' => '13EF78BE-3B44-4097-95E9-51F2BB4A3C76', // ✅ same as Postman
                    ],
                    'query' => [
                        'incent_user_id' => $user_id, // ✅ same as Postman
                    ],
                ]
            );

            return response()->json(
                json_decode($response->getBody(), true),
                200
            );

        } catch (\GuzzleHttp\Exception\ClientException $e) {
            return response()->json([
                'status' => false,
                'error'  => $e->getResponse()->getBody()->getContents(),
            ], 400);

        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'error'  => $e->getMessage(),
            ], 500);
        }
    }
    
        
    public function getOffer($id, $user_id)
    {
        try {
            $client = new Client(['timeout' => 30]);
    
            $response = $client->get(
                'https://api.afferly.com/v1/incent/offers/get',
                [
                    'headers' => [
                        'Accept'  => 'application/json',
                        'api_key' => '13EF78BE-3B44-4097-95E9-51F2BB4A3C76',
                    ],
                    'query' => [
                        'id'      => $id,
                        'incent_user_id' => $user_id,
                    ]
                ]
            );
    
            return response()->json(
                json_decode($response->getBody(), true),
                200
            );
    
        } catch (\GuzzleHttp\Exception\ClientException $e) {
            return response()->json([
                'status' => false,
                'error'  => $e->getResponse()->getBody()->getContents()
            ], 400);
    
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'error'  => $e->getMessage()
            ], 500);
        }
    }
        
    public function trackingLink(Request $request)
    {
        $validated = $request->validate([
            'offer_id'           => 'required',
            'publisher_human_id' => 'required',
            'user_id'            => 'required'
        ]);
    
        try {
            $client = new \GuzzleHttp\Client();
    
            $response = $client->post(
                'https://api.afferly.com/v1/offers/trackinglink',
                [
                    'headers' => [
                        'Accept'  => 'application/json',
                        'api_key' => '13EF78BE-3B44-4097-95E9-51F2BB4A3C76',
                    ],
                    'query' => [
                        'offer_id'           => $validated['offer_id'],
                        'publisher_human_id' => $validated['publisher_human_id'],
                    ],
                ]
            );
    
            $body = json_decode($response->getBody(), true);
    
            if (empty($body['link'])) {
                throw new \Exception('Tracking link missing');
            }
    
            // Append user_id as sub_1 parameter
            $link = $body['link'] . '&sub_1=' . urlencode($validated['user_id']);
    
            return response()->json([
                'status' => true,
                'link'   => $link
            ]);
    
        } catch (\Throwable $e) {
            return response()->json([
                'status' => false,
                'error'  => $e->getMessage()
            ], 500);
        }
    }

    public function handle(Request $request)
    {
        $userId  = $request->input('user_id') ?? $request->query('user_id');
        $clickId = $request->input('click_id') ?? $request->query('click_id');
        $offerId = $request->input('offer_id') ?? $request->query('offer_id');
        $payout = $request->input('payout') ?? $request->query('payout');

        if (!$userId || !$clickId || !$offerId || !$payout) {
            return response('Missing params', 400);
        }
    
        DB::insert(
            "INSERT INTO postback (user_id, click_id, offer_id, payout, created_at, updated_at)
             VALUES (?, ?, ?, ?, NOW(), NOW())",
            [$userId, $clickId, $offerId, $payout]
        );
        
        $transaction = new Transition();
        $transaction->uid = $userId;
        $transaction->reason = 'postback reward';
        $transaction->transition = "+" .$payout;
        $transaction->addm = $payout;
        $transaction->save();
    
        $user = User::find($userId);
        if ($user) {
            $user->balance += $payout;
            $user->save();
        }
    
        return response()->json([
            'status' => true, 
            'message' => 'Postback saved successfully', 
            'all_data' => $request->all() ]);
    }
    
    public function getPostbacksByUser(Request $request)
    {
        $userId = $request->query('user_id');
    
        if (!$userId) {
            return response()->json([
                'status' => false,
                'message' => 'user_id is required'
            ], 400);
        }
    
        $postbacks = DB::table('postback')
            ->where('user_id', $userId)
            ->orderBy('created_at', 'desc')
            ->get();
    
        if ($postbacks->isEmpty()) {
            return response()->json([
                'status' => false,
                'message' => 'No postback data found for this user'
            ]);
        }
    
        // ✅ Sum all payouts for this user
        $totalAmount = DB::table('postback')
            ->where('user_id', $userId)
            ->sum(DB::raw('CAST(payout AS DECIMAL(10,2))'));
    
        return response()->json([
            'status' => true,
            'total_amount' => $totalAmount,
            'data' => $postbacks
        ]);
    }


}