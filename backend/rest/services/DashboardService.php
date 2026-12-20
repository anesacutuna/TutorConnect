<?php
class DashboardService
{
    public function get(array $user): array
    {
        if ($user['role'] === Roles::ADMIN) {
            $bookingCount = Flight::booking_service()->count_all();
            $reviewCount = Flight::review_service()->count_all();
        } else {
            $bookingCount = count((new AccessService($user))->all('bookings'));
            $reviewCount = count((new AccessService($user))->all('reviews'));
        }
        $result = ['role' => $user['role'], 'bookings' => $bookingCount, 'reviews' => $reviewCount];
        if ($user['role'] === Roles::ADMIN) {
            $result['users'] = Flight::user_service()->count_all();
            $result['subjects'] = Flight::subject_service()->count_all();
            $result['tutors'] = Flight::tutor_profile_service()->count_all();
        }
        return $result;
    }
}
