<?php

require_once __DIR__ . '/UserDao.php';
require_once __DIR__ . '/SubjectDao.php';
require_once __DIR__ . '/TutorProfileDao.php';
require_once __DIR__ . '/BookingDao.php';
require_once __DIR__ . '/ReviewDao.php';

try {
    $connection = Database::connect();
    $connection->beginTransaction();

    $suffix = date('YmdHis');
    $userDao = new UserDao($connection);
    $subjectDao = new SubjectDao($connection);
    $tutorDao = new TutorProfileDao($connection);
    $bookingDao = new BookingDao($connection);
    $reviewDao = new ReviewDao($connection);

    $user = $userDao->add([
        'full_name' => 'DAO Example Student',
        'email' => 'dao-example-' . $suffix . '@tutorconnect.local',
        'password_hash' => password_hash('Temporary123!', PASSWORD_BCRYPT),
        'role' => 'student',
    ]);
    $subject = $subjectDao->add([
        'name' => 'DAO Example ' . $suffix,
        'description' => 'Temporary row created by my_tests.php.',
    ]);
    $tutor = $tutorDao->add([
        'subject_id' => $subject['id'],
        'full_name' => 'DAO Example Tutor',
        'bio' => 'Temporary row created by my_tests.php.',
        'hourly_rate' => 20.00,
    ]);
    $booking = $bookingDao->add([
        'student_id' => $user['id'],
        'tutor_profile_id' => $tutor['id'],
        'starts_at' => gmdate('Y-m-d H:i:s', time() - 3600),
        'duration_minutes' => 60,
        'status' => 'completed',
        'notes' => 'Temporary DAO demonstration.',
    ]);
    $review = $reviewDao->add([
        'booking_id' => $booking['id'],
        'rating' => 5,
        'comment' => 'Temporary DAO demonstration review.',
    ]);

    $subjectDao->update(['description' => 'Updated by the DAO example.'], (int) $subject['id']);
    $readSubject = $subjectDao->get_by_id((int) $subject['id']);
    $readTutorBookings = $bookingDao->get_by_tutor_profile_id((int) $tutor['id']);
    $readReview = $reviewDao->get_by_booking_id((int) $booking['id']);
    $readUser = $userDao->get_by_email($user['email']);

    echo 'Create/read/update demonstration completed.' . PHP_EOL;
    echo 'Subject found: ' . ($readSubject['name'] ?? 'no') . PHP_EOL;
    echo 'Tutor bookings found: ' . count($readTutorBookings) . PHP_EOL;
    echo 'Review found: ' . ($readReview ? 'yes' : 'no') . PHP_EOL;
    echo 'User password hash available to internal DAO: ' . (isset($readUser['password_hash']) ? 'yes' : 'no') . PHP_EOL;

    $reviewDao->delete((int) $review['id']);
    $bookingDao->delete((int) $booking['id']);
    $tutorDao->delete((int) $tutor['id']);
    $subjectDao->delete((int) $subject['id']);
    $userDao->delete((int) $user['id']);
    $connection->commit();
    echo 'Delete demonstration completed; temporary rows were removed.' . PHP_EOL;
} catch (Throwable $error) {
    if (isset($connection) && $connection->inTransaction()) {
        $connection->rollBack();
    }
    fwrite(STDERR, 'DAO example failed: ' . $error->getMessage() . PHP_EOL);
    exit(1);
}
