<?php

namespace Modules\Services\Models;

/**
 * Page content for each service: overview, who needs it, documents, steps, fees and FAQs.
 * The basic details (title, icon, short description, features) stay in ServiceModel.
 */
class ServiceContent
{
    /** Groups used on the services page */
    public static function categories(): array
    {
        return [
            'start'   => ['title' => 'Start a business', 'icon' => 'bi-rocket-takeoff', 'text' => 'Choose a structure, register it and set up the first records.', 'slugs' => ['business-registration', 'msme-udyam']],
            'tax'     => ['title' => 'Tax and compliance', 'icon' => 'bi-receipt-cutoff', 'text' => 'GST and income tax registrations, returns and notices.', 'slugs' => ['gst-registration', 'income-tax-itr']],
            'books'   => ['title' => 'Accounts and payroll', 'icon' => 'bi-journal-bookmark', 'text' => 'Monthly books, reconciliations and salary processing.', 'slugs' => ['accounting-bookkeeping', 'payroll']],
            'finance' => ['title' => 'Finance and funding', 'icon' => 'bi-graph-up-arrow', 'text' => 'Planning, project reports and senior finance review.', 'slugs' => ['financial-planning-business-strategy', 'project-finance', 'cfo-services']],
        ];
    }

    public static function get(string $slug): array
    {
        return self::all()[$slug] ?? [];
    }

    private static function all(): array
    {
        return [
            'business-registration' => [
                'overview' => [
                    'Registering a business gives it a legal form. That form decides who owns it, who is liable for its debts, how it is taxed and what has to be filed every year.',
                    'Companies and LLPs are registered on the Ministry of Corporate Affairs (MCA) portal. Partnership firms are registered with the state Registrar of Firms. A proprietorship has no single registration of its own and is usually identified through registrations such as GST or Udyam.',
                ],
                'who' => ['Founders starting a new venture', 'Proprietors who want to move to an LLP or company', 'Partners who want ownership and duties in writing', 'Companies planning a branch or subsidiary'],
                'documents' => [
                    'Owners, partners or directors' => 'PAN, Aadhaar or other identity proof, address proof, photograph, mobile number and email',
                    'Registered office' => 'Recent utility bill, rent agreement or ownership proof, no-objection letter from the owner',
                    'Business details' => 'Two or three proposed names, main activity, capital or contribution, ownership share',
                    'Companies and LLPs' => 'Digital signature certificates for the people who sign the forms',
                ],
                'steps' => [
                    'Choose the structure' => 'We compare ownership, liability, tax and yearly filings for your case.',
                    'Collect documents' => 'You share identity, address and office papers. Digital signatures are arranged where needed.',
                    'Reserve the name and file' => 'The name and incorporation forms are filed with the relevant authority.',
                    'Set up after approval' => 'We list the next items: bank account, tax registrations, books and due dates.',
                ],
                'fees' => 'The fee depends on the structure, the number of owners or directors, the capital and the state. Government fees, stamp duty and digital signature charges are separate items.',
                'faqs' => [
                    'Which structure should I choose?' => 'It depends on the number of owners, the risk involved, funding plans and how much yearly compliance you can manage. We compare the options before anything is filed.',
                    'Is the registered office allowed to be a home address?' => 'A residential address is commonly used, with address proof and the owner’s no-objection letter. Some activities need other local permissions.',
                    'How long does registration take?' => 'It depends on name approval, document accuracy and processing at the authority. We tell you what is pending at each stage.',
                    'What happens after incorporation?' => 'A company or LLP has yearly filings even when there is little activity. Books, bank account and tax registrations should be planned early.',
                ],
            ],
            'gst-registration' => [
                'overview' => [
                    'GST registration is required once turnover crosses the limit that applies to your business and state, and in some cases regardless of turnover, such as certain inter-state or e-commerce supplies.',
                    'After registration come regular returns, mainly GSTR-1 for sales and GSTR-3B for tax payment, with an annual return where applicable. The figures should agree with your books and with the input tax credit shown on the GST portal.',
                ],
                'who' => ['Businesses crossing the registration limit', 'Sellers on e-commerce platforms', 'Firms supplying to other states', 'Registered businesses with pending returns or a notice'],
                'documents' => [
                    'Business and applicant' => 'PAN, Aadhaar of the applicant or authorised signatory, photograph, constitution documents',
                    'Place of business' => 'Utility bill, rent agreement or ownership proof, no-objection letter where needed',
                    'Bank' => 'Cancelled cheque or bank statement',
                    'Return filing' => 'Sales and purchase invoices, credit and debit notes, earlier returns',
                ],
                'steps' => [
                    'Check the requirement' => 'We look at your activity, turnover and place of supply to decide what is needed.',
                    'File the application' => 'The registration or amendment is filed and queries from the department are answered.',
                    'Set the monthly routine' => 'Invoices are shared by an agreed date and matched with purchase data.',
                    'File and reconcile' => 'You approve the figures, returns are filed and mismatches are listed for follow-up.',
                ],
                'fees' => 'The fee depends on whether you need a new registration, return filing, reconciliation or a notice reply, along with invoice volume and pending periods. Tax, interest and late fees are paid separately.',
                'faqs' => [
                    'Can I register voluntarily?' => 'Yes. A business below the limit can register by choice, but it must then charge GST and file returns like any other registered person.',
                    'Do I file returns when there are no sales?' => 'Registered persons generally have to file nil returns for periods with no transactions.',
                    'Why does my input tax credit not match?' => 'Common reasons are a supplier filing late, wrong invoice details or purchases missing from your books. A reconciliation shows which one applies.',
                    'I have received a GST notice. What should I send?' => 'Send the complete notice with its reference number and reply date, and the returns for the same period.',
                ],
            ],
            'income-tax-itr' => [
                'overview' => [
                    'An income tax return reports your income, deductions and tax paid for a year. The correct ITR form depends on who you are and the type of income you have.',
                    'Before filing, the figures are checked against Form 26AS and the annual information statement, so that differences are found before the department raises them.',
                ],
                'who' => ['Salaried people with capital gains, rent or other income', 'Proprietors and professionals', 'Firms, LLPs and companies', 'Anyone who has received an income tax notice'],
                'documents' => [
                    'Basic' => 'PAN, Aadhaar, bank statements, earlier returns',
                    'Salary and tax credit' => 'Form 16, TDS certificates, Form 26AS, annual information statement',
                    'Investments and property' => 'Capital gain statements, loan interest certificates, rent details, deduction proofs',
                    'Business income' => 'Profit and loss account, balance sheet, audit report where applicable',
                ],
                'steps' => [
                    'Share records' => 'You send income, investment and tax credit documents.',
                    'Prepare the computation' => 'Income and deductions are worked out and matched with department data.',
                    'Review and approve' => 'You check the tax payable or refund before submission.',
                    'File and verify' => 'The return is filed and e-verified, and the acknowledgement is saved.',
                ],
                'fees' => 'The fee depends on the ITR form, number of income sources, capital gain entries, business books and any notice work. Tax and interest are paid separately.',
                'faqs' => [
                    'Is filing needed if tax is already deducted?' => 'It can be. The need to file depends on your income and other conditions, and a return is how a refund of excess tax is claimed.',
                    'Old or new tax regime: which is better?' => 'It depends on your income and the deductions you can claim. We compare both on your figures.',
                    'Can a filed return be corrected?' => 'A revised or updated return may be possible within the time and conditions allowed by law.',
                    'When will my refund arrive?' => 'The department processes refunds, so no consultant can fix the date. We can check the status and any pending action.',
                ],
            ],
            'accounting-bookkeeping' => [
                'overview' => [
                    'Bookkeeping records every sale, purchase, receipt and payment. Accounting turns those entries into ledgers, a profit and loss account and a balance sheet you can act on.',
                    'Current books make GST and income tax work faster, and they are usually the first thing a bank or investor asks to see.',
                ],
                'who' => ['Businesses with months of unentered transactions', 'Owners who cannot see receivables and dues clearly', 'Companies preparing for audit or a loan', 'Teams moving to new accounting software'],
                'documents' => [
                    'Bank and cash' => 'Bank statements, cash records, payment gateway reports',
                    'Sales and purchases' => 'Invoices, bills, credit and debit notes, stock details',
                    'Loans and assets' => 'Loan statements, asset purchase bills',
                    'Opening position' => 'Last year’s balance sheet, trial balance or software backup',
                ],
                'steps' => [
                    'Review current books' => 'We check what is recorded, what is missing and which software is in use.',
                    'Agree the routine' => 'Dates for sharing records and receiving reports are fixed.',
                    'Record and reconcile' => 'Entries are posted and bank, customer and supplier balances are matched.',
                    'Report open items' => 'You receive the reports with differences listed for action.',
                ],
                'fees' => 'The fee depends on monthly transaction volume, the number of bank accounts, backlog months, software and the reports you need.',
                'faqs' => [
                    'Can you clear old pending books?' => 'Yes, backlog work can be planned period by period, starting from the last reliable closing balances.',
                    'Which software do you support?' => 'Zoho Books, Tally, QuickBooks and Xero, where relevant to your setup.',
                    'How often will I get reports?' => 'Monthly is common. The frequency is agreed in the scope.',
                    'Is bookkeeping the same as audit?' => 'No. An audit is an independent examination by a qualified auditor. Bookkeeping prepares the records.',
                ],
            ],
            'financial-planning-business-strategy' => [
                'overview' => [
                    'A financial plan puts your sales, costs, payment timing and investment into numbers you can test before spending money.',
                    'It shows when cash may run short, what a new branch or product needs and which assumption matters most.',
                ],
                'who' => ['Founders preparing a business plan', 'Businesses growing faster than their cash', 'Owners considering a new location or product', 'Management teams setting yearly budgets'],
                'documents' => [
                    'Past performance' => 'Financial statements, current year books, sales reports',
                    'Costs' => 'Salaries, rent, supplier rates, fixed commitments',
                    'Cash timing' => 'Customer and supplier credit terms, loan repayments',
                    'Plans' => 'Expansion ideas, targets, quotations for planned spending',
                ],
                'steps' => [
                    'Set the question' => 'We agree the decision the plan has to support.',
                    'Build assumptions' => 'Sales, cost and timing inputs are written down with their source.',
                    'Model scenarios' => 'Cash flow and profit are compared across likely and difficult cases.',
                    'Review and track' => 'Priorities are listed and actual results are compared with the plan.',
                ],
                'fees' => 'The fee depends on the size of the business, the number of products or locations, the years projected and how often the plan is reviewed.',
                'faqs' => [
                    'Is a plan useful for a small business?' => 'Yes. Even a simple monthly cash-flow sheet shows whether salaries, rent and taxes can be paid on time.',
                    'How far ahead should we project?' => 'One year in monthly detail is a common start. Lenders may ask for several years.',
                    'Do you guarantee the projections?' => 'No. Projections rest on assumptions, which we state clearly so they can be tested.',
                    'Can you update an existing plan?' => 'Yes. We start by comparing it with actual results.',
                ],
            ],
            'msme-udyam' => [
                'overview' => [
                    'Udyam is the government registration for micro, small and medium enterprises. Classification is based on investment in plant, machinery or equipment and on annual turnover.',
                    'Registration on the official Udyam portal carries no government fee. It can support access to certain schemes and protections, subject to the conditions of each one.',
                ],
                'who' => ['Manufacturing and service enterprises within MSME limits', 'Suppliers facing delayed payments', 'Businesses applying for schemes or bank credit', 'Enterprises that need to update old details'],
                'documents' => [
                    'Owner' => 'Aadhaar of the proprietor, managing partner or authorised director, linked mobile number',
                    'Enterprise' => 'PAN, GSTIN where applicable, address, bank details',
                    'Activity' => 'Business activity description and start date',
                    'Size' => 'Investment and turnover details',
                ],
                'steps' => [
                    'Check eligibility' => 'Activity, investment and turnover are compared with the current limits.',
                    'Match records' => 'PAN, GST and bank details are checked for consistency.',
                    'Submit on the portal' => 'The application is completed with OTP verification done by you.',
                    'Save the certificate' => 'The certificate is filed and future updates are noted.',
                ],
                'fees' => 'The government charges nothing for Udyam registration. A professional fee, if any, is for help with checking and submission.',
                'faqs' => [
                    'Does Udyam registration guarantee a loan?' => 'No. The lender decides based on its own assessment.',
                    'Does it replace GST or other licences?' => 'No. Tax registrations and local licences apply separately.',
                    'Can the details be changed later?' => 'Yes. Details can be updated on the portal.',
                    'Should I share my OTP?' => 'Do not send OTPs by message. Enter them yourself during the guided submission.',
                ],
            ],
            'project-finance' => [
                'overview' => [
                    'A funding request needs a clear purpose, a realistic cost estimate and evidence that the money can be repaid or will earn a return.',
                    'We help prepare the project report, projections and supporting file. The bank or investor makes the funding decision.',
                ],
                'who' => ['New projects needing a term loan', 'Businesses seeking working capital', 'Expansion or machinery purchases', 'Founders preparing for investor review'],
                'documents' => [
                    'Promoters' => 'PAN, identity proof, experience, net worth details',
                    'Business' => 'Registration papers, financial statements, returns, bank statements',
                    'Project' => 'Project note, quotations, land or premises papers, approvals held',
                    'Existing debt' => 'Loan sanction letters, repayment statements',
                ],
                'steps' => [
                    'Define the need' => 'Amount, purpose, promoter contribution and timeline are agreed.',
                    'Collect evidence' => 'Quotations, contracts and past financials are gathered.',
                    'Prepare the report' => 'Projections, cash flow and repayment capacity are worked out.',
                    'Support queries' => 'We help answer questions raised during the lender or investor review.',
                ],
                'fees' => 'The fee depends on the project size, the type of funding, the depth of the report and the condition of past records. Bank and third-party charges are separate.',
                'faqs' => [
                    'Can you assure loan approval?' => 'No. Approval rests with the lender.',
                    'What is included in a project report?' => 'Usually the business background, project cost, means of finance, assumptions, projections and repayment capacity.',
                    'Can a new business apply?' => 'It can, but the lender will look closely at promoter experience, contribution and the basis of projections.',
                    'When should we start preparing?' => 'Before the money is urgently needed, so that gaps in records can be corrected.',
                ],
            ],
            'payroll' => [
                'overview' => [
                    'Payroll turns attendance, salary structure and changes during the month into correct pay, deductions and records.',
                    'Depending on the employer and employee, it can involve TDS on salary, provident fund, ESI and professional tax.',
                ],
                'who' => ['Businesses hiring their first employees', 'Teams still running salaries on spreadsheets', 'Employers with deduction or filing gaps', 'Companies that want a second review before payout'],
                'documents' => [
                    'Employer' => 'PAN, TAN, applicable PF, ESI and professional tax registrations',
                    'Employees' => 'Joining details, identity records, bank accounts, tax declarations',
                    'Salary' => 'Salary structure, attendance, leave, incentives and recoveries',
                    'History' => 'Earlier payroll sheets and challans',
                ],
                'steps' => [
                    'Set up master data' => 'Employee records and salary components are organised.',
                    'Collect monthly inputs' => 'Changes are shared by an agreed cut-off date.',
                    'Process and approve' => 'The salary sheet is prepared and approved by you.',
                    'Record and report' => 'Payslips, deduction details and accounting entries are completed.',
                ],
                'fees' => 'The fee depends on the number of employees, salary complexity, applicable deductions and the filings included. Statutory dues are paid separately.',
                'faqs' => [
                    'Do you transfer the salaries?' => 'Payment approval stays with you. The exact handover is set in the scope.',
                    'Can you handle a small team?' => 'Yes. A fixed monthly routine helps even with a few employees.',
                    'Which deductions apply to us?' => 'It depends on headcount, wages, location and registrations. We check this at the start.',
                    'How is employee data shared?' => 'We agree a controlled way to share it. Banking passwords are not needed.',
                ],
            ],
            'cfo-services' => [
                'overview' => [
                    'A virtual CFO gives a business regular senior finance review without a full-time appointment.',
                    'The work covers management reports, profitability, cash flow, working capital, budgets and coordination with your accountants and auditors.',
                ],
                'who' => ['Growing firms with no finance head', 'Businesses with sales but tight cash', 'Companies reporting to investors or a board', 'Owners preparing for funding or acquisition'],
                'documents' => [
                    'Books' => 'Current accounts, trial balance, financial statements',
                    'Cash' => 'Bank statements, receivable and payable ageing, loan schedules',
                    'Compliance' => 'Tax return and filing status, open notices',
                    'Plans' => 'Budgets, targets, investor or lender commitments',
                ],
                'steps' => [
                    'Understand the position' => 'Reports, cash flow and open issues are reviewed.',
                    'Set priorities' => 'We agree what needs attention first and who owns it.',
                    'Run the review cycle' => 'Reports and cash plans are discussed at the agreed frequency.',
                    'Support decisions' => 'Pricing, spending and funding choices are tested against the numbers.',
                ],
                'fees' => 'The fee depends on the time involved, remote or on-site work, reporting frequency and any one-time project.',
                'faqs' => [
                    'How is this different from accounting?' => 'Accounting records what happened. CFO work reads those records and helps decide what to do next.',
                    'Do we need clean books first?' => 'Reliable reports need reliable books. If there are gaps, they are fixed first or alongside.',
                    'Is on-site support available?' => 'Remote and on-site arrangements can both be discussed.',
                    'Does a virtual CFO replace the auditor?' => 'No. The statutory audit stays with an independent auditor.',
                ],
            ],
        ];
    }
}
