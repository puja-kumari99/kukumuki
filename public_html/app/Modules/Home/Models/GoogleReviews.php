<?php

namespace Modules\Home\Models;

/**
 * Google reviews shown on the home page, city pages and /reviews.
 * Copy new reviews exactly as they appear on Google. The relative dates are fixed text.
 */
class GoogleReviews
{
    public const URL = 'https://maps.app.goo.gl/eDvb2HUAQS6eh1Tw5';

    public static function all(): array
    {
        return [
            ['name' => 'Prasad Golla', 'initial' => 'P', 'initialClass' => 'pink', 'count' => '1 review', 'date' => 'a month ago', 'text' => 'It was fantastic experience taking with KUKUMUKI team who agreed to meet me with very short notice and listened to all my requirements offered to help me immediately feels like one stop solution for all tax matters I highly recommend his services'],
            ['name' => 'Naresh Nari', 'initial' => 'N', 'initialClass' => 'blue', 'count' => '2 reviews', 'date' => 'a month ago', 'text' => 'The team was responsive and knowledgeable regarding my income tax scrutiny. They took the time to explain every detail and addressed all my concerns promptly. I felt reassured knowing I had a dedicated team working on my behalf. Thank you KUKUMUKI team'],
            ['name' => 'Saikumar Yadav', 'initial' => 'S', 'initialClass' => 'photo', 'count' => '3 reviews', 'date' => '2 months ago', 'text' => 'The team at Kukumuki Business Consulting listened to the requirements first and then discussed the next steps clearly. The suggestions were practical and gave me a better idea of how to approach my business planning. I would be comfortable recommending them for business consulting and strategy discussions.'],
            ['name' => 'Monoori Gopii', 'initial' => 'M', 'initialClass' => 'photo', 'count' => '2 reviews', 'date' => '2 months ago', 'text' => 'I had a positive consultation with Kukumuki Business Consulting quite practical and easy to follow. The consultation was professional, but the communication still felt simple and comfortable. Good experience overall and I came away with better clarity.'],
            ['name' => 'santhosh shivaji', 'initial' => 'S', 'initialClass' => 'violet', 'count' => '7 reviews', 'date' => 'a month ago', 'text' => 'Kukumuki Business Consulting Pvt. Ltd. provided helpful support with our accounting and tax requirements. We appreciated their professional approach, clear communication and willingness to explain the process. Overall, a good experience with their CA and tax consulting services.'],
            ['name' => 'Sai Chaitanya Yerukalapudi', 'initial' => 'S', 'initialClass' => 'photo', 'count' => 'Local Guide · 22 reviews · 3 photos', 'date' => '2 months ago', 'text' => 'Had a positive experience with their accounting, GST and tax consulting services. They were professional, responsive and helpful in explaining the requirements. Would recommend them for genuine business accounting and tax-related needs.'],
            ['name' => 'sumanth reddy', 'initial' => 'S', 'initialClass' => 'photo', 'count' => '5 reviews', 'date' => '2 months ago', 'text' => 'We approached them for business accounting and GST compliance. The team explained the requirements properly and helped us understand the process. Good experience overall.'],
            ['name' => 'Chandan P K', 'initial' => 'C', 'initialClass' => 'photo', 'count' => '4 reviews', 'date' => '2 months ago', 'text' => 'I had a good experience discussing my business plans with Kukumuki Business Consulting. The guidance helped me look at my business goals more clearly and think about the next steps. I would be comfortable recommending them for business consulting and strategy discussions.'],
            ['name' => 'nareedla sainath', 'initial' => 'N', 'initialClass' => 'photo', 'count' => '2 reviews', 'date' => '2 months ago', 'text' => 'The team at Kukumuki Business Consulting listened to the requirements first and then discussed the next steps clearly. The points and planning were explained in a straightforward way without making things complicated. Good, practical guidance with a professional approach.'],
            ['name' => 'Sujatha Muddam', 'initial' => 'S', 'initialClass' => 'photo', 'count' => '1 review', 'date' => 'Edited 2 months ago', 'text' => 'We approached Kukumuki Business Consulting Pvt. Ltd. for our business accounting requirements. The team was helpful and explained everything properly. Overall, a good experience.'],
        ];
    }
}
