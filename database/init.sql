-- Initialization script for the Bookstore database.
-- Docker runs this file only when the MySQL data volume is first created.

CREATE TABLE IF NOT EXISTS books (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    title VARCHAR(255) NOT NULL,
    author VARCHAR(150) NOT NULL,
    price DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO books (title, author, price)
SELECT 'Sample Book', 'Bookstore Demo', 50000.00
WHERE NOT EXISTS (SELECT 1 FROM books);
