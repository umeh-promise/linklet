<?php

namespace App\Http\Controllers;

use App\Http\Requests\ShortenerRequest;
use App\Models\Shortener;

class ShortenerController extends Controller
{

    public function index()
    {
        return view('app');
    }


    public function generateUniqueCode(): string
    {
        do {
            $code = str()->random(8);
        } while (Shortener::where('code', $code)->exists());


        return $code;
    }

    public function store(ShortenerRequest $request)
    {
        $validated = $request->validated();

        $code = $this->generateUniqueCode();

        $shortener =  Shortener::create(['original_url' => $validated['url'], 'code' => $code]);

        $short_url = route('url.show', ['code' => $shortener->code]);

        return redirect()->back()->with([
            'success' => "Succcessfully generated {$short_url}",
            'short_url' => $short_url
        ]);
    }

    public function show(string $code)
    {
        $shortener = Shortener::where('code', $code)->firstOrFail();

        return redirect()->away($shortener->original_url);
    }
}
