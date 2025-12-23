document.addEventListener('DOMContentLoaded', function () {

    // See Password (Client Login Form)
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

                // Submit after 6 seconds delay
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

    // Open Signup Modal
    const signUpLink = document.querySelector('.signUpNow');
    const signUpModal = document.getElementById('signUpContainerModal');
    if (signUpLink && signUpModal) {
        signUpLink.addEventListener('click', function (e) {
            e.preventDefault();
            signUpModal.style.display = 'flex';
            document.body.classList.add('no-scroll');
            setTimeout(() => {
                signUpModal.style.opacity = '1';
            }, 10);
        });
    }

    // Close Modal
    if (signUpModal) {
        signUpModal.addEventListener('click', function (e) {
            if (e.target === this) {
                closeModal(this);
            }
        });

        const alreadyHaveAccountBtn = document.getElementById('alreadyHaveAccountBtn');
        if (alreadyHaveAccountBtn) {
            alreadyHaveAccountBtn.addEventListener('click', function (e) {
                e.preventDefault();
                closeModal(signUpModal);
            });
        }
    }

    function closeModal(modal) {
        modal.style.opacity = '0';
        document.body.classList.remove('no-scroll');
        setTimeout(() => {
            modal.style.display = 'none';
        }, 300);
    }

    // Forgot Password
    const forgotPasswordLink = document.querySelector('.forgotPassword');
    const forgotPasswordModal = document.getElementById('forgotPasswordModal');
    const forgotPasswordCancel = document.getElementById('forgotPasswordCancel');

    forgotPasswordLink.addEventListener('click', (e) => {
        e.preventDefault();
        forgotPasswordModal.classList.add('active');
        document.body.classList.add('no-scroll');
    });

    forgotPasswordCancel.addEventListener('click', (e) => {
        e.preventDefault();
        forgotPasswordModal.classList.remove('active');
        document.body.classList.remove('no-scroll');
    });

    // Close modal when clicking outside the modalContent
    forgotPasswordModal.addEventListener('click', (e) => {
        if (e.target === forgotPasswordModal) { // clicked on backdrop
            forgotPasswordModal.classList.remove('active');
            document.body.classList.remove('no-scroll');
        }
    });

    // Function to check if username or email exists
    async function checkAvailability(field, value) {
        try {
            const response = await fetch('../client/check_availability.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: `field=${encodeURIComponent(field)}&value=${encodeURIComponent(value)}`
            });
            const data = await response.json();
            return data.exists ? `⚠️ ${field.charAt(0).toUpperCase() + field.slice(1)} already taken` : '';
        } catch (error) {
            console.error('Error checking availability:', error);
            return '⚠️ Error checking availability';
        }
    }

    // Signup Form Validation
    const validators = {
        lastName: {
            element: document.getElementById('lastName'),
            warning: document.getElementById('lastNameWarning'),
            validate: (val) => {
                if (!val) return '⚠️ Last Name required';
                if (!startsWithUppercase(val)) return '⚠️ First letter must be uppercase';
                return '';
            }
        },
        firstName: {
            element: document.getElementById('firstName'),
            warning: document.getElementById('firstNameWarning'),
            validate: (val) => {
                if (!val) return '⚠️ First Name required';
                if (!startsWithUppercase(val)) return '⚠️ First letter must be uppercase';
                return '';
            }
        },
        middleName: {
            element: document.getElementById('middleName'),
            warning: document.getElementById('middleNameWarning'),
            validate: (val) => {
                if (val && !startsWithUppercase(val)) return '⚠️ First letter must be uppercase';
                return '';
            }
        },
        birthdate: {
            element: document.getElementById('birthdate'),
            warning: document.getElementById('birthdateWarning'),
            validate: (val) => {
                if (!val) return '⚠️ Birthdate required';
                const birthDate = new Date(val);
                const today = new Date();
                if (birthDate >= today) return '⚠️ Birthdate must be in the past';
                let age = today.getFullYear() - birthDate.getFullYear();
                const m = today.getMonth() - birthDate.getMonth();
                if (m < 0 || (m === 0 && today.getDate() < birthDate.getDate())) {
                    age--;
                }
                if (age < 18) return '⚠️ You must be at least 18 years old';
                return '';
            }
        },
        phone: {
            element: document.getElementById('phone'),
            warning: document.getElementById('phoneWarning'),
            validate: (val) => {
                if (!val) return '⚠️ Phone number required';
                if (!/^09\d{9}$/.test(val)) return '⚠️ Invalid phone number';
                return '';
            }
        },
        email: {
            element: document.getElementById('email'),
            warning: document.getElementById('emailWarning'),
            validate: async (val) => {
                if (!val) return '⚠️ Email required';
                if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(val)) return '⚠️ Invalid email address';
                return await checkAvailability('email', val);
            }
        },
        country: {
            element: document.getElementById('country'),
            warning: document.getElementById('countryWarning'),
            validate: (val) => !val ? '⚠️ Country required' : ''
        },
        region: {
            element: document.getElementById('region'),
            warning: document.getElementById('regionWarning'),
            validate: (val) => !val ? '⚠️ Region required' : ''
        },
        province: {
            element: document.getElementById('province'),
            warning: document.getElementById('provinceWarning'),
            validate: (val) => !val ? '⚠️ Province required' : ''
        },
        city_municipality: {
            element: document.getElementById('city_municipality'),
            warning: document.getElementById('city_municipalityWarning'),
            validate: (val) => !val ? '⚠️ City/Municipality required' : ''
        },
        barangay: {
            element: document.getElementById('barangay'),
            warning: document.getElementById('barangayWarning'),
            validate: (val) => !val ? '⚠️ Barangay required' : ''
        },
        street_purok: {
            element: document.getElementById('street_purok'),
            warning: document.getElementById('streetWarning'),
            validate: (val) => {
                if (!val) return '⚠️ Street/Purok required';
                return '';
            }
        },
        username: {
            element: document.getElementById('signupUsername'),
            warning: document.getElementById('usernameWarning'),
            validate: async (val) => {
                if (!val) return '⚠️ Username required';
                if (!/^[a-zA-Z0-9_-]{3,20}$/.test(val)) {
                    return '⚠️ Username must be 3-20 characters';
                }
                return await checkAvailability('username', val);
            }
        },
        password: {
            element: document.getElementById('signupPassword'),
            warning: document.getElementById('passwordWarning'),
            validate: (val) => {
                if (!val) return '⚠️ Password required';
                if (val.length < 8) return '⚠️ Min 8 chars';
                if (!/[A-Z]/.test(val)) return '⚠️ Add uppercase';
                if (!(/\d/.test(val) || /[!@#$%^&*()_\-+={}[\]|\\:;"'<>,.?/~`]/.test(val))) {
                    return '⚠️ Add number or symbol';
                }
                return '';
            }
        }

    };

    // Helper: First letter uppercase check
    function startsWithUppercase(str) {
        return str && str[0] === str[0].toUpperCase();
    }

    // Real-time validation
    Object.values(validators).forEach(field => {
        if (field.element) {
            const eventType = field.element.tagName === 'SELECT' ? 'change' : 'input';
            field.element.addEventListener(eventType, async () => {
                const value = field.element.value.trim();
                const warning = await field.validate(value);
                if (field.warning) {
                    field.warning.textContent = warning;
                    field.warning.style.display = warning ? 'inline' : 'none';
                    field.warning.style.color = '#dc3545';
                    field.element.style.border = warning ? '1px solid #dc3545' : '1px solid #ced4da';
                }
            });
        }
    });

    // Signup Form Submission
    const signupForm = document.querySelector('#signUpContainerModal form');
    const signUpBtn = document.getElementById('signUpBtn');

    if (signupForm && signUpBtn) {
        signupForm.addEventListener('submit', async (e) => {
            e.preventDefault();

            let valid = true;

            // Validate all fields
            for (const field of Object.values(validators)) {
                if (field.element && field.warning) {
                    const value = field.element.value.trim();
                    const warning = await field.validate(value);
                    field.warning.textContent = warning;
                    field.warning.style.display = warning ? 'inline' : 'none';
                    field.warning.style.color = '#dc3545';
                    field.element.style.border = warning ? '1px solid #dc3545' : '1px solid #ced4da';
                    if (warning) valid = false;
                }
            }

            if (!valid) return;

            // Disable button and show loading with spinner on the left
            signUpBtn.disabled = true;

            // Clear existing text in button
            signUpBtn.textContent = '';

            // Create spinner element
            const spinner = document.createElement('span');
            spinner.classList.add('spinner');

            // Append spinner first (left side)
            signUpBtn.appendChild(spinner);

            // Append loading text with a leading space for spacing
            const loadingText = document.createTextNode(' Loading');
            signUpBtn.appendChild(loadingText);

            setTimeout(() => {
                signupForm.submit();
            }, 3000);
        });
    }

    // Show Success Modal on Successful Signup
    const successModal = document.getElementById('successModal');
    const successModalCloseBtn = document.getElementById('successModalCloseBtn');
    if (urlParams.has('signup_success')) {
        signUpModal.style.display = 'none';
        document.body.classList.add('no-scroll');
        successModal.style.display = 'flex';
        setTimeout(() => {
            successModal.style.opacity = '1';
        }, 10);
        // Display success message from URL parameter
        const successMessage = urlParams.get('signup_success');
        const successMessageElement = successModal.querySelector('p');
        if (successMessageElement && successMessage) {
            successMessageElement.textContent = successMessage;
        }
        // Clean URL
        window.history.replaceState({}, document.title, window.location.pathname);
    }

    // Close Success Modal
    if (successModalCloseBtn) {
        successModalCloseBtn.addEventListener('click', () => {
            closeModal(successModal);
            document.getElementById('signInContainer').scrollIntoView({ behavior: 'smooth' });
        });
    }
});