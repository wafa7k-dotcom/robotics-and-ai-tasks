#include <Servo.h>

Servo myServo;

const int trigPin = 9;
const int echoPin = 10;
const int servoPin = 6;
const int ledPin = 7;

long duration;
float distance;

void setup() {
  pinMode(trigPin, OUTPUT);
  pinMode(echoPin, INPUT);
  pinMode(ledPin, OUTPUT);

  myServo.attach(servoPin);
  myServo.write(0);

  digitalWrite(ledPin, LOW);

  Serial.begin(9600);
}

void loop() {

  // إرسال موجة من الحساس
  digitalWrite(trigPin, LOW);
  delayMicroseconds(2);

  digitalWrite(trigPin, HIGH);
  delayMicroseconds(10);

  digitalWrite(trigPin, LOW);

  // استقبال الموجة وحساب المسافة
  duration = pulseIn(echoPin, HIGH, 30000);

  if (duration == 0) {
    distance = 999;
  } else {
    distance = duration * 0.0343 / 2;
  }

  // عرض المسافة
  Serial.print("Distance: ");
  Serial.print(distance);
  Serial.println(" cm");

  // إذا كان الجسم على مسافة 10 سم أو أقل
  if (distance > 0 && distance <= 10) {
    myServo.write(90);
    digitalWrite(ledPin, HIGH);
  }

  // إذا ابتعد الجسم
  else {
    myServo.write(0);
    digitalWrite(ledPin, LOW);
  }

  delay(200);
}