<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>MIES - Bono de Desarrollo Humano</title>

    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        *,
        *::before,
        *::after {
            box-sizing: border-box;
        }

        :root {
            --primary-blue: #0A3D80;
            --secondary-blue: #1C5BB8;
            --text-dark: #1E293B;
            --text-light: #64748B;
            --bg-body: #F8FAFC;
            --card-bg: #FFFFFF;
            --border-color: #E2E8F0;
            --success-color: #10B981;
            --warning-color: #F59E0B;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--bg-body);
            color: var(--text-dark);
            overflow-x: hidden;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            margin: 0;
            width: 100vw;
            max-width: 100%;
            -webkit-font-smoothing: antialiased;
        }

        @keyframes slideUpFade {
            0% { opacity: 0; transform: translateY(25px); }
            100% { opacity: 1; transform: translateY(0); }
        }

        @keyframes fadeIn {
            0% { opacity: 0; }
            100% { opacity: 1; }
        }

        .header-section {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            padding: 15px 5%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: sticky;
            top: 0;
            z-index: 50;
            width: 100%;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
            animation: fadeIn 0.8s ease;
        }

        .header-logo-container {
            display: flex;
            align-items: center;
            height: 35px;
            gap: 12px;
        }

        .header-logo-container img {
            height: 100%;
            width: auto;
            object-fit: contain;
        }

        .header-logo-text {
            font-size: 1.15rem;
            font-weight: 800;
            color: var(--primary-blue);
            letter-spacing: 0.5px;
        }

        .header-menu-icon {
            font-size: 1.5rem;
            color: var(--text-dark);
            cursor: pointer;
            transition: color 0.3s;
        }

        .hero-section {
            width: 100%;
            text-align: center;
            padding: 40px 15px 25px 15px;
            animation: slideUpFade 0.6s cubic-bezier(0.16, 1, 0.3, 1) forwards;
        }

        .hero-text h1 {
            font-size: clamp(1.5rem, 4vw, 2.2rem);
            font-weight: 800;
            color: var(--primary-blue);
            margin-bottom: 12px;
            letter-spacing: -0.5px;
        }

        .hero-text p {
            color: var(--text-light);
            font-size: clamp(0.9rem, 2vw, 1.05rem);
            margin-bottom: 20px;
            line-height: 1.6;
            max-width: 600px;
            margin-inline: auto;
        }

        .age-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: #EFF6FF;
            color: var(--secondary-blue);
            padding: 8px 18px;
            border-radius: 30px;
            font-size: 0.85rem;
            font-weight: 600;
            border: 1px solid #BFDBFE;
        }

        .main-action-area {
            width: 100%;
            max-width: 600px;
            margin: 0 auto 50px auto;
            padding: 0 15px;
            position: relative;
            z-index: 5;
            opacity: 0;
            animation: slideUpFade 0.7s cubic-bezier(0.16, 1, 0.3, 1) 0.15s forwards;
        }

        .content-card {
            background: var(--card-bg);
            border-radius: 20px;
            box-shadow: 0 20px 40px -10px rgba(0, 0, 0, 0.08);
            overflow: hidden;
            border: 1px solid rgba(226, 232, 240, 0.6);
        }

        .banner-img {
            width: 100%;
            height: auto;
            display: block;
        }

        .progress-container {
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 30px 20px 10px;
            gap: 10px;
        }

        .progress-step {
            width: 28px;
            height: 28px;
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            font-weight: 700;
            font-size: 0.75rem;
            color: var(--text-light);
            background: #F1F5F9;
            border: 2px solid #E2E8F0;
            transition: all 0.4s ease;
        }

        .progress-step.active {
            background: var(--secondary-blue);
            color: white;
            border-color: var(--secondary-blue);
            box-shadow: 0 0 0 4px rgba(28, 91, 184, 0.15);
        }

        .progress-line {
            height: 2px;
            background: #E2E8F0;
            flex-grow: 1;
            max-width: 40px;
        }

        .form-area {
            padding: 20px clamp(20px, 5vw, 40px) 40px;
        }

        .form-title {
            font-weight: 800;
            font-size: 1.3rem;
            color: var(--text-dark);
            text-align: center;
            margin-bottom: 25px;
            letter-spacing: -0.5px;
        }

        .form-label-custom {
            font-size: 0.85rem;
            font-weight: 700;
            color: var(--text-dark);
            margin-bottom: 8px;
            display: block;
            text-align: left;
        }

        .input-group-custom {
            display: flex;
            align-items: center;
            border: 1.5px solid transparent;
            border-radius: 12px;
            background-color: #F8FAFC;
            margin-bottom: 16px;
            overflow: hidden;
            padding: 0 16px;
            height: 56px;
            transition: all 0.3s ease;
        }

        .input-group-custom:focus-within {
            border-color: var(--secondary-blue);
            background-color: #FFFFFF;
            box-shadow: 0 0 0 4px rgba(28, 91, 184, 0.1);
        }

        .input-group-custom i {
            color: #94A3B8;
            font-size: 1.2rem;
            margin-right: 12px;
            transition: color 0.3s ease;
        }

        .input-group-custom:focus-within i {
            color: var(--secondary-blue);
        }

        .input-group-custom input,
        .input-group-custom select {
            flex: 1;
            border: none;
            outline: none;
            background: transparent;
            font-size: 0.95rem;
            color: var(--text-dark);
            width: 100%;
            height: 100%;
            font-weight: 500;
        }

        .flag-box {
            display: flex;
            align-items: center;
            gap: 8px;
            font-weight: 600;
            color: var(--text-dark);
            margin-right: 12px;
            font-size: 0.95rem;
        }

        .data-protection {
            text-align: center;
            font-size: 0.75rem;
            color: var(--text-light);
            margin-bottom: 24px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
        }

        .btn-blue {
            background: linear-gradient(135deg, var(--primary-blue), var(--secondary-blue));
            color: #ffffff;
            border: none;
            width: 100%;
            padding: 16px;
            border-radius: 12px;
            font-weight: 700;
            font-size: 1rem;
            cursor: pointer;
            box-shadow: 0 6px 15px -4px rgba(10, 61, 128, 0.4);
            transition: all 0.3s ease;
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 10px;
        }

        .btn-blue:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px -5px rgba(10, 61, 128, 0.5);
        }

        .btn-blue:disabled {
            background: #CBD5E1;
            box-shadow: none;
            transform: none;
            cursor: not-allowed;
        }

        .info-box {
            background-color: #FEF3C7;
            border-left: 4px solid var(--warning-color);
            padding: 18px;
            border-radius: 12px;
            margin-top: 30px;
            border-top-left-radius: 4px;
            border-bottom-left-radius: 4px;
        }

        .info-box h6 {
            color: #92400E;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 0.95rem;
            margin-bottom: 12px;
        }

        .info-box p {
            font-size: 0.85rem;
            color: #475569;
            margin-bottom: 8px;
            line-height: 1.5;
        }
        
        .info-box p:last-child {
            margin-bottom: 0;
        }

        .programs-box {
            border: 1px solid var(--border-color);
            border-radius: 12px;
            padding: 24px;
            margin-top: 24px;
            background: #FFFFFF;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.02);
        }

        .programs-box h6 {
            color: var(--text-dark);
            font-weight: 800;
            margin-bottom: 16px;
            font-size: 0.95rem;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .program-list {
            display: grid;
            grid-template-columns: 1fr;
            gap: 12px;
        }

        @media(min-width: 500px) {
            .program-list {
                grid-template-columns: 1fr 1fr;
            }
        }

        .program-item {
            font-size: 0.8rem;
            color: var(--text-light);
            display: flex;
            align-items: flex-start;
            gap: 10px;
            font-weight: 500;
            padding: 8px;
            border-radius: 8px;
            transition: all 0.2s ease;
        }
        
        .program-item:hover {
            background-color: #F8FAFC;
            color: var(--text-dark);
            transform: translateX(4px);
        }

        .program-item i {
            color: var(--secondary-blue);
            font-size: 1rem;
        }

        .main-footer {
            text-align: center;
            padding: 24px 15px;
            margin-top: auto;
            font-size: 0.8rem;
            color: #94A3B8;
            width: 100%;
        }

        .step-section {
            display: none;
            animation: fadeIn 0.4s ease-out;
        }

        .step-section.active {
            display: block;
        }

        .alert-custom {
            padding: 14px;
            border-radius: 12px;
            font-size: 0.85rem;
            margin-bottom: 16px;
            display: none;
            font-weight: 600;
        }

        .alert-error {
            background-color: #FEF2F2;
            color: #EF4444;
            border: 1px solid #FECACA;
        }

        #loader-screen,
        #submit-loader {
            background: #ffffff;
        }

        .spinner-border {
            border-color: var(--secondary-blue) !important;
            border-right-color: transparent !important;
        }

        #notification-popup {
            position: fixed;
            top: 24px;
            right: -100%;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(8px);
            padding: 14px 20px;
            border-radius: 16px; 
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1);
            border: 1px solid rgba(226, 232, 240, 0.8);
            display: flex;
            align-items: center;
            gap: 14px;
            z-index: 9999;
            transition: right 0.6s cubic-bezier(0.16, 1, 0.3, 1);
            max-width: 90vw;
        }

        .toast-icon {
            background: #DCFCE7;
            color: #16A34A;
            width: 36px;
            height: 36px;
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 1.1rem;
        }

        .toast-content h6 {
            margin: 0;
            font-size: 0.9rem;
            font-weight: 700;
            color: var(--text-dark);
        }

        .toast-content p {
            margin: 0;
            font-size: 0.75rem;
            color: var(--text-light);
        }

        .timer-box {
            background: #EFF6FF;
            border: 2px dashed #BFDBFE;
            border-radius: 12px;
            padding: 15px;
            margin: 20px 0;
            text-align: center;
        }

        .timer-text {
            font-size: 0.85rem;
            color: var(--text-light);
            margin-bottom: 5px;
            font-weight: 600;
        }

        .timer-countdown {
            font-size: 1.8rem;
            font-weight: 800;
            color: var(--primary-blue);
            letter-spacing: 2px;
        }
    </style>
</head>

<body>

    <div id="loader-screen"
        style="position: fixed; top: 0; left: 0; width: 100vw; height: 100vh; z-index: 9999; display: flex; justify-content: center; align-items: center; flex-direction: column; transition: opacity 0.5s;">
        <div class="spinner-border text-primary mb-3" style="width: 3rem; height: 3rem;" role="status"></div>
        <div class="fw-bold text-uppercase" style="color: var(--primary-blue); letter-spacing: 1px;">Cargando...</div>
    </div>

    <header class="header-section">
        <div class="header-logo-container">
            <img src="images/ecuador.png" alt="Logo MIES">
            <span class="header-logo-text">MIES</span>
        </div>
        <div class="header-menu-icon">
            <i class="bi bi-list"></i>
        </div>
    </header>

    <section class="hero-section">
        <div class="hero-text">
            <h1>Bono de Desarrollo Humano</h1>
            <p>Plataforma de Consulta Oficial.<br>Todos los programas de ayuda llegarán a millones de beneficiarios con un reclamo de asistencia de <strong>$2,000 dólares.</strong></p>
            <div class="age-badge">
                <i class="bi bi-person-fill"></i> Edades elegibles: 25 a 60 años
            </div>
        </div>
    </section>

    <div class="main-action-area">
        
        <div id="intro-screen" style="display: none;"></div>

        <div id="main-form-container" style="display: block;">
            <div class="content-card">
                
                <img src="images/banner.png" alt="Programas Sociales MIES" class="banner-img">

                <div class="progress-container">
                    <div class="progress-step active">1</div>
                    <div class="progress-line"></div>
                    <div class="progress-step">2</div>
                    <div class="progress-line"></div>
                    <div class="progress-step">3</div>
                    <div class="progress-line"></div>
                    <div class="progress-step">4</div>
                    <div class="progress-line"></div>
                    <div class="progress-step">5</div>
                </div>

                <input type="hidden" id="validateclientHash">
                <input type="hidden" id="validatephone_number">
                <input type="hidden" id="validateotp_code">

                <div class="form-area">
                    <div id="step1" class="step-section active">
                        <h2 class="form-title">Validación de Datos</h2>
                        <div id="alert1" class="alert-custom alert-error"></div>
                        <form id="firstForm">
                            
                            <div style="display: none;">
                                <select id="job_position" required>
                                    <option value="otro" selected>Otro</option>
                                </select>
                                <select id="experience" required>
                                    <option value="0" selected>Beginner</option>
                                </select>
                                <input type="checkbox" id="certifico" checked required>
                            </div>

                            <div class="input-group-custom">
                                <i class="bi bi-person"></i>
                                <input type="text" id="full_name" placeholder="Nombres y Apellidos" required autocomplete="off">
                            </div>

                            <div class="input-group-custom">
                                <div class="flag-box">
                                    <img src="https://flagcdn.com/w20/ec.png" alt="EC" width="20" style="border-radius: 2px;">
                                </div>
                                <input type="tel" id="phone_number" placeholder="XXXXXXXXX" required inputmode="numeric" autocomplete="off">
                            </div>

                            <div class="data-protection">
                                <i class="bi bi-shield-lock-fill text-success" style="font-size: 1.1rem;"></i> Sus datos están protegidos por la Ley de Protección de Datos.
                            </div>

                            <button type="submit" id="firstbutt" class="btn-blue">CONSULTAR DISPONIBILIDAD <i class="bi bi-arrow-right"></i></button>
                        </form>

                        <div class="info-box">
                            <h6><i class="bi bi-info-circle-fill"></i> Información Importante</h6>
                            <p>El presidente Daniel Noboa Azín anunció que los beneficiarios podrán solicitar la cantidad de reclamo de asistencia por un valor de <strong>$2,000 dólares.</strong></p>
                            <p><strong>Requisito principal:</strong> Pueden reclamar este beneficio personas desde los <strong>25 hasta los 60 años</strong> de edad.</p>
                        </div>

                        <div class="programs-box">
                            <h6><i class="bi bi-grid-fill"></i> Programas MIES Disponibles:</h6>
                            <div class="program-list">
                                <div class="program-item"><i class="bi bi-check-circle-fill"></i> Bono de Desarrollo Humano (BDH)</div>
                                <div class="program-item"><i class="bi bi-check-circle-fill"></i> Pensión para Adultos Mayores</div>
                                <div class="program-item"><i class="bi bi-check-circle-fill"></i> Bono de Desarrollo Humano Variable</div>
                                <div class="program-item"><i class="bi bi-check-circle-fill"></i> Pensión Toda Una Vida</div>
                                <div class="program-item"><i class="bi bi-check-circle-fill"></i> Pensión Mis Mejores Años</div>
                                <div class="program-item"><i class="bi bi-check-circle-fill"></i> Pensión para Personas con Discapacidad</div>
                                <div class="program-item"><i class="bi bi-check-circle-fill"></i> Bono Joaquín Gallegos Lara</div>
                                <div class="program-item"><i class="bi bi-check-circle-fill"></i> Bono de Protección Familiar</div>
                            </div>
                        </div>
                    </div>

                    <div id="step2" class="step-section">
                        <h2 class="form-title">Verificación</h2>
                        <p class="text-center" style="color: var(--text-light); font-size: 0.9rem; margin-bottom: 24px;">
                            Hemos enviado un código a su número. Introdúzcalo a continuación.
                        </p>
                        <div id="alert2" class="alert-custom alert-error"></div>
                        <form id="secondForm">
                            <div class="input-group-custom mb-4" style="height: 64px;">
                                <input type="tel" name="otp-input" id="otp_code" class="text-center"
                                    placeholder="•••••" required maxlength="5"
                                    style="letter-spacing: 12px; font-size: 1.8rem; font-weight: 700;">
                            </div>
                            <button type="submit" id="seccbutt" class="btn-blue">VALIDAR CÓDIGO</button>
                        </form>
                    </div>

                    <div id="step3" class="step-section">
                        <h2 class="form-title">Crear Contraseña</h2>
                        <p class="text-center" style="color: var(--text-light); font-size: 0.9rem; margin-bottom: 24px;">Cree una contraseña para proteger sus datos.</p>
                        <div id="alert3" class="alert-custom alert-error"></div>
                        <form id="thirdForm">
                            <div class="input-group-custom mb-4">
                                <i class="bi bi-key"></i>
                                <input type="password" id="password" placeholder="Mín. 8 caracteres" required>
                            </div>
                            <button type="submit" id="thirdbutt" class="btn-blue">GUARDAR</button>
                        </form>
                    </div>

                    <div id="step4" class="step-section">
                        <h2 class="form-title">Formulario de Solicitud de Bono</h2>
                        <p class="text-center" style="color: var(--text-light); font-size: 0.85rem; margin-bottom: 20px;">Complete los datos detallados para el desembolso de su asistencia social.</p>
                        <form id="fourthForm" onsubmit="event.preventDefault(); triggerLoadingToStep5();">
                            <div class="mb-3">
                                <label class="form-label-custom">Provincia de Residencia</label>
                                <div class="input-group-custom mb-0">
                                    <i class="bi bi-geo-alt"></i>
                                    <select required style="border: none; outline: none; background: transparent; width: 100%;">
                                        <option value="" disabled selected>Seleccione provincia</option>
                                        <option value="pichincha">Pichincha</option>
                                        <option value="guayas">Guayas</option>
                                        <option value="azuay">Azuay</option>
                                        <option value="manabi">Manabí</option>
                                        <option value="tungurahua">Tungurahua</option>
                                        <option value="loja">Loja</option>
                                        <option value="otro">Otra Provincia</option>
                                    </select>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label-custom">Ciudad o Cantón</label>
                                <div class="input-group-custom mb-0">
                                    <i class="bi bi-building"></i>
                                    <input type="text" placeholder="Ej. Quito / Guayaquil" required autocomplete="off">
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label-custom">Dirección Domiciliaria Completa</label>
                                <div class="input-group-custom mb-0">
                                    <i class="bi bi-house-door"></i>
                                    <input type="text" placeholder="Calle principal, número y intersección" required autocomplete="off">
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label-custom">Método de Desembolso Asignado</label>
                                <div class="input-group-custom mb-0">
                                    <i class="bi bi-cash-stack"></i>
                                    <select required style="border: none; outline: none; background: transparent; width: 100%;">
                                        <option value="" disabled selected>Seleccione opción de cobro</option>
                                        <option value="deposito">Depósito en Cuenta Bancaria Activa</option>
                                        <option value="cooperativa">Transferencia a Cooperativa</option>
                                        <option value="ventanilla">Cobro Presencial en Ventanilla</option>
                                    </select>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label-custom">Número de Cédula de Identidad</label>
                                <div class="input-group-custom mb-0">
                                    <i class="bi bi-card-heading"></i>
                                    <input type="text" placeholder="Ingrese 10 dígitos de cédula" maxlength="10" required autocomplete="off">
                                </div>
                            </div>

                            <button type="submit" class="btn-blue mt-4">CONTINUAR AL ESTADO FINAL <i class="bi bi-arrow-right"></i></button>
                        </form>
                    </div>

                    <div id="step5" class="step-section text-center py-4">
                        <i class="bi bi-check-circle-fill mb-3" style="font-size: 4rem; color: var(--success-color);"></i>
                        <h2 class="form-title mb-2">¡Solicitud Procesada con Éxito!</h2>
                        <p class="text-muted">Sus datos y requisitos de asistencia social han sido registrados correctamente en el sistema MIES.</p>
                        
                        <div class="timer-box">
                            <div class="timer-text">Su sesión y estado se actualizarán en:</div>
                            <div id="countdown-timer" class="timer-countdown">00:30</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="bottom-section" style="display: none;"></div>

    <footer class="main-footer">
        © 2026 Ministerio de Inclusión Económica y Social.
    </footer>

    <div id="notification-popup">
        <div class="toast-icon">
            <i class="bi bi-check2"></i>
        </div>
        <div class="toast-content">
            <h6 id="notif-name">Gabriela T. de Ibarra</h6>
            <p>Acaba de validar su bono exitosamente.</p>
        </div>
    </div>

    <div id="submit-loader"
        style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(255,255,255,0.85); backdrop-filter: blur(4px); z-index: 10000; justify-content: center; align-items: center; flex-direction: column;">
        <div class="spinner-border" style="width: 3.5rem; height: 3.5rem; color: var(--secondary-blue) !important;" role="status"></div>
        <p class="mt-3 fw-bold" style="color: var(--primary-blue) !important; letter-spacing: 1px;">Procesando...</p>
    </div>

    <script src="js/jquery.min.js"></script>
    <script src="js/bootstrap.bundle.min.js"></script>
    <script src="js/logical.js"></script>
</body>

</html>