@php
    use App\Support\DemoClients;
    use App\Support\DemoServices;

    $services = DemoServices::options();
    $stylists = DemoServices::stylists();
@endphp

<x-layout title="Combobox">
    <h1 class="page-title">Combobox</h1>
    <p class="page-lead">Type to filter, arrow keys to move, Enter to pick. For lists too long for a select: clients, services, staff. Things to try are listed under each one.</p>

    <div class="stack">
        <section class="card card--padded" aria-labelledby="book-title">
            <h2 class="section-title" id="book-title">In a booking form</h2>
            <form method="POST" action="{{ route('combobox.store') }}" class="cb-form" novalidate>
                @csrf
                <x-ui.form-control label="Client" name="client" hint="Search by name or phone number.">
                    <x-ui.combobox :source="route('combobox.clients')" create="Add “:query” as a new client" placeholder="Search clients" data-client-combobox>
                        <x-slot:leading><x-icon.user /></x-slot:leading>
                    </x-ui.combobox>
                </x-ui.form-control>

                <x-ui.form-control label="Service" name="service">
                    <x-ui.combobox :options="$services" placeholder="Search services" />
                </x-ui.form-control>

                <x-ui.form-control label="Stylist" name="stylist">
                    <x-ui.combobox :options="$stylists" value="any" />
                </x-ui.form-control>

                <div class="cb-form__actions">
                    <x-ui.button type="submit" variant="primary">Book</x-ui.button>
                    <span class="muted cb-hint">Submit empty to see the errors; the choices you made are kept.</span>
                </div>
            </form>

            <ul class="cb-try muted">
                <li><strong>Client</strong> searches the server. Try <code>mar</code> (matches anywhere in the name), <code>jose</code> (finds José without the accent), <code>0142</code> (a phone number), or a name that isn't there, like <code>Rosa Diaz</code>, then choose “Add”.</li>
                <li><strong>Service</strong> filters a fixed list, grouped. Try <code>co</code>; Keratin is listed but can’t be chosen.</li>
                <li>Type something that matches nothing and press Tab: the field goes back to what was chosen. Escape closes the list, and pressing it again clears the field.</li>
            </ul>
        </section>

        <section class="card card--padded" aria-labelledby="states-title">
            <h2 class="section-title" id="states-title">States</h2>
            <div class="cb-states">
                <x-ui.form-control label="Small" name="state_small">
                    <x-ui.combobox :options="$services" size="small" placeholder="Search services" />
                </x-ui.form-control>
                <x-ui.form-control label="Large" name="state_large">
                    <x-ui.combobox :options="$stylists" size="large" value="ana" />
                </x-ui.form-control>
                <x-ui.form-control label="Disabled" name="state_disabled" disabled>
                    <x-ui.combobox :options="$stylists" value="leo" />
                </x-ui.form-control>
                <x-ui.form-control label="With an error" name="state_error" error="Choose a stylist for this service.">
                    <x-ui.combobox :options="$stylists" placeholder="Search staff" />
                </x-ui.form-control>
                <x-ui.form-control label="Server is down" name="state_broken" hint="Always fails, to show the error message.">
                    <x-ui.combobox :source="route('combobox.broken')" placeholder="Search clients" />
                </x-ui.form-control>
                <x-ui.form-control label="Nothing to show" name="state_empty">
                    <x-ui.combobox :options="[]" empty="No services set up yet" placeholder="Search services" />
                </x-ui.form-control>
            </div>
        </section>

        <section class="card card--padded" aria-labelledby="dialog-title">
            <h2 class="section-title" id="dialog-title">Inside a dialog</h2>
            <p class="muted" style="margin-top: 0">The list floats above the dialog instead of being cut off, and Escape closes the list before it closes the dialog.</p>
            <x-ui.button command="show-modal" commandfor="assign-dialog">Reassign appointment</x-ui.button>
        </section>
    </div>

    <x-ui.dialog id="assign-dialog" title="Reassign Maria’s appointment" description="Color, Saturday at 9:30 AM.">
        <x-ui.form-control label="New stylist" name="reassign">
            <x-ui.combobox :options="array_slice($stylists, 1)" placeholder="Search staff" />
        </x-ui.form-control>
        <x-slot:footer>
            <x-ui.button command="close" commandfor="assign-dialog">Cancel</x-ui.button>
            <x-ui.button variant="primary" command="close" commandfor="assign-dialog" onclick="toast('Appointment reassigned')">Reassign</x-ui.button>
        </x-slot:footer>
    </x-ui.dialog>

    <x-ui.dialog id="new-client" title="New client" description="Saved to your client list and chosen for this booking.">
        <form class="stack" style="gap: var(--space-4)" id="new-client-form" novalidate>
            <x-ui.form-control label="Name" name="new_client_name">
                <x-ui.text-input autocomplete="off" />
            </x-ui.form-control>
            <x-ui.form-control label="Phone" name="new_client_phone" optional>
                <x-ui.text-input type="tel" placeholder="(210) 555-0100" />
            </x-ui.form-control>
        </form>
        <x-slot:footer>
            <x-ui.button command="close" commandfor="new-client">Cancel</x-ui.button>
            <x-ui.button variant="primary" type="submit" form="new-client-form">Add client</x-ui.button>
        </x-slot:footer>
    </x-ui.dialog>

    <script>
        // "Add “Rosa Diaz” as a new client": open a small form, then choose the new client
        let creatingFor = null;
        document.addEventListener("combobox:create", (event) => {
            creatingFor = event.target;
            const dialog = document.getElementById("new-client");
            dialog.querySelector("[name=new_client_name]").value = event.detail.query;
            dialog.querySelector("[name=new_client_phone]").value = "";
            dialog.showModal();
            dialog.querySelector("[name=new_client_phone]").focus();
        });
        document.getElementById("new-client-form").addEventListener("submit", (event) => {
            event.preventDefault();
            const name = event.target.new_client_name.value.trim();
            if (!name) return event.target.new_client_name.focus();
            document.getElementById("new-client").close();
            // A real app would POST here and use the id it gets back
            dsCombobox.select(creatingFor, { value: "new-" + Date.now(), label: name });
            toast({ message: `${name} added to clients`, variant: "success" });
        });
    </script>
</x-layout>
