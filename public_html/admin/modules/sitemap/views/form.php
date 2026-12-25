<div class="sm-wrap">
    <div class="sm-head">
        <h1 class="sm-title"><i class="fa fa-sitemap"></i> Sitemap</h1>
        <p class="sm-sub">Helps Google find every page of the website, including new blog articles.</p>
    </div>

    <div class="sm-loading" ng-if="!info"><i class="fa fa-circle-o-notch fa-spin"></i> Loading...</div>

    <div class="sm-card" ng-if="info">
        <div class="sm-stats">
            <div class="sm-stat">
                <small>Status</small>
                <b ng-class="info.exists ? 'ok' : 'warn'">{{info.exists ? 'Generated' : 'Not generated yet'}}</b>
            </div>
            <div class="sm-stat">
                <small>Last updated</small>
                <b>{{info.exists ? info.updated : '—'}}</b>
            </div>
            <div class="sm-stat">
                <small>URLs in file</small>
                <b>{{info.exists ? info.count : '—'}}</b>
            </div>
            <div class="sm-stat">
                <small>Pages on site now</small>
                <b>{{info.pending}}</b>
            </div>
        </div>

        <p class="sm-note" ng-if="info.exists && info.pending != info.count"><i class="fa fa-exclamation-circle"></i> The site has changed since the last update. Click Update to refresh the sitemap.</p>

        <div class="sm-actions">
            <button type="button" class="sm-btn" ng-click="update()" ng-disabled="busy"><i class="fa fa-refresh" ng-class="{'fa-spin': busy}"></i> {{busy ? 'Updating...' : 'Update Sitemap'}}</button>
            <a class="sm-link" ng-href="{{info.url}}" target="_blank" rel="noopener"><i class="fa fa-external-link"></i> Open sitemap.xml</a>
        </div>
    </div>
</div>

<style>
.sm-wrap { font-family: 'Outfit','Segoe UI',sans-serif; color: #1e293b; padding: 2px 6px 18px; max-width: 760px; }
.sm-wrap * { box-sizing: border-box; }
.sm-title { margin: 0; font-size: 17px; font-weight: 800; color: #0f172a; }
.sm-title .fa { color: #4f46e5; margin-right: 5px; }
.sm-sub { margin: 2px 0 10px; font-size: 11.5px; color: #64748b; }
.sm-loading { padding: 30px; text-align: center; color: #64748b; }
.sm-card { background: rgba(255,255,255,.92); border: 1px solid #e8edf5; border-radius: 12px; padding: 14px; box-shadow: 0 4px 12px -8px rgba(15,35,75,.12); }
.sm-stats { display: grid; grid-template-columns: repeat(4, minmax(0,1fr)); gap: 8px; margin-bottom: 12px; }
.sm-stat { background: #f8fafc; border: 1px solid #eef2f7; border-radius: 10px; padding: 8px 10px; min-width: 0; }
.sm-stat small { display: block; font-size: 10px; font-weight: 700; color: #94a3b8; text-transform: uppercase; }
.sm-stat b { display: block; font-size: 13px; color: #0f172a; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
.sm-stat b.ok { color: #059669; } .sm-stat b.warn { color: #d97706; }
.sm-note { margin: 0 0 12px; padding: 8px 10px; border-radius: 8px; background: #fffbeb; color: #92400e; font-size: 12px; }
.sm-actions { display: flex; align-items: center; gap: 12px; flex-wrap: wrap; }
.sm-btn { border: 0; border-radius: 9px; padding: 9px 20px; font-weight: 700; font-size: 13px; color: #fff; cursor: pointer; background: linear-gradient(135deg,#4f46e5,#3b82f6); box-shadow: 0 6px 14px -8px rgba(79,70,229,.7); }
.sm-btn[disabled] { opacity: .7; cursor: wait; }
.sm-link { font-size: 12.5px; font-weight: 600; color: #4338ca; text-decoration: none; }
@media (max-width: 640px) {
    .sm-stats { grid-template-columns: repeat(2, minmax(0,1fr)); }
    .sm-btn { width: 100%; padding: 12px; }
}
</style>
