<script>
document.addEventListener('DOMContentLoaded', () => {
    // Password show/hide eye icon toggles (skip Alpine-managed guest inputs)
    document.querySelectorAll('[data-toggle-password]').forEach((btn) => {
        if (btn.closest('[x-data]')) return;

        btn.addEventListener('click', () => {
            const targetId = btn.getAttribute('data-toggle-password');
            const input = document.getElementById(targetId);
            if (!input) return;

            const willShow = input.type === 'password';
            input.type = willShow ? 'text' : 'password';
            btn.setAttribute('aria-label', willShow ? 'Hide password' : 'Show password');
            btn.setAttribute('title', willShow ? 'Hide password' : 'Show password');

            const hiddenEye = btn.querySelector('[data-eye-hidden]');
            const visibleEye = btn.querySelector('[data-eye-visible]');
            if (hiddenEye && visibleEye) {
                hiddenEye.classList.toggle('hidden', willShow);
                visibleEye.classList.toggle('hidden', !willShow);
            }
        });
    });

    // Prevent browser password managers from saving/overwriting logged-in user credentials
    // when creating, editing, or resetting passwords for other accounts.
    document.querySelectorAll('form[data-no-password-manager="true"]').forEach((form) => {
        form.addEventListener('submit', function () {
            this.querySelectorAll('input[data-password-field="true"][name], input[type="password"][name]').forEach((visibleInput) => {
                const fieldName = visibleInput.getAttribute('name');
                if (!fieldName) return;

                let hiddenInput = this.querySelector(`input[type="hidden"][data-shadow-for="${fieldName}"]`);
                if (!hiddenInput) {
                    hiddenInput = document.createElement('input');
                    hiddenInput.type = 'hidden';
                    hiddenInput.name = fieldName;
                    hiddenInput.setAttribute('data-shadow-for', fieldName);
                    this.appendChild(hiddenInput);
                }
                hiddenInput.value = visibleInput.value;

                visibleInput.removeAttribute('name');
                visibleInput.type = 'text';
                visibleInput.value = '';
                visibleInput.disabled = true;
            });
        });
    });
});
</script>
