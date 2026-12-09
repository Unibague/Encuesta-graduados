@component('templates.main')

    @slot('title')
        {{ $titulo }}
    @endslot

    @slot('header')
        <style>
            .hab-page { padding: 10px 0 40px; }

            /* ---------- Encabezado ---------- */
            .hab-hero {
                align-items: center;
                display: flex;
                flex-wrap: wrap;
                gap: 20px;
                justify-content: space-between;
                margin-bottom: 22px;
            }
            .hab-hero h1 { font-size: 1.75rem; font-weight: 800; margin: 0 0 4px; }
            .hab-hero p { color: var(--text-muted); margin: 0; max-width: 640px; }
            .hab-stat {
                background: linear-gradient(135deg, var(--primary), #2d5aa0);
                border-radius: 16px;
                box-shadow: var(--shadow);
                color: #fff;
                min-width: 190px;
                padding: 14px 22px;
                text-align: center;
            }
            .hab-stat-num { display: block; font-size: 2.2rem; font-weight: 800; line-height: 1.1; }
            .hab-stat-label { font-size: .8rem; font-weight: 600; opacity: .85; }

            .hab-card {
                background: #fff;
                border: 1px solid rgba(26, 58, 107, .12);
                border-radius: 16px;
                box-shadow: var(--shadow);
                margin-bottom: 22px;
                padding: 22px 24px;
            }
            .hab-card-title {
                align-items: center;
                display: flex;
                font-size: 1.05rem;
                font-weight: 800;
                gap: 8px;
                justify-content: space-between;
                margin-bottom: 4px;
            }
            .hab-card-hint { color: var(--text-muted); font-size: .85rem; margin-bottom: 14px; }
            .hab-card-hint kbd {
                background: var(--primary-light);
                border-radius: 5px;
                color: var(--primary-dark);
                font-size: .75rem;
                padding: 1px 6px;
            }

            /* ---------- Caja de chips ---------- */
            .chip-box {
                align-content: flex-start;
                align-items: center;
                background: #fafbfe;
                border: 2px dashed #cdd6e6;
                border-radius: 14px;
                cursor: text;
                display: flex;
                flex-wrap: wrap;
                gap: 8px;
                min-height: 110px;
                padding: 12px;
                transition: border-color .15s, background .15s, box-shadow .15s;
            }
            .chip-box.focused { background: #fff; border-color: var(--primary); border-style: solid; box-shadow: 0 0 0 4px rgba(26, 58, 107, .08); }
            .chip-box.dragover { background: var(--primary-light); border-color: var(--primary); }
            .chip-box input {
                background: transparent;
                border: 0;
                flex: 1 0 220px;
                font-size: 1rem;
                min-width: 180px;
                outline: none;
                padding: 6px 4px;
            }

            .chip {
                align-items: center;
                animation: chipIn .18s ease-out;
                background: var(--primary-light);
                border: 1px solid #c9d6ec;
                border-radius: 999px;
                color: var(--primary-dark);
                display: inline-flex;
                font-size: .9rem;
                font-weight: 700;
                gap: 6px;
                max-width: 100%;
                padding: 5px 6px 5px 12px;
            }
            .chip small { color: var(--text-muted); font-weight: 500; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; max-width: 180px; }
            .chip .chip-tag { border-radius: 999px; font-size: .68rem; font-weight: 800; padding: 1px 7px; text-transform: uppercase; }
            .chip button {
                align-items: center;
                background: rgba(15, 39, 71, .08);
                border: 0;
                border-radius: 50%;
                color: inherit;
                display: inline-flex;
                font-size: .95rem;
                height: 20px;
                justify-content: center;
                line-height: 1;
                padding: 0;
                width: 20px;
            }
            .chip button:hover { background: rgba(15, 39, 71, .2); }
            .chip.is-invalid { background: var(--danger-light); border-color: #f7c4c4; color: #b42318; }
            .chip.is-invalid .chip-tag { background: #fde0e0; }
            .chip.is-existe { background: #fff7e6; border-color: #f5d48f; color: #8a5a00; }
            .chip.is-existe .chip-tag { background: #fde9bb; }
            .chip.is-checking { opacity: .7; }
            .chip.flash { animation: chipFlash .5s; }
            .chip.leaving { animation: chipOut .25s forwards; }

            @keyframes chipIn { from { opacity: 0; transform: scale(.8); } to { opacity: 1; transform: scale(1); } }
            @keyframes chipOut { to { opacity: 0; transform: scale(.6); } }
            @keyframes chipFlash { 0%, 100% { transform: scale(1); } 40% { transform: scale(1.12); box-shadow: 0 0 0 4px rgba(26, 58, 107, .25); } }

            .hab-actions {
                align-items: center;
                display: flex;
                flex-wrap: wrap;
                gap: 10px;
                justify-content: space-between;
                margin-top: 14px;
            }
            .hab-summary { display: flex; flex-wrap: wrap; gap: 8px; font-size: .85rem; font-weight: 700; }
            .hab-pill { border-radius: 999px; padding: 4px 12px; }
            .hab-pill.ok { background: var(--success-light); color: #0d7a52; }
            .hab-pill.warn { background: #fff7e6; color: #8a5a00; }
            .hab-pill.bad { background: var(--danger-light); color: #b42318; }
            .hab-pill.none { background: #f1f3f8; color: var(--text-muted); }
            .hab-buttons { display: flex; gap: 8px; }
            .btn-habilitar { font-weight: 800; min-width: 170px; }

            /* ---------- Lista ---------- */
            .hab-toolbar { display: flex; flex-wrap: wrap; gap: 10px; align-items: center; margin-bottom: 14px; }
            .hab-search { flex: 1 1 280px; position: relative; }
            .hab-search input { padding-left: 38px; border-radius: 999px; }
            .hab-search svg { left: 14px; opacity: .45; position: absolute; top: 50%; transform: translateY(-50%); }
            .hab-count { color: var(--text-muted); font-size: .85rem; font-weight: 600; }

            .hab-table { margin: 0; }
            .hab-table th { color: var(--text-muted); font-size: .75rem; letter-spacing: .04em; text-transform: uppercase; border-bottom-width: 1px; }
            .hab-table td { vertical-align: middle; }
            .hab-table tr { transition: background .3s, opacity .3s; }
            .hab-table tr.is-new { animation: rowNew 2.4s ease-out; }
            .hab-table tr.removing { opacity: 0; }
            @keyframes rowNew { 0%, 30% { background: var(--success-light); } 100% { background: transparent; } }

            .cedula-copy {
                background: none;
                border: 0;
                border-radius: 6px;
                font-family: ui-monospace, SFMono-Regular, Menlo, monospace;
                font-weight: 700;
                padding: 2px 6px;
            }
            .cedula-copy:hover { background: var(--primary-light); }
            .nombre-cell { cursor: pointer; border-radius: 6px; }
            .nombre-cell:hover { background: #f6f8fc; }
            .nombre-cell .placeholder { color: #b3b8c6; font-style: italic; }
            .nombre-cell .edit-ico { opacity: 0; margin-left: 6px; transition: opacity .15s; }
            .nombre-cell:hover .edit-ico { opacity: .5; }
            .nombre-input { max-width: 320px; }
            .fecha-cell { color: var(--text-muted); font-size: .85rem; white-space: nowrap; }

            .confirm-inline { align-items: center; display: inline-flex; gap: 6px; font-size: .85rem; font-weight: 700; color: #b42318; }

            .hab-empty { color: var(--text-muted); padding: 40px 10px; text-align: center; }
            .hab-empty div { font-size: 2.2rem; margin-bottom: 6px; }
            .skeleton { animation: shimmer 1.2s infinite linear; background: linear-gradient(90deg, #eef1f6 25%, #f7f9fc 50%, #eef1f6 75%); background-size: 200% 100%; border-radius: 6px; height: 14px; }
            @keyframes shimmer { to { background-position: -200% 0; } }

            .hab-pagination { align-items: center; display: flex; gap: 10px; justify-content: center; margin-top: 16px; }

            /* ---------- Avisos ---------- */
            .toast-stack { bottom: 20px; display: flex; flex-direction: column; gap: 10px; position: fixed; right: 20px; z-index: 2000; }
            .hab-toast {
                animation: toastIn .25s ease-out;
                background: #1f2333;
                border-left: 5px solid var(--success);
                border-radius: 12px;
                box-shadow: 0 12px 30px rgba(0, 0, 0, .25);
                color: #fff;
                font-size: .92rem;
                font-weight: 600;
                max-width: 380px;
                padding: 12px 16px;
            }
            .hab-toast.error { border-left-color: var(--danger); }
            .hab-toast.warn { border-left-color: #f5a524; }
            .hab-toast.leaving { animation: toastOut .3s forwards; }
            @keyframes toastIn { from { opacity: 0; transform: translateY(16px); } to { opacity: 1; transform: none; } }
            @keyframes toastOut { to { opacity: 0; transform: translateX(40px); } }

            @media (max-width: 576px) {
                .hab-stat { width: 100%; }
                .hab-buttons { width: 100%; }
                .hab-buttons .btn { flex: 1; }
                .hide-sm { display: none; }
            }
        </style>
    @endslot

    <div class="hab-page" id="habApp" data-tipo="{{ $tipo }}">

        <div class="hab-hero">
            <div>
                <h1>{{ $titulo }}</h1>
                <p>{{ $descripcion }}</p>
            </div>
            <div class="hab-stat">
                <span class="hab-stat-num" id="statTotal">–</span>
                <span class="hab-stat-label">cédulas habilitadas</span>
            </div>
        </div>

        <!-- Agregar -->
        <div class="hab-card">
            <div class="hab-card-title">Agregar cédulas</div>
            <div class="hab-card-hint">
                Escribe una cédula y presiona <kbd>Enter</kbd>. Puedes añadir el nombre después de la cédula
                (<em>1234567890 Ana Pérez</em>) o pegar varias filas copiadas de Excel.
            </div>

            <div class="chip-box" id="chipBox">
                <input type="text" id="chipInput" autocomplete="off"
                       placeholder="Escribe o pega cédulas aquí…" aria-label="Cédulas a habilitar">
            </div>

            <div class="hab-actions">
                <div class="hab-summary" id="chipSummary">
                    <span class="hab-pill none">Aún no has agregado cédulas</span>
                </div>
                <div class="hab-buttons">
                    <button type="button" class="btn btn-outline-secondary" id="btnLimpiar" disabled>Limpiar</button>
                    <button type="button" class="btn btn-primary btn-habilitar" id="btnHabilitar" disabled>Habilitar</button>
                </div>
            </div>
        </div>

        <!-- Lista -->
        <div class="hab-card">
            <div class="hab-toolbar">
                <div class="hab-search">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                        <circle cx="11" cy="11" r="7"></circle>
                        <line x1="21" y1="21" x2="16.5" y2="16.5"></line>
                    </svg>
                    <input type="search" class="form-control" id="searchInput"
                           placeholder="Buscar por cédula, nombre o quién la agregó">
                </div>
                <span class="hab-count" id="listCount"></span>
            </div>

            <div class="table-responsive">
                <table class="table table-hover hab-table">
                    <thead>
                    <tr>
                        <th>Cédula</th>
                        <th>Nombre</th>
                        <th class="hide-sm">Agregado por</th>
                        <th class="hide-sm">Fecha</th>
                        <th class="text-end"></th>
                    </tr>
                    </thead>
                    <tbody id="listBody"></tbody>
                </table>
            </div>

            <div class="hab-pagination" id="pagination"></div>
        </div>
    </div>

    <div class="toast-stack" id="toastStack"></div>

    @slot('scripts')
        <script>
        (() => {
            const API  = '/api/graduados-habilitados.php';
            const app  = document.getElementById('habApp');
            const TIPO = app.dataset.tipo;

            const $ = (id) => document.getElementById(id);
            const chipBox = $('chipBox'), chipInput = $('chipInput');
            const btnHabilitar = $('btnHabilitar'), btnLimpiar = $('btnLimpiar');

            /* ---------- utilidades ---------- */
            function el(tag, props = {}, ...children) {
                const node = document.createElement(tag);
                for (const [k, v] of Object.entries(props)) {
                    if (k === 'class') node.className = v;
                    else if (k === 'dataset') Object.assign(node.dataset, v);
                    else if (k.startsWith('on')) node.addEventListener(k.slice(2), v);
                    else if (v !== null && v !== undefined && v !== false) node.setAttribute(k, v);
                }
                for (const c of children.flat()) {
                    if (c !== null && c !== undefined && c !== false) node.append(c instanceof Node ? c : String(c));
                }
                return node;
            }

            async function api(method, body, query = '') {
                const res = await fetch(API + query, {
                    method,
                    headers: body ? { 'Content-Type': 'application/json' } : {},
                    body: body ? JSON.stringify({ tipo: TIPO, ...body }) : undefined,
                    credentials: 'same-origin',
                });
                let data = {};
                try { data = await res.json(); } catch (e) {}
                if (res.status === 401) { location.href = '/login.php'; throw new Error('Sesión expirada'); }
                if (!res.ok || data.success === false) throw new Error(data.message || 'No se pudo completar la acción.');
                return data;
            }

            function toast(msg, type = 'ok') {
                const t = el('div', { class: 'hab-toast ' + type, role: 'status' }, msg);
                $('toastStack').append(t);
                setTimeout(() => { t.classList.add('leaving'); setTimeout(() => t.remove(), 300); }, 3800);
            }

            let statActual = 0;
            function setTotal(n) {
                const desde = statActual, hasta = Number(n) || 0, inicio = performance.now();
                statActual = hasta;
                const paso = (now) => {
                    const p = Math.min((now - inicio) / 500, 1);
                    $('statTotal').textContent = Math.round(desde + (hasta - desde) * (1 - Math.pow(1 - p, 3))).toLocaleString('es-CO');
                    if (p < 1) requestAnimationFrame(paso);
                };
                requestAnimationFrame(paso);
            }

            function hace(fecha) {
                const d = new Date(String(fecha).replace(' ', 'T'));
                if (isNaN(d)) return fecha;
                const s = (Date.now() - d.getTime()) / 1000;
                if (s < 60) return 'hace un momento';
                if (s < 3600) return 'hace ' + Math.floor(s / 60) + ' min';
                if (s < 86400) return 'hace ' + Math.floor(s / 3600) + ' h';
                if (s < 86400 * 7) return 'hace ' + Math.floor(s / 86400) + ' d';
                return d.toLocaleDateString('es-CO', { day: '2-digit', month: 'short', year: 'numeric' });
            }

            /* ==========================================================
             * CHIPS: cédulas por agregar
             * ========================================================== */
            // estado: 'ok' | 'invalida' | 'existe' | 'revisando'
            let chips = [];

            const soloDigitos = (s) => String(s).replace(/[\s.\-]/g, '');
            const esNumero = (s) => /^\d+$/.test(soloDigitos(s)) && soloDigitos(s) !== '';

            /** Convierte texto libre (escrito o pegado desde Excel) en [{cedula, nombre}]. */
            function parsear(texto) {
                const out = [];
                for (const linea of String(texto).split(/\r?\n/)) {
                    const l = linea.trim();
                    if (!l) continue;

                    const celdas = l.split(/[\t,;]+/).map((c) => c.trim()).filter(Boolean);
                    if (celdas.length > 1) {
                        let cedula = '', nombre = '';
                        for (const c of celdas) {
                            if (!cedula && esNumero(c)) cedula = soloDigitos(c);
                            else if (!nombre) nombre = c;
                        }
                        out.push({ cedula: cedula || soloDigitos(celdas[0]), nombre });
                        continue;
                    }

                    // Varias cédulas en una línea separadas por espacios: "1234567 7654321"
                    const tokens = l.split(/\s+/);
                    if (tokens.length > 1 && tokens.every((t) => /^\d[\d.\-]{5,}$/.test(t))) {
                        tokens.forEach((t) => out.push({ cedula: soloDigitos(t), nombre: '' }));
                        continue;
                    }

                    // "1234567890 Ana Pérez"
                    const m = l.match(/^([\d.\-\s]*\d)\s*(.*)$/);
                    if (m) out.push({ cedula: soloDigitos(m[1]), nombre: m[2].trim() });
                    else out.push({ cedula: l, nombre: '' });
                }
                return out;
            }

            function agregarChips(items) {
                let nuevos = 0;
                for (const it of items) {
                    const existente = chips.find((c) => c.cedula === it.cedula);
                    if (existente) {
                        if (it.nombre && !existente.nombre) existente.nombre = it.nombre;
                        existente.flash = true;
                        continue;
                    }
                    const valida = /^\d{6,15}$/.test(it.cedula);
                    chips.push({ cedula: it.cedula, nombre: it.nombre || '', estado: valida ? 'revisando' : 'invalida' });
                    nuevos++;
                }
                renderChips();
                if (nuevos) programarVerificacion();
            }

            function quitarChip(cedula, nodo) {
                nodo.classList.add('leaving');
                setTimeout(() => { chips = chips.filter((c) => c.cedula !== cedula); renderChips(); }, 220);
            }

            function renderChips() {
                chipBox.querySelectorAll('.chip').forEach((n) => n.remove());

                for (const c of chips) {
                    const clase = { invalida: 'is-invalid', existe: 'is-existe', revisando: 'is-checking' }[c.estado] || '';
                    const tag = c.estado === 'invalida' ? el('span', { class: 'chip-tag' }, 'inválida')
                        : c.estado === 'existe' ? el('span', { class: 'chip-tag' }, 'ya habilitada') : null;
                    const titulo = c.estado === 'invalida' ? 'La cédula debe tener entre 6 y 15 dígitos' : (c.nombre || c.cedula);

                    const nodo = el('span', { class: 'chip ' + clase, title: titulo },
                        c.cedula || '(vacía)',
                        c.nombre ? el('small', {}, c.nombre) : null,
                        tag,
                        el('button', { type: 'button', 'aria-label': 'Quitar ' + c.cedula,
                            onclick: (e) => { e.stopPropagation(); quitarChip(c.cedula, nodo); } }, '×'));
                    if (c.flash) { nodo.classList.add('flash'); c.flash = false; }
                    chipBox.insertBefore(nodo, chipInput);
                }
                renderResumen();
            }

            function renderResumen() {
                const ok = chips.filter((c) => c.estado === 'ok' || c.estado === 'revisando').length;
                const existe = chips.filter((c) => c.estado === 'existe').length;
                const malas = chips.filter((c) => c.estado === 'invalida').length;

                const s = $('chipSummary');
                s.replaceChildren();
                if (!chips.length) s.append(el('span', { class: 'hab-pill none' }, 'Aún no has agregado cédulas'));
                if (ok) s.append(el('span', { class: 'hab-pill ok' }, ok + ' lista' + (ok > 1 ? 's' : '') + ' para habilitar'));
                if (existe) s.append(el('span', { class: 'hab-pill warn' }, existe + ' ya habilitada' + (existe > 1 ? 's' : '')));
                if (malas) s.append(el('span', { class: 'hab-pill bad' }, malas + ' inválida' + (malas > 1 ? 's' : '')));

                btnHabilitar.disabled = ok === 0;
                btnHabilitar.textContent = ok ? 'Habilitar ' + ok + (ok > 1 ? ' cédulas' : ' cédula') : 'Habilitar';
                btnLimpiar.disabled = chips.length === 0;
            }

            // Consulta en el servidor cuáles cédulas ya están habilitadas.
            let timerVerificar = null;
            function programarVerificacion() {
                clearTimeout(timerVerificar);
                timerVerificar = setTimeout(async () => {
                    const pendientes = chips.filter((c) => c.estado === 'revisando').map((c) => c.cedula);
                    if (!pendientes.length) return;
                    try {
                        const { existentes } = await api('POST', { action: 'check', cedulas: pendientes });
                        const set = new Set(existentes);
                        chips.forEach((c) => { if (c.estado === 'revisando') c.estado = set.has(c.cedula) ? 'existe' : 'ok'; });
                    } catch (e) {
                        chips.forEach((c) => { if (c.estado === 'revisando') c.estado = 'ok'; });
                    }
                    renderChips();
                }, 350);
            }

            function confirmarEntrada() {
                const v = chipInput.value.trim();
                if (!v) return;
                agregarChips(parsear(v));
                chipInput.value = '';
            }

            chipBox.addEventListener('click', () => chipInput.focus());
            chipInput.addEventListener('focus', () => chipBox.classList.add('focused'));
            chipInput.addEventListener('blur', () => { chipBox.classList.remove('focused'); confirmarEntrada(); });

            chipInput.addEventListener('keydown', (e) => {
                if (e.key === 'Enter' || e.key === 'Tab' && chipInput.value.trim()) {
                    e.preventDefault();
                    confirmarEntrada();
                } else if (e.key === ',' || e.key === ';') {
                    e.preventDefault();
                    confirmarEntrada();
                } else if (e.key === 'Backspace' && !chipInput.value && chips.length) {
                    const ultimo = chips[chips.length - 1];
                    chips.pop();
                    renderChips();
                    chipInput.value = ultimo.cedula + (ultimo.nombre ? ' ' + ultimo.nombre : '');
                    e.preventDefault();
                } else if ((e.ctrlKey || e.metaKey) && e.key === 'Enter') {
                    btnHabilitar.click();
                }
            });

            chipInput.addEventListener('paste', (e) => {
                const texto = (e.clipboardData || window.clipboardData).getData('text');
                if (/[\r\n\t]/.test(texto) || texto.split(/[,;]/).length > 1) {
                    e.preventDefault();
                    const items = parsear(texto.replace(/[,;](?=\s*\d{6,})/g, '\n'));
                    agregarChips(items);
                    toast(items.length + ' fila' + (items.length > 1 ? 's' : '') + ' pegada' + (items.length > 1 ? 's' : ''), 'ok');
                }
            });

            // Arrastrar un archivo .txt/.csv sobre la caja
            ['dragenter', 'dragover'].forEach((ev) => chipBox.addEventListener(ev, (e) => { e.preventDefault(); chipBox.classList.add('dragover'); }));
            ['dragleave', 'drop'].forEach((ev) => chipBox.addEventListener(ev, () => chipBox.classList.remove('dragover')));
            chipBox.addEventListener('drop', async (e) => {
                e.preventDefault();
                const archivo = e.dataTransfer.files[0];
                if (archivo) agregarChips(parsear(await archivo.text()));
                else agregarChips(parsear(e.dataTransfer.getData('text')));
            });

            btnLimpiar.addEventListener('click', () => { chips = []; renderChips(); chipInput.focus(); });

            btnHabilitar.addEventListener('click', async () => {
                const items = chips.filter((c) => c.estado === 'ok' || c.estado === 'revisando')
                    .map(({ cedula, nombre }) => ({ cedula, nombre }));
                if (!items.length) return;

                btnHabilitar.disabled = true;
                btnHabilitar.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Habilitando…';
                try {
                    const data = await api('POST', { action: 'add', items });
                    const agregadas = data.resultados.filter((r) => r.estado === 'agregada').map((r) => r.cedula);
                    const repetidas = data.resultados.filter((r) => r.estado === 'repetida').length;

                    chipBox.querySelectorAll('.chip:not(.is-invalid):not(.is-existe)').forEach((n) => n.classList.add('leaving'));
                    setTimeout(() => {
                        // Quedan solo las que no se pudieron habilitar, para que se corrijan.
                        chips = chips.filter((c) => c.estado === 'invalida');
                        renderChips();
                    }, 230);

                    setTotal(data.total);
                    if (agregadas.length) toast('✓ ' + agregadas.length + (agregadas.length > 1 ? ' cédulas habilitadas' : ' cédula habilitada'));
                    if (repetidas) toast(repetidas + ' ya estaba' + (repetidas > 1 ? 'n' : '') + ' en la lista', 'warn');

                    $('searchInput').value = '';
                    estadoLista.search = '';
                    await cargarLista(1, new Set(agregadas));
                } catch (e) {
                    toast(e.message, 'error');
                    renderResumen();
                }
            });

            /* ==========================================================
             * LISTA de habilitados
             * ========================================================== */
            const estadoLista = { page: 1, search: '' };
            const listBody = $('listBody');

            function skeleton() {
                listBody.replaceChildren(...Array.from({ length: 5 }, () =>
                    el('tr', {}, ...[120, 220, 90, 80, 60].map((w, i) =>
                        el('td', { class: i > 1 && i < 4 ? 'hide-sm' : '' }, el('div', { class: 'skeleton', style: 'width:' + w + 'px' }))))));
            }

            let peticionLista = 0;
            async function cargarLista(page = estadoLista.page, resaltar = new Set()) {
                const id = ++peticionLista;
                if (!listBody.children.length) skeleton();
                try {
                    const q = '?tipo=' + encodeURIComponent(TIPO) + '&page=' + page + '&search=' + encodeURIComponent(estadoLista.search);
                    const data = await api('GET', null, q);
                    if (id !== peticionLista) return; // llegó una respuesta más nueva
                    estadoLista.page = data.page;
                    setTotal(data.total);
                    renderLista(data, resaltar);
                } catch (e) {
                    if (id === peticionLista) {
                        listBody.replaceChildren(el('tr', {}, el('td', { colspan: 5, class: 'hab-empty' }, el('div', {}, '⚠️'), e.message)));
                    }
                }
            }

            function renderLista(data, resaltar) {
                $('listCount').textContent = estadoLista.search
                    ? data.filtrados + ' resultado' + (data.filtrados === 1 ? '' : 's')
                    : '';

                if (!data.registros.length) {
                    listBody.replaceChildren(el('tr', {}, el('td', { colspan: 5, class: 'hab-empty' },
                        el('div', {}, estadoLista.search ? '🔍' : '📋'),
                        estadoLista.search ? 'Ninguna cédula coincide con “' + estadoLista.search + '”.'
                                           : 'Todavía no hay cédulas habilitadas. Agrega la primera arriba.')));
                } else {
                    listBody.replaceChildren(...data.registros.map((r) => filaRegistro(r, resaltar.has(r.cedula))));
                }
                renderPaginacion(data);
            }

            function filaRegistro(r, nueva) {
                const tr = el('tr', { class: nueva ? 'is-new' : '' });

                const btnCedula = el('button', { type: 'button', class: 'cedula-copy', title: 'Copiar cédula',
                    onclick: async () => {
                        try { await navigator.clipboard.writeText(r.cedula); toast('Cédula ' + r.cedula + ' copiada'); } catch (e) {}
                    } }, r.cedula);

                const tdNombre = el('td', { class: 'nombre-cell', title: 'Clic para editar el nombre' });
                const pintarNombre = () => tdNombre.replaceChildren(
                    r.nombre ? r.nombre : el('span', { class: 'placeholder' }, 'Sin nombre'),
                    el('span', { class: 'edit-ico' }, '✎'));
                pintarNombre();
                tdNombre.addEventListener('click', () => {
                    if (tdNombre.querySelector('input')) return;
                    const input = el('input', { class: 'form-control form-control-sm nombre-input', value: r.nombre || '',
                        maxlength: 255, placeholder: 'Nombre completo' });
                    let terminado = false;
                    const guardar = async (confirmar) => {
                        if (terminado) return;
                        terminado = true;
                        const nuevo = input.value.trim();
                        if (!confirmar || nuevo === (r.nombre || '')) { pintarNombre(); return; }
                        input.disabled = true;
                        try {
                            await api('POST', { action: 'rename', id: r.id, nombre: nuevo });
                            r.nombre = nuevo;
                            toast('Nombre actualizado');
                        } catch (e) { toast(e.message, 'error'); }
                        pintarNombre();
                    };
                    input.addEventListener('keydown', (e) => {
                        if (e.key === 'Enter') guardar(true);
                        if (e.key === 'Escape') guardar(false);
                    });
                    input.addEventListener('blur', () => guardar(true));
                    tdNombre.replaceChildren(input);
                    input.focus();
                    input.select();
                });

                const tdAcciones = el('td', { class: 'text-end' });
                const pintarAcciones = () => tdAcciones.replaceChildren(
                    el('button', { type: 'button', class: 'btn btn-sm btn-outline-danger', onclick: pedirConfirmacion }, 'Quitar'));
                function pedirConfirmacion() {
                    tdAcciones.replaceChildren(el('span', { class: 'confirm-inline' }, '¿Quitar?',
                        el('button', { type: 'button', class: 'btn btn-sm btn-danger', onclick: eliminar }, 'Sí'),
                        el('button', { type: 'button', class: 'btn btn-sm btn-light', onclick: pintarAcciones }, 'No')));
                    clearTimeout(tr._t);
                    tr._t = setTimeout(() => { if (tr.isConnected && tdAcciones.querySelector('.confirm-inline')) pintarAcciones(); }, 5000);
                }
                async function eliminar() {
                    tdAcciones.replaceChildren(el('span', { class: 'spinner-border spinner-border-sm text-danger' }));
                    try {
                        const data = await api('POST', { action: 'delete', id: r.id });
                        tr.classList.add('removing');
                        setTotal(data.total);
                        toast('Cédula ' + r.cedula + ' retirada de la lista', 'warn');
                        setTimeout(() => cargarLista(), 300);
                    } catch (e) {
                        toast(e.message, 'error');
                        pintarAcciones();
                    }
                }
                pintarAcciones();

                tr.append(
                    el('td', {}, btnCedula),
                    tdNombre,
                    el('td', { class: 'hide-sm' }, r.agregado_por || '—'),
                    el('td', { class: 'fecha-cell hide-sm', title: r.created_at }, hace(r.created_at)),
                    tdAcciones);
                return tr;
            }

            function renderPaginacion({ page, totalPages }) {
                const p = $('pagination');
                p.replaceChildren();
                if (totalPages <= 1) return;
                p.append(
                    el('button', { class: 'btn btn-sm btn-outline-primary', disabled: page <= 1, onclick: () => cargarLista(page - 1) }, '← Anterior'),
                    el('span', { class: 'hab-count' }, 'Página ' + page + ' de ' + totalPages),
                    el('button', { class: 'btn btn-sm btn-outline-primary', disabled: page >= totalPages, onclick: () => cargarLista(page + 1) }, 'Siguiente →'));
            }

            let timerBuscar = null;
            $('searchInput').addEventListener('input', (e) => {
                clearTimeout(timerBuscar);
                timerBuscar = setTimeout(() => {
                    estadoLista.search = e.target.value.trim();
                    cargarLista(1);
                }, 300);
            });

            cargarLista(1);
            chipInput.focus();
        })();
        </script>
    @endslot

@endcomponent
