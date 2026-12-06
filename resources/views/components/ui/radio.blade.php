{{--
    Radio — one option in a set where exactly one can be picked. Use inside x-ui.choice-group.
    <x-ui.radio value="ana" label="Ana" hint="Color specialist" card aside="From $65" />
    Props: label, hint, value (required), checked, card, aside, disabled
--}}
<x-ui.choice kind="radio" {{ $attributes }}>{{ $slot }}</x-ui.choice>
