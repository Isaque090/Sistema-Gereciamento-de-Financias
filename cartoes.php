<?php
include_once('inc/verifica_login.php');

if (isset($_POST['editar_cartao'])) {

    $id = $_SESSION['id'] ?? null;
    $idcartao = $_POST['id_cartao'] ?? "";
    $nome = trim($_POST['apelido-cartao'] ?? "");
    $final = trim($_POST['final-cartao'] ?? "");
    $bandeira = trim($_POST['bandeira-cartao'] ?? "");
    $vencimento = $_POST['vencimento-cartao'] ?? "";
    $limite = $_POST['limite-cartao'] ?? "";
    $fechamento = $_POST['fechamento-cartao'] ?? "";

    if ($id != null) {

        $url = "http://localhost/financas/api/index.php?tipo=editar_cartao"
            . "&id=" . urlencode($id)
            . "&id_cartao=" . urlencode($idcartao)
            . "&nome=" . urlencode($nome)
            . "&bandeira=" . urlencode($bandeira)
            . "&final=" . urlencode($final)
            . "&vl_limite=" . urlencode($limite)
            . "&dia_fechamento=" . urlencode($fechamento)
            . "&dia_vencimento=" . urlencode($vencimento);

        $resposta = @file_get_contents($url);

        if ($resposta !== false) {

            $dados = json_decode($resposta, true);

            if (!empty($dados['sucesso'])) {

                header("Location: cartoes.php");
                exit;

            } else {

                $erro = $dados['mensagem'] ?? "Erro ao editar cartão.";
            }
        }
    }
}

if (isset($_POST['excluir_cartao'])) {

    $id = $_SESSION['id'] ?? null;
    $idcartao = $_POST['id_cartao'] ?? "";

    if ($id != null) {

        $url = "http://localhost/financas/api/index.php?tipo=excluir_cartao"
            . "&id=" . urlencode($id)
            . "&id_cartao=" . urlencode($idcartao);

        $resposta = @file_get_contents($url);

        if ($resposta !== false) {

            $dados = json_decode($resposta, true);

            if (!empty($dados['sucesso'])) {

                header("Location: cartoes.php");
                exit;

            } else {

                $erro = $dados['mensagem'] ?? "Erro ao excluir cartão.";
            }
        }
    }
}

$erro = "";

if (isset($_POST['adicionar_cartao'])) {

    $nome = trim($_POST['apelido-cartao'] ?? "");
    $final = trim($_POST['final-cartao'] ?? "");
    $bandeira = trim($_POST['bandeira-cartao'] ?? "");
    $vencimento = $_POST['vencimento-cartao'] ?? "";
    $limite = $_POST['limite-cartao'] ?? "";
    $fechamento = $_POST['fechamento-cartao'] ?? "";

    $id = $_SESSION['id'] ?? null;

    if ($id != null) {

        $url = "http://localhost/financas/api/index.php?tipo=adicionar_cartao" . "&id=" . urlencode($id) . "&nome=" . urlencode($nome) . "&bandeira=" . urlencode($bandeira) . "&final=" . urlencode($final) . "&vl_limite=" . urlencode($limite) . "&dia_fechamento=" . urlencode($fechamento) . "&dia_vencimento=" . urlencode($vencimento);

        $resposta = file_get_contents($url);


    }
}
?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>
        Cartões | Finnova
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
            <a class="nav-link active" href="cartoes.php">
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
            <a class="nav-link active" href="cartoes.php">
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
                    Cartões
                </h1>
                <p>
                    Gerencie seus cartões e limites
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
                    Acompanhe limites e faturas
                </span>
                <button class="btn botao-principal" data-bs-target="#modal-cartao" data-bs-toggle="modal">
                    Novo cartão +
                </button>
            </div>

            <?php
            $id = $_SESSION['id'] ?? null;
            $erro = "";
            $cartoes = [];

            if ($id != null) {

                $url = "http://localhost/financas/api/index.php?tipo=cartoes&id=" . urlencode($id);


                $resposta = file_get_contents($url);

                $dados = json_decode($resposta, true);
                if (!empty($dados['sucesso'])) {


                    $cartoes = $dados['cartoes'] ?? [];

                }
            }
            ?>


            <section aria-label="Cartões cadastrados" class="row g-3">

                <?php foreach ($cartoes as $c): ?>

                    <?php
                    $limite = $c['valor_limite'];
                    $fatura = $c['fatura_atual'];

                    $porcentagem = 0;

                    if ($limite > 0) {
                        $porcentagem = round(($fatura / $limite) * 100);
                    }

                    if ($porcentagem > 100) {
                        $porcentagem = 100;
                    }

                    if ($porcentagem < 0) {
                        $porcentagem = 0;
                    }
                    ?>

                    <div class="col-lg-6">
                        <article class="painel cartao-credito h-100">
                            <div class="d-flex justify-content-between align-items-start mb-3">
                                <h2>
                                    <?= htmlspecialchars($c['nome']) ?>
                                </h2>
                                <div class="dropdown">

                                    <button type="button" class="btn botao-opcoes" data-bs-toggle="dropdown"
                                        aria-label="Ações da meta">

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
                                                data-bs-target="#modal-editar-cartao"
                                                data-id="<?= htmlspecialchars($c['id']) ?>"
                                                data-nome="<?= htmlspecialchars($c['nome']) ?>"
                                                data-bandeira="<?= htmlspecialchars($c['bandeira']) ?>"
                                                data-final="<?= htmlspecialchars($c['final']) ?>"
                                                data-limite="<?= htmlspecialchars($c['valor_limite']) ?>"
                                                data-fechamento="<?= htmlspecialchars($c['dia_fechamento']) ?>"
                                                data-vencimento="<?= htmlspecialchars($c['dia_vencimento']) ?>">
                                                Editar
                                            </button>
                                        </li>

                                        <li>
                                            <button type="button" class="dropdown-item text-danger" data-bs-toggle="modal"
                                                data-bs-target="#modal-excluir-cartao"
                                                data-id="<?= htmlspecialchars($c['id']) ?>"
                                                data-nome="<?= htmlspecialchars($c['nome']) ?>">
                                                Excluir
                                            </button>
                                        </li>

                                    </ul>

                                </div>
                            </div>

                            <p class="texto-apoio">
                                <?= htmlspecialchars($c['bandeira']) ?>
                                · Final <?= htmlspecialchars($c['final']) ?>
                            </p>

                            <div class="detalhes-cartao">

                                <div>
                                    <small>Limite</small>
                                    <strong>
                                        R$ <?= number_format($limite, 2, ',', '.') ?>
                                    </strong>
                                </div>

                                <div>
                                    <small>Fatura atual</small>
                                    <strong>
                                        R$ <?= number_format($fatura, 2, ',', '.') ?>
                                    </strong>
                                </div>

                            </div>

                            <div aria-label="Limite usado do cartão" aria-valuemax="100" aria-valuemin="0"
                                aria-valuenow="<?= $porcentagem ?>" class="barra-progresso" role="progressbar">
                                <span style="width: <?= $porcentagem ?>%"></span>
                            </div>

                            <p class="texto-apoio mt-2 mb-0">
                                Fechamento: dia <?= htmlspecialchars($c['dia_fechamento']) ?>
                                · Vencimento: dia <?= htmlspecialchars($c['dia_vencimento']) ?>
                            </p>

                        </article>
                    </div>

                <?php endforeach; ?>

                <?php if (count($cartoes) == 0): ?>
                    <div class="col-12">
                        <p class="texto-apoio">
                            <?= htmlspecialchars($erro ?: "Nenhum cartão cadastrado.") ?>
                        </p>
                    </div>
                <?php endif; ?>

            </section>

        </main>
    </div>
    <div aria-hidden="true" aria-labelledby="titulo-modal-cartao" class="modal fade" id="modal-cartao" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h2 class="modal-title fs-5" id="titulo-modal-cartao">
                        Novo cartão
                    </h2>
                    <button aria-label="Fechar" class="btn-close" data-bs-dismiss="modal" type="button">
                    </button>
                </div>
                <form method="post" action="cartoes.php">
                    <div class="modal-body">
                        <div class="grupo-campo">
                            <label for="apelido-cartao">
                                Apelido
                            </label>
                            <input class="form-control" id="apelido-cartao" name="apelido-cartao"
                                placeholder="Ex.: Cartão principal" required="" type="text" />
                        </div>
                        <div class="grupo-campo">
                            <label for="bandeira-cartao">
                                Bandeira
                            </label>
                            <select class="form-select" id="bandeira-cartao" name="bandeira-cartao" required="">
                                <option value="">
                                    Selecione
                                </option>
                                <option>
                                    Visa
                                </option>
                                <option>
                                    Mastercard
                                </option>
                                <option>
                                    Elo
                                </option>
                                <option>
                                    American Express
                                </option>
                                <option>
                                    Outra
                                </option>
                            </select>
                        </div>
                        <div class="grupo-campo">
                            <label for="final-cartao">
                                Final do cartão
                            </label>
                            <input class="form-control" id="final-cartao" inputmode="numeric" maxlength="4"
                                name="final-cartao" pattern="[0-9]{4}" placeholder="0000" required="" type="text" />
                        </div>
                        <div class="grupo-campo">
                            <label for="limite-cartao">
                                Limite
                            </label>
                            <input class="form-control" id="limite-cartao" min="0.01" name="limite-cartao"
                                placeholder="0,00" required="" step="0.01" type="number" />
                        </div>
                        <div class="grupo-campo">
                            <label for="fechamento-cartao">
                                Dia de fechamento
                            </label>
                            <input class="form-control" id="fechamento-cartao " max="31" min="1"
                                name="fechamento-cartao" placeholder="1 a 31" required="" type="number" />
                        </div>
                        <div class="grupo-campo">
                            <label for="vencimento-cartao">
                                Dia de vencimento
                            </label>
                            <input class="form-control" id="vencimento-cartao " max="31" min="1"
                                name="vencimento-cartao" placeholder="1 a 31" required="" type="number" />
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button class="btn btn-outline-secondary" data-bs-dismiss="modal" type="button">
                            Cancelar
                        </button>
                        <button class="btn botao-principal" name="adicionar_cartao" type="submit">
                            Salvar
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>


    <div class="modal fade" id="modal-editar-cartao" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">

                <div class="modal-header">
                    <h2 class="modal-title fs-5">
                        Editar cartão
                    </h2>

                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar">
                    </button>
                </div>

                <form method="post" action="cartoes.php">

                    <div class="modal-body">

                        <input type="hidden" name="id_cartao" id="editar-id-cartao">

                        <div class="grupo-campo">
                            <label for="editar-apelido-cartao">
                                Apelido
                            </label>

                            <input class="form-control" id="editar-apelido-cartao" name="apelido-cartao" type="text"
                                required>
                        </div>

                        <div class="grupo-campo">
                            <label for="editar-bandeira-cartao">
                                Bandeira
                            </label>

                            <select class="form-select" id="editar-bandeira-cartao" name="bandeira-cartao" required>

                                <option value="">Selecione</option>
                                <option value="Visa">Visa</option>
                                <option value="Mastercard">Mastercard</option>
                                <option value="Elo">Elo</option>
                                <option value="American Express">American Express</option>
                                <option value="Outra">Outra</option>

                            </select>
                        </div>

                        <div class="grupo-campo">
                            <label for="editar-final-cartao">
                                Final do cartão
                            </label>

                            <input class="form-control" id="editar-final-cartao" name="final-cartao" type="text"
                                inputmode="numeric" maxlength="4" pattern="[0-9]{4}" required>
                        </div>

                        <div class="grupo-campo">
                            <label for="editar-limite-cartao">
                                Limite
                            </label>

                            <input class="form-control" id="editar-limite-cartao" name="limite-cartao" type="number"
                                min="0.01" step="0.01" required>
                        </div>

                        <div class="grupo-campo">
                            <label for="editar-fechamento-cartao">
                                Dia de fechamento
                            </label>

                            <input class="form-control" id="editar-fechamento-cartao" name="fechamento-cartao"
                                type="number" min="1" max="31" required>
                        </div>

                        <div class="grupo-campo">
                            <label for="editar-vencimento-cartao">
                                Dia de vencimento
                            </label>

                            <input class="form-control" id="editar-vencimento-cartao" name="vencimento-cartao"
                                type="number" min="1" max="31" required>
                        </div>

                    </div>

                    <div class="modal-footer">

                        <button class="btn btn-outline-secondary" type="button" data-bs-dismiss="modal">
                            Cancelar
                        </button>

                        <button class="btn botao-principal" type="submit" name="editar_cartao">
                            Salvar alterações
                        </button>

                    </div>

                </form>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modal-excluir-cartao" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">

                <div class="modal-header">
                    <h2 class="modal-title fs-5">
                        Excluir cartão
                    </h2>

                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar">
                    </button>
                </div>

                <form method="post" action="cartoes.php">

                    <div class="modal-body">

                        <input type="hidden" name="id_cartao" id="excluir-id-cartao">

                        <p>
                            Tem certeza que deseja excluir o cartão
                            <strong id="excluir-nome-cartao"></strong>?
                        </p>

                        <p class="texto-apoio mb-0">
                            Esta ação não poderá ser desfeita.
                            Cartões com transações não podem ser excluídos.
                        </p>

                    </div>

                    <div class="modal-footer">

                        <button class="btn btn-outline-secondary" type="button" data-bs-dismiss="modal">
                            Cancelar
                        </button>

                        <button class="btn btn-danger" type="submit" name="excluir_cartao">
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
        const modalEditarCartao = document.getElementById('modal-editar-cartao');

        modalEditarCartao.addEventListener('show.bs.modal', function (evento) {

            const botao = evento.relatedTarget;

            document.getElementById('editar-id-cartao').value =
                botao.getAttribute('data-id');

            document.getElementById('editar-apelido-cartao').value =
                botao.getAttribute('data-nome');

            document.getElementById('editar-bandeira-cartao').value =
                botao.getAttribute('data-bandeira');

            document.getElementById('editar-final-cartao').value =
                botao.getAttribute('data-final');

            document.getElementById('editar-limite-cartao').value =
                botao.getAttribute('data-limite');

            document.getElementById('editar-fechamento-cartao').value =
                botao.getAttribute('data-fechamento');

            document.getElementById('editar-vencimento-cartao').value =
                botao.getAttribute('data-vencimento');

        });


        const modalExcluirCartao = document.getElementById('modal-excluir-cartao');

        modalExcluirCartao.addEventListener('show.bs.modal', function (evento) {

            const botao = evento.relatedTarget;

            document.getElementById('excluir-id-cartao').value =
                botao.getAttribute('data-id');

            document.getElementById('excluir-nome-cartao').textContent =
                botao.getAttribute('data-nome');

        });
    </script>
    <script src="js/dashboard.js">
    </script>
</body>

</html>