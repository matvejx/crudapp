CREATE DATABASE IF NOT EXISTS lena;
USE lena;

CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    code VARCHAR(50) NOT NULL,
    name VARCHAR(255) NOT NULL,
    manufacturer_code VARCHAR(50),
    weight DECIMAL(10, 2) DEFAULT 0,
    color VARCHAR(50),
    type VARCHAR(100),
    warranty VARCHAR(100),
    price DECIMAL(10, 2) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO products (code, name, manufacturer_code, weight, color, type, warranty, price) VALUES
('PROD-001', 'Ноутбук Gaming Pro', 'MFR-100', 2.5, 'Черный', 'Электроника', '24 месяца', 89990.00),
('PROD-002', 'Смартфон Ultra X', 'MFR-200', 0.19, 'Серебристый', 'Электроника', '12 месяцев', 54990.00),
('PROD-003', 'Наушники Wireless Premium', 'MFR-100', 0.25, 'Белый', 'Аксессуары', '12 месяцев', 12990.00);