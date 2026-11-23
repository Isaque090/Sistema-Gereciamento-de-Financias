<?php

include_once('inc/verifica_login.php');

$id = $_SESSION['id'] ?? null;
$erro = "";
$categorias = [];

if (isset($_POST['editar_orcamento'])) {

    $idorcamento = $_POST['id_orcamento'] ?? "";
    $categoria = $_POST['categoria-orcamento'] ?? "";
    $limite = $_POST['limite-orcamento'] ?? "";
    $mes = $_POST['mes-orcamento'] ?? "";
    $ano = $_POST['ano-orcamento'] ?? "";

    $url = "http://localhost/financas/api/index.php?tipo=editar_orcamento"
        . "&id=" . urlencode($id)
        . "&id_orcamento=" . urlencode($idorcamento)
        . "&categoria=" . urlencode($categoria)
        . "&limite=" . urlencode($limite)
        . "&mes=" . urlencode($mes)
        . "&ano=" . urlencode($ano);

    $resposta = @file_get_contents($url);

    if ($resposta !== false) {

        $dados = json_decode($resposta, true);

        if (!empty($dados['sucesso'])) {

            header("Location: orcamentos.php");
            exit;

        } else {

            $erro = $dados['mensagem'] ?? "Erro ao editar orçamento.";
        }

    } else {

        $erro = "Não foi possível conectar à API.";
    }
}

if (isset($_POST['excluir_orcamento'])) {

    $idorcamento = $_POST['id_orcamento'] ?? "";

    $url = "http://localhost/financas/api/index.php?tipo=excluir_orcamento"
        . "&id=" . urlencode($id)
        . "&id_orcamento=" . urlencode($idorcamento);

    $resposta = @file_get_contents($url);

    if ($resposta !== false) {

        $dados = json_decode($resposta, true);

        if (!empty($dados['sucesso'])) {

            header("Location: orcamentos.php");
            exit;

        } else {

            $erro = $dados['mensagem'] ?? "Erro ao excluir orçamento.";
        }

    } else {

        $erro = "Não foi possível conectar à API.";
    }
}

if ($id != null) {

    $url = "http://localhost/financas/api/index.php?tipo=categoria&id=" . urlencode($id);

    $resposta = @file_get_contents($url);

    if ($resposta !== false) {

        $dados = json_decode($resposta, true);

        if (!empty($dados['sucesso'])) {
            $categorias = $dados['categorias'] ?? [];
        }
    }
}
if (isset($_POST['adicionar_orcamento'])) {

    $categoria = $_POST['categoria-orcamento'] ?? "";
    $limite = $_POST['limite-orcamento'] ?? "";
    $mes = $_POST['mes-orcamento'] ?? "";
    $ano = $_POST['ano-orcamento'] ?? "";


    $url = "http://localhost/financas/api/index.php?tipo=adicionar_orcamento"
        . "&id=" . urlencode($id)
        . "&categoria=" . urlencode($categoria)
        . "&limite=" . urlencode($limite)
        . "&mes=" . urlencode($mes)
        . "&ano=" . urlencode($ano);
    $resposta = @file_get_contents($url);

    if ($resposta !== false) {

        $dados = json_decode($resposta, true);


    } else {

        $erro = "Não foi possível conectar à API.";
    }
}


?><!DOCTYPE php>
<php lang="pt-BR">

    <head>
        <meta charset="utf-8" />
        <meta content="width=device-width, initial-scale=1.0" name="viewport" />
        <title>
            Orçamentos | Finnova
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
                <a class="nav-link" href="dashboard.php">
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
                <a class="nav-link active" href="orcamentos.php">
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
                <a class="nav-link" href="dashboard.php">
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
                <a class="nav-link active" href="orcamentos.php">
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
                        Orçamentos
                    </h1>
                    <p>
                        Defina limites e acompanhe seus gastos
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
                        Limites por categoria no período
                    </span>
                    <button class="btn botao-principal" data-bs-target="#modal-orcamento" data-bs-toggle="modal">
                        Novo orçamento +
                    </button>
                </div>

                <?php

                $id = $_SESSION['id'] ?? null;
                $orcamento = [];

                $totalPlanejado = 0;
                $totalGasto = 0;
                $disponivel = 0;

                if ($id != null) {

                    $url = "http://localhost/financas/api/index.php?tipo=orcamentos&id=" . urlencode($id);

                    $resposta = @file_get_contents($url);

                    if ($resposta !== false) {

                        $dados = json_decode($resposta, true);

                        if (!empty($dados['sucesso'])) {

                            $orcamento = $dados['orcamento'] ?? [];

                            foreach ($orcamento as $o) {

                                $totalPlanejado += $o["valor_limite"];
                                $totalGasto += $o["valor_gasto"];

                            }

                            $disponivel = $totalPlanejado - $totalGasto;
                        }
                    }
                }

                ?>

                <section aria-label="Resumo de orçamentos" class="row g-3 mb-3">
                    <div class="col-md-4">
                        <article class="cartao-resumo">
                            <p>
                                Total planejado
                            </p>
                            <strong>
                                R$ <?= number_format($totalPlanejado, 2, ',', '.') ?>
                            </strong>
                        </article>
                    </div>

                    <div class="col-md-4">
                        <article class="cartao-resumo">
                            <p>
                                Total gasto
                            </p>
                            <strong>
                                R$ <?= number_format($totalGasto, 2, ',', '.') ?>
                            </strong>
                        </article>
                    </div>

                    <div class="col-md-4">
                        <article class="cartao-resumo">
                            <p>
                                Disponível
                            </p>
                            <strong class="<?= $disponivel < 0 ? 'texto-despesa' : 'texto-receita' ?>">
                                R$ <?= number_format($disponivel, 2, ',', '.') ?>
                            </strong>
                        </article>
                    </div>
                </section>

                <section aria-label="Orçamentos" class="row g-3">


                    <?php foreach ($orcamento as $o): ?>

                        <?php

                        $limite = $o["valor_limite"];
                        $gasto = $o["valor_gasto"] ?? 0;
                        $meses = [
                            1 => "Janeiro",
                            2 => "Fevereiro",
                            3 => "Março",
                            4 => "Abril",
                            5 => "Maio",
                            6 => "Junho",
                            7 => "Julho",
                            8 => "Agosto",
                            9 => "Setembro",
                            10 => "Outubro",
                            11 => "Novembro",
                            12 => "Dezembro"
                        ];

                        $mes = $meses[$o["mes"]] ?? "Mês inválido";
                        $ano = $o["ano"];
                        $porcentagem = 0;

                        if ($limite > 0) {
                            $porcentagem = round(($gasto / $limite) * 100);
                        }

                        $largura = $porcentagem;
                        $classe = "";

                        if ($porcentagem > 100) {

                            $largura = 100;
                            $classe = "excedido";

                        } else if ($porcentagem == 100) {

                            $classe = "atencao";

                        }

                        if ($largura < 0) {
                            $largura = 0;
                        }

                        ?>


                        <div class="col-lg-4">
                            <article class="painel h-100">

                                <div class="d-flex justify-content-between align-items-start mb-3">

                                    <h2 class="mb-0">
                                        <?= htmlspecialchars($o["categoria"]) ?>
                                    </h2>

                                    <div class="dropdown">

                                        <button type="button" class="btn botao-opcoes" data-bs-toggle="dropdown"
                                            aria-label="Ações do orçamento">

                                            <svg class="icone-linha" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                stroke-width="1.7" aria-hidden="true">

                                                <circle cx="12" cy="5" r="1"></circle>
                                                <circle cx="12" cy="12" r="1"></circle>
                                                <circle cx="12" cy="19" r="1"></circle>

                                            </svg>
                                        </button>

                                        <ul class="dropdown-menu dropdown-menu-end">

                                            <li>
                                                <button type="button" class="dropdown-item" data-bs-toggle="modal"
                                                    data-bs-target="#modal-editar-orcamento"
                                                    data-id="<?= htmlspecialchars($o['id']) ?>"
                                                    data-limite="<?= htmlspecialchars($o['valor_limite']) ?>"
                                                    data-mes="<?= htmlspecialchars($o['mes']) ?>"
                                                    data-ano="<?= htmlspecialchars($o['ano']) ?>">
                                                    Editar
                                                </button>
                                            </li>

                                            <li>
                                                <button type="button" class="dropdown-item text-danger"
                                                    data-bs-toggle="modal" data-bs-target="#modal-excluir-orcamento"
                                                    data-id="<?= htmlspecialchars($o['id']) ?>"
                                                    data-categoria="<?= htmlspecialchars($o['categoria']) ?>">
                                                    Excluir
                                                </button>
                                            </li>

                                        </ul>
                                    </div>
                                </div>


                                <p class="texto-apoio">
                                    <?= $mes ?> de
                                    <?= $ano ?>
                                </p>


                                <div class="detalhes-cartao">
                                    <div>
                                        <small>
                                            Planejado
                                        </small>
                                        <strong>
                                            R$ <?= number_format($limite, 2, ',', '.') ?>
                                        </strong>
                                    </div>

                                    <div>
                                        <small>
                                            Gasto
                                        </small>
                                        <strong class="texto-despesa">
                                            R$ <?= number_format($gasto, 2, ',', '.') ?>
                                        </strong>
                                    </div>
                                </div>

                                <div aria-label="Uso do orçamento de <?= htmlspecialchars($o['categoria']) ?>"
                                    aria-valuemax="100" aria-valuemin="0" aria-valuenow="<?= $largura ?>"
                                    class="barra-progresso" role="progressbar">
                                    <span class="<?= $classe ?>" style="width:<?= $largura ?>%"></span>
                                </div>

                                <p class="texto-apoio mt-2 mb-0">
                                    <?= $porcentagem ?>% do limite utilizado
                                </p>
                            </article>
                        </div>

                    <?php endforeach; ?>

                    <?php if (empty($orcamento)): ?>
                        <div class="col-12">
                            <p class="texto-apoio">
                                Nenhum orçamento encontrado.
                            </p>
                        </div>
                    <?php endif; ?>

                </section>

            </main>
        </div>
        <div aria-hidden="true" aria-labelledby="titulo-modal-orcamento" class="modal fade" id="modal-orcamento"
            tabindex="-1">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h2 class="modal-title fs-5" id="titulo-modal-orcamento">
                            Novo orçamento
                        </h2>
                        <button aria-label="Fechar" class="btn-close" data-bs-dismiss="modal" type="button">
                        </button>
                    </div>

                    <form class="formulario" action="orcamentos.php" method="POST">

                        <div class="modal-body">

                            <?php if ($erro != ""): ?>
                                <div class="alert alert-danger">
                                    <?= htmlspecialchars($erro) ?>
                                </div>
                            <?php endif; ?>

                            <div class="grupo-campo">
                                <label for="categoria-orcamento">Categoria</label>

                                <select class="form-select" id="categoria-orcamento" name="categoria-orcamento"
                                    required>

                                    <option value="">Selecione</option>

                                    <?php foreach ($categorias as $c): ?>

                                        <?php if (
                                            $c['ds_tipo'] == 'despesa' &&
                                            $c['ds_status'] == 'ativo'
                                        ): ?>

                                            <option value="<?= $c['id'] ?>">
                                                <?= htmlspecialchars($c['nome']) ?>
                                            </option>

                                        <?php endif; ?>

                                    <?php endforeach; ?>

                                </select>
                            </div>

                            <div class="grupo-campo">
                                <label for="limite-orcamento">Valor limite</label>

                                <input class="form-control" id="limite-orcamento" name="limite-orcamento" type="number"
                                    min="0.01" step="0.01" placeholder="0,00" required>
                            </div>

                            <div class="grupo-campo">
                                <label for="mes-orcamento">Mês</label>

                                <select class="form-select" id="mes-orcamento" name="mes-orcamento" required>

                                    <option value="">Selecione</option>

                                    <?php
                                    $meses = [
                                        1 => "Janeiro",
                                        2 => "Fevereiro",
                                        3 => "Março",
                                        4 => "Abril",
                                        5 => "Maio",
                                        6 => "Junho",
                                        7 => "Julho",
                                        8 => "Agosto",
                                        9 => "Setembro",
                                        10 => "Outubro",
                                        11 => "Novembro",
                                        12 => "Dezembro"
                                    ];

                                    foreach ($meses as $numero => $nome):
                                        ?>
                                        <option value="<?= $numero ?>" <?= $numero == date('n') ? 'selected' : '' ?>>
                                            <?= $nome ?>
                                        </option>
                                    <?php endforeach; ?>

                                </select>
                            </div>

                            <div class="grupo-campo">
                                <label for="ano-orcamento">Ano</label>

                                <input class="form-control" type="number" id="ano-orcamento" name="ano-orcamento"
                                    min="2000" max="2100" value="<?= date('Y') ?>" required>
                            </div>

                        </div>

                        <div class="modal-footer">

                            <button class="btn btn-outline-secondary" data-bs-dismiss="modal" type="button">
                                Cancelar
                            </button>

                            <button class="btn botao-principal" type="submit" name="adicionar_orcamento">
                                Salvar
                            </button>

                        </div>

                    </form>
                </div>
            </div>
        </div>

        <div class="modal fade" id="modal-editar-orcamento" tabindex="-1">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">

                    <div class="modal-header">
                        <h2 class="modal-title fs-5">
                            Editar orçamento
                        </h2>

                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar">
                        </button>
                    </div>

                    <form class="formulario" action="orcamentos.php" method="POST">

                        <div class="modal-body">

                            <input type="hidden" name="id_orcamento" id="editar-id-orcamento">

                            <div class="grupo-campo">
                                <label for="editar-categoria-orcamento">
                                    Categoria
                                </label>

                                <select class="form-select" id="editar-categoria-orcamento" name="categoria-orcamento"
                                    required>

                                    <option value="">Selecione</option>

                                    <?php foreach ($categorias as $c): ?>

                                        <?php if (
                                            $c['ds_tipo'] == 'despesa' &&
                                            $c['ds_status'] == 'ativo'
                                        ): ?>

                                            <option value="<?= htmlspecialchars($c['id']) ?>">
                                                <?= htmlspecialchars($c['nome']) ?>
                                            </option>

                                        <?php endif; ?>

                                    <?php endforeach; ?>

                                </select>
                            </div>

                            <div class="grupo-campo">
                                <label for="editar-limite-orcamento">
                                    Valor limite
                                </label>

                                <input class="form-control" type="number" id="editar-limite-orcamento"
                                    name="limite-orcamento" min="0.01" step="0.01" required>
                            </div>

                            <div class="grupo-campo">
                                <label for="editar-mes-orcamento">
                                    Mês
                                </label>

                                <select class="form-select" id="editar-mes-orcamento" name="mes-orcamento" required>

                                    <option value="">Selecione</option>

                                    <?php
                                    $meses = [
                                        1 => "Janeiro",
                                        2 => "Fevereiro",
                                        3 => "Março",
                                        4 => "Abril",
                                        5 => "Maio",
                                        6 => "Junho",
                                        7 => "Julho",
                                        8 => "Agosto",
                                        9 => "Setembro",
                                        10 => "Outubro",
                                        11 => "Novembro",
                                        12 => "Dezembro"
                                    ];

                                    foreach ($meses as $numero => $nome):
                                        ?>

                                        <option value="<?= $numero ?>">
                                            <?= $nome ?>
                                        </option>

                                    <?php endforeach; ?>

                                </select>
                            </div>

                            <div class="grupo-campo">
                                <label for="editar-ano-orcamento">
                                    Ano
                                </label>

                                <input class="form-control" type="number" id="editar-ano-orcamento" name="ano-orcamento"
                                    min="2000" max="2100" required>
                            </div>

                        </div>

                        <div class="modal-footer">

                            <button class="btn btn-outline-secondary" type="button" data-bs-dismiss="modal">
                                Cancelar
                            </button>

                            <button class="btn botao-principal" type="submit" name="editar_orcamento">
                                Salvar alterações
                            </button>

                        </div>

                    </form>
                </div>
            </div>
        </div>

        <div class="modal fade" id="modal-excluir-orcamento" tabindex="-1">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">

                    <div class="modal-header">
                        <h2 class="modal-title fs-5">
                            Excluir orçamento
                        </h2>

                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar">
                        </button>
                    </div>

                    <form class="formulario" action="orcamentos.php" method="POST">

                        <div class="modal-body">

                            <input type="hidden" name="id_orcamento" id="excluir-id-orcamento">

                            <p>
                                Tem certeza que deseja excluir o orçamento de
                                <strong id="excluir-categoria-orcamento"></strong>?
                            </p>

                            <p class="texto-apoio mb-0">
                                Esta ação não poderá ser desfeita.
                                As transações da categoria não serão excluídas.
                            </p>

                        </div>

                        <div class="modal-footer">

                            <button class="btn btn-outline-secondary" type="button" data-bs-dismiss="modal">
                                Cancelar
                            </button>

                            <button class="btn btn-danger" type="submit" name="excluir_orcamento">
                                Excluir
                            </button>

                        </div>

                    </form>
                </div>
            </div>
        </div>

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js">
        </script>
        <script>
            const modalEditarOrcamento = document.getElementById('modal-editar-orcamento');

            modalEditarOrcamento.addEventListener('show.bs.modal', function (evento) {

                const botao = evento.relatedTarget;

                document.getElementById('editar-id-orcamento').value =
                    botao.getAttribute('data-id');

                document.getElementById('editar-categoria-orcamento').value =
                    botao.getAttribute('data-categoria');

                document.getElementById('editar-limite-orcamento').value =
                    botao.getAttribute('data-limite');

                document.getElementById('editar-mes-orcamento').value =
                    botao.getAttribute('data-mes');

                document.getElementById('editar-ano-orcamento').value =
                    botao.getAttribute('data-ano');

            });


            const modalExcluirOrcamento = document.getElementById('modal-excluir-orcamento');

            modalExcluirOrcamento.addEventListener('show.bs.modal', function (evento) {

                const botao = evento.relatedTarget;

                document.getElementById('excluir-id-orcamento').value =
                    botao.getAttribute('data-id');

                document.getElementById('excluir-categoria-orcamento').textContent =
                    botao.getAttribute('data-categoria');

            });
        </script>
        <script src="js/dashboard.js">
        </script>
    </body>
</php>