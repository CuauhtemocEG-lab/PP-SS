/* =====================================================================
   CBTis 134 · utilidades del panel (sin dependencias salvo Bootstrap)
   ===================================================================== */
(function () {
    'use strict';

    const App = window.App = window.App || {};
    App.csrf = document.querySelector('meta[name="csrf-token"]')?.content || '';
    App.base = document.querySelector('meta[name="base-url"]')?.content || '';
    App.url = (path) => App.base + '/' + String(path).replace(/^\/+/, '');

    /** Escapa texto para insertarlo en HTML. */
    App.e = (value) => String(value ?? '').replace(/[&<>"']/g, (c) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));

    /** Notificación tipo toast. */
    App.toast = function (message, type = 'success') {
        const icons = { success: 'bi-check-circle-fill', danger: 'bi-exclamation-triangle-fill', warning: 'bi-exclamation-circle-fill', info: 'bi-info-circle-fill' };
        const box = document.getElementById('toasts');
        if (!box) { alert(message); return; }
        const el = document.createElement('div');
        el.className = `toast align-items-center text-bg-${type} border-0`;
        el.setAttribute('role', 'alert');
        el.innerHTML = `<div class="d-flex"><div class="toast-body"><i class="bi ${icons[type] || icons.info} me-2"></i>${App.e(message)}</div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button></div>`;
        box.appendChild(el);
        const t = new bootstrap.Toast(el, { delay: 5000 });
        el.addEventListener('hidden.bs.toast', () => el.remove());
        t.show();
    };

    /** POST con FormData; devuelve el JSON de respuesta. */
    App.post = async function (url, formData) {
        const res = await fetch(url, {
            method: 'POST',
            body: formData,
            headers: { 'X-CSRF-TOKEN': App.csrf, 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
            credentials: 'same-origin',
        });
        let data;
        try { data = await res.json(); } catch (e) { data = { ok: false, message: 'Respuesta inesperada del servidor.' }; }
        if (!res.ok && data.ok === undefined) data.ok = false;
        return data;
    };

    /** Formularios con data-ajax: se envían por fetch y muestran el resultado en el propio modal/formulario. */
    document.addEventListener('submit', async function (ev) {
        const form = ev.target.closest('form[data-ajax]');
        if (!form) return;
        ev.preventDefault();
        const btn = form.querySelector('[type="submit"]');
        const out = form.querySelector('.ajax-result');
        const original = btn ? btn.innerHTML : '';
        if (btn) { btn.disabled = true; btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span> Procesando…'; }
        if (out) out.innerHTML = '';
        try {
            const data = await App.post(form.action, new FormData(form));
            if (data.ok) {
                form.reset();
                const modal = form.closest('.modal');
                if (modal) bootstrap.Modal.getInstance(modal)?.hide();
                App.toast(data.message, 'success');
                const reload = form.dataset.reload;
                if (reload === 'page') setTimeout(() => location.reload(), 900);
                else if (reload && App.tables[reload]) App.tables[reload].ajax.reload(null, false);
            } else if (out) {
                out.innerHTML = `<div class="alert alert-danger py-2 small mb-0"><i class="bi bi-exclamation-triangle me-1"></i>${App.e(data.message)}</div>`;
            } else {
                App.toast(data.message, 'danger');
            }
        } catch (e) {
            App.toast('No se pudo conectar con el servidor.', 'danger');
        } finally {
            if (btn) { btn.disabled = false; btn.innerHTML = original; }
        }
    });

    /** Confirmación para formularios destructivos: <form data-confirm="¿Seguro?"> */
    document.addEventListener('submit', function (ev) {
        const form = ev.target.closest('form[data-confirm]');
        if (!form || form.dataset.confirmed) return;
        ev.preventDefault();
        App.confirm(form.dataset.confirm, form.dataset.confirmBtn || 'Sí, continuar').then((ok) => {
            if (ok) { form.dataset.confirmed = '1'; form.requestSubmit ? form.requestSubmit() : form.submit(); }
        });
    }, true);

    /** Diálogo de confirmación con el modal genérico del layout. */
    App.confirm = function (message, okText = 'Sí, continuar') {
        return new Promise((resolve) => {
            const el = document.getElementById('confirmModal');
            if (!el) { resolve(window.confirm(message)); return; }
            el.querySelector('.confirm-message').textContent = message;
            const ok = el.querySelector('.confirm-ok');
            ok.textContent = okText;
            const modal = bootstrap.Modal.getOrCreateInstance(el);
            let accepted = false;
            ok.onclick = () => { accepted = true; modal.hide(); };
            el.addEventListener('hidden.bs.modal', () => resolve(accepted), { once: true });
            modal.show();
        });
    };

    /** Envía un POST (p. ej. eliminar) desde un botón dentro de una tabla. */
    App.postAction = function (url, message, okText = 'Eliminar') {
        App.confirm(message, okText).then((ok) => {
            if (!ok) return;
            const f = document.createElement('form');
            f.method = 'POST';
            f.action = url;
            f.innerHTML = `<input type="hidden" name="_token" value="${App.e(App.csrf)}">`;
            document.body.appendChild(f);
            f.submit();
        });
    };
    document.addEventListener('click', function (ev) {
        const b = ev.target.closest('[data-post]');
        if (!b) return;
        ev.preventDefault();
        App.postAction(b.dataset.post, b.dataset.message || '¿Seguro?', b.dataset.ok || 'Eliminar');
    });

    /** Muestra/oculta contraseña: botón con data-toggle-password="#id" */
    document.addEventListener('click', function (ev) {
        const b = ev.target.closest('[data-toggle-password]');
        if (!b) return;
        const input = document.querySelector(b.dataset.togglePassword);
        if (!input) return;
        input.type = input.type === 'password' ? 'text' : 'password';
        b.querySelector('i')?.classList.toggle('bi-eye');
        b.querySelector('i')?.classList.toggle('bi-eye-slash');
    });

    /** Verifica disponibilidad en vivo: <input data-check="usuario|correo|empresa" data-check-target="#id"> */
    let checkTimer;
    document.addEventListener('input', function (ev) {
        const input = ev.target.closest('[data-check]');
        if (!input) return;
        clearTimeout(checkTimer);
        const target = document.querySelector(input.dataset.checkTarget);
        checkTimer = setTimeout(async () => {
            let valor = input.value.trim();
            if (input.dataset.checkSuffix) {
                const suffix = document.querySelector(input.dataset.checkSuffix)?.value || '';
                if (valor && !valor.includes('@')) valor += suffix;
            }
            if (!target) return;
            if (!valor) { target.innerHTML = ''; return; }
            const fd = new FormData();
            fd.append('campo', input.dataset.check);
            fd.append('valor', valor);
            const data = await App.post(App.url('api/disponibilidad'), fd);
            if (data.ok && data.disponible !== null) {
                target.innerHTML = `<span class="small ${data.disponible ? 'text-success' : 'text-danger'}"><i class="bi ${data.disponible ? 'bi-check-circle' : 'bi-x-circle'} me-1"></i>${App.e(data.message)}</span>`;
            }
        }, 450);
    });

    /** Sidebar móvil */
    document.addEventListener('click', function (ev) {
        if (ev.target.closest('[data-sidebar-toggle]') || ev.target.closest('.sidebar-backdrop')) {
            document.querySelector('.sidebar')?.classList.toggle('show');
            document.querySelector('.sidebar-backdrop')?.classList.toggle('show');
        }
    });

    /** Mensajes flash enviados por el servidor como toasts */
    document.addEventListener('DOMContentLoaded', function () {
        (window.__flash || []).forEach(([type, msg]) => App.toast(msg, type));
        // Tooltips también para elementos que se dibujan después (tablas)
        new bootstrap.Tooltip(document.body, { selector: '[data-bs-toggle="tooltip"]', trigger: 'hover' });
    });

    App.tables = {};
})();
