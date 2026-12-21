<?php
require_once __DIR__ . '/BaseDao.php';
class ReviewDao extends BaseDao
{
    public function __construct(?PDO $connection = null)
    {
        parent::__construct('reviews', ['booking_id', 'rating', 'comment'], $connection);
    }
    public function get_by_student_id(int $id): array
    {
        return $this->query('SELECT r.* FROM reviews r INNER JOIN bookings b ON b.id = r.booking_id WHERE b.student_id = :id ORDER BY r.id', ['id' => $id]);
    }
    public function get_by_booking_id(int $booking_id): ?array
    {
        return $this->query_unique('SELECT * FROM reviews WHERE booking_id = :booking_id', ['booking_id' => $booking_id]);
    }
}
