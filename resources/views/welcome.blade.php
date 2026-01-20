<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>MONITORING-CEEAC — Accueil institutionnel</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;600;700;800&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --ceeac-blue: #1E4ED8;
            --ceeac-blue-soft: #EAF2FF;
            --success: #22C55E;
            --warning: #F59E0B;
            --danger: #EF4444;
            --text: #334155;
            --card: #F8FAFC;
            --border: #D7E3FF;
        }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: "Manrope", sans-serif;
            color: var(--text);
            background: linear-gradient(180deg, #F5F9FF 0%, #FFFFFF 45%, #F7FAFF 100%);
        }
        a { color: inherit; text-decoration: none; }
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 24px;
        }
        .hero {
            padding: 48px 0 24px;
            position: relative;
            background:
                radial-gradient(500px 200px at 20% 0%, rgba(30, 78, 216, 0.10), transparent 60%),
                radial-gradient(600px 260px at 80% 10%, rgba(34, 197, 94, 0.08), transparent 60%);
        }
        .hero-card {
            background: #FFFFFF;
            border: 1px solid var(--border);
            border-radius: 18px;
            padding: 28px;
            box-shadow: 0 20px 40px rgba(15, 23, 42, 0.08);
        }
        .brand {
            display: flex;
            align-items: center;
            gap: 18px;
            margin-bottom: 18px;
        }
        .brand img {
            width: 64px;
            height: 64px;
            object-fit: contain;
        }
        .brand-title {
            font-family: "Playfair Display", serif;
            font-size: 28px;
            font-weight: 700;
            letter-spacing: 0.4px;
            color: #0F1E4D;
        }
        .brand-subtitle {
            font-size: 14px;
            font-weight: 600;
            color: #1F2A55;
            margin-top: 4px;
        }
        .hero-grid {
            display: grid;
            grid-template-columns: 1.2fr 0.8fr;
            gap: 24px;
            align-items: center;
        }
        .hero-text h1 {
            font-family: "Playfair Display", serif;
            font-size: 30px;
            line-height: 1.25;
            margin: 0 0 12px;
            color: #0F1E4D;
        }
        .hero-text p {
            margin: 0 0 18px;
            font-size: 16px;
            line-height: 1.6;
        }
        .hero-actions {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
        }
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 12px 18px;
            border-radius: 10px;
            font-weight: 700;
            border: 1px solid transparent;
            transition: transform 0.15s ease;
        }
        .btn-primary {
            background: var(--ceeac-blue);
            color: #FFFFFF;
        }
        .btn-secondary {
            border-color: var(--ceeac-blue);
            color: var(--ceeac-blue);
            background: #FFFFFF;
        }
        .btn:hover { transform: translateY(-1px); }
        .hero-panel {
            background: var(--ceeac-blue-soft);
            border-radius: 14px;
            padding: 18px;
            border: 1px solid var(--border);
        }
        .hero-panel ul {
            margin: 0;
            padding-left: 18px;
            font-size: 14px;
            line-height: 1.6;
        }
        section {
            padding: 28px 0;
        }
        h2 {
            font-size: 22px;
            color: #0F1E4D;
            margin: 0 0 12px;
        }
        .section-lead {
            font-size: 15px;
            line-height: 1.7;
            margin-bottom: 12px;
        }
        .list {
            margin: 0;
            padding-left: 18px;
            line-height: 1.7;
        }
        .module-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 14px;
        }
        .module-card {
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 14px;
            min-height: 110px;
        }
        .module-card strong {
            display: block;
            margin-bottom: 8px;
            color: #0F1E4D;
        }
        .pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 12px;
            font-weight: 700;
            padding: 6px 10px;
            border-radius: 999px;
            background: #E8EEFF;
            color: #1B3EBB;
            border: 1px solid #C8D6FF;
        }
        .footer {
            padding: 24px 0 40px;
            border-top: 1px solid var(--border);
            font-size: 13px;
            color: #4B5563;
        }
        .footer strong { color: #0F1E4D; }
        @media (max-width: 900px) {
            .hero-grid { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>
    <header class="hero">
        <div class="container">
            <div class="hero-card">
                <div class="brand">
                    <img src="https://www.ceeac-eccas.org/wp-content/uploads/2023/05/cropped-LOGO-CEEAC-CERTO_.png" alt="Logo CEEAC">
                    <div>
                        <div class="brand-title">MONITORING-CEEAC</div>
                        <div class="brand-subtitle">Système intégré de Suivi-Évaluation du Plan d’Actions Prioritaire Annuel (PAP)</div>
                    </div>
                </div>
                <div class="hero-grid">
                    <div class="hero-text">
                        <span class="pill">GAR / RBM — Pilotage institutionnel</span>
                        <h1>Plateforme officielle de pilotage du PAP de la Commission de la CEEAC</h1>
                        <p>
                            MONITORING-CEEAC est l’application institutionnelle dédiée au pilotage stratégique,
                            au suivi opérationnel et à la reddition des comptes des actions inscrites au PAP,
                            conformément à l’approche Gestion Axée sur les Résultats (GAR/RBM).
                        </p>
                        <div class="hero-actions">
                            <a class="btn btn-primary" href="{{ route('login') }}">Accéder à la plateforme</a>
                            <a class="btn btn-secondary" href="#gar-rbm">Consulter le cadre méthodologique</a>
                        </div>
                    </div>
                    <div class="hero-panel">
                        <strong>Finalité institutionnelle</strong>
                        <ul>
                            <li>Suivi structuré de la chaîne des résultats.</li>
                            <li>Traçabilité budgétaire et documentaire.</li>
                            <li>Décision stratégique fondée sur des preuves.</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <section id="objectifs">
        <div class="container">
            <h2>Objectifs de MONITORING-CEEAC</h2>
            <p class="section-lead">MONITORING-CEEAC vise à :</p>
            <ul class="list">
                <li>assurer le suivi structuré et hiérarchisé de la chaîne des résultats (Objectif → Axe → Produit → Sous-produit → Activité → Tâche) ;</li>
                <li>mesurer la performance physique et financière du PAP ;</li>
                <li>suivre les indicateurs objectivement vérifiables (IOV), les baselines N-1 et les cibles annuelles ;</li>
                <li>piloter les budgets CEEAC et partenaires, les écarts et les retards ;</li>
                <li>identifier, analyser et traiter les risques, hypothèses et mesures de mitigation ;</li>
                <li>appuyer la prise de décision stratégique des instances communautaires ;</li>
                <li>renforcer la transparence, la traçabilité et la redevabilité institutionnelle.</li>
            </ul>
        </div>
    </section>

    <section id="gar-rbm" style="background: #F5F8FF; border-top: 1px solid var(--border); border-bottom: 1px solid var(--border);">
        <div class="container">
            <h2>Une application fondée sur l’approche GAR / RBM</h2>
            <p class="section-lead">
                MONITORING-CEEAC est entièrement conçu selon les principes de la Gestion Axée sur les Résultats
                (GAR / Results-Based Management) :
            </p>
            <ul class="list">
                <li>hiérarchisation claire des niveaux de résultats ;</li>
                <li>articulation cohérente entre planification, budgétisation, exécution et évaluation ;</li>
                <li>suivi fondé sur des indicateurs mesurables, des sources vérifiables et des responsabilités clairement établies ;</li>
                <li>intégration systématique des risques et hypothèses.</li>
            </ul>
            <p class="section-lead">
                Le système garantit ainsi la cohérence stratégique entre les décisions politiques et leur mise en œuvre opérationnelle.
            </p>
        </div>
    </section>

    <section id="modules">
        <div class="container">
            <h2>Principaux modules fonctionnels</h2>
            <div class="module-grid">
                <div class="module-card">
                    <strong>📊 Tableaux de bord stratégiques</strong>
                    Présidence, Commissaires, Secrétariat Général, Directions.
                </div>
                <div class="module-card">
                    <strong>📅 Diagrammes de Gantt dynamiques</strong>
                    Vues jour, semaine, mois, trimestre, année.
                </div>
                <div class="module-card">
                    <strong>📈 Suivi de l’exécution</strong>
                    Pilotage physique et financier du PAP.
                </div>
                <div class="module-card">
                    <strong>💰 Gestion budgétaire</strong>
                    Budgets CEEAC, partenaires et total.
                </div>
                <div class="module-card">
                    <strong>⚠️ Alertes & risques</strong>
                    Retards, criticité, mitigation.
                </div>
                <div class="module-card">
                    <strong>📁 GED & preuves</strong>
                    Sources documentaires et traçabilité.
                </div>
                <div class="module-card">
                    <strong>🧾 Reporting institutionnel</strong>
                    Export Excel PAP et PDF.
                </div>
            </div>
        </div>
    </section>

    <section id="utilisateurs">
        <div class="container">
            <h2>Utilisateurs et parties prenantes</h2>
            <ul class="list">
                <li>Instances de décision (Présidence, Conseil des Ministres).</li>
                <li>Commissaires et départements techniques.</li>
                <li>Secrétariat Général et Directions d’appui et de soutien.</li>
                <li>Directions techniques sectorielles.</li>
                <li>Organes de contrôle et d’audit.</li>
                <li>Partenaires techniques et financiers (accès sécurisé et restreint).</li>
            </ul>
            <p class="section-lead">Les droits d’accès sont strictement définis selon les rôles institutionnels.</p>
        </div>
    </section>

    <section id="securite" style="background: #F5F8FF; border-top: 1px solid var(--border); border-bottom: 1px solid var(--border);">
        <div class="container">
            <h2>Gouvernance, sécurité et fiabilité</h2>
            <ul class="list">
                <li>gestion sécurisée des accès ;</li>
                <li>traçabilité complète des actions (auditabilité) ;</li>
                <li>validation hiérarchique des données ;</li>
                <li>conformité aux exigences de contrôle interne et d’audit.</li>
            </ul>
        </div>
    </section>

    <footer class="footer">
        <div class="container">
            <strong>© Commission de la Communauté Économique des États de l’Afrique Centrale (CEEAC)</strong><br>
            Application institutionnelle interne – Toute diffusion non autorisée est interdite.<br>
            {{ date('Y') }}
        </div>
    </footer>
</body>
</html>
