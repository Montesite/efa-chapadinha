<?php require __DIR__ . '/_docs.php'; ?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Veja Nossos Arquivos – EFA Chapadinha</title>
    <link rel="icon" type="image/png" href="../images/favicon.png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@600;700;800&family=Open+Sans:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --azul:       #1C3A72;
            --azul-medio: #2554A0;
            --azul-claro: #4A7EC7;
            --azul-bg:    #EEF4FB;
            --amarelo:    #F9C413;
            --amarelo-dark: #e0ae00;
            --cinza:      #F5F7FA;
            --borda:      #E2E8F0;
            --texto:      #1A2540;
            --medio:      #4A5568;
            --radius:     14px;
            --sombra:     0 4px 24px rgba(28,58,114,0.10);
            --header-h:   80px;
            --transicao:  all 0.3s ease;
        }

        html { overflow-x: hidden; scroll-behavior: smooth; }
        body { font-family: 'Open Sans', sans-serif; color: var(--texto); background: var(--cinza); line-height: 1.7; overflow-x: hidden; }

        /* HEADER */
        header {
            position: fixed;
            top: 0; left: 0; right: 0;
            z-index: 1000;
            height: var(--header-h);
            background: rgba(28,58,114,0.97);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            box-shadow: 0 2px 24px rgba(0,0,0,0.18);
            transition: var(--transicao);
        }
        .header-inner {
            max-width: 1280px;
            margin: 0 auto;
            padding: 0 28px;
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .logo {
            display: flex;
            align-items: center;
            gap: 14px;
            text-decoration: none;
        }
        .logo-badge {
            width: 48px; height: 48px;
            background: var(--amarelo);
            border-radius: 11px;
            display: flex; align-items: center; justify-content: center;
            font-family: 'Montserrat', sans-serif;
            font-weight: 900; font-size: 17px;
            color: var(--azul);
            flex-shrink: 0;
            letter-spacing: -0.03em;
        }
        .logo-texto strong { display: block; font-family: 'Montserrat', sans-serif; font-weight: 700; font-size: 14px; color: #fff; line-height: 1.25; }
        .logo-texto span   { font-size: 11.5px; color: rgba(249,196,19,0.85); font-weight: 500; }

        nav.desktop-nav { display: flex; align-items: center; gap: 4px; }
        nav.desktop-nav a {
            color: rgba(255,255,255,0.82);
            text-decoration: none;
            font-size: 13.5px; font-weight: 500;
            padding: 9px 15px; border-radius: 9px;
            transition: var(--transicao);
        }
        nav.desktop-nav a:hover { color: var(--amarelo); background: rgba(249,196,19,0.1); }
        nav.desktop-nav a.ativo  { color: var(--amarelo); }
        .nav-cta { background: var(--amarelo) !important; color: var(--azul) !important; font-weight: 700 !important; padding: 10px 22px !important; margin-left: 8px; }
        .nav-cta:hover { background: var(--amarelo-dark) !important; }

        .hamburger {
            display: none; flex-direction: column; gap: 5px;
            cursor: pointer; background: none; border: none; padding: 8px; z-index: 1001;
        }
        .hamburger span { display: block; width: 26px; height: 2.5px; background: #fff; border-radius: 3px; transition: var(--transicao); }
        .hamburger.ativo span:nth-child(1) { transform: translateY(7.5px) rotate(45deg); }
        .hamburger.ativo span:nth-child(2) { opacity: 0; }
        .hamburger.ativo span:nth-child(3) { transform: translateY(-7.5px) rotate(-45deg); }

        #navMenu {
            display: none;
            position: fixed;
            top: var(--header-h); left: 0; right: 0;
            background: #0d1e4a;
            padding: 24px 28px 32px;
            transform: translateY(-100%);
            opacity: 0;
            transition: all 0.35s cubic-bezier(0.4,0,0.2,1);
            z-index: 990;
            border-bottom: 2px solid rgba(249,196,19,0.25);
        }
        #navMenu.aberto { transform: translateY(0); opacity: 1; }
        #navMenu a { display: block; color: rgba(255,255,255,0.82); text-decoration: none; font-size: 16px; font-weight: 500; padding: 14px 0; border-bottom: 1px solid rgba(255,255,255,0.07); transition: color 0.2s; }
        #navMenu a:last-child { border-bottom: none; }
        #navMenu a:hover { color: var(--amarelo); }

        .pagina-topo {
            background: var(--azul);
            padding: 52px 28px 56px;
            padding-top: calc(var(--header-h) + 52px);
            text-align: center;
        }

        @media (max-width: 900px) {
            nav.desktop-nav { display: none; }
            .hamburger      { display: flex; }
            #navMenu        { display: block; }
            :root           { --header-h: 68px; }
        }

        .voltar {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: rgba(255,255,255,0.7);
            text-decoration: none;
            font-size: 13px;
            font-family: 'Montserrat', sans-serif;
            font-weight: 600;
            margin-bottom: 28px;
            transition: color 0.2s;
        }
        .voltar:hover { color: var(--amarelo); }

        .rotulo {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: rgba(249,196,19,0.15);
            border: 1px solid rgba(249,196,19,0.3);
            border-radius: 50px;
            padding: 7px 18px;
            font-size: 12px;
            font-weight: 600;
            color: var(--amarelo);
            margin-bottom: 20px;
            letter-spacing: 0.05em;
            text-transform: uppercase;
            font-family: 'Montserrat', sans-serif;
        }

        .pagina-topo h1 {
            font-family: 'Montserrat', sans-serif;
            font-size: clamp(22px, 4vw, 36px);
            font-weight: 800;
            color: #fff;
            line-height: 1.25;
            margin-bottom: 18px;
            max-width: 700px;
            margin-left: auto;
            margin-right: auto;
        }

        .pagina-topo p {
            font-size: 15px;
            color: rgba(255,255,255,0.72);
            max-width: 760px;
            margin: 0 auto;
            line-height: 1.8;
        }

        .onda { display: block; background: var(--azul); line-height: 0; }
        .onda svg { display: block; }

        .corpo {
            max-width: 900px;
            margin: 0 auto;
            padding: 48px 24px 80px;
        }

        .aviso {
            background: #FFF9E6;
            border: 1px solid var(--amarelo);
            border-radius: 10px;
            padding: 14px 18px;
            font-size: 13px;
            color: #7A5800;
            display: flex;
            align-items: flex-start;
            gap: 10px;
            margin-bottom: 36px;
        }
        .aviso i { margin-top: 2px; flex-shrink: 0; }
        .aviso a { color: #7A5800; }

        .secao-grupo {
            font-family: 'Montserrat', sans-serif;
            font-size: 15px;
            font-weight: 700;
            color: var(--azul);
            display: flex;
            align-items: center;
            gap: 10px;
            margin: 40px 0 16px;
            padding-bottom: 10px;
            border-bottom: 1px solid var(--borda);
        }
        .secao-grupo:first-of-type { margin-top: 0; }
        .secao-grupo i { color: var(--amarelo-dark); font-size: 14px; }

        /* CARD DE DOCUMENTO */
        .doc-card {
            background: #fff;
            border-radius: var(--radius);
            box-shadow: var(--sombra);
            padding: 28px 32px;
            margin-bottom: 20px;
            border-top: 4px solid var(--amarelo);
            display: flex;
            align-items: center;
            gap: 24px;
        }

        .doc-icone {
            width: 56px;
            height: 56px;
            background: var(--azul-bg);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        .doc-icone i {
            font-size: 24px;
            color: var(--azul-medio);
        }

        .doc-info {
            flex: 1;
            min-width: 0;
        }
        .doc-info h3 {
            font-family: 'Montserrat', sans-serif;
            font-size: 16px;
            font-weight: 700;
            color: var(--azul);
            margin-bottom: 5px;
        }
        .doc-info p {
            font-size: 13px;
            color: var(--medio);
        }

        .doc-acoes {
            display: flex;
            gap: 10px;
            flex-shrink: 0;
        }

        .btn-ver {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            background: var(--azul-bg);
            color: var(--azul-medio);
            border: 1px solid var(--borda);
            border-radius: 8px;
            padding: 9px 16px;
            font-size: 13px;
            font-weight: 600;
            font-family: 'Montserrat', sans-serif;
            text-decoration: none;
            transition: background 0.2s, color 0.2s;
            white-space: nowrap;
        }
        .btn-ver:hover { background: var(--azul); color: #fff; border-color: var(--azul); }

        .btn-baixar {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            background: var(--amarelo);
            color: #1A2540;
            border: 1px solid var(--amarelo);
            border-radius: 8px;
            padding: 9px 16px;
            font-size: 13px;
            font-weight: 700;
            font-family: 'Montserrat', sans-serif;
            text-decoration: none;
            transition: background 0.2s, box-shadow 0.2s;
            white-space: nowrap;
        }
        .btn-baixar:hover { background: #e0ae00; box-shadow: 0 4px 12px rgba(249,196,19,0.4); }

        footer {
            background: #080f22;
            color: rgba(255,255,255,0.45);
            text-align: center;
            padding: 22px;
            font-size: 13px;
        }

        @media (max-width: 640px) {
            .doc-card { flex-direction: column; align-items: flex-start; gap: 16px; padding: 22px 18px; }
            .doc-acoes { width: 100%; }
            .btn-ver, .btn-baixar { flex: 1; justify-content: center; }
            .corpo { padding: 32px 16px 60px; }
        }
    </style>
</head>
<body>

    <!-- HEADER -->
    <header id="topo">
        <div class="header-inner">
            <a href="../index.html" class="logo" aria-label="EFA Chapadinha — Início">
                <div class="logo-badge" aria-hidden="true">EFA</div>
                <div class="logo-texto">
                    <strong>EFA Chapadinha</strong>
                    <span>Educação do Campo · Nova Venécia/ES</span>
                </div>
            </a>

            <nav class="desktop-nav" aria-label="Menu principal">
                <a href="../index.html#sobre">Sobre</a>
                <a href="../index.html#pedagogia">Pedagogia</a>
                <a href="../index.html#cursos">Cursos</a>
                <a href="../index.html#historia">História</a>
                <a href="../index.html#depoimentos">Depoimentos</a>
                <a href="./" class="ativo">Transparência</a>
                <a href="../index.html#contato" class="nav-cta">Contato</a>
            </nav>

            <button class="hamburger" id="hamburger" aria-label="Abrir menu" aria-expanded="false" aria-controls="navMenu">
                <span></span><span></span><span></span>
            </button>
        </div>
    </header>

    <nav id="navMenu" aria-label="Menu mobile" aria-hidden="true">
        <a href="../index.html#sobre">Sobre a EFA</a>
        <a href="../index.html#pedagogia">Pedagogia da Alternância</a>
        <a href="../index.html#cursos">Cursos</a>
        <a href="../index.html#historia">Nossa história</a>
        <a href="../index.html#depoimentos">Depoimentos</a>
        <a href="./">Transparência</a>
        <a href="../index.html#contato">Contato</a>
    </nav>

    <!-- TOPO -->
    <div class="pagina-topo">
        <a class="voltar" href="./"><i class="fas fa-arrow-left"></i> Voltar à Transparência</a>
        <div class="rotulo"><i class="fas fa-folder-open"></i> Documentos oficiais</div>
        <h1>Veja Nossos Arquivos</h1>
        <p>
            Acesse e baixe os documentos oficiais da Escola Família Agrícola de Chapadinha —
            planos, regimentos, calendários e muito mais.
        </p>
    </div>

    <div class="onda" aria-hidden="true">
        <svg viewBox="0 0 1440 50" preserveAspectRatio="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M0,25 C360,50 1080,0 1440,25 L1440,50 L0,50 Z" fill="#F5F7FA"/>
        </svg>
    </div>

    <!-- ============================================================
         CONTEÚDO EDITÁVEL — edite apenas a partir daqui
    ============================================================ -->
    <div class="corpo">

        <div class="aviso">
            <i class="fas fa-info-circle"></i>
            <span>Documentos em formato PDF. Em caso de dúvidas, entre em contato pelo e-mail <a href="mailto:efachapadinha@yahoo.com">efachapadinha@yahoo.com</a>.</span>
        </div>

        <!-- SEÇÃO: PARCERIAS -->
        <h2 class="secao-grupo"><i class="fas fa-handshake"></i> Parcerias com a administração pública</h2>

        <?php docs_cards('nova-venecia', 'vila-pavao'); ?>

        <!-- SEÇÃO: PARCERIA COM O ESTADO (SEDU) -->
        <h2 class="secao-grupo"><i class="fas fa-landmark"></i> Parceria com o Estado (SEDU)</h2>

        <?php docs_cards('sedu'); ?>

        <!-- SEÇÃO: DOCUMENTOS INSTITUCIONAIS -->
        <h2 class="secao-grupo"><i class="fas fa-university"></i> Documentos institucionais</h2>

        <?php docs_cards('institucionais'); ?>

    </div>
    <!-- ============================================================
         FIM DO CONTEÚDO EDITÁVEL
    ============================================================ -->

    <footer>
        <p>© 2025 Escola Família Agrícola de Chapadinha · CNPJ 27.097.229/0017-00 · Nova Venécia/ES</p>
    </footer>

    <script>
        const hamburger = document.getElementById('hamburger');
        const navMenu   = document.getElementById('navMenu');
        hamburger.addEventListener('click', () => {
            const aberto = navMenu.classList.toggle('aberto');
            hamburger.classList.toggle('ativo');
            hamburger.setAttribute('aria-expanded', aberto);
            navMenu.setAttribute('aria-hidden', !aberto);
        });
        navMenu.querySelectorAll('a').forEach(link => {
            link.addEventListener('click', () => {
                navMenu.classList.remove('aberto');
                hamburger.classList.remove('ativo');
                hamburger.setAttribute('aria-expanded', 'false');
                navMenu.setAttribute('aria-hidden', 'true');
            });
        });
    </script>
</body>
</html>
