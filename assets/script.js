document.querySelectorAll('[data-dismiss]').forEach((button) => {
    button.addEventListener('click', () => {
        const target = button.closest('.alert');
        if (target) target.remove();
    });
});
