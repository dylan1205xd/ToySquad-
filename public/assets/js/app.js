'use strict';

// Pestañas propias del login: evita transiciones fade que pueden aparentar
// parpadeos cuando Bootstrap se carga tarde o no está disponible.
(function () {
    const tabs = document.querySelectorAll('[data-auth-tab]');

    tabs.forEach((tab) => {
        tab.addEventListener('click', () => {
            const targetId = tab.getAttribute('data-auth-tab');
            const targetPanel = document.getElementById(targetId);
            if (!targetPanel) return;

            tabs.forEach((otherTab) => {
                const active = otherTab === tab;
                otherTab.classList.toggle('active', active);
                otherTab.setAttribute('aria-selected', active ? 'true' : 'false');
            });

            document.querySelectorAll('.auth-card .tab-pane').forEach((panel) => {
                const active = panel === targetPanel;
                panel.classList.toggle('active', active);
                panel.hidden = !active;
            });
        });
    });

    // Mostrar/ocultar contraseña.
    document.addEventListener('click', (event) => {
        const button = event.target.closest('[data-toggle-password]');
        if (!button) return;

        const input = document.getElementById(button.getAttribute('data-toggle-password'));
        if (!input) return;

        const visible = input.type === 'password';
        input.type = visible ? 'text' : 'password';
        button.setAttribute('aria-label', visible ? 'Ocultar contraseña' : 'Mostrar contraseña');
        const icon = button.querySelector('i');
        if (icon) icon.className = visible ? 'bi bi-eye-slash' : 'bi bi-eye';
    });

    // Evita dobles envíos si se pulsa varias veces el botón de acceso.
    document.querySelectorAll('form[data-auth-form]').forEach((form) => {
        form.addEventListener('submit', (event) => {
            if (form.dataset.submitting === '1') {
                event.preventDefault();
                return;
            }
            form.dataset.submitting = '1';
            const button = form.querySelector('button[type="submit"]');
            if (button) {
                button.disabled = true;
                button.setAttribute('aria-busy', 'true');
                button.dataset.originalText = button.textContent.trim();
                button.textContent = 'Validando…';
            }
        });
    });
})();
