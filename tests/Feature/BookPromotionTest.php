<?php

use App\Mail\ContactInquiryReply;
use App\Models\Book;
use App\Models\ContactInquiry;
use App\Models\Promotion;
use App\Models\PromotionPlan;
use App\Models\User;
use App\Services\StripeCheckoutService;
use Database\Seeders\DatabaseSeeder;
use Database\Seeders\SampleCatalogSeeder;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Inertia\Testing\AssertableInertia as Assert;
use Stripe\Checkout\Session;

it('lets authors create books that appear in the public catalog', function () {
    Storage::fake('public');
    $author = User::factory()->create(['role' => 'author']);

    $response = $this->actingAs($author)->post(route('author.books.store'), [
        'title' => 'A Small Beginning',
        'description' => 'A story about a new beginning.',
        'price' => '299.00',
        'cover_image' => UploadedFile::fake()->image('cover.png'),
    ]);

    $response->assertRedirect(route('author.dashboard'));
    $book = Book::query()->where('title', 'A Small Beginning')->firstOrFail();
    Storage::disk('public')->assertExists($book->cover_image_path);

    $this->get(route('home'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('Welcome')
            ->where('books.0.title', 'A Small Beginning')
            ->where('books.0.author', $author->name),
        );

    $this->get(route('books.index'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('public/Books')
            ->where('books.0.title', 'A Small Beginning')
            ->where('books.0.author', $author->name),
        );

    $this->get(route('books.show', $book))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('public/Book')
            ->where('book.title', 'A Small Beginning')
            ->where('book.description', 'A story about a new beginning.')
            ->where('book.author', $author->name),
        );

    $this->get(route('contact'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('public/Contact'),
        );
});

it('does not let authors change books belonging to another author', function () {
    $author = User::factory()->create(['role' => 'author']);
    $otherAuthor = User::factory()->create(['role' => 'author']);
    $book = Book::factory()->for($otherAuthor)->create();

    $this->actingAs($author)
        ->patch(route('author.books.update', $book), [
            'title' => 'Changed title',
            'description' => 'Changed description',
            'price' => 100,
        ])
        ->assertNotFound();

    expect($book->fresh()->title)->not->toBe('Changed title');
});

it('lists the four plans and records a promotion at the configured price', function () {
    $this->seed(SampleCatalogSeeder::class);
    $author = User::factory()->create(['role' => 'author']);
    $book = Book::factory()->for($author)->create(['title' => 'A Small Beginning']);
    $plan = PromotionPlan::query()->where('slug', 'featured')->firstOrFail();
    $startDate = now()->addDay()->toDateString();
    $endDate = now()->addDays(8)->toDateString();
    $checkoutSession = Session::constructFrom([
        'id' => 'cs_test_promotion',
        'url' => 'https://checkout.stripe.test/session',
    ]);

    $checkout = Mockery::mock(StripeCheckoutService::class);
    $checkout->shouldReceive('isConfigured')->twice()->andReturnTrue();
    $checkout->shouldReceive('createSession')
        ->once()
        ->withArgs(fn (
            User $sessionAuthor,
            Book $sessionBook,
            PromotionPlan $sessionPlan,
            string $sessionStartDate,
            string $sessionEndDate,
        ): bool => $sessionAuthor->is($author)
            && $sessionBook->is($book)
            && $sessionPlan->is($plan)
            && $sessionStartDate === $startDate
            && $sessionEndDate === $endDate)
        ->andReturn($checkoutSession);
    $this->app->instance(StripeCheckoutService::class, $checkout);

    $this->actingAs($author)
        ->get(route('author.promotions'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('author/Promotions')
            ->has('plans', 4),
        );

    $this->actingAs($author)
        ->post(route('author.promotions.store'), [
            'book_id' => $book->id,
            'plan_id' => 'featured',
            'start_date' => $startDate,
            'end_date' => $endDate,
        ])
        ->assertRedirect('https://checkout.stripe.test/session');

    $this->assertDatabaseHas('promotions', [
        'user_id' => $author->id,
        'book_id' => $book->id,
        'book_title' => 'A Small Beginning',
        'plan_name' => 'Featured',
        'amount' => 999,
        'status' => 'pending',
    ]);

    $promotion = Promotion::query()->firstOrFail();

    expect($promotion->start_date->toDateString())->toBe($startDate);
    expect($promotion->end_date->toDateString())->toBe($endDate);
});

it('rejects promotion dates that end before they start', function () {
    $this->seed(SampleCatalogSeeder::class);
    $author = User::factory()->create(['role' => 'author']);
    $book = Book::factory()->for($author)->create();

    $this->actingAs($author)
        ->post(route('author.promotions.store'), [
            'book_id' => $book->id,
            'plan_id' => 'starter',
            'start_date' => now()->addDays(2)->toDateString(),
            'end_date' => now()->addDay()->toDateString(),
        ])
        ->assertSessionHasErrors('end_date');

    expect(Promotion::count())->toBe(0);
});

it('rejects promotion bookings for books owned by another author', function () {
    $author = User::factory()->create(['role' => 'author']);
    $otherAuthor = User::factory()->create(['role' => 'author']);
    $book = Book::factory()->for($otherAuthor)->create();

    $this->actingAs($author)
        ->post(route('author.promotions.store'), [
            'book_id' => $book->id,
            'plan_id' => 'starter',
            'start_date' => now()->addDay()->toDateString(),
            'end_date' => now()->addDays(2)->toDateString(),
        ])
        ->assertSessionHasErrors('book_id');

    expect(Promotion::count())->toBe(0);
});

it('restricts admin and author dashboards to their matching roles', function () {
    $author = User::factory()->create(['role' => 'author']);

    $this->actingAs($author)
        ->get(route('admin.dashboard'))
        ->assertForbidden();

    $admin = User::factory()->create(['role' => 'admin']);

    $this->actingAs($admin)
        ->get(route('admin.dashboard'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('admin/Dashboard')
            ->has('stats.authors')
            ->has('stats.orders')
            ->has('stats.openInquiries')
            ->has('stats.subscribers'),
        );

    foreach ([
        ['admin.authors', 'admin/Authors', 'authors'],
        ['admin.orders', 'admin/Orders', 'orders'],
        ['admin.inquiries', 'admin/Inquiries', 'inquiries'],
        ['admin.subscribers', 'admin/Subscribers', 'subscribers'],
    ] as [$route, $component, $prop]) {
        $this->actingAs($admin)
            ->get(route($route))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component($component)
                ->has($prop),
            );
    }

    foreach (['admin.authors', 'admin.orders', 'admin.inquiries', 'admin.subscribers'] as $route) {
        $this->actingAs($author)
            ->get(route($route))
            ->assertForbidden();
    }
});

it('requires admin credentials to use the admin login interface', function () {
    $admin = User::factory()->create(['role' => 'admin']);

    $this->post(route('login.store'), [
        'email' => $admin->email,
        'password' => 'password',
        'role' => 'author',
    ])->assertSessionHasErrors('email');

    $this->assertGuest();

    $this->post(route('login.store'), [
        'email' => $admin->email,
        'password' => 'password',
        'role' => 'admin',
    ])->assertRedirect(route('admin.dashboard'));

    $this->assertAuthenticatedAs($admin);
});

it('provides separate admin and author login pages', function () {
    $this->get(route('admin.login'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('auth/Login')
            ->where('role', 'admin'),
        );

    $this->get(route('author.login'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('auth/Login')
            ->where('role', 'author'),
        );
});

it('seeds a working administrator account', function () {
    $this->seed(DatabaseSeeder::class);

    $this->assertDatabaseHas('users', [
        'email' => 'admin@example.test',
        'role' => 'admin',
    ]);
});

it('emails an admin reply and marks the contact inquiry as replied', function () {
    Mail::fake();
    $admin = User::factory()->create(['role' => 'admin']);
    $inquiry = ContactInquiry::factory()->create([
        'email' => 'reader@example.com',
        'status' => 'pending',
    ]);

    $this->actingAs($admin)
        ->post(route('admin.inquiries.reply', $inquiry), [
            'reply' => 'Thanks for getting in touch.',
        ])
        ->assertRedirect(route('admin.inquiries'));

    $this->assertDatabaseHas('contact_inquiries', [
        'id' => $inquiry->id,
        'reply' => 'Thanks for getting in touch.',
        'status' => 'replied',
    ]);

    Mail::assertSent(ContactInquiryReply::class, fn (ContactInquiryReply $mail) => $mail->reply === 'Thanks for getting in touch.');
});

it('stores public contact inquiries and newsletter subscriptions', function () {
    $this->post(route('contact-inquiries.store'), [
        'name' => 'Reader',
        'email' => 'reader@example.com',
        'message' => 'I have a question about a book.',
    ])
        ->assertRedirect(route('contact'))
        ->assertSessionHas('success', 'Your message has been received.');

    $this->post(route('newsletter-subscribers.store'), [
        'email' => 'reader@example.com',
    ])
        ->assertRedirect(route('home'))
        ->assertSessionHas('newsletterSuccess', 'You are subscribed to the newsletter.');

    $this->assertDatabaseHas('contact_inquiries', [
        'email' => 'reader@example.com',
        'subject' => 'I have a question about a book.',
    ]);
    $this->assertDatabaseHas('newsletter_subscribers', [
        'email' => 'reader@example.com',
    ]);
});

it('returns contact form validation errors to the contact page', function () {
    $this->from(route('contact'))
        ->post(route('contact-inquiries.store'), [
            'name' => 'Reader',
            'email' => 'not-an-email',
            'message' => '',
        ])
        ->assertRedirect(route('contact'))
        ->assertSessionHasErrors(['email', 'message']);
});
