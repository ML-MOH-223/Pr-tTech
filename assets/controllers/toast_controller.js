import { Controller } from '@hotwired/stimulus';

export default class extends Controller {
    static values = {
        delay: { type: Number, default: 4800 },
    };

    connect() {
        this._timer = window.setTimeout(() => this.dismiss(), this.delayValue);
    }

    disconnect() {
        if (this._timer) {
            window.clearTimeout(this._timer);
        }
    }

    dismiss() {
        if (this._timer) {
            window.clearTimeout(this._timer);
        }
        this.element.classList.add('is-leaving');
        window.setTimeout(() => {
            this.element.remove();
        }, 220);
    }
}
