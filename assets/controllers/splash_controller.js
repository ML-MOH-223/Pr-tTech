import { Controller } from '@hotwired/stimulus';

export default class extends Controller {
    static values = {
        duration: { type: Number, default: 1400 },
    };

    connect() {
        const prefersReduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

        if (window.__ptSplashShown || prefersReduced) {
            this.element.remove();
            return;
        }

        window.__ptSplashShown = true;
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
