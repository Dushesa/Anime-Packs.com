<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Carbon\Carbon;
use App\Models\PageAnalytics;
use Illuminate\Support\Facades\Response;
use App\Models\Pack; // Подключение модели Pack
use Illuminate\Support\Facades\DB; // Подключение фасада DB (если используете DB::raw)

class DownloadController extends Controller
{
    public function store(Request $request)
    {
        $pageUrl = Str::replaceFirst('https://anime-packs.com', '', $request->page_url);
        $pageUrl = Str::replaceLast('/download', '', $pageUrl);

        $actions = ['view', 'download'];

        foreach ($actions as $action) {
            PageAnalytics::firstOrCreate(
                [
                    'user_identifier' => $request->user_id,
                    'page_url' => $pageUrl,
                    'action' => $action,
                    'action_date' => Carbon::today()->toDateString()
                ],
                [
                    'time' => Carbon::now()->toTimeString()
                ]
            );
        }
        
        $packUrl = public_path($request->file_url);
        
        return Response::download($packUrl);

    }
}
