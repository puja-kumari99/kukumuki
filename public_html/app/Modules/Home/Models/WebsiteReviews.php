<?php

namespace Modules\Home\Models;

/**
 * Reviews submitted through this website (the "reviews" table, managed in admin).
 * A new review is visible straight away; it can be hidden from the admin panel.
 *
 * Only rows with r_type = 'Website' are shown, so older rows in the table that
 * did not come from this form never appear on the public site.
 */
class WebsiteReviews
{
    private const TYPE = 'Website';

    public function approved(int $limit = 30): array
    {
        return db_connect()->table('reviews')
            ->select('name, r_title, r_desc, stars, posted_date, admin_reply')
            ->where(['status' => 1, 'r_type' => self::TYPE])
            ->orderBy('r_id', 'DESC')
            ->limit($limit)
            ->get()
            ->getResultArray();
    }

    public function countApproved(): int
    {
        return db_connect()->table('reviews')->where(['status' => 1, 'r_type' => self::TYPE])->countAllResults();
    }

    public function page(int $page, int $perPage = 10): array
    {
        return db_connect()->table('reviews')
            ->select('name, r_title, r_desc, stars, posted_date, admin_reply')
            ->where(['status' => 1, 'r_type' => self::TYPE])
            ->orderBy('r_id', 'DESC')
            ->limit($perPage, (max(1, $page) - 1) * $perPage)
            ->get()
            ->getResultArray();
    }

    public function exists(string $email, string $text): bool
    {
        return db_connect()->table('reviews')
            ->where(['email' => $email, 'r_desc' => $text, 'r_type' => self::TYPE])
            ->countAllResults() > 0;
    }

    public function add(array $review): bool
    {
        return (bool) db_connect()->table('reviews')->insert([
            'b_id'        => 0,
            'name'        => $review['name'],
            'email'       => $review['email'],
            'r_title'     => $review['service'],
            'r_desc'      => $review['review'],
            'r_img'       => '',
            'stars'       => (int) $review['rating'],
            'views'       => 0,
            'status'      => 1, // shown straight away; hide it from the admin panel if needed
            'r_type'      => self::TYPE,
            'posted_date' => date('Y-m-d H:i:s'),
        ]);
    }
}
