
<?php
include("config/conexao.php");

$mensagem = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nome = trim($_POST["nome"]);
    $email = trim($_POST["email"]);
    $senha = $_POST["senha"];
    $confirmar = $_POST["confirmar-senha"];

    if ($senha != $confirmar) {

        $mensagem = "As senhas não são iguais.";

    } else {

        // Criptografa a senha antes de salvar.
        $senha_criptografada = password_hash($senha, PASSWORD_DEFAULT);

        // Cadastra o usuário com perfil de organizador.
        $sql = "INSERT INTO usuarios (nome, email, senha, perfil)
                VALUES (?, ?, ?, 'organizador')";

        $stmt = mysqli_prepare($conexao, $sql);

        mysqli_stmt_bind_param(
            $stmt,
            "sss",
            $nome,
            $email,
            $senha_criptografada
        );

        if (mysqli_stmt_execute($stmt)) {

            $mensagem = "Cadastro realizado com sucesso! Agora você pode entrar.";

        } else {

            if (mysqli_errno($conexao) == 1062) {
                $mensagem = "Esse e-mail já está cadastrado.";
            } else {
                $mensagem = "Erro ao realizar cadastro.";
            }
        }

        mysqli_stmt_close($stmt);
    }
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Criar conta - Agenda Cultural CG</title>

    <link rel="stylesheet" href="css/style.css">
    <link rel="icon" href="img/logo.svg" type="image/svg+xml">
</head>
<body>

    <header>
        <a href="index.html" class="marca">
            <img src="img/logo.svg" alt="" class="logo">
            <h1>Agenda Cultural <span>CG</span></h1>
        </a>

        <p>Crie sua conta</p>

        <nav>
            <a href="index.html">Início</a>
            <a href="eventos.php">Eventos</a>
            <a href="login.php">Entrar</a>
        </nav>
    </header>

    <main>
        <section>
            <h2>Criar conta</h2>

            <p>Crie sua conta para cadastrar eventos culturais na Agenda Cultural CG.</p>

            <form method="POST" action="">

                <div>
                    <label for="nome">Nome:</label>
                    <input type="text" id="nome" name="nome"
                           placeholder="Digite seu nome" required>
                </div>

                <br>

                <div>
                    <label for="email">E-mail:</label>
                    <input type="email" id="email" name="email"
                           placeholder="Digite seu e-mail" required>
                </div>

                <br>

                <div>
                    <label for="senha">Senha:</label>
                    <input type="password" id="senha" name="senha"
                           placeholder="Crie uma senha" required>
                </div>

                <br>

                <div>
                    <label for="confirmar-senha">Confirmar senha:</label>
                    <input type="password" id="confirmar-senha"
                           name="confirmar-senha"
                           placeholder="Repita a senha" required>
                </div>

                <br>

                <button type="submit">Criar conta</button>

            </form>

            <p><?php echo $mensagem; ?></p>

            <p>
                Já tem uma conta?
                <a href="login.php">Entrar</a>
            </p>
        </section>
    </main>

    <footer>
        <p>Agenda Cultural CG - Campo Grande, MS</p>
    </footer>

</body>
</html>
