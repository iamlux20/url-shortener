<?php

namespace App\Http\Controllers;

use App\Models\Link;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class LinkController extends Controller
{
    function base62Encode($num)
    {
        $characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $base = strlen($characters);

        $result = '';

        while ($num > 0) {
            $remainder = $num % $base;
            $result = $characters[$remainder] . $result;
            $num = intdiv($num, $base);
        }

        return $result ?: '0';
    }

    public function store(Request $req)
    {
        $req->validate([
            'url' => 'required|url'
        ]);

        do {
            $shortUrl = Str::random(8);
        } while (Link::where('short_url', $shortUrl)->exists());

        Link::create([
            'url' => $req->url,
            'short_url' => $shortUrl,
        ]);

        return response()->json(['shortUrl' => url($shortUrl)], 201);
    }

    public function redirect($shortUrl)
    {
        $link = Link::where('short_url', $shortUrl)->firstOrFail();

        return redirect($link->url, 301);
    }
}
