# IoT-Voice-Button-Controlled-Robot-System
Web-based robot control panel with button and Arabic voice commands, powered by HTML/CSS/JS, PHP, MySQL.

<img width="497" height="430" alt="Control unit" src="docs-images/image-01.png" />

https://wafa.ct.ws/a/index.html

# Robot Voice Control System

A web-based control panel for driving a robot using both on-screen
buttons and Arabic voice commands. Commands are stored in a MySQL
database and read by an ESP32 microcontroller over HTTP, which then
executes the corresponding movement.

## How It Works

```
Voice → Web Speech API (JS) → PHP → MySQL Database → ESP32 (HTTP GET) → Robot
Button → JS → PHP → MySQL Database → ESP32 (HTTP GET) → Robot
```

1. The user either presses a directional button or speaks a command
   (e.g. "تحرك للأمام" — "move forward") on the web control panel.
2. JavaScript sends the command to a PHP endpoint via a POST request.
3. PHP saves the command to a MySQL table, along with its source
   (`button` or `voice`) and, for voice commands, the recognized
   sentence.
4. The ESP32 polls a second PHP endpoint over HTTP (GET request) at
   a fixed interval, reads the latest command, and executes the
   matching movement.

## Features

- **Control Panel** — Forward, Backward, Left, Right, and Stop
  buttons in a compass-style layout.
- **Voice Assistant** — Natural Arabic phrases are matched to
  commands using a keyword list (e.g. "قدام", "امشي" → forward).
- **Live Telemetry Display** — Shows the last command, its source,
  and the time it was sent.
- **Persistent State** — A single row in the database always holds
  the current command, which the ESP32 reads on each poll.
- **ESP32 Simulation Support** — Includes a ready-to-use Arduino
  sketch for testing in [Wokwi](https://wokwi.com).

## Tech Stack

| Layer | Technology |
|---|---|
| Frontend | HTML, CSS, JavaScript |
| Voice Recognition | Web Speech API (`webkitSpeechRecognition`) |
| Backend | PHP |
| Database | MySQL |
| Hardware | ESP32 (WiFi + HTTPClient) |

## Project Structure

```
.
├── index.html              # Control panel UI + voice assistant
├── db.php                  # Database connection settings
├── update_command.php      # Saves a command (button or voice) to the DB
├── get_state.php           # Returns the latest command as JSON
├── setup.sql               # Creates the robot_state table (first-time setup)
├── alter_table.sql         # Adds source/voice_text columns to an existing table
├── esp32_robot_control.ino # ESP32 Arduino sketch (polls get_state.php)
├── README_TASK4_VOICE.txt     # Arabic write-up of the voice assistant task
└── README_TASK4_VOICE_EN.txt  # English write-up of the voice assistant task
```

## Setup

1. **Database**
   Run `setup.sql` in phpMyAdmin (first-time setup), or `alter_table.sql`
   if the `robot_state` table already exists without the `source` and
   `voice_text` columns.

2. **Backend**
   Edit `db.php` with your database credentials:
   ```php
   $host = "your-host";
   $user = "your-username";
   $pass = "your-password";
   $dbname = "your-database";
   ```

3. **Upload**
   Upload `index.html`, `db.php`, `update_command.php`, and
   `get_state.php` to the same directory on your web server.

4. **Open the site over HTTPS**
   Chrome blocks microphone access on non-HTTPS pages, so the site
   must be served over `https://` for the voice assistant to work.

5. **ESP32**
   Open `esp32_robot_control.ino` in [Wokwi](https://wokwi.com) or the
   Arduino IDE, install the `ArduinoJson` library, and update the
   `serverUrl` variable to point to your hosted `get_state.php`.

## Voice Commands (Arabic)

| Command | Recognized keywords |
|---|---|
| Forward | امام، قدام، تقدم، امشي |
| Backward | خلف، وراء، رجوع، تراجع، ارجع |
| Left | يسار، شمال |
| Right | يمين |
| Stop | قف، توقف، وقف، استوب |

## Database Schema

```sql
CREATE TABLE robot_state (
    id INT PRIMARY KEY,
    command CHAR(1) NOT NULL,              -- f / b / l / r / S
    source VARCHAR(10) DEFAULT 'button',   -- 'button' or 'voice'
    voice_text VARCHAR(255) NULL,          -- original spoken sentence
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);
```

## License

See [LICENSE](LICENSE) for details.
