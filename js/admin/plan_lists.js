document.addEventListener('DOMContentLoaded', () => {
    const planDetailsModal = document.getElementById('planDetailsModal');
    const deleteConfirmModal = document.getElementById('deleteConfirmModal');
    let currentPlanId = null;

    // Function to open modal
    function openModal(modal) {
        if (modal) {
            modal.classList.remove('modal-hidden');
            modal.classList.add('modal-visible');
            console.log(`Opened modal: ${modal.id}`);
        } else {
            console.error('Modal not found');
        }
    }

    // Function to close modal
    function closeModal(modal) {
        if (modal) {
            modal.classList.remove('modal-visible');
            modal.classList.add('modal-hidden');
            console.log(`Closed modal: ${modal.id}`);
        } else {
            console.error('Modal not found');
        }
    }

    // Close modals when close/cancel button is clicked
    document.querySelectorAll('.btnSecondary').forEach(button => {
        button.addEventListener('click', () => {
            const modal = button.closest('#planDetailsModal, #deleteConfirmModal');
            closeModal(modal);
        });
    });

    // Close modal when clicking outside
    window.addEventListener('click', (event) => {
        if (event.target === planDetailsModal) {
            closeModal(planDetailsModal);
        } else if (event.target === deleteConfirmModal) {
            closeModal(deleteConfirmModal);
        }
    });

    // Function to get ordinal suffix (1st, 2nd, 3rd, etc.)
    function getOrdinalSuffix(n) {
        const s = ["th", "st", "nd", "rd"];
        const v = n % 100;
        return n + (s[(v - 20) % 10] || s[v] || s[0]);
    }

    // Function to format schedules
    function formatSchedules(schedules, type) {
    try {
        const parsedSchedules = JSON.parse(schedules || '[]');
        if (!Array.isArray(parsedSchedules) || parsedSchedules.length === 0) {
            return '<span>None</span>';
        }

        return `
            <div class="schedule-grid">
                ${parsedSchedules.map((rawDate, index) => `
                    <div class="schedule-card">
                        <span class="schedule-order">${getOrdinalSuffix(index + 1)} ${type}</span>
                        <span class="schedule-date">${rawDate}</span>
                    </div>
                `).join('')}
            </div>
        `;
    } catch (e) {
        console.error(`Error parsing ${type} schedules:`, e);
        return '<span>None</span>';
    }
}


    // View button click handler
    document.querySelectorAll('.planViewBtn').forEach(button => {
        button.addEventListener('click', () => {
            const planId = button.getAttribute('data-plan-id');
            console.log(`View button clicked for plan ID: ${planId}`);
            
            fetch('plan_actions.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: `action=view&plan_id=${encodeURIComponent(planId)}`
            })
            .then(response => {
                console.log('Fetch response status:', response.status);
                if (!response.ok) {
                    throw new Error(`HTTP error! Status: ${response.status}`);
                }
                return response.json();
            })
            .then(data => {
                console.log('Fetch response data:', data);
                const planDetails = document.getElementById('plan-details');
                if (data.error) {
                    planDetails.innerHTML = `<p class="error-message">${data.error}</p>`;
                } else {
                    // Format schedules separately
                    const contributionSchedules = formatSchedules(data.contribution_schedules, 'Contribution');
                    const payoutSchedules = formatSchedules(data.payout_schedules, 'Payout');
                    planDetails.innerHTML = `
                        <p><strong>Plan ID:</strong> <span>${data.plan_id}</span></p>
                        <p><strong>Plan Name:</strong> <span>${data.plan_name}</span></p>
                        <p><strong>Contribution Amount:</strong> <span>₱${parseFloat(data.contribution_amount).toFixed(2)}</span></p>
                        <p><strong>Number of Slots:</strong> <span>${data.number_of_slots}</span></p>
                        <p><strong>Contribution Frequency:</strong> <span>${data.contribution_frequency}</span></p>
                        <p><strong>Contribution Schedules:</strong> ${contributionSchedules}</p>
                        <p><strong>Payout Schedules:</strong> ${payoutSchedules}</p>
                        <p><strong>Payout Amount:</strong> <span>₱${parseFloat(data.payout_amount).toFixed(2)}</span></p>
                        <p><strong>Message:</strong> <span>${data.message || 'None'}</span></p>
                        <p><strong>Rules and Regulations:</strong> <span>${data.rules_and_regulations || 'None'}</span></p>
                    `;
                }
                openModal(planDetailsModal);
            })
            .catch(error => {
                console.error('Fetch error:', error);
                document.getElementById('plan-details').innerHTML = 
                    `<p class="error-message">Error fetching plan details: ${error.message}</p>`;
                openModal(planDetailsModal);
            });
        });
    });

    // Delete button click handler
    document.querySelectorAll('.planDeleteBtn').forEach(button => {
        button.addEventListener('click', () => {
            currentPlanId = button.getAttribute('data-plan-id');
            console.log(`Delete button clicked for plan ID: ${currentPlanId}`);
            openModal(deleteConfirmModal);
        });
    });

    // Confirm delete button handler
    document.getElementById('confirmDeleteBtn').addEventListener('click', () => {
        if (currentPlanId) {
            console.log(`Confirm delete for plan ID: ${currentPlanId}`);
            fetch('plan_actions.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: `action=delete&plan_id=${encodeURIComponent(currentPlanId)}`
            })
            .then(response => {
                console.log('Delete response status:', response.status);
                if (!response.ok) {
                    throw new Error(`HTTP error! Status: ${response.status}`);
                }
                return response.json();
            })
            .then(data => {
                console.log('Delete response data:', data);
                if (data.success) {
                    const card = document.querySelector(`.planCard .planActions a[data-plan-id="${currentPlanId}"]`)?.closest('.planCard');
                    if (card) {
                        card.remove();
                        console.log(`Removed card for plan ID: ${currentPlanId}`);
                    }
                    closeModal(deleteConfirmModal);
                    alert('Plan deleted successfully');
                } else {
                    alert(data.error || 'Error deleting plan');
                }
            })
            .catch(error => {
                console.error('Delete error:', error);
                alert(`Error deleting plan: ${error.message}`);
            });
        }
    });
});