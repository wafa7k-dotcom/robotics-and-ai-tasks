/*
  Forward Kinematics - ذراع روبوتي بأربعة محركات (Servo)
  ------------------------------------------------------
  المحركات:
    theta1 -> دوران القاعدة (Base yaw)
    theta2 -> الكتف (Shoulder pitch)   - طول الرابط L1 = 65 mm
    theta3 -> الكوع (Elbow pitch)      - طول الرابط L2 = 100 mm
    theta4 -> المعصم (Wrist pitch)     - طول الرابط L3 = 15 mm

  المعادلات:
    r = L1*cos(theta2) + L2*cos(theta2+theta3) + L3*cos(theta2+theta3+theta4)
    z = L1*sin(theta2) + L2*sin(theta2+theta3) + L3*sin(theta2+theta3+theta4)
    x = r * cos(theta1)
    y = r * sin(theta1)
*/

#include <Servo.h>
#include <math.h>

// ------------------- إعدادات الأطوال (بالمليمتر) -------------------
const float L1 = 65.0;   // الكتف
const float L2 = 100.0;  // الكوع
const float L3 = 15.0;   // المعصم

// ------------------- كائنات المحركات -------------------
Servo servoBase;    // theta1
Servo servoShoulder; // theta2
Servo servoElbow;   // theta3
Servo servoWrist;   // theta4

// ------------------- أرقام البنات (عدّليها حسب توصيلك) -------------------
const int PIN_BASE     = 3;
const int PIN_SHOULDER = 5;
const int PIN_ELBOW    = 6;
const int PIN_WRIST    = 9;

// تحويل درجات إلى راديان
float toRad(float deg) {
  return deg * PI / 180.0;
}

// حساب Forward Kinematics وطباعة النتيجة
void computeForwardKinematics(float theta1_deg, float theta2_deg, float theta3_deg, float theta4_deg) {
  float t1 = toRad(theta1_deg);
  float t2 = toRad(theta2_deg);
  float t3 = toRad(theta3_deg);
  float t4 = toRad(theta4_deg);

  // الامتداد الأفقي والارتفاع داخل مستوى الذراع
  float r = L1 * cos(t2) + L2 * cos(t2 + t3) + L3 * cos(t2 + t3 + t4);
  float z = L1 * sin(t2) + L2 * sin(t2 + t3) + L3 * sin(t2 + t3 + t4);

  // توزيع r على x و y باستخدام دوران القاعدة
  float x = r * cos(t1);
  float y = r * sin(t1);

  Serial.println("---------------------------------");
  Serial.print("theta1="); Serial.print(theta1_deg);
  Serial.print("  theta2="); Serial.print(theta2_deg);
  Serial.print("  theta3="); Serial.print(theta3_deg);
  Serial.print("  theta4="); Serial.println(theta4_deg);

  Serial.print("x = "); Serial.print(x, 2); Serial.println(" mm");
  Serial.print("y = "); Serial.print(y, 2); Serial.println(" mm");
  Serial.print("z = "); Serial.print(z, 2); Serial.println(" mm");
}

// تحريك المحركات فعلياً للزوايا المطلوبة
void moveArm(int theta1_deg, int theta2_deg, int theta3_deg, int theta4_deg) {
  servoBase.write(theta1_deg);
  servoShoulder.write(theta2_deg);
  servoElbow.write(theta3_deg);
  servoWrist.write(theta4_deg);
}

void setup() {
  Serial.begin(9600);

  servoBase.attach(PIN_BASE);
  servoShoulder.attach(PIN_SHOULDER);
  servoElbow.attach(PIN_ELBOW);
  servoWrist.attach(PIN_WRIST);

  // مثال: نفس الزوايا اللي حسبناها يدوياً (30, 45, 60, 20)
  float theta1 = 30;
  float theta2 = 45;
  float theta3 = 60;
  float theta4 = 20;

  moveArm(theta1, theta2, theta3, theta4);
  delay(1000); // ننتظر وصول المحركات

  computeForwardKinematics(theta1, theta2, theta3, theta4);
}

void loop() {
  // فاضي - الحساب يصير مرة وحدة بالـ setup
  // تقدرين تنادين computeForwardKinematics() و moveArm() هنا لو تبين تحديث مستمر
}
