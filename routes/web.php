<?php

use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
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
