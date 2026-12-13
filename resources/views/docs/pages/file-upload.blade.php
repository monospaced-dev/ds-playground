<x-docs.layout :page="$page">
    <x-docs.example file="file-upload.form" heading="With the form" />

    <h2>Usage</h2>
    <p>Choose files, or drop them on the box. Underneath is a real <code>&lt;input type="file"&gt;</code>: in a plain form the files post with it, and it works before JavaScript loads. Say what's allowed in <code>types</code> and check it again on the server.</p>
    <p><code>accept</code>, <code>max-size</code> and <code>max-files</code> refuse files before they're sent, with a message next to the file saying why.</p>

    <h2>Uploading straight away</h2>
    <p>With <code>upload</code>, each file is sent to your URL as soon as it's chosen, with a progress bar and a way to retry. Your endpoint answers with JSON holding an <code>id</code>; the form then posts the ids instead of the files.</p>
    <x-docs.example file="file-upload.upload" heading="Upload on pick" />
    <x-docs.code lang="php" label="routes/web.php">
        Route::post('/uploads', function (Request $request) {
            $request->validate(['file' => ['required', 'image', 'max:2048']]);
            $upload = Upload::store($request->file('file'));

            return ['id' => $upload->id];
        });
    </x-docs.code>
    <p>Browsers can't refill a file input after a failed validation. With <code>upload</code>, the ids come back with old input; without it, say in the error that the files need choosing again.</p>

    <h2>Accessibility</h2>
    <ul>
        <li>The drop zone is also a button that opens the file picker, so keyboard users never need to drag.</li>
        <li>Each file's progress and errors are announced, and every file has a remove button named after it.</li>
    </ul>

    <h2>Props</h2>
    <x-docs.props of="file-upload" />
</x-docs.layout>
