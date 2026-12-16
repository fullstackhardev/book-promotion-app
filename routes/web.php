<?php

use App\Http\Controllers\Admin\AuthorsController;
use App\Http\Controllers\Admin\ContactInquiryReplyController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\InquiriesController;
use App\Http\Controllers\Admin\NewsletterSubscribersController;
use App\Http\Controllers\Admin\OrdersController;
use App\Http\Controllers\Author\BookController;
use App\Http\Controllers\Author\DashboardController as AuthorDashboardController;
use App\Http\Controllers\Author\PromotionController;
use App\Http\Controllers\ContactInquiryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\NewsletterSubscriberController;
use App\Http\Controllers\PublicSite\CatalogController;
use App\Http\Controllers\PublicSite\ContactPageController;
use App\Http\Controllers\StripeWebhookController;
use App\Http\Controllers\Teams\TeamInvitationController;
use App\Http\Middleware\EnsureTeamMembership;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', HomeController::class)->name('home');
Route::get('/books', [CatalogController::class, 'index'])->name('books.index');
Route::get('/books/{book}', [CatalogController::class, 'show'])
    ->whereNumber('book')
    ->name('books.show');
Route::get('/contact', ContactPageController::class)->name('contact');
Route::post('/contact', [ContactInquiryController::class, 'store'])
    ->middleware('throttle:10,1')
    ->name('contact-inquiries.store');
Route::post('/newsletter', [NewsletterSubscriberController::class, 'store'])
    ->middleware('throttle:10,1')
    ->name('newsletter-subscribers.store');
Route::post('/stripe/webhook', StripeWebhookController::class)->name('stripe.webhook');

Route::get('/author/login', function (Request $request) {
    if ($request->user()) {
        return redirect()->route($request->user()->isAdmin() ? 'admin.dashboard' : 'author.dashboard');
    }

    return Inertia::render('auth/Login', ['role' => 'author']);
})->name('author.login');

Route::get('/admin/login', function (Request $request) {
    if ($request->user()) {
        return redirect()->route($request->user()->isAdmin() ? 'admin.dashboard' : 'author.dashboard');
    }

    return Inertia::render('auth/Login', ['role' => 'admin']);
})->name('admin.login');

Route::middleware(['auth', 'role:author'])->prefix('author')->name('author.')->group(function () {
    Route::get('/dashboard', AuthorDashboardController::class)->name('dashboard');
    Route::post('/books', [BookController::class, 'store'])->name('books.store');
    Route::patch('/books/{book}', [BookController::class, 'update'])->name('books.update');
    Route::delete('/books/{book}', [BookController::class, 'destroy'])->name('books.destroy');
    Route::get('/promotions', [PromotionController::class, 'index'])->name('promotions');
    Route::post('/promotions', [PromotionController::class, 'store'])
        ->middleware('throttle:10,1')
        ->name('promotions.store');
    Route::get('/promotions/success', [PromotionController::class, 'success'])
        ->name('promotions.success');
});

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', AdminDashboardController::class)->name('dashboard');
    Route::get('/authors', AuthorsController::class)->name('authors');
    Route::get('/orders', OrdersController::class)->name('orders');
    Route::get('/inquiries', InquiriesController::class)->name('inquiries');
    Route::get('/subscribers', NewsletterSubscribersController::class)->name('subscribers');
    Route::post('/inquiries/{contactInquiry}/reply', [ContactInquiryReplyController::class, 'store'])
        ->name('inquiries.reply');
});

Route::prefix('{current_team}')
    ->middleware(['auth', 'verified', EnsureTeamMembership::class])
    ->group(function () {
        Route::get('dashboard', DashboardController::class)->name('dashboard');
    });

Route::middleware(['auth'])->group(function () {
    Route::post('invitations/{invitation}/accept', [TeamInvitationController::class, 'accept'])->name('invitations.accept');
    Route::delete('invitations/{invitation}', [TeamInvitationController::class, 'decline'])->name('invitations.decline');
});

require __DIR__.'/settings.php';
