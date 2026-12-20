<?php
// Object-level authorization for bookings and reviews.
class AccessService
{
    public function __construct(private array $user) {}
    private function admin(): bool { return $this->user['role'] === Roles::ADMIN; }
    private function booking(int $id): array { return Flight::booking_service()->get_by_id($id); }
    private function reviewOwner(array $review): int { return (int) $this->booking((int) $review['booking_id'])['student_id']; }
    private function check(int $owner): void
    {
        if (!$this->admin() && $owner !== (int) $this->user['id']) throw new ForbiddenException('You can only access your own records.');
    }
    public function get(string $resource, int $id): array
    {
        $row = $resource === 'bookings' ? $this->booking($id) : Flight::review_service()->get_by_id($id);
        $this->check($resource === 'bookings' ? (int) $row['student_id'] : $this->reviewOwner($row));
        return $row;
    }
    public function all(string $resource): array
    {
        $service = $resource === 'bookings' ? Flight::booking_service() : Flight::review_service();
        return $this->admin() ? $service->get_all() : $service->for_student((int) $this->user['id']);
    }
    public function create(string $resource, array $data): array
    {
        if (!$this->admin()) {
            if ($resource === 'bookings') {
                $data['student_id'] = (int) $this->user['id'];
                $data['status'] = 'pending';
            } else {
                $booking = $this->booking((int) ($data['booking_id'] ?? 0));
                $this->check((int) $booking['student_id']);
            }
        }
        return $resource === 'bookings' ? Flight::booking_service()->add($data) : Flight::review_service()->add($data);
    }
    public function update(string $resource, int $id, array $data, bool $replace): array
    {
        $row = $this->get($resource, $id);
        if (!$this->admin()) {
            if ($resource === 'bookings') {
                if (array_diff(array_keys($data), ['starts_at', 'duration_minutes', 'notes', 'status'])
                    || (isset($data['status']) && $data['status'] !== 'cancelled')) throw new ForbiddenException();
            } elseif (isset($data['booking_id']) && (int) $data['booking_id'] !== (int) $row['booking_id']) {
                throw new ForbiddenException();
            }
        }
        $service = $resource === 'bookings' ? Flight::booking_service() : Flight::review_service();
        return $service->update($data, $id, $replace && $this->admin());
    }
    public function remove(string $resource, int $id): array
    {
        $this->get($resource, $id);
        $service = $resource === 'bookings' ? Flight::booking_service() : Flight::review_service();
        return $service->delete($id);
    }
}
