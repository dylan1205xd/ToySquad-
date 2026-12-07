'use strict';
// Formulario de producto (crear / editar) del panel de administración.
(function () {
    const dlg = document.getElementById('productForm');
    const form = document.getElementById('pForm');
    if (!dlg || !form) return;
    const $ = (id) => document.getElementById(id);
    const fran = $('fFranquicia'), pers = $('fPersonaje');

    // Muestra solo los personajes de la franquicia elegida.
    function filterCharacters(keep) {
        Array.from(pers.options).forEach((o) => {
            if (!o.value) return;
            const show = fran.value && o.dataset.franchise === fran.value;
            o.hidden = !show;
            o.disabled = !show;
        });
        pers.value = keep || '';
    }
    fran.addEventListener('change', () => filterCharacters(''));

    function open(mode, data) {
        form.reset();
        form.action = mode === 'edit' ? form.dataset.actionEdit : form.dataset.actionNew;
        $('fTitle').textContent = mode === 'edit' ? 'Editar producto' : 'Nuevo producto';
        $('fSubmit').textContent = mode === 'edit' ? 'Guardar cambios' : 'Crear producto';
        $('fId').value = data ? data.id_producto : '';
        if (data) {
            $('fNombre').value = data.nombre || '';
            $('fCondicion').value = data.condicion;
            $('fCategoria').value = data.id_categoria;
            fran.value = data.id_franquicia;
            $('fPrecio').value = data.precio;
            $('fStock').value = data.stock;
            $('fMarca').value = data.marca_fabricante || '';
            $('fRareza').value = data.rareza || '';
            $('fInter').checked = !!data.permite_intercambio;
            $('fDesc').value = data.descripcion || '';
        }
        filterCharacters(data ? String(data.id_personaje) : '');
        dlg.showModal();
    }

    $('btnNew').addEventListener('click', () => open('new', null));
    document.addEventListener('click', (ev) => {
        const edit = ev.target.closest('.btn-edit');
        if (edit) open('edit', JSON.parse(edit.dataset.product));
        if (ev.target.closest('[data-close]')) dlg.close();
    });
    dlg.addEventListener('click', (ev) => { if (ev.target === dlg) dlg.close(); });

    // Evita doble envío.
    form.addEventListener('submit', () => { const b = $('fSubmit'); b.disabled = true; b.textContent = 'Guardando…'; });
})();
