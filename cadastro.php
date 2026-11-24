<?php
session_start();

$erro = "";
if (isset($_POST['cadastrar'])) {

    $email = $_POST['email'];
    $nome = $_POST['nome'];
    $dt_nascimento = $_POST['nascimento'];
    $cpf = preg_replace('/\D/', '', $_POST['cpf']);
    $telefone = $_POST['telefone'];
    $senha = $_POST['senha'];
    $confirmarsenha = $_POST['confirmarsenha'];

    $url = "https://api-41z2.onrender.com/index.php?tipo=cadastrar&email=" . urlencode($email) . "&senha=" . urlencode($senha) . "&nome=" . urlencode($nome) . "&cpf=" . urlencode($cpf) . "&dt_nascimento=" . urlencode($dt_nascimento) . "&telefone=" . urlencode($telefone) . "&confirmarsenha=" . urlencode($confirmarsenha);

    $resposta = @file_get_contents($url);

    $dados = $resposta !== false ? json_decode($resposta, true) : null;

    if (empty($dados['sucesso'])) {
        $erro = $dados['mensagem'] ?? 'Erro ao conectar com a API.';
    } else {
        $_SESSION['email'] = $email;
        header('location:login.php');
        exit;
    }
}

?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Criar conta | Finanças</title>
    <link rel="stylesheet" href="css/login.css">
    <script src="js/login.js" defer></script>
    <script src="js/cadastro.js" defer></script>
    
</head>

<body>
    <main class="painel-marca">
        <img class="foto-marca"
            src="https://images.pexels.com/photos/34147402/pexels-photo-34147402.jpeg?auto=compress&amp;cs=tinysrgb&amp;w=1400"
            alt="" loading="eager" fetchpriority="high">
        <div class="conteudo">
            <a class="logo" href="login.php" aria-label="Finanças, página inicial">Finanças<span
                    class="ponto-logo">.</span></a>
            <div class="mensagem-marca">
                <p class="identificador">FINANÇAS PESSOAIS</p>
                <h2>Organize sua vida financeira.</h2>
                <p>Mais clareza para os seus objetivos.</p>
            </div>
            <p class="rodape-marca">© 2026 Finanças</p>
        </div>
    </main>
    <section class="login" aria-labelledby="titulo-pagina">
        <div class="area-formulario">
            <div class="cabecalho-mobile">Finanças<span>.</span></div>
            <div class="cartao-formulario">
                <p class="identificador identificador-formulario">COMECE POR AQUI</p>
                <h1 id="titulo-pagina">Crie sua conta</h1>
                <p class="subtitulo">Leva menos de um minuto.</p>
                <form method="post" action="" class="formulario" id="formulario" novalidate>
                    <div class="grupo-campos">
                        <div class="grupo-campo"><label for="nome">Nome completo</label><input id="nome" name="nome"
                                type="text" placeholder="Seu nome" autocomplete="name" required>
                            <small class="mensagem-erro" id="erro-nome"></small></div>
                    </div>
                    <div class="grade-campos">
                        <div class="grupo-campo"><label for="cpf">CPF</label><input id="cpf" name="cpf" maxlength="14" type="text"
                                placeholder="000.000.000-00" autocomplete="off" inputmode="numeric" required>
                            <small class="mensagem-erro" id="erro-cpf"></small></div>
                        <div class="grupo-campo"><label for="nascimento">Data de nascimento</label>
                            <input id="nascimento" type="date" placeholder="dd/mm/aaaa" name="nascimento" required>
                        
                            <small class="mensagem-erro" id="erro-nascimento"></small></div>
                    </div>
                    <div class="grupo-campo"><label for="telefone">Telefone</label><input id="telefone" name="telefone" maxlength="15"
                            type="tel" placeholder="(00) 00000-0000" autocomplete="tel" required>
                            <small class="mensagem-erro" id="erro-telefone"></small></div>
                    <div class="grupo-campo"><label for="email">E-mail</label><input id="email" name="email"
                            type="email" placeholder="seu@email.com" autocomplete="email" required>
                            <small class="mensagem-erro" id="erro-email"></small></div>
                    <div class="grade-campos">
                        <div class="grupo-campo"><label for="senha">Senha</label>
                            <div class="campo-senha"><input id="senha" name="senha" type="password"
                                    placeholder="Mínimo 8 caracteres" autocomplete="new-password" required><button
                                    class="mostrar-senha" type="button" aria-label="Mostrar senha" aria-pressed="false"
                                    data-alvo="senha"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                        stroke-width="1.7" aria-hidden="true">
                                        <path d="M2 12s3.6-6 10-6 10 6 10 6-3.6 6-10 6S2 12 2 12Z" />
                                        <circle cx="12" cy="12" r="3" />
                                    </svg></button></div>
                            <small class="mensagem-erro" id="erro-senha"></small>
                        </div>
                        <div class="grupo-campo"><label for="confirmar-senha">Confirmar senha</label>
                            <div class="campo-senha"><input id="confirmar-senha" name="confirmarsenha" type="password"
                                    placeholder="Repita a senha" autocomplete="new-password" required><button
                                    class="mostrar-senha" type="button" aria-label="Mostrar senha" aria-pressed="false"
                                    data-alvo="confirmar-senha"><svg viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="1.7" aria-hidden="true">
                                        <path d="M2 12s3.6-6 10-6 10 6 10 6-3.6 6-10 6S2 12 2 12Z" />
                                        <circle cx="12" cy="12" r="3" />
                                    </svg></button></div>
                            <small class="mensagem-erro" id="erro-confirmar-senha"></small>
                        </div>
                    </div>
                    <?php if ($erro != ""): ?>
                        <p class="mensagem-erro"><?= htmlspecialchars($erro) ?></p>
                    <?php endif; ?>
                    <button class="botao-principal" type="submit" name="cadastrar" value="1">Criar conta</button>
                    <p class="texto-alternativo">Já tem uma conta? <a href="login.php">Entrar</a></p>
                </form>
            </div>
            <p class="rodape-formulario">© 2026 Finanças. Todos os direitos reservados.</p>
        </div>
    </section>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.mask/1.14.16/jquery.mask.min.js"></script>

<script src="js/login.js" defer></script>
<script src="js/cadastro.js" defer></script>
</body>
</html>
