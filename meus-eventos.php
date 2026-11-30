
<?php
include("verificar-login.php");

if ($_SESSION["perfil"] != "organizador") {
    echo "Você não tem permissão para acessar esta página.";
    exit;
}

include("config/conexao.php");

$usuario_id = $_SESSION["id"];

// Busca somente os eventos cadastrados pelo organizador logado.
$sql = "SELECT * FROM eventos
        WHERE usuario_id = ?
        ORDER BY data_evento DESC";

$stmt = mysqli_prepare($conexao, $sql);
mysqli_stmt_bind_param($stmt, "i", $usuario_id);
mysqli_stmt_execute($stmt);

$resultado = mysqli_stmt_get_result($stmt);
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Meus eventos - Agenda Cultural CG</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<header>
    <a href="index.html" class="marca">
        <img src="img/logo.svg" alt="" class="logo">
        <h1>Agenda Cultural <span>CG</span></h1>
    </a>

    <p>Meus eventos</p>

    <nav>
        <a href="index.html">Início</a>
        <a href="cadastro-evento.php">Cadastrar evento</a>
        <a href="logout.php">Sair</a>
    </nav>
</header>

<main>

    <section>
        <h2>Meus eventos cadastrados</h2>

        <p>Acompanhe aqui a situação dos eventos que você cadastrou.</p>
    </section>

    <section>

        <?php if (mysqli_num_rows($resultado) > 0) { ?>

            <?php while ($evento = mysqli_fetch_assoc($resultado)) { ?>

                <article class="evento-pendente">

                    <h3>
                        <?php echo htmlspecialchars($evento["nome"]); ?>
                    </h3>

                    <p>
                        <strong>Data:</strong>
                        <?php echo date("d/m/Y", strtotime($evento["data_evento"])); ?>
                    </p>

                    <p>
                        <strong>Local:</strong>
                        <?php echo htmlspecialchars($evento["local_nome"]); ?>
                    </p>

                    <p>
                        <strong>Status:</strong>
                        <?php echo htmlspecialchars($evento["status"]); ?>
                    </p>

                    <?php if ($evento["status"] == "reprovado") { ?>

                        <p>
                            <strong>Motivo da reprovação:</strong>
                            <?php echo htmlspecialchars($evento["motivo_reprovacao"]); ?>
                        </p>

                    <?php } ?>

                </article>

            <?php } ?>

        <?php } else { ?>

            <p>Você ainda não cadastrou nenhum evento.</p>

        <?php } ?>

    </section>

</main>

<footer>
    <p>Agenda Cultural CG - Campo Grande, MS</p>
</footer>

</body>
</html>

<?php
mysqli_stmt_close($stmt);
?>
