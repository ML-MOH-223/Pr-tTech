import { Controller } from '@hotwired/stimulus';

export default class extends Controller {
    static values = {
        target: Number,
        duration: { type: Number, default: 520 },
        suffix: { type: String, default: '' },
    };

    connect() {
        const prefersReduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        const end = this.targetValue;

        if (prefersReduced || !Number.isFinite(end) || end === 0) {
            this.element.textContent = this._format(end);
            return;
        }

        const start = performance.now();
        const duration = this.durationValue;

        const step = (now) => {
            const progress = Math.min((now - start) / duration, 1);
            const eased = 1 - Math.pow(1 - progress, 3);
            const current = Math.round(end * eased);
            this.element.textContent = this._format(current);

            if (progress < 1) {
                this._raf = window.requestAnimationFrame(step);
            } else {
                this.element.textContent = this._format(end);
            }
        };

        this._raf = window.requestAnimationFrame(step);
    }

    disconnect() {
        if (this._raf) {
            window.cancelAnimationFrame(this._raf);
        }
    }

    _format(value) {
        return `${new Intl.NumberFormat('fr-FR').format(value)}${this.suffixValue}`;
    }
}
