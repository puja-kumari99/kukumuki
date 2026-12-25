<?php
$modalServices = (new \Modules\Services\Models\ServiceModel())->getAll();
?>
<div class="modal fade quote-modal" id="qteModal" tabindex="-1" aria-labelledby="qteModalTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="quote-modal__head">
                <p class="quote-modal__eyebrow">Kukumuki · Hyderabad</p>
                <h2 id="qteModalTitle">Book a Conversation</h2>
                <p>Tell us your requirement, we’ll get in touch shortly.</p>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body">
                <form id="quotemodal" class="ajax-form quote-form" data-url="<?= site_url('contacts/booking') ?>" data-result="resultquotemodal" onsubmit="return false;" novalidate>
                    <input type="hidden" name="source" value="Get a Quote Popup">
                    <div class="quote-modal__grid">
                        <div class="quote-field">
                            <i class="bi bi-person" aria-hidden="true"></i>
                            <input type="text" id="qm-name" name="name" placeholder=" " autocomplete="name" required>
                            <label for="qm-name">Your Name</label>
                        </div>
                        <div class="quote-field">
                            <i class="bi bi-telephone" aria-hidden="true"></i>
                            <input type="tel" id="qm-phone" name="phone" placeholder=" " inputmode="numeric" maxlength="10" autocomplete="tel-national" required>
                            <label for="qm-phone">Mobile Number</label>
                        </div>
                        <div class="quote-field">
                            <i class="bi bi-envelope" aria-hidden="true"></i>
                            <input type="email" id="qm-email" name="email" placeholder=" " autocomplete="email">
                            <label for="qm-email">Email (optional)</label>
                        </div>
                        <div class="quote-field quote-field--select">
                            <i class="bi bi-building" aria-hidden="true"></i>
                            <select id="qm-service" name="service">
                                <option value=""></option>
                                <?php foreach ($modalServices as $item): ?>
                                    <option value="<?= esc($item['title'], 'attr') ?>"><?= esc($item['title']) ?></option>
                                <?php endforeach; ?>
                                <option value="Other">Other</option>
                            </select>
                            <label for="qm-service">Service Required</label>
                        </div>
                        <div class="quote-field quote-field--full">
                            <i class="bi bi-chat-left-text" aria-hidden="true"></i>
                            <textarea id="qm-message" name="message" rows="3" placeholder=" "></textarea>
                            <label for="qm-message">Your requirement (optional)</label>
                        </div>
                    </div>

                    <button type="submit" class="quote-form__submit">Request Callback <i class="bi bi-arrow-right" aria-hidden="true"></i></button>
                    <div id="resultquotemodal" aria-live="polite"></div>
                    <p class="quote-modal__note">Please don’t include passwords, OTPs or bank login details.</p>
                </form>
            </div>
        </div>
    </div>
</div>
