<?php 
	session_start ();
?>
<!DOCTYPE html>
<html>
    <head>
        <meta charset="utf-8" />
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <title>Home</title>
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <link rel="stylesheet" type="text/css" href="css/layout.css">
		
        <link href="https://fonts.googleapis.com/css?family=PT+Serif" rel="stylesheet">
    </head>
    <body>
        <div id="principal">
			<div id="topo">
				<div id="logo">
					<h1> Echo bags </h1>
					<h4> Venda de ecobags </h4>
				</div>
				<div class="menu_global">
					<ul>
						<li> Olá <?php include "valida_login.php";?></li>
                        <li><a href="logout.php" class="active">Sair</a></li>                        
                    </ul>                
				</div>
			</div>
			<div id="conteudo_especifico">
				<div class="div_central centralizar">
					<h1> CADASTRO DE CLIENTES </h1>
				</div>
				<div class="div_esquerda menu_local">					
					<?php

						include "menu_local.php";
					
					?>
				</div>		
				<div id="funcionalidade" class="div_direita">
					<form method="post" action="processa_cadastra_amp.php" enctype="multipart/form-data">
						<table class="centralizar">	
							
									<p> Cor:
								
									 <input type="text" name="marca" required> </p>
								
									
								
									<p> Preço: 
								
									<input type="text" name="preco" required> </p>
																
									<p> Foto: 
								
									<input type="file" name = "foto" required> </p>
								
									<p> Tipo: 
										<select name="tipo">
											<option value="pequena"> pequena </option>
											<option value="grande"> grande </option>
											
										</select>
									</p>
								
								<p> 
									 <input type="submit" value="Cadastrar Cliente"> </p>
								
						</table>
					</form>
				</div>				
			</div>	
			<div id="rodape">
				<div id="texto_institucional">
					<div id="texto_institucional">
						<h6> Avenida 102, Loja 5 Asa Sul - DF </h6>
						<h6> Email: echobags_@bolsas.com.br 
                        <h6> Fone: (61) 99966 - 6677 </h6>  
					</div> 
				</div>
			</div>
		</div>
    </body>
</html>