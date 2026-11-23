<?php

$mensagem = "";
$sucesso = false;

if (isset($_POST['enviar_codigo'])) {

    $email = trim($_POST["email"] ?? "");

    $url = "http://localhost/financas/api/index.php?tipo=recuperar_senha&email=" . urlencode($email);

    $resposta = @file_get_contents($url);

    if ($resposta !== false) {

        $dados = json_decode($resposta, true);

        if (!empty($dados["sucesso"])) {

            $sucesso = true;
            $mensagem = $dados["mensagem"] ?? "Solicitação recebida.";
            header('location:codigo.php');

        } else {

            $mensagem = $dados["mensagem"] ?? "Não foi possível processar a solicitação.";
        }

    }

}

?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recuperar senha | Finanças</title>
    <link rel="stylesheet" href="css/login.css">
    <script src="js/login.js" defer></script>
</head>

<body>
    <main class="painel-marca">
        <img class="foto-marca"
            src="https://images.pexels.com/photos/34147402/pexels-photo-34147402.jpeg?auto=compress&amp;cs=tinysrgb&amp;w=1400"
            alt="" loading="eager" fetchpriority="high">
        <div class="conteudo">
            <a class="logo" href="login.html" aria-label="Finanças, página inicial">Finanças<span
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
                <p class="identificador identificador-formulario">RECUPERAÇÃO DE ACESSO</p>
                <h1 id="titulo-pagina">Esqueceu a senha?</h1>
                <p class="subtitulo">Informe o e-mail da sua conta e enviaremos um link para criar uma nova senha.</p>

                <form method="post" action="recuperar_senha.php" class="formulario" novalidate>

                    <div class="grupo-campo">

                        <label for="email">
                            E-mail
                        </label>

                        <input id="email" name="email" type="email" placeholder="seu@email.com" autocomplete="email"
                            value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required>

                    </div>

                    <button class="botao-principal" type="submit" name="enviar_codigo">
                        Enviar código
                    </button>


                    <p class="texto-alternativo">
                        <a href="login.php">
                            Voltar para o login
                        </a>
                    </p>

                </form>

            </div>
            <p class="subtitulo">
                Informe o e-mail da sua conta e enviaremos
                um código de verificação para recuperar sua senha.
            </p>
        </div>
    </section>
</body>

</html>