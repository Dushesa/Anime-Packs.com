<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Carbon\Carbon;
use App\Models\PageAnalytics;

class ViewController extends Controller
{
    public function store(Request $request)
    {
        
        $pageUrl = Str::replaceFirst('https://anime-packs.com', '', $request->page_url);
        $pageUrl = Str::replaceLast('/download', '', $pageUrl);

        PageAnalytics::firstOrCreate(
            [
                'user_identifier' => $request->user_id,
                'page_url' => $pageUrl,
                'action' => 'view',
                'action_date' => Carbon::today()->toDateString()
            ],
            [
                'time' => Carbon::now()->toTimeString()
            ]
        );
    }
}
