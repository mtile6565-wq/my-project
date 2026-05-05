
CREATE DATABASE pharmacy_db;
USE pharmacy_db;
CREATE TABLE admin (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL
);--username=admin
   --password=admin123
INSERT INTO admin (username, password) VALUES ('admin', '$2y$10$OHAfhSpVZy5c8JXERfVKTeQ.w1axOwlBeE5ndT23yZkAp9QcFj82W'); 
CREATE TABLE pharmasist (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100),
    specialization VARCHAR(100)
);

CREATE TABLE inventory (
    id INT AUTO_INCREMENT PRIMARY KEY,
    drug_name VARCHAR(100),
    batch_number VARCHAR(50),
    quantity INT,
    expiry_date DATE,
    storage_location VARCHAR(100)
);
CREATE TABLE sales (
    id INT AUTO_INCREMENT PRIMARY KEY,
    drug_name VARCHAR(100),
    batch_number VARCHAR(50),
    quantity INT,
    price DECIMAL(10,2),
    sold_date DATE
);
CREATE TABLE supplier (
    id INT AUTO_INCREMENT PRIMARY KEY,
    supplier_name VARCHAR(100),
    drug_name VARCHAR(100),
    price DECIMAL(10,2),
    supply_date DATE
);
CREATE TABLE prescription (
    id INT AUTO_INCREMENT PRIMARY KEY,
    doctor_id INT,
    patient_name VARCHAR(100),
    drug_name VARCHAR(100),
    quantity INT,
    date DATE,
    FOREIGN KEY (doctor_id) REFERENCES doctor(id)
);
CREATE TABLE expiry (
    id INT AUTO_INCREMENT PRIMARY KEY,
    drug_name VARCHAR(100),
    batch_number VARCHAR(50),
    expiry_date DATE
);