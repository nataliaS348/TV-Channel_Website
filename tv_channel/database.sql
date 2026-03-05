-- Create database
CREATE DATABASE IF NOT EXISTS tv_channel;
USE tv_channel;

-- Create users table
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'editor') NOT NULL DEFAULT 'editor',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Create shows table
CREATE TABLE IF NOT EXISTS shows (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(100) NOT NULL,
    description TEXT NOT NULL,
    genre VARCHAR(50) NOT NULL,
    rating DECIMAL(3,1) NOT NULL DEFAULT 0,
    image VARCHAR(255) NOT NULL,
    featured TINYINT(1) NOT NULL DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Create schedule table
CREATE TABLE IF NOT EXISTS schedule (
    id INT AUTO_INCREMENT PRIMARY KEY,
    show_id INT NOT NULL,
    date DATE NOT NULL,
    time TIME NOT NULL,
    episode_title VARCHAR(100) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (show_id) REFERENCES shows(id) ON DELETE CASCADE
);

-- Create activity log table
CREATE TABLE IF NOT EXISTS activity_log (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    action TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Insert default admin user (password: admin123)
INSERT INTO users (username, email, password, role) VALUES 
('admin', 'admin@example.com', '$2y$10$jX3HtshF59qnkqr5FqwWBuUhsIC0lXhrv4J.nkIyTOEjCJOa7IwWa', 'admin');

-- Insert sample shows
INSERT INTO shows (title, description, genre, rating, image, featured) VALUES
('Nature Explorer', 'Join us on an adventure through the world''s most beautiful natural landscapes.', 'Documentary', 8.5, 'uploads/shows/nature.jpg', 1),
('City Lights', 'A drama series about the lives of people in a bustling metropolis.', 'Drama', 7.8, 'uploads/shows/CityLights.jpg', 1),
("Hell's Kitchen", 'Watch top chefs compete to create the most delicious dishes.', 'Reality', 8.2, 'uploads/shows/HellsKitchen.jpeg', 1),
('Space Voyagers', 'A sci-fi adventure set in the distant future where humanity explores the stars.', 'Sci-Fi', 9.1, 'uploads/shows/space.jpeg', 1),
('History Uncovered', 'Discover the secrets of ancient civilizations and historical events.', 'Documentary', 8.7, 'uploads/shows/history.jpeg', 0),
('Comedy Hour', 'A hilarious stand-up comedy show featuring the best comedians.', 'Comedy', 7.5, 'uploads/shows/comedy.jpg', 0),
('How To Get Away With Murder', 'The show stars Viola Davis as Annalise Keating, a defense attorney and law professor at a prestigious Philadelphia university, who, along with five of her students, becomes involved in a complex murder plot.', 'Crime', 8.9, 'uploads/shows/mystery.jpg', 0),
('Sports Central', 'All the latest sports news, highlights, and analysis.', 'Sports', 7.2, 'uploads/shows/sports.jpg', 0);


-- Insert sample schedule for today and tomorrow
INSERT INTO schedule (show_id, date, time, episode_title) VALUES
(1, CURDATE(), '08:00:00', 'Rainforests of the Amazon'),
(2, CURDATE(), '09:30:00', 'Strangers in the Night'),
(3, CURDATE(), '11:00:00', 'Italian Cuisine Challenge'),
(4, CURDATE(), '13:00:00', 'The New Frontier'),
(5, CURDATE(), '15:00:00', 'Ancient Egypt Revealed'),
(6, CURDATE(), '17:30:00', 'Laugh Out Loud'),
(7, CURDATE(), '19:00:00', "S03 E13 · It's War"),
(8, CURDATE(), '21:00:00', 'Weekly Roundup'),

(1, DATE_ADD(CURDATE(), INTERVAL 1 DAY), '08:00:00', 'The Great Barrier Reef'),
(2, DATE_ADD(CURDATE(), INTERVAL 1 DAY), '09:30:00', 'Dawn of a New Day'),
(3, DATE_ADD(CURDATE(), INTERVAL 1 DAY), '11:00:00', 'Dessert Showdown'),
(4, DATE_ADD(CURDATE(), INTERVAL 1 DAY), '13:00:00', 'Alien Encounters'),
(5, DATE_ADD(CURDATE(), INTERVAL 1 DAY), '15:00:00', 'The Roman Empire'),
(6, DATE_ADD(CURDATE(), INTERVAL 1 DAY), '17:30:00', 'Comedy Special'),
(7, DATE_ADD(CURDATE(), INTERVAL 1 DAY), '19:00:00', 'S03 E14 · He Made a Terrible Mistake'),
(8, DATE_ADD(CURDATE(), INTERVAL 1 DAY), '21:00:00', 'Game Night'),

(1, DATE_ADD(CURDATE(), INTERVAL 2 DAY), '08:00:00', 'Sands of Survival: Masters of the Driest Lands'),
(2, DATE_ADD(CURDATE(), INTERVAL 2 DAY), '09:30:00', 'The Longest Hour'),
(3, DATE_ADD(CURDATE(), INTERVAL 2 DAY), '11:00:00', 'Blind Taste Test'),
(4, DATE_ADD(CURDATE(), INTERVAL 2 DAY), '13:00:00', 'Secrets Beyond the Stars'),
(5, DATE_ADD(CURDATE(), INTERVAL 2 DAY), '15:00:00', 'The Rise and Fall of Carthage'),
(6, DATE_ADD(CURDATE(), INTERVAL 2 DAY), '17:30:00', 'Awkward Moments Anonymous'),
(7, DATE_ADD(CURDATE(), INTERVAL 2 DAY), '19:00:00', 'S03 E15 · Wes'),
(8, DATE_ADD(CURDATE(), INTERVAL 2 DAY), '21:00:00', 'Game Night');