const form = document.getElementById('loginForm');
if (form) {
    form.addEventListener('submit', function (event) {
        const email = form.querySelector('input[name="email"]').value.trim();
        const password = form.querySelector('input[name="password"]').value.trim();
        if (!email || !password) {
            event.preventDefault();
            alert('Por favor completa ambos campos.');
        }
    });
}
