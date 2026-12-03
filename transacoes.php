<?php

include_once('inc/verifica_login.php');

ini_set('default_socket_timeout', 5);


$id = $_SESSION['id'] ?? null;
$cartoes = [];
$erro = "";

if ($id != null) {

    $url = "https://api-41z2.onrender.com/index.php?tipo=cartoes&id=" . urlencode($id);

    $resposta = @file_get_contents($url);

    if ($resposta !== false) {

        $dados = json_decode($resposta, true);

        if (!empty($dados['sucesso'])) {
            $cartoes = $dados['cartoes'] ?? [];
        }
    }
}



$id = $_SESSION['id'] ?? null;

$saldo = 0;
$receitas = 0;
$despesas = 0;

if ($id != null) {


    $url = "https://api-41z2.onrender.com/index.php?tipo=saldo&id=" . urlencode($id);

    $resposta = @file_get_contents($url);

    if ($resposta !== false) {

        $dados = json_decode($resposta, true);

        if (!empty($dados['sucesso'])) {
            $saldo = $dados['saldo'] ?? 0;
        }
    }


    $url = "https://api-41z2.onrender.com/index.php?tipo=resumo_mensal&id=" . urlencode($id);

    $resposta = @file_get_contents($url);

    if ($resposta !== false) {

        $dados = json_decode($resposta, true);

        if (!empty($dados['sucesso'])) {
            $receitas = $dados['receitas'] ?? 0;
            $despesas = $dados['despesas'] ?? 0;
        }
    }
}

if (isset($_POST['editar_transacao'])) {

    $idtransacao = $_POST['id_transacao'] ?? "";
    $tipo = $_POST['tipo-transacao'] ?? "";
    $descricao = trim($_POST['descricao-transacao'] ?? "");
    $valor = $_POST['valor-transacao'] ?? "";
    $categoria = $_POST['categoria-transacao'] ?? "";
    $data = $_POST['data-transacao'] ?? "";
    $formaPagamento = $_POST['forma-pagamento'] ?? "dinheiro";
    $idcartao = $_POST['id_cartao'] ?? "";

    $url = "https://api-41z2.onrender.com/index.php?tipo=editar_transacao"
        . "&id=" . urlencode($id)
        . "&id_transacao=" . urlencode($idtransacao)
        . "&tipo_transacao=" . urlencode($tipo)
        . "&descricao=" . urlencode($descricao)
        . "&valor=" . urlencode($valor)
        . "&categoria=" . urlencode($categoria)
        . "&data=" . urlencode($data)
        . "&forma_pagamento=" . urlencode($formaPagamento)
        . "&id_cartao=" . urlencode($idcartao);

    $resposta = @file_get_contents($url);

    if ($resposta !== false) {

        $dados = json_decode($resposta, true);

        if (!empty($dados['sucesso'])) {

            header("Location: transacoes.php");
            exit;

        } else {

            $erro = $dados['mensagem'] ?? "Erro ao editar transação.";
        }
    }
}

if (isset($_POST['excluir_transacao'])) {

    $idtransacao = $_POST['id_transacao'] ?? "";

    $url = "https://api-41z2.onrender.com/index.php?tipo=excluir_transacao"
        . "&id=" . urlencode($id)
        . "&id_transacao=" . urlencode($idtransacao);

    $resposta = @file_get_contents($url);

    if ($resposta !== false) {

        $dados = json_decode($resposta, true);

        if (!empty($dados['sucesso'])) {

            header("Location: transacoes.php");
            exit;

        } else {

            $erro = $dados['mensagem'] ?? "Erro ao excluir transação.";
        }
    }
}


$categorias = [];

if ($id != null) {

    $url = "https://api-41z2.onrender.com/index.php?tipo=categoria&id=" . urlencode($id);

    $resposta = @file_get_contents($url);

    if ($resposta !== false) {
        $dados = json_decode($resposta, true);

        if (!empty($dados['sucesso'])) {
            $categorias = $dados['categorias'] ?? [];
        }
    }
}

if (isset($_POST['adicionar_transacao'])) {

    $tipo = $_POST['tipo-transacao'] ?? "";
    $descricao = trim($_POST['descricao-transacao'] ?? "");
    $valor = $_POST['valor-transacao'] ?? "";
    $categoria = $_POST['categoria-transacao'] ?? "";
    $data = $_POST['data-transacao'] ?? "";
    $formaPagamento = $_POST['forma-pagamento'] ?? "dinheiro";
    $idcartao = $_POST['id_cartao'] ?? "";

    $url = "https://api-41z2.onrender.com/index.php?tipo=adicionar_transacao"
        . "&id=" . urlencode($id)
        . "&tipo_transacao=" . urlencode($tipo)
        . "&descricao=" . urlencode($descricao)
        . "&valor=" . urlencode($valor)
        . "&categoria=" . urlencode($categoria)
        . "&data=" . urlencode($data) . "&forma_pagamento=" . urlencode($formaPagamento)
        . "&id_cartao=" . urlencode($idcartao);
    ;

    $resposta = @file_get_contents($url);

    if ($resposta !== false) {

        $dados = json_decode($resposta, true);

        if (!empty($dados['sucesso'])) {

            header("Location: transacoes.php");
            exit;

        } else {

            $erro = $dados['mensagem'] ?? "Erro ao adicionar transação.";
        }


    }
}
$transacoes = [];

if ($id != null) {
    $url = "https://api-41z2.onrender.com/index.php?tipo=transacoes&id=" . urlencode($id);
    $resposta = @file_get_contents($url);

    if ($resposta !== false) {
        $dados = json_decode($resposta, true);
        if (!empty($dados['sucesso'])) {
            $transacoes = $dados['transacoes'] ?? [];
        } else {
            $erro = $dados['mensagem'] ?? "Erro ao buscar transações.";
        }
    } else {
        $erro = "Erro ao conectar com a API.";
    }
}

$tema = $_COOKIE['tema'] ?? 'claro';

 $pasta = $tema == 'escuro' ? 'escura' : 'clara';


?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>
        Transações | Finnova
    </title>
    <link href="https://fonts.googleapis.com" rel="preconnect" />
    <link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect" />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&amp;display=swap"
        rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
   <link href="css/<?= $pasta ?>/dashboard.css" rel="stylesheet" />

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
            <a class="nav-link active" href="transacoes.php">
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
            <a class="nav-link mt-4" href="inc/sair.php">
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
            <a class="nav-link active" href="transacoes.php">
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
        <a class="sair" href="inc/sair.php">
            <svg aria-hidden="true" class="icone-linha" fill="none" stroke="currentColor" stroke-linecap="round"
                stroke-linejoin="round" stroke-width="1.7" viewbox="0 0 24 24">
                <path d="M10 4H5a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h5M14 8l4 4-4 4M9 12h9">
                </path>
            </svg>
            Sair
        </a>
    </aside>
    <div class="area-principal">
       <?php
$titulo = "Transações";
$subtitulo = "Gerencie suas receitas e despesas";

include_once('inc/navbar.php');
?>
        <main class="conteudo-principal">
            <div class="acoes-pagina">
                <span>
                    Visão geral das suas finanças
                </span>
                <button class="btn botao-principal" data-bs-target="#modal-transacao" data-bs-toggle="modal">
                    Nova transação +
                </button>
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
            <section class="painel">
                <h2>
                    Movimentações
                </h2>
                <form class="row g-2 filtros" role="search" id="form-filtros">
                    <div class="col-md-5">
                        <label class="visually-hidden" for="buscar-transacoes">Buscar transações</label>
                        <input class="form-control" id="buscar-transacoes" name="busca" placeholder="Buscar transações" />
                    </div>
                    <div class="col-md-3">
                        <label class="visually-hidden" for="filtro-categoria">Categoria</label>
                        <select class="form-select" id="filtro-categoria" name="categoria">
                            <option value="">Todas as categorias</option>
                            <?php foreach ($categorias as $c): ?>
                                <option value="<?= htmlspecialchars($c['nome']) ?>">
                                    <?= htmlspecialchars($c['nome']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="visually-hidden" for="filtro-tipo">Tipo</label>
                        <select class="form-select" id="filtro-tipo" name="tipo">
                            <option value="">Todos os tipos</option>
                            <option value="despesa">Despesa</option>
                            <option value="receita">Receita</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="visually-hidden" for="filtro-periodo">Período</label>
                        <select class="form-select" id="filtro-periodo" name="periodo">
                            <option value="todos">Todo o período</option>
                            <option value="mes">Este mês</option>
                            <option value="3meses">Últimos 3 meses</option>
                        </select>
                    </div>
                    <div class="col-12 d-flex gap-2">
                        <button class="btn botao-principal" type="submit">Filtrar</button>
                        <a class="btn btn-outline-secondary" href="#" id="limpar-filtros">Limpar</a>
                    </div>
                </form>
                <?php if ($erro != ''): ?>
                    <div class="alert alert-danger"><?= htmlspecialchars($erro) ?></div>
                <?php endif; ?>
                <div class="table-responsive">
<table class="table tabela-transacoes">
                            <thead>
                                <tr>
                                    <th>Data</th>
                                    <th>Descrição</th>
                                    <th>Categoria</th>
                                    <th>Tipo</th>
                                    <th>Metodo</th>
                                    <th class="text-end">Valor</th>
                                    <th>Ações</th>
                                </tr>
                            </thead>
                            <tbody id="lista-transacoes">
                            <?php foreach ($transacoes as $t): ?>

                                <?php
                                $tipo = $t['tipo'];
                                $receita = $tipo == 'receita';

                                $classeTipo = $receita ? 'etiqueta-receita' : 'etiqueta-despesa';
                                $classeValor = $receita ? 'texto-receita' : 'texto-despesa';
                                $sinal = $receita ? '+' : '-';
                                ?>

                                <tr data-transacao="1" data-tipo="<?= htmlspecialchars($t['tipo']) ?>" data-categoria="<?= htmlspecialchars($t['categoria'] ?? '') ?>" data-data="<?= htmlspecialchars(substr($t['dt_transacao'], 0, 10)) ?>">
                                    <td>
                                        <?= htmlspecialchars(date('d/m/Y', strtotime($t['dt_transacao']))) ?>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars($t['ds_transacao']) ?>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars($t['categoria'] ?? 'Sem categoria') ?>
                                    </td>

                                    <td>
                                        <span class="etiqueta <?= $classeTipo ?>">
                                            <?= $receita ? 'Receita' : 'Despesa' ?>
                                        </span>
                                    </td>

                                    <td>
                                        <?php if ($t['forma_pagamento'] == 'cartao'): ?>

                                            Cartão de crédito

                                            <small class="d-block text-muted">
                                                <?= htmlspecialchars($t['nome_cartao']) ?>
                                                •••• <?= htmlspecialchars($t['final_cartao']) ?>
                                            </small>

                                        <?php else: ?>

                                            Dinheiro

                                        <?php endif; ?>
                                    </td>
                                    <td class="valor-tabela <?= $classeValor ?>">
                                        <?= $sinal ?> R$
                                        <?= number_format(abs((float) $t['vl_transacao']), 2, ',', '.') ?>
                                    </td>


                                    <td>
                                        <div class="dropdown">

                                            <button type="button" class="btn botao-opcoes" data-bs-toggle="dropdown"
                                                aria-label="Ações da transação">
                                                <svg class="icone-linha" viewBox="0 0 24 24" fill="none"
                                                    stroke="currentColor" stroke-width="1.7" aria-hidden="true">
                                                    <circle cx="12" cy="5" r="1"></circle>
                                                    <circle cx="12" cy="12" r="1"></circle>
                                                    <circle cx="12" cy="19" r="1"></circle>
                                                </svg>
                                            </button>

                                            <ul class="dropdown-menu dropdown-menu-end">
                                                <li>
                                                    <button type="button" class="dropdown-item" data-bs-toggle="modal"
                                                        data-bs-target="#modal-editar-transacao"
                                                        data-id="<?= htmlspecialchars($t['id_transacao'] ?? $t['id'] ?? '') ?>"
                                                        data-descricao="<?= htmlspecialchars($t['ds_transacao']) ?>"
                                                        data-tipo="<?= htmlspecialchars($t['tipo']) ?>"
                                                        data-valor="<?= htmlspecialchars($t['vl_transacao']) ?>"
                                                        data-categoria="<?= htmlspecialchars($t['id_categoria'] ?? '') ?>"
                                                        data-data="<?= htmlspecialchars($t['dt_transacao']) ?>"
                                                        data-pagamento="<?= htmlspecialchars($t['forma_pagamento']) ?>"
                                                        data-cartao="<?= htmlspecialchars($t['id_cartao'] ?? '') ?>">
                                                        Editar
                                                    </button>
                                                </li>

                                                <li>
                                                    <button type="button" class="dropdown-item text-danger"
                                                        data-bs-toggle="modal" data-bs-target="#modal-excluir-transacao"
                                                        data-id="<?= htmlspecialchars($t['id_transacao'] ?? $t['id'] ?? '') ?>"
                                                        data-descricao="<?= htmlspecialchars($t['ds_transacao']) ?>">
                                                        Excluir
                                                    </button>
                                                </li>


                                            </ul>

                                        </div>
                                    </td>

                                </tr>

                            <?php endforeach; ?>

                            <tr id="sem-transacoes" hidden>
                                    <td colspan="7" class="text-center py-4">Nenhuma transação encontrada.</td>
                                </tr>

                    </tbody>
                        </table>

                </div>
                <div class="rodape-tabela">
                    <span id="total-transacoes"></span>
                    <nav aria-label="Paginação">
                        <ul class="pagination mb-0 flex-wrap" id="paginacao-transacoes"></ul>
                    </nav>
                </div>
            </section>
        </main>
    </div>
    <div aria-hidden="true" aria-labelledby="titulo-modal-transacao" class="modal fade" id="modal-transacao"
        tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h2 class="modal-title fs-5" id="titulo-modal-transacao">
                        Nova transação
                    </h2>
                    <button aria-label="Fechar" class="btn-close" data-bs-dismiss="modal" type="button">
                    </button>
                </div>
                <form class="formulario" action="transacoes.php" method="post">
                    <div class="modal-body">
                        <div class="grupo-campo">
                            <label for="tipo-transacao">
                                Tipo
                            </label>
                            <select class="form-select" id="tipo-transacao" name="tipo-transacao" required>

                                <option value="">Selecione</option>
                                <option value="despesa">Despesa</option>
                                <option value="receita">Receita</option>

                            </select>
                        </div>
                        <div class="grupo-campo">
                            <label for="descricao-transacao">
                                Descrição
                            </label>
                            <input class="form-control" id="descricao-transacao" name="descricao-transacao"
                                placeholder="Ex.: Supermercado" required="" type="text" />
                        </div>
                        <div class="grupo-campo">
                            <label for="valor-transacao">
                                Valor
                            </label>
                            <input class="form-control" id="valor-transacao" min="0.01" name="valor-transacao"
                                placeholder="0,00" required="" step="0.01" type="number" />
                        </div>

                        <div class="grupo-campo">
                            <label for="forma-pagamento">
                                Forma de pagamento
                            </label>

                            <select class="form-select" id="forma-pagamento" name="forma-pagamento" required>

                                <option value="dinheiro">Dinheiro</option>
                                <option value="cartao">Cartão de crédito</option>

                            </select>
                        </div>

                        <div class="grupo-campo" id="grupo-cartao" style="display: none;">

                            <label for="id-cartao">
                                Selecione o cartão
                            </label>

                            <select class="form-select" id="id-cartao" name="id_cartao">

                                <option value="">Selecione um cartão</option>

                                <?php foreach ($cartoes as $c): ?>

                                    <option value="<?= htmlspecialchars($c['id']) ?>">
                                        <?= htmlspecialchars($c['nome']) ?>
                                        - Final
                                        <?= htmlspecialchars($c['final']) ?>
                                    </option>

                                <?php endforeach; ?>

                            </select>



                        </div>

                        <div class="grupo-campo">
                            <label for="categoria-transacao">
                                Categoria
                            </label>
                            <select class="form-select" id="categoria-transacao" name="categoria-transacao" required>

                                <option value="">Selecione</option>

                                <?php foreach ($categorias as $c): ?>

                                    <?php if ($c['ds_status'] == 'ativo'): ?>

                                        <option value="<?= $c['id'] ?>" data-tipo="<?= htmlspecialchars($c['ds_tipo']) ?>">
                                            <?= htmlspecialchars($c['nome']) ?>
                                        </option>

                                    <?php endif; ?>

                                <?php endforeach; ?>

                            </select>
                        </div>
                        <div class="grupo-campo">
                            <label for="data-transacao">
                                Data
                            </label>
                            <input class="form-control" id="data-transacao" name="data-transacao" placeholder=""
                                required="" type="date" />
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button class="btn btn-outline-secondary" data-bs-dismiss="modal" type="button">
                            Cancelar
                        </button>
                        <button class="btn botao-principal" type="submit" name="adicionar_transacao">
                            Salvar
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>


    <div class="modal fade" id="modal-editar-transacao" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">

                <div class="modal-header">
                    <h2 class="modal-title fs-5">Editar transação</h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <form class="formulario" action="transacoes.php" method="post">

                    <div class="modal-body">

                        <input type="hidden" name="id_transacao" id="editar-id-transacao">

                        <div class="grupo-campo">
                            <label for="editar-tipo">Tipo</label>
                            <select class="form-select" id="editar-tipo" name="tipo-transacao" required>
                                <option value="despesa">Despesa</option>
                                <option value="receita">Receita</option>
                            </select>
                        </div>

                        <div class="grupo-campo">
                            <label for="editar-descricao">Descrição</label>
                            <input class="form-control" type="text" id="editar-descricao" name="descricao-transacao"
                                required>
                        </div>

                        <div class="grupo-campo">
                            <label for="editar-valor">Valor</label>
                            <input class="form-control" type="number" id="editar-valor" name="valor-transacao"
                                min="0.01" step="0.01" required>
                        </div>

                        <div class="grupo-campo">
                            <label for="editar-pagamento">Forma de pagamento</label>
                            <select class="form-select" id="editar-pagamento" name="forma-pagamento" required>
                                <option value="dinheiro">Dinheiro</option>
                                <option value="cartao">Cartão de crédito</option>
                            </select>
                        </div>

                        <div class="grupo-campo" id="editar-grupo-cartao" style="display: none;">

                            <label for="editar-cartao">Selecione o cartão</label>

                            <select class="form-select" id="editar-cartao" name="id_cartao">

                                <option value="">Selecione um cartão</option>

                                <?php foreach ($cartoes as $c): ?>
                                    <option value="<?= htmlspecialchars($c['id']) ?>">
                                        <?= htmlspecialchars($c['nome']) ?>
                                        - Final <?= htmlspecialchars($c['final']) ?>
                                    </option>
                                <?php endforeach; ?>

                            </select>
                        </div>

                        <div class="grupo-campo">
                            <label for="editar-categoria">Categoria</label>

                            <select class="form-select" id="editar-categoria" name="categoria-transacao" required>

                                <option value="">Selecione</option>

                                <?php foreach ($categorias as $c): ?>
                                    <?php if ($c['ds_status'] == 'ativo'): ?>
                                        <option value="<?= htmlspecialchars($c['id']) ?>"
                                            data-tipo="<?= htmlspecialchars($c['ds_tipo']) ?>">
                                            <?= htmlspecialchars($c['nome']) ?>
                                        </option>
                                    <?php endif; ?>
                                <?php endforeach; ?>

                            </select>
                        </div>

                        <div class="grupo-campo">
                            <label for="editar-data">Data</label>
                            <input class="form-control" type="date" id="editar-data" name="data-transacao" required>
                        </div>

                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
                            Cancelar
                        </button>

                        <button type="submit" class="btn botao-principal" name="editar_transacao">
                            Salvar alterações
                        </button>
                    </div>

                </form>
            </div>
        </div>
    </div>


    <div class="modal fade" id="modal-excluir-transacao" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">

                <div class="modal-header">
                    <h2 class="modal-title fs-5">
                        Excluir transação
                    </h2>

                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <form class="formulario" action="transacoes.php" method="post">

                    <div class="modal-body">

                        <input type="hidden" name="id_transacao" id="excluir-id-transacao">

                        <p>
                            Tem certeza que deseja excluir a transação
                            <strong id="excluir-descricao"></strong>?
                        </p>

                        <p class="texto-apoio mb-0">
                            Esta ação não poderá ser desfeita.
                        </p>

                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
                            Cancelar
                        </button>

                        <button type="submit" class="btn btn-danger" name="excluir_transacao">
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

        const modalEditar = document.getElementById('modal-editar-transacao');

        const editarTipo = document.getElementById('editar-tipo');
        const editarPagamento = document.getElementById('editar-pagamento');
        const editarGrupoCartao = document.getElementById('editar-grupo-cartao');
        const editarCartao = document.getElementById('editar-cartao');
        const editarCategoria = document.getElementById('editar-categoria');

        function atualizarCamposEditar() {

            if (editarTipo.value == 'receita') {
                editarPagamento.value = 'dinheiro';
            }

            if (editarPagamento.value == 'cartao') {
                editarGrupoCartao.style.display = 'block';
                editarCartao.required = true;
            } else {
                editarGrupoCartao.style.display = 'none';
                editarCartao.required = false;
                editarCartao.value = '';
            }

            const opcoes = editarCategoria.querySelectorAll('option');

            opcoes.forEach(function (opcao) {

                if (opcao.value == '') {
                    opcao.hidden = false;
                } else {
                    opcao.hidden = opcao.getAttribute('data-tipo') != editarTipo.value;
                }
            });

            if (editarCategoria.selectedOptions[0]?.hidden) {
                editarCategoria.value = '';
            }
        }

        modalEditar.addEventListener('show.bs.modal', function (evento) {

            const botao = evento.relatedTarget;

            document.getElementById('editar-id-transacao').value =
                botao.getAttribute('data-id');

            document.getElementById('editar-descricao').value =
                botao.getAttribute('data-descricao');

            editarTipo.value = botao.getAttribute('data-tipo');

            document.getElementById('editar-valor').value =
                botao.getAttribute('data-valor');

            editarCategoria.value = botao.getAttribute('data-categoria');

            document.getElementById('editar-data').value =
                botao.getAttribute('data-data');

            editarPagamento.value = botao.getAttribute('data-pagamento');

            editarCartao.value = botao.getAttribute('data-cartao');

            atualizarCamposEditar();
        });

        editarTipo.addEventListener('change', atualizarCamposEditar);
        editarPagamento.addEventListener('change', atualizarCamposEditar);


        const modalExcluir = document.getElementById('modal-excluir-transacao');

        modalExcluir.addEventListener('show.bs.modal', function (evento) {

            const botao = evento.relatedTarget;

            document.getElementById('excluir-id-transacao').value =
                botao.getAttribute('data-id');

            document.getElementById('excluir-descricao').textContent =
                botao.getAttribute('data-descricao');
        });

        const formaPagamento = document.getElementById('forma-pagamento');
        const grupoCartao = document.getElementById('grupo-cartao');
        const campoCartao = document.getElementById('id-cartao');
        const tipo = document.getElementById('tipo-transacao');
        function atualizarFormaPagamento() {
            if (tipo.value == "receita") {
                formaPagamento.value = 'dinheiro';

                grupoCartao.style.display = 'none';
                campoCartao.required = false;
                campoCartao.value = '';

            }
            else if (formaPagamento.value == 'cartao') {

                grupoCartao.style.display = 'block';
                campoCartao.required = true;

            } else {

                grupoCartao.style.display = 'none';
                campoCartao.required = false;
                campoCartao.value = '';

            }
        }

        formaPagamento.addEventListener('change', atualizarFormaPagamento);
        tipo.addEventListener('change', atualizarFormaPagamento);

        atualizarFormaPagamento();
    </script>
    <script src="js/dashboard.js">
    </script>
    <script>

        const busca = document.getElementById('buscar-transacoes');
        const filtroCategoria = document.getElementById('filtro-categoria');
        const filtroTipo = document.getElementById('filtro-tipo');
        const filtroPeriodo = document.getElementById('filtro-periodo');
        const linhas = Array.from(document.querySelectorAll('#lista-transacoes tr[data-transacao]'));
        const paginacao = document.getElementById('paginacao-transacoes');
        const totalTransacoes = document.getElementById('total-transacoes');
        const limite = 7;
        let pagina = 1;

        function normalizar(texto) {
            return texto.toLowerCase().normalize('NFD').replace(/[\u0300-\u036f]/g, '');
        }

        function atualizarTransacoes() {
            const hoje = new Date();
            const mes = hoje.getFullYear() * 12 + hoje.getMonth();
            const lista = linhas.filter(function (linha) {
                const texto = normalizar(linha.cells[1].textContent + ' ' + linha.dataset.categoria);
                const data = linha.dataset.data.split('-');
                const mesTransacao = Number(data[0]) * 12 + Number(data[1]) - 1;

                return texto.includes(normalizar(busca.value.trim())) &&
                    (filtroCategoria.value == '' || linha.dataset.categoria == filtroCategoria.value) &&
                    (filtroTipo.value == '' || linha.dataset.tipo == filtroTipo.value) &&
                    (filtroPeriodo.value == 'todos' ||
                        (filtroPeriodo.value == 'mes' && mesTransacao == mes) ||
                        (filtroPeriodo.value == '3meses' && mesTransacao >= mes - 2 && mesTransacao <= mes));
            });

            const total = lista.length;
            const totalPaginas = Math.max(1, Math.ceil(total / limite));
            pagina = Math.min(pagina, totalPaginas);
            const inicio = (pagina - 1) * limite;

            linhas.forEach(function (linha) { linha.hidden = true; });
            lista.slice(inicio, inicio + limite).forEach(function (linha) { linha.hidden = false; });
            document.getElementById('sem-transacoes').hidden = total != 0;
            totalTransacoes.textContent = 'Mostrando ' + (total ? inicio + 1 : 0) + '–' + Math.min(inicio + limite, total) + ' de ' + total;
            paginacao.innerHTML = '';

            function adicionarPagina(texto, numero, desativado, ativo) {
                const item = document.createElement('li');
                item.className = 'page-item' + (desativado ? ' disabled' : '') + (ativo ? ' active' : '');
                const botao = document.createElement('button');
                botao.type = 'button';
                botao.className = 'page-link';
                botao.textContent = texto;
                botao.disabled = desativado;
                if (ativo) botao.setAttribute('aria-current', 'page');
                botao.addEventListener('click', function () {
                    pagina = numero;
                    atualizarTransacoes();
                });
                item.appendChild(botao);
                paginacao.appendChild(item);
            }

            adicionarPagina('Anterior', pagina - 1, pagina == 1, false);
            for (let i = Math.max(1, pagina - 2); i <= Math.min(totalPaginas, pagina + 2); i++) {
                adicionarPagina(i, i, false, i == pagina);
            }
            adicionarPagina('Próxima', pagina + 1, pagina == totalPaginas, false);
        }

        function filtrarTransacoes() {
            pagina = 1;
            atualizarTransacoes();
        }

        busca.addEventListener('input', filtrarTransacoes);
        filtroCategoria.addEventListener('change', filtrarTransacoes);
        filtroTipo.addEventListener('change', filtrarTransacoes);
        filtroPeriodo.addEventListener('change', filtrarTransacoes);
        document.getElementById('form-filtros').addEventListener('submit', function (evento) {
            evento.preventDefault();
            filtrarTransacoes();
        });
        document.getElementById('limpar-filtros').addEventListener('click', function (evento) {
            evento.preventDefault();
            document.getElementById('form-filtros').reset();
            filtrarTransacoes();
        });
        atualizarTransacoes();
    </script>
</body>

</html>