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
    pfp_file_dir VARCHAR(255) DEFAULT 'uploads/default.jpg'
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
