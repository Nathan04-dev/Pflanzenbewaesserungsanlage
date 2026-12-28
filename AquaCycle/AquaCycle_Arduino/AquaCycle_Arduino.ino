#include <WiFi.h>
#include <HTTPClient.h>
#include <Wire.h>
#include <DHT.h> 
#include <Ultrasonic.h>

const char* ssid = "A1-D2C062";
const char* password = "XKEK2QM97L";
const char* serverName = "http://10.0.0.16/AquaCycle/php/AquaCycle-POST.php";
String apiKeyValue = "tPmAT5Ab3j7F9";
const int relaisPin = 25;
float Voltage;
Ultrasonic ultrasonic (26, 13);

DHT dht(27, DHT11);

#define SEALEVELPRESSURE_HPA (1013.25)´
#define OFFSET


String getUltraschall() { 

  float d = ultrasonic.read();
  if (isnan(d)) {
    Serial.println("Fehler beim Laden vom Ultraschallsensor");
    return "";
  }
  else {
    Serial.println(d);
    int Wasserbehälter = 100;
    int f = 100 - d;
    return String(f);
  }
}
String getBodenfeuchtigkeit() {

  int d = analogRead(34);
  if (isnan(d)) {
    Serial.println("Fehler beim Laden vom Bodenfeuchtigkeitsensor");
    return "";
  }
  else {
    Serial.println(d);
    return String(d);
  }
}
String getTemperatur() {

  float d = dht.readTemperature();
  if (isnan(d)) {
    Serial.println("Fehler beim Laden vom Temperatursensor");
    return "";
  }
  else {
        Serial.println(d);
    return String(d);
  }
}
String getpH() {

  int pH = analogRead(35);
  Voltage = pH * (5.0/1023.0);
  if (isnan(Voltage)) {
    Serial.println("Fehler beim Laden vom ph-Sensor");
    return "";
  }
  else {
        Serial.println(Voltage);
    return String(Voltage);
  }
}

void setup() {
  dht.begin();
  Serial.begin(115200);
  delay(500);
  WiFi.begin(ssid, password);
  Serial.println("Verbinde");
  while(WiFi.status() != WL_CONNECTED) {
    delay(500);
    Serial.print(".");
  }
 
  Serial.println("");
  Serial.print("Verbunden mit IP-Adresse:");
  Serial.println(WiFi.localIP());

}

void loop() {
   
 int d = ultrasonic.read();
 Serial.println(d);
 delay(200);
 
 if (d < 90) {
  digitalWrite(relaisPin, HIGH);
  delay(500);
  } else {
  digitalWrite(relaisPin, LOW);
  delay(1000);
  }
  if(WiFi.status()== WL_CONNECTED){
    WiFiClient client;
    HTTPClient http;

    http.begin(client, serverName);
   

    http.addHeader("Content-Type", "application/x-www-form-urlencoded");

    String httpRequestData = "api_key=" + apiKeyValue + "&Bodenfeuchtigkeit=" + getBodenfeuchtigkeit()
                          + "&Temperatur=" + getTemperatur() + "&pH=" + getpH() + "&Wasserstand=" + getUltraschall() + "";
    Serial.print("httpRequestData: ");
    Serial.println(httpRequestData);
 
    int httpResponseCode = http.POST(httpRequestData);
     

    if (httpResponseCode>0) {
      Serial.print("HTTP Response code: ");
      Serial.println(httpResponseCode);
    }
    else {
      Serial.print("Error code: ");
      Serial.println(httpResponseCode);
    }
    // Free resources
    http.end();
  }
  else {
    Serial.println("WiFi getrennt");
  }
  delay(1000);  
}
