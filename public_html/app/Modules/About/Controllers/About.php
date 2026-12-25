<?php

namespace Modules\About\Controllers;

use App\Controllers\BaseController;
use Modules\Template\Controllers\Template;

class About extends BaseController
{
    public function index(): string
    {
        $data['title']       = "About Kukumuki | Business Consulting in Hyderabad";
        $data['description'] = 'Meet Kukumuki Business Consulting and learn how it connects business registration, accounting, GST, tax, financial planning and growth support.';
        $data['page']        = 'about';
        $data['module']      = 'about';
        $data['view_file']   = 'Modules\About\Views\about';

        return Template::layout2($data);
    }

    public function choose()
    {
        return redirect()->to(site_url('about'), 301);
    }

    /** Reviews page: /reviews */
    public function reviews(): string
    {
        $data['title']       = 'Client Reviews | Kukumuki Business Consulting, Hyderabad';
        $data['description'] = 'Read Google reviews of Kukumuki Business Consulting in KPHB, Hyderabad, about GST, income tax, accounting and business consulting support.';
        $data['page']        = 'reviews';
        $data['module']      = 'about';
        $data['view_file']   = 'Modules\About\Views\reviews';
        $data['reviews']     = \Modules\Home\Models\GoogleReviews::all();
        $data['googleUrl']   = \Modules\Home\Models\GoogleReviews::URL;
        $model   = new \Modules\Home\Models\WebsiteReviews();
        $perPage = 10;
        $pages   = max(1, (int) ceil($model->countApproved() / $perPage));
        $current = min($pages, max(1, (int) $this->request->getGet('page')));

        $data['siteReviews']  = $model->page($current, $perPage);
        $data['reviewPage']   = $current;
        $data['reviewPages']  = $pages;

        return \Modules\Template\Controllers\Template::layout2($data);
    }

    /** AJAX endpoint for the "Write a Review" modal */
    /** New maths question for the review form (JSON). */
    public function captcha()
    {
        return $this->response->setJSON(['question' => $this->newCaptcha()]);
    }

    private function newCaptcha(): string
    {
        $a = random_int(2, 9);
        $b = random_int(1, 9);
        session()->set('review_captcha', $a + $b);
        return "What is {$a} + {$b}?";
    }

    public function submitReview()
    {
        $input = [];
        foreach (['name', 'email', 'service', 'review', 'rating', 'company_url', 'captcha'] as $field) {
            $input[$field] = trim((string) $this->request->getPost($field));
        }
        $thanks = ['ok' => true, 'message' => 'Thank you! Your review is now live.'];

        // Filled hidden field means a bot: answer politely, save nothing
        if ($input['company_url'] !== '') {
            return $this->response->setJSON($thanks);
        }

        // Simple maths captcha (answer is kept in the session, one try per question)
        $expected = session()->get('review_captcha');
        session()->remove('review_captcha');
        if ($expected === null || $input['captcha'] === '' || (int) $input['captcha'] !== (int) $expected) {
            return $this->response->setJSON(['ok' => false, 'message' => 'Please check the highlighted fields.', 'errors' => ['captcha' => 'Wrong answer. Please try the new question.'], 'captcha' => $this->newCaptcha()]);
        }

        $rules = [
            'rating'  => ['rules' => 'required|in_list[1,2,3,4,5]', 'errors' => ['required' => 'Please choose a star rating.']],
            'name'    => ['label' => 'Name', 'rules' => 'required|min_length[2]|max_length[100]'],
            'email'   => ['label' => 'Email', 'rules' => 'required|valid_email|max_length[100]'],
            'service' => ['label' => 'Service', 'rules' => 'permit_empty|max_length[100]'],
            'review'  => ['label' => 'Review', 'rules' => 'required|min_length[10]|max_length[1000]'],
        ];
        if (!$this->validateData($input, $rules)) {
            return $this->response->setJSON(['ok' => false, 'message' => 'Please check the highlighted fields.', 'errors' => $this->validator->getErrors()]);
        }

        $reviews = new \Modules\Home\Models\WebsiteReviews();
        if ($reviews->exists($input['email'], $input['review'])) {
            return $this->response->setJSON($thanks);
        }

        // At most 3 reviews an hour from one address
        if (!service('throttler')->check('review_' . md5($this->request->getIPAddress()), 3, HOUR)) {
            return $this->response->setJSON(['ok' => false, 'message' => 'Too many submissions. Please try again later.']);
        }

        if (!$reviews->add($input)) {
            return $this->response->setJSON(['ok' => false, 'message' => 'Your review could not be saved. Please try again.']);
        }

        return $this->response->setJSON($thanks);
    }

    /** /what-we-do */
    public function whatWeDo(): string
    {
        $data['title']       = 'What We Do | Business Consulting Work | Kukumuki';
        $data['description'] = 'See what Kukumuki does: business setup, GST and income tax filings, accounting, payroll, planning, funding and CFO support from Hyderabad.';
        $data['page']        = 'what-we-do';
        $data['module']      = 'about';
        $data['view_file']   = 'Modules\About\Views\what_we_do';

        return Template::layout2($data);
    }

    /** /how-we-work */
    public function howWeWork(): string
    {
        $data['title']       = 'How We Work | Our Consulting Process | Kukumuki';
        $data['description'] = 'The five steps of working with Kukumuki: first conversation, record check, written scope, work and approval, then handover and follow-up.';
        $data['page']        = 'how-we-work';
        $data['module']      = 'about';
        $data['view_file']   = 'Modules\About\Views\how_we_work';

        return Template::layout2($data);
    }

    /** /why-us */
    public function whyUs(): string
    {
        $data['title']       = 'Why Choose Kukumuki | Business Consultants, Hyderabad';
        $data['description'] = 'Practical reasons to work with Kukumuki: written scope, separate government fees, visible pending items, clear limits and an office in KPHB.';
        $data['page']        = 'why-us';
        $data['module']      = 'about';
        $data['view_file']   = 'Modules\About\Views\why_us';

        return Template::layout2($data);
    }

    public function faqs(): string
    {
        $data['title']       = 'Business Consulting FAQs | Kukumuki Hyderabad';
        $data['description'] = 'Answers to common questions about business consulting, GST and tax support, registration, accounting and consultation requests.';
        $data['page']        = 'faqs';
        $data['module']      = 'about';
        $data['view_file']   = 'Modules\About\Views\faqs';

        return Template::layout2($data);
    }

    public function testimonials()
    {
        return redirect()->to(site_url('about'), 301);
    }

    public function privacy(): string
    {
        $data['title']       = "Privacy Policy | " . $this->comp['company3'];
        $data['description'] = 'Read how Kukumuki Business Consulting handles information submitted through its website contact form.';
        $data['page']        = 'privacy';
        $data['module']      = 'about';
        $data['view_file']   = 'Modules\About\Views\privacy';

        return Template::layout2($data);
    }

    public function terms(): string
    {
        $data['title']       = "Terms & Conditions | " . $this->comp['company3'];
        $data['description'] = 'Review the general terms for using the Kukumuki Business Consulting website and requesting professional services.';
        $data['page']        = 'terms';
        $data['module']      = 'about';
        $data['view_file']   = 'Modules\About\Views\terms';

        return Template::layout2($data);
    }
}
