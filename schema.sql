/* start fresh every time this file is imported */
DROP DATABASE IF EXISTS dolphin_crm;
CREATE DATABASE dolphin_crm;
USE dolphin_crm;

/* users table - the people who log in to the crm */
/* email is UNIQUE so the same email can't be added twice */
CREATE TABLE users (
    id INTEGER NOT NULL AUTO_INCREMENT,
    firstname VARCHAR(50) NOT NULL,
    lastname VARCHAR(50) NOT NULL,
    password VARCHAR(255) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    role VARCHAR(20) NOT NULL DEFAULT 'Member',
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id)
);

/* contacts table - the customers/leads the crm keeps track of */
/* type is either 'Sales Lead' or 'Support' */
/* assigned_to and created_by store the id of a user */
CREATE TABLE contacts (
    id INTEGER NOT NULL AUTO_INCREMENT,
    title VARCHAR(10) NOT NULL,
    firstname VARCHAR(50) NOT NULL,
    lastname VARCHAR(50) NOT NULL,
    email VARCHAR(100) NOT NULL,
    telephone VARCHAR(20) NOT NULL,
    company VARCHAR(100) NOT NULL,
    type VARCHAR(20) NOT NULL,
    assigned_to INTEGER,
    created_by INTEGER,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    FOREIGN KEY (assigned_to) REFERENCES users(id),
    FOREIGN KEY (created_by) REFERENCES users(id)
);

/* notes table - comments a user leaves on a contact */
/* contact_id is the contact the note is for, created_by is the user who wrote it */
CREATE TABLE notes (
    id INTEGER NOT NULL AUTO_INCREMENT,
    contact_id INTEGER NOT NULL,
    comment TEXT NOT NULL,
    created_by INTEGER,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    FOREIGN KEY (contact_id) REFERENCES contacts(id),
    FOREIGN KEY (created_by) REFERENCES users(id)
);

/* the admin user - email admin@project2.com and password password123 */
/* the password below is password123 after php's password_hash() so it is never stored as plain text */
INSERT INTO users (firstname, lastname, password, email, role)
VALUES ('Admin', 'User', '$2y$10$vnBlpjiu6iwG705EJ0HMUu.kM7M.Ffcz/D3ViIjx6ulV4XSJIts/u', 'admin@project2.com', 'Admin');
