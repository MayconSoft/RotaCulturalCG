
<?php
include("verificar-perfil.php");
include("config/conexao.php");

// Verifica se o formulário foi enviado.
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nome = trim($_POST["nome"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $senha = $_POST["senha"] ?? "";

    // Verifica se os campos foram preenchidos.
    if ($nome == "" || $email == "" || $senha == "") {
        die("Preencha todos os campos.");
    }

    // Verifica se o e-mail já está cadastrado.
    $sql_verificar = "SELECT id FROM usuarios WHERE email = ?";
    $stmt = mysqli_prepare($conexao, $sql_verificar);

    mysqli_stmt_bind_param($stmt, "s", $email);
    mysqli_stmt_execute($stmt);

    $resultado = mysqli_stmt_get_result($stmt);

    if (mysqli_num_rows($resultado) > 0) {

        echo "Esse e-mail já está cadastrado.";

    } else {

        // Criptografa a senha antes de salvar.
        $senha_criptografada = password_hash($senha, PASSWORD_DEFAULT);

        // Cadastra o usuário com perfil de curador.
        $sql = "INSERT INTO usuarios (nome, email, senha, perfil, ativo)
                VALUES (?, ?, ?, 'curador', 1)";

        $stmt_cadastro = mysqli_prepare($conexao, $sql);

        mysqli_stmt_bind_param(
            $stmt_cadastro,
            "sss",
            $nome,
            $email,
            $senha_criptografada
        );

        if (mysqli_stmt_execute($stmt_cadastro)) {

            echo "Curador cadastrado com sucesso!";

        } else {

            echo "Erro ao cadastrar o curador.";

        }

        mysqli_stmt_close($stmt_cadastro);
    }

    mysqli_stmt_close($stmt);

} else {

    echo "Acesso inválido.";

}
?>

<br><br>

<a href="admin.php">Voltar para o painel administrativo</a>
