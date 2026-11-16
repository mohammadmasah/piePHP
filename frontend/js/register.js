const passwordInput = document.getElementById('password');
const passwordRules = [
    ['password-length', 'Entre 8 et 128 caractères', value => value.length >= 8 && value.length <= 128],
    ['password-uppercase', 'Au moins une majuscule (A–Z)', value => /[A-Z]/.test(value)],
    ['password-number', 'Au moins un chiffre (0–9)', value => /[0-9]/.test(value)],
    ['password-special', 'Au moins un caractère spécial (ex. !, @, #)', value => /[^\p{L}\p{N}\s]/u.test(value)],
];

function updatePasswordRules() {
    for (const [id, label, check] of passwordRules) {
        const item = document.getElementById(id);
        const valid = check(passwordInput.value);
        item.textContent = `${valid ? '✓' : '○'} ${label}`;
        item.style.color = valid ? 'green' : '';
    }
}

passwordInput.addEventListener('input', updatePasswordRules);
updatePasswordRules();
