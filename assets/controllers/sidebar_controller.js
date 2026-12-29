import { Controller } from '@hotwired/stimulus';

export default class extends Controller {
    static targets = ['panel', 'backdrop'];

    connect() {
        this._onKeydown = (event) => {
            if (event.key === 'Escape') {
                this.close();
            }
        };
        document.addEventListener('keydown', this._onKeydown);
    }

    disconnect() {
        document.removeEventListener('keydown', this._onKeydown);
        document.body.style.overflow = '';
    }

    open() {
        this.panelTarget.classList.add('is-open');
        this.backdropTarget.classList.add('is-open');
        document.body.style.overflow = 'hidden';
    }

    close() {
        this.panelTarget.classList.remove('is-open');
        this.backdropTarget.classList.remove('is-open');
        document.body.style.overflow = '';
    }
}
