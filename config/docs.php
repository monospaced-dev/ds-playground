<?php

/*
| The docs site's pages, in sidebar order. Each section is a heading in the sidebar; each page
| is resources/views/docs/pages/{slug}.blade.php at /docs/{slug}.
|
|   title        the page's name (sidebar, title bar, search)
|   description  one line under the title, and in search results
|   component    for component pages: the x-ui component the page is about
|   keywords     extra words search matches ("calendar" for the date picker)
*/
return [
    'sections' => [
        'Getting started' => [
            'introduction' => ['title' => 'Introduction', 'description' => 'Blade components and tokens for calm, accessible Laravel apps.', 'keywords' => 'overview start about'],
            'installation' => ['title' => 'Installation', 'description' => 'Add the package, put the assets in your layout, and build a first form.', 'keywords' => 'install setup composer layout assets toaster'],
            'theming' => ['title' => 'Theming', 'description' => 'Color modes, overriding tokens, and changing the design system itself.', 'keywords' => 'dark mode light tokens customize brand'],
            'conventions' => ['title' => 'Conventions', 'description' => 'The house rules for building screens, and the mistakes each one prevents.', 'keywords' => 'rules guidelines ai agents llms gotchas'],
        ],
        'Foundations' => [
            'colors' => ['title' => 'Colors', 'description' => 'Role colors for text, surfaces, borders and states, in light and dark.', 'keywords' => 'tokens palette theme dark mode contrast'],
            'typography' => ['title' => 'Typography', 'description' => 'One family, eight text styles, and tabular numbers for anything in columns.', 'keywords' => 'type font text size geist heading'],
            'spacing' => ['title' => 'Spacing and radius', 'description' => 'A 4px spacing scale, corner radii, and shared control heights.', 'keywords' => 'space gap padding margin radius corners height'],
            'elevation' => ['title' => 'Shadows and motion', 'description' => 'How far things sit above the page, and how they move.', 'keywords' => 'shadow elevation animation duration easing reduced motion'],
            'icons' => ['title' => 'Icons', 'description' => '16px line icons in the color of the text around them.', 'keywords' => 'svg glyph symbol'],
            'statuses' => ['title' => 'Statuses', 'description' => 'Your app\'s states, each with one word, one color and one shape everywhere.', 'component' => 'status', 'keywords' => 'state badge booking confirmed pending'],
        ],
        'Actions' => [
            'button' => ['title' => 'Button', 'description' => 'An action: submit a form, save, open a dialog, or go somewhere.', 'component' => 'button', 'keywords' => 'icon button link submit loading'],
        ],
        'Forms' => [
            'date-picker' => ['title' => 'Date picker', 'description' => 'A field that opens a calendar, optionally with a time or a start and end time.', 'component' => 'date-picker', 'keywords' => 'calendar date time range datetime'],
        ],
    ],
];
