// resources/js/alumnos.js

function confirmDelete(formId) {
    if (confirm('¿Estás seguro que deseas dar de baja este registro?')) {
        document.getElementById(formId).submit();
    }
}

document.addEventListener('DOMContentLoaded', function () {
    const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;

    if (prefersDark) {
        document.documentElement.classList.add('dark');
    } else {
        document.documentElement.classList.remove('dark');
    }

    window.matchMedia('(prefers-color-scheme: dark)')
        .addEventListener('change', e => {
            document.documentElement.classList.toggle('dark', e.matches);
        });
});
