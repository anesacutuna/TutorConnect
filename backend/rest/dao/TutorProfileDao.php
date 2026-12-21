<?php
require_once __DIR__ . '/BaseDao.php';
class TutorProfileDao extends BaseDao
{
    public function __construct(?PDO $connection = null)
    {
        parent::__construct('tutor_profiles', ['subject_id', 'full_name', 'bio', 'hourly_rate'], $connection);
    }
    public function get_by_subject_id(int $subject_id): array
    {
        return $this->query('SELECT * FROM tutor_profiles WHERE subject_id = :subject_id ORDER BY full_name', ['subject_id' => $subject_id]);
    }
    public function get_all_with_subject(): array
    {
        return $this->query('SELECT tutor_profiles.*, subjects.name AS subject_name FROM tutor_profiles INNER JOIN subjects ON tutor_profiles.subject_id = subjects.id ORDER BY tutor_profiles.full_name');
    }
}
