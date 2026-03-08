

USE campus_db;

CREATE TABLE students (
    NIC VARCHAR(15) PRIMARY KEY,
    Name VARCHAR(100) NOT NULL,
    Gender VARCHAR(10),
    Address TEXT,
    Contact VARCHAR(15),
    Email VARCHAR(100),
    Course VARCHAR(100)
);

CREATE TABLE admin (
    username VARCHAR(50) PRIMARY KEY,
    password VARCHAR(100)
);

INSERT INTO admin VALUES ('admin', '1234');