<?php require __DIR__ . '/_docs.php'; ?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Transparência – EFA Chapadinha</title>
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
            --cinza:      #F5F7FA;
            --borda:      #E2E8F0;
            --texto:      #1A2540;
            --medio:      #4A5568;
            --radius:     14px;
            --sombra:     0 4px 24px rgba(28,58,114,0.10);
        }

        html { overflow-x: hidden; }
        body { font-family: 'Open Sans', sans-serif; color: var(--texto); background: var(--cinza); line-height: 1.7; overflow-x: hidden; }

        /* TOPO AZUL */
        .pagina-topo {
            background: var(--azul);
            padding: 52px 28px 56px;
            text-align: center;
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

        /* CORPO */
        .corpo {
            max-width: 900px;
            margin: 0 auto;
            padding: 48px 24px 80px;
        }

        /* AVISO */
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

        /* CARDS DE TERMO */
        .termo-card {
            background: #fff;
            border-radius: var(--radius);
            box-shadow: var(--sombra);
            padding: 36px 40px;
            margin-bottom: 28px;
            border-top: 4px solid var(--amarelo);
        }

        .termo-card h2 {
            font-family: 'Montserrat', sans-serif;
            font-size: 18px;
            font-weight: 700;
            color: var(--azul);
            margin-bottom: 22px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .termo-card h2 i { color: var(--amarelo); font-size: 16px; }

        .info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 14px;
            margin-bottom: 20px;
        }

        .info-item {
            background: var(--cinza);
            border-radius: 10px;
            padding: 12px 16px;
            border-left: 3px solid var(--azul-claro);
        }
        .info-item strong {
            display: block;
            font-size: 10.5px;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            color: var(--azul-medio);
            font-weight: 700;
            margin-bottom: 3px;
        }
        .info-item span { font-size: 14px; color: var(--texto); font-weight: 600; }

        .objeto {
            background: var(--azul-bg);
            border-radius: 10px;
            padding: 14px 18px;
            margin-bottom: 24px;
            font-size: 14px;
            color: var(--medio);
            line-height: 1.75;
        }
        .objeto strong { color: var(--azul); font-weight: 700; display: block; margin-bottom: 4px; }

        .termo-card h3 {
            font-family: 'Montserrat', sans-serif;
            font-size: 13.5px;
            font-weight: 700;
            color: var(--texto);
            margin-bottom: 12px;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .termo-card h3 i { color: var(--azul-claro); }

        .docs-lista {
            list-style: none;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 8px;
        }
        .docs-lista li {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 13.5px;
            color: var(--medio);
            background: var(--cinza);
            border-radius: 8px;
            padding: 9px 13px;
        }
        .docs-lista li::before {
            content: '';
            width: 7px; height: 7px;
            background: var(--amarelo);
            border-radius: 50%;
            flex-shrink: 0;
        }
        .docs-lista li:has(a) { padding: 0; }
        .docs-lista li a {
            display: flex;
            align-items: center;
            gap: 8px;
            width: 100%;
            padding: 9px 13px;
            color: var(--medio);
            text-decoration: none;
        }
        .docs-lista li a i { color: var(--azul-claro); font-size: 12px; margin-left: auto; }
        .docs-lista li a:hover { color: var(--azul); }
        .docs-lista li a:hover i { color: var(--azul); }

        /* CARD OSC */
        .osc-card {
            background: var(--azul);
            border-radius: var(--radius);
            padding: 36px 40px;
            margin-bottom: 28px;
        }
        .osc-card h2 {
            font-family: 'Montserrat', sans-serif;
            font-size: 17px;
            font-weight: 700;
            color: var(--amarelo);
            margin-bottom: 22px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .osc-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
        }
        .osc-item strong {
            display: block;
            font-size: 10.5px;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            color: rgba(249,196,19,0.75);
            margin-bottom: 3px;
        }
        .osc-item span, .osc-item a {
            font-size: 14px;
            color: rgba(255,255,255,0.88);
            text-decoration: none;
        }
        .osc-item a:hover { color: var(--amarelo); }

        /* FOOTER */
        footer {
            background: #080f22;
            color: rgba(255,255,255,0.45);
            text-align: center;
            padding: 22px;
            font-size: 13px;
        }

        /* RESPONSIVE */
        @media (max-width: 600px) {
            .termo-card, .osc-card { padding: 24px 18px; }
            .docs-lista { grid-template-columns: 1fr; }
            .osc-grid   { grid-template-columns: 1fr; }
            .corpo      { padding: 32px 16px 60px; }
        }
    </style>
</head>
<body>

    <!-- TOPO -->
    <div class="pagina-topo">
        <a class="voltar" href="../index.html"><i class="fas fa-arrow-left"></i> Voltar ao site</a>
        <div class="rotulo"><i class="fas fa-file-contract"></i> Acesso à informação</div>
        <h1>Transparência – Parcerias com a Administração Pública</h1>
        <p>
            Em cumprimento à Lei Federal nº 13.019/2014 (Marco Regulatório das Organizações da Sociedade Civil – MROSC)
            e às orientações dos Tribunais de Contas, a Escola Família Agrícola de Chapadinha disponibiliza nesta página
            todas as informações referentes às parcerias firmadas com prefeituras municipais, garantindo transparência,
            controle social e acesso público aos documentos.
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
            <span>Esta página é atualizada periodicamente. Em caso de dúvidas, entre em contato pelo e-mail <a href="mailto:efachapadinha@yahoo.com">efachapadinha@yahoo.com</a>.</span>
        </div>

        <!-- DOCUMENTOS PUBLICADOS (arquivos enviados direto em docs/, mais recente primeiro) -->
        <?php if (docs_listar('')): ?>
        <div class="termo-card">
            <h2><i class="fas fa-folder-open"></i> Documentos publicados</h2>
            <?php docs_lista(''); ?>
        </div>
        <?php endif; ?>

        <!-- ACESSO RÁPIDO -->
        <div style="margin-bottom:36px;">
            <a href="plano-de-trabalho.php" style="display:inline-flex;align-items:center;gap:10px;background:#fff;border-radius:12px;box-shadow:0 4px 24px rgba(28,58,114,0.10);padding:16px 24px;text-decoration:none;border-left:4px solid #F9C413;transition:box-shadow 0.2s;">
                <i class="fas fa-file-alt" style="font-size:20px;color:#2554A0;"></i>
                <span style="font-family:'Montserrat',sans-serif;font-size:14px;font-weight:700;color:#1C3A72;">Plano de Trabalho</span>
                <i class="fas fa-arrow-right" style="font-size:12px;color:#4A7EC7;margin-left:auto;"></i>
            </a>
        </div>

        <!-- TERMO NOVA VENÉCIA -->
        <div class="termo-card">
            <h2><i class="fas fa-handshake"></i> Termo de Colaboração – Prefeitura de Nova Venécia</h2>

            <div class="info-grid">
                <div class="info-item">
                    <strong>Valor total</strong>
                    <span>R$ 490.000,00</span>
                </div>
                <div class="info-item">
                    <strong>Vigência</strong>
                    <span>01/02/2026 a 31/01/2027</span>
                </div>
            </div>

            <div class="objeto">
                <strong>Objeto</strong>
                Formação integral de jovens do meio rural por meio do Curso Técnico em Agropecuária Integrado ao Ensino Médio, conforme Plano de Trabalho.
            </div>

            <h3><i class="fas fa-folder-open"></i> Documentos Disponíveis</h3>
            <?php docs_lista('nova-venecia'); ?>
        </div>

        <!-- TERMO VILA PAVÃO -->
        <div class="termo-card">
            <h2><i class="fas fa-handshake"></i> Termo de Fomento – Prefeitura de Vila Pavão</h2>

            <div class="info-grid">
                <div class="info-item">
                    <strong>Valor total</strong>
                    <span>R$ 30.000,00</span>
                </div>
                <div class="info-item">
                    <strong>Vigência</strong>
                    <span>Julho/2025 a Julho/2026</span>
                </div>
                <div class="info-item">
                    <strong>Meta de atendimento</strong>
                    <span>Até 25 estudantes de Vila Pavão</span>
                </div>
            </div>

            <div class="objeto">
                <strong>Objeto</strong>
                Melhoria estrutural com ações integradas para sustentabilidade e fortalecimento da educação do campo, incluindo ampliação do sistema de energia solar, aquisição de freezer de alta eficiência e reforço na compra de alimentos, conforme Plano de Trabalho.
            </div>

            <h3><i class="fas fa-folder-open"></i> Documentos Disponíveis</h3>
            <?php docs_lista('vila-pavao'); ?>
        </div>

        <!-- TERMO DE FOMENTO SEDU -->
        <div class="termo-card">
            <h2><i class="fas fa-handshake"></i> Termo de Fomento – SEDU/MEPES/EFA Chapadinha</h2>

            <div class="objeto">
                <strong>Objeto</strong>
                Termo de Fomento referente à emenda parlamentar da Deputada Estadual Raquel Lessa, em parceria com a Secretaria de Estado da Educação (SEDU), para a ampliação da estrutura física da Escola Família Agrícola de Chapadinha.
            </div>

            <h3><i class="fas fa-folder-open"></i> Documentos Disponíveis</h3>
            <?php docs_lista('sedu'); ?>
        </div>

        <!-- SOBRE A OSC -->
        <div class="osc-card">
            <h2><i class="fas fa-building"></i> Sobre a OSC</h2>
            <div class="osc-grid">
                <div class="osc-item">
                    <strong>Nome</strong>
                    <span>Movimento de Educação Promocional do Espírito Santo – MEPES</span>
                </div>
                <div class="osc-item">
                    <strong>CNPJ</strong>
                    <span>27.097.229/0017-00</span>
                </div>
                <div class="osc-item">
                    <strong>Endereço</strong>
                    <span>Estrada BR 342, Km 107,5 – Chapadinha – Nova Venécia/ES</span>
                </div>
                <div class="osc-item">
                    <strong>E-mail</strong>
                    <a href="mailto:efachapadinha@yahoo.com">efachapadinha@yahoo.com</a>
                </div>
                <div class="osc-item">
                    <strong>Telefone</strong>
                    <span>(27) 3116-0955</span>
                </div>
            </div>
        </div>

    </div>
    <!-- ============================================================
         FIM DO CONTEÚDO EDITÁVEL
    ============================================================ -->

    <footer>
        <p>© 2025 Escola Família Agrícola de Chapadinha · CNPJ 27.097.229/0017-00 · Nova Venécia/ES</p>
    </footer>

</body>
</html>
