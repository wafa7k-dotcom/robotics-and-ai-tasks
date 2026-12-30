# ESP32 Robot Dog Controller PCB

A custom **double-layer PCB controller for a robotic dog** based on the ESP32. The board provides four servo outputs, a sensor interface, regulated 5 V power input, organized power distribution, and mounting points for integration inside a quadruped robot.

## Project Workflow

The project was developed in two stages:

1. **Initial design sketch** — component placement and connector layout were planned before PCB implementation.
2. **KiCad PCB implementation** — the concept was converted into a routed double-layer PCB with labeled connectors and custom footprints.

## Main Features

- ESP32 development-board controller
- 4 × 3-pin servo connectors
- I2C sensor connector
- 5 V battery/power input
- 1000 µF bulk capacitor footprint for the servo power rail
- Four 3.2 mm mounting holes
- Double-layer PCB routing
- Clearly labeled servo, sensor, power, and GPIO connections

## Pin Assignment

| Function | ESP32 GPIO |
|---|---:|
| Servo 1 Signal | GPIO18 |
| Servo 2 Signal | GPIO19 |
| Servo 3 Signal | GPIO25 |
| Servo 4 Signal | GPIO26 |
| I2C SDA | GPIO21 |
| I2C SCL | GPIO22 |

### Servo Connectors

Each servo connector is labeled:

- `S` — Signal
- `5V` — Servo power
- `GND` — Ground

### Sensor Connector

- `3V3`
- `GND`
- `SDA`
- `SCL`

## Repository Structure

```text
ESP32-Robot-Dog-Controller-PCB/
├── README.md
├── GITHUB_INFO.txt
├── KiCad/
│   ├── RobotDog_Controller.kicad_pcb
│   ├── fp-lib-table
│   └── RobotDog.pretty/
├── Documentation/
│   ├── RobotDog_Controller_BOM.csv
│   └── RobotDog_Controller_Pinout.csv
└── Images/
    ├── initial-design-sketch.png
    ├── pcb-concept-render.png
    ├── pcb-layout.png
    └── double-layer-design-diagram.png
```

## Opening the PCB in KiCad

1. Keep the entire `KiCad` folder together.
2. Open `KiCad/RobotDog_Controller.kicad_pcb`.
3. Press `B` to refill copper zones.
4. Open **Inspect → Design Rules Checker** and run DRC.

The project includes its own local footprint library (`RobotDog.pretty`) and `fp-lib-table`, so the custom footprints remain available with the project.

## Power Note

The PCB is designed around a **regulated 5 V input** for the servo power rail. Do not connect an unregulated battery above the supported input voltage directly to the 5 V rail. Servos can draw substantial transient current, so power integrity should be checked before physical fabrication.

## References

- KiCad PCB Editor documentation: https://docs.kicad.org/
- Espressif ESP32 hardware design guidelines: https://docs.espressif.com/projects/esp-hardware-design-guidelines/

## Project Category

**Robotics · Embedded Systems · PCB Design · ESP32 · KiCad**
