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
					<h1> AMPLIFICADORES </h1>
				</div>
				<div class=" menu_local">					
					<?php

						include "menu_local.php";
					
					?>
				</div>		
				<div id="funcionalidade">
					<?php
						$conectar = mysqli_connect ("localhost", "root", "", "337951");			
					
						$sql_consulta = "SELECT cod_amp, marca_amp, modelo_amp, tipo_amp, preco_amp FROM amplificadores 
						WHERE vendas_cod_ven IS null AND fila_compra_amp = 'S'";
						$resultado_consulta = mysqli_query ($conectar, $sql_consulta);
						
							
					?>
					<table border="1">
						<tr class="centralizar">
							<td class="centralizar">
								<p> Marca </p>
							</td>
							<td>
								<p> Modelo </p>
							</td>
							<td>
								<p> Tipo </p>
							</td>
							<td class="centralizar">
								<p> Preço </p>
							</td>							
							<td class="centralizar">
								<p> Ação </p>
							</td>
						</tr>
						<?php	
							$valor_total = 0;
							while ($registro = mysqli_fetch_row($resultado_consulta))
							{
						?>						
						<tr>
							<td class="centralizar">
								<p>
									<?php echo $registro[1]; ?>
								</p>
							</td>
							<td>
								<p>
									<a href="exibe_amp.php?codigo=<?php echo $registro[0]?>"> 
										<?php 
											echo "$registro[2]";
										?>
									</a>										
								</p>
							</td>
							<td class="centralizar">
								<p>
									<?php echo $registro[3]; ?>
								</p>
							</td>
							<td class="centralizar">
								<p>
									<?php 
										echo $registro[4];
										$valor_total = $valor_total + $registro[4];
									?>
								</p>
							</td>							
							<td class="centralizar">
								<p>
									<a href="processa_retira_fila_compras.php?codigo=<?php echo $registro[0]?>">
										Retirar da fila de compras	
									</a>
								</p>
							</td>
						</tr>
						<?php
							}
						?>
					</table>
					<p> Total: <?php echo $valor_total; ?> </p>
					<p> <a href="vendas.php"> Voltar a seleção de compras </a> </p>
					<p> <a href="recibo_compra.php"> Finalizar venda </a> </p>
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
    </body>
</html>