-- create the database coffeeroll (and removes any existing coffeeroll database
DROP DATABASE IF EXISTS coffeeroll;
CREATE DATABASE coffeeroll;

USE coffeeroll;

-- create user table
CREATE TABLE users(
	id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    user_password VARCHAR(225) NOT NULL,
    birthday DATE NOT NULL,
    pfp_file_dir VARCHAR(255) NOT NULL DEFAULT 'uploads/default.jpg'
);
-- creates booking table 
CREATE TABLE booking( 
     BookingID INT AUTO_INCREMENT PRIMARY KEY, 
     UserID INT,
     movieDate DATE NOT NULL,
     movieName VARCHAR(225) NOT NULL, bookingType ENUM('duo','group') NOT NULL, 
     seatNo ENUM('1','2','3','4','5','6','7','8') NOT NULL, 
     CONSTRAINT fk_user 
     FOREIGN KEY(UserID) 
     REFERENCES users(id));

-- creates contact-queries

CREATE TABLE IF NOT EXISTS contact_queries (
    id                INT UNSIGNED NOT NULL AUTO_INCREMENT,
    name              VARCHAR(100) NOT NULL,
    email             VARCHAR(150) NOT NULL,
    phone             VARCHAR(20)  DEFAULT NULL,
    booking_reference VARCHAR(20)  DEFAULT NULL,
    subject           VARCHAR(50)  NOT NULL,
    message           VARCHAR(500) NOT NULL,
    status            ENUM('new','in_progress','resolved') NOT NULL DEFAULT 'new',
    created_at        TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Testing data

INSERT INTO `users` (`id`, `username`, `email`, `user_password`, `birthday`, `pfp_file_dir`) 
VALUES 
(NULL, 'tester1', 'tester1@email.com', '$2y$10$meTjKyx70WTGrLuXLW7nqup5mYAW/THM5aRn2P3vQ3zkQEjhkWK7K', '2001-11-14', 'uploads/default.jpg'),
(NULL, 'tester2', 'tester2@email.com', '$2y$10$rpUZtF2PBFsY6sMiGFVikOvpvXYAVbBLURwcSH4w3aUzUvc70/T5y', '2026-12-09', 'uploads/User2.png');

INSERT INTO `booking` (`BookingID`, `UserID`, `movieDate`, `movieName`, `bookingType`, `seatNo`) 
VALUES (NULL, '2', '2026-11-21', 'La Traviata', 'duo', '1');