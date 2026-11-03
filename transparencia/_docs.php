<?php
/*
 * Lista automática de documentos da Transparência.
 * Arquivo enviado por FTP direto em docs/ aparece no topo da Transparência
 * ("Documentos publicados"). As subpastas (nova-venecia, vila-pavao, sedu,
 * institucionais) alimentam as seções de cada convênio.
 * Legenda pelo nome do arquivo: "Título - Descrição.pdf" (traço com espaços).
 * O mais recente aparece sempre primeiro. Títulos e descrições opcionais ficam em docs/<pasta>/_titulos.txt.
 */

const DOCS_EXTENSOES = ['pdf', 'doc', 'docx', 'xls', 'xlsx', 'odt', 'ods', 'jpg', 'jpeg', 'png'];

function docs_listar(string $pasta): array
{
    // $pasta vazia = arquivos soltos direto em docs/
    $dir = rtrim(__DIR__ . '/docs/' . $pasta, '/');
    $base = $pasta === '' ? 'docs/' : 'docs/' . rawurlencode($pasta) . '/';
    if (!is_dir($dir)) return [];

    // Títulos cadastrados (ordem do arquivo = ordem no site)
    $titulos = [];
    $arqTitulos = $dir . '/_titulos.txt';
    if (is_file($arqTitulos)) {
        foreach (file($arqTitulos, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $linha) {
            $linha = trim($linha);
            if ($linha === '' || $linha[0] === '#') continue;
            $partes = array_map('trim', explode('|', $linha));
            $titulos[$partes[0]] = [
                'titulo'    => $partes[1] ?? '',
                'descricao' => $partes[2] ?? '',
            ];
        }
    }

    $ordemTitulos = array_flip(array_keys($titulos));
    $docs = [];
    foreach (scandir($dir) as $nome) {
        if ($nome[0] === '.' || $nome[0] === '_') continue;
        $ext = strtolower(pathinfo($nome, PATHINFO_EXTENSION));
        if (!in_array($ext, DOCS_EXTENSOES, true) || !is_file("$dir/$nome")) continue;

        $doc = [
            'arquivo'   => $nome,
            'url'       => $base . rawurlencode($nome),
            'ext'       => $ext,
            'titulo'    => $titulos[$nome]['titulo'] ?? '',
            'descricao' => $titulos[$nome]['descricao'] ?? '',
            'data'      => filemtime("$dir/$nome"),
        ];
        if ($doc['titulo'] === '') {
            [$doc['titulo'], $desc] = docs_titulo_do_nome($nome);
            if ($doc['descricao'] === '') $doc['descricao'] = $desc;
        }

        $doc['ordem'] = $ordemTitulos[$nome] ?? -1;
        $docs[] = $doc;
    }

    return docs_ordenar($docs);
}

// Mais recente primeiro (data do arquivo no servidor); empate segue o _titulos.txt
function docs_ordenar(array $docs): array
{
    usort($docs, fn($a, $b) => [$b['data'], $a['ordem']] <=> [$a['data'], $b['ordem']]);
    return $docs;
}

// Título (e descrição) a partir do nome do arquivo:
//   "Termo Aditivo 009-2017 - Prorrogação de prazo.pdf" -> ["Termo Aditivo 009-2017", "Prorrogação de prazo"]
//   "plano-de-trabalho_2026.pdf"                         -> ["Plano de trabalho 2026", ""]
function docs_titulo_do_nome(string $nome): array
{
    $t = pathinfo($nome, PATHINFO_FILENAME);
    if (!str_contains($t, ' ')) $t = str_replace('-', ' ', $t); // nome-tipo-slug
    $t = str_replace('_', ' ', $t);
    $t = trim(preg_replace('/\s+/', ' ', $t));

    $partes = preg_split('/\s+[-–—]\s+/u', $t, 2);
    $titulo = trim($partes[0]);
    $desc   = trim($partes[1] ?? '');
    $titulo = mb_strtoupper(mb_substr($titulo, 0, 1)) . mb_substr($titulo, 1);
    $desc   = $desc === '' ? '' : mb_strtoupper(mb_substr($desc, 0, 1)) . mb_substr($desc, 1);
    return [$titulo, $desc];
}

function docs_icone(string $ext): string
{
    return match ($ext) {
        'pdf'                 => 'fa-file-pdf',
        'doc', 'docx', 'odt'  => 'fa-file-word',
        'xls', 'xlsx', 'ods'  => 'fa-file-excel',
        'jpg', 'jpeg', 'png'  => 'fa-file-image',
        default               => 'fa-file',
    };
}

function e(string $s): string
{
    return htmlspecialchars($s, ENT_QUOTES, 'UTF-8');
}

// Lista compacta (página Transparência)
function docs_lista(string $pasta): void
{
    $docs = docs_listar($pasta);
    echo '<ul class="docs-lista">' . "\n";
    if (!$docs) {
        echo '                <li>Nenhum documento publicado ainda.</li>' . "\n";
    }
    foreach ($docs as $d) {
        echo '                <li><a href="' . e($d['url']) . '" target="_blank">' . e($d['titulo'])
            . ' <i class="fas fa-arrow-up-right-from-square"></i></a></li>' . "\n";
    }
    echo '            </ul>';
}

// Cards com Visualizar/Baixar (página Plano de Trabalho)
function docs_cards(string ...$pastas): void
{
    $docs = [];
    foreach ($pastas as $p) $docs = array_merge($docs, docs_listar($p));
    $docs = docs_ordenar($docs);

    if (!$docs) {
        echo '<div class="doc-card"><div class="doc-info"><p>Nenhum documento publicado ainda.</p></div></div>' . "\n";
        return;
    }
    foreach ($docs as $d) {
        $icone  = docs_icone($d['ext']);
        $titulo = e($d['titulo']);
        $url    = e($d['url']);
        $desc   = $d['descricao'] !== '' ? "\n                <p>" . e($d['descricao']) . '</p>' : '';
        echo <<<HTML
        <div class="doc-card">
            <div class="doc-icone"><i class="fas {$icone}"></i></div>
            <div class="doc-info">
                <h3>{$titulo}</h3>{$desc}
            </div>
            <div class="doc-acoes">
                <a class="btn-ver" href="{$url}" target="_blank"><i class="fas fa-eye"></i> Visualizar</a>
                <a class="btn-baixar" href="{$url}" download><i class="fas fa-download"></i> Baixar</a>
            </div>
        </div>


HTML;
    }
}
