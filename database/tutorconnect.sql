-- TutorConnect Milestone 2 database schema and sample data.
-- Import this file into MySQL/MariaDB using phpMyAdmin or MySQL Workbench.
-- Sample password for seeded users: Tutor123! (stored as a bcrypt hash).

CREATE DATABASE IF NOT EXISTS tutorconnect
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;
USE tutorconnect;

CREATE TABLE IF NOT EXISTS users (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    full_name VARCHAR(120) NOT NULL,
    email VARCHAR(190) NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('student', 'admin') NOT NULL DEFAULT 'student',
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_users_email (email)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS subjects (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    description TEXT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_subjects_name (name)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS tutor_profiles (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    subject_id INT UNSIGNED NOT NULL,
    full_name VARCHAR(120) NOT NULL,
    bio TEXT NOT NULL,
    hourly_rate DECIMAL(10, 2) NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    KEY ix_tutor_profiles_subject_id (subject_id),
    CONSTRAINT chk_tutor_profiles_hourly_rate CHECK (hourly_rate > 0),
    CONSTRAINT fk_tutor_profiles_subject
        FOREIGN KEY (subject_id) REFERENCES subjects (id)
        ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS bookings (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    student_id INT UNSIGNED NOT NULL,
    tutor_profile_id INT UNSIGNED NOT NULL,
    starts_at DATETIME NOT NULL COMMENT 'Stored as UTC; local input is converted by the service layer.',
    duration_minutes SMALLINT UNSIGNED NOT NULL,
    status ENUM('pending', 'confirmed', 'completed', 'cancelled') NOT NULL DEFAULT 'pending',
    notes TEXT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    KEY ix_bookings_student_start (student_id, starts_at),
    KEY ix_bookings_tutor_start (tutor_profile_id, starts_at),
    CONSTRAINT chk_bookings_duration CHECK (
        duration_minutes BETWEEN 30 AND 180 AND MOD(duration_minutes, 15) = 0
    ),
    CONSTRAINT fk_bookings_student
        FOREIGN KEY (student_id) REFERENCES users (id)
        ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fk_bookings_tutor_profile
        FOREIGN KEY (tutor_profile_id) REFERENCES tutor_profiles (id)
        ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS reviews (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    booking_id INT UNSIGNED NOT NULL,
    rating TINYINT UNSIGNED NOT NULL,
    comment TEXT NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_reviews_booking_id (booking_id),
    CONSTRAINT chk_reviews_rating CHECK (rating BETWEEN 1 AND 5),
    CONSTRAINT fk_reviews_booking
        FOREIGN KEY (booking_id) REFERENCES bookings (id)
        ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB;

-- This is a bcrypt hash for the sample password Tutor123!.
INSERT IGNORE INTO users (id, full_name, email, password_hash, role) VALUES
    (1, 'TutorConnect Admin', 'admin@tutorconnect.local', '$2y$12$BO76lodTTKBoqZxrHfT6TuUoRBeAhlc6vIkQRA5WROB5OaKgffo/6', 'admin'),
    (2, 'Amina Kovač', 'amina@student.local', '$2y$12$BO76lodTTKBoqZxrHfT6TuUoRBeAhlc6vIkQRA5WROB5OaKgffo/6', 'student'),
    (3, 'Haris Hadžić', 'haris@student.local', '$2y$12$BO76lodTTKBoqZxrHfT6TuUoRBeAhlc6vIkQRA5WROB5OaKgffo/6', 'student');

INSERT IGNORE INTO subjects (id, name, description) VALUES
    (1, 'Mathematics', 'Algebra, geometry, and exam preparation.'),
    (2, 'Programming', 'Programming fundamentals and web development.'),
    (3, 'English', 'Grammar, writing, and conversation practice.'),
    (4, 'Physics', 'Mechanics, electricity, and problem solving.');

INSERT IGNORE INTO tutor_profiles (id, subject_id, full_name, bio, hourly_rate) VALUES
    (1, 1, 'Lejla Hadžić', 'Patient mathematics tutor focused on building strong fundamentals.', 25.00),
    (2, 2, 'Adnan Kapić', 'Computer science graduate teaching programming step by step.', 32.00),
    (3, 3, 'Sara Velić', 'English tutor for school support and confident communication.', 22.50),
    (4, 4, 'Emir Delić', 'Physics tutor who connects theory with practical examples.', 28.00);

INSERT IGNORE INTO bookings
    (id, student_id, tutor_profile_id, starts_at, duration_minutes, status, notes) VALUES
    (1, 2, 1, '2026-12-02 09:00:00', 60, 'pending', 'Please review quadratic equations.'),
    (2, 2, 2, '2026-11-10 14:00:00', 90, 'completed', 'Introduction to PHP and HTML.'),
    (3, 3, 3, '2026-12-04 16:00:00', 45, 'confirmed', NULL),
    (4, 3, 4, '2026-11-12 10:00:00', 60, 'cancelled', 'Cancelled by the student.');

INSERT IGNORE INTO reviews (id, booking_id, rating, comment) VALUES
    (1, 2, 5, 'The explanation was clear and the practice examples were very helpful.');
