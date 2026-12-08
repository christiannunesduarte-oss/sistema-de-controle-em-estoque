
<?php
require_once(__DIR__ . "/verificar_login.php");
if ($_SESSION["idperfil"] != 1) {
    die("Acesso negado! Somente o administrador pode gerenciar permissões.");
}

$banco = new mysqli("localhost", "root", "", "estoque");

if ($banco->connect_error) {
    die("Erro na conexão com o banco de dados.");
}

$modulos = [
    "produtos" => "Produtos",
    "fornecedor" => "Fornecedores",
    "funcionarios" => "Funcionários",
    "usuario" => "Usuários",
    "transportadora" => "Transportadoras"
];

// Salvar permissões
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $idperfil = intval($_POST["idperfil"]);

    $sql = "INSERT INTO permissao
            (idperfil, modulo, consultar, cadastrar, editar, excluir)
            VALUES (?, ?, ?, ?, ?, ?)
            ON DUPLICATE KEY UPDATE
            consultar = VALUES(consultar),
            cadastrar = VALUES(cadastrar),
            editar = VALUES(editar),
            excluir = VALUES(excluir)";

    $stmt = $banco->prepare($sql);

    foreach ($modulos as $modulo => $nome) {

        $consultar = isset($_POST["permissoes"][$modulo]["consultar"]) ? 1 : 0;
        $cadastrar = isset($_POST["permissoes"][$modulo]["cadastrar"]) ? 1 : 0;
        $editar = isset($_POST["permissoes"][$modulo]["editar"]) ? 1 : 0;
        $excluir = isset($_POST["permissoes"][$modulo]["excluir"]) ? 1 : 0;

        $stmt->bind_param(
            "isiiii",
            $idperfil,
            $modulo,
            $consultar,
            $cadastrar,
            $editar,
            $excluir
        );

        $stmt->execute();
    }

    $stmt->close();

    header("Location: gerenciar_permissoes.php?perfil=" . $idperfil . "&salvo=1");
    exit;
}

// Buscar perfis
$resultadoPerfis = $banco->query("SELECT * FROM perfil ORDER BY nome");

$perfis = [];
while ($perfil = $resultadoPerfis->fetch_assoc()) {
    $perfis[] = $perfil;
}

$idperfilSelecionado = isset($_GET["perfil"])
    ? intval($_GET["perfil"])
    : 2;

// Buscar permissões do perfil selecionado
$sql = "SELECT * FROM permissao WHERE idperfil = ?";
$stmt = $banco->prepare($sql);
$stmt->bind_param("i", $idperfilSelecionado);
$stmt->execute();

$resultado = $stmt->get_result();

$permissoesAtuais = [];

while ($permissao = $resultado->fetch_assoc()) {
    $permissoesAtuais[$permissao["modulo"]] = $permissao;
}

$stmt->close();
$banco->close();
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Gerenciar Permissões</title>
    <link rel="stylesheet" href="../css/style.css">
</head>

<body>

    <h1>Gerenciar Permissões</h1>

    <?php if (isset($_GET["salvo"])) { ?>
        <p>Permissões salvas com sucesso!</p>
    <?php } ?>

    <form method="GET" action="gerenciar_permissoes.php">

        <label>Selecione o perfil:</label><br>

        <select name="perfil" onchange="this.form.submit()">

            <?php foreach ($perfis as $perfil) { ?>
                <option
                    value="<?php echo $perfil["idperfil"]; ?>"
                    <?php echo ($idperfilSelecionado == $perfil["idperfil"]) ? "selected" : ""; ?>
                >
                    <?php echo htmlspecialchars($perfil["nome"]); ?>
                </option>
            <?php } ?>

        </select>

    </form>

    <br>

    <form method="POST" action="gerenciar_permissoes.php">

        <input type="hidden" name="idperfil"
        value="<?php echo $idperfilSelecionado; ?>">

        <table border="1" cellpadding="10" cellspacing="0">

            <tr>
                <th>Módulo</th>
                <th>Consultar</th>
                <th>Cadastrar</th>
                <th>Editar</th>
                <th>Excluir</th>
            </tr>

            <?php foreach ($modulos as $modulo => $nome) {

                $atual = $permissoesAtuais[$modulo] ?? [];
            ?>

                <tr>
                    <td><?php echo $nome; ?></td>

                    <?php foreach (["consultar", "cadastrar", "editar", "excluir"] as $acao) { ?>

                        <td>
                            <input
                                type="checkbox"
                                name="permissoes[<?php echo $modulo; ?>][<?php echo $acao; ?>]"
                                value="1"
                                <?php echo (!empty($atual[$acao])) ? "checked" : ""; ?>
                            >
                        </td>

                    <?php } ?>

                </tr>

            <?php } ?>

        </table>

        <br>

        <input type="submit" value="Salvar Permissões">

    </form>

    <br>

<a href="../index.php" target="_top">Voltar</a>
</body>
</html>
