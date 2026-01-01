document.addEventListener('DOMContentLoaded', (event) => {
    class Modal {
        constructor(modalId, overlayId, openButtonId, closeButtonClass) {
            this.modal = document.getElementById(modalId);
            this.overlay = document.getElementById(overlayId);
            this.openButton = document.getElementById(openButtonId);
            this.closeButton = this.modal.querySelector(`.${closeButtonClass}`);

            this.initEvents();
        }

        initEvents() {
            this.openButton.addEventListener('click', () => this.open());
            this.closeButton.addEventListener('click', () => this.close());
            this.overlay.addEventListener('click', () => this.close());
            window.addEventListener('click', (event) => {
                if (event.target === this.overlay) {
                    this.close();
                }
            });
        }

        open() {
            this.modal.style.display = 'block';
            this.overlay.style.display = 'block';
        }

        close() {
            this.modal.style.display = 'none';
            this.overlay.style.display = 'none';
        }
    }

    const modal = new Modal('custom-modal', 'custom-overlay', 'open-modal-btn', 'custom-close');
});
