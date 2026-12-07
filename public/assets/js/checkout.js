'use strict';
// Checkout de prueba: muestra solo los campos del método elegido y da formato a la tarjeta.
(function () {
    const form = document.getElementById('checkoutForm');
    if (!form) return;
    const radios = form.querySelectorAll('input[name="id_metodo_pago"]');
    const panels = form.querySelectorAll('.pay-fields');

    function sync() {
        const checked = form.querySelector('input[name="id_metodo_pago"]:checked');
        const kind = checked ? checked.dataset.kind : '';
        panels.forEach((p) => {
            const on = p.dataset.kind === kind;
            p.hidden = !on;
            // Los campos ocultos no se envían: así nunca viajan datos de otro método.
            p.querySelectorAll('input, select').forEach((el) => { el.disabled = !on; });
        });
        form.querySelectorAll('.pay-option').forEach((o) => o.classList.toggle('selected', o.contains(checked)));
    }
    radios.forEach((r) => r.addEventListener('change', sync));
    sync();

    // Departamento -> ciudades; la localidad solo aparece si la ciudad es Bogotá D.C.
    const geo = JSON.parse(form.dataset.geo || '{}');
    const dep = document.getElementById('departamento');
    const city = document.getElementById('ciudad');
    const locWrap = document.getElementById('localidadWrap');
    const loc = document.getElementById('localidad');
    const BOGOTA = 'Bogotá D.C.';
    function fillCities(keep) {
        const list = geo[dep.value] || [];
        city.innerHTML = '';
        city.add(new Option(list.length ? 'Selecciona tu ciudad…' : 'Primero elige el departamento', ''));
        list.forEach((c) => city.add(new Option(c, c)));
        if (keep && list.includes(keep)) city.value = keep;
        else if (list.length === 1) city.value = list[0];
        syncLocalidad();
    }
    function syncLocalidad() {
        const on = dep.value === BOGOTA && city.value === BOGOTA;
        locWrap.hidden = !on;
        loc.disabled = !on;
        if (!on) loc.value = '';
    }
    if (dep && city) {
        dep.addEventListener('change', () => fillCities(''));
        city.addEventListener('change', syncLocalidad);
        fillCities(city.dataset.selected || '');
    }

    const num = document.getElementById('card_number');
    if (num) num.addEventListener('input', () => {
        const d = num.value.replace(/\D/g, '').slice(0, 19);
        num.value = d.replace(/(.{4})/g, '$1 ').trim();
    });
    const exp = document.getElementById('card_expiry');
    if (exp) exp.addEventListener('input', () => {
        const d = exp.value.replace(/\D/g, '').slice(0, 4);
        exp.value = d.length > 2 ? d.slice(0, 2) + '/' + d.slice(2) : d;
    });
    ['card_cvv', 'pse_doc', 'wallet_phone'].forEach((id) => {
        const el = document.getElementById(id);
        if (el) el.addEventListener('input', () => { el.value = el.value.replace(/\D/g, ''); });
    });

    form.addEventListener('submit', () => {
        const b = document.getElementById('payBtn');
        if (b) { b.disabled = true; b.textContent = 'Procesando pago…'; }
    });
})();
