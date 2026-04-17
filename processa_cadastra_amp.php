<?php
    //estabelecer conxão com BD
	$conectar = mysqli_connect ("localhost", "root", "", "337951");
	
	//receber o nome, modelo, preço, foto e tipo
	$marca = $_POST["marca"];
	$modelo = $_POST["modelo"];
	$preco = $_POST["preco"];
	$tipo = $_POST["tipo"];
	$foto = $_FILES["foto"];
	
	$foto_nome = "imagens/".$foto["name"];
	move_uploaded_file($foto["tmp_name"], $foto_nome);
	
	$sql_cadastrar = "INSERT INTO amplificadores (marca_amp, modelo_amp, preco_amp, tipo_amp, foto_amp) VALUES 
	                                             ('$marca', '$modelo', '$preco', '$tipo', '$foto_nome')";
												 
	


      
	  $sql_resultado_cadastrar = mysqli_query ($conectar, $sql_cadastrar);
	  
	  if ($sql_resultado_cadastrar == true) {
             echo "<script> alert ('$modelo cadastrado com sucesso')
			 </script>";
             echo "<script> location.href =('cadastra_fun.php')
			  </script>";

		}			 
		else {
			echo "<script> alert ('ocorreu um erro no servidor. tente de novo')
			</script>";
			
			echo "<script> location.href =('cadastra_fun.php')
			 </script>";
			 	
		}
	