
<?php
include("config/conexao.php");

// Recebe o ID do evento pela URL.
$id = isset($_GET["id"]) ? intval($_GET["id"]) : 0;

// Busca somente eventos aprovados e com data atual ou futura.
$sql = "SELECT eventos.*, categorias.nome AS categoria_nome
FROM eventos
INNER JOIN categorias ON eventos.categoria_id = categorias.id
WHERE eventos.id = ?
AND eventos.status = 'aprovado'
AND eventos.data_evento >= CURDATE()";

$stmt = mysqli_prepare($conexao, $sql);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

$resultado = mysqli_stmt_get_result($stmt);
$evento = mysqli_fetch_assoc($resultado);

mysqli_stmt_close($stmt);
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detalhes do Evento - Agenda Cultural CG</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="css/style.css">
    <link rel="icon" href="img/logo.svg" type="image/svg+xml">
</head>
<body>

    <header>
        <a href="index.html" class="marca">
            <img src="img/logo.svg" alt="" class="logo">
            <h1>Agenda Cultural <span>CG</span></h1>
        </a>

        <p>Conheça os eventos culturais de Campo Grande!</p>

        <nav>
            <a href="index.html">Início</a>
            <a href="eventos.php">Eventos</a>
            <a href="cadastro-evento.php">Cadastrar evento</a>
            <a href="login.php">Entrar</a>
        </nav>
    </header>

    <main>

        <section>

            <?php if ($evento) { ?>

                <h2>
                    <?php echo htmlspecialchars($evento["nome"]); ?>
                </h2>

                <img
                    src="<?php echo htmlspecialchars($evento["imagem"]); ?>"
                    alt="<?php echo htmlspecialchars($evento["nome"]); ?>"
                    class="banner"
                >

                <p>
                    <strong>Categoria:</strong>
                    <?php echo htmlspecialchars($evento["categoria_nome"]); ?>
                </p>

                <p>
                    <strong>Data:</strong>
                    <?php echo date("d/m/Y", strtotime($evento["data_evento"])); ?>
                </p>

                <p>
                    <strong>Horário:</strong>
                    <?php echo substr($evento["hora_inicio"], 0, 5); ?>
                    até
                    <?php echo substr($evento["hora_fim"], 0, 5); ?>
                </p>

                <p>
                    <strong>Local:</strong>
                    <?php echo htmlspecialchars($evento["local_nome"]); ?>
                </p>

                <p>
                    <strong>Endereço:</strong>
                    <?php echo htmlspecialchars($evento["endereco"]); ?>
                </p>

                <p>
                    <strong>Entrada:</strong>

                    <?php if ($evento["tipo_ingresso"] == "gratuito") { ?>
                        Gratuita
                    <?php } else { ?>
                        R$ <?php echo number_format($evento["valor"], 2, ",", "."); ?>
                    <?php } ?>
                </p>

                <h3>Sobre o evento</h3>

                <p>
                    <?php echo nl2br(htmlspecialchars($evento["descricao"])); ?>
                </p>

            <?php } else { ?>

                <h2>Evento não encontrado</h2>

                <p>
                    Este evento não existe, ainda não foi aprovado
                    ou não está mais disponível.
                </p>

            <?php } ?>

            <a href="eventos.php">Voltar para os eventos</a>

        </section>

    </main>

    <footer>
        <p>Agenda Cultural CG - Campo Grande, MS</p>
    </footer>

</body>
</html>
