<!DOCTYPE html>
<html lang="pt-BR">
    <head>
        <meta charset="utf-8"/>
        <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
        <title>Finnova | Organize suas finanças</title>
        <link href="https://fonts.googleapis.com" rel="preconnect"/>
        <link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect"/>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&amp;display=swap" rel="stylesheet"/>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"/>
        <link href="css/landing.css" rel="stylesheet"/>
    </head>
    <body>
        <header class="cabecalho-publico sticky-top">
            <nav aria-label="Navegação pública" class="container d-flex align-items-center justify-content-between gap-3 py-3">
                <a class="marca-publica" href="index.html">Finnova</a>
                <div class="navegacao-publica d-none d-lg-flex gap-4">
                    <a href="#recursos">Recursos</a>
                    <a href="#como-funciona">Como funciona</a>
                </div>
                <div class="d-none d-lg-flex gap-2">
                    <a class="btn botao-secundario" href="login.php">Entrar</a>
                    <a class="btn botao-principal" href="cadastro.php">Criar conta</a>
                </div>
                <button aria-label="Abrir navegação" class="btn botao-secundario d-lg-none" data-bs-target="#menu-publico" data-bs-toggle="offcanvas">
                    <svg aria-hidden="true" class="icone-linha" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7" viewBox="0 0 24 24">
                        <path d="M4 6h16M4 12h16M4 18h16">
                        </path>
                    </svg>
                </button>
            </nav>
        </header>
        <div aria-labelledby="titulo-menu-publico" class="offcanvas offcanvas-end" id="menu-publico" tabindex="-1">
            <div class="offcanvas-header">
                <h2 class="h5" id="titulo-menu-publico">Finnova</h2>
                <button aria-label="Fechar" class="btn-close" data-bs-dismiss="offcanvas">
                </button>
            </div>
            <nav aria-label="Navegação mobile" class="offcanvas-body d-flex flex-column gap-3">
                <a data-bs-dismiss="offcanvas" href="#recursos">Recursos</a>
                <a data-bs-dismiss="offcanvas" href="#como-funciona">Como funciona</a>
                <a href="login.php">Entrar</a>
                <a class="btn botao-principal" href="cadastro.php">Criar conta</a>
            </nav>
        </div>
        <main>
            <section class="hero">
                <div class="container">
                    <div class="row align-items-center g-5">
                        <div class="col-lg-6">
                            <h1>Organize suas finanças em um só lugar.</h1>
                            <p class="mt-4">Controle suas receitas, despesas e metas de forma simples e acompanhe seu dinheiro pelo Finnova.</p>
                            <div class="d-flex flex-wrap gap-2 mt-4">
                                <a class="btn botao-principal" href="cadastro.php">Criar conta</a>
                                <a class="btn botao-secundario" href="login.php">Entrar</a>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <img alt="Ambiente de trabalho com mesa organizada e luz natural" class="foto-hero" fetchpriority="high" height="800" src="https://images.unsplash.com/photo-1497366754035-f200968a6e72?w=1200&amp;q=80" width="1200"/>
                        </div>
                    </div>
                </div>
            </section>
            <section class="secao-publica" id="recursos">
                <div class="container">
                    <h2 class="mb-4">Recursos para acompanhar seu dinheiro</h2>
                    <div class="row g-3">
                        <div class="col-md-6 col-lg-4">
                            <article class="cartao-recurso">
                                <svg aria-hidden="true" class="icone-linha" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7" viewBox="0 0 24 24">
                                    <rect height="7" width="7" x="3" y="3">
                                    </rect>
                                    <rect height="7" width="7" x="14" y="3">
                                    </rect>
                                    <rect height="7" width="7" x="3" y="14">
                                    </rect>
                                    <rect height="7" width="7" x="14" y="14">
                                    </rect>
                                </svg>
                                <h3>Dashboard</h3>
                                <p>Consulte saldo, receitas, despesas e seus principais indicadores.</p>
                            </article>
                        </div>
                        <div class="col-md-6 col-lg-4">
                            <article class="cartao-recurso">
                                <svg aria-hidden="true" class="icone-linha" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7" viewBox="0 0 24 24">
                                    <path d="M4 7h16M4 12h16M4 17h16">
                                    </path>
                                    <path d="m16 4 4 3-4 3">
                                    </path>
                                </svg>
                                <h3>Transações</h3>
                                <p>Registre e encontre cada movimentação.</p>
                            </article>
                        </div>
                        <div class="col-md-6 col-lg-4">
                            <article class="cartao-recurso">
                                <svg aria-hidden="true" class="icone-linha" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7" viewBox="0 0 24 24">
                                    <path d="M3 5h8v7H3zM13 5h8v7h-8zM3 14h8v7H3zM13 14h8v7h-8z">
                                    </path>
                                </svg>
                                <h3>Categorias</h3>
                                <p>Separe gastos e recebimentos por assunto.</p>
                            </article>
                        </div>
                        <div class="col-md-6 col-lg-4">
                            <article class="cartao-recurso">
                                <svg aria-hidden="true" class="icone-linha" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7" viewBox="0 0 24 24">
                                    <rect height="15" rx="2" width="18" x="3" y="5">
                                    </rect>
                                    <path d="M3 10h18M7 15h5">
                                    </path>
                                </svg>
                                <h3>Orçamentos</h3>
                                <p>Defina limites por categoria e acompanhe o uso.</p>
                            </article>
                        </div>
                        <div class="col-md-6 col-lg-4">
                            <article class="cartao-recurso">
                                <svg aria-hidden="true" class="icone-linha" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7" viewBox="0 0 24 24">
                                    <circle cx="12" cy="12" r="9">
                                    </circle>
                                    <circle cx="12" cy="12" r="5">
                                    </circle>
                                    <circle cx="12" cy="12" r="1">
                                    </circle>
                                </svg>
                                <h3>Metas</h3>
                                <p>Acompanhe o quanto já guardou para cada objetivo.</p>
                            </article>
                        </div>
                        <div class="col-md-6 col-lg-4">
                            <article class="cartao-recurso">
                                <svg aria-hidden="true" class="icone-linha" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7" viewBox="0 0 24 24">
                                    <rect height="14" rx="2" width="20" x="2" y="5">
                                    </rect>
                                    <path d="M2 10h20">
                                    </path>
                                </svg>
                                <h3>Cartões</h3>
                                <p>Veja limites, faturas e datas de vencimento.</p>
                            </article>
                        </div>
                    </div>
                </div>
            </section>
            <section class="secao-publica" id="como-funciona">
                <div class="container">
                    <h2 class="mb-4">Como funciona</h2>
                    <div class="row g-4">
                        <div class="col-md-4">
                            <div class="passo">
                                <strong>01</strong>
                                <h3 class="h5 mt-3">Crie sua conta</h3>
                                <p>Informe seus dados para começar.</p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="passo">
                                <strong>02</strong>
                                <h3 class="h5 mt-3">Registre movimentações</h3>
                                <p>Adicione receitas e despesas com categoria e data.</p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="passo">
                                <strong>03</strong>
                                <h3 class="h5 mt-3">Acompanhe o painel</h3>
                                <p>Consulte saldos, categorias e metas.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
            <section class="secao-publica text-center">
                <div class="container">
                    <h2>Comece a organizar suas finanças</h2>
                    <p class="text-secondary">Acesse o Finnova e acompanhe seus registros em um só painel.</p>
                    <a class="btn botao-principal mt-2" href="cadastro.php">Criar conta</a>
                </div>
            </section>
        </main>
        <footer class="rodape-publico">
            <div class="container d-flex flex-wrap justify-content-between gap-3">
                <span>
                    Finnova ·
                    <span id="ano-atual">2026</span>
                </span>
                <div class="d-flex gap-3">
                    <a href="login.php">Entrar</a>
                    <a href="cadastro.php">Criar conta</a>
                </div>
            </div>
        </footer>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js">
        </script>
        <script>
            document.getElementById('ano-atual').textContent = new Date().getFullYear();
        </script>
    </body>
</html>