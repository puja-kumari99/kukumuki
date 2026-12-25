<?php

namespace Modules\Blog\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\Exceptions\PageNotFoundException;
use Modules\Template\Controllers\Template;

/**
 * Public blog: articles written in admin > Blog (table `blog`).
 */
class Blog extends BaseController
{
    private const PER_PAGE = 6;

    public function index(): string
    {
        $db      = db_connect();
        $total   = $db->table('blog')->countAllResults();
        $page    = max(1, (int) $this->request->getGet('page'));
        $pages   = max(1, (int) ceil($total / self::PER_PAGE));
        $page    = min($page, $pages);
        $offset  = ($page - 1) * self::PER_PAGE;

        $data['title']        = 'Business Blog | Kukumuki Business Consulting' . ($page > 1 ? ' - Page ' . $page : '');
        $data['description']  = 'Articles on business registration, GST, accounting and financial planning from Kukumuki Business Consulting.';
        $data['page']         = 'blog';
        $data['module']       = 'blog';
        $data['blogs']        = $db->table('blog')->orderBy('b_id', 'DESC')->limit(self::PER_PAGE, $offset)->get()->getResult();
        $data['total']        = $total;
        $data['recent_posts'] = [];
        $data['per_page']     = self::PER_PAGE;
        $data['offset']       = $offset;
        $data['view_file']    = 'Modules\Blog\Views\blog';

        return Template::layout2($data);
    }

    public function read(string $slug = ''): string
    {
        $db   = db_connect();
        $post = $db->table('blog')->where('slug', $slug)->get()->getRow();
        if (!$post && ctype_digit($slug)) {
            $post = $db->table('blog')->where('b_id', (int) $slug)->get()->getRow();
        }
        if (!$post) {
            throw PageNotFoundException::forPageNotFound();
        }

        $db->table('blog')->where('b_id', $post->b_id)->set('views', 'views + 1', false)->update();

        $data['title']        = ($post->meta_title !== null && $post->meta_title !== '' ? $post->meta_title : $post->title) . ' | Kukumuki';
        $data['description']  = $post->meta_desc !== null && $post->meta_desc !== ''
            ? $post->meta_desc
            : mb_substr(trim(preg_replace('/\s+/', ' ', strip_tags(preg_replace('#<(script|style)\b.*?</\1>#is', '', (string) $post->description)))), 0, 155);
        $data['page']         = 'blog';
        $data['module']       = 'blog';
        $data['query']        = [$post];
        $data['recent_posts'] = $db->table('blog')->where('b_id !=', $post->b_id)->orderBy('b_id', 'DESC')->limit(4)->get()->getResult();
        $data['view_file']    = 'Modules\Blog\Views\view';

        return Template::layout2($data);
    }
}
