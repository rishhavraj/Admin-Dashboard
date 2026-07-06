CREATE DATABASE IF NOT EXISTS library;
USE library;

DROP TABLE IF EXISTS books; -- Clears any broken remnants from earlier attempts

CREATE TABLE books (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(100) NOT NULL,
    author VARCHAR(100) NOT NULL,
    price DECIMAL(10, 2) NOT NULL,
    category VARCHAR(50) NOT NULL
);

INSERT INTO books (title, author, price, category) VALUES
('The Alchemist', 'Paulo Coelho', 299.00, 'Fiction'),
('Clean Code', 'Robert C. Martin', 650.00, 'Programming'),
('Java: The Complete Reference', 'Herbert Schildt', 850.00, 'Programming'),
('Rich Dad Poor Dad', 'Robert Kiyosaki', 399.00, 'Finance'),
('Atomic Habits', 'James Clear', 499.00, 'Self Help'),
('Think and Grow Rich', 'Napoleon Hill', 350.00, 'Motivation'),
('The C Programming Language', 'Brian W. Kernighan', 720.00, 'Programming'),
('Introduction to Algorithms', 'Thomas H. Cormen', 1250.00, 'Computer Science'),
('The Great Gatsby', 'F. Scott Fitzgerald', 280.00, 'Classic'),
('Harry Potter and the Philosopher\'s Stone', 'J. K. Rowling', 550.00, 'Fantasy');

SELECT * FROM books;