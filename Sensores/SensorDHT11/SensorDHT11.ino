//Sensor de temperatura e umidade DHT11

#include <dht11.h>

dht11 DHT; //Inicializa sensor

void setup() {
  Serial.begin(9600);
  delay(1000);
}

void loop() {
  DHT.read(A1);
  Serial.print("Temperatura (oC): ");
  Serial.println(DHT.temperature);
  Serial.print("Unidade (%): ");
  Serial.println(DHT.humidity);
 
  delay(2000); //Tempo entre as leituras em ms
}
