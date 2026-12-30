# ROS2-Robotics-Tasks2
ROS 2 Humble robotics tasks including Publisher/Subscriber and TurtleSim control using Python on Ubuntu 22.04.

## Tasks

The repository includes:

- ROS 2 Humble setup and testing.
- Publisher and Subscriber communication.
- Sending a custom message instead of "Hello World".
- Running TurtleSim.
- Programming the TurtleSim robot to move in a square.
- Troubleshooting the problems encountered during implementation.

## Environment

- Ubuntu 22.04
- VMware Workstation 17 Player
- ROS 2 Humble
- Python 3
- rclpy
- TurtleSim

## Project Files

```
ROS2-Robotics-Tasks/
├── README.md
├── publisher.py
├── subscriber.py
├── turtle_square.py
└── RUN_COMMANDS.txt
```

> **Note:** The compressed (zipped) folders in this repository are demo recordings of the tasks being executed, provided as proof of implementation.

---

## 1. ROS 2 Setup

Update Ubuntu packages:

```bash
sudo apt update
sudo apt upgrade -y
```

Install the required packages:

```bash
sudo apt install software-properties-common curl -y
```

Enable the Universe repository:

```bash
sudo add-apt-repository universe
```

Load the ROS 2 Humble environment:

```bash
source /opt/ros/humble/setup.bash
```

Test ROS 2:

```bash
ros2
```

---

## 2. Publisher and Subscriber

The Publisher/Subscriber model allows ROS 2 nodes to communicate through topics.

In this project:

- **Topic:** `my_topic`
- **Message type:** `std_msgs/msg/String`
- **Custom message:** `Welcome to ROS 2`

### Run the Publisher

```bash
source /opt/ros/humble/setup.bash
python3 publisher.py
```

Expected output:

```
Publishing: "Welcome to ROS 2"
```

### Run the Subscriber

Open another terminal:

```bash
source /opt/ros/humble/setup.bash
python3 subscriber.py
```

Expected output:

```
Received: "Welcome to ROS 2"
```

This confirms that the Publisher sends the custom message and the Subscriber receives it successfully.

---

## 3. TurtleSim

Start TurtleSim:

```bash
source /opt/ros/humble/setup.bash
ros2 run turtlesim turtlesim_node
```

The turtle is controlled through:

```
/turtle1/cmd_vel
```

using:

```
geometry_msgs/msg/Twist
```

---

## 4. Square Movement

The `turtle_square.py` program controls the TurtleSim robot by alternating between:

1. Forward linear movement.
2. 90-degree rotation.
3. Repeating the sequence four times to form a square.

Open another terminal while TurtleSim is running:

```bash
source /opt/ros/humble/setup.bash
python3 turtle_square.py
```

---

## Problems Faced and Solutions

### 1. VMware Network Problem

At the beginning, Ubuntu inside VMware had a network connectivity problem.

Running:

```bash
ping -c 4 8.8.8.8
```

returned:

```
Network is unreachable
```

However, google.com was reachable through IPv6.

**Solution:**

The VMware networking services on Windows were checked, including:

- VMware Authorization Service
- VMware DHCP Service
- VMware NAT Service
- VMware USB Arbitration Service

After checking the VMware network configuration and services, Ubuntu was able to access the repositories and download the required packages.

### 2. Invalid VMware Service Name

An attempt was made to start a VMware service from Windows using an incorrect service name, which returned:

```
The service name is invalid.
```

The installed VMware services were checked using:

```powershell
sc query type= service | findstr /I VMware
```

This helped identify the available VMware services.

### 3. ROS 2 Environment

In a new terminal, ROS 2 commands may not be available until the ROS environment is loaded.

**Solution:**

Run:

```bash
source /opt/ros/humble/setup.bash
```

before running ROS 2 programs.

### 4. Python `__name__` Syntax Error

During the TurtleSim and Publisher tasks, errors such as the following appeared:

```
NameError: name 'name' is not defined
```

and:

```
SyntaxError: invalid syntax
```

The issue was caused by incorrectly writing the Python main condition.

The correct form is:

```python
if __name__ == '__main__':
    main()
```

After correcting the syntax, the Python scripts could run normally.

### 5. TurtleSim Script Error

TurtleSim itself opened successfully, but the custom Python controller initially failed because of errors in the script.

The Python code was corrected and the ROS environment was loaded before running the controller.

---

## What I Learned

Through these tasks, I learned how to:

- Set up ROS 2 Humble on Ubuntu 22.04.
- Work with ROS 2 inside VMware.
- Use ROS 2 nodes and topics.
- Create Publisher and Subscriber nodes using Python.
- Send custom messages between ROS 2 nodes.
- Use rclpy.
- Run and control TurtleSim.
- Publish Twist velocity commands.
- Program a simulated robot to move in a square.
- Troubleshoot VMware networking problems.
- Debug Python syntax errors.
- Configure the ROS 2 environment correctly.

---

## Conclusion

This project provided practical experience with the fundamentals of ROS 2. A Publisher and Subscriber were implemented to exchange a custom message, and TurtleSim was controlled using a Python ROS 2 node to demonstrate robot movement.

The implementation also involved troubleshooting networking, ROS environment configuration, and Python syntax problems.
