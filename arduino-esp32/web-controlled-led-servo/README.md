# ESP32-Web-Controlled-LED-and-Servo
This project demonstrates how to connect an ESP32 to a Wi-Fi network and control hardware components remotely through a web browser.


## Project Overview

This project demonstrates how to connect an **ESP32** to a Wi-Fi network and control hardware components remotely through a web browser.

The project contains two tasks:

1. **Control the ESP32 LED from a web page**
2. **Control a servo motor from a web page**

The ESP32 works as a small **Web Server**. After connecting to Wi-Fi, it provides an IP address that can be opened from a phone or computer connected to the same network.

---

##  Objectives

* Connect the ESP32 to Wi-Fi.
* Create a web server using the ESP32.
* Access the ESP32 through its local IP address.
* Control the built-in LED using web commands.
* Control a servo motor using web commands.
* Understand basic IoT communication between hardware and a web interface.

---

# Task 1 — LED Control Using a Web Page
<img width="588" height="1280" alt="image" src="docs-images/image-01.png" />


##  Description

In this task, the built-in LED of the ESP32 is controlled from a web page.

The page contains two commands:

* **1 → LED ON**
* **0 → LED OFF**

When the user presses a button, the browser sends a request to the ESP32 Web Server.

The ESP32 reads the requested URL and changes the LED state.

---

##  Working Principle

```text
Phone / Browser
      |
      | Wi-Fi
      ↓
ESP32 Web Server
      |
      ↓
LED ON / OFF
```

Example:

```text
http://ESP32-IP/1
```

Turns the LED ON.

```text
http://ESP32-IP/0
```

Turns the LED OFF.

---

# Task 2 — Servo Motor Control Using a Web Page

<img width="646" height="1280" alt="image" src="docs-images/image-02.png" />

##  Description

The second task uses the same Web Server concept, but instead of controlling an LED, the ESP32 controls a **SG90 servo motor**.

The web page provides three positions:

* **0°**
* **90°**
* **180°**

When one of the buttons is selected, the ESP32 receives the command and moves the servo motor to the requested angle.

---

##  Working Principle

```text
Phone / Browser
      |
      | Wi-Fi
      ↓
ESP32 Web Server
      |
      ↓
Servo Motor
      |
      ├── 0°
      ├── 90°
      └── 180°
```

---

#  Hardware Components

* WEMOS D1 MINI ESP32
* SG90 Servo Motor
* USB Cable
* Jumper Wires
* Smartphone Hotspot / Wi-Fi Network
* Laptop with Arduino IDE

---

#  Servo Wiring

| Servo Wire             | ESP32 Connection |
| ---------------------- | ---------------- |
| Signal — Orange/Yellow | GPIO 18          |
| VCC — Red              | 5V / VCC         |
| GND — Brown/Black      | GND              |

The program uses:

```cpp
const int servoPin = 18;
```

Therefore, the servo signal wire must be connected to **GPIO 18**.

---

#  Software Requirements

* Arduino IDE
* ESP32 Board Package
* ESP32Servo Library

Required libraries:

```cpp
#include <WiFi.h>
#include <WebServer.h>
#include <ESP32Servo.h>
```

---

#  Wi-Fi Connection

The ESP32 connects to a Wi-Fi network using:

```cpp
const char* ssid = "YOUR_WIFI_NAME";
const char* password = "YOUR_WIFI_PASSWORD";
```

For security reasons, the real Wi-Fi password should not be uploaded to a public GitHub repository.

After connection, the ESP32 prints its local IP address:

```cpp
Serial.println(WiFi.localIP());
```

Example output:

```text
WIFI CONNECTED!
IP: 172.20.10.2
SERVER STARTED
```

---

# Accessing the Web Interface

1. Connect the ESP32 to Wi-Fi.
2. Open the **Serial Monitor**.
3. Set the baud rate to:

```text
115200
```

4. Copy the displayed ESP32 IP address.
5. Connect the phone or computer to the same network.
6. Open a browser.
7. Enter the ESP32 IP address.

Example:

```text
http://172.20.10.2
```

---

#  LED Web Interface

The LED page contains:

```text
1 - LED ON

0 - LED OFF
```

When `1` is selected:

```text
LED ON
```

is displayed in the Serial Monitor.

When `0` is selected:

```text
LED OFF
```

is displayed.

---

#  Servo Web Interface

The servo control page contains:

```text
0 Degree

90 Degree

180 Degree
```

Selecting a button sends a request to the ESP32.

Example:

```cpp
server.on("/90", []() {
    myServo.write(90);
    Serial.println("SERVO -> 90");
    showPage();
});
```

The servo then moves to approximately **90 degrees**.

---

#  Web Server

The Web Server runs on HTTP port 80:

```cpp
WebServer server(80);
```

The server starts using:

```cpp
server.begin();
```

The ESP32 continuously listens for requests using:

```cpp
void loop() {
    server.handleClient();
}
```

---

# Testing

## Wi-Fi Test

The ESP32 was first tested to confirm that it could detect nearby Wi-Fi networks.

Example:

```text
3 networks found:

1: YOUR_WIFI_NAME
2: stc_wifi_4G
3: stc_wifi_4G
```

After entering the correct SSID and password, the ESP32 successfully connected to the network.

---

## Internet Test

An HTTP request was also tested.

Successful output:

```text
WIFI CONNECTED!

Opening website...

HTTP Code: 200
```

`HTTP Code: 200` indicates that the HTTP request was successfully completed.

---

## LED Test

The web page was opened from a smartphone using the ESP32 IP address.

The LED was successfully controlled using:

```text
1 → ON
0 → OFF
```

---

## Servo Test

The servo motor was connected to:

```text
Signal → GPIO 18
VCC    → 5V
GND    → GND
```

The web page was then used to send different servo positions.

---

# Problems Faced and Solutions

## 1. ESP32 Could Not Connect to Wi-Fi

Initially, the ESP32 displayed:

```text
WIFI CONNECTION FAILED
```

### Cause

The Wi-Fi SSID did not exactly match the hotspot name.

### Solution

A Wi-Fi scan was performed using:

```cpp
WiFi.scanNetworks();
```

The correct hotspot name was detected and used in the program.

---

## 2. Web Page Could Not Be Reached From the Laptop

The ESP32 successfully started the Web Server, but the laptop displayed:

```text
ERR_CONNECTION_TIMED_OUT
```

### Solution

The web interface was tested using a smartphone connected to the same network, and the page opened successfully.

---

## 3. ESP32 Upload Error

During the servo task, Arduino IDE displayed:

```text
Failed to connect to ESP32

Download mode successfully detected,
but getting no sync reply.
```

### Solution

The servo and external wires were temporarily disconnected from the ESP32.

The program was uploaded again successfully.

After uploading, the servo wires were reconnected.

---

## 4. Servo Did Not Move

The ESP32 Web Server worked correctly, but the servo initially did not move.

### Cause

The signal wire was connected to the wrong GPIO.

### Solution

The signal connection was corrected to:

```text
GPIO 18
```

to match:

```cpp
const int servoPin = 18;
```

---

# Final Result

The project successfully demonstrated:

* ESP32 Wi-Fi connection.
* Wi-Fi network scanning.
* HTTP communication.
* ESP32 Web Server creation.
* Remote LED control.
* Remote servo motor control.
* Browser-to-ESP32 communication.
* Basic IoT hardware control over a network.

The user can access the ESP32 using its IP address and control hardware components directly from a smartphone browser.

---

#  Future Improvements

Possible future improvements include:

* Combining LED and servo controls on one dashboard.
* Adding a slider for servo angle control.
* Displaying the current servo angle.
* Improving the web interface using CSS.
* Adding sensor readings to the dashboard.
* Adding authentication to the web page.
* Connecting the ESP32 to a cloud IoT platform.

---

#  References

* Espressif Arduino ESP32 Wi-Fi Documentation:
  https://docs.espressif.com/projects/arduino-esp32/en/latest/api/wifi.html

* ESP32 Arduino Examples:
  https://github.com/espressif/arduino-esp32

* ESP32Servo Library:
  https://github.com/madhephaestus/ESP32Servo

* Arduino Documentation:
  https://docs.arduino.cc/
