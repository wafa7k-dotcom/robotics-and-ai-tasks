# smart-gate-camera-servo
Arduino project simulating a smart gate surveillance camera using an SG90 servo motor.

# Smart Gate Camera Simulation

## Description
This project simulates the movement of a smart gate surveillance camera using an Arduino Uno and a Micro Servo Motor.

The servo motor represents the camera by performing a scanning motion:
- Rotate 45° to the right.
- Rotate 45° to the left.
- Return to the center.
- Repeat continuously.

This simulates the camera searching for a vehicle license plate before allowing access.

## Components
- Arduino Uno
- Micro Servo Motor (SG90)
- Jumper Wires
- USB Cable

## Software
- Arduino IDE

## Circuit
Servo Connections:
- Signal → Digital Pin 9
- VCC → 5V
- GND → GND

## How It Works
1. The servo starts at the center position (90°).
2. It rotates 45° to the right (135°).
3. It rotates 45° to the left (45°).
4. It returns to the center (90°).
5. The sequence repeats continuously to simulate a surveillance camera.

## Files
- CameraSimulation.ino
- README.md

## Author
Wafaa Aluhaidan
