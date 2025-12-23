document.addEventListener('DOMContentLoaded', function () {

    // See Password (Admin Login Form)
    let passwordInput = document.getElementById('password');
    let showPassword = document.getElementById('show');
    if (showPassword && passwordInput) {
        showPassword.addEventListener('change', function () {
            passwordInput.type = this.checked ? 'text' : 'password';
        });
    }

    // Get elements
    let warningMessage = document.getElementById('warningMessage');
    let loginForm = document.getElementById('loginForm');
    let usernameInput = document.getElementById('username');
    passwordInput = document.getElementById('password');

    // Show warning for incorrect login
    let urlParams = new URLSearchParams(window.location.search);
    if (warningMessage && urlParams.has('warning')) {
        warningMessage.textContent = 'Incorrect username or password.';
        warningMessage.style.display = 'block';
        warningMessage.style.color = '#dc3545';
    }

    // Keep username in field
    if (usernameInput && urlParams.has('username')) {
        usernameInput.value = urlParams.get('username');
    }

    // Check for empty fields on form submit and show spinner on valid submit
    if (loginForm) {
        const signInBtn = document.getElementById('signInBtn');
        loginForm.addEventListener('submit', function (event) {
            if (!usernameInput.value || !passwordInput.value) {
                event.preventDefault();
                warningMessage.textContent = 'Please fill in all fields.';
                warningMessage.style.display = 'block';
                warningMessage.style.color = '#dc3545';
            } else {
                // Valid inputs - show spinner and loading text
                event.preventDefault();

                if (signInBtn) {
                    // Disable button
                    signInBtn.disabled = true;

                    // Clear existing button text
                    signInBtn.textContent = '';

                    // Create spinner element
                    const spinner = document.createElement('span');
                    spinner.classList.add('spinner');

                    // Append spinner (left side)
                    signInBtn.appendChild(spinner);

                    // Append loading text with leading space
                    const loadingText = document.createTextNode(' Loading');
                    signInBtn.appendChild(loadingText);
                }

                // Submit after 3 seconds delay
                setTimeout(() => {
                    loginForm.submit();
                }, 3000);
            }
        });
    }

    // Clean URL
    if (urlParams.has('warning') || urlParams.has('username') || urlParams.has('signup_error')) {
        window.history.replaceState({}, document.title, window.location.pathname);
    }
});
