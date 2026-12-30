#include <WiFi.h>
#include <WebServer.h>
#include <ESP32Servo.h>

const char* ssid = "YOUR_WIFI_NAME";
const char* password = "YOUR_WIFI_PASSWORD";

WebServer server(80);

Servo myServo;
const int servoPin = 18;

void showPage() {

  String page = "<html><body style='text-align:center;font-family:Arial;'>";

  page += "<h1>ESP32 Servo Control</h1>";

  page += "<a href='/0'>";
  page += "<button style='font-size:30px;padding:20px;margin:10px;'>0 Degree</button>";
  page += "</a>";

  page += "<br>";

  page += "<a href='/90'>";
  page += "<button style='font-size:30px;padding:20px;margin:10px;'>90 Degree</button>";
  page += "</a>";

  page += "<br>";

  page += "<a href='/180'>";
  page += "<button style='font-size:30px;padding:20px;margin:10px;'>180 Degree</button>";
  page += "</a>";

  page += "</body></html>";

  server.send(200, "text/html", page);
}

void setup() {

  Serial.begin(115200);

  myServo.attach(servoPin);
  myServo.write(90);

  WiFi.begin(ssid, password);

  Serial.print("Connecting");

  while (WiFi.status() != WL_CONNECTED) {
    delay(500);
    Serial.print(".");
  }

  Serial.println();
  Serial.println("WIFI CONNECTED!");

  Serial.print("IP: ");
  Serial.println(WiFi.localIP());

  server.on("/", showPage);

  server.on("/0", []() {
    myServo.write(0);
    Serial.println("SERVO -> 0");
    showPage();
  });

  server.on("/90", []() {
    myServo.write(90);
    Serial.println("SERVO -> 90");
    showPage();
  });

  server.on("/180", []() {
    myServo.write(180);
    Serial.println("SERVO -> 180");
    showPage();
  });

  server.begin();

  Serial.println("SERVER STARTED");
}

void loop() {
  server.handleClient();
}