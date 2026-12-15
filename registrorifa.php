<?php
// Registro público para participar en la rifa del Encuentro de Graduados.
$ip = trim(explode(',', $_SERVER['HTTP_X_FORWARDED_FOR'] ?? $_SERVER['REMOTE_ADDR'] ?? '')[0]);
$userAgent = $_SERVER['HTTP_USER_AGENT'] ?? '';
$logDir = __DIR__ . '/logs';
if (!is_dir($logDir)) mkdir($logDir, 0777, true);
file_put_contents($logDir . '/registrorifa_accesos.log', '[' . date('Y-m-d H:i:s') . "] ip={$ip} ua=\"{$userAgent}\"" . PHP_EOL, FILE_APPEND);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro a la rifa - Universidad de Ibagué</title>
    <link rel="icon" type="image/svg+xml" href="/images/favicon.svg">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #1A3A6B;
            --primary-dark: #0F2747;
            --primary-light: #E8EEF7;
            --success: #16a672;
            --danger: #ef4444;
            --danger-light: #fef2f2;
            --text: #1f2333;
            --text-muted: #7c8093;
            --border: #e6e5f1;
            --shadow: 0 20px 45px -20px rgba(26, 58, 107, 0.35);
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            min-height: 100vh;
            font-family: 'Manrope', sans-serif;
            color: var(--text);
            background:
                radial-gradient(circle at 12% 8%, rgba(26, 58, 107, .18), transparent 40%),
                radial-gradient(circle at 88% 92%, rgba(22, 166, 114, .14), transparent 42%),
                #f6f6fb;
        }

        .survey-shell {
            display: flex;
            justify-content: center;
            min-height: 100vh;
            padding: 40px 16px 60px;
        }

        .survey-container { width: 100%; max-width: 680px; }

        .survey-intro { margin-bottom: 28px; text-align: center; }
        .survey-intro h1 { font-size: 1.9rem; font-weight: 800; margin-bottom: 8px; }
        .survey-intro p { color: var(--text-muted); font-size: .95rem; }

        .progress-container { margin-bottom: 22px; }
        .progress-row { display: flex; justify-content: space-between; margin-bottom: 10px; }
        .section-pill {
            background: var(--primary-light);
            border-radius: 999px;
            color: var(--primary-dark);
            font-size: 12.5px;
            font-weight: 700;
            padding: 6px 12px;
        }
        .progress-meta { color: var(--text-muted); font-size: 12.5px; font-weight: 600; }
        .progress-bg { background: #e9e8f5; border-radius: 999px; height: 8px; overflow: hidden; }
        .progress-fill { background: var(--primary); height: 100%; transition: width .3s ease; }

        .survey-card {
            background: #fff;
            border: 1px solid rgba(26, 58, 107, .12);
            border-radius: 26px;
            box-shadow: var(--shadow);
            min-height: 360px;
            padding: 36px 32px 28px;
        }

        .section-title { font-size: 1.35rem; font-weight: 800; margin-bottom: 6px; }
        .section-subtitle { color: var(--text-muted); font-size: .9rem; margin-bottom: 22px; }
        .field { margin-bottom: 22px; }
        label { display: block; font-size: .98rem; font-weight: 700; margin-bottom: 8px; }
        input, select { width: 100%; padding: 13px 15px; border: 2px solid var(--border); border-radius: 14px; font: inherit; }
        input:focus, select:focus { border-color: var(--primary); box-shadow: 0 0 0 4px rgba(26, 58, 107, .18); outline: none; }
        .consent-options { display: grid; gap: 12px; }
        .consent-option { border: 2px solid var(--border); border-radius: 14px; cursor: pointer; padding: 14px 16px; }
        .consent-option:has(input:checked) { background: var(--primary-light); border-color: var(--primary); }
        .consent-option input { margin-right: 8px; width: auto; }
        .nav-row { display: flex; justify-content: space-between; gap: 12px; margin-top: 28px; }
        button { border: 0; border-radius: 13px; cursor: pointer; font: 700 14px inherit; padding: 13px 22px; }
        .btn-primary { background: var(--primary); color: #fff; }
        .btn-secondary { background: #eef1f7; color: var(--primary-dark); }
        .hidden { display: none; }
        .hint { color: var(--text-muted); font-size: .82rem; margin-top: 6px; }
        .req { color: var(--danger); }
        .message { border-radius: 12px; margin-bottom: 18px; padding: 14px 16px; }
        .message.error { background: var(--danger-light); color: #b91c1c; }
        .message.success { background: #e4f7f0; color: #087f5b; }
        .summary { background: #f6f8fc; border-radius: 12px; padding: 16px; }
        .summary p { margin-bottom: 8px; }
        .summary p:last-child { margin-bottom: 0; }
        .thankyou-wrap { padding: 30px 0 10px; text-align: center; }
        .thankyou-icon {
            align-items: center;
            background: #e4f7f0;
            border-radius: 50%;
            color: var(--success);
            display: flex;
            font-size: 36px;
            height: 76px;
            justify-content: center;
            margin: 0 auto 18px;
            width: 76px;
        }
        .thankyou-wrap h2 { font-size: 1.5rem; font-weight: 800; margin-bottom: 8px; }
        .thankyou-wrap p { color: var(--text-muted); font-size: .95rem; margin: 0 auto; max-width: 380px; }

        @media (max-width: 560px) {
            .survey-shell { padding: 24px 12px 36px; }
            .survey-card { border-radius: 20px; padding: 28px 18px 22px; }
        }
    </style>
</head>
<body>
    <main class="survey-shell">
        <div class="survey-container">
            <header class="survey-intro">
                <h1>Registro a la rifa</h1>
                <p>Encuentro de Graduados · Universidad de Ibagué. Completa tus datos para participar.</p>
            </header>

            <div id="message" class="message hidden" role="alert"></div>

            <div class="progress-container">
                <div class="progress-row">
                    <span class="section-pill" id="sectionPill">Consentimiento</span>
                    <span class="progress-meta" id="progressMeta">Sección 1 de 2</span>
                </div>
                <div class="progress-bg"><div class="progress-fill" id="progressFill" style="width: 0%"></div></div>
            </div>

            <section class="survey-card">
                <div id="consentSection">
                    <h2 class="section-title">Consentimiento</h2>
                    <p class="section-subtitle">Autoriza el tratamiento de tus datos personales para participar en la rifa.</p>
                    <div class="field">
                        <label>¿Autoriza el tratamiento de sus datos personales?</label>
                        <div class="consent-options">
                            <label class="consent-option"><input type="radio" name="consentimiento" value="Sí"> Sí, autorizo</label>
                            <label class="consent-option"><input type="radio" name="consentimiento" value="No"> No autorizo</label>
                        </div>
                    </div>
                    <div class="nav-row">
                        <span></span>
                        <button type="button" class="btn-primary" id="continueButton">Continuar</button>
                    </div>
                </div>

                <form id="personalSection" class="hidden" novalidate>
                    <h2 class="section-title">Tus datos</h2>
                    <p class="section-subtitle">Todos los campos son obligatorios.</p>
                    <div class="field">
                        <label for="nombre_completo">Nombre completo <span class="req">*</span></label>
                        <input id="nombre_completo" type="text" autocomplete="name" maxlength="200" required>
                    </div>
                    <div class="field">
                        <label for="cedula">Cédula <span class="req">*</span></label>
                        <input id="cedula" type="text" inputmode="numeric" maxlength="15" required>
                    </div>
                    <div class="field">
                        <label for="correo">Correo electrónico <span class="req">*</span></label>
                        <input id="correo" type="email" autocomplete="email" maxlength="150" required>
                    </div>
                    <div class="field">
                        <label for="celular">Celular <span class="req">*</span></label>
                        <input id="celular" type="tel" inputmode="tel" autocomplete="tel" maxlength="15" required>
                    </div>
                    <div class="field">
                        <label>¿Eres egresado o invitado? <span class="req">*</span></label>
                        <div class="consent-options">
                            <label class="consent-option"><input type="radio" name="tipo" value="Egresado"> Egresado</label>
                            <label class="consent-option"><input type="radio" name="tipo" value="Invitado"> Invitado</label>
                        </div>
                    </div>
                    <div class="field hidden" id="programaField">
                        <label for="programa">¿De qué programa eres egresado? <span class="req">*</span></label>
                        <input id="programa" type="text" maxlength="200" placeholder="Ej. Ingeniería de Sistemas">
                    </div>
                    <div class="nav-row">
                        <button type="button" class="btn-secondary" id="backButton">Atrás</button>
                        <button type="submit" class="btn-primary" id="submitButton">Registrarme en la rifa</button>
                    </div>
                </form>

                <div id="successSection" class="hidden">
                    <div class="thankyou-wrap">
                        <div class="thankyou-icon">✓</div>
                        <h2>¡Ya estás en la rifa!</h2>
                        <p>Tu registro quedó guardado correctamente. ¡Mucha suerte!</p>
                    </div>
                </div>
            </section>
        </div>
    </main>

    <script>
        const $ = (id) => document.getElementById(id);
        const message = $('message');

        function showMessage(text, type = 'error') {
            message.textContent = text;
            message.className = `message ${type}`;
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }

        function setStep(step) {
            $('consentSection').classList.toggle('hidden', step !== 'consent');
            $('personalSection').classList.toggle('hidden', step !== 'personal');
            $('successSection').classList.toggle('hidden', step !== 'done');
            const labels = { consent: ['Consentimiento', 'Sección 1 de 2', '0%'],
                             personal: ['Tus datos', 'Sección 2 de 2', '50%'],
                             done: ['Finalizado', 'Registro completado', '100%'] };
            const [pill, meta, width] = labels[step];
            $('sectionPill').textContent = pill;
            $('progressMeta').textContent = meta;
            $('progressFill').style.width = width;
        }

        $('continueButton').addEventListener('click', () => {
            const consent = document.querySelector('input[name="consentimiento"]:checked');
            if (!consent) return showMessage('Selecciona una opción para continuar.');
            if (consent.value === 'No') return showMessage('Para participar en la rifa debes autorizar el tratamiento de tus datos.');
            message.className = 'message hidden';
            setStep('personal');
        });

        $('backButton').addEventListener('click', () => setStep('consent'));

        document.querySelectorAll('input[name="tipo"]').forEach((radio) => {
            radio.addEventListener('change', () => {
                const egresado = radio.value === 'Egresado' && radio.checked;
                $('programaField').classList.toggle('hidden', !egresado);
                if (egresado) $('programa').focus();
            });
        });

        $('cedula').addEventListener('input', (e) => { e.target.value = e.target.value.replace(/\D/g, ''); });
        $('celular').addEventListener('input', (e) => { e.target.value = e.target.value.replace(/[^\d+]/g, ''); });

        $('personalSection').addEventListener('submit', async (event) => {
            event.preventDefault();
            const data = {
                consentimiento: document.querySelector('input[name="consentimiento"]:checked')?.value || '',
                nombre_completo: $('nombre_completo').value.trim(),
                cedula: $('cedula').value.trim(),
                correo: $('correo').value.trim(),
                celular: $('celular').value.trim(),
                tipo: document.querySelector('input[name="tipo"]:checked')?.value || '',
                programa: $('programa').value.trim(),
            };

            if (!data.nombre_completo || !data.cedula || !data.correo || !data.celular) {
                return showMessage('Completa todos los campos.');
            }
            if (data.cedula.length < 5) return showMessage('Revisa el número de cédula.');
            if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(data.correo)) return showMessage('Escribe un correo electrónico válido.');
            if (data.celular.replace('+', '').length < 7) return showMessage('Revisa el número de celular.');
            if (!data.tipo) return showMessage('Indica si eres egresado o invitado.');
            if (data.tipo === 'Egresado' && !data.programa) return showMessage('Escribe el programa del que eres egresado.');
            if (data.tipo !== 'Egresado') data.programa = '';

            const button = $('submitButton');
            button.disabled = true;
            try {
                const response = await fetch('/api/save-registrorifa.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(data),
                    signal: AbortSignal.timeout(20000)
                });
                const result = await response.json();
                if (!response.ok || !result.success) throw new Error(result.message || 'No fue posible guardar el registro.');
                message.className = 'message hidden';
                setStep('done');
            } catch (error) {
                const timedOut = error.name === 'TimeoutError' || error.name === 'AbortError';
                showMessage(timedOut
                    ? 'La conexión está muy lenta y no respondió a tiempo. Verifica tu internet y vuelve a intentar.'
                    : error.message);
                button.disabled = false;
            }
        });
    </script>
</body>
</html>
