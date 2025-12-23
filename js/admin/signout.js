document.getElementById('openSignoutPopup').addEventListener('click', function (e) {
    e.preventDefault();
    document.getElementById('signoutModal').classList.add('modal-visible');
});

document.getElementById('confirmSignout').addEventListener('click', function () {
    window.location.href = 'signout.php';
});

document.getElementById('cancelSignout').addEventListener('click', function () {
    document.getElementById('signoutModal').classList.remove('modal-visible');
});

// Handle back button to show signout modal
window.addEventListener('load', function () {
    // Push current state to history to allow popstate detection
    history.pushState({ page: 'dashboard' }, null, window.location.href);

    // Listen for popstate event (triggered by back/forward buttons)
    window.onpopstate = function (event) {
        // Show signout modal when back button is pressed
        document.getElementById('signoutModal').classList.add('modal-visible');
        // Push state back to prevent actual navigation
        history.pushState({ page: 'dashboard' }, null, window.location.href);
    };
});
