<?php

use App\Enums\ReviewPlatform;
use App\Http\Controllers\ArticlesController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\DiscordInteractionController;
use App\Models\Review;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get(
    '/articles/prestashop/{slug}',
    function ($slug) {
        return Redirect::to(
            route('article', [
                'categorySlug' => 'e-commerce',
                'slug' => $slug,
            ]),
            301
        );
    }
);

Route::get('/articles/prestashop', function () {
    return Redirect::to(route('category', ['slug' => 'e-commerce']), 301);
});

/**
 * Routes
 */
Route::redirect('/prestashop', '/application-web-bordeaux/e-commerce-sur-mesure', 301);
Route::redirect('/sur-mesure/e-commerce-bordeaux', '/application-web-bordeaux/e-commerce-sur-mesure', 301);
Route::redirect('/laravel', '/application-web-bordeaux', 301);
Route::redirect('/sur-mesure-bordeaux', '/application-web-bordeaux', 301);

Route::get(
    '/',
    function () {
        return view('pages.home', [
            'reviews' => Review::query()->mostRecentFirst()->get(),
        ]);
    }
)->name('home');

Route::get(
    '/webflow-bordeaux',
    function () {
        return view('pages.webflow');
    }
)->name('webflow');

Route::get(
    '/application-web-bordeaux',
    function () {
        return view('pages.laravel', [
            'caseStudyReview' => Review::query()
                ->where('name', 'David')
                ->where('platform', ReviewPlatform::Google)
                ->first(),
        ]);
    }
)->name('laravel');

Route::get(
    '/application-web-bordeaux/e-commerce-sur-mesure',
    function () {
        return view('pages.ecommerce', [
            'caseStudyReview' => Review::query()
                ->where('name', 'Maxime S.')
                ->where('platform', ReviewPlatform::Google)
                ->first(),
        ]);
    }
)->name('ecommerce');

Route::get(
    '/masquage-donnees-personnelles-ia',
    function () {
        return view('pages.rgpd-mask');
    }
)->name('rgpdMask');

Route::get(
    '/methode',
    function () {
        return view('pages.method');
    }
)->name('method');

Route::get(
    '/contact',
    function () {
        return redirect('/');
    }
);

Route::get(
    '/mentions-legales',
    function () {
        return view('pages.legal-notices');
    }
)->name('legal-notices');

Route::post('/contact', [ContactController::class, 'send'])
    ->middleware('throttle:5,1')
    ->name('contact');

Route::post(
    '/discord/interactions',
    [DiscordInteractionController::class, 'handle']
)->middleware('discord.signature')->name('discord.interactions');

Route::get(
    '/articles',
    [ArticlesController::class, 'index']
)->name('articles');

Route::get(
    '/articles/preview/{article}',
    [ArticlesController::class, 'preview']
)->middleware('signed')->name('articles.preview');

Route::get(
    '/articles/{slug}',
    [CategoryController::class, 'show']
)->name('category');

Route::get(
    '/articles/{categorySlug}/{slug}',
    [ArticlesController::class, 'show']
)->name('article');
