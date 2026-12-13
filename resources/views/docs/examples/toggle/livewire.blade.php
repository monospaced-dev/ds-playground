<div class="docs-stack" style="width: 100%; max-width: 420px">
    {{-- In Livewire: saves as soon as it's switched, no submit button --}}
    <x-ui.toggle label="Accept online bookings" align="end" checked
        onchange="toast(this.checked ? 'Online booking is on' : 'Online booking is off')" />
</div>
