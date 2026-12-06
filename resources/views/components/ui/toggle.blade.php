{{--
    Toggle — a switch for settings that take effect on their own (reminders on/off).
    In a form that is submitted, a checkbox is usually clearer.
    <x-ui.toggle name="reminders" label="Text me a reminder" align="end" checked />
    Props: label, hint, value (default 1), checked, align (start|end), disabled
--}}
<x-ui.choice kind="toggle" {{ $attributes }}>{{ $slot }}</x-ui.choice>
