
<?php
include("verificar-login.php");

if ($_SESSION["perfil"] != "organizador") {
    echo "Você não tem permissão para acessar esta página.";
    exit;
}

include("config/conexao.php");

$usuario_id = $_SESSION["id"];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = intval($_POST["id"]);
} else {
    $id = intval($_GET["id"] ?? 0);
}

// Busca o evento do organizador.
$sql = "SELECT * FROM eventos
        WHERE id = ? AND usuario_id = ? AND status = 'reprovado'";

$stmt = mysqli_prepare($conexao, $sql);
mysqli_stmt_bind_param($stmt, "ii", $id, $usuario_id);
mysqli_stmt_execute($stmt);

$resultado = mysqli_stmt_get_result($stmt);
$evento = mysqli_fetch_assoc($resultado);

mysqli_stmt_close($stmt);

if (!$evento) {
    echo "Evento não encontrado ou não pode ser editado.";
    exit;
}

$mensagem = "";

// Salva as alterações.
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nome = trim($_POST["nome"] ?? "");
    $descricao = trim($_POST["descricao"] ?? "");
    $categoria_id = intval($_POST["categoria_id"] ?? 0);
    $data_evento = $_POST["data_evento"] ?? "";
    $hora_inicio = $_POST["hora_inicio"] ?? "";
    $hora_fim = $_POST["hora_fim"] ?? "";
    $local_nome = trim($_POST["local_nome"] ?? "");
    $endereco = trim($_POST["endereco"] ?? "");
    $imagem = trim($_POST["imagem"] ?? "");
    $tipo_ingresso = $_POST["tipo_ingresso"] ?? "";
    $valor = floatval(str_replace(",", ".", $_POST["valor"] ?? "0"));

    if (
        $nome == "" || $descricao == "" || $categoria_id <= 0 ||
        $data_evento == "" || $hora_inicio == "" || $hora_fim == "" ||
        $local_nome == "" || $endereco == "" || $imagem == ""
    ) {
        $mensagem = "Preencha todos os campos.";
    } elseif (!in_array($tipo_ingresso, ["gratuito", "pago"])) {
        $mensagem = "Tipo de ingresso inválido.";
    } elseif ($tipo_ingresso == "pago" && $valor <= 0) {
        $mensagem = "Informe um valor válido para o ingresso.";
    } else {

        // Evento gratuito fica com valor zero.
        if ($tipo_ingresso == "gratuito") {
            $valor = 0;
        }

        $sql_update = "UPDATE eventos SET
            categoria_id = ?,
            nome = ?,
            descricao = ?,
            data_evento = ?,
            hora_inicio = ?,
            hora_fim = ?,
            local_nome = ?,
            endereco = ?,
            imagem = ?,
            tipo_ingresso = ?,
            valor = ?,
            status = 'pendente',
            motivo_reprovacao = NULL
            WHERE id = ? AND usuario_id = ?";

        $stmt_update = mysqli_prepare($conexao, $sql_update);

        mysqli_stmt_bind_param(
            $stmt_update,
            "isssssssssdii",
            $categoria_id,
            $nome,
            $descricao,
            $data_evento,
            $hora_inicio,
            $hora_fim,
            $local_nome,
            $endereco,
            $imagem,
            $tipo_ingresso,
            $valor,
            $id,
            $usuario_id
        );

        if (mysqli_stmt_execute($stmt_update)) {
            mysqli_stmt_close($stmt_update);
            header("Location: meus-eventos.php");
            exit;
        } else {
            $mensagem = "Erro ao atualizar o evento.";
        }

        mysqli_stmt_close($stmt_update);
    }

    // Mantém os dados preenchidos caso exista algum erro.
    $evento["nome"] = $nome;
    $evento["descricao"] = $descricao;
    $evento["categoria_id"] = $categoria_id;
    $evento["data_evento"] = $data_evento;
    $evento["hora_inicio"] = $hora_inicio;
    $evento["hora_fim"] = $hora_fim;
    $evento["local_nome"] = $local_nome;
    $evento["endereco"] = $endereco;
    $evento["imagem"] = $imagem;
    $evento["tipo_ingresso"] = $tipo_ingresso;
    $evento["valor"] = $valor;
}

// Busca as categorias.
$sql_categorias = "SELECT * FROM categorias ORDER BY nome";
$resultado_categorias = mysqli_query($conexao, $sql_categorias);
?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar evento - Agenda Cultural CG</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>

    <main>

        <section>
            <h2>Corrigir evento</h2>

            <p>
                Altere as informações necessárias e envie novamente
                seu evento para análise.
            </p>

            <?php if ($mensagem != "") { ?>
                <p><?php echo htmlspecialchars($mensagem); ?></p>
            <?php } ?>

            <form action="editar-evento.php" method="POST">

                <input type="hidden" name="id"
                    value="<?php echo $evento["id"]; ?>">

                <label>Nome do evento:</label>
                <input type="text" name="nome" required
                    value="<?php echo htmlspecialchars($evento["nome"]); ?>">

                <label>Descrição:</label>
                <textarea name="descricao" required><?php
                    echo htmlspecialchars($evento["descricao"]);
                ?></textarea>

                <label>Categoria:</label>
                <select name="categoria_id" required>
                    <?php while ($categoria = mysqli_fetch_assoc($resultado_categorias)) { ?>
                        <option value="<?php echo $categoria["id"]; ?>"
                            <?php
                            if ($evento["categoria_id"] == $categoria["id"]) {
                                echo "selected";
                            }
                            ?>>
                            <?php echo htmlspecialchars($categoria["nome"]); ?>
                        </option>
                    <?php } ?>
                </select>

                <label>Data:</label>
                <input type="date" name="data_evento" required
                    value="<?php echo $evento["data_evento"]; ?>">

                <label>Horário de início:</label>
                <input type="time" name="hora_inicio" required
                    value="<?php echo $evento["hora_inicio"]; ?>">

                <label>Horário de término:</label>
                <input type="time" name="hora_fim" required
                    value="<?php echo $evento["hora_fim"]; ?>">

                <label>Nome do local:</label>
                <input type="text" name="local_nome" required
                    value="<?php echo htmlspecialchars($evento["local_nome"]); ?>">

                <label>Endereço:</label>
                <input type="text" name="endereco" required
                    value="<?php echo htmlspecialchars($evento["endereco"]); ?>">

                <label>Link da imagem:</label>
                <input type="url" name="imagem" required
                    value="<?php echo htmlspecialchars($evento["imagem"]); ?>">

                <label>Tipo de ingresso:</label>
                <select name="tipo_ingresso" required>
                    <option value="gratuito"
                        <?php if ($evento["tipo_ingresso"] == "gratuito") echo "selected"; ?>>
                        Gratuito
                    </option>

                    <option value="pago"
                        <?php if ($evento["tipo_ingresso"] == "pago") echo "selected"; ?>>
                        Pago
                    </option>
                </select>

                <label>Valor do ingresso:</label>
                <input type="number" name="valor" step="0.01" min="0"
                    value="<?php echo $evento["valor"]; ?>">

                <button type="submit">
                    Salvar alterações e reenviar
                </button>

            </form>

            <p>
                <a href="meus-eventos.php">Voltar para meus eventos</a>
            </p>

        </section>

    </main>

</body>
</html>
