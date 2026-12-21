<?php
require_once __DIR__ . '/BaseService.php';
require_once __DIR__ . '/../dao/UserDao.php';
require_once __DIR__ . '/../dao/BookingDao.php';
require_once __DIR__ . '/../../utils/Validator.php';
class UserService extends BaseService
{
    private BookingDao $bookings;
    public function __construct(?UserDao $dao = null, ?BookingDao $bookings = null)
    {
        $dao ??= new UserDao(); parent::__construct($dao); $this->bookings = $bookings ?? new BookingDao();
    }
    protected function output(array $row): array { unset($row['password_hash']); return $row; }
    protected function validate(array $data, ?array $current = null, bool $replace = false): array
    {
        Validator::only($data, ['full_name', 'email', 'password']);
        if (!$current) Validator::required($data, ['full_name', 'email', 'password']);
        if ($replace) Validator::required($data, ['full_name', 'email']);
        $out = [];
        if (array_key_exists('full_name', $data)) $out['full_name'] = Validator::text($data['full_name'], 'full_name', 2, 120);
        if (array_key_exists('email', $data)) {
            $email = Validator::email($data['email']);
            $existing = $this->dao->get_by_email($email);
            if ($existing && (!$current || (int) $existing['id'] !== (int) $current['id'])) throw new ValidationException('Email is already registered.');
            $out['email'] = $email;
        }
        if (array_key_exists('password', $data)) $out['password_hash'] = password_hash(Validator::password($data['password']), PASSWORD_BCRYPT);
        if (!$current) {
            $out['role'] = 'student';
        }
        return $out;
    }
    public function admin_save(array $data, ?int $id, int $actor, bool $replace = false): array
    {
        $role = $data['role'] ?? null;
        unset($data['role']);
        if ($role !== null && !in_array($role, [Roles::ADMIN, Roles::STUDENT], true)) {
            throw new ValidationException('Invalid role.');
        }
        if ($id === $actor && $role !== null && $role !== Roles::ADMIN) {
            throw new ValidationException('You cannot remove your own administrator role.');
        }
        $row = $id === null ? $this->add($data) : ($data ? $this->update($data, $id, $replace) : $this->get_by_id($id));
        if ($role !== null) {
            $this->dao->update(['role' => $role], (int) $row['id']);
            $row = $this->get_by_id((int) $row['id']);
        }
        return $row;
    }
    protected function before_delete(int $id): void
    {
        $count = $this->bookings->count_by('student_id', $id);
        if ($count > 0) throw new ValidationException("This user still has {$count} booking(s). Delete them first.");
    }
}
