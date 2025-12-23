document.addEventListener('DOMContentLoaded', () => {
    const clientDetailsModal = document.getElementById('clientDetailsModal');
    const deleteConfirmModal = document.getElementById('deleteConfirmModal');
    let currentClientId = null;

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
            const modal = button.closest('#clientDetailsModal, #deleteConfirmModal');
            closeModal(modal);
        });
    });

    // Close modal when clicking outside
    window.addEventListener('click', (event) => {
        if (event.target === clientDetailsModal) {
            closeModal(clientDetailsModal);
        } else if (event.target === deleteConfirmModal) {
            closeModal(deleteConfirmModal);
        }
    });

    // View button click handler
    document.querySelectorAll('.clientViewBtn').forEach(button => {
        button.addEventListener('click', () => {
            const clientId = button.getAttribute('data-client-id');
            console.log(`View button clicked for client ID: ${clientId}`);
            
            fetch('client_actions.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: `action=view&client_id=${encodeURIComponent(clientId)}`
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
                const clientDetails = document.getElementById('client-details');
                if (data.error) {
                    clientDetails.innerHTML = `<p class="error-message">${data.error}</p>`;
                } else {
                    clientDetails.innerHTML = `
                        <p><strong>Client ID:</strong> ${data.client_id}</p>
                        <p><strong>Name:</strong> ${data.lastname}, ${data.firstname} ${data.middlename ? data.middlename : ''}</p>
                        <p><strong>Sex:</strong> ${data.sex}</p>
                        <p><strong>Birthdate:</strong> ${data.birthdate}</p>
                        <p><strong>Phone:</strong> ${data.phone_number}</p>
                        <p><strong>Email:</strong> ${data.email_address}</p>
                        <p><strong>Address:</strong> ${data.street_purok}, ${data.barangay}, ${data.city}, ${data.province}, ${data.region}, ${data.country}</p>
                        <p><strong>Username:</strong> ${data.username}</p>
                    `;
                }
                openModal(clientDetailsModal);
            })
            .catch(error => {
                console.error('Fetch error:', error);
                document.getElementById('client-details').innerHTML = 
                    `<p class="error-message">Error fetching client details: ${error.message}</p>`;
                openModal(clientDetailsModal);
            });
        });
    });

    // Delete button click handler
    document.querySelectorAll('.clientDeleteBtn').forEach(button => {
        button.addEventListener('click', () => {
            currentClientId = button.getAttribute('data-client-id');
            console.log(`Delete button clicked for client ID: ${currentClientId}`);
            openModal(deleteConfirmModal);
        });
    });

    // Confirm delete button handler
    document.getElementById('confirmDeleteBtn').addEventListener('click', () => {
        if (currentClientId) {
            console.log(`Confirm delete for client ID: ${currentClientId}`);
            fetch('client_actions.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: `action=delete&client_id=${encodeURIComponent(currentClientId)}`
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
                    // Remove the row from the table
                    const row = document.querySelector(`tr td[data-client-id="${currentClientId}"]`)?.closest('tr');
                    if (row) {
                        row.remove();
                        console.log(`Removed row for client ID: ${currentClientId}`);
                    }
                    closeModal(deleteConfirmModal);
                    alert('Client deleted successfully');
                } else {
                    alert(data.error || 'Error deleting client');
                }
            })
            .catch(error => {
                console.error('Delete error:', error);
                alert(`Error deleting client: ${error.message}`);
            });
        }
    });
});