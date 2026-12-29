import { Controller } from '@hotwired/stimulus';

export default class extends Controller {
    static targets = ['row', 'controls', 'info', 'pages', 'prev', 'next', 'perPage'];
    static values = {
        perPage: { type: Number, default: 10 },
        page: { type: Number, default: 1 },
    };

    connect() {
        if (this.hasPerPageTarget) {
            this.perPageTarget.value = String(this.perPageValue);
        }
        this.render();
    }

    onFilterChange() {
        this.pageValue = 1;
        this.render();
    }

    changePerPage(event) {
        const nextSize = parseInt(event.currentTarget.value, 10);
        if (Number.isFinite(nextSize) && nextSize > 0) {
            this.perPageValue = nextSize;
            this.pageValue = 1;
            this.render();
        }
    }

    prev() {
        if (this.pageValue > 1) {
            this.pageValue -= 1;
            this.render();
        }
    }

    next() {
        const totalPages = this._totalPages(this._eligibleRows().length);
        if (this.pageValue < totalPages) {
            this.pageValue += 1;
            this.render();
        }
    }

    goTo(event) {
        const targetPage = parseInt(event.currentTarget.dataset.page, 10);
        if (Number.isFinite(targetPage)) {
            this.pageValue = targetPage;
            this.render();
        }
    }

    render() {
        const eligible = this._eligibleRows();
        const total = eligible.length;
        const perPage = this.perPageValue;
        const totalPages = this._totalPages(total);

        if (this.pageValue > totalPages) {
            this.pageValue = totalPages;
        }
        if (this.pageValue < 1) {
            this.pageValue = 1;
        }

        const startIdx = (this.pageValue - 1) * perPage;
        const endIdx = startIdx + perPage;

        // Hide filtered-out rows and apply page slice to eligible rows
        this.rowTargets.forEach((row) => {
            if (row.dataset.filteredOut === 'true') {
                row.hidden = true;
            }
        });

        eligible.forEach((row, index) => {
            row.hidden = index < startIdx || index >= endIdx;
        });

        if (this.hasControlsTarget) {
            this.controlsTarget.hidden = total === 0;
        }

        if (this.hasInfoTarget) {
            if (total === 0) {
                this.infoTarget.textContent = '0 élément';
            } else {
                const from = startIdx + 1;
                const to = Math.min(endIdx, total);
                this.infoTarget.textContent = `Affichage de ${from}–${to} sur ${total} élément${total > 1 ? 's' : ''}`;
            }
        }

        if (this.hasPrevTarget) {
            this.prevTarget.disabled = this.pageValue <= 1;
        }

        if (this.hasNextTarget) {
            this.nextTarget.disabled = this.pageValue >= totalPages;
        }

        if (this.hasPagesTarget) {
            this._renderPageButtons(totalPages);
        }
    }

    _eligibleRows() {
        return this.rowTargets.filter((row) => row.dataset.filteredOut !== 'true');
    }

    _totalPages(total) {
        return Math.max(1, Math.ceil(total / this.perPageValue));
    }

    _renderPageButtons(totalPages) {
        const current = this.pageValue;
        const pages = [];

        if (totalPages <= 7) {
            for (let i = 1; i <= totalPages; i += 1) {
                pages.push(i);
            }
        } else {
            pages.push(1);
            if (current > 3) {
                pages.push('...');
            }
            const start = Math.max(2, current - 1);
            const end = Math.min(totalPages - 1, current + 1);
            for (let i = start; i <= end; i += 1) {
                pages.push(i);
            }
            if (current < totalPages - 2) {
                pages.push('...');
            }
            pages.push(totalPages);
        }

        this.pagesTarget.innerHTML = pages
            .map((p) => {
                if (p === '...') {
                    return '<span class="pt-page-ellipsis" aria-hidden="true">…</span>';
                }
                const active = p === current ? 'is-active' : '';
                const ariaCurrent = p === current ? 'aria-current="page"' : '';
                return `<button type="button" class="pt-page-btn ${active}" data-page="${p}" data-action="click->pagination#goTo" ${ariaCurrent}>${p}</button>`;
            })
            .join('');
    }
}
