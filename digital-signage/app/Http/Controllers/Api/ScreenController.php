<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Screen;
use App\Models\Slide;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
class ScreenController extends Controller
{
    public function content($id)
    {
        $screen = Screen::findOrFail($id);

        $isBlocked = $screen->is_blocked ?? false;

        $slidesOrdenades = [];

        if ($isBlocked) {
            $slidesOrdenades = Slide::all()->toArray();
        } else {
            $manualSlides = Slide::all()->toArray();
            try {
                $noticiesWeb = Http::get('https://agora.xtec.cat/ies-mollerussa/wp-json/wp/v2/posts', [
                    'per_page' => 5
                ])->json();

                $newsSlides = [];
                foreach ($noticiesWeb as $noticia) {
                    $newsSlides[] = [
                        'title' => $noticia['title']['rendered'],
                        'type' => 'text',
                        'content' => strip_tags($noticia['excerpt']['rendered']),
                        'duration' => 10,
                    ];
                }
                $slidesOrdenades = array_merge($manualSlides, $newsSlides);

            } catch (\Exception $e) {
                $slidesOrdenades = $manualSlides;
            }
        }

        return response()->json([
            'is_blocked' => $isBlocked,
            'slides' => $slidesOrdenades,
        ]);
    }

    public function status($id)
    {
        $screen = Screen::findOrFail($id);

        return response()->json([
            'screen_id' => $screen->id,
            'name' => $screen->name,
            'status' => 'online',
            'last_check' => now()->toDateTimeString()
        ]);
    }
}