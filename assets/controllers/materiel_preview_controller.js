import { Controller } from '@hotwired/stimulus';

const ETAT_STYLES = {
    en_service: { label: 'En service', cls: 'pt-badge pt-badge-success' },
    en_reparation: { label: 'En réparation', cls: 'pt-badge pt-badge-warning' },
    hors_service: { label: 'Hors service', cls: 'pt-badge pt-badge-danger' },
};

export default class extends Controller {
    static targets = [
        'referenceInput', 'nomInput', 'categorieInput', 'etatInput', 'valeurInput', 'dateInput', 'imageInput',
        'reference', 'nom', 'categorie', 'etat', 'valeur', 'date', 'photo', 'photoPlaceholder',
    ];

    connect() {
        this._objectUrl = null;
        this.update();
    }

    disconnect() {
        if (this._objectUrl) {
            URL.revokeObjectURL(this._objectUrl);
        }
    }

    update() {
        const ref = this.referenceInputTarget.value.trim();
        this.referenceTarget.textContent = ref || 'REF-000';

        const nom = this.nomInputTarget.value.trim();
        this.nomTarget.textContent = nom || 'Nom de l’équipement';

        const catSelect = this.categorieInputTarget;
        const catLabel = catSelect.options[catSelect.selectedIndex]?.text || 'Non définie';
        this.categorieTarget.textContent = catLabel;

        const etatKey = this.etatInputTarget.value;
        const etatInfo = ETAT_STYLES[etatKey] || ETAT_STYLES.en_service;
        this.etatTarget.className = etatInfo.cls;
        this.etatTarget.innerHTML = `<span class="pt-badge-dot"></span>${etatInfo.label}`;

        const rawVal = parseFloat(this.valeurInputTarget.value.replace(',', '.'));
        this.valeurTarget.textContent = Number.isFinite(rawVal)
            ? `${new Intl.NumberFormat('fr-FR', { minimumFractionDigits: 2, maximumFractionDigits: 2 }).format(rawVal)} €`
            : '0,00 €';

        const rawDate = this.dateInputTarget.value;
        if (rawDate && /^\d{4}-\d{2}-\d{2}$/.test(rawDate)) {
            const [y, m, d] = rawDate.split('-');
            this.dateTarget.textContent = `${d}/${m}/${y}`;
        } else {
            this.dateTarget.textContent = 'Non renseignée';
        }
    }

    previewImage() {
        if (!this.hasImageInputTarget || !this.hasPhotoTarget) {
            return;
        }
        const file = this.imageInputTarget.files?.[0];
        if (!file || !file.type.startsWith('image/')) {
            return;
        }

        if (this._objectUrl) {
            URL.revokeObjectURL(this._objectUrl);
        }
        this._objectUrl = URL.createObjectURL(file);
        this.photoTarget.src = this._objectUrl;
        this.photoTarget.hidden = false;

        if (this.hasPhotoPlaceholderTarget) {
            this.photoPlaceholderTarget.hidden = true;
        }
    }
}
