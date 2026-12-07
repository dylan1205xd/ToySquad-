'use strict';
// Filtros, búsqueda, orden y ventana de detalle de la tienda (sin dependencias).
(function () {
    const grid = document.getElementById('productGrid');
    if (!grid) return;
    const cols = Array.from(grid.querySelectorAll('.product-col'));
    const chips = document.querySelectorAll('#franchiseChips .chip');
    const search = document.getElementById('searchInput');
    const sort = document.getElementById('sortSelect');
    const count = document.getElementById('visibleCount');
    const none = document.getElementById('noResults');
    let franchise = '';

    function apply() {
        const q = (search ? search.value : '').trim().toLowerCase();
        let visible = 0;
        cols.forEach((c) => {
            const ok = (!franchise || c.dataset.franchise === franchise) && (!q || c.dataset.search.includes(q));
            c.classList.toggle('d-none', !ok);
            if (ok) visible++;
        });
        const mode = sort ? sort.value : 'new';
        const sorted = cols.slice().sort((a, b) => {
            if (mode === 'price-asc') return a.dataset.price - b.dataset.price;
            if (mode === 'price-desc') return b.dataset.price - a.dataset.price;
            if (mode === 'name') return a.dataset.name.localeCompare(b.dataset.name, 'es');
            return a.dataset.order - b.dataset.order;
        });
        sorted.forEach((c) => grid.appendChild(c));
        if (count) count.textContent = visible;
        if (none) none.classList.toggle('d-none', visible !== 0);
    }

    chips.forEach((chip) => chip.addEventListener('click', () => {
        chips.forEach((c) => c.classList.toggle('active', c === chip));
        franchise = chip.dataset.franchise;
        apply();
    }));
    if (search) search.addEventListener('input', apply);
    if (sort) sort.addEventListener('change', apply);

    // Ventana de detalle
    const dlg = document.getElementById('productDialog');
    const $ = (id) => document.getElementById(id);
    grid.addEventListener('click', (ev) => {
        const btn = ev.target.closest('.btn-detail');
        if (!btn || !dlg) return;
        const d = JSON.parse(btn.dataset.info);
        $('dId').value = d.id;
        $('dName').textContent = d.nombre;
        $('dFran').textContent = [d.franquicia, d.categoria].filter(Boolean).join(' · ');
        $('dDesc').textContent = d.descripcion || 'Figura coleccionable disponible en ToySquad.';
        $('dPrice').textContent = d.precio;
        $('dExchange').classList.toggle('d-none', !d.intercambio);
        const img = $('dImg'), icon = $('dIcon');
        if (d.imagen) { img.src = d.imagen; img.alt = d.nombre; img.classList.remove('d-none'); icon.classList.add('d-none'); }
        else { img.classList.add('d-none'); icon.classList.remove('d-none'); }
        const specs = [['Personaje', d.personaje], ['Condición', d.condicion], ['Marca', d.marca], ['Rareza', d.rareza], ['Disponibles', d.stock + ' unidades']];
        const dl = $('dSpecs'); dl.innerHTML = '';
        specs.filter((s) => s[1]).forEach(([k, v]) => {
            const dt = document.createElement('dt'); dt.textContent = k;
            const dd = document.createElement('dd'); dd.textContent = v;
            dl.append(dt, dd);
        });
        dlg.showModal();
    });
    if (dlg) {
        dlg.addEventListener('click', (ev) => { if (ev.target === dlg || ev.target.closest('[data-close]')) dlg.close(); });
    }
})();
