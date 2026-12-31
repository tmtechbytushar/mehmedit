<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Database\PatientMySqlConnector;
use App\Http\Controllers\LandingController;
use App\Models\Post;
use App\Models\Service;
use App\Models\Setting;
use App\Models\Tool;
use App\Support\Reel;
use App\Support\Seo;
use Database\Seeders\PostSeeder;
use Database\Seeders\ServiceContentSeeder;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Sleep;
use Illuminate\Support\Str;
use PDO;
use PDOException;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class PublicPagesTest extends TestCase
{
    use RefreshDatabase;

    /** Seeded per test: $seed only works for the first class of a run on the in-memory database. */
    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    #[DataProvider('pages')]
    public function test_every_page_opens_in_both_languages(string $path): void
    {
        $this->get($path)->assertOk()->assertSee('lang="bn"', false);
        $this->get('/en'.$path)->assertOk()->assertSee('lang="en"', false);
    }

    /** @return list<array{string}> */
    public static function pages(): array
    {
        return array_map(fn (string $p): array => [$p], ['/', '/services', '/services/website', '/services/auto-payment', '/services/bulk-sms', '/services/domain-hosting', '/services/support', '/services/auto-reply', '/services/auto-post', '/services/seo', '/services/facebook-ads', '/services/youtube-ads', '/web-design-rajshahi', '/ecommerce-website', '/school-website', '/app-development', '/more-services', '/work', '/blog', '/about', '/contact', '/privacy', '/terms', '/search?q=seo']);
    }

    public function test_translations_have_the_same_keys(): void
    {
        $keys = fn (string $locale): array => array_keys(Arr::dot(require lang_path("$locale/site.php")));
        $this->assertSame($keys('bn'), $keys('en'));
    }

    public function test_every_hero_scene_has_a_3d_set_and_a_drawn_fallback(): void
    {
        $sets = (string) file_get_contents(resource_path('js/film/sets.js'));
        $html = (string) $this->get('/')->assertOk()->assertSee('data-film="{', false)->getContent();

        foreach ([...array_keys(__('site.hero.lines')), 'partners'] as $scene) {
            $this->assertStringContainsString('data-scene="'.$scene.'"', $html);
            $this->assertMatchesRegularExpression("/[ ']".preg_quote($scene, '/')."[':,]/", $sets);
            $this->assertFileExists(resource_path("views/scenes/$scene.blade.php"));
        }
    }

    /** When this fails, the film or its words changed: make a new recording (resources/js/film/record.mjs). */
    #[DataProvider('locales')]
    public function test_phones_get_a_recording_that_shows_the_words_of_the_film(string $locale): void
    {
        app()->setLocale($locale);
        $recorded = json_decode((string) file_get_contents(public_path("film/$locale/words.json")), true);

        // `partners` holds their names from the settings; Reel compares those on every request
        $this->assertSame(Arr::except([...__('site.stage'), 'steps' => []], 'partners'), Arr::except($recorded, 'partners'));
        $this->assertNotEmpty($recorded['partners']);

        $scenes = [...array_keys(__('site.hero.lines')), 'partners'];
        $words = (string) json_encode($recorded, JSON_UNESCAPED_UNICODE);

        $this->assertSame($scenes, array_keys(Reel::files($scenes, $words)));
        $this->assertSame([], Reel::files($scenes, 'other words'));
        $this->assertSame([], Reel::files([...$scenes, 'unknown'], $words));
    }

    /** @return list<array{string}> */
    public static function locales(): array
    {
        return [['bn'], ['en']];
    }

    /** With PHP's short_open_tag on, as on some hosting, such a view does not compile. */
    public function test_no_view_holds_a_whole_xml_tag(): void
    {
        foreach (File::allFiles(resource_path('views')) as $view) {
            $this->assertStringNotContainsString('<?xml', $view->getContents(), $view->getRelativePathname());
        }
    }

    public function test_security_headers_are_present(): void
    {
        $response = $this->get('/');
        $csp = (string) $response->headers->get('Content-Security-Policy');

        $this->assertStringContainsString("frame-ancestors 'none'", $csp);
        $this->assertStringNotContainsString('unsafe', $csp);
        $response->assertHeader('X-Content-Type-Options', 'nosniff')->assertHeader('X-Frame-Options', 'DENY');
    }

    public function test_drafts_scheduled_posts_and_hidden_services_are_not_public(): void
    {
        $post = ['title' => ['bn' => 'গোপন'], 'excerpt' => ['bn' => 'x'], 'body' => ['bn' => 'x']];
        Post::create([...$post, 'slug' => 'draft']);
        Post::create([...$post, 'slug' => 'later', 'published_at' => now()->addDay()]);
        Service::query()->where('slug', 'seo')->update(['is_active' => false]);

        $this->get('/blog/draft')->assertNotFound();
        $this->get('/blog/later')->assertNotFound();
        $this->get('/services/seo')->assertNotFound();
        $this->get('/search?q='.urlencode('গোপন'))->assertDontSee('/blog/draft');
        $this->get('/sitemap.xml')->assertOk()->assertDontSee('draft')->assertDontSee('services/seo');
    }

    public function test_every_listed_page_has_its_own_title_description_and_valid_schema(): void
    {
        $seen = [];
        preg_match_all('/<loc>([^<]+)/', (string) $this->get('/sitemap.xml')->assertOk()->getContent(), $urls);
        $this->assertGreaterThan(30, count($urls[1]));

        foreach ($urls[1] as $url) {
            $html = (string) $this->get($url)->assertOk()->getContent();
            preg_match('/<title>([^<]+)/', $html, $title);
            preg_match('/name="description" content="([^"]+)/', $html, $description);
            preg_match('/ld\+json"[^>]*>(.+?)<\/script>/s', $html, $schema);

            $this->assertStringContainsString('<link rel="canonical" href="'.$url.'">', $html);
            $this->assertSame(1, substr_count($html, '<h1'), $url);
            $this->assertGreaterThanOrEqual(60, mb_strlen($description[1]), $url);
            $this->assertLessThanOrEqual(175, mb_strlen(html_entity_decode($description[1])), $url);
            $this->assertNotContains($title[1], $seen, $url);
            $this->assertNotContains($description[1], $seen, $url);
            $this->assertContains('Organization', array_column(json_decode($schema[1], true, flags: JSON_THROW_ON_ERROR)['@graph'], '@type'));
            array_push($seen, $title[1], $description[1]);
        }
    }

    public function test_a_post_is_described_as_an_article_and_list_pages_have_their_own_address(): void
    {
        foreach (range(1, 14) as $i) {
            Post::create(['slug' => "post-$i", 'title' => ['bn' => "লেখা $i </script>"], 'excerpt' => ['bn' => 'সংক্ষেপ'], 'body' => ['bn' => 'x'], 'published_at' => now()->subDays($i)]);
        }

        $this->get('/blog/post-1')->assertOk()->assertSee('"@type":"BlogPosting"', false)->assertSee('content="article"', false)->assertDontSee('লেখা 1 </script>', false);
        $this->get('/blog?page=2')->assertOk()->assertSee('<link rel="canonical" href="'.url('/blog').'?page=2">', false);
        $this->get('/blog?page=1')->assertOk()->assertSee('<link rel="canonical" href="'.url('/blog').'">', false);
        $this->get('/login')->assertOk()->assertSee('content="noindex"', false)->assertDontSee('ld+json', false);
    }

    public function test_a_long_title_drops_the_site_name_instead_of_being_cut_off(): void
    {
        $this->assertSame('SEO | mehmedit', Seo::title('SEO'));
        $this->assertSame(str_repeat('a', 55), Seo::title(str_repeat('a', 55)));
        $this->get('/en')->assertSee('"Mehmed IT","মেহমেদ আইটি', false);
    }

    public function test_list_pages_that_do_not_exist_are_not_found(): void
    {
        $this->get('/blog')->assertOk();
        $this->get('/blog?page=9')->assertNotFound();
        $this->get('/work?page=9')->assertNotFound();
    }

    public function test_a_refused_database_connection_asks_visitors_to_come_back(): void
    {
        $refused = new PDOException('SQLSTATE[HY000] [2002] Operation not permitted');
        Route::get('/refused', fn () => throw new QueryException('mysql', 'select 1', [], $refused));
        Route::get('/broken', fn () => throw new QueryException('mysql', 'select 1', [], new PDOException('SQLSTATE[42S02] no table')));

        $this->get('/refused')->assertServiceUnavailable()->assertHeader('Retry-After', '60');
        $this->get('/broken')->assertInternalServerError();
    }

    public function test_a_refused_database_connection_is_tried_again(): void
    {
        Sleep::fake();
        $connector = new class extends PatientMySqlConnector
        {
            public int $tries = 0;

            public string $message = 'SQLSTATE[HY000] [2002] Operation not permitted';

            protected function open(string $dsn, array $config, array $options): PDO
            {
                return ++$this->tries < 3 ? throw new PDOException($this->message) : new PDO('sqlite::memory:');
            }
        };

        $this->assertInstanceOf(PDO::class, $connector->createConnection('', [], []));
        $this->assertSame(3, $connector->tries);

        [$connector->tries, $connector->message] = [0, 'SQLSTATE[HY000] [1045] Access denied'];
        $this->expectExceptionMessage('Access denied');
        $connector->createConnection('', [], []);
    }

    public function test_footer_links_to_every_active_service(): void
    {
        Service::query()->where('slug', 'seo')->update(['is_active' => false]);
        $footer = fn (string $path): string => Str::after((string) $this->get($path)->assertOk()->getContent(), '<footer');

        $this->assertStringContainsString('/services/website"', $footer('/contact'));
        $this->assertStringContainsString('/en/services/website"', $footer('/en/contact'));
        $this->assertStringNotContainsString('/services/seo"', $footer('/contact'));
    }

    public function test_more_services_lists_only_active_sites_and_home_links_to_it(): void
    {
        Tool::query()->where('url', 'https://news.mehmedit.com')->update(['is_active' => false]);

        $this->get('/more-services')->assertOk()->assertSee('href="https://sms.mehmedit.com"', false)->assertDontSee('news.mehmedit.com');
        $this->get('/')->assertSee('/more-services')->assertDontSee('sms.mehmedit.com');
        $this->get('/search?q=replypilot')->assertSee('https://autoreply.mehmedit.com');
    }

    public function test_scripts_in_rich_text_are_removed(): void
    {
        Post::create(['slug' => 'x', 'title' => ['bn' => '<script>alert(1)</script>'], 'excerpt' => ['bn' => 'x'], 'published_at' => now()->subMinute(),
            'body' => ['bn' => '<p onclick="evil()">ঠিক আছে</p><script>evil()</script><a href="javascript:evil()">x</a>']]);

        $this->get('/blog/x')->assertOk()->assertSee('ঠিক আছে')->assertDontSee('evil()', false)->assertDontSee('<script>alert(1)', false);
    }

    public function test_search_escapes_input_and_finds_both_languages(): void
    {
        $this->get('/search?q='.urlencode('বিজ্ঞাপন'))->assertOk()->assertSee('/services/facebook-ads');
        $this->get('/en/search?q=FACEBOOK')->assertOk()->assertSee('/en/services/facebook-ads');
        $this->get('/search?q='.urlencode('<script>x</script>'))->assertOk()->assertDontSee('<script>x</script>', false);
        $this->get('/search?q[]=array')->assertOk();
    }

    public function test_the_first_blog_posts_are_complete_and_their_links_work(): void
    {
        Storage::fake('public');
        $this->seed(PostSeeder::class);
        Post::query()->where('slug', 'what-is-seo')->firstOrFail()->update(['title' => ['bn' => 'বদলানো', 'en' => 'Changed']]);
        $this->seed(PostSeeder::class);

        $posts = Post::query()->published()->get();
        $this->assertCount(18, $posts);
        $this->assertSame('Changed', $posts->firstWhere('slug', 'what-is-seo')?->t('title', 'en'));

        $links = [];
        foreach ($posts as $post) {
            Storage::disk('public')->assertExists((string) $post->image);
            foreach (['bn' => '', 'en' => '/en'] as $locale => $prefix) {
                $this->assertNotEmpty($post->title[$locale]);
                $this->assertLessThanOrEqual(158, mb_strlen($post->excerpt[$locale]), $post->slug);
                $html = (string) $this->get("$prefix/blog/{$post->slug}")->assertOk()->assertSee('/blog/', false)->getContent();
                $prose = Str::between($html, '<div class="prose">', '</article>');
                $this->assertStringContainsString('<h2>', $prose);
                $this->assertStringNotContainsString('](', $prose);
                preg_match_all('~href="(/[^"]*)"~', $prose, $found);
                $this->assertNotEmpty($found[1], $post->slug);
                foreach ($found[1] as $link) {
                    $this->assertSame($locale === 'en', str_starts_with($link, '/en/'), $link);
                    $links[$link] = true;
                }
            }
        }

        foreach (array_keys($links) as $link) {
            $this->get($link)->assertOk();
        }
        $this->get('/blog')->assertOk()->assertSee('is-lead', false);
        $this->get('/sitemap.xml')->assertSee('/en/blog/what-is-seo</loc>', false);
    }

    public function test_service_and_landing_pages_answer_questions_and_their_links_work(): void
    {
        $this->seed(PostSeeder::class);
        $services = Service::query()->active()->pluck('slug');
        $links = [];

        foreach (['bn' => '', 'en' => '/en'] as $locale => $prefix) {
            foreach ([...$services->map(fn (string $slug): string => "/services/$slug"), ...array_map(fn (string $slug): string => "/$slug", array_keys(LandingController::PAGES))] as $path) {
                $html = (string) $this->get($prefix.$path)->assertOk()->getContent();
                preg_match('/ld\+json"[^>]*>(.+?)<\/script>/s', $html, $schema);
                $graph = collect(json_decode($schema[1], true, flags: JSON_THROW_ON_ERROR)['@graph'])->keyBy('@type');

                // Search engines only accept questions that visitors can read on the page as well.
                $this->assertGreaterThanOrEqual(4, count($graph['FAQPage']['mainEntity']), $path);
                foreach ($graph['FAQPage']['mainEntity'] as $question) {
                    $this->assertStringContainsString(e($question['name']), $html);
                    $this->assertStringContainsString(e($question['acceptedAnswer']['text']), $html);
                }

                $details = Str::between($html, 'split details">', '<section');
                $this->assertGreaterThan(900, mb_strlen(strip_tags($details)), $prefix.$path);
                preg_match_all('~href="(/[^"]*)"~', $details, $found);
                foreach ($found[1] as $link) {
                    $this->assertSame($locale === 'en', str_starts_with($link, '/en/'), $link);
                    $links[$link] = true;
                }
            }
        }

        foreach (array_keys($links) as $link) {
            $this->get($link)->assertOk();
        }
    }

    public function test_service_content_never_overwrites_the_admin_panel(): void
    {
        $service = Service::query()->where('slug', 'seo')->firstOrFail();
        $service->update(['seo_title' => ['bn' => 'আমার টাইটেল', 'en' => 'My title'], 'faq' => null]);
        $this->seed(ServiceContentSeeder::class);

        $this->get('/services/seo')->assertOk()->assertSee('<title>আমার টাইটেল | mehmedit</title>', false)->assertSee('FAQPage', false);
    }

    public function test_an_address_makes_it_a_local_business(): void
    {
        $this->get('/')->assertDontSee('ProfessionalService')->assertDontSee('PostalAddress');
        Setting::put('address', 'সাহেব বাজার, রাজশাহী');
        $this->get('/')->assertSee('ProfessionalService')->assertSee('"streetAddress":"সাহেব বাজার, রাজশাহী"', false);
        $this->get('/contact')->assertSee('সাহেব বাজার, রাজশাহী');
    }
}
