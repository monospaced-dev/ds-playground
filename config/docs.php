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
            'menu' => ['title' => 'Menu', 'description' => 'A list of actions that pops up from a button.', 'component' => 'menu', 'keywords' => 'dropdown actions popover more kebab sort'],
            'command-palette' => ['title' => 'Command palette', 'description' => 'Type to jump anywhere or do anything, with ⌘K.', 'component' => 'command-palette', 'keywords' => 'search cmd k spotlight quick actions'],
        ],
        'Forms' => [
            'form-control' => ['title' => 'Form control', 'description' => 'A field\'s label, hint and validation message, wired to the input inside.', 'component' => 'form-control', 'keywords' => 'field label hint error validation'],
            'text-input' => ['title' => 'Text input', 'description' => 'A single-line field for text, email, numbers and search.', 'component' => 'text-input', 'keywords' => 'input field email password search number'],
            'textarea' => ['title' => 'Textarea', 'description' => 'A multi-line field that grows with what\'s typed.', 'component' => 'textarea', 'keywords' => 'multiline notes message'],
            'select' => ['title' => 'Select', 'description' => 'The native dropdown, styled to match, for short lists.', 'component' => 'select', 'keywords' => 'dropdown options optgroup'],
            'combobox' => ['title' => 'Combobox', 'description' => 'Type to filter a long list, or search the server, then pick one.', 'component' => 'combobox', 'keywords' => 'autocomplete typeahead search select'],
            'date-picker' => ['title' => 'Date picker', 'description' => 'A field that opens a calendar, optionally with a time or a start and end time.', 'component' => 'date-picker', 'keywords' => 'calendar date time range datetime'],
            'calendar' => ['title' => 'Calendar', 'description' => 'A month grid for choosing a day, a range, or several days.', 'component' => 'calendar', 'keywords' => 'date month range multiple'],
            'time-slots' => ['title' => 'Time slots', 'description' => 'Pick a start time from what\'s open, with taken and nearly full times shown.', 'component' => 'time-slots', 'keywords' => 'time booking availability appointment'],
            'checkbox' => ['title' => 'Checkbox', 'description' => 'A yes or no sent with a form, alone or in a group.', 'component' => 'checkbox', 'keywords' => 'check choice group select all'],
            'radio' => ['title' => 'Radio and choice group', 'description' => 'Pick exactly one of a few options, as a list or as cards.', 'component' => 'radio', 'keywords' => 'radio button choice group fieldset cards'],
            'toggle' => ['title' => 'Toggle', 'description' => 'A switch for settings that take effect at once.', 'component' => 'toggle', 'keywords' => 'switch setting on off'],
            'file-upload' => ['title' => 'File upload', 'description' => 'Choose or drop files; send them with the form or as soon as they\'re picked.', 'component' => 'file-upload', 'keywords' => 'file drop upload attachment image'],
            'segmented-control' => ['title' => 'Segmented control', 'description' => 'Two to five options side by side: a view, a mode, a density.', 'component' => 'segmented-control', 'keywords' => 'toggle group view mode switch'],
        ],
        'Navigation' => [
            'sidebar' => ['title' => 'Sidebar and app shell', 'description' => 'The main navigation of an app, and the frame that holds it.', 'component' => 'sidebar', 'keywords' => 'nav layout shell menu drawer account'],
            'tabs' => ['title' => 'Tabs', 'description' => 'Switch between sections of one thing, or between views with their own URL.', 'component' => 'tabs', 'keywords' => 'tab panel sections views'],
            'stepper' => ['title' => 'Stepper', 'description' => 'Where someone is in a task with a few fixed steps.', 'component' => 'stepper', 'keywords' => 'steps progress wizard'],
            'pagination' => ['title' => 'Pagination', 'description' => 'Move through pages of a list, from a Laravel paginator.', 'component' => 'pagination', 'keywords' => 'pages paginate next previous'],
        ],
        'Overlays' => [
            'dialog' => ['title' => 'Dialog', 'description' => 'A modal window for something that needs an answer first.', 'component' => 'dialog', 'keywords' => 'modal confirm popup'],
            'drawer' => ['title' => 'Drawer', 'description' => 'A side panel for details and actions, over the page.', 'component' => 'drawer', 'keywords' => 'sheet side panel slide over details'],
            'tooltip' => ['title' => 'Tooltip', 'description' => 'A short label on hover and keyboard focus.', 'keywords' => 'hint title hover label'],
        ],
        'Feedback' => [
            'banner' => ['title' => 'Banner', 'description' => 'A message that belongs to the page, until it\'s dealt with.', 'component' => 'banner', 'keywords' => 'alert notice message warning error'],
            'toast' => ['title' => 'Toast', 'description' => 'A short confirmation that something just happened.', 'component' => 'toaster', 'keywords' => 'notification snackbar flash message undo'],
            'empty-state' => ['title' => 'Empty state', 'description' => 'What shows where content would be, and the way forward.', 'component' => 'empty-state', 'keywords' => 'blank no results zero nothing'],
            'loading' => ['title' => 'Loading', 'description' => 'Skeletons and spinners for content on its way.', 'component' => 'loading', 'keywords' => 'skeleton spinner placeholder progress'],
        ],
        'Data display' => [
            'table' => ['title' => 'Table', 'description' => 'Rows and columns, with sorting and selection.', 'component' => 'table', 'keywords' => 'grid rows columns sort select bulk'],
            'card' => ['title' => 'Card', 'description' => 'A raised surface that groups one thing.', 'component' => 'card', 'keywords' => 'panel box tile container'],
            'badge' => ['title' => 'Badge', 'description' => 'A short label: New, Paid, 3.', 'component' => 'badge', 'keywords' => 'tag label chip pill count'],
            'avatar' => ['title' => 'Avatar', 'description' => 'A person or a business: a photo, or initials on a tint.', 'component' => 'avatar', 'keywords' => 'profile picture initials user stack'],
            'description-list' => ['title' => 'Description list', 'description' => 'Labels and values about one thing.', 'component' => 'description-list', 'keywords' => 'details key value properties copy'],
            'timeline' => ['title' => 'Timeline', 'description' => 'What happened, in order.', 'component' => 'timeline', 'keywords' => 'history activity log audit feed'],
        ],
        'Scheduling' => [
            'schedule' => ['title' => 'Schedule', 'description' => 'A time grid for a day or a week, across stylists, rooms or days.', 'component' => 'schedule', 'keywords' => 'calendar day week appointments grid booking'],
            'kanban' => ['title' => 'Kanban', 'description' => 'Columns of cards that move between stages.', 'component' => 'kanban', 'keywords' => 'board drag drop columns stages'],
        ],
        'Examples' => [
            'sign-in' => ['title' => 'Sign in', 'description' => 'A staff sign-in page: a card, two large fields and one button.', 'keywords' => 'login auth password block template'],
            'booking' => ['title' => 'Booking flow', 'description' => 'Pick a day and a time, with progress and a running summary.', 'keywords' => 'book appointment checkout wizard block template'],
            'staff-day' => ['title' => 'Staff schedule', 'description' => 'The day across stylists, with details in a drawer.', 'keywords' => 'calendar day view appointments block template'],
            'dashboard' => ['title' => 'Dashboard', 'description' => 'The week in four numbers, what\'s next, and what just happened.', 'keywords' => 'overview stats home block template'],
        ],
    ],
];
