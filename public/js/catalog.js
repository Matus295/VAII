/**
 * Katalóg vybavenia: filtrovanie a triedenie tabuľky priamo v prehliadači (bez načítania stránky).
 *
 *  PHP vypíše každý riadok tabuľky s údajmi v atribútoch data-* (názov, kategória, cena, stav),
 *  trieda CatalogFilter si pri štarte nájde prvky stránky a pripojí na ne obsluhu udalostí,
 *  pri každej zmene filtra sa riadky prefiltrujú, zoradia a prekreslia.
 */
class CatalogFilter {
    constructor() {
        // prvky stránky (DOM)
        this.tbody = document.querySelector('#catalog-table tbody');
        this.rows = Array.from(this.tbody.querySelectorAll('tr'));
        this.counter = document.getElementById('catalog-counter');
        this.emptyMessage = document.getElementById('catalog-empty');

        // ovládacie prvky filtra
        this.searchInput = document.getElementById('filter-search');
        this.categorySelect = document.getElementById('filter-category');
        this.statusSelect = document.getElementById('filter-status');
        this.priceInput = document.getElementById('filter-price');
        this.sortSelect = document.getElementById('filter-sort');
        this.resetButton = document.getElementById('filter-reset');

        this.addEvents();
    }

    // Pripojí obsluhu udalostí: pri každej zmene filtra sa tabuľka prekreslí.
    addEvents() {
        // "input" sa spustí pri každom stlačení klávesy, "change" po výbere z menu
        this.searchInput.addEventListener('input', () => this.update());
        this.priceInput.addEventListener('input', () => this.update());
        this.categorySelect.addEventListener('change', () => this.update());
        this.statusSelect.addEventListener('change', () => this.update());
        this.sortSelect.addEventListener('change', () => this.update());
        this.resetButton.addEventListener('click', () => this.reset());
    }

    // Vráti true, ak riadok spĺňa všetky zvolené filtre.
    matches(row) {
        const text = this.searchInput.value.trim().toLowerCase();
        const maxPrice = parseFloat(this.priceInput.value); // prázdne pole dá NaN

        if (text !== '' && !row.dataset.name.toLowerCase().includes(text)) {
            return false;
        }
        if (this.categorySelect.value !== '' && row.dataset.categoryId !== this.categorySelect.value) {
            return false;
        }
        if (this.statusSelect.value !== '' && row.dataset.status !== this.statusSelect.value) {
            return false;
        }
        if (!isNaN(maxPrice) && parseFloat(row.dataset.price) > maxPrice) {
            return false;
        }
        return true;
    }

    // Zoradí pole riadkov podľa hodnoty v menu "Zoradiť podľa" (napr. "price-desc").
    sort(rows) {
        const [field, direction] = this.sortSelect.value.split('-');

        rows.sort((a, b) => {
            let result;
            if (field === 'price') {
                result = parseFloat(a.dataset.price) - parseFloat(b.dataset.price);
            } else {
                // názov alebo kategória: porovnanie textu podľa slovenskej abecedy
                result = a.dataset[field].localeCompare(b.dataset[field], 'sk');
            }
            return direction === 'desc' ? -result : result;
        });
    }

    // Prefiltruje, zoradí a prekreslí tabuľku.
    update() {
        const visibleRows = this.rows.filter((row) => this.matches(row));
        this.sort(visibleRows);

        // najprv skryjeme všetky riadky...
        this.rows.forEach((row) => {
            row.style.display = 'none';
        });
        // ...a potom vyhovujúce zobrazíme v správnom poradí (appendChild riadok presunie na koniec)
        visibleRows.forEach((row) => {
            row.style.display = '';
            this.tbody.appendChild(row);
        });

        this.counter.textContent = 'Zobrazených záznamov: ' + visibleRows.length + ' z ' + this.rows.length;
        this.emptyMessage.hidden = visibleRows.length > 0;
    }

    // Vráti filtre do pôvodného stavu.
    reset() {
        this.searchInput.value = '';
        this.priceInput.value = '';
        this.categorySelect.value = '';
        this.statusSelect.value = '';
        this.sortSelect.value = 'name-asc';
        this.update();
    }
}

new CatalogFilter();