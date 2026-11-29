/**
 * Detail vybavenia: priebežný výpočet ceny rezervácie.
 *
 * Používateľ vyberie dátum od a do. Skript po každej zmene:
 *  - skontroluje, či je termín správny,
 *  - spočíta počet dní (vrátane prvého aj posledného dňa),
 *  - vypočíta a zobrazí cenu,
 *  - povolí alebo zakáže tlačidlo "Rezervovať".
 */
class PriceCalculator {
    constructor(form) {
        this.form = form;
        this.pricePerDay = parseFloat(form.dataset.pricePerDay);
        this.isAvailable = form.dataset.available === '1';

        this.dateFrom = document.getElementById('date-from');
        this.dateTo = document.getElementById('date-to');
        this.status = document.getElementById('reservation-status');
        this.daysText = document.getElementById('price-days-text');
        this.daysTotal = document.getElementById('price-days-total');
        this.total = document.getElementById('price-total');
        this.submitButton = document.getElementById('reservation-submit');

        // nedovolíme vybrať dátum z minulosti (dnešný dátum vo formáte rrrr-mm-dd)
        this.dateFrom.min = new Date().toISOString().slice(0, 10);

        this.dateFrom.addEventListener('change', () => this.update());
        this.dateTo.addEventListener('change', () => this.update());
        // formulár sa zatiaľ neodosiela na server, preto ho zastavíme
        this.form.addEventListener('submit', (event) => this.onSubmit(event));
    }

    // Prepočíta formulár podľa aktuálne zvolených dátumov.
    update() {
        // dátum "do" nemôže byť skôr ako dátum "od"
        this.dateTo.min = this.dateFrom.value;

        if (!this.isAvailable) {
            this.showMessage('Vybavenie nie je dostupné', 'Vybavenie je momentálne v údržbe, rezervovať ho nie je možné.', false);
            return;
        }
        if (this.dateFrom.value === '' || this.dateTo.value === '') {
            this.showMessage('Vyberte termín prenájmu', 'Zvoľte dátum od a dátum do, cena sa vypočíta automaticky.', false);
            return;
        }
        if (this.dateTo.value < this.dateFrom.value) {
            this.showMessage('Neplatný termín', 'Dátum "do" nemôže byť skôr ako dátum "od".', false);
            return;
        }
        if (this.dateFrom.value < this.dateFrom.min) {
            this.showMessage('Neplatný termín', 'Dátum "od" nemôže byť v minulosti.', false);
            return;
        }

        const days = this.countDays();
        const termText = this.formatDate(this.dateFrom.value) + ' – ' + this.formatDate(this.dateTo.value);
        this.showMessage('Termín je v poriadku', termText + ' · ' + days + ' ' + this.dayWord(days), true);

        this.daysText.textContent = days + ' ' + this.dayWord(days) + ' × ' + this.formatPrice(this.pricePerDay) + ' € / deň';
        this.daysTotal.textContent = this.formatPrice(days * this.pricePerDay) + ' €';
        this.total.textContent = this.formatPrice(days * this.pricePerDay) + ' €';
    }

    // Počet dní medzi dátumami vrátane prvého a posledného (23. – 25. = 3 dni).
    countDays() {
        const from = new Date(this.dateFrom.value);
        const to = new Date(this.dateTo.value);
        const millisecondsPerDay = 24 * 60 * 60 * 1000;
        return Math.round((to - from) / millisecondsPerDay) + 1;
    }

    // Zobrazí správu v stavovom boxe; podľa "ok" zapne alebo vypne tlačidlo a vynuluje ceny.
    showMessage(title, text, ok) {
        this.status.innerHTML = '';
        const strong = document.createElement('strong');
        strong.textContent = title;
        this.status.appendChild(strong);
        this.status.appendChild(document.createTextNode(text));

        this.submitButton.disabled = !ok;
        if (!ok) {
            this.daysText.textContent = '0 dní';
            this.daysTotal.textContent = '–';
            this.total.textContent = '–';
        }
    }

    // "2026-10-23" -> "23. 10. 2026"
    formatDate(value) {
        const [year, month, day] = value.split('-');
        return Number(day) + '. ' + Number(month) + '. ' + year;
    }

    // 18 -> "18", 18.5 -> "18,50" (rovnako ako PHP metóda getFormattedPrice)
    formatPrice(value) {
        const text = value.toFixed(2).replace('.', ',');
        return text.endsWith(',00') ? text.slice(0, -3) : text;
    }

    // Správny tvar slova podľa počtu: 1 deň, 2-4 dni, 5 a viac dní.
    dayWord(days) {
        if (days === 1) {
            return 'deň';
        }
        return days >= 2 && days <= 4 ? 'dni' : 'dní';
    }

    onSubmit(event) {
        event.preventDefault();
        this.status.textContent = 'Rezervácie sa budú ukladať v ďalšej úlohe (zatiaľ iba výpočet ceny).';
    }
}

new PriceCalculator(document.getElementById('reservation-form'));