import { Controller } from '@hotwired/stimulus';

export default class extends Controller {
    static targets = ['input', 'item', 'empty', 'count'];

    filter() {
        const query = this.inputTarget.value.trim().toLowerCase();
        let visible = 0;

        this.itemTargets.forEach((item) => {
            const haystack = (item.dataset.filterText || item.textContent || '').toLowerCase();
            const match = query === '' || haystack.includes(query);
            item.dataset.filteredOut = match ? 'false' : 'true';
            item.hidden = !match;
            if (match) {
                visible += 1;
            }
        });

        if (this.hasEmptyTarget) {
            this.emptyTarget.hidden = visible > 0;
        }

        if (this.hasCountTarget) {
            this.countTarget.textContent = String(visible);
        }

        this.dispatch('changed', { detail: { visible } });
    }
}
