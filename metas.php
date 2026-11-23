<?php
session_start();

if (isset($_POST['editar_meta'])) {

    $id = $_SESSION['id'] ?? null;
    $idMeta = $_POST['id_meta'] ?? "";
    $nome = trim($_POST['nome-meta'] ?? "");
    $alvo = $_POST['alvo-meta'] ?? "";
    $prazo = $_POST['prazo-meta'] ?? "";

    if ($id != null) {

        $url = "http://localhost/financas/api/index.php?tipo=editar_meta"
            . "&id=" . urlencode($id)
            . "&id_meta=" . urlencode($idMeta)
            . "&nome=" . urlencode($nome)
            . "&valor_meta=" . urlencode($alvo)
            . "&data_limite=" . urlencode($prazo);

        $resposta = @file_get_contents($url);

        if ($resposta !== false) {

            $dados = json_decode($resposta, true);

            if (!empty($dados['sucesso'])) {

                header("Location: metas.php");
                exit;

            } else {

                $erro = $dados['mensagem'] ?? "Erro ao editar meta.";
            }
        }
    }
}

if (isset($_POST['excluir_meta'])) {

    $id = $_SESSION['id'] ?? null;
    $idMeta = $_POST['id_meta'] ?? "";

    if ($id != null) {

        $url = "http://localhost/financas/api/index.php?tipo=excluir_meta"
            . "&id=" . urlencode($id)
            . "&id_meta=" . urlencode($idMeta);

        $resposta = @file_get_contents($url);

        if ($resposta !== false) {

            $dados = json_decode($resposta, true);

            if (!empty($dados['sucesso'])) {

                header("Location: metas.php");
                exit;

            } else {

                $erro = $dados['mensagem'] ?? "Erro ao excluir meta.";
            }
        }
    }
}
if (isset($_POST['adicionar_meta'])) {
    $prazo = $_POST['prazo-meta'];
    $alvo = $_POST['alvo-meta'];
    $nome = $_POST['nome-meta'];

    $id = $_SESSION['id'] ?? null;
    $erro = "";
    $metas = [];

    if ($id != null) {

        $url = "http://localhost/financas/api/index.php?tipo=adicionar_meta&id=" . urlencode($id) . "&nome=" . urlencode($nome) . "&valor_meta=" . urlencode($alvo) . "&data_limite=" . urlencode($prazo);


        $resposta = file_get_contents($url);


    }
}


if (isset($_POST['adicionar_valor'])) {

    $valor = $_POST['valor'];
    $idMeta = $_POST['id_meta'];

    $id = $_SESSION['id'] ?? null;
    $erro = "";
    $metas = [];

    if ($id != null) {

        $url = "http://localhost/financas/api/index.php?tipo=adicionar_valor_meta&id=" . urlencode($id) . "&valor_meta=" . urlencode($valor) . "&id_meta=" . urlencode($idMeta);


        $resposta = file_get_contents($url);


    }
}
?><!DOCTYPE php>
<html lang="pt-BR">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>
        Metas | Finnova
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
            <a class="nav-link active" href="metas.php">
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
            <a class="nav-link active" href="metas.php">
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
                    Metas
                </h1>
                <p>
                    Planeje e acompanhe seus objetivos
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
                    Acompanhe o progresso dos seus objetivos
                </span>
                <button class="btn botao-principal" data-bs-target="#modal-meta" data-bs-toggle="modal">
                    Nova meta +
                </button>
            </div>
            <section aria-label="Metas" class="row g-3">
                <?php
                $id = $_SESSION['id'] ?? null;
                $erro = "";
                $metas = [];

                if ($id != null) {

                    $url = "http://localhost/financas/api/index.php?tipo=metas&id=" . urlencode($id);


                    $resposta = file_get_contents($url);

                    $dados = json_decode($resposta, true);
                    if (!empty($dados['sucesso'])) {


                        $metas = $dados['metas'] ?? [];

                    }
                }
                ?>




                <?php foreach ($metas as $m): ?>

                    <?php
                    $valorAtual = $m['valor_atual'];
                    $valorMeta = $m['valor_meta'];
                    $porcentagem = round(($valorAtual / $valorMeta) * 100);
                    if ($porcentagem > 100) {
                        $porcentagem = 100;
                    }

                    if ($porcentagem < 0) {
                        $porcentagem = 0;
                    }
                    ?>

                    <div class="col-lg-6">
                        <article class="painel h-100">

                            <div class="d-flex justify-content-between align-items-start mb-3">

                                <h2 class="mb-0">
                                    <?= htmlspecialchars($m['nome']) ?>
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
                                                data-bs-target="#modal-editar-meta"
                                                data-id="<?= htmlspecialchars($m['id']) ?>"
                                                data-nome="<?= htmlspecialchars($m['nome']) ?>"
                                                data-valor="<?= htmlspecialchars($m['valor_meta']) ?>"
                                                data-data="<?= htmlspecialchars($m['data_limite']) ?>">
                                                Editar
                                            </button>
                                        </li>

                                        <li>
                                            <button type="button" class="dropdown-item text-danger" data-bs-toggle="modal"
                                                data-bs-target="#modal-excluir-meta"
                                                data-id="<?= htmlspecialchars($m['id']) ?>"
                                                data-nome="<?= htmlspecialchars($m['nome']) ?>">
                                                Excluir
                                            </button>
                                        </li>

                                    </ul>
                                </div>
                            </div>

                            <div class="detalhes-cartao">
                                <div>
                                    <small>Valor guardado</small>
                                    <strong class="texto-receita">
                                        R$ <?= number_format(abs((float) $m['valor_atual']), 2, ',', '.') ?>
                                    </strong>
                                </div>

                                <div>
                                    <small>Valor alvo</small>
                                    <strong>
                                        R$ <?= number_format(abs((float) $m['valor_meta']), 2, ',', '.') ?>
                                    </strong>
                                </div>
                            </div>

                            <div aria-label="Progresso de <?= htmlspecialchars($m['nome']) ?>" aria-valuemax="100"
                                aria-valuemin="0" aria-valuenow="<?= $porcentagem ?>" class="barra-progresso"
                                role="progressbar">

                                <span style="width: <?= $porcentagem ?>%"></span>
                            </div>

                            <p class="texto-apoio mt-2">
                                <?= $porcentagem ?>% concluído · Prazo:
                                <?= date('d/m/Y', strtotime($m['data_limite'])) ?>
                            </p>

                            <button class="btn botao-secundario" type="button" data-bs-toggle="modal"
                                data-bs-target="#modal-adicionar-valor" data-id="<?= htmlspecialchars($m['id']) ?>">
                                Adicionar valor
                            </button>

                        </article>
                    </div>




                <?php endforeach; ?>

                <?php if (count($metas) == 0): ?>
                    <tr>
                        <td colspan="6" class="text-center py-4">
                            <?= htmlspecialchars($erro ?: 'Nenhuma Meta encontrada.') ?>
                        </td>
                    </tr>
                <?php endif; ?>


            </section>
        </main>
    </div>
    <div aria-hidden="true" aria-labelledby="titulo-modal-meta" class="modal fade" id="modal-meta" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h2 class="modal-title fs-5" id="titulo-modal-meta">
                        Nova meta
                    </h2>
                    <button aria-label="Fechar" class="btn-close" data-bs-dismiss="modal" type="button">
                    </button>
                </div>
                <form action="metas.php" method="POST">
                    <div class="modal-body">
                        <div class="grupo-campo">
                            <label for="nome-meta">
                                Nome
                            </label>


                            <input class="form-control" id="nome-meta" name="nome-meta"
                                placeholder="Ex.: Reserva de emergência" required="" type="text" />
                        </div>
                        <div class="grupo-campo">
                            <label for="alvo-meta">
                                Valor alvo
                            </label>
                            <input class="form-control" id="alvo-meta" min="0.01" name="alvo-meta" placeholder="0,00"
                                required="" step="0.01" type="number" />
                        </div>
                        <div class="grupo-campo">
                            <label for="prazo-meta">
                                Prazo
                            </label>
                            <input class="form-control" id="prazo-meta" name="prazo-meta" placeholder="" required=""
                                type="date" />
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button class="btn btn-outline-secondary" data-bs-dismiss="modal" type="button">
                            Cancelar
                        </button>
                        <button class="btn botao-principal" type="submit" name="adicionar_meta">
                            Salvar
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <div aria-hidden="true" aria-labelledby="titulo-modal-adicionar-valor" class="modal fade" id="modal-adicionar-valor"
        tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h2 class="modal-title fs-5" id="titulo-modal-adicionar-valor">
                        Adicionar valor
                    </h2>
                    <button aria-label="Fechar" class="btn-close" data-bs-dismiss="modal" type="button">
                    </button>
                </div>
                <form method="POST">

                    <div class="modal-body">

                        <input type="hidden" name="id_meta" id="id-meta">

                        <div class="grupo-campo">
                            <label for="valor-adicionar">Valor</label>

                            <input class="form-control" type="number" name="valor" id="valor-adicionar" min="0.01"
                                step="0.01" placeholder="0,00" required>
                        </div>

                    </div>

                    <div class="modal-footer">
                        <button class="btn btn-outline-secondary" type="button" data-bs-dismiss="modal">
                            Cancelar
                        </button>

                        <button class="btn botao-principal" type="submit" name="adicionar_valor">
                            Salvar
                        </button>
                    </div>

                </form>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modal-editar-meta" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">

                <div class="modal-header">
                    <h2 class="modal-title fs-5">
                        Editar meta
                    </h2>

                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar">
                    </button>
                </div>

                <form action="metas.php" method="POST">

                    <div class="modal-body">

                        <input type="hidden" name="id_meta" id="editar-id-meta">

                        <div class="grupo-campo">
                            <label for="editar-nome-meta">
                                Nome
                            </label>

                            <input class="form-control" type="text" id="editar-nome-meta" name="nome-meta" required>
                        </div>

                        <div class="grupo-campo">
                            <label for="editar-alvo-meta">
                                Valor alvo
                            </label>

                            <input class="form-control" type="number" id="editar-alvo-meta" name="alvo-meta" min="0.01"
                                step="0.01" required>
                        </div>

                        <div class="grupo-campo">
                            <label for="editar-prazo-meta">
                                Prazo
                            </label>

                            <input class="form-control" type="date" id="editar-prazo-meta" name="prazo-meta" required>
                        </div>

                    </div>

                    <div class="modal-footer">

                        <button class="btn btn-outline-secondary" type="button" data-bs-dismiss="modal">
                            Cancelar
                        </button>

                        <button class="btn botao-principal" type="submit" name="editar_meta">
                            Salvar alterações
                        </button>

                    </div>

                </form>
            </div>
        </div>
    </div>

    <div class="modal fade" id="modal-excluir-meta" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">

                <div class="modal-header">
                    <h2 class="modal-title fs-5">
                        Excluir meta
                    </h2>

                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar">
                    </button>
                </div>

                <form action="metas.php" method="POST">

                    <div class="modal-body">

                        <input type="hidden" name="id_meta" id="excluir-id-meta">

                        <p>
                            Tem certeza que deseja excluir a meta
                            <strong id="excluir-nome-meta"></strong>?
                        </p>

                        <p class="texto-apoio mb-0">
                            Esta ação não poderá ser desfeita.
                        </p>

                    </div>

                    <div class="modal-footer">

                        <button class="btn btn-outline-secondary" type="button" data-bs-dismiss="modal">
                            Cancelar
                        </button>

                        <button class="btn btn-danger" type="submit" name="excluir_meta">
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
        const modalAdicionarValor = document.getElementById('modal-adicionar-valor');

        if (modalAdicionarValor) {

            modalAdicionarValor.addEventListener('show.bs.modal', function (event) {

                const botao = event.relatedTarget;

                const idMeta = botao.getAttribute('data-id');

                document.getElementById('id-meta').value = idMeta;

            });

        }

        const modalEditarMeta = document.getElementById('modal-editar-meta');

        modalEditarMeta.addEventListener('show.bs.modal', function (evento) {

            const botao = evento.relatedTarget;

            document.getElementById('editar-id-meta').value =
                botao.getAttribute('data-id');

            document.getElementById('editar-nome-meta').value =
                botao.getAttribute('data-nome');

            document.getElementById('editar-alvo-meta').value =
                botao.getAttribute('data-valor');

            document.getElementById('editar-prazo-meta').value =
                botao.getAttribute('data-data');

        });

        const modalExcluirMeta = document.getElementById('modal-excluir-meta');

        modalExcluirMeta.addEventListener('show.bs.modal', function (evento) {

            const botao = evento.relatedTarget;

            document.getElementById('excluir-id-meta').value =
                botao.getAttribute('data-id');

            document.getElementById('excluir-nome-meta').textContent =
                botao.getAttribute('data-nome');

        });
    </script>
</body>

</php>