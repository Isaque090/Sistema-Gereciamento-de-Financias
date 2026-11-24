<header class="topo-pagina">
    <div>
        <h1>
            <?= htmlspecialchars($titulo) ?>
        </h1>
        <p>
            <?= htmlspecialchars($subtitulo) ?>
        </p>
    </div>

    <div class="dropdown">
        <button aria-expanded="false" class="botao-perfil dropdown-toggle" data-bs-toggle="dropdown" type="button">

            <span class="avatar">
                <?= htmlspecialchars(mb_strtoupper(mb_substr($_SESSION['nome'] ?? 'U', 0, 1))) ?>
            </span>

            Minha conta
        </button>

        <ul class="dropdown-menu dropdown-menu-end">
            <li>
                <h2 class="dropdown-header">
                    <?= htmlspecialchars($_SESSION['nome'] ?? 'Usuário') ?>
                </h2>
            </li>
            <li>
                <a class="dropdown-item" href="perfil.php">
                    Perfil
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
                <a class="sair" href="inc/sair.php">
                    Sair
                </a>
            </li>
        </ul>
    </div>
</header>