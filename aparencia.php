<?php
include_once('inc/verifica_login.php');

$tema = $_COOKIE['tema'] ?? 'claro';

if (isset($_POST['tema'])) {

    $tema = $_POST['tema'];

    if ($tema == 'claro' || $tema == 'escuro') {

        setcookie('tema', $tema, time() + (86400 * 365), '/');

    }

    header('Location: aparencia.php');
    exit;
}

$pasta = $tema == 'escuro' ? 'escura' : 'clara';

?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />

    <title>Aparência | Finnova</title>

    <link href="https://fonts.googleapis.com" rel="preconnect" />

    <link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect" />

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet" />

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
        $titulo = "Aparência";
        $subtitulo = "Personalize a visualização";

        include_once('inc/navbar.php');
        ?>
        <main class="conteudo-principal">
            <section class="painel">

                <h2>Preferências de exibição</h2>

                <form method="POST" action="aparencia.php">

                    <div class="grupo-campo">

                        <label for="tema">Tema</label>

                        <select class="form-select" id="tema" name="tema" onchange="this.form.submit()">

                            <option value="claro" <?= $tema == 'claro' ? 'selected' : '' ?>>
                                Claro
                            </option>

                            <option value="escuro" <?= $tema == 'escuro' ? 'selected' : '' ?>>
                                Escuro
                            </option>

                        </select>

                    </div>

                </form>

            </section>
        </main>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js">
    </script>
    <script src="js/dashboard.js">
    </script>
</body>
</php>