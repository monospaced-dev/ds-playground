<?php

use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Route;

/*
| Playground: the controls are a plain GET form, so every option lives in the
| URL. Each preview is a real server render of <x-ui.button>.
*/
Route::get('/', function (Request $request) {
    $opts = [
        'variant' => ['primary', 'secondary', 'ghost', 'danger'],
        'size' => ['small', 'medium', 'large'],
        'leading' => ['none', 'calendar', 'plus', 'check', 'trash'],
        'trailing' => ['none', 'chevron-down'],
    ];

    // Only accept known values, fall back to a default otherwise
    $pick = fn (string $key, string $default) => in_array($request->query($key), $opts[$key], true)
        ? $request->query($key)
        : $default;

    $label = trim((string) $request->query('label', 'Confirm booking'));

    $s = [
        'variant' => $pick('variant', 'primary'),
        'size' => $pick('size', 'medium'),
        'leading' => $pick('leading', 'none'),
        'trailing' => $pick('trailing', 'none'),
        'label' => $label === '' ? 'Button' : mb_substr($label, 0, 40),
        'loading' => $request->boolean('loading'),
        'disabled' => $request->boolean('disabled'),
        'block' => $request->boolean('block'),
    ];

    // Build the Blade snippet shown under the preview, leaving out defaults
    $attrs = [];
    if ($s['variant'] !== 'secondary') $attrs[] = "variant=\"{$s['variant']}\"";
    if ($s['size'] !== 'medium') $attrs[] = "size=\"{$s['size']}\"";
    foreach (['loading', 'disabled', 'block'] as $flag) {
        if ($s[$flag]) $attrs[] = $flag;
    }
    $open = '<x-ui.button'.($attrs ? ' '.implode(' ', $attrs) : '').'>';
    $lines = [$open];
    if ($s['leading'] !== 'none') $lines[] = "    <x-slot:leading><x-icon.{$s['leading']} /></x-slot:leading>";
    $lines[] = '    '.$s['label'];
    if ($s['trailing'] !== 'none') $lines[] = "    <x-slot:trailing><x-icon.{$s['trailing']} /></x-slot:trailing>";
    $lines[] = '</x-ui.button>';

    return view('playground', [
        'opts' => $opts,
        's' => $s,
        'code' => implode("\n", $lines),
    ]);
})->name('playground');

Route::get('/forms', function (Request $request) {
    $opts = [
        'control' => ['text-input' => 'TextInput', 'select' => 'Select', 'textarea' => 'Textarea'],
        'type' => ['text' => 'text', 'email' => 'email', 'password' => 'password', 'search' => 'search', 'tel' => 'tel', 'number' => 'number', 'date' => 'date'],
        'size' => ['small' => 'small', 'medium' => 'medium', 'large' => 'large'],
        'leading' => ['none' => 'none', 'mail' => 'mail', 'search' => 'search', 'phone' => 'phone', 'calendar' => 'calendar'],
    ];

    $pick = fn (string $key, string $default) => array_key_exists((string) $request->query($key), $opts[$key])
        ? (string) $request->query($key)
        : $default;
    $text = fn (string $key, string $default, int $max) => mb_substr(trim((string) $request->query($key, $default)), 0, $max);

    $s = [
        'control' => $pick('control', 'text-input'),
        'type' => $pick('type', 'email'),
        'size' => $pick('size', 'medium'),
        'leading' => $pick('leading', 'mail'),
        'label' => $text('label', 'Email', 40) ?: 'Label',
        'hint' => $text('hint', "We'll send the booking confirmation here.", 80),
        'placeholder' => $text('placeholder', 'maria@example.com', 40),
        'message' => $text('message', 'Enter an email address like name@example.com.', 80) ?: 'Something is wrong here.',
        'optional' => $request->boolean('optional'),
        'disabled' => $request->boolean('disabled'),
        'invalid' => $request->boolean('invalid'),
    ];

    // Blade snippet for the current settings, defaults left out
    $esc = fn (string $v) => str_replace('"', "'", $v);
    $fc = ['label="'.$esc($s['label']).'"', 'name="email"'];
    if ($s['hint'] !== '') $fc[] = 'hint="'.$esc($s['hint']).'"';
    if ($s['optional']) $fc[] = 'optional';
    if ($s['disabled']) $fc[] = 'disabled';
    if ($s['invalid']) $fc[] = 'error="'.$esc($s['message']).'"';

    $in = [];
    $tag = 'x-ui.'.$s['control'];
    if ($s['control'] === 'text-input' && $s['type'] !== 'text') $in[] = 'type="'.$s['type'].'"';
    if ($s['control'] !== 'textarea' && $s['size'] !== 'medium') $in[] = 'size="'.$s['size'].'"';
    if ($s['placeholder'] !== '') $in[] = 'placeholder="'.$esc($s['placeholder']).'"';
    if ($s['control'] === 'select') $in[] = ':options="$services"';

    $open = "<{$tag}".($in ? ' '.implode(' ', $in) : '');
    $lines = ['<x-ui.form-control '.implode(' ', $fc).'>'];
    if ($s['control'] === 'text-input' && $s['leading'] !== 'none') {
        $lines[] = "    {$open}>";
        $lines[] = "        <x-slot:leading><x-icon.{$s['leading']} /></x-slot:leading>";
        $lines[] = "    </{$tag}>";
    } else {
        $lines[] = "    {$open} />";
    }
    $lines[] = '</x-ui.form-control>';

    return view('forms', ['opts' => $opts, 's' => $s, 'code' => implode("\n", $lines)]);
})->name('forms');

Route::view('/preview', 'preview')->name('preview');

Route::view('/gallery', 'gallery')->name('gallery');

Route::view('/choices', 'choices')->name('choices');

Route::view('/feedback', 'feedback')->name('feedback');

// Shows a toast flashed from the server, the way a real controller would after saving
Route::post('/feedback/toast', function (Request $request) {
    $variant = in_array($request->input('variant'), ['success', 'info', 'attention', 'danger'], true)
        ? $request->input('variant')
        : 'success';

    $messages = [
        'success' => 'Settings saved',
        'info' => 'Your schedule syncs every 15 minutes',
        'attention' => 'Two appointments overlap on Friday',
        'danger' => "Couldn't reach the booking engine. Try again.",
    ];

    return back()->with('toast', ['message' => $messages[$variant], 'variant' => $variant]);
})->name('feedback.toast');

Route::view('/overlays', 'overlays')->name('overlays');

Route::post('/overlays/cancel', fn () => redirect()->route('overlays')->with('toast', [
    'message' => 'Appointment cancelled',
    'action' => ['label' => 'Undo', 'href' => route('overlays')],
]))->name('overlays.cancel');

Route::post('/overlays/reschedule', function (Request $request) {
    $data = $request->validate([
        'date' => ['required', 'date', 'after_or_equal:today'],
        'time' => ['required', 'in:09:00,10:30,13:00,14:30,16:00'],
        'note' => ['nullable', 'string', 'max:300'],
    ], [
        'time.required' => 'Pick a time.',
        'time.in' => 'Pick one of the open times.',
        'date.after_or_equal' => 'Pick today or a later date.',
    ]);

    $when = Carbon::parse("{$data['date']} {$data['time']}")->format('D, M j \\a\\t g:i A');

    return redirect()->route('overlays')->with('toast', "Moved to {$when}");
})->name('overlays.reschedule');

/*
| Data page: a small in-memory list of appointments, sorted and filtered through
| the query string the same way a real controller would query the database.
*/
Route::get('/data', function (Request $request) {
    $stylists = ['Ana Reyes', 'Leo Park', 'Sam Diaz'];
    $rows = collect([
        ['Maria Lopez', 'maria@example.com', 'Color', 0, '2026-12-10 14:30', 85, 'confirmed'],
        ['James Carter', 'james.c@example.com', 'Haircut', 1, '2026-12-10 16:00', 40, 'confirmed'],
        ['Priya Shah', 'priya@example.com', 'Blowout', 0, '2026-12-11 10:15', 45, 'pending'],
        ['Daniel Kim', 'dkim@example.com', 'Haircut', 2, '2026-12-11 11:30', 40, 'pending'],
        ['Sofia Rossi', 'sofia.rossi@example.com', 'Color and cut', 0, '2026-12-11 13:00', 125, 'confirmed'],
        ['Marcus Johnson', 'marcus@example.com', 'Beard trim', 1, '2026-12-09 09:00', 20, 'completed'],
        ['Elena Petrova', 'elena.p@example.com', 'Highlights', 0, '2026-12-09 12:00', 140, 'completed'],
        ['Noah Williams', 'noah.w@example.com', 'Haircut', 2, '2026-12-08 15:30', 40, 'cancelled'],
        ['Aisha Bello', 'aisha@example.com', 'Consultation', 0, '2026-12-12 09:30', 0, 'pending'],
        ['Tom Becker', 'tom.becker@example.com', 'Blowout', 1, '2026-12-12 14:00', 45, 'confirmed'],
        ['José Martínez', 'jose.m@example.com', 'Haircut', 1, '2026-12-08 10:00', 40, 'completed'],
        ['Chloé Dubois', 'chloe@example.com', 'Gloss', 0, '2026-12-08 11:30', 50, 'completed'],
        ['Mateo García', 'mateo.g@example.com', 'Beard trim', 2, '2026-12-08 13:00', 25, 'completed'],
        ['Ava Thompson', 'ava.t@example.com', 'Blowout', 0, '2026-12-09 10:00', 45, 'completed'],
        ['Liam O’Connor', 'liam@example.com', 'Haircut', 1, '2026-12-09 14:30', 40, 'cancelled'],
        ['Mia Nguyen', 'mia.n@example.com', 'Color', 0, '2026-12-10 09:30', 85, 'confirmed'],
        ['Ethan Brooks', 'ethan@example.com', 'Haircut', 2, '2026-12-10 11:00', 40, 'confirmed'],
        ['Zoe Park', 'zoe.park@example.com', 'Trim', 1, '2026-12-10 12:15', 35, 'pending'],
        ['Camila Torres', 'camila@example.com', 'Balayage', 0, '2026-12-11 09:00', 130, 'confirmed'],
        ['Benjamin Adler', 'ben.adler@example.com', 'Haircut', 2, '2026-12-11 15:30', 40, 'pending'],
        ['Fatima Khan', 'fatima.k@example.com', 'Brow shaping', 1, '2026-12-11 16:15', 18, 'confirmed'],
        ['Diego Ramírez', 'diego@example.com', 'Haircut', 2, '2026-12-12 10:30', 40, 'confirmed'],
        ['Emily Chen', 'emily.chen@example.com', 'Highlights', 0, '2026-12-12 12:00', 120, 'pending'],
        ['Marisol Vega', 'marisol@example.com', 'Deep conditioning', 1, '2026-12-12 16:00', 30, 'confirmed'],
    ])->map(fn ($r, $i) => [
        'id' => $i + 1,
        'client' => $r[0],
        'email' => $r[1],
        'service' => $r[2],
        'stylist' => $stylists[$r[3]],
        'when' => Carbon::parse($r[4]),
        'price' => $r[5],
        'status' => $r[6],
    ]);

    $statuses = ['all', 'confirmed', 'pending', 'completed', 'cancelled', 'no_show'];
    $status = in_array($request->query('status'), $statuses, true) ? $request->query('status') : 'all';
    if ($status !== 'all') {
        $rows = $rows->where('status', $status);
    }

    $sort = in_array($request->query('sort'), ['client', 'when', 'price', 'status'], true) ? $request->query('sort') : 'when';
    $rows = $rows->sortBy(fn ($r) => $r[$sort] instanceof Carbon ? $r[$sort]->timestamp : $r[$sort], SORT_NATURAL | SORT_FLAG_CASE, $request->query('dir') === 'desc')->values();

    // Eight to a page, keeping the filter and sort in the page links
    $perPage = 8;
    $page = max(1, (int) $request->query('page', 1));
    $pages = new \Illuminate\Pagination\LengthAwarePaginator(
        $rows->forPage($page, $perPage)->values(), $rows->count(), $perPage, $page,
        ['path' => $request->url(), 'query' => $request->except('page')]
    );

    return view('data', [
        'rows' => $pages->getCollection(),
        'all' => $rows,
        'pages' => $pages,
        'status' => $status,
        'statuses' => $statuses,
        'compact' => $request->query('density') === 'compact',
    ]);
})->name('data');

Route::view('/combobox', 'combobox')->name('combobox');

// Client search for the combobox: ?q= returns options as JSON. The pause makes "Searching…" visible.
Route::get('/combobox/clients', function (Request $request) {
    usleep(250_000);

    return response()->json(\App\Support\DemoClients::search((string) $request->query('q', '')));
})->name('combobox.clients');

// Always fails, to show the combobox's error state
Route::get('/combobox/broken', fn () => abort(500))->name('combobox.broken');

Route::post('/combobox', function (Request $request) {
    $services = collect(\App\Support\DemoServices::options())->reject(fn ($s) => $s['disabled'])->pluck('value')->all();
    $data = $request->validate([
        'client' => ['required', 'string', 'max:40'],
        'service' => ['required', 'in:'.implode(',', $services)],
        'stylist' => ['required', 'in:any,ana,leo,sam'],
    ], [
        'client.required' => 'Choose a client, or add a new one.',
        'service.required' => 'Choose a service.',
        'service.in' => 'Choose a service from the list.',
        'stylist.required' => 'Choose a stylist, or first available.',
    ]);

    $client = \App\Support\DemoClients::name($data['client']) ?? $request->input('client_label', 'the new client');
    $service = collect(\App\Support\DemoServices::options())->firstWhere('value', $data['service'])['label'];

    return redirect()->route('combobox')->with('toast', "{$service} booked for {$client}");
})->name('combobox.store');

// One appointment. A drawer loads this and keeps just its panel; opened directly, it's a page.
Route::get('/appointments/{id}', function (string $id) {
    $a = \App\Support\DemoDay::find($id) ?? abort(404);
    usleep(300_000); // so the loading state is visible

    return view('appointment', ['a' => $a]);
})->whereNumber('id')->name('appointments.show');

// Tabs page: ?view= picks the link tab and ?range= the link segmented control, like real page switches
Route::get('/tabs', function (Request $request) {
    $view = in_array($request->query('view'), ['day', 'week', 'month'], true) ? $request->query('view') : 'week';
    $range = in_array($request->query('range'), ['today', 'week', 'month'], true) ? $request->query('range') : 'today';
    $steps = ['service', 'stylist', 'time', 'confirm'];
    $step = in_array($request->query('step'), $steps, true) ? $request->query('step') : 'time';
    // A long list to page through: the demo client list, three times over
    $clients = collect(array_merge(...array_fill(0, 3, \App\Support\DemoClients::ALL)));
    $page = max(1, (int) $request->query('page', 1));
    $clientPages = new \Illuminate\Pagination\LengthAwarePaginator(
        $clients->forPage($page, 6)->values(), $clients->count(), 6, $page,
        ['path' => $request->url(), 'query' => $request->except('page'), 'fragment' => 'pagination-title']
    );

    return view('tabs', compact('view', 'range', 'steps', 'step', 'clientPages'));
})->name('tabs');

Route::post('/tabs', function (Request $request) {
    $data = $request->validate([
        'reminder' => ['required', 'in:day,hours,off'],
        'density' => ['required', 'in:comfortable,compact'],
    ], ['reminder.required' => 'Choose when to send reminders.']);
    $reminder = ['day' => 'a day before', 'hours' => '2 hours before', 'off' => 'off'][$data['reminder']];

    return redirect()->route('tabs')->with('toast', "Saved: reminders {$reminder}, {$data['density']} rows");
})->name('tabs.store');

Route::view('/board', 'board')->name('board');

Route::view('/sidebar', 'sidebar')->name('sidebar');

// A card moved on the board. Nothing is stored (the playground has no database): this checks
// the move and answers with the card's new status badge and a line for the activity timeline.
Route::post('/board/move', function (Request $request) {
    $data = $request->validate([
        'id' => ['required', 'integer'],
        'to' => ['required', 'in:'.implode(',', array_keys(\App\Support\DemoBoard::COLUMNS))],
    ]);
    $a = \App\Support\DemoDay::find($data['id']) ?? abort(404);
    usleep(250_000);
    if ($request->boolean('fail')) {
        return response()->json(['message' => "Couldn’t save the move for {$a['client']}. It’s back where it was."], 503);
    }
    $status = \App\Support\DemoBoard::COLUMNS[$data['to']]['status'];
    $label = \App\Support\BookingStatus::label($status);

    return response()->json([
        'status' => $status,
        'tone' => \App\Support\DemoBoard::tone($status),
        'ended' => \Monospaced\DesignSystem\Status::find($status)['ended'],
        'badge' => Blade::render('<x-ui.status :is="$s" />', ['s' => $status]),
        'activity' => Blade::render('<x-ui.timeline-item :tone="$tone" avatar="Ana Reyes" :time="$time" class="is-new"><x-slot:title><strong>Ana Reyes</strong> moved {{ $client }} to {{ $label }}</x-slot:title></x-ui.timeline-item>', [
            'tone' => \App\Support\DemoBoard::tone($status), 'time' => 'Just now', 'client' => $a['client'], 'label' => $label,
        ]),
        'message' => "{$a['client']}: {$label}",
    ]);
})->name('board.move');

// The command palette's search: today's appointments and clients, matching name or phone
Route::get('/search', function (Request $request) {
    $q = \Illuminate\Support\Str::lower(\Illuminate\Support\Str::ascii(trim((string) $request->query('q'))));
    if ($q === '') {
        return response()->json([]);
    }
    usleep(150_000);
    $avatar = fn ($name) => ['initials' => \Monospaced\DesignSystem\Avatar::initials($name), 'tint' => \Monospaced\DesignSystem\Avatar::tint($name)];
    $appointments = collect(\App\Support\DemoDay::all())
        ->filter(fn ($a) => str_contains(\Illuminate\Support\Str::lower(\Illuminate\Support\Str::ascii($a['client'].' '.$a['service'])), $q))
        ->map(fn ($a) => ['group' => 'Today’s appointments', 'label' => $a['client'], 'description' => "{$a['service']} · {$a['time']} · ".\App\Support\BookingStatus::label($a['status']), 'href' => route('appointments.show', $a['id']), 'avatar' => $avatar($a['client'])]);
    $clients = collect(\App\Support\DemoClients::search($q, 5))
        ->map(fn ($c) => ['group' => 'Clients', 'label' => $c['label'], 'description' => $c['description'], 'action' => 'client', 'avatar' => $avatar($c['label'])]);

    return response()->json($appointments->values()->concat($clients)->all());
})->name('search');

// File upload, one file at a time as it's chosen. Nothing is kept: the playground has no
// storage to clean up, so this checks the file and answers with an id, like a real one would.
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

// File upload, posted with the form
Route::post('/forms/files', function (Request $request) {
    $data = $request->validate([
        'photo' => ['required', 'string', 'max:40'],
        'documents' => ['required', 'array', 'max:3'],
        'documents.*' => ['file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
    ], [
        'photo.required' => 'Add a profile photo.',
        'documents.required' => 'Add at least one document. Files you chose before need choosing again.',
        'documents.max' => 'Three documents at most.',
        'documents.*.mimes' => 'Documents have to be PDF, JPG or PNG.',
        'documents.*.max' => 'Each document can be 5 MB at most.',
    ]);
    $names = collect($request->file('documents'))->map->getClientOriginalName()->implode(', ');

    return redirect()->to(route('forms').'#files-title')->with('toast', 'Received '.count($data['documents']).' '.\Illuminate\Support\Str::plural('document', count($data['documents'])).": {$names}");
})->name('forms.files');

Route::view('/calendar', 'calendar')->name('calendar');

// One day's open times, for the booking calendar. A short pause so the placeholders show.
Route::get('/calendar/slots', function (Request $request) {
    $date = (string) $request->query('date');
    abort_unless(preg_match('/^\d{4}-\d{2}-\d{2}$/', $date) && strtotime($date), 404);
    usleep(350_000);

    return view('partials.time-slots', ['date' => $date]);
})->name('calendar.slots');

Route::post('/calendar', function (Request $request) {
    $data = $request->validate([
        'date' => ['required', 'date', 'after_or_equal:2026-12-12', function ($attribute, $value, $fail) {
            if (Carbon::parse($value)->isSunday()) {
                $fail('We’re closed Sundays. Pick another day.');
            }
        }],
        'vacation.start' => ['nullable', 'date'],
        'vacation.end' => ['nullable', 'date', 'after_or_equal:vacation.start'],
    ], [
        'date.required' => 'Choose a date.',
        'date.after_or_equal' => 'Pick today or a later date.',
        'vacation.end.after_or_equal' => 'The last day has to come after the first.',
    ]);

    return redirect()->route('calendar')->with('toast', 'Saved for '.Carbon::parse($data['date'])->format('D, M j'));
})->name('calendar.store');

Route::view('/example', 'example')->name('example');

Route::post('/example', function (Request $request) {
    $data = $request->validate([
        'name' => ['required', 'string', 'max:60'],
        'service' => ['required', 'string', 'max:40'],
        'email' => ['required', 'email', 'max:120'],
        'phone' => ['nullable', 'string', 'max:30'],
        'date' => ['required', 'date', 'after_or_equal:today'],
        'notes' => ['nullable', 'string', 'max:500'],
        'stylist' => ['required', 'in:Ana,Leo,First available'],
        'addons' => ['nullable', 'array'],
        'addons.*' => ['in:Deep conditioning,Gloss,Blowout finish'],
        'reminders' => ['boolean'],
        'policy' => ['accepted'],
    ], [
        'stylist.required' => 'Choose a stylist, or first available.',
        'policy.accepted' => 'Accept the cancellation policy to book.',
        'service.required' => 'Choose a service.',
        'email.required' => 'Enter an email so we can send the confirmation.',
        'email.email' => 'Enter an email address like name@example.com.',
        'name.required' => 'Enter the client’s name.',
        'date.after_or_equal' => 'Pick today or a later date.',
    ]);

    usleep(1_200_000); // pretend the booking engine is doing work, so the loading state is visible

    $with = $data['stylist'] === 'First available' ? 'the first available stylist' : $data['stylist'];
    $extras = empty($data['addons']) ? '' : ' with '.strtolower(implode(', ', $data['addons']));

    return redirect()
        ->route('example')
        ->with('status', "{$data['service']}{$extras} booked for {$data['name']} with {$with} on ".Carbon::parse($data['date'])->format('D, M j').'.')
        ->with('toast', [
            'message' => 'Booking confirmed',
            'action' => ['label' => 'View', 'href' => route('example').'#top'],
        ]);
})->name('example.store');

// ---- Docs site ----------------------------------------------------------------------
Route::redirect('/docs', '/docs/introduction');
Route::get('/docs/{slug}', \App\Http\Controllers\DocsPage::class)->where('slug', '[a-z0-9-]+')->name('docs');
