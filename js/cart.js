document.addEventListener('DOMContentLoaded', function () {
    const updateForms = document.querySelectorAll('.cart-update');
    updateForms.forEach(form => {
        form.addEventListener('submit', function () {
            const quantity = form.querySelector('input[name="quantity"]').value;
            if (!quantity || quantity < 1) {
                alert('La cantidad debe ser al menos 1.');
                event.preventDefault();
            }
        });
    });
});
