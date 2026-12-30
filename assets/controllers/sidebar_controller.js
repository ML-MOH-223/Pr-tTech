import { Controller } from '@hotwired/stimulus';

const COLLAPSED_KEY = 'pt_sidebar_collapsed';

export default class extends Controller {
    static targets = ['panel', 'backdrop'];

    connect() {
        try {
            if (window.innerWidth >= 992 && window.localStorage.getItem(COLLAPSED_KEY) === '1') {
                document.body.classList.add('pt-sidebar-collapsed');
            }
        } catch {
            // Ignore storage errors
        }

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

    toggle() {
        if (window.innerWidth < 992) {
            if (this.panelTarget.classList.contains('is-open')) {
                this.close();
            } else {
                this.open();
            }
            return;
        }

        const collapsed = document.body.classList.toggle('pt-sidebar-collapsed');
        try {
            window.localStorage.setItem(COLLAPSED_KEY, collapsed ? '1' : '0');
        } catch {
            // Ignore storage errors
        }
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
