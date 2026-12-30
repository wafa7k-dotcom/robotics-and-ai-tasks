-- شغّليه مرة واحدة في تبويب SQL في phpMyAdmin (أول إعداد)

CREATE TABLE robot_state (
    id INT PRIMARY KEY,
    command CHAR(1) NOT NULL,
    source VARCHAR(10) DEFAULT 'button',   -- 'button' أو 'voice'
    voice_text VARCHAR(255) NULL,          -- آخر جملة صوتية اتقالت
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

INSERT INTO robot_state (id, command) VALUES (1, 'S');
