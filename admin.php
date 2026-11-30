
<?php
include("verificar-perfil.php");
include("config/conexao.php");

$mensagem = "";

// Cadastrar ou remover uma categoria.
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $acao = $_POST["acao"] ?? "";

    if ($acao == "adicionar") {

        $nome = trim($_POST["categoria"] ?? "");

        if ($nome == "") {
            $mensagem = "Digite o nome da categoria.";
        } else {

            // Verifica se a categoria já existe.
            $sql_verificar = "SELECT id FROM categorias WHERE nome = ?";
            $stmt = mysqli_prepare($conexao, $sql_verificar);
            mysqli_stmt_bind_param($stmt, "s", $nome);
            mysqli_stmt_execute($stmt);

            $resultado_verificar = mysqli_stmt_get_result($stmt);

            if (mysqli_num_rows($resultado_verificar) > 0) {
                $mensagem = "Essa categoria já está cadastrada.";
            } else {

                $sql = "INSERT INTO categorias (nome) VALUES (?)";
                $stmt_inserir = mysqli_prepare($conexao, $sql);
                mysqli_stmt_bind_param($stmt_inserir, "s", $nome);

                if (mysqli_stmt_execute($stmt_inserir)) {
                    $mensagem = "Categoria cadastrada com sucesso!";
                } else {
                    $mensagem = "Erro ao cadastrar categoria.";
                }

                mysqli_stmt_close($stmt_inserir);
            }

            mysqli_stmt_close($stmt);
        }

    } elseif ($acao == "remover") {

        $id = intval($_POST["id"] ?? 0);

        $sql = "DELETE FROM categorias WHERE id = ?";
        $stmt = mysqli_prepare($conexao, $sql);
        mysqli_stmt_bind_param($stmt, "i", $id);

        if (mysqli_stmt_execute($stmt)) {

            if (mysqli_stmt_affected_rows($stmt) > 0) {
                $mensagem = "Categoria removida com sucesso!";
            } else {
                $mensagem = "Categoria não encontrada.";
            }

        } else {
            $mensagem = "Não foi possível remover. Essa categoria pode estar sendo usada por algum evento.";
        }

        mysqli_stmt_close($stmt);
    }
}

// Busca as categorias cadastradas.
$sql_categorias = "SELECT * FROM categorias ORDER BY nome";
$resultado_categorias = mysqli_query($conexao, $sql_categorias);

// Busca o resumo dos eventos.
$sql_eventos = "SELECT status, COUNT(*) AS quantidade
FROM eventos GROUP BY status";

$resultado_eventos = mysqli_query($conexao, $sql_eventos);

$pendentes = 0;
$aprovados = 0;
$reprovados = 0;

while ($linha = mysqli_fetch_assoc($resultado_eventos)) {

    if ($linha["status"] == "pendente") {
        $pendentes = $linha["quantidade"];
    }

    if ($linha["status"] == "aprovado") {
        $aprovados = $linha["quantidade"];
    }

    if ($linha["status"] == "reprovado") {
        $reprovados = $linha["quantidade"];
    }
}

// Busca os curadores cadastrados.
$sql_curadores = "SELECT id, nome, email, ativo
FROM usuarios
WHERE perfil = 'curador'
ORDER BY nome";

$resultado_curadores = mysqli_query($conexao, $sql_curadores);
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Painel Administrativo - Agenda Cultural CG</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="css/style.css">
    <link rel="icon" href="img/logo.svg" type="image/svg+xml">

    <style>
        /* Lista de categorias */
        #listaCategorias {
            list-style: none;
            padding: 0;
            margin-top: 20px;
            max-width: 640px;
            display: grid;
            gap: 12px;
        }

        #listaCategorias li {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            padding: 15px 20px;
            background: white;
            border-left: 4px solid #fbbf24;
            border-radius: 10px;
            box-shadow: 0 4px 18px rgba(30, 27, 75, 0.08);
        }

        .form-remover {
            display: inline-flex !important;
            align-items: center;
            width: auto !important;
            max-width: none;
            padding: 0 !important;
            margin: 0 !important;
            background: transparent !important;
            box-shadow: none !important;
        }

        .form-remover button[type="submit"] {
            display: inline-block;
            width: auto !important;
            min-width: 90px;
            padding: 8px 14px;
            margin: 0;
            font-size: 13px;
            background-color: #fee2e2;
            color: #dc2626;
            border: none;
            border-radius: 8px;
        }

        .form-remover button[type="submit"]:hover {
            background-color: #dc2626;
            color: white;
            box-shadow: none;
        }

        /* Lista de curadores */
        #listaCuradores {
            list-style: none;
            padding: 0;
            margin-top: 20px;
            max-width: 640px;
            display: grid;
            gap: 12px;
        }

        #listaCuradores li {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            padding: 15px 20px;
            background: white;
            border-radius: 10px;
            box-shadow: 0 4px 18px rgba(30, 27, 75, 0.08);
        }

        .situacao-ativo {
            color: #15803d;
            font-weight: 600;
        }

        .situacao-inativo {
            color: #dc2626;
            font-weight: 600;
        }
    </style>
</head>

<body>

    <header>
        <a href="index.html" class="marca">
            <img src="img/logo.svg" alt="" class="logo">
            <h1>Agenda Cultural <span>CG</span></h1>
        </a>

        <p>Painel administrativo</p>

        <nav>
            <a href="index.html">Início</a>
            <a href="eventos.php">Eventos públicos</a>
            <a href="cadastro-evento.php">Cadastrar evento</a>
            <a href="curador.php">Painel do curador</a>
            <a href="logout.php">Sair</a>
        </nav>
    </header>

    <main>

        <section>
            <h2>Bem-vindo, administrador!</h2>
            <p>Gerencie as categorias, os curadores e acompanhe os eventos.</p>
        </section>

        <!-- Gerenciamento de categorias -->
        <section>

            <h2>Gerenciar categorias</h2>

            <p><?php echo htmlspecialchars($mensagem); ?></p>

            <form method="POST" action="">

                <input type="hidden" name="acao" value="adicionar">

                <label for="categoria">Nome da categoria:</label>

                <input
                    type="text"
                    id="categoria"
                    name="categoria"
                    placeholder="Ex.: Teatro"
                    maxlength="60"
                    required
                >

                <button type="submit">Adicionar categoria</button>

            </form>

            <h3>Categorias cadastradas</h3>

            <ul id="listaCategorias">

                <?php while ($categoria = mysqli_fetch_assoc($resultado_categorias)) { ?>

                    <li>

                        <span>
                            <?php echo htmlspecialchars($categoria["nome"]); ?>
                        </span>

                        <form method="POST" action="" class="form-remover">

                            <input type="hidden" name="acao" value="remover">

                            <input
                                type="hidden"
                                name="id"
                                value="<?php echo $categoria["id"]; ?>"
                            >

                            <button
                                type="submit"
                                onclick="return confirm('Deseja realmente remover esta categoria?')"
                            >
                                Remover
                            </button>

                        </form>

                    </li>

                <?php } ?>

            </ul>

        </section>

        <!-- Gerenciamento de curadores -->
        <section>

            <h2>Gerenciar curadores</h2>

            <p>Cadastre novos curadores para analisar os eventos enviados.</p>

            <form method="POST" action="cadastrar-curador.php">

                <label for="nomeCurador">Nome do curador:</label>

                <input
                    type="text"
                    id="nomeCurador"
                    name="nome"
                    placeholder="Digite o nome completo"
                    maxlength="100"
                    required
                >

                <br><br>

                <label for="emailCurador">E-mail:</label>

                <input
                    type="email"
                    id="emailCurador"
                    name="email"
                    placeholder="Digite o e-mail"
                    required
                >

                <br><br>

                <label for="senhaCurador">Senha inicial:</label>

                <input
                    type="password"
                    id="senhaCurador"
                    name="senha"
                    placeholder="Crie uma senha"
                    required
                >

                <br><br>

                <button type="submit">Cadastrar curador</button>

            </form>

            <h3>Curadores cadastrados</h3>

            <ul id="listaCuradores">

                <?php while ($curador = mysqli_fetch_assoc($resultado_curadores)) { ?>

                    <li>

                        <span>
                            <?php echo htmlspecialchars($curador["nome"]); ?>
                            -
                            <?php echo htmlspecialchars($curador["email"]); ?>

                            <?php if ($curador["ativo"] == 1) { ?>
                                <span class="situacao-ativo">Ativo</span>
                            <?php } else { ?>
                                <span class="situacao-inativo">Desativado</span>
                            <?php } ?>
                        </span>

                    </li>

                <?php } ?>

            </ul>

        </section>

        <!-- Resumo dos eventos -->
        <section class="grade-eventos">

            <h2>Resumo dos eventos</h2>

            <p>
                <strong>Aguardando análise:</strong>
                <?php echo $pendentes; ?>
            </p>

            <p>
                <strong>Eventos aprovados:</strong>
                <?php echo $aprovados; ?>
            </p>

            <p>
                <strong>Eventos reprovados:</strong>
                <?php echo $reprovados; ?>
            </p>

        </section>

    </main>

    <footer>
        <p>Agenda Cultural CG - Campo Grande, MS</p>
    </footer>

</body>
</html>
