<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\ExtraGig;
use Illuminate\Http\Request;

class ExtraGigController extends Controller
{
    
    public function index(Request $request)
    {
        $extraGigs = ExtraGig::with('employer')->latest()->get();
    
        $extraGigs->transform(function ($gig) {
            if ($gig->link && strpos($gig->link, '{id}') !== false) {
                if (empty($gig->code)) {
                    $gig->code = (string) random_int(100000000000000, 999999999999999);
                    $gig->save();
                }
                $gig->link = str_replace('{id}', $gig->code, $gig->link);
            }
    
            return $gig;
        });
    
        return response()->json([
            'success' => true,
            'data' => $extraGigs
        ], 200);
    }


}
