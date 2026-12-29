import { Controller } from '@hotwired/stimulus';

export default class extends Controller {
    static targets = ['backdrop', 'title', 'message', 'confirmButton'];

    connect() {
        this._pendingForm = null;
        this._onKeydown = (event) => {
            if (event.key === 'Escape' && this.backdropTarget.classList.contains('is-open')) {
                this.cancel();
            }
        };
        document.addEventListener('keydown', this._onKeydown);
    }

    disconnect() {
        document.removeEventListener('keydown', this._onKeydown);
    }

    open(event) {
        event.preventDefault();
        const trigger = event.currentTarget;
        this._pendingForm = trigger.closest('form');

        this.titleTarget.textContent = trigger.dataset.confirmTitle || 'Confirmer cette action';
        this.messageTarget.textContent = trigger.dataset.confirmMessage || 'Voulez-vous continuer ?';
        this.confirmButtonTarget.textContent = trigger.dataset.confirmLabel || 'Confirmer';

        const variant = trigger.dataset.confirmVariant || 'danger';
        this.confirmButtonTarget.className = variant === 'success'
            ? 'pt-btn pt-btn-success'
            : 'pt-btn pt-btn-danger-solid';

        this.backdropTarget.classList.add('is-open');
        this.confirmButtonTarget.focus();
    }

    confirm() {
        const form = this._pendingForm;
        this.cancel();
        if (form) {
            form.requestSubmit ? form.requestSubmit() : form.submit();
        }
    }

    cancel() {
        this._pendingForm = null;
        this.backdropTarget.classList.remove('is-open');
    }

    backdropClick(event) {
        if (event.target === this.backdropTarget) {
            this.cancel();
        }
    }
}
