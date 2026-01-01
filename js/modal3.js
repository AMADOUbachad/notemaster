document.addEventListener('DOMContentLoaded', (event) => {
    const openModalBtn = document.getElementById('openModalte');
    const modal = document.getElementById('modalite');
    const overlay = document.getElementById('overlayte');
    const closeModal = document.querySelector('.closete');

    openModalBtn.addEventListener('click', () => {
        modal.style.display = 'block';
        overlay.style.display = 'block';
    });

    closeModal.addEventListener('click', () => {
        modal.style.display = 'none';
        overlay.style.display = 'none';
    });

    overlay.addEventListener('click', () => {
        modal.style.display = 'none';
        overlay.style.display = 'none';
    });

    window.addEventListener('click', (event) => {
        if (event.target === overlay) {
            modal.style.display = 'none';
            overlay.style.display = 'none';
        }
    });
});