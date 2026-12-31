<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Enums\OrderStatus;
use App\Filament\Pages\HomePage;
use App\Filament\Pages\SiteSettings;
use App\Filament\Resources\Orders\Pages\ManageOrders;
use App\Filament\Resources\Packages\Pages\ManagePackages;
use App\Filament\Resources\Posts\Pages\ManagePosts;
use App\Filament\Resources\Services\Pages\ManageServices;
use App\Filament\Resources\Tools\Pages\ManageTools;
use App\Models\Admin;
use App\Models\Order;
use App\Models\Package;
use App\Models\Post;
use App\Models\Service;
use App\Models\Setting;
use App\Models\User;
use App\Support\HomeTexts;
use Database\Seeders\PostSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class AdminTest extends TestCase
{
    use RefreshDatabase;

    private function signIn(bool $twoFactor = true): Admin
    {
        $admin = Admin::create(['name' => 'Tushar', 'email' => 'admin@example.com', 'password' => 'a-long-password-1']);

        if ($twoFactor) {
            $admin->saveAppAuthenticationSecret('JBSWY3DPEHPK3PXP');
        }

        $this->actingAs($admin->refresh(), 'admin');

        return $admin;
    }

    #[DataProvider('pages')]
    public function test_pages_open_only_for_admins(string $page): void
    {
        $this->actingAs(User::factory()->create())->get("/admin$page")->assertRedirect('/admin/login');

        $this->signIn();
        $this->get("/admin$page")->assertOk()->assertHeader('X-Robots-Tag', 'noindex, nofollow');
    }

    /** @return list<array{string}> */
    public static function pages(): array
    {
        return [[''], ['/orders'], ['/inquiries'], ['/services'], ['/packages'], ['/projects'], ['/tools'], ['/posts'], ['/home-page'], ['/site-settings'], ['/profile']];
    }

    public function test_a_tool_card_only_accepts_https_links(): void
    {
        $this->signIn();
        $data = ['category' => 'ai', 'name' => ['bn' => 'টুল'], 'tagline' => ['bn' => 'কাজ'], 'sort' => 0, 'is_active' => true];

        Livewire::test(ManageTools::class)->callAction('create', [...$data, 'url' => 'javascript:alert(1)'])->assertHasFormErrors(['url']);
        Livewire::test(ManageTools::class)->callAction('create', [...$data, 'url' => 'https://a.mehmedit.com'])->assertHasNoFormErrors();
        $this->assertDatabaseCount('tools', 1);
    }

    public function test_two_factor_must_be_set_up_first(): void
    {
        $this->signIn(twoFactor: false);
        $this->assertStringContainsString('multi-factor', (string) $this->get('/admin/orders')->assertRedirect()->headers->get('Location'));
    }

    public function test_an_admin_account_cannot_use_the_customer_login(): void
    {
        Admin::create(['name' => 'T', 'email' => 'admin@example.com', 'password' => 'a-long-password-1']);
        $this->post('/login', ['email' => 'admin@example.com', 'password' => 'a-long-password-1'])->assertSessionHasErrors('email');
        $this->assertGuest('admin');
    }

    public function test_prices_are_typed_in_taka_and_stored_in_poisha(): void
    {
        $this->signIn();
        $service = Service::factory()->create();

        Livewire::test(ManagePackages::class)->callAction('create', [
            'service_id' => $service->id, 'price_minor' => '1550.50', 'name' => ['bn' => 'শুরু', 'en' => 'Starter'],
            'features' => ['bn' => ['একটা'], 'en' => ['One']], 'sort' => 0, 'is_active' => true,
        ])->assertHasNoFormErrors();

        $package = Package::sole();
        $this->assertSame(155050, $package->price_minor);
        $this->assertDatabaseHas('admin_activities', ['action' => 'created', 'subject_type' => 'Package']);

        Livewire::test(ManagePackages::class)->callTableAction('edit', $package, ['sort' => 3])->assertHasNoFormErrors();
        $this->assertSame(155050, $package->fresh()->price_minor);
    }

    public function test_a_quote_becomes_an_order_the_customer_can_pay(): void
    {
        $this->signIn();
        $customer = User::factory()->create();

        Livewire::test(ManageOrders::class)->callAction('create', ['user_id' => $customer->id, 'title' => 'বিশেষ কাজ', 'amount_minor' => '2000'])->assertHasNoFormErrors();

        $order = Order::sole();
        $this->assertSame([200000, OrderStatus::Pending], [$order->amount_minor, $order->status]);
        $this->assertTrue($customer->can('pay', $order));
        $this->assertFalse(Admin::sole()->can('delete', $order));

        Livewire::test(ManageOrders::class)->callTableAction('edit', $order, ['status' => 'in_progress'])->assertHasNoFormErrors();
        $this->assertSame(OrderStatus::InProgress, $order->fresh()->status);
    }

    public function test_services_can_be_edited(): void
    {
        $this->signIn();
        $service = Service::factory()->create();

        Livewire::test(ManageServices::class)->callTableAction('edit', $service, ['name' => ['bn' => 'নতুন নাম', 'en' => 'New name']])->assertHasNoFormErrors();
        $this->assertSame('নতুন নাম', $service->fresh()->t('name', 'bn'));
    }

    public function test_saving_in_the_panel_keeps_the_long_texts(): void
    {
        $this->signIn();
        $this->seed();
        $this->seed(PostSeeder::class);
        $service = Service::query()->where('slug', 'seo')->firstOrFail();
        $post = Post::query()->where('slug', 'wordpress-or-laravel')->firstOrFail();

        Livewire::test(ManageServices::class)->callTableAction('edit', $service, ['sort' => 3])->assertHasNoFormErrors();
        Livewire::test(ManagePosts::class)->callTableAction('edit', $post, ['title' => ['bn' => 'নতুন', 'en' => 'New']])->assertHasNoFormErrors();

        $this->assertSame($service->faq, $service->fresh()?->faq);
        $this->assertSame($service->seo_title, $service->fresh()?->seo_title);
        foreach ([[$service->details, $service->fresh()?->details], [$post->body, $post->fresh()?->body]] as [$before, $after]) {
            foreach (['bn', 'en'] as $locale) {
                foreach (['h2', 'li', 'a', 'strong', 'tr', 'th', 'td'] as $tag) {
                    $this->assertSame(preg_match_all("/<{$tag}[ >]/", $before[$locale]), preg_match_all("/<{$tag}[ >]/", $after[$locale]), "$locale $tag");
                }
            }
        }
    }

    public function test_settings_are_saved_and_shown_on_the_site(): void
    {
        $this->seed();
        $this->signIn();

        Livewire::test(SiteSettings::class)->fillForm(['whatsapp' => '8801700000000', 'email' => 'hello@example.com'])->call('save')->assertHasNoFormErrors();

        $this->get('/contact')->assertSee('wa.me/8801700000000');
    }

    public function test_the_words_of_the_home_page_are_changed_in_the_panel(): void
    {
        $this->seed();
        $this->signIn();
        $page = Livewire::test(HomePage::class)->assertFormSet(['bn.closing.heading' => __('site.closing.heading', [], 'bn')]);

        $page->call('save')->assertHasNoFormErrors();
        $this->assertSame(['bn' => [], 'en' => []], Setting::query()->findOrFail(HomeTexts::SETTING)->value);

        $page->fillForm([
            'bn.closing.heading' => "  নতুন <b>শিরোনাম</b>\n ",
            'en.closing.heading' => 'A new closing',
            'bn.hero.lines.bulk-sms' => 'নতুন এসএমএস লাইন',
            'bn.about.principles.1.0' => 'নতুন নিয়ম',
            'faq' => [['q' => ['bn' => 'নতুন প্রশ্ন?', 'en' => 'A new question?'], 'a' => ['bn' => 'নতুন উত্তর', 'en' => 'A new answer']]],
        ])->call('save')->assertHasNoFormErrors();

        $this->get('/')->assertOk()->assertSee('নতুন <b>শিরোনাম</b>')->assertSee('নতুন এসএমএস লাইন')->assertSee('নতুন নিয়ম')
            ->assertSee('"name":"নতুন প্রশ্ন?"', false)->assertDontSee(HomeTexts::original('bn')['home_faq'][0]['q']);
        $this->get('/en')->assertOk()->assertSee('A new closing')->assertSee('A new question?')->assertDontSee('নতুন এসএমএস লাইন');

        // Empty fields bring the original words back
        $page->fillForm(['bn.closing.heading' => '', 'faq' => []])->call('save')->assertHasNoFormErrors()
            ->assertFormSet(['bn.closing.heading' => HomeTexts::original('bn')['closing']['heading']]);
        $this->get('/')->assertSee(HomeTexts::original('bn')['closing']['heading'])->assertSee(HomeTexts::original('bn')['home_faq'][0]['q'])->assertSee('নতুন নিয়ম');
    }

    public function test_words_that_do_not_fit_the_home_page_are_refused(): void
    {
        $this->signIn();

        Livewire::test(HomePage::class)->fillForm([
            'bn.hero.lines.seo' => str_repeat('ক', 51),
            'faq' => [['q' => ['bn' => 'প্রশ্ন?', 'en' => ''], 'a' => ['bn' => 'উত্তর', 'en' => 'Answer']]],
        ])->call('save')->assertHasFormErrors(['bn.hero.lines.seo']);

        $this->assertNull(Setting::query()->find(HomeTexts::SETTING));
    }

    public function test_every_text_in_the_panel_exists_in_both_languages(): void
    {
        foreach (HomeTexts::keys() as $key) {
            $this->assertIsString(data_get(HomeTexts::original('bn'), $key), $key);
            $this->assertIsString(data_get(HomeTexts::original('en'), $key), $key);
        }

        $this->assertSame(HomeTexts::keys(), array_values(array_unique(HomeTexts::keys())));
    }

    public function test_unsafe_links_are_refused(): void
    {
        $this->signIn();
        Livewire::test(SiteSettings::class)->fillForm(['store_url' => 'javascript:alert(1)'])->call('save')->assertHasFormErrors(['store_url']);
    }
}
