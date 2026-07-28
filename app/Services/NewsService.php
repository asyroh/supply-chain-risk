<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use App\Models\News;
use App\Models\Country;
use Carbon\Carbon;

class NewsService
{
    public function sync()
{
    $apiKey = env('GNEWS_API_KEY');

    $response = Http::withoutVerifying()->get(
        'https://gnews.io/api/v4/search',
        [
            'q' => 'supply chain',
            'lang' => 'en',
            'max' => 10,
            'token' => $apiKey,
        ]
    );

    if (!$response->successful()) {
        return 'Gagal mengambil berita.';
    }

    $data = $response->json();

    // Pakai Indonesia sebagai contoh
    $country = Country::where('country_code', 'ID')->first();

    if (!$country) {
        return 'Country Indonesia tidak ditemukan.';
    }

    foreach ($data['articles'] as $article) {

        News::updateOrCreate(

            [
                'url' => $article['url']
            ],

            [
                'country_id'   => $country->id,
                'title'        => $article['title'],
                'description'  => $article['description'] ?? null,
                'source'       => $article['source']['name'] ?? null,
                'image'        => $article['image'] ?? null,
                'published_at' => Carbon::parse($article['publishedAt']),
            ]

        );

    }

    return redirect('/news');
}
}