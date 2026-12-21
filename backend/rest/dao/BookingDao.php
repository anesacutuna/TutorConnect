<?php
require_once __DIR__ . '/BaseDao.php';
class BookingDao extends BaseDao
{
    public function __construct(?PDO $connection = null)
    {
        parent::__construct('bookings', ['student_id', 'tutor_profile_id', 'starts_at', 'duration_minutes', 'status', 'notes'], $connection);
    }
    public function get_by_student_id(int $student_id): array
    {
        return $this->query('SELECT * FROM bookings WHERE student_id = :student_id ORDER BY starts_at', ['student_id' => $student_id]);
    }
    public function get_by_tutor_profile_id(int $tutor_profile_id): array
    {
        return $this->query('SELECT * FROM bookings WHERE tutor_profile_id = :tutor_profile_id ORDER BY starts_at', ['tutor_profile_id' => $tutor_profile_id]);
    }
    public function has_overlap(array $booking, ?int $exclude_id = null): bool
    {
        $start = new DateTimeImmutable($booking['starts_at'], new DateTimeZone('UTC'));
        $end = $start->modify('+' . (int) $booking['duration_minutes'] . ' minutes')->format('Y-m-d H:i:s');
        $sql = "SELECT id FROM bookings WHERE status IN ('pending', 'confirmed') "
            . 'AND starts_at < :new_end '
            . 'AND DATE_ADD(starts_at, INTERVAL duration_minutes MINUTE) > :new_start '
            . 'AND (student_id = :student_id OR tutor_profile_id = :tutor_profile_id)';
        $params = [
            'new_end' => $end,
            'new_start' => $start->format('Y-m-d H:i:s'),
            'student_id' => (int) $booking['student_id'],
            'tutor_profile_id' => (int) $booking['tutor_profile_id'],
        ];
        if ($exclude_id !== null) {
            $sql .= ' AND id <> :exclude_id';
            $params['exclude_id'] = $exclude_id;
        }
        return $this->query_unique($sql . ' LIMIT 1', $params) !== null;
    }
}
