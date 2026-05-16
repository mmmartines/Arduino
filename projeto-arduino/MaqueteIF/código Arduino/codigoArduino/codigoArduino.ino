//#include <dht11.h>

/*
  Declaração dos LED's do terreo da casa
                                         */
int ledSala = 10; // essa variavel vai acender três leds
int ledVaranda = 9;
int ledCozinha = 8;
int ledDespensa = 7;
int ledGaragem = 6;

/*
  Declaração dos LED's do piso 1 da casa
                                         */
int ledQuarto1 = 3;
int ledQuarto2 = 5;
int ledEscritorio = 2; // essa variavel vai acender dois leds
int ledBanheiro =  4;

// Variavel que representará a opção lida na serial
int op;

//DHT 11 
//const int dht_dpin = A10; // porta de leitura do sensor DHT11
//int ventilador = 44; //pino do ventilador

//iluminacao externa
//const int LDR = A14; //pino do LDR das luzes externas
//const int Led = 4; //pino dos led's externos
//const int valorMinimoLuz = 10; 
//int ValorLido = 0;

// atributos booleanos para fazer a validaço dos leds
boolean ledDespensaOn, ledSalaOn, ledBanheiroOn, ledEscritorioOn, ledVarandaOn;
boolean ledQuarto1On, ledQuarto2On, ledGaragemOn, ledCozinhaOn;

//dht11 DHT; //Inicializa o sensor

void setup(){
  // iluminacao interna
  Serial.begin(115200); //115200
  while(!Serial){
  }
// Informamos que os led's são saída digital
  /* Piso 1 */
  pinMode(ledDespensa, OUTPUT);
  pinMode(ledSala, OUTPUT);
  pinMode(ledCozinha, OUTPUT);
  pinMode(ledVaranda, OUTPUT);
  pinMode(ledGaragem, OUTPUT);
  
  /* Piso 2 */
  pinMode(ledQuarto1, OUTPUT);
  pinMode(ledQuarto2, OUTPUT);
  pinMode(ledBanheiro, OUTPUT);
  pinMode(ledEscritorio, OUTPUT);
  
  /* ventilador */
  //pinMode(ventilador, OUTPUT);
  
  //iluminacao externa
  //pinMode(Led, OUTPUT);
 
 // todos os booleanos começam com valor falso (apagado)
 ledDespensaOn = ledBanheiroOn = ledEscritorioOn = ledSalaOn = ledVarandaOn = false;
 ledQuarto1On = ledQuarto2On = ledGaragemOn = ledCozinhaOn = false;
 
}

void loop(){
  controle();
  //luzesExternas();
  //termometro();
  delay(100);
}

// função que cuida das luzes internas e controle dos sensores
void controle(){
  if (Serial.available() > 0) {
    op = Serial.read();
    if (op == 49){
      ledDespensaOn = acender(ledDespensa, ledDespensaOn);
    }else if (op == 50){
      ledSalaOn = acender(ledSala, ledSalaOn);
    }else if (op == 51){
      ledCozinhaOn = acender(ledCozinha, ledCozinhaOn);
    }else if (op == 52){
      ledVarandaOn = acender(ledVaranda, ledVarandaOn);    
    }else if (op == 53){
      ledGaragemOn = acender(ledGaragem, ledGaragemOn);
    }else if (op == 54){
      ledQuarto1On = acender(ledQuarto1, ledQuarto1On);
    }else if (op == 55){
      ledQuarto2On = acender(ledQuarto2, ledQuarto2On);
    }else if (op == 56){
      ledBanheiroOn = acender(ledBanheiro, ledBanheiroOn);     
    }else if (op == 57){
      ledEscritorioOn = acender(ledEscritorio, ledEscritorioOn);
    }else if (op == 113){ // 113 em decimal representa a letra 'q', segundo o codigo ASCII
      Serial.println(ledDespensaOn);
    }else if (op == 119){ // 119 em decimal representa a letra 'w'
      Serial.println(ledSalaOn);
    }else if (op == 101){ // 101 em decimal representa a letra 'e'
       Serial.println(ledCozinhaOn);
    }else if (op == 114){ // 114 em decimal representa a letra 'r'
       Serial.println(ledVarandaOn);
    }else if (op == 116){ // 116 em decimal representa a letra 't'
       Serial.println(ledGaragemOn);
    }else if (op == 121){ // 121 em decimal representa a letra 'y'
       Serial.println(ledQuarto1On);
    }else if (op == 117){ // 117 em decimal representa a letra 'u'
       Serial.println(ledQuarto2On);
    }else if (op == 105){ // 105 em decimal representa a letra 'i'
       Serial.println(ledBanheiroOn);
    }else if (op == 111){ // 111 em decimal representa a letra 'o'
       Serial.println(ledEscritorioOn);
    }else if (op == 98){ // 98 em decimal representa a letra 'b'
          //temperatura(); 
    }else if (op == 118){ // 118 em decimal representa a letra 'v'
         // umidade();
    }
  }
}

//função booleana que controla o acender/apagar dos leds anodos
boolean acender(int l, boolean lOn){
  if (lOn){
    digitalWrite(l, LOW);
    return false;
  }
  else {
    digitalWrite(l, HIGH);
    return true;
  }
}

//função que faz a leitura da temperatura para acionar o ventilador
/*void termometro(){
  DHT.read(dht_dpin); //Lê as informações do sensor
  //Serial.println(valorCelsius);
  if(DHT.temperature > 26){
    digitalWrite(ventilador, HIGH);
  }else{
    digitalWrite(ventilador, LOW);  
  } 
}

//função que faz a leitura da temperatura
void temperatura(){
  DHT.read(dht_dpin); //Lê as informações do sensor
  Serial.println(DHT.temperature); 
  //delay(2000);
}

//função que faz a leitura da umidade
void umidade(){
  DHT.read(dht_dpin); //função da biblioteca DHT que faz a leitura de dados
  Serial.println(DHT.humidity);
  //Não diminuir o valor abaixo. O ideal é a leitura a cada 2 segundos
  //delay(2000);
}

//função controla as luzes externas
void luzesExternas(){
  ValorLido = analogRead(LDR);
  if (ValorLido < valorMinimoLuz){
    digitalWrite(Led, HIGH);
  }else{
    digitalWrite(Led, LOW);
  }
}*/
