CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL UNIQUE,
    active TINYINT(1) NOT NULL DEFAULT 1
);

INSERT IGNORE INTO users (name, active) VALUES
    ('Alice Johnson', 1),
    ('Bob Smith', 1),
    ('Carol Diaz', 1),
    ('Dave Miller', 0);
