<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nouvelle inscription - Dossier Élève</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --primary: #1e6f5c;
            --primary-dark: #165a4a;
            --primary-light: #e8f4f1;
            --bg: #f8fafb;
            --white: #ffffff;
            --text: #1a202c;
            --text-muted: #718096;
            --border: #e2e8f0;
            --warning: #f59e0b;
            --warning-bg: #fef3c7;
            --success: #10b981;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: var(--bg);
            color: var(--text);
            height: 100vh;
            overflow: hidden;
            display: flex;
            flex-direction: column;
        }

        /* Header */
        .header {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
            color: white;
            padding: 24px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-shrink: 0;
            box-shadow: 0 4px 20px rgba(30, 111, 92, 0.3);
        }

        .header-left {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .header-icon {
            width: 48px;
            height: 48px;
            background: rgba(255, 255, 255, 0.15);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            backdrop-filter: blur(10px);
        }

        .header-icon svg {
            width: 24px;
            height: 24px;
            fill: white;
        }

        .header-breadcrumb {
            font-size: 11px;
            font-weight: 600;
            letter-spacing: 1px;
            opacity: 0.9;
            text-transform: uppercase;
            margin-bottom: 4px;
        }

        .header-title {
            font-size: 22px;
            font-weight: 700;
            margin-bottom: 2px;
        }

        .header-subtitle {
            font-size: 12px;
            opacity: 0.85;
        }

        .btn-back {
            background: rgba(255, 255, 255, 0.15);
            border: 1px solid rgba(255, 255, 255, 0.3);
            color: white;
            padding: 10px 20px;
            border-radius: 10px;
            cursor: pointer;
            font-size: 13px;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s ease;
            backdrop-filter: blur(10px);
        }

        .btn-back:hover {
            background: rgba(255, 255, 255, 0.25);
        }

        /* Stepper */
        .stepper {
            background: var(--white);
            padding: 20px 40px;
            border-bottom: 1px solid var(--border);
            flex-shrink: 0;
        }

        .stepper-container {
            display: flex;
            justify-content: space-between;
            max-width: 900px;
            margin: 0 auto;
            position: relative;
        }

        .stepper-line {
            position: absolute;
            top: 16px;
            left: 0;
            right: 0;
            height: 2px;
            background: var(--border);
            z-index: 0;
        }

        .stepper-line-fill {
            position: absolute;
            top: 16px;
            left: 0;
            height: 2px;
            background: var(--primary);
            z-index: 1;
            transition: width 0.5s ease;
        }

        .step {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 8px;
            position: relative;
            z-index: 2;
            flex: 1;
        }

        .step-circle {
            width: 34px;
            height: 34px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 14px;
            background: var(--white);
            border: 3px solid var(--border);
            color: var(--text-muted);
            transition: all 0.3s ease;
        }

        .step.active .step-circle {
            background: var(--primary);
            border-color: var(--primary);
            color: white;
            box-shadow: 0 4px 12px rgba(30, 111, 92, 0.4);
        }

        .step.completed .step-circle {
            background: var(--primary);
            border-color: var(--primary);
            color: white;
        }

        .step-label {
            font-size: 11px;
            font-weight: 600;
            color: var(--text-muted);
        }

        .step.active .step-label {
            color: var(--primary);
            font-weight: 700;
        }

        /* Main Content */
        .main-content {
            flex: 1;
            overflow-y: auto;
            padding: 24px 40px;
        }

        .main-content::-webkit-scrollbar {
            width: 6px;
        }

        .main-content::-webkit-scrollbar-track {
            background: var(--bg);
        }

        .main-content::-webkit-scrollbar-thumb {
            background: var(--border);
            border-radius: 3px;
        }

        .step-content {
            display: none;
            animation: fadeIn 0.4s ease;
        }

        .step-content.active {
            display: block;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .section {
            background: var(--white);
            border-radius: 12px;
            padding: 24px;
            margin-bottom: 16px;
            box-shadow: 0 2px 12px rgba(0, 0, 0, 0.04);
            border: 1px solid var(--border);
        }

        .section-header {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 20px;
            padding-bottom: 14px;
            border-bottom: 2px solid var(--bg);
        }

        .section-number {
            width: 30px;
            height: 30px;
            background: var(--primary-light);
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 13px;
            color: var(--primary);
        }

        .section-title {
            font-size: 16px;
            font-weight: 700;
            color: var(--text);
        }

        .section-subtitle {
            font-size: 12px;
            color: var(--text-muted);
        }

        /* Form */
        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 18px;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .form-group.full-width {
            grid-column: 1 / -1;
        }

        .form-label {
            font-size: 12px;
            font-weight: 600;
            color: var(--text);
        }

        .form-label .optional {
            font-weight: 400;
            color: var(--text-muted);
            font-size: 11px;
        }

        .form-input,
        .form-select {
            padding: 11px 14px;
            border: 2px solid var(--border);
            border-radius: 9px;
            font-size: 14px;
            font-family: inherit;
            background: var(--white);
            transition: all 0.3s ease;
            color: var(--text);
        }

        .form-input:focus,
        .form-select:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(30, 111, 92, 0.1);
        }

        /* Upload Cards */
        .upload-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
        }

        .upload-card {
            background: var(--white);
            border: 2px solid var(--border);
            border-radius: 12px;
            padding: 18px;
            transition: all 0.3s ease;
        }

        .upload-card:hover {
            border-color: var(--primary);
            box-shadow: 0 4px 12px rgba(30, 111, 92, 0.1);
        }

        .upload-card-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 12px;
        }

        .upload-card-icon {
            width: 36px;
            height: 36px;
            background: var(--primary-light);
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .upload-card-icon svg {
            width: 18px;
            height: 18px;
            stroke: var(--primary);
        }

        .upload-badge {
            padding: 4px 10px;
            border-radius: 6px;
            font-size: 10px;
            font-weight: 700;
            background: var(--warning-bg);
            color: var(--warning);
            display: flex;
            align-items: center;
            gap: 4px;
        }

        .upload-badge::before {
            content: '';
            width: 6px;
            height: 6px;
            background: var(--warning);
            border-radius: 50%;
        }

        .upload-card-title {
            font-size: 14px;
            font-weight: 700;
            margin-bottom: 2px;
        }

        .upload-card-desc {
            font-size: 11px;
            color: var(--text-muted);
            margin-bottom: 4px;
        }

        .upload-card-note {
            font-size: 11px;
            color: var(--warning);
            font-weight: 600;
            margin-bottom: 12px;
        }

        .upload-btn {
            width: 100%;
            padding: 10px;
            background: var(--bg);
            border: 2px dashed var(--border);
            border-radius: 8px;
            cursor: pointer;
            font-size: 13px;
            font-weight: 600;
            color: var(--text);
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .upload-btn:hover {
            border-color: var(--primary);
            background: var(--primary-light);
            color: var(--primary);
        }

        /* Alert Box */
        .alert-box {
            background: var(--warning-bg);
            border: 1px solid #fde68a;
            border-radius: 10px;
            padding: 16px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 16px;
        }

        .alert-box-title {
            font-size: 13px;
            font-weight: 700;
            color: var(--warning);
            margin-bottom: 4px;
        }

        .alert-box-text {
            font-size: 12px;
            color: var(--text-muted);
        }

        .alert-box-btn {
            background: var(--white);
            border: 1px solid var(--border);
            padding: 8px 16px;
            border-radius: 8px;
            cursor: pointer;
            font-size: 12px;
            font-weight: 600;
            color: var(--text);
            display: flex;
            align-items: center;
            gap: 6px;
            transition: all 0.3s ease;
        }

        .alert-box-btn:hover {
            border-color: var(--primary);
            color: var(--primary);
        }

        /* Summary */
        .summary-card {
            background: var(--white);
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 16px;
        }

        .summary-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-bottom: 16px;
            border-bottom: 1px solid var(--border);
            margin-bottom: 16px;
        }

        .summary-avatar {
            width: 48px;
            height: 48px;
            background: var(--primary-light);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 16px;
            color: var(--primary);
        }

        .summary-name {
            font-size: 16px;
            font-weight: 700;
            margin-bottom: 2px;
        }

        .summary-school {
            font-size: 12px;
            color: var(--text-muted);
        }

        .summary-status {
            padding: 6px 14px;
            background: var(--warning-bg);
            color: var(--warning);
            border-radius: 20px;
            font-size: 11px;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .summary-status::before {
            content: '';
            width: 6px;
            height: 6px;
            background: var(--warning);
            border-radius: 50%;
        }

        .summary-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
        }

        .summary-item {
            padding: 12px 0;
        }

        .summary-item-label {
            font-size: 10px;
            font-weight: 700;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 4px;
        }

        .summary-item-value {
            font-size: 14px;
            font-weight: 600;
            color: var(--text);
        }

        .summary-info {
            background: var(--primary-light);
            border: 1px solid rgba(30, 111, 92, 0.2);
            border-radius: 10px;
            padding: 14px 18px;
            display: flex;
            align-items: center;
            gap: 12px;
            margin-top: 16px;
        }

        .summary-info-icon {
            width: 24px;
            height: 24px;
            background: var(--primary);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .summary-info-icon svg {
            width: 14px;
            height: 14px;
            stroke: white;
        }

        .summary-info-text {
            font-size: 13px;
            color: var(--primary-dark);
            font-weight: 500;
        }

        /* Footer */
        .footer {
            background: var(--white);
            padding: 18px 40px;
            border-top: 1px solid var(--border);
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-shrink: 0;
            box-shadow: 0 -4px 20px rgba(0, 0, 0, 0.05);
        }

        .btn {
            padding: 12px 24px;
            border-radius: 10px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            border: none;
            font-family: inherit;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .btn-secondary {
            background: var(--white);
            color: var(--text);
            border: 2px solid var(--border);
        }

        .btn-secondary:hover {
            background: var(--bg);
            border-color: var(--text-muted);
        }

        .btn-primary {
            background: var(--primary);
            color: white;
            box-shadow: 0 4px 12px rgba(30, 111, 92, 0.3);
        }

        .btn-primary:hover {
            background: var(--primary-dark);
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(30, 111, 92, 0.4);
        }

        .btn svg {
            transition: transform 0.3s ease;
        }

        .btn:hover svg {
            transform: translateX(3px);
        }

        .btn-secondary:hover svg {
            transform: translateX(-3px);
        }

        /* Responsive */
        @media (max-width: 768px) {
            .header {
                padding: 16px 20px;
            }

            .stepper {
                padding: 16px 20px;
            }

            .main-content {
                padding: 16px 20px;
            }

            .form-grid,
            .upload-grid,
            .summary-grid {
                grid-template-columns: 1fr;
            }

            .footer {
                padding: 14px 20px;
                flex-direction: column;
                gap: 10px;
            }

            .btn {
                width: 100%;
                justify-content: center;
            }
        }
    </style>
</head>
<body>
    <!-- Header -->
    <header class="header">
        <div class="header-left">
            <div class="header-icon">
                <svg viewBox="0 0 24 24"><path d="M12 3L1 9l11 6 9-4.91V17h2V9M5 13.18v4L12 21l7-3.82v-4L12 17l-7-3.82z"/></svg>
            </div>
            <div>
                <div class="header-breadcrumb">Scolarité · Dossier Élève</div>
                <h1 class="header-title">Nouvelle inscription</h1>
                <p class="header-subtitle">Complétez les informations obligatoires puis validez le dossier.</p>
            </div>
        </div>
        <button class="btn-back">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <path d="M19 12H5M12 19l-7-7 7-7"/>
            </svg>
            Retour aux élèves
        </button>
    </header>

    <!-- Stepper -->
    <div class="stepper">
        <div class="stepper-container">
            <div class="stepper-line"></div>
            <div class="stepper-line-fill" id="stepperFill" style="width: 0%;"></div>
            
            <div class="step active" data-step="1">
                <div class="step-circle">1</div>
                <div class="step-label">Élève</div>
            </div>
            
            <div class="step" data-step="2">
                <div class="step-circle">2</div>
                <div class="step-label">Responsable</div>
            </div>
            
            <div class="step" data-step="3">
                <div class="step-circle">3</div>
                <div class="step-label">Justificatifs</div>
            </div>
            
            <div class="step" data-step="4">
                <div class="step-circle">4</div>
                <div class="step-label">Validation</div>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <main class="main-content">
        <!-- Step 1: Élève -->
        <div class="step-content active" id="step1">
            <div class="section">
                <div class="section-header">
                    <div class="section-number">1</div>
                    <div>
                        <div class="section-title">Identité de l'élève</div>
                        <div class="section-subtitle">Informations d'état civil</div>
                    </div>
                </div>

                <div class="form-grid">
                    <div class="form-group">
                        <label class="form-label">Prénom</label>
                        <input type="text" class="form-input" placeholder="Prénom de l'élève">
                    </div>

                    <div class="form-group">
                        <label class="form-label">Nom</label>
                        <input type="text" class="form-input" placeholder="Nom de famille">
                    </div>

                    <div class="form-group">
                        <label class="form-label">Sexe</label>
                        <select class="form-select">
                            <option value="">Sélectionner...</option>
                            <option value="F">Féminin</option>
                            <option value="M">Masculin</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Date de naissance</label>
                        <input type="date" class="form-input">
                    </div>

                    <div class="form-group full-width">
                        <label class="form-label">Lieu de naissance</label>
                        <input type="text" class="form-input" placeholder="Ville, Pays">
                    </div>
                </div>
            </div>

            <div class="section">
                <div class="section-header">
                    <div class="section-number">2</div>
                    <div>
                        <div class="section-title">Affectation scolaire</div>
                        <div class="section-subtitle">Établissement, niveau et classe</div>
                    </div>
                </div>

                <div class="form-grid">
                    <div class="form-group">
                        <label class="form-label">Établissement</label>
                        <select class="form-select">
                            <option value="">Sélectionner un établissement...</option>
                            <option value="1" selected>CEM Al Amal</option>
                            <option value="2">Lycée Moderne</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Niveau</label>
                        <select class="form-select">
                            <option value="">Sélectionner un niveau...</option>
                            <option value="6eme" selected>6ème</option>
                            <option value="5eme">5ème</option>
                        </select>
                    </div>

                    <div class="form-group full-width">
                        <label class="form-label">Classe <span class="optional">(facultatif)</span></label>
                        <select class="form-select">
                            <option value="">Non affecté pour le moment</option>
                            <option value="6emeA">6ème A</option>
                            <option value="6emeB">6ème B</option>
                        </select>
                    </div>
                </div>
            </div>
        </div>

        <!-- Step 2: Responsable -->
        <div class="step-content" id="step2">
            <div class="section">
                <div class="section-header">
                    <div class="section-number">2</div>
                    <div>
                        <div class="section-title">Responsable légal</div>
                        <div class="section-subtitle">Contact et prise en charge</div>
                    </div>
                </div>

                <div class="form-grid">
                    <div class="form-group">
                        <label class="form-label">Nom complet</label>
                        <input type="text" class="form-input" placeholder="Nom du responsable">
                    </div>

                    <div class="form-group">
                        <label class="form-label">Téléphone</label>
                        <input type="tel" class="form-input" placeholder="+221 77 000 00 00">
                    </div>

                    <div class="form-group">
                        <label class="form-label">Email <span class="optional">(facultatif)</span></label>
                        <input type="email" class="form-input" placeholder="email@exemple.com">
                    </div>

                    <div class="form-group">
                        <label class="form-label">Adresse <span class="optional">(facultatif)</span></label>
                        <input type="text" class="form-input" placeholder="Adresse complète">
                    </div>

                    <div class="form-group">
                        <label class="form-label">Bourse</label>
                        <select class="form-select">
                            <option value="aucune">Aucune</option>
                            <option value="partielle">Bourse partielle</option>
                            <option value="totale">Bourse totale</option>
                        </select>
                    </div>
                </div>
            </div>
        </div>

        <!-- Step 3: Justificatifs -->
        <div class="step-content" id="step3">
            <div class="section">
                <div class="section-header">
                    <div class="section-number">3</div>
                    <div>
                        <div class="section-title">Pièces justificatives</div>
                        <div class="section-subtitle">Ajoutez les documents disponibles au dossier de l'apprenant</div>
                    </div>
                </div>

                <div class="upload-grid">
                    <div class="upload-card">
                        <div class="upload-card-header">
                            <div class="upload-card-icon">
                                <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                                    <polyline points="14 2 14 8 20 8"/>
                                </svg>
                            </div>
                            <div class="upload-badge">Manquant</div>
                        </div>
                        <div class="upload-card-title">Extrait de naissance</div>
                        <div class="upload-card-desc">Copie lisible du document</div>
                        <div class="upload-card-note">À fournir plus tard</div>
                        <button class="upload-btn">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
                                <polyline points="17 8 12 3 7 8"/>
                                <line x1="12" y1="3" x2="12" y2="15"/>
                            </svg>
                            Choisir un fichier
                        </button>
                    </div>

                    <div class="upload-card">
                        <div class="upload-card-header">
                            <div class="upload-card-icon">
                                <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                                    <polyline points="14 2 14 8 20 8"/>
                                </svg>
                            </div>
                            <div class="upload-badge">Manquant</div>
                        </div>
                        <div class="upload-card-title">Certificat médical</div>
                        <div class="upload-card-desc">Aptitude à la vie scolaire</div>
                        <div class="upload-card-note">À fournir plus tard</div>
                        <button class="upload-btn">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
                                <polyline points="17 8 12 3 7 8"/>
                                <line x1="12" y1="3" x2="12" y2="15"/>
                            </svg>
                            Choisir un fichier
                        </button>
                    </div>

                    <div class="upload-card">
                        <div class="upload-card-header">
                            <div class="upload-card-icon">
                                <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                                    <polyline points="14 2 14 8 20 8"/>
                                </svg>
                            </div>
                            <div class="upload-badge">Manquant</div>
                        </div>
                        <div class="upload-card-title">Anciens bulletins</div>
                        <div class="upload-card-desc">Dernière année fréquentée</div>
                        <div class="upload-card-note">À fournir plus tard</div>
                        <button class="upload-btn">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
                                <polyline points="17 8 12 3 7 8"/>
                                <line x1="12" y1="3" x2="12" y2="15"/>
                            </svg>
                            Choisir un fichier
                        </button>
                    </div>

                    <div class="upload-card">
                        <div class="upload-card-header">
                            <div class="upload-card-icon">
                                <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                                    <polyline points="14 2 14 8 20 8"/>
                                </svg>
                            </div>
                            <div class="upload-badge">Manquant</div>
                        </div>
                        <div class="upload-card-title">Photos d'identité</div>
                        <div class="upload-card-desc">Deux photos récentes ou un document regroupé</div>
                        <div class="upload-card-note">À fournir plus tard</div>
                        <button class="upload-btn">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
                                <polyline points="17 8 12 3 7 8"/>
                                <line x1="12" y1="3" x2="12" y2="15"/>
                            </svg>
                            Choisir un fichier
                        </button>
                    </div>
                </div>

                <div class="alert-box">
                    <div>
                        <div class="alert-box-title">Vous n'avez pas encore toutes les pièces ?</div>
                        <div class="alert-box-text">Ce n'est pas bloquant. Les documents manquants resteront indiqués « À fournir » dans le dossier.</div>
                    </div>
                    <button class="alert-box-btn">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="10"/>
                            <polyline points="12 6 12 12 16 14"/>
                        </svg>
                        Compléter plus tard
                    </button>
                </div>

                <div style="margin-top: 12px; font-size: 11px; color: var(--text-muted);">
                    Formats acceptés : PDF, JPG ou PNG · 5 Mo maximum par fichier.
                </div>
            </div>
        </div>

        <!-- Step 4: Validation -->
        <div class="step-content" id="step4">
            <div class="section">
                <div class="section-header">
                    <div class="section-number">4</div>
                    <div>
                        <div class="section-title">Vérification du dossier</div>
                        <div class="section-subtitle">Contrôlez les informations avant l'envoi</div>
                    </div>
                </div>

                <div class="summary-card">
                    <div class="summary-header">
                        <div style="display: flex; align-items: center; gap: 14px;">
                            <div class="summary-avatar">XX</div>
                            <div>
                                <div class="summary-name">XXX XXX</div>
                                <div class="summary-school">CEM Al Amal · 6ème</div>
                            </div>
                        </div>
                        <div class="summary-status">Préinscription</div>
                    </div>

                    <div class="summary-grid">
                        <div class="summary-item">
                            <div class="summary-item-label">Naissance</div>
                            <div class="summary-item-value">2026-08-19 · XXXX</div>
                        </div>
                        <div class="summary-item">
                            <div class="summary-item-label">Responsable</div>
                            <div class="summary-item-value">XXXX · 771001010</div>
                        </div>
                        <div class="summary-item">
                            <div class="summary-item-label">Classe</div>
                            <div class="summary-item-value">6ème A</div>
                        </div>
                        <div class="summary-item">
                            <div class="summary-item-label">Pièces fournies</div>
                            <div class="summary-item-value">Aucune pour le moment — dossier à compléter plus tard</div>
                        </div>
                    </div>

                    <div class="summary-info">
                        <div class="summary-info-icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                                <polyline points="20 6 9 17 4 12"/>
                            </svg>
                        </div>
                        <div class="summary-info-text">Le dossier sera créé « En étude ». Il devra être accepté avant l'encaissement des frais d'inscription.</div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer class="footer">
        <button class="btn btn-secondary" id="btnPrev" style="visibility: hidden;">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <path d="M19 12H5M12 19l-7-7 7-7"/>
            </svg>
            Précédent
        </button>
        <div style="display: flex; gap: 12px;">
            <button class="btn btn-secondary">Annuler</button>
            <button class="btn btn-primary" id="btnNext">
                Continuer
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M5 12h14M12 5l7 7-7 7"/>
                </svg>
            </button>
        </div>
    </footer>

    <script>
        let currentStep = 1;
        const totalSteps = 4;

        const btnNext = document.getElementById('btnNext');
        const btnPrev = document.getElementById('btnPrev');
        const stepperFill = document.getElementById('stepperFill');

        function updateStep() {
            // Update content
            document.querySelectorAll('.step-content').forEach(content => {
                content.classList.remove('active');
            });
            document.getElementById('step' + currentStep).classList.add('active');

            // Update stepper
            document.querySelectorAll('.step').forEach((step, index) => {
                const stepNum = index + 1;
                step.classList.remove('active', 'completed');
                if (stepNum === currentStep) {
                    step.classList.add('active');
                    step.querySelector('.step-circle').textContent = stepNum;
                } else if (stepNum < currentStep) {
                    step.classList.add('completed');
                    step.querySelector('.step-circle').innerHTML = '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>';
                } else {
                    step.querySelector('.step-circle').textContent = stepNum;
                }
            });

            // Update progress line
            const progress = ((currentStep - 1) / (totalSteps - 1)) * 100;
            stepperFill.style.width = progress + '%';

            // Update buttons
            btnPrev.style.visibility = currentStep === 1 ? 'hidden' : 'visible';
            
            if (currentStep === totalSteps) {
                btnNext.innerHTML = '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg> Créer le dossier';
            } else {
                btnNext.innerHTML = 'Continuer <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M12 5l7 7-7 7"/></svg>';
            }
        }

        btnNext.addEventListener('click', () => {
            if (currentStep < totalSteps) {
                currentStep++;
                updateStep();
            } else {
                alert('Dossier créé avec succès !');
            }
        });

        btnPrev.addEventListener('click', () => {
            if (currentStep > 1) {
                currentStep--;
                updateStep();
            }
        });

        updateStep();
    </script>
</body>
</html>