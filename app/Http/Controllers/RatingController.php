<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Rate;
use App\Models\User;

class RatingController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id'  => 'required|string|max:255',
            'page_url' => 'required|string|max:2048',
            'rating'   => 'required|integer|min:1|max:5',
        ]);
        
        if (!User::where('google_id', $validated['user_id'])->exists()) {
            return response()->json(['error' => 'Доступ запрещён'], 403);
        }
        
        // Получаем существующую запись
        $lastRate = Rate::where('google_id', $validated['user_id'])
                        ->where('page_url', $validated['page_url'])
                        ->latest('updated_at')
                        ->first();

        $difference = $lastRate ? $validated['rating'] - $lastRate->rate : $validated['rating'];
        $isNew = $lastRate ? 0 : 1; // 1 - новая запись, 0 - обновление существующей

        if ($difference === 0) {
            return response()->json(['error' => 'Вы уже оставили свою оценку'], 409);
        }

        // Всегда создаём новую запись
        Rate::create(
            [
                'google_id' => $validated['user_id'],
                'page_url'  => $validated['page_url'],
                'rate'       => $validated['rating'],
                'difference' => $difference,
                'is_new'     => $isNew, // Сохраняем статус новой записи или дубля
            ]
        );

        return response()->json([
            'message'    => 'Оценка сохранена',
            'score'      => $validated['rating'],
            'difference' => $difference,
            'is_new'     => $isNew
        ], 200);
    }
}
