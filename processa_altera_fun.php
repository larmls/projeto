<?php 
      $conectar = mysqli_connect ("localhost", "root", "", "337951");
   
      $cod = $_POST["codigo"];
	  $funcao = $_POST["funcao"];
	  
	  if ($funcao == "administrador") {
		  $senha = $_POST["senha"];
		  $sql_altera = " UPDATE funcionario "






   }
	else {
		$nome = $_POST["nome"];
		$login = $_POST["login"];
		$senha = $_POST["senha"];
		$status = $_POST["staus"];
		
		$sql_pesquisa = "SELECT login_fun FROM funcionarios WHERE login_fun = '$login'
		AND cod_fun <> '$cod'";
        $sql_resultado = mysqli_query ($conectar, $sql_pesquisa);
        $linhas = mysqli_num_rows ($sql_resultado);
        
         if ($linhas == 1)
	}
          echo "<script> alert ('login do funcionario já existe. Tente de novo.')
		  </script >";
		  echo "<script> location.href = ('altera_fun.php?codigo_funcionario= $cod') </script>";
		  exit();
		  
		  }else
		  {
			  $sql_altera = "UPDATE funcionario nome_fun = '$nome', funcao_fun = '$funcao', login_fun = '$login', senha_fun = '$senha'
			  status_fun = '$status', WHERE cod_fun = '$cod'";
			  
			  $sql_resultado_alteração = mysqli_query ($conectar, $sql_altera );
			  
			  if ($sql_resultado_alteracao == true ) {
				  echo "<script> alert ('$nome alterado com sucesso.')
		  </script >";
		  echo "<script> location.href = ('lista_fun.php') </script>";
		  exit();
		  
			  }else{
				  echo "<script> alert ('ocorreu um erro no servidor. Dados do funconario não foram alterados. Tente de novo')
		  </script >";
		  echo "<script> location.href = ('altera_fun.php?codigo_funcionario= $cod') </script>";
		  exit();
		  
		  }}}
?>