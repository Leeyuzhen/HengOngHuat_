/**
 * Edit Profile page - client-side validation (optional, for better UX)
 */
(function () {
    var form = document.getElementById('profileForm');
    if (!form) return;

    form.addEventListener('submit', function (e) {
        var pwd = document.getElementById('password');
        var conf = document.getElementById('password_confirmation');
        if (pwd && conf && pwd.value !== '' && pwd.value !== conf.value) {
            e.preventDefault();
            alert('Passwords do not match.');
            conf.focus();
            return false;
        }
        if (pwd && pwd.value !== '' && pwd.value.length < 8) {
            e.preventDefault();
            alert('Password must be at least 8 characters.');
            pwd.focus();
            return false;
        }
    });
})();
