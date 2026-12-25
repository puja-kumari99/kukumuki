<!-- Situation to service (used on the home page and city pages) -->
<section class="section section--soft section--table">
    <div class="container long-copy home-copy">
        <p class="eyebrow"><span class="eyebrow__line"></span> Find your starting point</p>
        <h2>Which service does <em>your business need?</em></h2>
        <p>Look for the situation closest to yours. The last column shows what to keep handy for the first discussion.</p>

        <div class="copy-table">
            <table>
                <thead>
                    <tr>
                        <th scope="col">Your situation</th>
                        <th scope="col">Where to start</th>
                        <th scope="col">Keep handy</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>You're starting a new firm and haven't picked a structure</td>
                        <td><a href="<?= site_url('services/business-registration') ?>">Company registration in <?= esc($anchorCity ?? 'India') ?></a></td>
                        <td>Business activity, owner details, office address</td>
                    </tr>
                    <tr>
                        <td>A customer is asking for your GSTIN, or returns are pending</td>
                        <td><a href="<?= site_url('services/gst-registration') ?>">GST registration and return filing</a></td>
                        <td>Sales and purchase records, earlier returns</td>
                    </tr>
                    <tr>
                        <td>You've received an income tax notice or your return is due</td>
                        <td><a href="<?= site_url('services/income-tax-itr') ?>">Income tax and ITR support</a></td>
                        <td>The notice, previous returns, bank statements</td>
                    </tr>
                    <tr>
                        <td>Your books are months behind</td>
                        <td><a href="<?= site_url('services/accounting-bookkeeping') ?>">Accounting and bookkeeping</a></td>
                        <td>Bank statements, invoices, current software file</td>
                    </tr>
                    <tr>
                        <td>You need a term loan, working capital or investor money</td>
                        <td><a href="<?= site_url('services/project-finance') ?>">Funding and project finance</a></td>
                        <td>Amount needed, its purpose, past financials</td>
                    </tr>
                    <tr>
                        <td>Salaries take too long to calculate every month</td>
                        <td><a href="<?= site_url('services/payroll') ?>">Payroll management</a></td>
                        <td>Employee list, salary structure, attendance</td>
                    </tr>
                    <tr>
                        <td>Sales are coming in but cash is always short</td>
                        <td><a href="<?= site_url('services/cfo-services') ?>">Virtual CFO services</a></td>
                        <td>Receivables, payables, monthly expenses</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <p>More than one row may fit. That's common. We'd first pick the matter with the nearest deadline and then list what depends on it.</p>
    </div>
</section>
