// PharmaFEFO - small front-end helpers.
// Keep this simple: most of the app is server-rendered PHP.

document.addEventListener('DOMContentLoaded', function () {
    // Auto-hide flash alerts after 4 seconds.
    setTimeout(function () {
        document.querySelectorAll('.alert-dismissible').forEach(function (alertBox) {
            alertBox.classList.remove('show');
        });
    }, 4000);
});
