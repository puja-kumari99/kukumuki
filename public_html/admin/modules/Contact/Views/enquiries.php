<div class="enq-wrap">

    <!-- Header -->
    <div class="enq-head">
        <div>
            <h1 class="enq-title"><i class="fa fa-inbox"></i> Enquiries</h1>
            <p class="enq-sub">Every form on the website lands here.</p>
        </div>
        <div class="enq-total"><span class="enq-dot"></span> {{ (datadb || []).length }} total</div>
    </div>

    <!-- Form tabs -->
    <div class="enq-tabs">
        <button type="button" class="enq-tab" ng-class="{'on': sourceFilter===''}" ng-click="sourceFilter=''">All <b>{{count('')}}</b></button>
        <button type="button" class="enq-tab" ng-repeat="s in sources" ng-class="{'on': sourceFilter===s}" ng-click="sourceFilter=s">
            <i class="enq-tab-dot" ng-class="sourceClass(s)"></i> {{s}} <b>{{count(s)}}</b>
        </button>
    </div>

    <!-- Toolbar -->
    <div class="enq-toolbar">
        <div class="enq-search">
            <i class="fa fa-search"></i>
            <input type="text" ng-model="search_text" placeholder="Search name, mobile, email, service...">
            <span class="enq-clear" ng-show="search_text" ng-click="search_text=''"><i class="fa fa-times-circle"></i></span>
        </div>
        <select ng-model="statusFilter">
            <option value="">All Statuses</option>
            <option value="converted">Converted</option>
            <option value="not_converted">Pending</option>
        </select>
        <select ng-model="dateFilter">
            <option value="">All Dates</option>
            <option value="today">Today</option>
            <option value="this_month">This Month</option>
            <option value="this_year">This Year</option>
        </select>
    </div>

    <!-- Cards -->
    <div class="enq-grid">
        <div class="enq-card" ng-repeat="y in (filtered = (datadb | filter: enquiryFilter)) | limitTo: limit track by y.id" ng-class="{'is-converted': y.status==='converted'}">
            <div class="enq-card-top">
                <span class="enq-src" ng-class="sourceClass(y.source)" title="{{y.source}}">{{y.source || 'Website'}}</span>
                <span class="enq-state" ng-class="y.status==='converted' ? 'ok' : 'wait'" title="{{y.status==='converted' ? 'Converted' : 'Pending'}}"></span>
            </div>
            <div class="enq-name" title="{{y.name}}">{{y.name}}</div>
            <a class="enq-phone" href="tel:{{y.phone}}"><i class="fa fa-phone"></i> {{y.phone}}</a>
            <div class="enq-service" title="{{y.service}}"><i class="fa fa-briefcase"></i> {{y.service || 'Not specified'}}</div>
            <div class="enq-date"><i class="fa fa-clock-o"></i> {{y.timestamp | formatDateTime}}</div>
            <div class="enq-card-actions">
                <button type="button" class="enq-btn" ng-click="openDetails(y)">Details <i class="fa fa-angle-right"></i></button>
                <button type="button" class="enq-trash" ng-click="deleteEnquiry(y.id)" title="Delete enquiry"><i class="fa fa-trash"></i></button>
            </div>
        </div>
    </div>

    <div class="enq-empty" ng-if="datadb && filtered.length === 0">
        <i class="fa fa-inbox"></i>
        <p>No enquiries found.</p>
    </div>

    <div class="enq-more" ng-if="filtered.length > limit">
        <button type="button" class="enq-more-btn" ng-click="limit = limit + 24">Show more ({{filtered.length - limit}} left)</button>
    </div>

    <!-- Details popup -->
    <div class="enq-overlay" ng-if="sel" ng-click="closeDetails()">
        <div class="enq-modal" ng-click="$event.stopPropagation()">
            <div class="enq-modal-head">
                <div>
                    <span class="enq-src" ng-class="sourceClass(sel.source)">{{sel.source || 'Website'}}</span>
                    <h2>{{sel.name}}</h2>
                    <div class="enq-modal-date"><i class="fa fa-clock-o"></i> {{sel.timestamp | formatDateTime}}</div>
                </div>
                <button type="button" class="enq-x" ng-click="closeDetails()" title="Close"><i class="fa fa-times"></i></button>
            </div>

            <div class="enq-modal-body">
                <div class="enq-actions">
                    <a class="enq-act call" href="tel:{{sel.phone}}"><i class="fa fa-phone"></i> Call</a>
                    <a class="enq-act wa" ng-href="{{waLink(sel.phone)}}" target="_blank" rel="noopener"><i class="fa fa-whatsapp"></i> WhatsApp</a>
                    <a class="enq-act mail" ng-if="sel.email" href="mailto:{{sel.email}}"><i class="fa fa-envelope"></i> Email</a>
                </div>

                <dl class="enq-dl">
                    <div><dt>Name</dt><dd>{{sel.name}}</dd></div>
                    <div><dt>Mobile Number</dt><dd>{{sel.phone}}</dd></div>
                    <div><dt>Email</dt><dd>{{sel.email || '—'}}</dd></div>
                    <div><dt>Service Required</dt><dd>{{sel.service || '—'}}</dd></div>
                    <div class="full"><dt>Your Requirement / Message</dt><dd class="pre">{{sel.msg || '—'}}</dd></div>
                    <div><dt>Form</dt><dd>{{sel.source || 'Website'}}</dd></div>
                    <div><dt>Received</dt><dd>{{sel.timestamp | formatDateTime}}</dd></div>
                    <div class="full" ng-if="sel.page_url"><dt>Page</dt><dd><a ng-href="{{sel.page_url}}" target="_blank" rel="noopener">{{sel.page_url}}</a></dd></div>
                </dl>

                <div class="enq-lead">
                    <div>
                        <label>Lead Status</label>
                        <select ng-model="sel.status" ng-change="updateEnquiry(sel)">
                            <option value="not_converted">Pending</option>
                            <option value="converted">Converted</option>
                        </select>
                    </div>
                    <div>
                        <label>Loss Reason</label>
                        <select ng-model="sel.drop_reason" ng-disabled="sel.status==='converted'" ng-change="updateEnquiry(sel)">
                            <option value="">-- Reason --</option>
                            <option value="price_high">Price Too High</option>
                            <option value="time_issue">Timing Issue</option>
                            <option value="service_mismatch">Service Mismatch</option>
                            <option value="competitor">Competitor</option>
                            <option value="no_response">No Response</option>
                        </select>
                    </div>
                </div>
            </div>

            <div class="enq-modal-foot">
                <button type="button" class="enq-del" ng-click="deleteEnquiry(sel.id)"><i class="fa fa-trash"></i> Delete</button>
                <button type="button" class="enq-close" ng-click="closeDetails()">Close</button>
            </div>
        </div>
    </div>
</div>

<style>
.enq-wrap { font-family: 'Outfit', 'Segoe UI', sans-serif; color: #1e293b; padding: 6px 8px 24px; position: relative; }
.enq-wrap * { box-sizing: border-box; }
body.enq-modal-open { overflow: hidden; }

.enq-head { display: flex; align-items: center; justify-content: space-between; gap: 10px; margin-bottom: 10px; }
.enq-title { margin: 0; font-size: 20px; font-weight: 800; color: #0f172a; }
.enq-title .fa { color: #4f46e5; margin-right: 6px; }
.enq-sub { margin: 2px 0 0; font-size: 12px; color: #64748b; }
.enq-total { background: rgba(255,255,255,.85); border: 1px solid #e2e8f0; border-radius: 20px; padding: 5px 12px; font-size: 12px; font-weight: 700; color: #334155; white-space: nowrap; }
.enq-dot { display: inline-block; width: 7px; height: 7px; border-radius: 50%; background: #10b981; margin-right: 5px; box-shadow: 0 0 0 3px rgba(16,185,129,.2); }

.enq-tabs { display: flex; gap: 6px; overflow-x: auto; padding-bottom: 6px; margin-bottom: 8px; -webkit-overflow-scrolling: touch; }
.enq-tab { flex: 0 0 auto; border: 1px solid #e2e8f0; background: rgba(255,255,255,.85); color: #475569; border-radius: 20px; padding: 6px 12px; font-size: 12px; font-weight: 600; cursor: pointer; white-space: nowrap; }
.enq-tab b { background: #eef2ff; color: #4338ca; border-radius: 10px; padding: 0 7px; margin-left: 3px; font-size: 11px; }
.enq-tab.on { background: linear-gradient(135deg,#4f46e5,#3b82f6); color: #fff; border-color: transparent; box-shadow: 0 6px 14px -4px rgba(79,70,229,.5); }
.enq-tab.on b { background: rgba(255,255,255,.25); color: #fff; }
.enq-tab-dot { display: inline-block; width: 8px; height: 8px; border-radius: 50%; margin-right: 3px; }

.enq-toolbar { display: flex; gap: 8px; margin-bottom: 12px; flex-wrap: wrap; }
.enq-search { flex: 1 1 260px; position: relative; }
.enq-search > .fa-search { position: absolute; left: 12px; top: 50%; transform: translateY(-50%); color: #94a3b8; font-size: 13px; }
.enq-search input { width: 100%; height: 38px; padding: 0 32px 0 34px; border: 1px solid #e2e8f0; border-radius: 10px; background: rgba(255,255,255,.9); font-size: 13px; outline: none; }
.enq-search input:focus, .enq-toolbar select:focus { border-color: #6366f1; box-shadow: 0 0 0 3px rgba(99,102,241,.15); }
.enq-clear { position: absolute; right: 10px; top: 50%; transform: translateY(-50%); color: #94a3b8; cursor: pointer; }
.enq-toolbar select { height: 38px; border: 1px solid #e2e8f0; border-radius: 10px; background: rgba(255,255,255,.9); padding: 0 10px; font-size: 13px; outline: none; }

/* Desktop: 6 cards per row */
.enq-grid { display: grid; grid-template-columns: repeat(6, minmax(0, 1fr)); gap: 12px; }
.enq-card { background: rgba(255,255,255,.85); border: 1px solid #e8edf5; border-radius: 14px; padding: 12px; display: flex; flex-direction: column; gap: 6px; min-width: 0; box-shadow: 0 6px 18px -8px rgba(15,35,75,.12); transition: transform .15s, box-shadow .15s; }
.enq-card:hover { transform: translateY(-2px); box-shadow: 0 12px 24px -10px rgba(15,35,75,.22); }
.enq-card.is-converted { border-color: #bbf7d0; background: rgba(240,253,244,.9); }
.enq-card-top { display: flex; align-items: center; justify-content: space-between; gap: 6px; }
.enq-state { width: 10px; height: 10px; border-radius: 50%; flex: 0 0 auto; }
.enq-state.ok { background: #10b981; box-shadow: 0 0 0 3px rgba(16,185,129,.2); }
.enq-state.wait { background: #f59e0b; box-shadow: 0 0 0 3px rgba(245,158,11,.2); }

.enq-src { display: inline-block; max-width: 100%; padding: 2px 8px; border-radius: 6px; font-size: 10px; font-weight: 700; letter-spacing: .2px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
.src-blue { background: #dbeafe; color: #1d4ed8; }
.src-purple { background: #ede9fe; color: #6d28d9; }
.src-green { background: #dcfce7; color: #15803d; }
.src-orange { background: #ffedd5; color: #c2410c; }
.src-grey { background: #e2e8f0; color: #475569; }
.enq-tab-dot.src-blue { background: #3b82f6; } .enq-tab-dot.src-purple { background: #8b5cf6; }
.enq-tab-dot.src-green { background: #22c55e; } .enq-tab-dot.src-orange { background: #f97316; } .enq-tab-dot.src-grey { background: #94a3b8; }

.enq-name { font-size: 14px; font-weight: 700; color: #0f172a; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
.enq-phone { font-size: 12.5px; font-weight: 600; color: #2563eb; text-decoration: none; }
.enq-service, .enq-date { font-size: 11.5px; color: #64748b; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
.enq-service .fa, .enq-date .fa, .enq-phone .fa { width: 14px; text-align: center; margin-right: 2px; }
.enq-card-actions { margin-top: auto; display: flex; gap: 6px; }
.enq-trash { flex: 0 0 auto; width: 38px; border: 1px solid #fecaca; background: #fef2f2; color: #dc2626; border-radius: 9px; cursor: pointer; }
.enq-trash:hover { background: #dc2626; color: #fff; }
.enq-btn { flex: 1; min-width: 0; border: 0; border-radius: 9px; padding: 8px 10px; font-size: 12.5px; font-weight: 700; color: #fff; cursor: pointer; background: linear-gradient(135deg,#4f46e5,#3b82f6); box-shadow: 0 6px 14px -6px rgba(79,70,229,.6); }
.enq-btn:active { transform: scale(.97); }

.enq-empty { text-align: center; padding: 50px 10px; color: #94a3b8; }
.enq-empty .fa { font-size: 40px; }
.enq-more { text-align: center; margin-top: 16px; }
.enq-more-btn { border: 1px solid #c7d2fe; background: #eef2ff; color: #4338ca; border-radius: 10px; padding: 9px 20px; font-weight: 700; font-size: 13px; cursor: pointer; }

/* Details popup */
.enq-overlay { position: fixed; inset: 0; z-index: 100010; background: rgba(15,23,42,.5); backdrop-filter: blur(4px); display: flex; align-items: center; justify-content: center; padding: 16px; }
.enq-modal { background: #fff; width: 100%; max-width: 560px; max-height: 92vh; border-radius: 18px; display: flex; flex-direction: column; box-shadow: 0 30px 70px -15px rgba(15,23,42,.5); overflow: hidden; }
.enq-modal-head { display: flex; justify-content: space-between; align-items: flex-start; gap: 10px; padding: 16px 18px 12px; border-bottom: 1px solid #eef2f7; }
.enq-modal-head h2 { margin: 6px 0 2px; font-size: 19px; font-weight: 800; color: #0f172a; word-break: break-word; }
.enq-modal-date { font-size: 12px; color: #64748b; }
.enq-x { flex: 0 0 auto; width: 34px; height: 34px; border-radius: 50%; border: 1px solid #e2e8f0; background: #f8fafc; color: #475569; cursor: pointer; }
.enq-modal-body { padding: 14px 18px; overflow-y: auto; -webkit-overflow-scrolling: touch; }
.enq-actions { display: flex; gap: 8px; margin-bottom: 14px; flex-wrap: wrap; }
.enq-act { flex: 1 1 0; min-width: 90px; text-align: center; padding: 9px 10px; border-radius: 10px; font-size: 13px; font-weight: 700; text-decoration: none; color: #fff; }
.enq-act.call { background: #2563eb; } .enq-act.wa { background: #16a34a; } .enq-act.mail { background: #7c3aed; }
.enq-dl { display: grid; grid-template-columns: 1fr 1fr; gap: 10px 14px; margin: 0 0 14px; }
.enq-dl > div { min-width: 0; background: #f8fafc; border-radius: 10px; padding: 8px 10px; }
.enq-dl > div.full { grid-column: 1 / -1; }
.enq-dl dt { font-size: 10.5px; font-weight: 700; text-transform: uppercase; letter-spacing: .4px; color: #94a3b8; margin: 0 0 2px; }
.enq-dl dd { margin: 0; font-size: 13.5px; font-weight: 600; color: #0f172a; word-break: break-word; }
.enq-dl dd.pre { white-space: pre-wrap; font-weight: 500; }
.enq-dl dd a { color: #2563eb; }
.enq-lead { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; }
.enq-lead label { display: block; font-size: 11px; font-weight: 700; color: #64748b; margin-bottom: 3px; }
.enq-lead select { width: 100%; height: 38px; border: 1px solid #e2e8f0; border-radius: 10px; padding: 0 8px; font-size: 13px; background: #fff; }
.enq-modal-foot { display: flex; justify-content: space-between; gap: 8px; padding: 12px 18px; border-top: 1px solid #eef2f7; background: #fafbfd; }
.enq-del { border: 1px solid #fecaca; background: #fef2f2; color: #dc2626; border-radius: 10px; padding: 9px 16px; font-weight: 700; font-size: 13px; cursor: pointer; }
.enq-close { border: 0; background: #0f172a; color: #fff; border-radius: 10px; padding: 9px 22px; font-weight: 700; font-size: 13px; cursor: pointer; }

/* Responsive */
@media (max-width: 1280px) { .enq-grid { grid-template-columns: repeat(5, minmax(0,1fr)); } }
@media (max-width: 1100px) { .enq-grid { grid-template-columns: repeat(4, minmax(0,1fr)); } }
@media (max-width: 860px)  { .enq-grid { grid-template-columns: repeat(3, minmax(0,1fr)); } }
@media (max-width: 620px)  { .enq-grid { grid-template-columns: repeat(2, minmax(0,1fr)); gap: 9px; } .enq-card { padding: 10px; } }
@media (max-width: 360px)  { .enq-grid { grid-template-columns: 1fr; } }
@media (max-width: 560px) {
    .enq-toolbar select { flex: 1 1 calc(50% - 4px); }
    .enq-overlay { align-items: flex-end; padding: 0; }
    .enq-modal { max-width: none; max-height: 94vh; border-radius: 20px 20px 0 0; }
    .enq-dl, .enq-lead { grid-template-columns: 1fr; }
    .enq-modal-foot { padding-bottom: calc(12px + env(safe-area-inset-bottom)); }
}
</style>
