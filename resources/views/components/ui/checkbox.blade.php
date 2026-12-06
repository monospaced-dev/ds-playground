{{--
    Checkbox — one on/off choice, or one option in a group of several.
    <x-ui.checkbox name="terms" label="I agree to the cancellation policy" />
    Props: label, hint, value (default 1), checked, indeterminate, card, aside, disabled, required
--}}
<x-ui.choice kind="checkbox" {{ $attributes }}>{{ $slot }}</x-ui.choice>
