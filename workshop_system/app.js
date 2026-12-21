// Shared by both dashboards: live table search and confirmation dialogs.
document.querySelectorAll('[data-filter]').forEach(function (input) {
    input.addEventListener('input', function () {
        var term = input.value.toLowerCase();
        document.querySelectorAll(input.dataset.filter + ' tr').forEach(function (tr, i) {
            if (i) tr.style.display = tr.textContent.toLowerCase().indexOf(term) > -1 ? '' : 'none';
        });
    });
});
document.querySelectorAll('form[data-confirm]').forEach(function (form) {
    form.addEventListener('submit', function (e) {
        if (!confirm(form.dataset.confirm)) e.preventDefault();
    });
});
