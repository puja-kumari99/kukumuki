<?php

namespace Modules\Services\Models;

use CodeIgniter\Model;

class ServiceModel extends Model
{
    protected array $services = [
        [
            'slug'     => 'business-registration',
            'title'    => 'Business Registration & Incorporation',
            'icon'     => 'bi-building-add',
            'desc'     => 'Choose an appropriate business structure and organise registration, incorporation, documentation and initial compliance steps around the way you plan to operate.',
            'features' => [
                'Private Limited Company, LLP, OPC and partnership structures',
                'Sole proprietorship and Section 8 company support',
                'Society registration guidance',
                'Branch, project, liaison office and subsidiary coordination',
                'Ownership, activity and location review',
                'Initial tax, accounting and compliance planning',
            ],
        ],
        [
            'slug'     => 'gst-registration',
            'title'    => 'GST Registration & Compliance',
            'icon'     => 'bi-receipt-cutoff',
            'desc'     => 'Support with GST registration and amendments, recurring returns, reconciliations, notices and transaction-level records.',
            'features' => [
                'GST registration and amendments',
                'Returns, filing and book-to-return reconciliation',
                'Notice and departmental communication support',
                'Input tax credit and e-way bill workflows',
                'Classification and reverse-charge advisory',
                'Audit, query and eligible refund coordination',
            ],
        ],
        [
            'slug'     => 'income-tax-itr',
            'title'    => 'Income Tax & ITR',
            'icon'     => 'bi-file-earmark-text',
            'desc'     => 'Organise income-tax information, prepare applicable returns and connect tax compliance with accounting records and the wider financial position.',
            'features' => [
                'Income-tax return preparation and filing support',
                'Tax computations and compliance review',
                'Document organisation for income-tax notices',
                'Appeal and proceeding coordination',
                'Tax records and supporting documentation',
                'Tax planning connected to business finances',
            ],
        ],
        [
            'slug'     => 'accounting-bookkeeping',
            'title'    => 'Accounting & Bookkeeping',
            'icon'     => 'bi-journal-bookmark',
            'desc'     => 'Keep books, ledgers and reconciliations organised so business owners can work from a clearer view of cash flow and performance.',
            'features' => [
                'Support for Zoho Books, Tally, QuickBooks and Xero',
                'Transaction recording and ledger organisation',
                'Bank and account reconciliations',
                'Receivables and payables visibility',
                'Management reporting inputs',
                'Accounting workflows aligned to existing systems',
            ],
        ],
        [
            'slug'     => 'financial-planning-business-strategy',
            'title'    => 'Financial Planning & Business Strategy',
            'icon'     => 'bi-graph-up-arrow',
            'desc'     => 'Bring budgets, cash flow, projections and commercial priorities into one practical plan for business decisions and growth.',
            'features' => [
                'Budgets and cash-flow planning',
                'Business plan development',
                'Revenue, cost and profitability projections',
                'Growth and expansion planning',
                'Scenario and decision analysis',
                'Management priorities and next steps',
            ],
        ],
        [
            'slug'     => 'msme-udyam',
            'title'    => 'MSME / Udyam Advisory',
            'icon'     => 'bi-shop',
            'desc'     => 'Help eligible enterprises understand and organise Udyam registration as part of broader business formalisation.',
            'features' => [
                'Udyam registration guidance',
                'Review of enterprise and promoter information',
                'Documentation and submission coordination',
                'Post-registration record organisation',
                'Business formalisation considerations',
                'Finance-readiness coordination',
            ],
        ],
        [
            'slug'     => 'project-finance',
            'title'    => 'Funding & Project Finance',
            'icon'     => 'bi-cash-coin',
            'desc'     => 'Structure project assumptions, financial information and supporting documents to make funding discussions clearer and better prepared.',
            'features' => [
                'Funding requirement and purpose assessment',
                'Project feasibility inputs',
                'Financial projections and cash-flow planning',
                'Lender and investor documentation',
                'Due diligence readiness',
                'Funding strategy linked to business plans',
            ],
        ],
        [
            'slug'     => 'payroll',
            'title'    => 'Payroll Management',
            'icon'     => 'bi-people',
            'desc'     => 'Build a consistent payroll workflow for employee information, monthly inputs, review controls and reporting.',
            'features' => [
                'Recurring payroll processing workflow',
                'Employee records and payroll master data',
                'Salary, deduction and adjustment inputs',
                'Review checkpoints and payroll controls',
                'Coordination of applicable compliance information',
                'Payroll reporting connected to accounting',
            ],
        ],
        [
            'slug'     => 'cfo-services',
            'title'    => 'CFO Services (Virtual / On-Site)',
            'icon'     => 'bi-bar-chart-line',
            'desc'     => 'Senior-level financial planning and oversight for businesses that need clearer reporting, cash-flow visibility and decision support.',
            'features' => [
                'Financial strategy and business structuring',
                'Investor, board and management reporting',
                'Profitability and cost analysis',
                'Cash-flow and working-capital reviews',
                'Coordination of finance-compliance oversight',
                'Funding, M&A and due diligence support',
            ],
        ],
    ];

    public function getAll(): array
    {
        return $this->services;
    }

    public function getBySlug(string $slug): ?array
    {
        foreach ($this->services as $service) {
            if ($service['slug'] === $slug) {
                return $service;
            }
        }
        return null;
    }
}
