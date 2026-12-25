<div class="ci-wrap">
    <div class="ci-head">
        <div>
            <h1 class="ci-title"><i class="fa fa-phone"></i> Contact Information</h1>
            <p class="ci-sub">Used across the website. Switch off anything you don't want visitors to see.</p>
        </div>
        <button type="button" class="ci-save" ng-click="save()" ng-disabled="saving || !f"><i class="fa fa-save"></i> {{saving ? 'Saving...' : 'Save'}}</button>
    </div>

    <div class="ci-loading" ng-if="!f"><i class="fa fa-circle-o-notch fa-spin"></i> Loading...</div>

    <form ng-if="f" ng-submit="save()" autocomplete="off" class="ci-card">
        <div class="ci-sec">
            <h2><i class="fa fa-phone"></i> Call &amp; Message</h2>
            <div class="ci-grid">
            <div class="ci-item">
                <div class="ci-lab"><label><i class="fa fa-phone"></i> Phone</label>
                    <label class="ci-switch"><input type="checkbox" ng-model="f.show_phone"><span class="ci-slider"></span><b>{{f.show_phone ? 'Shown' : 'Hidden'}}</b></label></div>
                <input type="text" ng-model="f.phone" placeholder="+91 98765 43210">
            </div>
            <div class="ci-item">
                <div class="ci-lab"><label><i class="fa fa-whatsapp"></i> WhatsApp <small>(with country code)</small></label>
                    <label class="ci-switch"><input type="checkbox" ng-model="f.show_whatsapp"><span class="ci-slider"></span><b>{{f.show_whatsapp ? 'Shown' : 'Hidden'}}</b></label></div>
                <input type="text" ng-model="f.whatsapp" placeholder="919876543210">
            </div>
            <div class="ci-item">
                <div class="ci-lab"><label><i class="fa fa-envelope"></i> Email</label>
                    <label class="ci-switch"><input type="checkbox" ng-model="f.show_mail"><span class="ci-slider"></span><b>{{f.show_mail ? 'Shown' : 'Hidden'}}</b></label></div>
                <input type="text" ng-model="f.mail" placeholder="info@yourdomain.com">
            </div>
            </div>
        </div>

        <div class="ci-sec">
            <h2><i class="fa fa-map-marker"></i> Office Address</h2>
            <div class="ci-grid">
            <div class="ci-item ci-span2">
                <div class="ci-lab"><label>Full Address</label>
                    <label class="ci-switch"><input type="checkbox" ng-model="f.show_address"><span class="ci-slider"></span><b>{{f.show_address ? 'Shown' : 'Hidden'}}</b></label></div>
                <input type="text" ng-model="f.address" placeholder="Full office address">
            </div>
            <div class="ci-item">
                <div class="ci-lab"><label>Postal Code</label></div>
                <input type="text" ng-model="f.postalCode" placeholder="">
            </div>
            </div>
        </div>

        <div class="ci-sec">
            <h2><i class="fa fa-share-alt"></i> Social Media</h2>
            <div class="ci-grid">
            <div class="ci-item" ng-repeat="s in socials">
                <div class="ci-lab"><label><i class="fa {{s.i}}"></i> {{s.n}}</label>
                    <label class="ci-switch"><input type="checkbox" ng-model="f['show_' + s.k]"><span class="ci-slider"></span><b>{{f['show_' + s.k] ? 'Shown' : 'Hidden'}}</b></label></div>
                <input type="text" ng-model="f[s.k]" placeholder="https://">
            </div>
            </div>
        </div>

        <div class="ci-foot">
            <button type="submit" class="ci-save" ng-disabled="saving"><i class="fa fa-save"></i> {{saving ? 'Saving...' : 'Save Changes'}}</button>
        </div>
    </form>
</div>

<style>
.ci-wrap { font-family: 'Outfit','Segoe UI',sans-serif; color: #1e293b; padding: 0 4px 8px; max-width: 1100px; }
.ci-wrap * { box-sizing: border-box; }
.ci-head { display: flex; align-items: center; justify-content: space-between; gap: 8px; margin-bottom: 6px; }
.ci-title { margin: 0; font-size: 15px; font-weight: 800; color: #0f172a; line-height: 1.2; }
.ci-title .fa { color: #4f46e5; margin-right: 4px; }
.ci-sub { margin: 0; font-size: 10.5px; color: #64748b; }
.ci-save { border: 0; border-radius: 7px; padding: 6px 14px; font-weight: 700; font-size: 12px; color: #fff; cursor: pointer; white-space: nowrap; background: linear-gradient(135deg,#4f46e5,#3b82f6); }
.ci-save[disabled] { opacity: .6; cursor: wait; }
.ci-loading { padding: 20px; text-align: center; color: #64748b; }
.ci-card { background: rgba(255,255,255,.92); border: 1px solid #e8edf5; border-radius: 10px; padding: 8px 10px 2px; }

.ci-sec { margin-bottom: 6px; padding-bottom: 6px; border-bottom: 1px dashed #e2e8f0; }
.ci-sec:last-of-type { border-bottom: 0; margin-bottom: 0; }
.ci-sec h2 { margin: 0 0 4px; font-size: 10.5px; font-weight: 800; color: #0f3d5e; text-transform: uppercase; letter-spacing: .5px; }
.ci-sec h2 .fa { color: #4f46e5; margin-right: 4px; }

/* three columns on desktop, two on tablet, one on phones */
.ci-grid { display: grid; grid-template-columns: repeat(3, minmax(0,1fr)); gap: 5px 10px; }
.ci-span2 { grid-column: span 2; }
.ci-item { min-width: 0; }
.ci-lab { display: flex; align-items: center; justify-content: space-between; gap: 6px; margin-bottom: 1px; min-height: 18px; }
.ci-lab > label:first-child { margin: 0; font-size: 11px; font-weight: 700; color: #475569; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
.ci-lab > label:first-child .fa { width: 13px; color: #4f46e5; text-align: center; }
.ci-lab small { font-weight: 500; color: #94a3b8; font-size: 9.5px; }
.ci-item input { width: 100%; height: 28px; border: 1px solid #dbe3ef; border-radius: 6px; padding: 0 8px; font-size: 12px; background: #fff; outline: none; }
.ci-item input:focus { border-color: #6366f1; box-shadow: 0 0 0 2px rgba(99,102,241,.15); }

.ci-switch { display: flex; align-items: center; gap: 4px; margin: 0; cursor: pointer; user-select: none; flex: 0 0 auto; }
.ci-switch b { font-size: 10px; color: #475569; font-weight: 700; min-width: 34px; }
.ci-switch input { display: none; }
.ci-slider { position: relative; width: 24px; height: 14px; border-radius: 14px; background: #cbd5e1; transition: .2s; flex: 0 0 auto; }
.ci-slider:after { content: ''; position: absolute; top: 2px; left: 2px; width: 10px; height: 10px; border-radius: 50%; background: #fff; transition: .2s; box-shadow: 0 1px 2px rgba(0,0,0,.3); }
.ci-switch input:checked + .ci-slider { background: #10b981; }
.ci-switch input:checked + .ci-slider:after { left: 12px; }

.ci-foot { display: none; }
@media (max-width: 1000px) { .ci-grid { grid-template-columns: repeat(2, minmax(0,1fr)); } .ci-span2 { grid-column: 1 / -1; } }
@media (max-width: 640px) {
    .ci-grid { grid-template-columns: 1fr; gap: 7px; }
    .ci-item input { height: 38px; font-size: 14px; }
    .ci-lab > label:first-child { font-size: 12px; }
    .ci-head .ci-save { display: none; }
    .ci-foot { display: block; margin: 8px 0 6px; }
    .ci-foot .ci-save { width: 100%; padding: 11px; font-size: 13px; }
}
</style>
