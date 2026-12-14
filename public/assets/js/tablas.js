/* =====================================================================
   Tablas del panel (DataTables). Los datos llegan de /api/* en JSON y
   aquí se dibujan las columnas y botones de acción.
   ===================================================================== */
(function () {
    'use strict';
    const App = window.App;
    const e = App.e;

    const idioma = {
        processing: 'Cargando…',
        search: '',
        searchPlaceholder: 'Buscar…',
        lengthMenu: 'Mostrar _MENU_',
        info: '_START_–_END_ de _TOTAL_ registros',
        infoEmpty: 'Sin registros',
        infoFiltered: '(filtrado de _MAX_)',
        loadingRecords: 'Cargando…',
        zeroRecords: 'No se encontraron resultados',
        emptyTable: 'Aún no hay registros',
        paginate: { first: '«', previous: '‹', next: '›', last: '»' },
    };

    /** Crea una tabla: App.table('#id', 'api/usuarios', columnas, opciones) */
    App.table = function (selector, endpoint, columns, options = {}) {
        const table = new DataTable(selector, Object.assign({
            ajax: { url: App.url(endpoint), dataSrc: 'data' },
            columns,
            language: idioma,
            pageLength: 25,
            lengthMenu: [10, 25, 50, 100],
            responsive: false,
            autoWidth: false,
            order: [],
            layout: { topStart: 'pageLength', topEnd: 'search', bottomStart: 'info', bottomEnd: 'paging' },
        }, options));
        App.tables[selector.replace('#', '')] = table;
        return table;
    };

    /* ---------- Fragmentos reutilizables ---------- */
    App.btn = (href, icon, title, cls = 'outline-secondary') =>
        `<a href="${e(href)}" class="btn btn-sm btn-${cls}" title="${e(title)}" data-bs-toggle="tooltip"><i class="bi ${icon}"></i></a>`;
    App.btnPost = (url, icon, title, message, ok = 'Eliminar', cls = 'outline-danger') =>
        `<button type="button" class="btn btn-sm btn-${cls}" title="${e(title)}" data-post="${e(url)}" data-message="${e(message)}" data-ok="${e(ok)}"><i class="bi ${icon}"></i></button>`;
    App.badgeEstatus = function (estatus) {
        const map = { 'Correcto': ['success', 'Correcto'], 'En Revision': ['warning', 'En revisión'], 'Incorrecto': ['danger', 'Incorrecto'] };
        const [c, t] = map[estatus] || ['secondary', estatus || '—'];
        return `<span class="badge rounded-pill text-bg-${c}">${e(t)}</span>`;
    };
    App.nombre = (r) => [r.nombre, r.apellidoP, r.apellidoM].filter(Boolean).join(' ');
    App.fecha = function (valor) {
        if (!valor) return '<span class="text-muted">—</span>';
        const d = new Date(valor.replace(' ', 'T'));
        return isNaN(d) ? e(valor) : d.toLocaleDateString('es-MX', { day: '2-digit', month: 'short', year: 'numeric' });
    };
})();
