<?php
/**
*  Página que faz o tratamento do piso 2
*/
	function lerArduino($op){
		// O comando fopen abre a porta ACM0 e dá a permissão de leitura e escrita(w+)
		$port = fopen('/dev/cu.usbmodem1421', 'w+');
		//Define o valor de tempo limite em fluxo 
		stream_set_timeout($port, 1);
		//Retorna TRUE em caso de sucesso ou FALSE em caso de falha.
		stream_set_blocking($port,0);
		//Escreve na porta a operação selecionada; 
		fwrite($port, $op);
		$retorno = '';
		//Loop que fica lendo a porta até que tamanho do retorno seja maior que 0(zero) 
		while(true){
			$ex = fread($port, 1);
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
	<link rel="stylesheet"type="text/css" href="css/flaticon.css">
	<link rel="stylesheet"type="text/css" href="estilo.css">	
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
				<li class="selecionado">Piso 2</li>
				<a href="Informacoes.php"><li>Informações</li></a>				
			</ul>
		</div>

		<div id="conteudo">
			<div class="linha1">
				<!-- Link que chama a classe php de controle do piso 2 -->
				<a href="ControladorPiso2.php?acao=quarto1">
					<?php
						 // A variável $lido recebe o boolean de retorno da função lerArduino('y')
						$lido  = lerArduino('y');
						// Se o $lido for igual a 0 escreve apagado
						if ($lido  == '0'){
							echo ' <span class="glyph-icon flaticon-king11 apagado"></span>';
						// Se o $lido for igual a 1 escreve aceso
						}else if ($lido  == '1'){
							echo ' <span class="glyph-icon flaticon-king11 aceso"></span>';
						// Caso a variável não receba valor algum apresentará uma menssagem de erro
						}else{
							echo ' <p>eRRoR 404 - Not Found.</p>';
						}
					?>
				</a>
				<!-- Link que chama a classe php de controle do piso 2 -->
				<a href="ControladorPiso2.php?acao=quarto2">
					<?php
						// A variável $lido recebe o boolean de retorno da função lerArduino('u')
						$lido  = lerArduino('u');
						// Se o $lido for igual a 0 escreve apagado
						if ($lido  == '0'){
							echo ' <span class="glyph-icon flaticon-bed4 apagado"></span>';
						// Se o $lido for igual a 1 escreve aceso
						}else if ($lido  == '1'){
							echo ' <span class="glyph-icon flaticon-bed4 aceso"></span>';
						// Caso a variável não receba valor algum apresentará uma menssagem de erro
						}else{
							echo ' <p>eRRoR 404 - Not Found.</p>';
						}
					?>
				</a>
				
			</div>
			<div class="linha2">
				<!-- Link que chama a classe php de controle do piso 2 -->
				<a href="ControladorPiso2.php?acao=banheiro">
					<?php
						// A variável $lido recebe o boolean de retorno da função lerArduino('i')
						$lido  = lerArduino('i');
						// Se o $lido for igual a 0 escreve apagado
						if ($lido  == '0'){
							echo ' <span class="glyph-icon flaticon-bath1 apagado"></span>';
						// Se o $lido for igual a 1 escreve aceso
						}else if ($lido  == '1'){
							echo ' <span class="glyph-icon flaticon-bath1 aceso"></span>';
						// Caso a variável não receba valor algum apresentará uma menssagem de erro
						}else{
							echo ' <p>eRRoR 404 - Not Found.</p>';
						}
					?>
				</a>
				<!-- Link que chama a classe php de controle do piso 2 -->
				<a href="ControladorPiso2.php?acao=escritorio">
					<?php
						// A variável $lido recebe o boolean de retorno da função lerArduino('o')
						$lido  = lerArduino('o');
						// Se o $lido for igual a 0 escreve apagado
						if ($lido  == '0'){
							echo ' <span class="glyph-icon flaticon-class5 apagado"></span>';
						// Se o $lido for igual a 1 escreve aceso
						}else if ($lido  == '1'){
							echo ' <span class="glyph-icon flaticon-class5 aceso"></span>';
						// Caso a variável não receba valor algum apresentará uma menssagem de erro
						}else{
							echo ' <p>eRRoR 404 - Not Found.</p>';
						}
					?>
				</a>
			</div>
		</div>

		<div id="rodape">
			<p> Todos os direitos reservados</p>
		</div>
	</div>
</body>
</html>
