 
const int analogInPin = A0;	// Pino analógico LDR
int sensorValue = 0; // valor que será lido do LDR
int setpoint = 700;  //intensidade para disparar o buzzer                         

int pinBuzzer = 4;
int laser = 5; // Pino conectado ao módulo LASER

void setup() {
  Serial.begin(9600);
  pinMode(pinBuzzer,OUTPUT);
  pinMode(laser, OUTPUT); 

  digitalWrite(laser, HIGH); // ativando o módulo laser
}

void loop() {

  sensorValue = analogRead(analogInPin); // Faz a leitura do pino analógico
  
  Serial.print("sensor = " );            // Imprime o resultado no monitor serial
  Serial.println(sensorValue);      
  
  if(sensorValue <= setpoint){
	     tone(pinBuzzer,1000);
	     delay(2000);
  } else {
	     noTone(pinBuzzer);
  }

  delay(1000);
}
