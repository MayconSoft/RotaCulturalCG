
<?php
include("verificar-login.php");

if ($_SESSION["perfil"] != "curador" && $_SESSION["perfil"] != "administrador") {
    echo "Você não tem permissão para acessar esta página.";
    exit;
}

include("config/conexao.php");

$mensagem = "";

// Recebe a decisão do curador.
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $id = $_POST["id"];
    $acao = $_POST["acao"];

    if ($acao == "aprovar") {

        $sql = "UPDATE eventos SET status = 'aprovado',
        motivo_reprovacao = NULL WHERE id = ? AND status = 'pendente'";

        $stmt = mysqli_prepare($conexao, $sql);
        mysqli_stmt_bind_param($stmt, "i", $id);

        if (mysqli_stmt_execute($stmt) && mysqli_stmt_affected_rows($stmt) > 0) {
            $mensagem = "Evento aprovado com sucesso!";
        } else {
            $mensagem = "Não foi possível aprovar o evento.";
        }

        mysqli_stmt_close($stmt);

    } elseif ($acao == "reprovar") {

        $motivo = trim($_POST["motivo"]);

        if ($motivo == "") {
            $mensagem = "Informe o motivo da reprovação.";
        } else {

            $sql = "UPDATE eventos SET status = 'reprovado',
            motivo_reprovacao = ? WHERE id = ? AND status = 'pendente'";

            $stmt = mysqli_prepare($conexao, $sql);
            mysqli_stmt_bind_param($stmt, "si", $motivo, $id);

            if (mysqli_stmt_execute($stmt) && mysqli_stmt_affected_rows($stmt) > 0) {
                $mensagem = "Evento reprovado com sucesso!";
            } else {
                $mensagem = "Não foi possível reprovar o evento.";
            }

            mysqli_stmt_close($stmt);
        }
    }
}

// Busca os eventos que ainda estão aguardando análise.
$sql = "SELECT eventos.*, usuarios.nome AS organizador,
categorias.nome AS categoria_nome
FROM eventos
INNER JOIN usuarios ON eventos.usuario_id = usuarios.id
INNER JOIN categorias ON eventos.categoria_id = categorias.id
WHERE eventos.status = 'pendente'
ORDER BY eventos.data_evento ASC";

$resultado = mysqli_query($conexao, $sql);
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Painel do Curador - Agenda Cultural CG</title>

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

        <p>Painel do curador</p>

        <nav>
            <a href="index.html">Início</a>
            <a href="eventos.html">Eventos públicos</a>
            <a href="logout.php">Sair</a>
        </nav>
    </header>

    <main>

        <section>
            <h2>Eventos aguardando análise</h2>

            <p>
                Analise as informações enviadas pelos organizadores
                antes de tomar uma decisão.
            </p>

            <p>
                <?php echo htmlspecialchars($mensagem); ?>
            </p>
        </section>

        <section id="lista-pendentes">

            <?php if (mysqli_num_rows($resultado) > 0) { ?>

                <?php while ($evento = mysqli_fetch_assoc($resultado)) { ?>

                    <article class="evento-pendente">

                        <?php if (!empty($evento["imagem"])) { ?>
                            <img
                                src="<?php echo htmlspecialchars($evento["imagem"]); ?>"
                                alt="Imagem do evento"
                                class="capa"
                            >
                        <?php } ?>

                        <h3>
                            <?php echo htmlspecialchars($evento["nome"]); ?>
                        </h3>

                        <p>
                            <strong>Descrição:</strong>
                            <?php echo htmlspecialchars($evento["descricao"]); ?>
                        </p>

                        <p>
                            <strong>Organizador:</strong>
                            <?php echo htmlspecialchars($evento["organizador"]); ?>
                        </p>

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
                            <strong>Ingresso:</strong>
                            <?php echo htmlspecialchars($evento["tipo_ingresso"]); ?>

                            <?php if ($evento["tipo_ingresso"] == "pago") { ?>
                                - R$ <?php echo number_format($evento["valor"], 2, ",", "."); ?>
                            <?php } ?>
                        </p>

                        <p>
                            <strong>Status:</strong>
                            <span class="status">Pendente</span>
                        </p>

                        <div class="acoes">

                            <form method="POST" action="">
                                <input type="hidden" name="id"
                                value="<?php echo $evento["id"]; ?>">

                                <input type="hidden" name="acao"
                                value="aprovar">

                                <button type="submit">
                                    Aprovar evento
                                </button>
                            </form>

                            <form method="POST" action="">

                                <input type="hidden" name="id"
                                value="<?php echo $evento["id"]; ?>">

                                <input type="hidden" name="acao"
                                value="reprovar">

                                <label for="motivo<?php echo $evento["id"]; ?>">
                                    Motivo da reprovação:
                                </label>

                                <textarea
                                    id="motivo<?php echo $evento["id"]; ?>"
                                    name="motivo"
                                    rows="3"
                                    placeholder="Explique por que o evento foi reprovado."
                                ></textarea>

                                <button type="submit">
                                    Reprovar evento
                                </button>

                            </form>

                        </div>

                    </article>

                <?php } ?>

            <?php } else { ?>

                <p>Nenhum evento aguardando análise no momento.</p>

            <?php } ?>

        </section>

    </main>

    <footer>
        <p>Agenda Cultural CG - Campo Grande, MS</p>
    </footer>

</body>
</html>
