document.querySelectorAll('[data-password-toggle]').forEach((toggle) => {
    const field = document.getElementById(toggle.getAttribute('aria-controls'));

    toggle.hidden = false;
    toggle.addEventListener('click', () => {
        const showPassword = field.type === 'password';
        field.type = showPassword ? 'text' : 'password';
        toggle.setAttribute('aria-pressed', String(showPassword));
    });
});

const profileForm = document.querySelector('[data-account-profile]');

if (profileForm) {
    const email = profileForm.elements.email;
    const confirmation = profileForm.querySelector('[data-email-confirmation]');
    const password = profileForm.elements.current_password;

    function updateEmailConfirmation() {
        const emailChanged = email.value.trim() !== profileForm.dataset.savedEmail;
        confirmation.hidden = !emailChanged;
        password.disabled = !emailChanged;
        password.required = emailChanged;
        if (!emailChanged) {
            password.value = '';
        }
    }

    email.addEventListener('input', updateEmailConfirmation);
    window.addEventListener('pageshow', updateEmailConfirmation);
    updateEmailConfirmation();

    const avatar = profileForm.querySelector('[data-avatar-preview]');
    const upload = profileForm.querySelector('[data-avatar-input]');
    const filename = profileForm.querySelector('[data-avatar-filename]');
    const originalAvatar = avatar.src;
    let previewUrl;

    function useFallbackAvatar() {
        if (avatar.src !== avatar.dataset.avatarFallback) {
            avatar.src = avatar.dataset.avatarFallback;
        }
    }

    avatar.addEventListener('error', useFallbackAvatar);
    if (avatar.complete && !avatar.naturalWidth) {
        useFallbackAvatar();
    }

    upload.addEventListener('change', () => {
        if (previewUrl) {
            URL.revokeObjectURL(previewUrl);
        }

        const file = upload.files[0];
        previewUrl = file ? URL.createObjectURL(file) : null;
        avatar.src = previewUrl || originalAvatar;
        filename.textContent = file?.name || '';
        filename.hidden = !file;
    });
}

const passwordForm = document.getElementById('form-change-password');

if (passwordForm) {
    const password = passwordForm.elements.new_password;
    const confirmation = passwordForm.elements.new_password_again;

    function validateConfirmation() {
        const mismatch = confirmation.value && confirmation.value !== password.value;
        confirmation.setCustomValidity(mismatch ? passwordForm.dataset.mismatchMessage : '');
    }

    password.addEventListener('input', validateConfirmation);
    confirmation.addEventListener('input', validateConfirmation);
}
