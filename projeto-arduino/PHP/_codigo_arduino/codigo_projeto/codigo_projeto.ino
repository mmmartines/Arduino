
char letra; //Cria uma variável char para armazenar o caractere que for recebido pela Serial

/*
  Declaração dos LED's do terreo da casa
                                         */
int ledVaranda = 10;
int ledQuarto01 = 2;
int ledQuarto02 = 3;
int ledSalaJantar = 4;
int ledCorredor = 5;
int ledBanheiro = 6;
int ledSalaEstar = 7;
int ledCozinha = 8;
int ledLavanderia = 9;

int op;

// atributos booleanos para fazer a validaço dos leds
boolean ledVarandaOn, 
        ledQuarto01On,
        ledQuarto02On,
        ledSalaJantarOn,
        ledCorredorOn,
        ledBanheiroOn,
        ledSalaEstarOn,
        ledCozinhaOn,
        ledLavanderiaOn;

void setup(){
  Serial.begin(115200); //115200
  while(!Serial){
  }
  /* Informando que todos os leds serao de saida */
  pinMode(ledVaranda, OUTPUT);
  pinMode(ledQuarto01, OUTPUT);
  pinMode(ledQuarto02, OUTPUT);
  pinMode(ledSalaJantar, OUTPUT);
  pinMode(ledCorredor, OUTPUT);
  pinMode(ledBanheiro, OUTPUT);
  pinMode(ledSalaEstar, OUTPUT);
  pinMode(ledCozinha, OUTPUT);
  pinMode(ledLavanderia, OUTPUT);
 
 // todos os booleanos começam com valor falso (apagado)
 ledVarandaOn = ledQuarto01On = ledQuarto02On = ledSalaJantarOn = ledCorredorOn = ledBanheiroOn = false;
 ledSalaEstarOn = ledCozinhaOn = ledLavanderiaOn = false;
}

void loop(){
  delay(100);
  controle_iluminacao();
}
 
// função que cuida do controle de iluminacao
void controle_iluminacao(){
  if (Serial.available() > 0) {
    op = Serial.read();
    if (op == 49){ // 49 em decimal representa a numero 1, segundo o codigo ASCII
      ledVarandaOn = acender(ledVaranda, ledVarandaOn);
    }else if (op == 50){ // 49 em decimal representa a numero 2
      ledQuarto01On = acender(ledQuarto01, ledQuarto01On);
    }else if (op == 51){ // 49 em decimal representa a numero 3
      ledQuarto02On = acender(ledQuarto02, ledQuarto02On);     
    }else if (op == 52){ // 49 em decimal representa a numero 4
      ledSalaJantarOn = acender(ledSalaJantar, ledSalaJantarOn);
    }else if (op == 53){ // 49 em decimal representa a numero 5
      ledCorredorOn = acender(ledCorredor, ledCorredorOn);
    }else if (op == 54){ // 49 em decimal representa a numero 6
      ledBanheiroOn = acender(ledBanheiro, ledBanheiroOn);
    }else if (op == 55){ // 49 em decimal representa a numero 7
      ledSalaEstarOn = acender(ledSalaEstar, ledSalaEstarOn);
    }else if (op == 56){ // 49 em decimal representa a numero 8
      ledCozinhaOn = acender(ledCozinha, ledCozinhaOn);
    }else if (op == 57){ // 49 em decimal representa a numero 9
      ledLavanderiaOn = acender(ledLavanderia, ledLavanderiaOn);
    }else if (op == 113){ // 113 em decimal representa a letra 'q'
      Serial.println(ledVarandaOn);
    }else if (op == 119){ // 119 em decimal representa a letra 'w'
      Serial.println(ledQuarto01On);
    }else if (op == 101){ // 101 em decimal representa a letra 'e'
      Serial.println(ledQuarto02On);
    }else if (op == 114){ // 114 em decimal representa a letra 'r'
       Serial.println(ledSalaJantarOn);
    }else if (op == 116){ // 116 em decimal representa a letra 't'
       Serial.println(ledCorredorOn);
    }else if (op == 121){ // 121 em decimal representa a letra 'y'
       Serial.println(ledBanheiroOn);
    }else if (op == 117){ // 117 em decimal representa a letra 'u'
       Serial.println(ledSalaEstarOn);
    }else if (op == 105){ // 105 em decimal representa a letra 'i'
       Serial.println(ledCozinhaOn);
    }else if (op == 111){ // 111 em decimal representa a letra 'o'
       Serial.println(ledLavanderiaOn);
    }
  }
}

//função booleana que controla o acender/apagar dos leds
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


