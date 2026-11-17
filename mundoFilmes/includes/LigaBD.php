<?php
	$servidor = 'localhost';
	$username = 'root';
	$password = '';
	$nome_BD = 'mundofilmes';
	
	$conexao = mysqli_connect($servidor, $username, $password, $nome_BD);
	if (!$conexao) 
	{
		die("Conexão à BD falhou: " . mysqli_connect_error());
	}	
?>