CREATE DATABASE IF NOT EXISTS event_booking;
USE event_booking;
SET FOREIGN_KEY_CHECKS=0;
DROP TABLE IF EXISTS bookings;
DROP TABLE IF EXISTS events;
DROP TABLE IF EXISTS reviews;
DROP TABLE IF EXISTS messages;
DROP TABLE IF EXISTS users;
SET FOREIGN_KEY_CHECKS=1;
CREATE TABLE users(
id INT AUTO_INCREMENT PRIMARY KEY,
name VARCHAR(100) NOT NULL,
email VARCHAR(150) NOT NULL UNIQUE,
password VARCHAR(255) NOT NULL,
city VARCHAR(80) DEFAULT NULL,
phone VARCHAR(20) DEFAULT NULL,
profile_image VARCHAR(255) DEFAULT NULL,
is_admin TINYINT(1) NOT NULL DEFAULT 0,
created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
CREATE TABLE events(
id INT AUTO_INCREMENT PRIMARY KEY,
event_name VARCHAR(120) NOT NULL,
event_date DATE NOT NULL,
city VARCHAR(100) NOT NULL,
description VARCHAR(500) DEFAULT NULL,
status ENUM('Upcoming','Completed','Cancelled') NOT NULL DEFAULT 'Upcoming',
created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
CREATE TABLE bookings(
id INT AUTO_INCREMENT PRIMARY KEY,
booking_code VARCHAR(24) NOT NULL UNIQUE,
user_id INT NOT NULL,
event_type VARCHAR(80) NOT NULL,
event_date DATE NOT NULL,
guests INT NOT NULL,
city VARCHAR(80) NOT NULL,
budget VARCHAR(50) NOT NULL,
requirements TEXT,
payment_method VARCHAR(30) DEFAULT NULL,
advance_amount DECIMAL(10,2) NOT NULL DEFAULT 5000,
status ENUM('Payment Pending','Confirmed','Cancelled') NOT NULL DEFAULT 'Payment Pending',
created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
FOREIGN KEY(user_id) REFERENCES users(id) ON DELETE CASCADE
);
CREATE TABLE reviews(
id INT AUTO_INCREMENT PRIMARY KEY,
user_id INT NOT NULL,
rating TINYINT NOT NULL,
review_text VARCHAR(500) NOT NULL,
created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
FOREIGN KEY(user_id) REFERENCES users(id) ON DELETE CASCADE
);
CREATE TABLE messages(
id INT AUTO_INCREMENT PRIMARY KEY,
name VARCHAR(100) NOT NULL,
email VARCHAR(150) NOT NULL,
subject VARCHAR(150) NOT NULL,
message TEXT NOT NULL,
created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
INSERT INTO users(id,name,email,password,city,phone,is_admin) VALUES (1,'Administrator','admin@occasio.test','$2y$12$Jn9ZfdUnnFPmllhdIOPWIOtKwc6bsNlgzg3NtlfuWsx8i7xX8NZTW','Surat','9999999999',1), (2,'Demo User','user@occasio.test','$2y$12$Jn9ZfdUnnFPmllhdIOPWIOtKwc6bsNlgzg3NtlfuWsx8i7xX8NZTW','Surat','9876543210',0);
INSERT INTO events(id,event_name,event_date,city,description,status) VALUES
(1,'Birthday Parties',DATE_ADD(CURDATE(), INTERVAL 15 DAY),'Surat','Birthday party planning and decoration.','Upcoming'),
(2,'Weddings',DATE_ADD(CURDATE(), INTERVAL 30 DAY),'Mumbai','Complete wedding planning and decoration.','Upcoming'),
(3,'Concerts',DATE_ADD(CURDATE(), INTERVAL 45 DAY),'Mumbai','Concert planning and stage management.','Upcoming'),
(4,'Conferences',DATE_ADD(CURDATE(), INTERVAL 60 DAY),'Surat','Professional conference planning and management.','Upcoming'),
(5,'Engagements',DATE_ADD(CURDATE(), INTERVAL 75 DAY),'Surat','Engagement ceremony planning and decoration.','Upcoming'),
(6,'Corporate Events',DATE_ADD(CURDATE(), INTERVAL 90 DAY),'Mumbai','Corporate event planning and management.','Upcoming');
INSERT INTO bookings(id,booking_code,user_id,event_type,event_date,guests,city,budget,requirements,payment_method,advance_amount,status) VALUES (1,'OCDM000001',2,'Birthday',DATE_ADD(CURDATE(), INTERVAL 30 DAY),50,'Surat','₹50,000 - ₹1,00,000','Decoration, catering and photography required.','UPI',5000.00,'Confirmed');
INSERT INTO reviews(id,user_id,rating,review_text) VALUES (1,2,5,'Amazing event planning experience. Everything was well managed.');
INSERT INTO messages(id,name,email,subject,message) VALUES (1,'Demo User','user@occasio.test','Event Inquiry','I would like to know more about your event planning services.');
ALTER TABLE users AUTO_INCREMENT=3;
ALTER TABLE events AUTO_INCREMENT=7;
ALTER TABLE bookings AUTO_INCREMENT=2;
ALTER TABLE reviews AUTO_INCREMENT=2;
ALTER TABLE messages AUTO_INCREMENT=2;
