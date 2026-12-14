<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// The site is the design system's docs.
Route::redirect('/', '/docs');
Route::redirect('/docs', '/docs/introduction');
Route::get('/docs/{slug}', \App\Http\Controllers\DocsPage::class)->where('slug', '[a-z0-9-]+')->name('docs');

// ---- Endpoints the docs' live examples call -----------------------------------------------

// Combobox example: searching clients on the server (names without accents, or a phone number)
Route::get('/combobox/clients', function (Request $request) {
    usleep(250_000);

    return response()->json(\App\Support\DemoClients::search((string) $request->query('q', '')));
})->name('combobox.clients');

// File upload example: each file is sent as soon as it's picked, and answers with an id
Route::post('/uploads', function (Request $request) {
    $request->validate(['file' => ['required', 'file', 'image', 'max:2048']], [
        'file.image' => 'That’s not an image.',
        'file.max' => 'Too big. 2 MB at most.',
    ]);
    usleep(600_000); // "Processing…"

    return response()->json([
        'id' => substr(sha1_file($request->file('file')->getRealPath()), 0, 12),
        'name' => $request->file('file')->getClientOriginalName(),
    ]);
})->name('uploads.store');
