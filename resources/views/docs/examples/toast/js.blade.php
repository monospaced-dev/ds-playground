<x-ui.button onclick="toast('Settings saved')">Success</x-ui.button>
<x-ui.button onclick="toast({ message: 'Maria checked in', variant: 'info' })">Info</x-ui.button>
<x-ui.button onclick="toast({ message: 'Appointment cancelled', action: { label: 'Undo', onClick: () => toast('Restored') } })">With undo</x-ui.button>
<x-ui.button onclick="toast({ message: 'Couldn’t save. Check your connection.', variant: 'danger' })">Error</x-ui.button>
