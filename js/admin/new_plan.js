document.addEventListener("DOMContentLoaded", function () {
    // Open new plan modal
    const backdrop = document.getElementById('modalBackdrop');
    const openBtn = document.getElementById('openNewPlanPopup');
    const closeBtn = document.querySelector('.close');
    const formMessage = document.getElementById('formMessage');

    openBtn.addEventListener('click', function (e) {
        e.preventDefault();
        backdrop.style.display = 'flex';

        requestAnimationFrame(() => {
            backdrop.classList.add('show');
        });
    });

    closeBtn.addEventListener('click', closeModal);

    backdrop.addEventListener('click', function (e) {
        if (e.target === backdrop) {
            closeModal();
        }
    });

    function closeModal() {
        backdrop.classList.remove('show');

        // Reset form when closing modal
        const form = document.querySelector('#newPlanForm');
        form.reset();

        // Clear validation warnings and reset borders
        Object.values(planValidators).forEach(field => {
            field.warning.textContent = '';
            field.warning.style.display = 'none';
            if (field.element.id !== 'contributionSchedules' && field.element.id !== 'payoutSchedules') {
                field.element.style.border = '';
            }
        });

        // Clear and enable all date inputs
        document.querySelectorAll('.contributionDate, .payoutDate').forEach(dateInput => {
            dateInput.value = '';
            dateInput.disabled = false;
            dateInput.style.border = '';
        });

        // Reset submit button and message
        const submitBtn = document.querySelector('#newPlanForm button[type="submit"]');
        submitBtn.disabled = false;
        submitBtn.textContent = 'Create Plan';
        submitBtn.classList.remove('loading');
        formMessage.textContent = '';
        formMessage.className = 'formMessage';

        setTimeout(() => {
            backdrop.style.display = 'none';
        }, 300);
    }

    // New plan modal validation
    const planValidators = {
        planName: {
            element: document.getElementById('planName'),
            warning: document.getElementById('planNameWarning'),
            validate: (val) => {
                if (!val) return '⚠️ Plan Name required';
                if (!/^[A-Z]/.test(val)) return '⚠️ Must start with uppercase';
                if (val.length < 3) return '⚠️ Must be at least 3 characters';
                return '';
            }
        },
        contributionAmount: {
            element: document.getElementById('contributionAmount'),
            warning: document.getElementById('contributionAmountWarning'),
            validate: (val) => {
                if (!val) return '⚠️ Amount required';
                const num = parseFloat(val.replace(/[^\d.]/g, ''));
                if (isNaN(num)) return '⚠️ Invalid amount';
                if (num <= 0) return '⚠️ Amount must be greater than 0';
                if (!/^\d+(\.\d{1,2})?$/.test(val)) return '⚠️ Invalid format (e.g., 100.00)';
                return '';
            }
        },
        numberOfSlots: {
            element: document.getElementById('numberOfSlots'),
            warning: document.getElementById('numberOfSlotsWarning'),
            validate: (val) => {
                if (val === 'select') return '⚠️ Required';
                const num = parseInt(val);
                if (isNaN(num) || num < 3 || num > 12) return '⚠️ Must be between 3 and 12';
                return '';
            }
        },
        contributionFrequency: {
            element: document.getElementById('contributionFrequency'),
            warning: document.getElementById('contributionFrequencyWarning'),
            validate: (val) => {
                if (val === 'select') return '⚠️ Required';
                return '';
            }
        },
        contributionSchedules: {
            element: document.getElementById('contributionSchedules'),
            warning: document.getElementById('contributionSchedulesWarning'),
            validate: () => {
                const slots = parseInt(document.getElementById('numberOfSlots').value) || 0;
                const dateInputs = document.querySelectorAll('#contributionSchedules .contributionDate');
                let filledDates = 0;
                let valid = true;
                let prevDate = null;

                dateInputs.forEach((input, index) => {
                    if (index < slots) {
                        if (!input.value || !/^\d{4}-\d{2}-\d{2}$/.test(input.value)) {
                            valid = false;
                            input.style.border = '1px solid #dc3545';
                        } else {
                            filledDates++;
                            input.style.border = '';
                            const currentDate = new Date(input.value);
                            if (prevDate && currentDate <= prevDate) {
                                valid = false;
                                input.style.border = '1px solid #dc3545';
                            }
                            prevDate = currentDate;
                        }
                    } else {
                        input.value = '';
                        input.disabled = true;
                        input.style.border = '';
                    }
                });

                if (!valid) return '⚠️ Valid dates required in ascending order';
                if (filledDates !== slots) return `⚠️ Exactly ${slots} dates required`;
                return '';
            }
        },
        payoutSchedules: {
            element: document.getElementById('payoutSchedules'),
            warning: document.getElementById('payoutSchedulesWarning'),
            validate: () => {
                const slots = parseInt(document.getElementById('numberOfSlots').value) || 0;
                const dateInputs = document.querySelectorAll('#payoutSchedules .payoutDate');
                let filledDates = 0;
                let valid = true;
                let prevDate = null;

                dateInputs.forEach((input, index) => {
                    if (index < slots) {
                        if (!input.value || !/^\d{4}-\d{2}-\d{2}$/.test(input.value)) {
                            valid = false;
                            input.style.border = '1px solid #dc3545';
                        } else {
                            filledDates++;
                            input.style.border = '';
                            const currentDate = new Date(input.value);
                            if (prevDate && currentDate <= prevDate) {
                                valid = false;
                                input.style.border = '1px solid #dc3545';
                            }
                            prevDate = currentDate;
                        }
                    } else {
                        input.value = '';
                        input.disabled = true;
                        input.style.border = '';
                    }
                });

                if (!valid) return '⚠️ Valid dates required in ascending order';
                if (filledDates !== slots) return `⚠️ Exactly ${slots} dates required`;
                return '';
            }
        },
        message: {
            element: document.getElementById('message'),
            warning: document.getElementById('messageWarning'),
            validate: (val) => {
                if (!val) return '⚠️ Message required';
                if (val.length < 10) return '⚠️ Must be at least 10 characters';
                return '';
            }
        },
        rulesAndRegulations: {
            element: document.getElementById('rulesAndRegulations'),
            warning: document.getElementById('rulesAndRegulationsWarning'),
            validate: (val) => {
                if (!val) return '⚠️ Required';
                if (val.length < 20) return '⚠️ Must be at least 20 characters';
                return '';
            }
        }
    };

    // Payout total
    const contributionAmountInput = document.getElementById('contributionAmount');
    const numberOfSlotsSelect = document.getElementById('numberOfSlots');
    const payoutAmountInput = document.getElementById('payoutAmount');

    function updatePayoutAmount() {
        const rawAmount = contributionAmountInput.value.replace(/[^\d.]/g, '');
        const amount = parseFloat(rawAmount);
        const slots = parseInt(numberOfSlotsSelect.value);

        if (!isNaN(amount) && !isNaN(slots)) {
            const total = amount * slots;
            const formattedTotal = total.toFixed(2);
            payoutAmountInput.value = formattedTotal;
        } else {
            payoutAmountInput.value = '';
        }
    }

    // Update date inputs based on number of slots
    function updateDateInputs() {
        const slots = parseInt(numberOfSlotsSelect.value) || 0;
        const contributionDateInputs = document.querySelectorAll('#contributionSchedules .contributionDate');
        const payoutDateInputs = document.querySelectorAll('#payoutSchedules .payoutDate');

        contributionDateInputs.forEach((input, index) => {
            if (index < slots) {
                input.disabled = false;
            } else {
                input.value = '';
                input.disabled = true;
                input.style.border = '';
            }
        });

        payoutDateInputs.forEach((input, index) => {
            if (index < slots) {
                input.disabled = false;
            } else {
                input.value = '';
                input.disabled = true;
                input.style.border = '';
            }
        });

        // Trigger validation for schedules
        planValidators.contributionSchedules.validate();
        planValidators.payoutSchedules.validate();
    }

    // Trigger update when contribution amount or number of slots changes
    contributionAmountInput.addEventListener('input', updatePayoutAmount);
    numberOfSlotsSelect.addEventListener('change', () => {
        updatePayoutAmount();
        updateDateInputs();
    });

    // Add event listeners for all fields
    Object.values(planValidators).forEach(field => {
        const eventType = field.element.tagName === 'SELECT' ? 'change' : 'input';
        if (field.element.id === 'contributionSchedules' || field.element.id === 'payoutSchedules') {
            const inputs = field.element.querySelectorAll('input[type="date"]');
            inputs.forEach(input => {
                input.addEventListener('change', () => {
                    field.validate();
                });
            });
        } else {
            field.element.addEventListener(eventType, async () => {
                const val = field.element.value.trim();
                const warning = await field.validate(val);
                field.warning.textContent = warning;
                field.warning.style.display = warning ? 'inline' : 'none';
                field.warning.style.color = '#dc3545';
                if (field.element.id !== 'contributionSchedules' && field.element.id !== 'payoutSchedules') {
                    field.element.style.border = warning ? '1px solid #dc3545' : '';
                }
            });
        }
    });

    const newPlanForm = document.querySelector('#newPlanForm');
    const submitBtn = newPlanForm.querySelector('button[type="submit"]');

    newPlanForm.addEventListener('submit', async (e) => {
        e.preventDefault();
        let valid = true;

        for (const field of Object.values(planValidators)) {
            const warning = await field.validate(field.element.value?.trim() || '');
            field.warning.textContent = warning;
            field.warning.style.display = warning ? 'inline' : 'none';
            field.warning.style.color = '#dc3545';
            if (warning && field.element.id !== 'contributionSchedules' && field.element.id !== 'payoutSchedules') {
                field.element.style.border = '1px solid #dc3545';
                valid = false;
            } else if (field.element.id !== 'contributionSchedules' && field.element.id !== 'payoutSchedules') {
                field.element.style.border = '';
            } else if (warning) {
                valid = false;
            }
        }

        if (!valid) {
            submitBtn.disabled = false;
            submitBtn.textContent = 'Create Plan';
            formMessage.textContent = 'Please fix the errors above.';
            formMessage.className = 'formMessage error';
            return;
        }

        submitBtn.disabled = true;
        submitBtn.classList.add('loading');
        submitBtn.innerHTML = '<span class="spinner"></span> Creating...';
        formMessage.textContent = '';

        // Add 3-second minimum delay
        const minDelay = new Promise(resolve => setTimeout(resolve, 2000));

        // Prepare form data
        const formData = new FormData(newPlanForm);
        const slots = parseInt(numberOfSlotsSelect.value) || 0;
        const contributionDates = Array.from(document.querySelectorAll('#contributionSchedules .contributionDate'))
            .slice(0, slots)
            .map(input => input.value)
            .filter(val => val && /^\d{4}-\d{2}-\d{2}$/.test(val));
        const payoutDates = Array.from(document.querySelectorAll('#payoutSchedules .payoutDate'))
            .slice(0, slots)
            .map(input => input.value)
            .filter(val => val && /^\d{4}-\d{2}-\d{2}$/.test(val));

        if (contributionDates.length !== slots) {
            formMessage.textContent = `Please provide exactly ${slots} contribution dates.`;
            formMessage.className = 'formMessage error';
            submitBtn.disabled = false;
            submitBtn.classList.remove('loading');
            submitBtn.textContent = 'Create Plan';
            return;
        }
        if (payoutDates.length !== slots) {
            formMessage.textContent = `Please provide exactly ${slots} payout dates.`;
            formMessage.className = 'formMessage error';
            submitBtn.disabled = false;
            submitBtn.classList.remove('loading');
            submitBtn.textContent = 'Create Plan';
            return;
        }

        formData.set('contributionDates', JSON.stringify(contributionDates));
        formData.set('payoutDates', JSON.stringify(payoutDates));

        try {
            const [response] = await Promise.all([
                fetch('submit_plan.php', {
                    method: 'POST',
                    body: formData
                }),
                minDelay
            ]);
            const result = await response.json();

            submitBtn.classList.remove('loading');
            submitBtn.disabled = false;
            submitBtn.textContent = 'Create Plan';

            if (result.success) {
                formMessage.textContent = 'Plan created successfully!';
                formMessage.className = 'formMessage success';
                setTimeout(closeModal, 3000);
            } else {
                formMessage.textContent = result.message || 'Failed to create plan. Please try again.';
                formMessage.className = 'formMessage error';
            }
        } catch (error) {
            submitBtn.classList.remove('loading');
            submitBtn.disabled = false;
            submitBtn.textContent = 'Create Plan';
            formMessage.textContent = 'An error occurred: ' + error.message;
            formMessage.className = 'formMessage error';
        }
    });
});