<?php

namespace App\Http\Controllers;

use App\Docs\Docs;

class DocsPage
{
    public function __invoke(string $slug = 'introduction')
    {
        $page = Docs::find($slug);
        abort_unless($page && view()->exists("docs.pages.$slug"), 404);
        Docs::resetLabels();

        return view("docs.pages.$slug", ['page' => $page]);
    }
}
