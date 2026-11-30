
<?php
include("verificar-login.php");

if ($_SESSION["perfil"] != "organizador" && $_SESSION["perfil"] != "administrador") {
    echo "Você não tem permissão para cadastrar eventos.";
    exit;
}

include("config/conexao.php");

$mensagem = "";

$sql_categorias = "SELECT * FROM categorias ORDER BY nome";
$resultado_categorias = mysqli_query($conexao, $sql_categorias);

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nome = $_POST["nome"];
    $descricao = $_POST["descricao"];
    $categoria = $_POST["categoria"];
    $data = $_POST["data"];
    $hora_inicio = $_POST["hora_inicio"];
    $hora_fim = $_POST["hora_fim"];
    $local_nome = $_POST["local_nome"];
    $endereco = $_POST["endereco"];
    $imagem = $_POST["imagem"];
    $tipo_ingresso = $_POST["tipo_ingresso"];
    $valor = $_POST["valor"];

    $sql = "INSERT INTO eventos
    (usuario_id, categoria_id, nome, descricao, data_evento,
    hora_inicio, hora_fim, local_nome, endereco, imagem,
    tipo_ingresso, valor)
    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

    $stmt = mysqli_prepare($conexao, $sql);

    mysqli_stmt_bind_param(
        $stmt,
        "iisssssssssd",
        $_SESSION["id"],
        $categoria,
        $nome,
        $descricao,
        $data,
        $hora_inicio,
        $hora_fim,
        $local_nome,
        $endereco,
        $imagem,
        $tipo_ingresso,
        $valor
    );

    if (mysqli_stmt_execute($stmt)) {
        $mensagem = "Evento enviado com sucesso! Aguarde a aprovação do curador.";
    } else {
        $mensagem = "Erro ao cadastrar o evento. Tente novamente.";
    }

    mysqli_stmt_close($stmt);
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastrar Evento - Agenda Cultural CG</title>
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
        <p>Cadastre seu evento cultural</p>

        <nav>
            <a href="index.html">Início</a>
            <a href="eventos.html">Eventos</a>
            <a href="logout.php">Sair</a>
        </nav>
    </header>

    <main>
        <section>
            <h2>Novo evento</h2>

            <p>
                Preencha os dados abaixo para enviar seu evento
                cultural para análise.
            </p>

            <form method="POST" action="">

                <div>
                    <label for="nome">Nome do evento:</label>
                    <input type="text" id="nome" name="nome"
                    placeholder="Ex.: Festival Cultural"
                    maxlength="150" required>
                </div>

                <br>

                <div>
                    <label for="descricao">Descrição:</label>
                    <textarea id="descricao" name="descricao"
                    rows="4" placeholder="Descreva o evento"
                    required></textarea>
                </div>

                <br>

                <div>
                    <label for="categoria">Categoria:</label>
                    <select id="categoria" name="categoria" required>
                        <option value="">Selecione uma categoria</option>

                        <?php while ($categoria = mysqli_fetch_assoc($resultado_categorias)) { ?>
                            <option value="<?php echo $categoria["id"]; ?>">
                                <?php echo htmlspecialchars($categoria["nome"]); ?>
                            </option>
                        <?php } ?>

                    </select>
                </div>

                <br>

                <div>
                    <label for="data">Data:</label>
                    <input type="date" id="data" name="data"
                    min="<?php echo date('Y-m-d'); ?>" required>
                </div>

                <br>

                <div>
                    <label for="hora_inicio">Horário de início:</label>
                    <input type="time" id="hora_inicio"
                    name="hora_inicio" required>
                </div>

                <br>

                <div>
                    <label for="hora_fim">Horário de término:</label>
                    <input type="time" id="hora_fim"
                    name="hora_fim" required>
                </div>

                <br>

                <div>
                    <label for="local_nome">Nome do local:</label>
                    <input type="text" id="local_nome"
                    name="local_nome"
                    placeholder="Ex.: Parque das Nações Indígenas"
                    maxlength="150" required>
                </div>

                <br>

                <div>
                    <label for="endereco">Endereço:</label>
                    <input type="text" id="endereco" name="endereco"
                    placeholder="Rua, número e bairro"
                    maxlength="255" required>
                </div>

                <br>

                <div>
                    <label for="imagem">Link da imagem do evento:</label>
                    <input type="url" id="imagem" name="imagem"
                    placeholder="https://exemplo.com/imagem.jpg"
                    maxlength="255" required>
                </div>

                <br>

                <div>
                    <label for="tipo_ingresso">Tipo de ingresso:</label>
                    <select id="tipo_ingresso" name="tipo_ingresso" required>
                        <option value="">Selecione</option>
                        <option value="gratuito">Gratuito</option>
                        <option value="pago">Pago</option>
                    </select>
                </div>

                <br>

                <div>
                    <label for="valor">Valor do ingresso:</label>
                    <input type="number" id="valor" name="valor"
                    step="0.01" min="0" value="0.00" required>
                </div>

                <br>

                <button type="submit">Enviar para aprovação</button>

            </form>

            <p><?php echo $mensagem; ?></p>

            <a href="eventos.html">Voltar para os eventos</a>
        </section>
    </main>

    <footer>
        <p>Agenda Cultural CG - Campo Grande, MS</p>
    </footer>

</body>
</html>
