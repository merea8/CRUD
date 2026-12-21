-- 1) Se esiste già il database demo con employees, NON cancellarlo.
-- Apri il database demo in phpMyAdmin e lancia queste istruzioni UNA SOLA VOLTA.
CREATE TABLE IF NOT EXISTS users (
    id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(255) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('user','admin') NOT NULL DEFAULT 'user',
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Aggiunge un codice univoco a employees (preserva i record già presenti).
-- Se il campo esiste già, non ripetere queste istruzioni.
ALTER TABLE employees ADD COLUMN employee_code VARCHAR(20) NULL UNIQUE;
UPDATE employees
SET employee_code = CONCAT('EMP-2026-', LPAD(id,6,'0'))
WHERE employee_code IS NULL;
-- In genere gli ID sono inferiori a 1000000; controlla prima di rendere NOT NULL.
ALTER TABLE employees MODIFY employee_code VARCHAR(20) NOT NULL;
