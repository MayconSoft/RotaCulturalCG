
<?php
include("config/conexao.php");

// Busca somente eventos aprovados e que ainda não passaram.
$sql = "SELECT eventos.*, categorias.nome AS categoria_nome
FROM eventos
INNER JOIN categorias ON eventos.categoria_id = categorias.id
WHERE eventos.status = 'aprovado'
AND eventos.data_evento >= CURDATE()
ORDER BY eventos.data_evento ASC";

$resultado = mysqli_query($conexao, $sql);

// Busca as categorias cadastradas no banco.
$sql_categorias = "SELECT * FROM categorias ORDER BY nome";
$resultado_categorias = mysqli_query($conexao, $sql_categorias);
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Eventos - Agenda Cultural CG</title>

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

        <p>Encontre eventos culturais em Campo Grande!</p>

        <nav>
            <a href="index.html">Início</a>
            <a href="eventos.php">Eventos</a>
            <a href="#lista-eventos">Lista de eventos</a>
            <a href="cadastro-evento.php">Cadastrar evento</a>
            <a href="login.php">Entrar</a>
        </nav>
    </header>

    <main>

        <section>
            <h2>Todos os eventos</h2>

            <p>
                Encontre shows, feiras, festivais e outras atividades
                culturais de Campo Grande.
            </p>

            <div class="filtros">

                <label for="categoria">Categoria:</label>

                <select id="categoria">
                    <option value="todos">Todas as categorias</option>

                    <?php while ($categoria = mysqli_fetch_assoc($resultado_categorias)) { ?>

                        <option value="<?php echo $categoria["id"]; ?>">
                            <?php echo htmlspecialchars($categoria["nome"]); ?>
                        </option>

                    <?php } ?>
                </select>

                <label for="data">Data:</label>
                <input type="date" id="data">

                <button type="button" id="botaoFiltrar">
                    Filtrar eventos
                </button>

                <button type="button" id="botaoLimpar">
                    Limpar filtros
                </button>

            </div>
        </section>

        <section id="lista-eventos">

            <h2>Eventos disponíveis</h2>

            <?php if (mysqli_num_rows($resultado) > 0) { ?>

                <?php while ($evento = mysqli_fetch_assoc($resultado)) { ?>

                    <article class="evento"
                        data-categoria="<?php echo $evento["categoria_id"]; ?>"
                        data-data="<?php echo $evento["data_evento"]; ?>">

                        <img
                            src="<?php echo htmlspecialchars($evento["imagem"]); ?>"
                            alt="<?php echo htmlspecialchars($evento["nome"]); ?>"
                            class="capa"
                        >

                        <h3>
                            <?php echo htmlspecialchars($evento["nome"]); ?>
                        </h3>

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
                            <?php if ($evento["tipo_ingresso"] == "gratuito") { ?>
                                Entrada gratuita
                            <?php } else { ?>
                                Ingresso: R$
                                <?php echo number_format($evento["valor"], 2, ",", "."); ?>
                            <?php } ?>
                        </p>

                        <a href="detalhes-evento.php?id=<?php echo $evento["id"]; ?>">
                            Ver detalhes
                        </a>

                    </article>

                <?php } ?>

            <?php } else { ?>

                <p>Nenhum evento aprovado disponível no momento.</p>

            <?php } ?>

            <p id="mensagem-vazia" hidden>
                Nenhum evento encontrado com esses filtros.
            </p>

        </section>

    </main>

    <footer>
        <p>Agenda Cultural CG - Campo Grande, MS</p>
    </footer>

    <script>
        const campoCategoria = document.getElementById("categoria");
        const campoData = document.getElementById("data");
        const botaoFiltrar = document.getElementById("botaoFiltrar");
        const botaoLimpar = document.getElementById("botaoLimpar");
        const mensagemVazia = document.getElementById("mensagem-vazia");

        function filtrarEventos() {

            const categoriaSelecionada = campoCategoria.value;
            const dataSelecionada = campoData.value;
            const eventos = document.querySelectorAll(".evento");

            let encontrados = 0;

            eventos.forEach(function(evento) {

                const categoriaEvento = evento.dataset.categoria;
                const dataEvento = evento.dataset.data;

                const correspondeCategoria =
                    categoriaSelecionada === "todos" ||
                    categoriaSelecionada === categoriaEvento;

                const correspondeData =
                    dataSelecionada === "" ||
                    dataSelecionada === dataEvento;

                if (correspondeCategoria && correspondeData) {
                    evento.hidden = false;
                    encontrados++;
                } else {
                    evento.hidden = true;
                }

            });

            mensagemVazia.hidden = encontrados > 0;
        }

        function limparFiltros() {

            campoCategoria.value = "todos";
            campoData.value = "";

            filtrarEventos();
        }

        botaoFiltrar.addEventListener("click", filtrarEventos);
        botaoLimpar.addEventListener("click", limparFiltros);

    </script>

</body>
</html>
