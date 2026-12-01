{{-- Header notifications dropdown. The list is populated by JS from real dashboard data. --}}
<div class="wrap">
  <button class="icon-btn bell" id="bell" type="button" aria-haspopup="true" aria-expanded="false" data-i18n-aria="notifTitle" aria-label="Notifications">
    <svg class="i" viewBox="0 0 24 24"><path d="M6 8a6 6 0 0 1 12 0c0 7 3 8 3 8H3s3-1 3-8M10 20a2 2 0 0 0 4 0"/></svg>
  </button>
  <div class="menu" id="notifMenu" role="menu" hidden>
    <div class="menu-head">
      <strong data-i18n="notifTitle">Notifications</strong>
      <button class="mini" type="button" id="notifClear" data-i18n="notifClear">Clear</button>
    </div>
    <ul class="notif-list" id="notifList"></ul>
  </div>
</div>
