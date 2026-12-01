/** Add keyboard-accessible visibility controls without changing form validation. */
(() => {
    document.querySelectorAll('input[type="password"]').forEach(input => {
        const field = document.createElement('div');
        field.className = 'password-field';
        input.before(field);
        field.append(input);

        const toggle = document.createElement('button');
        const label = input.name === 'password_confirmation' ? 'confirmation password' : 'password';
        toggle.type = 'button';
        toggle.className = 'password-toggle';
        toggle.setAttribute('aria-controls', input.id);
        toggle.innerHTML = '<svg aria-hidden="true" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12Z"/><circle cx="12" cy="12" r="3"/><path data-password-slash d="m3 3 18 18" hidden/></svg>';
        const update = () => {
            const visible = input.type === 'text';
            toggle.setAttribute('aria-label', `${visible ? 'Hide' : 'Show'} ${label}`);
            toggle.title = `${visible ? 'Hide' : 'Show'} ${label}`;
            toggle.querySelector('[data-password-slash]').toggleAttribute('hidden', !visible);
        };
        toggle.addEventListener('click', () => {
            input.type = input.type === 'password' ? 'text' : 'password';
            update();
        });
        window.addEventListener('pageshow', () => {
            input.type = 'password';
            update();
        });
        update();
        field.append(toggle);
    });
})();
