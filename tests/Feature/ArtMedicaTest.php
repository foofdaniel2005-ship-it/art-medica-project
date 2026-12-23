<?php

use App\Models\Project;
use App\Models\Promotion;
use App\Models\User;
use Database\Seeders\ClinicContentSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->seed(ClinicContentSeeder::class);
});

it('renders all client pages with required head meta tags, favicons and open graph', function (string $url) {
    $response = $this->get($url);

    $response->assertOk();
    $response->assertSee('<title>', false);
    $response->assertSee('name="description"', false);
    $response->assertSee('name="keywords"', false);
    $response->assertSee('rel="icon"', false);
    $response->assertSee('property="og:title"', false);
    $response->assertSee('property="og:description"', false);
    $response->assertSee('property="og:image"', false);
    $response->assertSee('property="og:url"', false);
})->with([
    'home' => '/',
    'promotions' => '/promotions',
    'promotion show' => '/promotions/nitevoj-lifting-lepestok',
    'projects' => '/projects',
    'about' => '/about',
    'contacts' => '/contacts',
    'documents' => '/documents',
    'faq' => '/faq',
    'services index' => '/services',
    'services section' => '/services/plasticheskaya-hirurgiya',
    'services category' => '/services/plasticheskaya-hirurgiya/plastika-lica',
]);

it('redirects guests from admin panel to login', function () {
    $this->get('/admin/promotions')->assertRedirect('/login');
    $this->get('/admin/projects')->assertRedirect('/login');
});

it('performs full CRUD for promotions and displays them on client pages', function () {
    $user = User::factory()->create();

    // Create
    $this->actingAs($user)
        ->post(route('admin.promotions.store'), [
            'category' => 'Косметология',
            'title' => 'Тестовая акция на биоревитализацию',
            'excerpt' => 'Краткий анонс тестовой акции для проверки.',
            'content' => 'Подробное описание тестовой акции для проверки вывода на сайт.',
            'published_at' => '2025-05-01',
            'is_active' => '1',
        ])
        ->assertRedirect(route('admin.promotions.index'));

    $promotion = Promotion::where('title', 'Тестовая акция на биоревитализацию')->firstOrFail();

    // Read on client pages
    $this->get('/promotions')->assertOk()->assertSee('Тестовая акция на биоревитализацию');
    $this->get(route('promotions.show', $promotion->slug))->assertOk()->assertSee('Подробное описание тестовой акции');

    // Update
    $this->actingAs($user)
        ->put(route('admin.promotions.update', $promotion), [
            'category' => 'Косметология',
            'title' => 'Обновлённая тестовая акция',
            'excerpt' => 'Обновлённый анонс.',
            'content' => 'Обновлённое описание.',
            'published_at' => '2025-05-02',
            'is_active' => '1',
        ])
        ->assertRedirect(route('admin.promotions.index'));

    $this->get('/promotions')->assertSee('Обновлённая тестовая акция');

    // Delete
    $this->actingAs($user)
        ->delete(route('admin.promotions.destroy', $promotion))
        ->assertRedirect(route('admin.promotions.index'));

    $this->assertDatabaseMissing('promotions', ['id' => $promotion->id]);
});

it('performs full CRUD for projects and displays them on client pages', function () {
    $user = User::factory()->create();

    // Create
    $this->actingAs($user)
        ->post(route('admin.projects.store'), [
            'category' => 'Проекты / Хирургия',
            'title' => 'Новый медицинский проект центра',
            'description' => 'Описание нового проекта для проверки.',
            'content' => 'Детальный текст проекта.',
            'published_at' => '2025-05-10',
            'is_featured' => '1',
            'is_active' => '1',
        ])
        ->assertRedirect(route('admin.projects.index'));

    $project = Project::where('title', 'Новый медицинский проект центра')->firstOrFail();

    // Read on home and projects pages
    $this->get('/')->assertOk()->assertSee('Новый медицинский проект центра');
    $this->get('/projects')->assertOk()->assertSee('Новый медицинский проект центра');

    // Update
    $this->actingAs($user)
        ->put(route('admin.projects.update', $project), [
            'category' => 'Проекты / Хирургия',
            'title' => 'Обновлённый проект центра',
            'description' => 'Обновлённое описание проекта.',
            'content' => 'Обновлённый текст.',
            'published_at' => '2025-05-11',
            'is_active' => '1',
        ])
        ->assertRedirect(route('admin.projects.index'));

    $this->get('/projects')->assertSee('Обновлённый проект центра');

    // Delete
    $this->actingAs($user)
        ->delete(route('admin.projects.destroy', $project))
        ->assertRedirect(route('admin.projects.index'));

    $this->assertDatabaseMissing('projects', ['id' => $project->id]);
});
