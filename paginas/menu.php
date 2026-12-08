
<?php
require_once(__DIR__ . "/../sistema/verificar_login.php");?>

<!doctype html>
<html>
  <head>
    <meta charset="UTF-8" />
    <link rel="stylesheet" href="../css/style.css" />
  </head>

  <body class="menu-body">
    <div class="menu-container">

      <a class="menu" href="../Produtos/index_produtos.php" target="principal">
        Produtos
      </a>

      <a class="menu" href="../fornecedor/index_fornecedores.php" target="principal">
        Fornecedores
      </a>

      <a class="menu" href="../funcionarios/index_funcionarios.php" target="principal">
        Funcionários
      </a>

      <a class="menu" href="../usuario/index_usuario.php" target="principal">
        Usuários
      </a>

      <a class="menu" href="../transportadora/index_transportadora.php" target="principal">
        Transportadoras
      </a>

      <?php if ($_SESSION["idperfil"] == 1) { ?>
        <a class="menu" href="../sistema/gerenciar_permissoes.php" target="principal">
          Gerenciar Permissões
        </a>
      <?php } ?>

    <a class="menu" href="http://localhost:8080/projeto_16_11_Estoque/sistema/logout.php" target="_top">
    Sair
    </a>       
      </a>

    </div>
  </body>
</html>
