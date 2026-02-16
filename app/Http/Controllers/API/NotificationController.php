<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\User;
use App\CompletedGig as CJ;
use App\GigApp as GA;
use App\Gig;
use Illuminate\Support\Facades\Log;

class NotificationController extends Controller
{
    
    public function proof(Request $request)
    {
        $request->validate([
            'userid' => 'required',
            'device_token' => 'required'
        ]);
    
        // Save token in DB
        $user = User::find($request->userid);
    
        if ($user) {
            $user->device_token = $request->device_token;
            $user->save();
        }
    
        return response()->json([
            'status' => true,
            'message' => 'Token saved successfully',
            'data' => [
                'userid' => $request->userid,
                'device_token' => $request->device_token
            ]
        ], 200);
    }
    
    public function checkPendingProof()
    {
        $twoDaysAgo = now()->subDays(2);
        $finalResponse = null;
        $processedCount = 0;

        // Use chunkById instead of chunk - this is IMPORTANT
        GA::where('created_at', '<=', $twoDaysAgo)
            ->where('reminder_sent', 0)
            ->where('status', 1)
            ->orderBy('id')
            ->chunkById(100, function ($pendingGigs) use (&$finalResponse, &$processedCount) {

            foreach ($pendingGigs as $ga) {
                $processedCount++;
                
                // Check if proof exists
                $proof = CJ::where([
                    'job_id' => $ga->cid,
                    'user_id' => $ga->uid
                ])->first();

                if (!$proof) {
                    $user = User::find($ga->uid);
                    $job = Gig::find($ga->cid);

                    if ($user && $user->device_token && $job) {
                        // 1. UPDATE THE RECORD FIRST
                        $updated = DB::table('gig_apps')
                            ->where('id', $ga->id)
                            ->update(['reminder_sent' => 1]);
                        
                        try {
                            // 2. Try to send FCM notification (with timeout)
                            $accessToken = $this->getAccessToken();
                            if ($accessToken) {
                                $url = "https://fcm.googleapis.com/v1/projects//messages:send";

                                $payload = [
                                    "message" => [
                                        "token" => $user->device_token,
                                        "notification" => [
                                            "title" => "Submit Proof Reminder",
                                            "body" => "You applied for '{$job->campaign_title}', but haven't submitted proof yet."
                                        ]
                                    ]
                                ];

                                // Send FCM with short timeout
                                $finalResponse = $this->curlPostJsonWithTimeout(
                                    $url, 
                                    json_encode($payload), 
                                    $accessToken,
                                    5 // 5 second timeout
                                );
                            }
                        } catch (\Exception $e) {
                            Log::error('FCM error for GA ID ' . $ga->id . ': ' . $e->getMessage());
                            // Continue anyway - update was already done
                        }
                    }
                }
            }
        });

        Log::info('Completed checkPendingProof. Processed ' . $processedCount . ' records');
        
        return response()->json([
            'status' => true,
            'message' => 'Process completed',
            'processed_count' => $processedCount,
            'fcm_response' => $finalResponse
        ]);
    }

    
    private function getAccessToken()
    {
        $serviceAccount = json_decode(
            file_get_contents(storage_path('app/firebase-key.json')),
            true
        );

        $tokenUrl = 'https://oauth2.googleapis.com/token';

        $header = base64_encode(json_encode([
            'alg' => 'RS256',
            'typ' => 'JWT'
        ]));

        $now = time();
        $claims = base64_encode(json_encode([
            'iss'   => $serviceAccount['client_email'],
            'scope' => 'https://www.googleapis.com/auth/firebase.messaging',
            'aud'   => $tokenUrl,
            'iat'   => $now,
            'exp'   => $now + 3600,
        ]));

        openssl_sign("$header.$claims", $signature, $serviceAccount['private_key'], "sha256");
        $jwt = "$header.$claims." . base64_encode($signature);

        // Request access token
        $response = $this->curlPost($tokenUrl, [
            'grant_type' => 'urn:ietf:params:oauth:grant-type:jwt-bearer',
            'assertion'  => $jwt
        ]);

        return $response['access_token'];
    }

    // ------------------------------
    // 2. Send Notification
    // ------------------------------
    public function send(Request $request)
    {
        $request->validate([
            'token' => 'required',
            'title' => 'required',
            'body'  => 'required'
        ]);

        $projectId = env('FIREBASE_PROJECT_ID');
        $accessToken = $this->getAccessToken();

        $url = "https://fcm.googleapis.com/v1/projects/herody-bf512/messages:send";
        

        $payload = [
            "message" => [
                "token" => $request->token,
                "notification" => [
                    "title" => $request->title,
                    "body"  => $request->body,
                ]
            ]
        ];

        $response = $this->curlPostJson($url, json_encode($payload), $accessToken);

        return response()->json($response);
    }

    // ------------------------------
    // CURL Helper — Form POST
    // ------------------------------
    private function curlPost($url, $data)
    {
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);

        $result = curl_exec($ch);

        return json_decode($result, true);
    }

    // ------------------------------
    // CURL Helper — JSON POST
    // ------------------------------
    private function curlPostJson($url, $json, $accessToken)
    {
        $headers = [
            "Authorization: Bearer $accessToken",
            "Content-Type: application/json; UTF-8"
        ];

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $json);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);

        $result = curl_exec($ch);

        return json_decode($result, true);
    }


}
