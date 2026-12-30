import { Controller } from '@hotwired/stimulus';

const STORAGE_KEY = 'pt_splash_seen';

export default class extends Controller {
    static values = {
        duration: { type: Number, default: 1150 },
    };

    connect() {
        const prefersReduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

        try {
            if (window.sessionStorage.getItem(STORAGE_KEY) === '1' || prefersReduced) {
                this.element.remove();
                return;
            }
            window.sessionStorage.setItem(STORAGE_KEY, '1');
        } catch {
            // Ignore storage restrictions and still dismiss cleanly
        }

        this._timer = window.setTimeout(() => this.hide(), this.durationValue);
    }

    disconnect() {
        if (this._timer) {
            window.clearTimeout(this._timer);
        }
    }

    hide() {
        this.element.classList.add('is-leaving');
        window.setTimeout(() => {
            this.element.remove();
        }, 420);
    }
}
