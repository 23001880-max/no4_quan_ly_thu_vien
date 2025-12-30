-- Create database
CREATE DATABASE IF NOT EXISTS book;
USE book;

-- Create books table
CREATE TABLE IF NOT EXISTS books (
  id INT(10) AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(250) NOT NULL,
  category ENUM('SCIENCE', 'NOVEL', 'MANGA', 'TEXTBOOK') NOT NULL,
  author VARCHAR(250) NOT NULL,
  quantity INT(3) NOT NULL DEFAULT 1,
  avatar VARCHAR(250),
  description TEXT,
  updated DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  created DATETIME DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_books_name (name),
  INDEX idx_books_description (description(255)),
  INDEX idx_books_category (category)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insert sample data
INSERT INTO books (name, category, author, quantity, description) VALUES
('The Selfish Gene', 'SCIENCE', 'Richard Dawkins', 5, 'A book about evolutionary biology'),
('Pride and Prejudice', 'NOVEL', 'Jane Austen', 3, 'A romantic novel of manners'),
('One Piece Vol. 1', 'MANGA', 'Eiichiro Oda', 8, 'The beginning of the epic pirate adventure'),
('Calculus: Early Transcendentals', 'TEXTBOOK', 'James Stewart', 10, 'Comprehensive calculus textbook'),
('Sapiens', 'SCIENCE', 'Yuval Noah Harari', 4, 'A brief history of humankind'),
('1984', 'NOVEL', 'George Orwell', 6, 'Dystopian social science fiction'),
('Attack on Titan Vol. 1', 'MANGA', 'Hajime Isayama', 7, 'Humanity fights for survival'),
('Clean Code', 'TEXTBOOK', 'Robert C. Martin', 5, 'A handbook of agile software craftsmanship'),
('The Martian', 'SCIENCE', 'Andy Weir', 3, 'An astronaut stranded on Mars'),
('Dune', 'NOVEL', 'Frank Herbert', 4, 'Epic science fiction novel');
