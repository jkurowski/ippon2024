<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Front\Map\IndexController as MapController;
use App\Models\Article;
use App\Models\City;
use App\Models\Investment;
use App\Models\News;
use App\Models\Property;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * /sitemap.xml liczona z bazy przy kazdym wejsciu - nowe wpisy, inwestycje
 * i mieszkania trafiaja do niej same, nie trzeba jej generowac recznie.
 */
class SitemapController extends Controller
{
    private const LOCALES = ['pl', 'en'];

    /* strony z meta robots "noindex" - nie wolno ich podawac w mapie */
    private const NOINDEX_INVESTMENTS = ['osiedle-malczewskiego'];
    private const NOINDEX_PAGES = ['osiedle-synergia/lokalizacja'];

    private const STATIC_PAGES = [
        'o-nas', 'zarzad', 'kariera', 'kontakt', 'zakup-gruntu', 'rabaty', 'pod-klucz',
        'obiekty-komercyjne', 'wynajem', 'jak-kupic-mieszkanie', 'wyszukiwarka',
        'aktualne-inwestycje', 'inwestycje-juz-wkrotce', 'planowane-inwestycje', 'zrealizowane-inwestycje',
        'aktualnosci', 'blog', 'polityka-prywatnosci',
    ];

    public function index()
    {
        $paths = ['' => null];

        foreach (self::STATIC_PAGES as $page) {
            $paths[$page] = null;
        }

        $paths['lokalizacja/' . MapController::ALL_SLUG] = null;
        foreach (City::where('active', 1)->orderBy('sort')->pluck('slug') as $city) {
            $paths['lokalizacja/' . $city] = null;
        }

        $investments = Investment::with('pages')
            ->whereIn('status', [1, 3, 4])
            ->whereNotIn('slug', self::NOINDEX_INVESTMENTS)
            ->get()
            /* planowane bez wlasnych podstron nie maja opisu, tylko kafel na liscie */
            ->filter(fn($i) => $i->status == 1 || $i->pages->isNotEmpty());

        foreach ($investments as $investment) {
            $base = 'i/' . $investment->slug;
            $paths[$base] = $investment->updated_at;

            foreach ($investment->pages as $page) {
                if (! in_array($investment->slug . '/' . $page->slug, self::NOINDEX_PAGES)) {
                    $paths[$base . '/' . $page->slug] = null;
                }
            }

            $articles = DB::table('investment_articles')->where('investment_id', $investment->id)->get(['slug', 'updated_at']);
            foreach ($articles as $article) {
                $paths[$base . '/aktualnosci/' . $article->slug] = $article->updated_at;
            }
        }

        foreach (News::where('status', 1)->orderByDesc('date')->get() as $news) {
            $paths['aktualnosci/' . $news->slug] = $news->updated_at;
        }
        foreach (Article::where('status', 1)->orderByDesc('date')->get() as $article) {
            $paths['blog/' . $article->slug] = $article->updated_at;
        }

        /* tylko mieszkania w sprzedazy; adres jak w components/property-row */
        $properties = Property::with(['floor:id,number', 'investment:id,slug'])
            ->whereIn('investment_id', $investments->where('status', 1)->pluck('id'))
            ->where('type', 1)
            ->where('status', 1)
            ->get();

        foreach ($properties as $property) {
            $paths[sprintf(
                'i/%s/%d,%s,%s,%s,%s-m2',
                $property->investment->slug,
                $property->id,
                Str::slug($property->name),
                floorLevel((int) optional($property->floor)->number, true),
                number2RoomsName((int) $property->rooms, true),
                round(floatval($property->area), 2)
            )] = $property->updated_at;
        }

        $root = rtrim(config('app.url'), '/');
        $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n"
            . '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";

        foreach (self::LOCALES as $locale) {
            foreach ($paths as $path => $updated) {
                $xml .= '<url><loc>' . e(rtrim($root . '/' . $locale . '/' . $path, '/')) . '</loc>'
                    . ($updated ? '<lastmod>' . date('Y-m-d', strtotime($updated)) . '</lastmod>' : '')
                    . "</url>\n";
            }
        }

        return response($xml . '</urlset>' . "\n", 200, ['Content-Type' => 'application/xml; charset=UTF-8']);
    }
}
