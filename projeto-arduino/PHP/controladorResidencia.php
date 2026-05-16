<?php
/**
* Classe que controla a página da residencia
*/
$gCasa= new ControladorResidencia;
class ControladorResidencia{
private $port;

	//Método construtor
	function __construct() {
		// Conecta na porta com permissão de leitura e escrita
		$this->setPort(fopen('/dev/cu.usbmodem1411', 'w+'));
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
		if($acao == "quarto01"){ //Se acao for igual a despensa, chama o método quarto01
			$this->quarto01();
		}else if($acao == "quarto02"){ //Se acao for igual a sala, chama o método quarto02
			$this->quarto02();
		}else if($acao == "varanda"){ //Se acao for igual a cozinha, chama o método varanda
			$this->varanda();
		}else if($acao == "sala_jantar"){ //Se acao for igual a varanda, chama o método sala jantar
			$this->sala_jantar();
		}else if($acao == "sala_estar"){ //Se acao for igual a varanda, chama o método sala estar
			$this->sala_estar();	
		}else if($acao == "corredor"){ //Se acao for igual a garagem, chama o método corredor
			$this->corredor();
		}else if($acao == "banheiro"){ //Se acao for igual a varanda, chama o método banheiro
			$this->banheiro();	
		}else if($acao == "cozinha"){ //Se acao for igual a varanda, chama o método cozinha
			$this->cozinha();
		}else if($acao == "lavanderia"){ //Se acao for igual a varanda, chama o método lavanderia
			$this->lavanderia();	
		}else{ // Caso o contrário chama o método padrao
			$this->padrao(); 
		}
		fclose($port);//desconecta com o arduino
		echo('<script>location.href="residencia.php";</script>');//fecha a janela
	}
	// Método getPort que vai retornar a porta
	public function getPort(){
		return $this->port;
	}
	// Método setPort que vai guardar o valor da porta
	public function setPort($port){
		$this->port = $port;
	}
    // Função varanda que vai escrever na porta serial o número '1'
	public function varanda(){
		fwrite($this->getPort(), '1');
	}
	// Função quarto01 que vai escrever na porta serial o número '2'
	public function quarto01(){
		fwrite($this->getPort(), '2');
	}
	// Função quarto02 que vai escrever na porta serial o número '3'
	public function quarto02(){
		fwrite($this->getPort(), '3');
	}
	// Função sala_jantar que vai escrever na porta serial o número '4'
	public function sala_jantar(){
		fwrite($this->getPort(), '4');
	}
	// Função corredor que vai escrever na porta serial o número '5'
	public function corredor(){
		fwrite($this->getPort(), '5');
	}
	// Função banheiro que vai escrever na porta serial o número '6'
	public function banheiro(){
		fwrite($this->getPort(), '6');
	}
	// Função sala estar que vai escrever na porta serial o número '7'
	public function sala_estar(){
		fwrite($this->getPort(), '7');
	}
	// Função cozinha que vai escrever na porta serial o número '8'
	public function cozinha(){
		fwrite($this->getPort(), '8');
	}
	// Função lavanderia que vai escrever na porta serial o número '9'
	public function lavanderia(){
		fwrite($this->getPort(), '9');
	}
}
?>
