<?php
include_once('inc/verifica_login.php');



$id = $_SESSION['id'] ?? null;

$saldo = 0;
$receitas = 0;
$despesas = 0;

if ($id != null) {


    $url = "http://localhost/financas/api/index.php?tipo=saldo&id=" . urlencode($id);

    $resposta = @file_get_contents($url);

    if ($resposta !== false) {

        $dados = json_decode($resposta, true);

        if (!empty($dados['sucesso'])) {
            $saldo = $dados['saldo'] ?? 0;
        }
    }


    $url = "http://localhost/financas/api/index.php?tipo=resumo_mensal&id=" . urlencode($id);

    $resposta = @file_get_contents($url);

    if ($resposta !== false) {

        $dados = json_decode($resposta, true);

        if (!empty($dados['sucesso'])) {
            $receitas = $dados['receitas'] ?? 0;
            $despesas = $dados['despesas'] ?? 0;
        }
    }

    $grafico = [];
    $categorias = [];


    $url = "http://localhost/financas/api/index.php?tipo=grafico_mensal&id=" . urlencode($id);

    $resposta = @file_get_contents($url);

    if ($resposta !== false) {

        $dados = json_decode($resposta, true);

        if (!empty($dados['sucesso'])) {
            $grafico = $dados['grafico'] ?? [];
        }
    }
    $url = "http://localhost/financas/api/index.php?tipo=despesa_categoria&id=" . urlencode($id);

    $resposta = @file_get_contents($url);

    if ($resposta !== false) {

        $dados = json_decode($resposta, true);

        if (!empty($dados['sucesso'])) {
            $categorias = $dados['categorias'] ?? [];
        }
    }




    $alertas = [];
    $proximasContas = [];
    $ultimasTransacoes = [];


    $url = "http://localhost/financas/api/index.php?tipo=alertas&id=" . urlencode($id);

    $resposta = @file_get_contents($url);

    if ($resposta !== false) {

        $dados = json_decode($resposta, true);

        if (!empty($dados['sucesso'])) {
            $alertas = $dados['alertas'] ?? [];
        }
    }

    $url = "http://localhost/financas/api/index.php?tipo=proxima_conta&id=" . urlencode($id);

    $resposta = @file_get_contents($url);

    if ($resposta !== false) {

        $dados = json_decode($resposta, true);

        if (!empty($dados['sucesso'])) {
            $proximasContas = $dados['proximas_contas'] ?? [];
        }
    }

    $url = "http://localhost/financas/api/index.php?tipo=ultima_transacao&id=" . urlencode($id);

    $resposta = @file_get_contents($url);

    if ($resposta !== false) {

        $dados = json_decode($resposta, true);

        if (!empty($dados['sucesso'])) {
            $ultimasTransacoes = $dados['ultimas_transacoes'] ?? [];
        }
    }


}

$mesesCurtos = [
    1 => "Jan",
    2 => "Fev",
    3 => "Mar",
    4 => "Abr",
    5 => "Mai",
    6 => "Jun",
    7 => "Jul",
    8 => "Ago",
    9 => "Set",
    10 => "Out",
    11 => "Nov",
    12 => "Dez"
];

$maiorValor = 0;

foreach ($grafico as $g) {

    if ($g["receitas"] > $maiorValor) {
        $maiorValor = $g["receitas"];
    }

    if ($g["despesas"] > $maiorValor) {
        $maiorValor = $g["despesas"];
    }
}

if ($maiorValor == 0) {
    $maiorValor = 1;
}

$totalCategorias = 0;

foreach ($categorias as $c) {
    $totalCategorias += $c["valor"];
}

$cores = [
    "#23764f",
    "#7da68a",
    "#b6cbb9",
    "#d6e3d8",
    "#4b8064",
    "#95b6a1"
];

$circunferencia = 2 * pi() * 74;
$deslocamento = 0;



?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>
        Dashboard | Finnova
    </title>
    <link href="https://fonts.googleapis.com" rel="preconnect" />
    <link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect" />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&amp;display=swap"
        rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="css/dashboard.css" rel="stylesheet" />
</head>

<body>
    <header class="cabecalho-mobile d-lg-none">
        <a class="marca" href="dashboard.php">
            Finnova
        </a>
        <button aria-controls="menu-mobile" aria-expanded="false" aria-label="Abrir menu" class="btn botao-menu"
            data-bs-target="#menu-mobile" data-bs-toggle="offcanvas" type="button">
            <svg aria-hidden="true" class="icone-linha" fill="none" stroke="currentColor" stroke-linecap="round"
                stroke-linejoin="round" stroke-width="1.7" viewbox="0 0 24 24">
                <path d="M4 6h16M4 12h16M4 18h16">
                </path>
            </svg>
        </button>
    </header>
    <div aria-labelledby="titulo-menu" class="offcanvas offcanvas-start" id="menu-mobile" tabindex="-1">
        <div class="offcanvas-header">
            <h2 class="h5 mb-0" id="titulo-menu">
                Finnova
            </h2>
            <button aria-label="Fechar menu" class="btn-close" data-bs-dismiss="offcanvas" type="button">
            </button>
        </div>
        <nav aria-label="Menu principal mobile" class="offcanvas-body menu-navegacao">
            <a class="nav-link active" href="dashboard.php">
                <svg aria-hidden="true" class="icone-linha" fill="none" stroke="currentColor" stroke-linecap="round"
                    stroke-linejoin="round" stroke-width="1.7" viewbox="0 0 24 24">
                    <rect height="7" width="7" x="3" y="3">
                    </rect>
                    <rect height="7" width="7" x="14" y="3">
                    </rect>
                    <rect height="7" width="7" x="3" y="14">
                    </rect>
                    <rect height="7" width="7" x="14" y="14">
                    </rect>
                </svg>
                <span>
                    Dashboard
                </span>
            </a>
            <a class="nav-link" href="transacoes.php">
                <svg aria-hidden="true" class="icone-linha" fill="none" stroke="currentColor" stroke-linecap="round"
                    stroke-linejoin="round" stroke-width="1.7" viewbox="0 0 24 24">
                    <path d="M4 7h16M4 12h16M4 17h16">
                    </path>
                    <path d="m16 4 4 3-4 3">
                    </path>
                </svg>
                <span>
                    Transações
                </span>
            </a>
            <a class="nav-link" href="categorias.php">
                <svg aria-hidden="true" class="icone-linha" fill="none" stroke="currentColor" stroke-linecap="round"
                    stroke-linejoin="round" stroke-width="1.7" viewbox="0 0 24 24">
                    <path d="M3 5h8v7H3zM13 5h8v7h-8zM3 14h8v7H3zM13 14h8v7h-8z">
                    </path>
                </svg>
                <span>
                    Categorias
                </span>
            </a>
            <a class="nav-link" href="orcamentos.php">
                <svg aria-hidden="true" class="icone-linha" fill="none" stroke="currentColor" stroke-linecap="round"
                    stroke-linejoin="round" stroke-width="1.7" viewbox="0 0 24 24">
                    <rect height="15" rx="2" width="18" x="3" y="5">
                    </rect>
                    <path d="M3 10h18M7 15h5">
                    </path>
                </svg>
                <span>
                    Orçamentos
                </span>
            </a>
            <a class="nav-link" href="metas.php">
                <svg aria-hidden="true" class="icone-linha" fill="none" stroke="currentColor" stroke-linecap="round"
                    stroke-linejoin="round" stroke-width="1.7" viewbox="0 0 24 24">
                    <circle cx="12" cy="12" r="9">
                    </circle>
                    <circle cx="12" cy="12" r="5">
                    </circle>
                    <circle cx="12" cy="12" r="1">
                    </circle>
                </svg>
                <span>
                    Metas
                </span>
            </a>
            <a class="nav-link" href="cartoes.php">
                <svg aria-hidden="true" class="icone-linha" fill="none" stroke="currentColor" stroke-linecap="round"
                    stroke-linejoin="round" stroke-width="1.7" viewbox="0 0 24 24">
                    <rect height="14" rx="2" width="20" x="2" y="5">
                    </rect>
                    <path d="M2 10h20">
                    </path>
                </svg>
                <span>
                    Cartões
                </span>
            </a>
            <a class="nav-link mt-4" href="login.php">
                <svg aria-hidden="true" class="icone-linha" fill="none" stroke="currentColor" stroke-linecap="round"
                    stroke-linejoin="round" stroke-width="1.7" viewbox="0 0 24 24">
                    <path d="M10 4H5a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h5M14 8l4 4-4 4M9 12h9">
                    </path>
                </svg>
                <span>
                    Sair
                </span>
            </a>
        </nav>
    </div>
    <aside class="menu-lateral d-none d-lg-flex">
        <a class="marca" href="dashboard.php">
            Finnova
        </a>
        <nav aria-label="Menu principal" class="menu-navegacao">
            <a class="nav-link active" href="dashboard.php">
                <svg aria-hidden="true" class="icone-linha" fill="none" stroke="currentColor" stroke-linecap="round"
                    stroke-linejoin="round" stroke-width="1.7" viewbox="0 0 24 24">
                    <rect height="7" width="7" x="3" y="3">
                    </rect>
                    <rect height="7" width="7" x="14" y="3">
                    </rect>
                    <rect height="7" width="7" x="3" y="14">
                    </rect>
                    <rect height="7" width="7" x="14" y="14">
                    </rect>
                </svg>
                <span>
                    Dashboard
                </span>
            </a>
            <a class="nav-link" href="transacoes.php">
                <svg aria-hidden="true" class="icone-linha" fill="none" stroke="currentColor" stroke-linecap="round"
                    stroke-linejoin="round" stroke-width="1.7" viewbox="0 0 24 24">
                    <path d="M4 7h16M4 12h16M4 17h16">
                    </path>
                    <path d="m16 4 4 3-4 3">
                    </path>
                </svg>
                <span>
                    Transações
                </span>
            </a>
            <a class="nav-link" href="categorias.php">
                <svg aria-hidden="true" class="icone-linha" fill="none" stroke="currentColor" stroke-linecap="round"
                    stroke-linejoin="round" stroke-width="1.7" viewbox="0 0 24 24">
                    <path d="M3 5h8v7H3zM13 5h8v7h-8zM3 14h8v7H3zM13 14h8v7h-8z">
                    </path>
                </svg>
                <span>
                    Categorias
                </span>
            </a>
            <a class="nav-link" href="orcamentos.php">
                <svg aria-hidden="true" class="icone-linha" fill="none" stroke="currentColor" stroke-linecap="round"
                    stroke-linejoin="round" stroke-width="1.7" viewbox="0 0 24 24">
                    <rect height="15" rx="2" width="18" x="3" y="5">
                    </rect>
                    <path d="M3 10h18M7 15h5">
                    </path>
                </svg>
                <span>
                    Orçamentos
                </span>
            </a>
            <a class="nav-link" href="metas.php">
                <svg aria-hidden="true" class="icone-linha" fill="none" stroke="currentColor" stroke-linecap="round"
                    stroke-linejoin="round" stroke-width="1.7" viewbox="0 0 24 24">
                    <circle cx="12" cy="12" r="9">
                    </circle>
                    <circle cx="12" cy="12" r="5">
                    </circle>
                    <circle cx="12" cy="12" r="1">
                    </circle>
                </svg>
                <span>
                    Metas
                </span>
            </a>
            <a class="nav-link" href="cartoes.php">
                <svg aria-hidden="true" class="icone-linha" fill="none" stroke="currentColor" stroke-linecap="round"
                    stroke-linejoin="round" stroke-width="1.7" viewbox="0 0 24 24">
                    <rect height="14" rx="2" width="20" x="2" y="5">
                    </rect>
                    <path d="M2 10h20">
                    </path>
                </svg>
                <span>
                    Cartões
                </span>
            </a>
        </nav>
        <a class="sair" href="login.php">
            <svg aria-hidden="true" class="icone-linha" fill="none" stroke="currentColor" stroke-linecap="round"
                stroke-linejoin="round" stroke-width="1.7" viewbox="0 0 24 24">
                <path d="M10 4H5a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h5M14 8l4 4-4 4M9 12h9">
                </path>
            </svg>
            Sair
        </a>
    </aside>
    <div class="area-principal">
        <header class="topo-pagina">
            <div>
                <h1>
                    Dashboard
                </h1>
                <p>
                    Novembro de 2026
                </p>
            </div>
            <div class="dropdown">
                <button aria-expanded="false" class="botao-perfil dropdown-toggle" data-bs-toggle="dropdown"
                    type="button">
                    <span class="avatar">
                        U
                    </span>
                    Minha conta
                </button>
                <ul class="dropdown-menu dropdown-menu-end">
                    <li>
                        <h2 class="dropdown-header">
                            Nome do usuário
                        </h2>
                    </li>
                    <li>
                        <a class="dropdown-item" href="perfil.php">
                            Perfil
                        </a>
                    </li>
                    <li>
                        <a class="dropdown-item" href="editar-perfil.php">
                            Editar perfil
                        </a>
                    </li>
                    <li>
                        <a class="dropdown-item" href="aparencia.php">
                            Aparência
                        </a>
                    </li>
                    <li>
                        <hr class="dropdown-divider" />
                    </li>
                    <li>
                        <a class="dropdown-item text-danger" href="login.php">
                            Sair
                        </a>
                    </li>
                </ul>
            </div>
        </header>
        <main class="conteudo-principal">
            <div class="acoes-pagina">
                <span>
                    Visão geral das suas finanças
                </span>

            </div>

            <section aria-label="Resumo financeiro" class="row g-3 mb-3">
                <div class="col-md-4">
                    <article class="cartao-resumo">
                        <p>
                            Saldo atual
                        </p>
                        <strong>
                            R$
                            <?= number_format($saldo, 2, ',', '.') ?>
                        </strong>
                    </article>
                </div>
                <div class="col-md-4">
                    <article class="cartao-resumo">
                        <p>
                            Receitas do mês
                        </p>
                        <strong class="texto-receita">
                            R$
                            <?= number_format($receitas, 2, ',', '.') ?>
                        </strong>
                    </article>
                </div>
                <div class="col-md-4">
                    <article class="cartao-resumo">
                        <p>
                            Despesas do mês
                        </p>
                        <strong class="texto-despesa">
                            R$
                            <?= number_format($despesas, 2, ',', '.') ?>
                        </strong>
                    </article>
                </div>
            </section>

            <section aria-label="Gráficos financeiros" class="row g-3">

                <div class="col-xl-7">
                    <article class="painel h-100">

                        <h2>
                            Receitas e despesas
                        </h2>

                        <p class="texto-apoio">
                            Valores dos últimos seis meses
                        </p>

                        <svg aria-label="Gráfico de receitas e despesas" class="grafico-svg" role="img"
                            viewBox="0 0 620 275">

                            <!-- Linhas e valores do gráfico -->
                            <?php for ($i = 0; $i <= 4; $i++): ?>

                                <?php
                                $y = 20 + ($i * 50);
                                $valor = $maiorValor * (4 - $i) / 4;
                                ?>

                                <line class="eixo" x1="65" x2="604" y1="<?= $y ?>" y2="<?= $y ?>">
                                </line>

                                <text x="3" y="<?= $y + 4 ?>">
                                    <?= number_format($valor, 0, ',', '.') ?>
                                </text>

                            <?php endfor; ?>

                            <!-- Barras de receitas e despesas -->
                            <?php foreach ($grafico as $indice => $g): ?>

                                <?php

                                $alturaReceita = $g["receitas"] / $maiorValor * 200;
                                $alturaDespesa = $g["despesas"] / $maiorValor * 200;

                                $x = 76 + ($indice * 88);

                                // Aceita mês no formato MM/AAAA ou AAAA-MM
                                $partesMes = explode("-", $g["mes"]);
                                $numeroMes = (int) $partesMes[0];

                                if ($numeroMes > 12) {
                                    $numeroMes = (int) ($partesMes[1] ?? 0);
                                }

                                ?>

                                <rect class="barra-receita" height="<?= $alturaReceita ?>" rx="2" width="25" x="<?= $x ?>"
                                    y="<?= 220 - $alturaReceita ?>">

                                    <title>
                                        Receitas: R$ <?= number_format($g["receitas"], 2, ',', '.') ?>
                                    </title>

                                </rect>

                                <rect class="barra-despesa" height="<?= $alturaDespesa ?>" rx="2" width="25"
                                    x="<?= $x + 29 ?>" y="<?= 220 - $alturaDespesa ?>">

                                    <title>
                                        Despesas: R$ <?= number_format($g["despesas"], 2, ',', '.') ?>
                                    </title>

                                </rect>

                                <text x="<?= $x + 17 ?>" y="248">
                                    <?= $mesesCurtos[$numeroMes] ?? "" ?>
                                </text>

                            <?php endforeach; ?>

                        </svg>

                        <div class="legenda">
                            <span class="ponto receita"></span>
                            Receitas

                            <span class="ponto despesa"></span>
                            Despesas
                        </div>

                    </article>
                </div>

                <div class="col-xl-5">
                    <article class="painel h-100">

                        <h2>
                            Despesas por categoria
                        </h2>

                        <p class="texto-apoio">
                            Distribuição das despesas do mês
                        </p>

                        <div class="row align-items-center">

                            <div class="col-sm-7">

                                <svg aria-label="Distribuição das despesas por categoria" class="grafico-svg" role="img"
                                    viewBox="0 0 230 230">

                                    <circle cx="115" cy="115" fill="none" r="74" stroke="#e1e9e1" stroke-width="28">
                                    </circle>

                                    <?php foreach ($categorias as $indice => $c): ?>

                                        <?php

                                        $tamanho = 0;

                                        if ($totalCategorias > 0) {
                                            $tamanho = $c["valor"] / $totalCategorias * $circunferencia;
                                        }

                                        $cor = $cores[$indice % count($cores)];

                                        ?>

                                        <circle cx="115" cy="115" fill="none" r="74" stroke="<?= $cor ?>" stroke-width="28"
                                            stroke-dasharray="<?= $tamanho ?> <?= $circunferencia ?>"
                                            stroke-dashoffset="<?= -$deslocamento ?>" transform="rotate(-90 115 115)">
                                        </circle>

                                        <?php $deslocamento += $tamanho; ?>

                                    <?php endforeach; ?>

                                    <text font-size="15" text-anchor="middle" x="115" y="119">
                                        Despesas
                                    </text>

                                </svg>

                            </div>

                            <div class="col-sm-5">

                                <ul class="lista-legenda">

                                    <?php foreach ($categorias as $c): ?>

                                        <?php

                                        $porcentagem = 0;

                                        if ($totalCategorias > 0) {
                                            $porcentagem = $c["valor"] / $totalCategorias * 100;
                                        }

                                        ?>

                                        <li>
                                            <?= htmlspecialchars($c["nome"]) ?>

                                            <strong>
                                                <?= number_format($porcentagem, 1, ',', '.') ?>%
                                            </strong>
                                        </li>

                                    <?php endforeach; ?>

                                    <?php if (empty($categorias)): ?>

                                        <li>
                                            Nenhuma despesa neste mês.
                                        </li>

                                    <?php endif; ?>

                                </ul>

                            </div>

                        </div>

                    </article>
                </div>

            </section>

            <section aria-label="Acompanhamento financeiro" class="row g-3 mt-1">

                <div class="col-lg-4">
                    <article class="painel h-100">

                        <h2>
                            Alertas
                        </h2>

                        <ul class="lista-simples">

                            <?php foreach ($alertas as $a): ?>

                                <li>
                                    <span class="<?= $a['tipo'] == 'despesa' ? 'texto-despesa' : 'texto-receita' ?>">
                                        <?= $a['tipo'] == 'despesa' ? 'Atenção' : 'Informação' ?>
                                    </span>

                                    <?= htmlspecialchars($a['mensagem']) ?>
                                </li>

                            <?php endforeach; ?>

                            <?php if (empty($alertas)): ?>

                                <li>
                                    Nenhum alerta no momento.
                                </li>

                            <?php endif; ?>

                        </ul>

                    </article>
                </div>

                <div class="col-lg-4">
                    <article class="painel h-100">

                        <h2>
                            Próximas contas
                        </h2>

                        <ul class="lista-simples">

                            <?php foreach ($proximasContas as $conta): ?>

                                <li>
                                    <?= htmlspecialchars($conta['descricao']) ?>

                                    <span>
                                        <?= date('d/m', strtotime($conta['data'])) ?>
                                        · R$
                                        <?= number_format($conta['valor'], 2, ',', '.') ?>
                                    </span>
                                </li>

                            <?php endforeach; ?>

                            <?php if (empty($proximasContas)): ?>

                                <li>
                                    Nenhuma conta futura cadastrada.
                                </li>

                            <?php endif; ?>

                        </ul>

                    </article>
                </div>

                <div class="col-lg-4">
                    <article class="painel h-100">

                        <h2>
                            Últimas transações
                        </h2>

                        <ul class="lista-simples">

                            <?php foreach ($ultimasTransacoes as $t): ?>

                                <li>
                                    <?= htmlspecialchars($t['descricao']) ?>

                                    <span class="<?= $t['tipo'] == 'receita' ? 'texto-receita' : 'texto-despesa' ?>">

                                        <?= $t['tipo'] == 'receita' ? '+' : '-' ?>

                                        R$
                                        <?= number_format($t['valor'], 2, ',', '.') ?>

                                    </span>
                                </li>

                            <?php endforeach; ?>

                            <?php if (empty($ultimasTransacoes)): ?>

                                <li>
                                    Nenhuma transação encontrada.
                                </li>

                            <?php endif; ?>

                        </ul>

                    </article>
                </div>

            </section>
        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js">
    </script>
    <script src="js/dashboard.js">
    </script>
</body>

</html>