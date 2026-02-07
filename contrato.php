<?php

session_start();

if(!isset($_SESSION['logado']) || !isset($_COOKIE['sessao_contrato'])) {
     header("Location: login.html");
     exit;
 }

 ?>

<!DOCTYPE html>
 <html lang="pt-br">
 <head>
     <meta charset="UTF-8">
     <meta name="viewport" content="width=device-width, initial-scale=1.0">
     <title>Contrato</title>
 </head>
 <body>

 <h1>Contrato</h1>

 <form action="pro_contrato.php" method="post">

 <label for="nome">Nome:</label>
     <input type="text" name="nome" id="nome"
     placeholder="Digite seu nome" required>
     <br><br>

 <label for="cpf">CPF:</label>
     <input type="text" name="cpf" id="cpf"
     placeholder="Digite seu CPF" required>
     <br><br>

 <label for="email">E-mail:</label>
     <input type="email" name="email" id="email"
     placeholder="Digite seu e-mail" required>
     <br><br>

 <label for="telefone">Telefone:</label>
     <input type="text" name="telefone" id="telefone"
     placeholder="Digite seu telefone" required>
     <br><br>

 <label for="valor">Valor do Contrato:</label>
     <input type="number" name="valor" id="valor"
     placeholder=" Digite Valor" required>
     <br><br>

<label for="descricao">Descrição da Locação:</label><br>
    <textarea name="descricao" id="descricao"></textarea>
    <br><br>

<label for="data">Data do Contrato:</label>
    <input type="date" name="data" id="data">
    <br><br>



<label for="prazo">Prazo:</label>
     <select name="prazo" id="prazo">Prazo>
         <option value="15">15 dias</option>
         <option value="30">30 dias</option>
         <option value="45">45 dias</option>
                 
     </select><br><br>
    
<input type="submit" value="Criar Contrato">

 <a href="login.html">Sair</a>

 </form>  
 </body>
 </html>
