USE au253;

CREATE TABLE IF NOT EXISTS chat_users (
    username VARCHAR(50) PRIMARY KEY,
    password VARCHAR(255) NOT NULL,
    message TEXT
);

INSERT IGNORE INTO chat_users (username, password, message)
VALUES
('John', SHA2('John123', 256), ''),
('Sarah', SHA2('Sarah123', 256), ''),
('Michael', SHA2('Michael123', 256), '');