<?php
include_once('inc/verifica_login.php');
$id = $_SESSION['id'] ?? null;
$erro = "";
$categoria = [];

if ($id != null) {

    $url = "http://localhost/financas/api/index.php?tipo=categoria&id=" . urlencode($id);


    $resposta = file_get_contents($url);

    $dados = json_decode($resposta, true);
    if (!empty($dados['sucesso'])) {


        $categoria = $dados['categorias'] ?? [];

    }
}
if (isset($_POST['adicionar_categoria'])) {

    $icone = $_POST['icone'];
    $cor = $_POST['cor'];
    $tipo = $_POST['tipo-categoria'];
    $nome = $_POST['nome-categoria'];

    $id = $_SESSION['id'] ?? null;
    $erro = "";


    if ($id != null) {

        $url = "http://localhost/financas/api/index.php?tipo=adicionar_categoria&id=" . urlencode($id) . "&nome=" . urlencode(
            $nome
        ) . "&cor=" . urlencode($cor) . "&tipo_categoria=" . urlencode($tipo) . "&icone=" . urlencode($icone);


        $resposta = file_get_contents($url);

        $dados = json_decode($resposta ?: "{}", true);

        if (!empty($dados['sucesso'])) {
            header("Location: categorias.php");
            exit;
        } else {
            $erro = $dados['mensagem'] ?? "Erro ao editar categoria.";
        }
    }
}


if (isset($_POST['editar_categoria'])) {

    $id = $_SESSION['id'] ?? null;
    $idcategoria = $_POST['id_categoria'] ?? "";
    $icone = $_POST['icone'] ?? "";
    $cor = $_POST['cor'] ?? "";
    $tipo = $_POST['tipo-categoria'] ?? "";
    $nome = $_POST['nome-categoria'] ?? "";

    if ($id != null) {

        $url = "http://localhost/financas/api/index.php?tipo=editar_categoria&id=" . urlencode($id)
            . "&id_categoria=" . urlencode($idcategoria)
            . "&nome=" . urlencode($nome)
            . "&cor=" . urlencode($cor)
            . "&tipo_categoria=" . urlencode($tipo)
            . "&icone=" . urlencode($icone);

        $resposta = @file_get_contents($url);
        $dados = json_decode($resposta ?: "{}", true);

        if (!empty($dados['sucesso'])) {
            header("Location: categorias.php");
            exit;
        } else {
            $erro = $dados['mensagem'] ?? "Erro ao editar categoria.";
        }
    }
}


if (isset($_POST['excluir_categoria'])) {

    $id = $_SESSION['id'] ?? null;
    $idcategoria = $_POST['id_categoria'] ?? "";

    if ($id != null) {

        $url = "http://localhost/financas/api/index.php?tipo=excluir_categoria&id=" . urlencode($id)
            . "&id_categoria=" . urlencode($idcategoria);

        $resposta = @file_get_contents($url);
        $dados = json_decode($resposta ?: "{}", true);

        if (!empty($dados['sucesso'])) {
            header("Location: categorias.php");
            exit;
        } else {
            $erro = $dados['mensagem'] ?? "Erro ao excluir categoria.";
        }
    }
}


?><!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>
        Categorias | Finnova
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
            <a class="nav-link active" href="categorias.php">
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
            <a class="nav-link active" href="categorias.php">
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
                    Categorias
                </h1>
                <p>
                    Organize suas movimentações por categoria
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
                    <?= count($categoria) ?> categorias cadastradas
                </span>

                <button class="btn botao-principal" data-bs-target="#modal-categoria" data-bs-toggle="modal">
                    Nova categoria +
                </button>
            </div>
            <section class="painel mb-3">
                <div class="row g-3 align-items-center">
                    <div class="col-md-6">
                        <label class="visually-hidden" for="buscar-categorias">
                            Buscar categorias
                        </label>
                        <input class="form-control" id="buscar-categorias" placeholder="Buscar categorias" />
                    </div>
                    <div class="col-md-6">
                        <div aria-label="Filtrar categorias" class="filtros-pilula" role="group">
                            <button class="btn ativo" data-filtro="todas" type="button">
                                Todas
                            </button>
                            <button class="btn" data-filtro="despesa" type="button">
                                Despesas
                            </button>
                            <button class="btn" data-filtro="receita" type="button">
                                Receitas
                            </button>
                        </div>
                    </div>
                </div>
            </section>
            <section aria-label="Categorias" class="row g-3">
                <?php foreach ($categoria as $c): ?>
                    <div class="col-md-6 col-xl-4">
                        <article class="cartao-categoria h-100">
                            <div class="categoria-cabecalho">
                                <span class="icone-categoria cor-<?= htmlspecialchars($c['cor']) ?>">
                                    <?php
                                    $icone = "";

                                    if ($c['icone'] == "alimentacao") {

                                        $icone = '<svg class="icone-linha" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2"
                            stroke-linecap="round" stroke-linejoin="round">
                            <path d="M5 3v8M8 3v8M5 8h3M6.5 11v10M17 3c-5 2-5 10 0 10v8"/>
                        </svg>';

                                    } else if ($c['icone'] == "moradia") {

                                        $icone = '<svg class="icone-linha" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2"
                            stroke-linecap="round" stroke-linejoin="round">
                            <path d="m3 11 9-8 9 8M5 10v11h14V10M10 21v-7h4v7"/>
                        </svg>';

                                    } else if ($c['icone'] == "transporte") {

                                        $icone = '<svg class="icone-linha" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2"
                            stroke-linecap="round" stroke-linejoin="round">
                            <rect x="4" y="7" width="16" height="11" rx="2"/>
                            <path d="m7 7 2-4h6l2 4M7 18v3M17 18v3"/>
                        </svg>';

                                    } else if ($c['icone'] == "educacao") {

                                        $icone = '<svg class="icone-linha" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2"
                            stroke-linecap="round" stroke-linejoin="round">
                            <path d="m2 9 10-5 10 5-10 5L2 9zM6 12v5c4 3 8 3 12 0v-5"/>
                        </svg>';

                                    } else if ($c['icone'] == "contas") {

                                        $icone = '<svg class="icone-linha" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2"
                            stroke-linecap="round" stroke-linejoin="round">
                            <path d="M6 3h12v18l-3-2-3 2-3-2-3 2V3zM9 8h6M9 12h6"/>
                        </svg>';

                                    } else if ($c['icone'] == "renda") {

                                        $icone = '<svg class="icone-linha" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2"
                            stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="9"/>
                            <path d="M15 8c-2-2-6-1-6 2 0 4 6 1 6 5 0 3-4 4-6 2M12 5v14"/>
                        </svg>';
                                    } else if ($c['icone'] == "saude") {
                                        $icone = " <svg class='icone-linha' viewBox='0 0 24 24'
                                    fill='none' stroke='currentColor'
                                    stroke-width='2' stroke-linecap='round'
                                    stroke-linejoin='round'>
                                    <circle cx='12' cy='12' r='9'/>
                                    <path d='M12 7v10M7 12h10'/>
                                </svg>";
                                    } else if ($c['icone'] == "compras") {
                                        $icone = "  <svg class='icone-linha' viewBox='0 0 24 24' fill='none' stroke='currentColor'
                                        stroke-width='2' stroke-linecap='round' stroke-linejoin='round'>
                                        <path d='M4 8h16l-1 13H5L4 8z' />
                                        <path d='M9 9V6a3 3 0 0 1 6 0v3' />
                                    </svg>";
                                    } else if ($c['icone'] == "lazer") {
                                        $icone = "<svg class='icone-linha' viewBox='0 0 24 24' fill='none' stroke='currentColor'
                                        stroke-width='2' stroke-linecap='round' stroke-linejoin='round'>
                                        <rect x='4' y='5' width='16' height='16' rx='2' />
                                        <path d='M8 3v4M16 3v4M4 10h16M9 15l2 2 4-4' />
                                    </svg>";
                                    }

                                    ?>
                                    <?php echo $icone ?>
                                </span>
                                <div class="dropdown">
                                    <button aria-label="Ações de Alimentação" class="btn botao-opcoes"
                                        data-bs-toggle="dropdown">
                                        <svg aria-hidden="true" class="icone-linha" fill="none" stroke="currentColor"
                                            stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7"
                                            viewbox="0 0 24 24">
                                            <circle cx="12" cy="5" r="1">
                                            </circle>
                                            <circle cx="12" cy="12" r="1">
                                            </circle>
                                            <circle cx="12" cy="19" r="1">
                                            </circle>
                                        </svg>
                                    </button>
                                    <ul class="dropdown-menu dropdown-menu-end">

                                        <li>
                                            <button type="button" class="dropdown-item acao-editar" data-bs-toggle="modal"
                                                data-bs-target="#modal-editar-categoria"
                                                data-id="<?= htmlspecialchars($c['id']) ?>"
                                                data-nome="<?= htmlspecialchars($c['nome']) ?>"
                                                data-tipo="<?= htmlspecialchars($c['ds_tipo']) ?>"
                                                data-cor="<?= htmlspecialchars($c['cor']) ?>"
                                                data-icone="<?= htmlspecialchars($c['icone']) ?>">
                                                Editar
                                            </button>
                                        </li>

                                        <li>
                                            <button type="button" class="dropdown-item text-danger acao-excluir"
                                                data-bs-toggle="modal" data-bs-target="#modal-excluir-categoria"
                                                data-id="<?= htmlspecialchars($c['id']) ?>"
                                                data-nome="<?= htmlspecialchars($c['nome']) ?>">
                                                Excluir
                                            </button>
                                        </li>

                                    </ul>
                                </div>
                            </div>
                            <h3>
                                <?= htmlspecialchars($c['nome']) ?>
                            </h3>
                            <span
                                class="etiqueta <?= $c['ds_tipo'] == 'receita' ? 'etiqueta-receita' : 'etiqueta-despesa' ?>">
                                <?= htmlspecialchars($c['ds_tipo']) ?>
                            </span>

                            <div class="categoria-rodape">
                                <div>
                                    <small>
                                        Este mês
                                    </small>
                                    <strong class="<?= $c['ds_tipo'] == 'receita' ? 'texto-receita' : 'texto-despesa' ?>">
                                        R$ <?= number_format($c['valor_total'], 2, ',', '.') ?>
                                    </strong>
                                </div>
                                <span>
                                    <?= htmlspecialchars($c['quantidade_transacoes']) ?> transação
                                </span>
                            </div>
                        </article>
                    </div>
                <?php endforeach; ?>


            </section>
        </main>
    </div>

    <div class="modal fade" id="modal-categoria" tabindex="-1" aria-labelledby="titulo-modal-categoria"
        aria-hidden="true">

        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">

                <div class="modal-header">
                    <h2 class="modal-title fs-5" id="titulo-modal-categoria">
                        Nova categoria
                    </h2>

                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar">
                    </button>
                </div>

                <form method="POST" action="categorias.php">

                    <div class="modal-body">

                        <div class="grupo-campo">
                            <label for="nome-categoria">
                                Nome da categoria
                            </label>

                            <input type="text" class="form-control" id="nome-categoria" name="nome-categoria"
                                placeholder="Ex.: Saúde" maxlength="255" required>
                        </div>

                        <div class="grupo-campo">
                            <label for="tipo-categoria">Tipo</label>

                            <select class="form-select" id="tipo-categoria" name="tipo-categoria" required>

                                <option value="">Selecione</option>
                                <option value="despesa">Despesa</option>
                                <option value="receita">Receita</option>

                            </select>
                        </div>

                        <fieldset class="grupo-campo">
                            <legend class="form-label">
                                Cor
                            </legend>

                            <div class="amostras">

                                <label class="amostra cor-laranja">
                                    <input type="radio" name="cor" value="laranja" aria-label="Laranja">
                                </label>

                                <label class="amostra cor-azul">
                                    <input type="radio" name="cor" value="azul" aria-label="Azul">
                                </label>

                                <label class="amostra cor-roxo">
                                    <input type="radio" name="cor" value="roxo" aria-label="Roxo">
                                </label>

                                <label class="amostra cor-verde">
                                    <input type="radio" name="cor" value="verde" aria-label="Verde" checked>
                                </label>

                            </div>
                        </fieldset>


                        <fieldset class="grupo-campo">

                            <legend class="form-label">
                                Ícone
                            </legend>

                            <div class="amostras">

                                <label class="amostra" title="Alimentação">
                                    <input type="radio" name="icone" value="alimentacao">

                                    <svg class="icone-linha" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M5 3v8M8 3v8M5 8h3M6.5 11v10M17 3c-5 2-5 10 0 10v8" />
                                    </svg>
                                </label>


                                <label class="amostra" title="Moradia">
                                    <input type="radio" name="icone" value="moradia" aria-label="Moradia">

                                    <svg class="icone-linha" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="m3 11 9-8 9 8M5 10v11h14V10M10 21v-7h4v7" />
                                    </svg>
                                </label>


                                <label class="amostra" title="Transporte">
                                    <input type="radio" name="icone" value="transporte" aria-label="Transporte">

                                    <svg class="icone-linha" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <rect x="4" y="7" width="16" height="11" rx="2" />
                                        <path d="m7 7 2-4h6l2 4M7 18v3M17 18v3" />
                                    </svg>
                                </label>

                                <label class="amostra" title="Educação">
                                    <input type="radio" name="icone" value="educacao" aria-label="Educação">

                                    <svg class="icone-linha" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="m2 9 10-5 10 5-10 5L2 9zM6 12v5c4 3 8 3 12 0v-5" />
                                    </svg>
                                </label>


                                <label class="amostra" title="Contas">
                                    <input type="radio" name="icone" value="contas" aria-label="Contas">

                                    <svg class="icone-linha" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M6 3h12v18l-3-2-3 2-3-2-3 2V3zM9 8h6M9 12h6" />
                                    </svg>
                                </label>

                                <label class="amostra" title="Renda">
                                    <input type="radio" name="icone" value="renda" aria-label="Renda">

                                    <svg class="icone-linha" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <circle cx="12" cy="12" r="9" />
                                        <path d="M15 8c-2-2-6-1-6 2 0 4 6 1 6 5 0 3-4 4-6 2M12 5v14" />
                                    </svg>
                                </label>


                                <label class="amostra" title="Saúde">
                                    <input type="radio" name="icone" value="saude" aria-label="Saúde">

                                    <svg class="icone-linha" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <circle cx="12" cy="12" r="9" />
                                        <path d="M12 7v10M7 12h10" />
                                    </svg>
                                </label>


                                <label class="amostra" title="Compras">
                                    <input type="radio" name="icone" value="compras" aria-label="Compras">

                                    <svg class="icone-linha" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M4 8h16l-1 13H5L4 8z" />
                                        <path d="M9 9V6a3 3 0 0 1 6 0v3" />
                                    </svg>
                                </label>


                                <label class="amostra" title="Lazer">
                                    <input type="radio" name="icone" value="lazer" aria-label="Lazer">

                                    <svg class="icone-linha" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <rect x="4" y="5" width="16" height="16" rx="2" />
                                        <path d="M8 3v4M16 3v4M4 10h16M9 15l2 2 4-4" />
                                    </svg>
                                </label>

                            </div>
                        </fieldset>

                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
                            Cancelar
                        </button>

                        <button type="submit" name="adicionar_categoria" class="btn botao-principal">
                            Salvar categoria
                        </button>
                    </div>

                </form>

            </div>
        </div>
    </div>

    <div class="modal fade" id="modal-excluir-categoria" tabindex="-1" aria-hidden="true">

        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">

                <div class="modal-header">
                    <h2 class="modal-title fs-5">
                        Excluir categoria
                    </h2>

                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar">
                    </button>
                </div>

                <form method="POST" action="categorias.php">

                    <input type="hidden" name="id_categoria" id="excluir-id-categoria">

                    <div class="modal-body">
                        <p>
                            Tem certeza que deseja excluir a categoria
                            <strong id="excluir-nome-categoria"></strong>?
                        </p>

                        <small class="text-muted">
                            Essa ação não poderá ser desfeita.
                        </small>
                    </div>

                    <div class="modal-footer">

                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
                            Cancelar
                        </button>

                        <button type="submit" name="excluir_categoria" class="btn btn-danger">
                            Excluir categoria
                        </button>

                    </div>

                </form>
            </div>
        </div>
    </div>


    <div class="modal fade" id="modal-editar-categoria" tabindex="-1" aria-labelledby="titulo-editar-categoria"
        aria-hidden="true">

        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">

                <div class="modal-header">
                    <h2 class="modal-title fs-5" id="titulo-editar-categoria">
                        Editar categoria
                    </h2>

                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar">
                    </button>
                </div>

                <form method="POST" action="categorias.php">

                    <input type="hidden" name="id_categoria" id="editar-id-categoria">

                    <div class="modal-body">

                        <div class="grupo-campo">
                            <label for="editar-nome-categoria">
                                Nome da categoria
                            </label>

                            <input type="text" class="form-control" id="editar-nome-categoria" name="nome-categoria"
                                placeholder="Ex.: Saúde" maxlength="255" required>
                        </div>

                        <div class="grupo-campo">
                            <label for="editar-tipo-categoria">
                                Tipo
                            </label>

                            <select class="form-select" id="editar-tipo-categoria" name="tipo-categoria" required>

                                <option value="">Selecione</option>
                                <option value="despesa">Despesa</option>
                                <option value="receita">Receita</option>

                            </select>
                        </div>

                        <fieldset class="grupo-campo">
                            <legend class="form-label">Cor</legend>

                            <div class="amostras">

                                <label class="amostra cor-laranja">
                                    <input type="radio" name="cor" value="laranja" aria-label="Laranja" required>
                                </label>

                                <label class="amostra cor-azul">
                                    <input type="radio" name="cor" value="azul" aria-label="Azul">
                                </label>

                                <label class="amostra cor-roxo">
                                    <input type="radio" name="cor" value="roxo" aria-label="Roxo">
                                </label>

                                <label class="amostra cor-verde">
                                    <input type="radio" name="cor" value="verde" aria-label="Verde">
                                </label>

                            </div>
                        </fieldset>

                        <fieldset class="grupo-campo">
                            <legend class="form-label">Ícone</legend>

                            <div class="amostras">

                                <label class="amostra" title="Alimentação">
                                    <input type="radio" name="icone" value="alimentacao" required>

                                    <svg class="icone-linha" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M5 3v8M8 3v8M5 8h3M6.5 11v10M17 3c-5 2-5 10 0 10v8" />
                                    </svg>
                                </label>

                                <label class="amostra" title="Moradia">
                                    <input type="radio" name="icone" value="moradia">

                                    <svg class="icone-linha" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="m3 11 9-8 9 8M5 10v11h14V10M10 21v-7h4v7" />
                                    </svg>
                                </label>

                                <label class="amostra" title="Transporte">
                                    <input type="radio" name="icone" value="transporte">

                                    <svg class="icone-linha" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <rect x="4" y="7" width="16" height="11" rx="2" />
                                        <path d="m7 7 2-4h6l2 4M7 18v3M17 18v3" />
                                    </svg>
                                </label>

                                <label class="amostra" title="Educação">
                                    <input type="radio" name="icone" value="educacao">

                                    <svg class="icone-linha" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="m2 9 10-5 10 5-10 5L2 9zM6 12v5c4 3 8 3 12 0v-5" />
                                    </svg>
                                </label>

                                <label class="amostra" title="Contas">
                                    <input type="radio" name="icone" value="contas">

                                    <svg class="icone-linha" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M6 3h12v18l-3-2-3 2-3-2-3 2V3zM9 8h6M9 12h6" />
                                    </svg>
                                </label>

                                <label class="amostra" title="Renda">
                                    <input type="radio" name="icone" value="renda">

                                    <svg class="icone-linha" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <circle cx="12" cy="12" r="9" />
                                        <path d="M15 8c-2-2-6-1-6 2 0 4 6 1 6 5 0 3-4 4-6 2M12 5v14" />
                                    </svg>
                                </label>

                                <label class="amostra" title="Saúde">
                                    <input type="radio" name="icone" value="saude">

                                    <svg class="icone-linha" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <circle cx="12" cy="12" r="9" />
                                        <path d="M12 7v10M7 12h10" />
                                    </svg>
                                </label>

                                <label class="amostra" title="Compras">
                                    <input type="radio" name="icone" value="compras">

                                    <svg class="icone-linha" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M4 8h16l-1 13H5L4 8z" />
                                        <path d="M9 9V6a3 3 0 0 1 6 0v3" />
                                    </svg>
                                </label>

                                <label class="amostra" title="Lazer">
                                    <input type="radio" name="icone" value="lazer">

                                    <svg class="icone-linha" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                        stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <rect x="4" y="5" width="16" height="16" rx="2" />
                                        <path d="M8 3v4M16 3v4M4 10h16M9 15l2 2 4-4" />
                                    </svg>
                                </label>

                            </div>
                        </fieldset>

                    </div>

                    <div class="modal-footer">

                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
                            Cancelar
                        </button>

                        <button type="submit" name="editar_categoria" class="btn botao-principal">
                            Salvar alterações
                        </button>

                    </div>

                </form>

            </div>
        </div>
    </div>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js">
    </script>
    <script>
        const modalEditar = document.getElementById('modal-editar-categoria');

        modalEditar.addEventListener('show.bs.modal', function (evento) {

            const botao = evento.relatedTarget;

            const id = botao.getAttribute('data-id');
            const nome = botao.getAttribute('data-nome');
            const tipo = botao.getAttribute('data-tipo');
            const cor = botao.getAttribute('data-cor');
            const icone = botao.getAttribute('data-icone');

            document.getElementById('editar-id-categoria').value = id;
            document.getElementById('editar-nome-categoria').value = nome;
            document.getElementById('editar-tipo-categoria').value = tipo;

            const formulario = modalEditar.querySelector('form');

            const campoCor = formulario.querySelector(
                'input[name="cor"][value="' + cor + '"]'
            );

            const campoIcone = formulario.querySelector(
                'input[name="icone"][value="' + icone + '"]'
            );

            formulario.querySelectorAll('input[type="radio"]').forEach(function (campo) {
                campo.checked = false;
            });

            if (campoCor) {
                campoCor.checked = true;
            }

            if (campoIcone) {
                campoIcone.checked = true;
            }

        });


        const modalExcluir = document.getElementById('modal-excluir-categoria');

        modalExcluir.addEventListener('show.bs.modal', function (evento) {

            const botao = evento.relatedTarget;

            const id = botao.getAttribute('data-id');
            const nome = botao.getAttribute('data-nome');

            document.getElementById('excluir-id-categoria').value = id;
            document.getElementById('excluir-nome-categoria').textContent = nome;

        });

    </script>
    <script src="js/dashboard.js">
    </script>
</body>

</html>