<?php

/*
| The docs site's pages, in sidebar order. Each section is a heading in the sidebar; each page
| is resources/views/docs/pages/{slug}.blade.php at /docs/{slug}.
|
|   title        the page's name (sidebar, title bar, search)
|   description  one line under the title, and in search results
|   component    for component pages: the x-ui component whose props table it shows
|   keywords     extra words search matches ("calendar" for the date picker)
*/
return [
    'sections' => [
        'Getting started' => [
            'introduction' => [
                'title' => 'Introduction',
                'description' => 'Blade components and tokens for calm, accessible Laravel apps.',
                'keywords' => 'overview start about',
            ],
        ],
        'Foundations' => [
            'colors' => [
                'title' => 'Colors',
                'description' => 'Role colors for text, surfaces, borders and states, in light and dark.',
                'keywords' => 'tokens palette theme dark mode contrast',
            ],
        ],
        'Components' => [
            'button' => [
                'title' => 'Button',
                'description' => 'An action: submit a form, save, open a dialog, or go somewhere.',
                'component' => 'button',
                'keywords' => 'icon button link submit loading',
            ],
            'date-picker' => [
                'title' => 'Date picker',
                'description' => 'A field that opens a calendar, optionally with a time or a start and end time.',
                'component' => 'date-picker',
                'keywords' => 'calendar date time range datetime',
            ],
        ],
    ],
];
