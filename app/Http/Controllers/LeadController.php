<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Team;
use App\Study;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class LeadController extends Controller
{
    public function index()
    {
        return view('studyIn');
    }
    
    public function PrivacyPolicy()
    {
        return view('studyInPrivacyPolicy');
    }

    public function submit(Request $request)
    {
        // ✅ Step 1: Validate input
        $this->validate($request, [
            'first_name'         => 'required|string|max:100',
            'last_name'          => 'required|string|max:100',
            'country_code'       => 'required|string|max:5',
            'mobile'             => 'required',
            'email'              => 'required|email|max:255',
            'studyType'          => 'required',
            'DesiredCourseType'  => 'required',
            'city'               => 'required',
            'NationalityString'  => 'required',
            'country'            => 'required',
            'YearOfStudy'        => 'required',
        ]);
    
        $fullMobile = $request->input('country_code') . $request->input('mobile');
         // Save to local database first
        try {
            $study = Study::create([
                'first_name' => $request->input('first_name'),
                'last_name' => $request->input('last_name'),
                'tel_mobile' => $fullMobile,
                'email' => $request->input('email'),
                'office' => $request->input('city') ?? '4',
                'form_type' => 22,
                'study_type' => $request->input('studyType'),
                'desired_course_type' => $request->input('DesiredCourseType'),
                'country_interested' => $request->input('country'),
                'departure_year' => $request->input('YearOfStudy'),
                'utm_source' => 'Herody',
                'utm_campaign' => 'DMC-General_Consultation-Herody',
                'form_campaign_text' => 'DMC-General_Consultation-Herody',
                'utm_medium' => 'Herody',
                'nationality_string' => $request->input('NationalityString'),
                'referral_domain' => 'https://herody.in/',
                'partner_id' => 147912,
            ]);
            
        } catch (\Exception $e) {
            Log::error('Failed to save lead locally', [
                'error' => $e->getMessage(),
            ]);
            
        }
        $payload = [
            "Data" => [
                "FirstName"         => $request->input('first_name'),
                "LastName"          => $request->input('last_name'),
                "TelMobile"         => $fullMobile,
                "Email"             => $request->input('email'),
                "Office"            => $request->input('city') ?? '4',
                "FormType"          => 22,
                "StudyType"         => $request->input('studyType'),
                "DesiredCourseType" => $request->input('DesiredCourseType'),
                "CountryInterested" => $request->input('country'),
                "DepartureYear"     => $request->input('YearOfStudy'),
                "UtmSource"         => "Herody",
                "UtmCampaign"       => "DMC-General_Consultation-Herody",
                "FormCampaignText"  => "DMC-General_Consultation-Herody",
                "UtmMedium"         => "Herody",
                "NationalityString" => $request->input('NationalityString'),
                "referalDomain"     => "https://herody.in/",
                "PartnerID"         => 147912,
            ]
        ];
    
        try {
            $client = new \GuzzleHttp\Client();
    
            // ✅ Step 2: Always validate or regenerate API key if invalid
            $dailyAuthKey = Cache::get('webapi_auth_key');
    
            // Helper function to regenerate key
            $generateKey = function () use ($client) {
                $authToken = '23-93-63-D7-E2-15-5C-12-C1-FD-FC-A9-B9-75-3A-B6-59-97-5B-97-1E-49-A8-A9-BC-65-FF-59-6B-45-F6-5E';
                try {
                    $certifyResponse = $client->get('https://webapi.studyin-uk.com/api/WebSiteForms/Certify', [
                        'headers' => [
                            'Accept'        => 'application/json',
                            'Authorization' => $authToken,
                        ],
                        'timeout' => 10,
                    ]);
                    $certifyResult = json_decode($certifyResponse->getBody(), true);
                    $key = $certifyResult['Data'] ?? null;
                    if (!empty($key)) {
                        Cache::put('webapi_auth_key', $key, now()->addMinutes(30)); // shorter cache time
                        \Log::info('✅ New webapi auth key generated successfully.');
                        return $key;
                    }
                } catch (\Exception $e) {
                    \Log::error('❌ Error generating webapi auth key', ['error' => $e->getMessage()]);
                }
                return null;
            };
    
            // If no key cached or key expired/invalid → regenerate
            if (!$dailyAuthKey) {
                $dailyAuthKey = $generateKey();
            }
    
            // ✅ Step 3: Try sending data (handle 401 and auto refresh)
            try {
                $response = $client->post('https://webapi.studyin-uk.com/api/WebSiteForms/PartnerInsertFormData', [
                    'headers' => [
                        'Accept'        => 'application/json',
                        'Authorization' => $dailyAuthKey,
                    ],
                    'json' => $payload,
                    'timeout' => 15,
                ]);
    
            } catch (\GuzzleHttp\Exception\ClientException $e) {
                // Handle 401 Unauthorized
                if ($e->getResponse() && $e->getResponse()->getStatusCode() === 401) {
                    \Log::warning('⚠️ Auth key expired, regenerating...');
                    Cache::forget('webapi_auth_key'); // remove old key
                    $dailyAuthKey = $generateKey();
    
                    if (!$dailyAuthKey) {
                        return response()->json([
                            'success' => false,
                            'type'    => 'auth_error',
                            'message' => 'Failed to refresh authorization key.',
                        ]);
                    }
    
                    // Retry request once with new key
                    $response = $client->post('https://webapi.studyin-uk.com/api/WebSiteForms/PartnerInsertFormData', [
                        'headers' => [
                            'Accept'        => 'application/json',
                            'Authorization' => $dailyAuthKey,
                        ],
                        'json' => $payload,
                        'timeout' => 15,
                    ]);
                } else {
                    throw $e;
                }
            }
    
            $result = json_decode($response->getBody(), true);
    
            if (isset($result['Message'])) {
                $message = strtolower(trim($result['Message']));
    
                if ($message === 'student already exists.') {
                    return response()->json([
                        'success' => false,
                        'type'    => 'exists',
                        'message' => $result['Message'],
                    ]);
                }
    
                if ($message === 'student sucessfully added.') {
                    return response()->json([
                        'success' => true,
                        'type'    => 'added',
                        'message' => $result['Message'],
                    ]);
                }
            }
    
            return response()->json([
                'success' => false,
                'type'    => 'error',
                'message' => $result['Message'] ?? 'Unknown error occurred.',
            ]);
    
        } catch (\Exception $e) {
            \Log::error('❌ LeadController submit exception', ['error' => $e->getMessage()]);
    
            return response()->json([
                'success' => false,
                'type'    => 'exception',
                'message' => $e->getMessage(),
            ]);
        }
    }
    public function teamindex($teamSlug = null)
    {
        // If no team slug provided, show first active team
        if (!$teamSlug) {
            $team = Team::where('is_active', true)->first();
            if (!$team) {
                return view('teamlanding')->with('error', 'No active teams found');
            }
            return redirect("/studyIn/{$team->team_slug}");
        }
        
        $team = Team::where('team_slug', $teamSlug)
                    ->where('is_active', true)
                    ->firstOrFail();
        
        return view('teamlanding', compact('team'));
    }
    
    public function teamsubmit(Request $request, $teamSlug = null)
    {
        // Validate team slug
        if (!$teamSlug) {
            return response()->json([
                'success' => false,
                'type' => 'error',
                'message' => 'Team not specified',
            ]);
        }
        
        $team = Team::where('team_slug', $teamSlug)
                    ->where('is_active', true)
                    ->first();
        
        if (!$team) {
            return response()->json([
                'success' => false,
                'type' => 'error',
                'message' => 'Invalid team',
            ]);
        }
        
        // ✅ Step 1: Validate input
        $this->validate($request, [
            'first_name'         => 'required|string|max:100',
            'last_name'          => 'required|string|max:100',
            'country_code'       => 'required|string|max:5',
            'mobile'             => 'required',
            'email'              => 'required|email|max:255',
            'studyType'          => 'required',
            'DesiredCourseType'  => 'required',
            'city'               => 'required',
            'NationalityString'  => 'required',
            'country'            => 'required',
            'YearOfStudy'        => 'required',
        ]);
        
        $fullMobile = $request->input('country_code') . $request->input('mobile');
        
        // Save to local database first
        try {
            $study = Study::create([
                'team_id' => $team->id,
                'first_name' => $request->input('first_name'),
                'last_name' => $request->input('last_name'),
                'tel_mobile' => $fullMobile,
                'email' => $request->input('email'),
                'office' => $request->input('city') ?? '4',
                'form_type' => 22,
                'study_type' => $request->input('studyType'),
                'desired_course_type' => $request->input('DesiredCourseType'),
                'country_interested' => $request->input('country'),
                'departure_year' => $request->input('YearOfStudy'),
                'utm_source' => 'Herody',
                'utm_campaign' => 'DMC-General_Consultation-Herody',
                'form_campaign_text' => 'DMC-General_Consultation-Herody',
                'utm_medium' => 'Herody',
                'nationality_string' => $request->input('NationalityString'),
                'referral_domain' => 'https://herody.in/',
                'partner_id' => 147912,
            ]);
            
            Log::info('Lead saved locally', [
                'team_id' => $team->id,
                'team_slug' => $teamSlug,
                'study_id' => $study->id,
                'email' => $request->input('email')
            ]);
            
        } catch (\Exception $e) {
            Log::error('Failed to save lead locally', [
                'error' => $e->getMessage(),
                'team_slug' => $teamSlug
            ]);
            
            // Continue with external API even if local save fails
        }
        
        // Prepare payload for external API
        $payload = [
            "Data" => [
                "FirstName"         => $request->input('first_name'),
                "LastName"          => $request->input('last_name'),
                "TelMobile"         => $fullMobile,
                "Email"             => $request->input('email'),
                "Office"            => $request->input('city') ?? '4',
                "FormType"          => 22,
                "StudyType"         => $request->input('studyType'),
                "DesiredCourseType" => $request->input('DesiredCourseType'),
                "CountryInterested" => $request->input('country'),
                "DepartureYear"     => $request->input('YearOfStudy'),
                "UtmSource"         => "Herody",
                "UtmCampaign"       => "DMC-General_Consultation-Herody",
                "FormCampaignText"  => "DMC-General_Consultation-Herody",
                "UtmMedium"         => "Herody",
                "NationalityString" => $request->input('NationalityString'),
                "referalDomain"     => "https://herody.in/",
                "PartnerID"         => 147912,
            ]
        ];
        
        try {
            $client = new \GuzzleHttp\Client();
            
            // ✅ Step 2: Always validate or regenerate API key if invalid
            $dailyAuthKey = Cache::get('webapi_auth_key');
            
            // Helper function to regenerate key
            $generateKey = function () use ($client) {
                $authToken = '23-93-63-D7-E2-15-5C-12-C1-FD-FC-A9-B9-75-3A-B6-59-97-5B-97-1E-49-A8-A9-BC-65-FF-59-6B-45-F6-5E';
                try {
                    $certifyResponse = $client->get('https://webapi.studyin-uk.com/api/WebSiteForms/Certify', [
                        'headers' => [
                            'Accept'        => 'application/json',
                            'Authorization' => $authToken,
                        ],
                        'timeout' => 10,
                    ]);
                    $certifyResult = json_decode($certifyResponse->getBody(), true);
                    $key = $certifyResult['Data'] ?? null;
                    if (!empty($key)) {
                        Cache::put('webapi_auth_key', $key, now()->addMinutes(30));
                        Log::info('✅ New webapi auth key generated successfully.');
                        return $key;
                    }
                } catch (\Exception $e) {
                    Log::error('❌ Error generating webapi auth key', ['error' => $e->getMessage()]);
                }
                return null;
            };
            
            // If no key cached or key expired/invalid → regenerate
            if (!$dailyAuthKey) {
                $dailyAuthKey = $generateKey();
            }
            
            // ✅ Step 3: Try sending data (handle 401 and auto refresh)
            try {
                $response = $client->post('https://webapi.studyin-uk.com/api/WebSiteForms/PartnerInsertFormData', [
                    'headers' => [
                        'Accept'        => 'application/json',
                        'Authorization' => $dailyAuthKey,
                    ],
                    'json' => $payload,
                    'timeout' => 15,
                ]);
                
            } catch (\GuzzleHttp\Exception\ClientException $e) {
                // Handle 401 Unauthorized
                if ($e->getResponse() && $e->getResponse()->getStatusCode() === 401) {
                    Log::warning('⚠️ Auth key expired, regenerating...');
                    Cache::forget('webapi_auth_key');
                    $dailyAuthKey = $generateKey();
                    
                    if (!$dailyAuthKey) {
                        return response()->json([
                            'success' => false,
                            'type'    => 'auth_error',
                            'message' => 'Failed to refresh authorization key.',
                        ]);
                    }
                    
                    // Retry request once with new key
                    $response = $client->post('https://webapi.studyin-uk.com/api/WebSiteForms/PartnerInsertFormData', [
                        'headers' => [
                            'Accept'        => 'application/json',
                            'Authorization' => $dailyAuthKey,
                        ],
                        'json' => $payload,
                        'timeout' => 15,
                    ]);
                } else {
                    throw $e;
                }
            }
            
            $result = json_decode($response->getBody(), true);
            
            if (isset($result['Message'])) {
                $message = strtolower(trim($result['Message']));
                
                if ($message === 'student already exists.') {
                    return response()->json([
                        'success' => false,
                        'type'    => 'exists',
                        'message' => $result['Message'],
                    ]);
                }
                
                if ($message === 'student sucessfully added.') {
                    return response()->json([
                        'success' => true,
                        'type'    => 'added',
                        'message' => $result['Message'],
                    ]);
                }
            }
            
            return response()->json([
                'success' => false,
                'type'    => 'error',
                'message' => $result['Message'] ?? 'Unknown error occurred.',
            ]);
            
        } catch (\Exception $e) {
            Log::error('❌ LeadController submit exception', [
                'error' => $e->getMessage(),
                'team_slug' => $teamSlug
            ]);
            
            return response()->json([
                'success' => false,
                'type'    => 'exception',
                'message' => $e->getMessage(),
            ]);
        }
    }
    
    public function form()
    {
        return view('StudyInform');
    }
    
}