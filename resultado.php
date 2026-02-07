<?php

session_start();

if (!isset($_SESSION['logado'])){
header("Location: login.php");
exit;
}

$contrato = $_SESSION['contrato'];

//var_dump($contrato);

?>

<h2>Contrato</h2>

<p><strong>Nome:</strong> <?= $contrato['nome'] ?></p>
<p><strong>CPF:</strong> <?= $contrato['cpf'] ?></p>
<p><strong>E-mail:</strong> <?= $contrato['email'] ?></p>
<p><strong>Telefone:</strong> <?= $contrato['telefone'] ?></p>
<p><strong>Valor do contrato:</strong> <?= $contrato['valor'] ?></p>
<p><strong>Descrição da Locação:</strong> <?= $contrato['descricao'] ?></p>
<p><strong>Data do Contrato:</strong> <?= $contrato['data'] ?></p>
<p><strong>Prazo:</strong> <?= $contrato['prazo'] ?></p>



<input type="button" value="Criar novo contrato" onclick="window.location.href='contrato.php'">
  
<a href="login.html">Sair</a>



<