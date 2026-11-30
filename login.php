
<?php
session_start();

include("config/conexao.php");

$mensagem = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = $_POST["email"];
    $senha = $_POST["senha"];

    $sql = "SELECT * FROM usuarios WHERE email = ?";

    $stmt = mysqli_prepare($conexao, $sql);

    mysqli_stmt_bind_param($stmt, "s", $email);
    mysqli_stmt_execute($stmt);

    $resultado = mysqli_stmt_get_result($stmt);

    if (mysqli_num_rows($resultado) > 0) {

        $usuario = mysqli_fetch_assoc($resultado);

        if (password_verify($senha, $usuario["senha"])) {

            if ($usuario["ativo"] == 0) {
                $mensagem = "Esta conta está desativada.";
            } else {

                session_regenerate_id(true);

                $_SESSION["id"] = $usuario["id"];
                $_SESSION["nome"] = $usuario["nome"];
                $_SESSION["perfil"] = $usuario["perfil"];

                if ($usuario["perfil"] == "administrador") {
                    header("Location: admin.php");
                    exit;
                }

                if ($usuario["perfil"] == "curador") {
                    header("Location: curador.php");
                    exit;
                }

                if ($usuario["perfil"] == "organizador") {
                    header("Location: index.html");
                    exit;
                }
            }

        } else {
            $mensagem = "Senha incorreta.";
        }

    } else {
        $mensagem = "E-mail não encontrado.";
    }

    mysqli_stmt_close($stmt);
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Entrar - Agenda Cultural CG</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="icon" href="img/logo.svg" type="image/svg+xml">
</head>
<body>

    <header>
        <a href="index.html" class="marca">
            <img src="img/logo.svg" alt="" class="logo">
            <h1>Agenda Cultural <span>CG</span></h1>
        </a>

        <p>Acesse sua conta</p>

        <nav>
            <a href="index.html">Início</a>
            <a href="eventos.php">Eventos</a>
            <a href="cadastro-usuario.php">Criar conta</a>
        </nav>
    </header>

    <main>
        <section>
            <h2>Entrar na plataforma</h2>

            <p>Entre para acessar as funcionalidades da Agenda Cultural CG.</p>

            <form method="POST" action="">

                <div>
                    <label for="email">E-mail:</label>
                    <input type="email" id="email" name="email"
                           placeholder="Digite seu e-mail" required>
                </div>

                <br>

                <div>
                    <label for="senha">Senha:</label>
                    <input type="password" id="senha" name="senha"
                           placeholder="Digite sua senha" required>
                </div>

                <br>

                <button type="submit">Entrar</button>

            </form>

            <p><?php echo htmlspecialchars($mensagem); ?></p>

            <p>
                Ainda não tem uma conta?
                <a href="cadastro-usuario.php">Crie sua conta</a>
            </p>
        </section>
    </main>

    <footer>
        <p>Agenda Cultural CG - Campo Grande, MS</p>
    </footer>

</body>
</html>
