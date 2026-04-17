<?php
    //estabelecer conxão com BD
	$conectar = mysqli_connect ("localhost", "root", "", "337951");
	
	//receber o nome, a função, login e senha
	$nome = $_POST["nome"];
	$login = $_POST["login"];
	$senha = $_POST["senha"];
	$funcao = $_POST["funcao"];
	
	// pesquisar no BD se já existe o login que foi recebida acima
	$sql_consulta = "SELECT login_fun FROM funcionarios
	                 WHERE login_fun = '$login'";
		
		$resultado_consulta = mysqli_query ($conectar, $sql_consulta);
		$linhas = mysqli_num_rows ($resultado_consulta);
		
		if ($linhas == 1) {
			
			echo "<script> alert ('login ja cadastrado. Tente outro!')
			       </script>";
				   
			echo "<script> location.href = ('cadastra_fun.php')
			      </script>";
		}			  
				  
	else { // para o usuario que não existe
        $sql_cadastrar = "INSERT INTO funcionarios (nome_fun, funcao_fun, login_fun, senha_fun)
		                          VALUES   ('$nome', '$funcao', '$senha', '$login')";

        $resultado_cadastrar = mysqli_query ($conectar, $sql_cadastrar);

        if ($resultado_cadastrar == true) {
             echo "<script> alert ('$nome cadastrado com sucesso')
			 </script>";
             echo "<script> location.href ('cadastra_fun.php')
			  </script>";

		}			 
		else {
			echo "<script> alert ('ocorreu um erro no servidor. tente de novo')
			</script>";
			
			echo "<script> location.href ('cadastra_fun.php')
			 </script>";
			 
	}}
?>	
	