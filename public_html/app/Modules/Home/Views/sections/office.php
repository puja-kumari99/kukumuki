<!-- Office and local information (used on the home page and city pages) -->
<section class="section section--soft section--office">
    <div class="container office-grid">
        <div class="long-copy home-copy">
            <p class="eyebrow"><span class="eyebrow__line"></span> Visit us</p>
            <h2>Our office in <em>KPHB, Hyderabad.</em></h2>
            <?php if (!empty($comp['address'])): ?><p><strong>Address:</strong> <?= esc($comp['address']) ?></p><?php endif; ?>
            <p><strong>Phone:</strong> <a href="tel:<?= esc(site_contact('tel'), 'attr') ?>"><?= esc(site_contact('phone')) ?></a> &middot; <a href="<?= esc(site_contact('wa_url'), 'attr') ?>" target="_blank" rel="noopener noreferrer">WhatsApp</a></p>
            <p>The office is beside GHMC NTR Park. If your business is in KPHB, Kukatpally or around JNTU, you can sit with us and go through files in person. That helps when records are spread across paper bills, bank statements and old software. Call before you come, so that the right person is available.</p>
            <p>Can't visit? A lot of review, planning and document work can be done remotely for businesses elsewhere in Hyderabad, Telangana and other parts of India. We'd agree on how files are shared, who approves entries and how pending items are reported. Some work may still need you or a qualified professional to be present.</p>
        </div>

        <div class="office-map">
            <iframe
                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3805.27208922102!2d78.39306317493718!3d17.494520283411234!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3bcb91253ce50d73%3A0x34f97cd8e3cbeb4a!2sKukumuki%20Business%20Consulting%20Pvt.%20Ltd.%20%7C%20LLP%20Registration%2C%20Pvt%20Ltd%20Company%20Registration!5e0!3m2!1sen!2sin!4v1795865151880!5m2!1sen!2sin"
                width="600"
                height="450"
                allowfullscreen=""
                loading="lazy"
                referrerpolicy="strict-origin-when-cross-origin"
                title="Kukumuki Business Consulting office location in KPHB, Hyderabad">
            </iframe>
        </div>
    </div>
</section>
