 <?php
/**
*  Página que faz o tratamento das informações
*/
	function lerArduino($op){
		// O comando fopen abre a porta ACM0 e dá a permissão de leitura e escrita(w+)
		$port = fopen('/dev/ttyACM0', 'w+');
		//Define o valor de tempo limite em fluxo 
		stream_set_timeout($port, 1);
		//Retorna TRUE em caso de sucesso ou FALSE em caso de falha.
		stream_set_blocking($port,0);
		//Escreve na porta a operação selecionada; 
		fwrite($port, $op);
		$retorno = '';
		//Loop que fica lendo a porta até que tamanho do retorno seja maior que 0(zero) 
		while(true){
			$ex = fread($port, 1024);
			if (strlen($ex)>0){
				$retorno = $ex;
				break;
			}
		}
		//Fecha a porta 
		fclose($port);
		//Retorna o valor lido da serial
		return $retorno;
	}
?>
	
<!doctype html>
<html>
<head>
	<meta charset="UTF-8"/>
	<title>Automação Residencial - IMI</title>
	<link rel="stylesheet"type="text/css" href="informacoes/flaticon.css">
	<link rel="stylesheet"type="text/css" href="estilo.css">
	<style type="text/css">
		.leitura{
			font-family: verdana;
			font-size: 50px;
			font-weight: bolder;
			color: white;
			margin-top:1%;
			margin-bottom: 1%;
		}
		.muitoquente{
			color: red;
		}
		.quente{
			color: orange;
		}
		.umido{
			color:blue;
		}
		.ok{
			color:green;
		}
	</style>	
</head>
<body>
	<div id="site">
		<div id="titulo">
			<h1 class="titulo">Automação Residencial com Arduino</h1>
			<h2 class="subtitulo">Projeto desenvolvido por Igor Leite, Matheus Marques e Igor Matheus</h2>			
		</div>
		
		<div id="menu">
			<ul>
				<a href="index.php"><li>Home</li></a>
				<a href="piso1.php"><li>Piso 1</li></a>
				<a href="piso2.php"><li>Piso 2</li></a>
				<a href="Informacoes.php"><li>Informações</li></a>
			</ul>
		</div>
		<div id="conteudo">
			<div class="linha1">
				<p class="leitura">
				<?php
					// A variável $temp recebe o valor da temperatura de retorno da função lerArduino('b')
					$temp = lerArduino('b');
					// Condições para definir nivel de temperatura
					if ($temp <= 15) {
						echo "Temperatura: <font color='blue'>".$temp."°C </font> <span class='flaticon-thermometer14'></span>";	
					}else if($temp > 15 && $temp < 24){
						echo "Temperatura: <font color='yellow'>".$temp."°C </font> <span class='flaticon-weather15 quente'></span>";
					}else{
						echo "Temperatura: <font color='red'>".$temp."°C </font> <span class='flaticon-weather15 muitoquente'></span>";
					}
				?>
				</p>
				<p class="leitura">
				<?php
					// A variável $umid recebe o valor da umidade de retorno da função lerArduino('v')
					$umid = lerArduino('v');
					// Condições para definir nivel de umidade
					if ($umid <= 15) {
						echo "Umidade: <font color='red'>".$umid."% </font> <span class='flaticon-fire14 muitoquente'></span>";	
					}else if($umid > 15 && $umid < 24){
						echo "Umidade: <font color='yellow'>".$umid."% </font> <span class='flaticon-fire14 quente'></span>";
					}else{
						echo "Umidade: <font color='blue'>".$umid."% </font> <span class='flaticon-small32 umido'>";
					}
					
				?>
				</p>
	
		</div>
		</div>
		<div id="rodape">
			<p> Todos os direitos reservados</p>
		</div>
	</div>
</body>
</html>
