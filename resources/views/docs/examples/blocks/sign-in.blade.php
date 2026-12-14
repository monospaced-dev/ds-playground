<div class="block-center">
    <div class="block-signin">
        <div class="block-signin__brand">
            <span class="docs-brand__mark" aria-hidden="true"></span>
            <h2 class="block-title">Sign in to Downtown Studio</h2>
            <p class="block-muted">For staff. Clients book at downtownstudio.com.</p>
        </div>
        <x-ui.card padding="large">
            <form class="block-form" onsubmit="event.preventDefault(); toast('Signed in')">
                <x-ui.form-control label="Email" name="signin_email">
                    <x-ui.text-input type="email" autocomplete="username" size="large" />
                </x-ui.form-control>
                <x-ui.form-control label="Password" name="signin_password">
                    <x-ui.text-input type="password" autocomplete="current-password" size="large" />
                </x-ui.form-control>
                <x-ui.checkbox name="remember" label="Keep me signed in on this device" />
                <x-ui.button variant="primary" type="submit" size="large" block>Sign in</x-ui.button>
            </form>
        </x-ui.card>
        <p class="block-muted block-center-text"><a href="#forgot">Forgot your password?</a></p>
    </div>
</div>
