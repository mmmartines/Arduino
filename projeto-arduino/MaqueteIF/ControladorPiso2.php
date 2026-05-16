<?php
/**
* Classe que controla a página do piso 2
*/
$gCasa= new ControladorPiso2;
class ControladorPiso2{
private $port;

	//Método construtor
	function __construct() {
		// Conecta na porta com permissão de leitura e escrita
		$this->setPort(fopen('/dev/cu.usbmodem1421', 'w+'));
		// pega o valor de 'acao'
		$acao = $_GET['acao'];
		//se variavel não for nula (vazia), chama o processarAcao com a $acao
		if(isset($acao)){
			$this->processarAcao($acao);
		}else{ // Caso o contrário exibe um alerta de que a ação não existe
			echo("<script type='text/javascript'> alert('Nenhuma acao a ser processada.'); </script>");
		}
	}
	// Função/Método processarAcao
	public function processarAcao($acao){
		if($acao == "quarto1"){ //Se acao for igual a quarto1, chama o método quarto1
			$this->quarto1();
		}else if($acao == "quarto2"){ //Se acao for igual a quarto2, chama o método quarto2
			$this->quarto2();
		}else if($acao == "banheiro"){ //Se acao for igual a banheiro, chama o método banheiro
			$this->banheiro();
		}else if($acao == "escritorio"){ //Se acao for igual a escritório, chama o método escritório
			$this->escritorio();
		}else{ // Caso o contrário chama o método padrao
			$this->padrao();
		}
		fclose($port);//desconecta com o arduino
		echo('<script>location.href="piso1.php";</script>');//fecha a janela
	}
	// Método getPort que vai retornar a porta
	public function getPort(){
		return $this->port;
	}
	// Método setPort que vai guardar o valor da porta
	public function setPort($port){
		$this->port = $port;
	}
	// Função quarto1 que vai escrever na porta serial o número '6'
	public function quarto1(){
		fwrite($this->getPort(), '6');
	}
	// Função quarto2 que vai escrever na porta serial o número '7'
	public function quarto2(){
		fwrite($this->getPort(), '7');
	}
	// Função banheiro que vai escrever na porta serial o número '8'
	public function banheiro(){
		fwrite($this->getPort(), '8');
	}
	// Função escritorio que vai escrever na porta serial o número '9'
	public function escritorio(){
		fwrite($this->getPort(), '9');
	}
}
?>
