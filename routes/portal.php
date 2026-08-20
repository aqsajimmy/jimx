<?php

use App\Livewire\Portal\About;
use App\Livewire\Portal\Blogs;
use App\Livewire\Portal\Contact;
use App\Livewire\Portal\Home;
use App\Livewire\Portal\Projects;
use App\Livewire\Portal\WebsiteTemplates;
use Illuminate\Support\Facades\Route;


Route::livewire('/', Home::class)->name('portal.home');
Route::livewire('/about', About::class)->name('portal.about');
Route::livewire('/blogs', Blogs::class)->name('portal.blogs');
Route::livewire('/projects', Projects::class)->name('portal.projects');
Route::livewire('/website-templates', WebsiteTemplates::class)->name('portal.website-templates');
Route::livewire('/contact', Contact::class)->name('portal.contact');

Route::get('/{slug}', function ($slug) {
    $article = \App\Models\Article::where('slug', $slug)->firstOrFail();
    return view('portal.article', compact('article'));
})->name('portal.article');
