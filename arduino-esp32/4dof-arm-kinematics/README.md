# 4dof-arm-forward-kinematics
Forward kinematics for a 4-DOF robotic arm (Arduino) — computes end-effector (x, y, z) from joint angles, with live Serial Monitor input and real-time servo control.

# Forward Kinematics - 4-DOF Robotic Arm

## Overview

This project computes the **Forward Kinematics** of a robotic arm with 4 servo motors, allowing us to find the end-effector coordinates (x, y, z) given the four joint angles.

<img width="1360" height="960" alt="image" src="docs-images/image-01.png" />

---

## 1. Arm Description

| Motor | Symbol | Function | Link Length |
|---|---|---|---|
| Motor 1 | θ1 | Base rotation (Base Yaw) around the vertical Z-axis | — |
| Motor 2 | θ2 | Shoulder Pitch | L1 = 65 mm |
| Motor 3 | θ3 | Elbow Pitch | L2 = 100 mm |
| Motor 4 | θ4 | Wrist Pitch | L3 = 15 mm |

The base (θ1) controls the arm's direction in the horizontal plane, while the remaining motors (θ2, θ3, θ4) all move within the same vertical plane and control how far the arm reaches and how high it rises.

---

## 2. How the Equations Were Derived

### Core Idea: Analyzing the Arm as Two Planes

### a) First, splitting the problem into two dimensions

The arm has 4 motors, but they don't all rotate in the same direction:

- **θ1 (Base):** rotates in the horizontal plane (around the Z-axis) — this controls the **direction** the arm points (right, left, forward)
- **θ2, θ3, θ4 (Shoulder, Elbow, Wrist):** all rotate within a single **vertical plane** — these control **how far the arm reaches and how high it rises** within that direction

In other words, imagine the arm as a **2D arm** (just the shoulder–elbow–wrist plane), then rotate that whole plane in space using θ1.

### b) Computing the planar (2D) arm first

This is a fundamental principle in robotics: if you have a chain of links all lying in one plane, each link adds a horizontal and vertical component based on the **cumulative angle** measured from the start of the arm:

```
r = Σ Li · cos(sum of preceding angles)
z = Σ Li · sin(sum of preceding angles)
```

This is exactly like adding vectors tip-to-tail — each link is a vector with length Li and an angle equal to the sum of all the angles before it.

So in this case:
- The first link (L1 = 65) has angle θ2 only
- The second link (L2 = 100) has angle θ2+θ3 (since it's built on top of the first)
- The third link (L3 = 15) has angle θ2+θ3+θ4 (built on top of both)

Which gives:

```
r = L1·cos(θ2) + L2·cos(θ2+θ3) + L3·cos(θ2+θ3+θ4)
z = L1·sin(θ2) + L2·sin(θ2+θ3) + L3·sin(θ2+θ3+θ4)
```

Where:
- **r** = the arm's horizontal reach (distance from the base within the arm's plane)
- **z** = the final height

### c) Applying the base rotation (θ1)

Once we have r (the horizontal distance from the base) and z (the height), we still need to know exactly where that is in the x-y plane. Since θ1 rotates the entire arm around the vertical axis, we convert from polar to Cartesian coordinates:

```
x = r·cos(θ1)
y = r·sin(θ1)
```

### d) Why we didn't use the full DH (Denavit-Hartenberg) matrix method in detail

The full mathematical method (multiplying 4×4 Homogeneous Transformation Matrices) gives the exact same final result, but takes much longer to write out. We shortened it using the two-part approach above, and included the DH table as a reference in case you want to verify the result or solve it in MATLAB or another robotics toolbox.

**In short:** the problem was split into two parts (vertical/planar reach + horizontal rotation) instead of multiplying out a full 4×4 transformation matrix. This is a common and efficient shortcut for "base yaw + planar arm" configurations — exactly the type of arm used here.

---

## 3. Final Equations

```
x = [65·cos(θ2) + 100·cos(θ2+θ3) + 15·cos(θ2+θ3+θ4)] · cos(θ1)
y = [65·cos(θ2) + 100·cos(θ2+θ3) + 15·cos(θ2+θ3+θ4)] · sin(θ1)
z =  65·sin(θ2) + 100·sin(θ2+θ3) + 15·sin(θ2+θ3+θ4)
```

---

## 4. DH Table (Denavit-Hartenberg)

| Link | θ | d | a (mm) | α |
|---|---|---|---|---|
| 1 | θ1 | 0 | 0 | 90° |
| 2 | θ2 | 0 | 65 | 0° |
| 3 | θ3 | 0 | 100 | 0° |
| 4 | θ4 | 0 | 15 | 0° |

---

## 5. Numeric Example

Given: θ1 = 30°, θ2 = 45°, θ3 = 60°, θ4 = 20°

| Step | Calculation | Result |
|---|---|---|
| r | 65·cos(45°) + 100·cos(105°) + 15·cos(125°) | 11.48 mm |
| z | 65·sin(45°) + 100·sin(105°) + 15·sin(125°) | 154.84 mm |
| x | 11.48 × cos(30°) | 9.94 mm |
| y | 11.48 × sin(30°) | 5.74 mm |

**Final result:** the end-effector is located at (x, y, z) = (9.94, 5.74, 154.84) mm

---

## 6. Code File (Arduino)

The file `forward_kinematics_arm.ino` does the following:
1. Moves the four motors to the specified angles
2. Computes x, y, z using the same equations above
3. Prints the result to the Serial Monitor

### Live Serial Input

The code supports entering joint angles live through the Serial Monitor — no need to re-upload the code to test different angles.

**How to use it:**

1. Upload the code and open the Serial Monitor at **9600 baud**
2. Make sure the **line ending** option (bottom of Serial Monitor) is set to **Newline**
3. Type the four angles separated by commas, in this order, and press Enter:
   ```
   theta1,theta2,theta3,theta4
   ```
   Example:
   ```
   30,45,60,20
   ```
4. The arm moves to the entered angles immediately, and x, y, z are printed right after

**Built-in safety features:**

- **Input validation:** if the entered line doesn't contain exactly 4 values, an error message is printed and nothing moves
- **Angle clamping:** any angle outside the 0°–180° range is automatically clamped to stay within the servo's safe range
- **Safe startup position:** on power-up, all four motors move to 90° (mid-range) before any input is read, to avoid random or colliding movement at boot

### Pin Wiring (Arduino Uno/Nano)

| Motor | Pin | Note |
|---|---|---|
| PIN_BASE (θ1) | D3 | PWM |
| PIN_SHOULDER (θ2) | D5 | PWM |
| PIN_ELBOW (θ3) | D6 | PWM |
| PIN_WRIST (θ4) | D9 | PWM |

These pins were chosen because they are all PWM-capable on the Arduino Uno/Nano and are spaced apart, so they don't conflict with each other or with the serial communication pins (D0, D1).

### Setup Before Uploading

- **Power supply:** Do not power all four servos directly from the Arduino's 5V pin — the current draw is insufficient and may reset the board. Use an external 5V/2A power source (battery or adapter), with a shared ground (GND) between the Arduino and the external supply
- **Serial Monitor:** Open it at 9600 baud to view the results (x, y, z) after uploading the code
- **Initial calibration:** Before mounting on the physical arm, test each servo individually at a 90° angle to confirm it's centered in its range, to avoid arm collisions on first power-up

---

## 7. References

- Lecture: Week 7 - Day 1 - Mechanical Engineering Track (SmartMethods)
- Program: SmartMethods Summer Training 2026
