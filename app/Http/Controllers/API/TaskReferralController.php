<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\CampaignDescription;
use App\TaskReferral;

class TaskReferralController extends Controller
{
 public function generateReferral(Request $request)
{
    $campaignId = $request->query('campaign_description_id');
    $userId = $request->query('user_id');

    if (!$campaignId || !$userId) {
        return response()->json([
            'error' => 'Missing campaign_description_id or user_id'
        ], 400);
    }

    $campaign = CampaignDescription::find($campaignId);

    if (!$campaign || !$campaign->referral_code || !$campaign->upload_link) {
        return response()->json([
            'error' => 'Campaign not found or required fields missing'
        ], 404);
    }

    $originalBase = $campaign->referral_code;

    // eck if it ends with a number
    if (preg_match('/^([a-zA-Z]+)(\d+)$/', $originalBase, $matches)) {
        $textPart = $matches[1]; // 'asdfdjk'
        $startNumber = $matches[2]; // '0'
    } else {
        $textPart = $originalBase;
        $startNumber = '0';
    }

    $baseWithoutNumber = $textPart;

    //  Find the highest number used with this base
    $existingMax = TaskReferral::where('campaign_description_id', $campaignId)
        ->where('referral_code', 'LIKE', $baseWithoutNumber . '%')
        ->selectRaw("MAX(CAST(SUBSTRING(referral_code, LENGTH(?) + 1) AS UNSIGNED)) as max_num", [$baseWithoutNumber])
        ->value('max_num');

    $nextNumber = $existingMax ? ($existingMax + 1) : (int)$startNumber + 1;

    // Construct new referral code
    $referralCode = $baseWithoutNumber . $nextNumber;

    // Save new referral
    TaskReferral::create([
        'campaign_description_id' => $campaignId,
        'user_id' => $userId,
        'referral_code' => $referralCode,
    ]);

    // Build new upload link
    $baseUpload = strtok($campaign->upload_link, '?');
    $finalUrl = $baseUpload . '?ref=' . urlencode($referralCode);

    return response()->json([
        'message' => 'Referral generated successfully',
        'referral_code' => $referralCode,
        'upload_link' => $finalUrl
    ]);
}


}
