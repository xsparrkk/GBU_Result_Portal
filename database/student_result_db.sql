
CREATE DATABASE student_result_db;
USE student_result_db;

CREATE TABLE students(
id INT AUTO_INCREMENT PRIMARY KEY,
name VARCHAR(100),
roll_no VARCHAR(50),
department VARCHAR(50),
semester INT
);

CREATE TABLE results(
id INT AUTO_INCREMENT PRIMARY KEY,
roll_no VARCHAR(50),
subject_code VARCHAR(20),
subject_name VARCHAR(100),
grade VARCHAR(5),
grade_point INT
);
