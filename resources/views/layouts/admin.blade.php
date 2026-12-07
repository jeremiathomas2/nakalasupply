<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>@yield('title','Dashboard') - Nakala Supply</title>
@fonts
<script>(function(){try{var t=localStorage.getItem('ns-theme')||(window.matchMedia('(prefers-color-scheme:dark)').matches?'dark':'light');document.documentElement.dataset.theme=t;var l=localStorage.getItem('ns-lang');if(l){document.documentElement.lang=l;}}catch(e){}})();</script>
<style>
:root{--bg:#F3EFE8;--surface:#fff;--ink:#1B1B1B;--muted:#6B655C;--line:#E3DCCF;--brand:#E8870E;--brand-text:#9A5300;--accent:#F6D43A;--info:#3E7CA8;--ok:#2E8B4A;--warn:#B87000;--bad:#C23B2E;--side:#1B1B1B;--r:16px;--fast:.15s;--norm:.25s;--ease:cubic-bezier(.2,.7,.2,1);color-scheme:light}
:root[data-theme=dark]{--bg:#151412;--surface:#1F1D1A;--ink:#F3EFE8;--muted:#A69F93;--line:#34302A;--brand-text:#F2A84B;--side:#0F0E0D;color-scheme:dark}
*{box-sizing:border-box;margin:0}
html,body{height:100%}
body{font-family:"DM Sans",-apple-system,"Segoe UI",Roboto,"Helvetica Neue",Arial,sans-serif;background:var(--bg);color:var(--ink);font-size:15px;line-height:1.45;transition:background var(--norm),color var(--norm)}
button,input{font:inherit;color:inherit}
button{cursor:pointer;background:none;border:0}
a{color:inherit;text-decoration:none}
:focus-visible{outline:2px solid var(--brand);outline-offset:2px}
svg.i{width:18px;height:18px;fill:none;stroke:currentColor;stroke-width:1.8;stroke-linecap:round;stroke-linejoin:round;flex:none}
.app{display:grid;grid-template-columns:248px 1fr;min-height:100%;transition:grid-template-columns var(--norm) var(--ease)}
.app.collapsed{grid-template-columns:72px 1fr}
aside{background:var(--side);color:#F3EFE8;position:sticky;top:0;height:100vh;display:flex;flex-direction:column;padding:18px 12px;z-index:30;overflow:hidden}
.brand{display:flex;align-items:center;gap:10px;padding:0 8px 18px;font-weight:800;font-size:19px;color:var(--brand);white-space:nowrap}
.brand b{width:34px;height:34px;border-radius:10px;background:var(--brand);color:#1B1B1B;display:grid;place-items:center;flex:none}
nav{display:flex;flex-direction:column;gap:2px;overflow-y:auto;flex:1}
nav a{display:flex;align-items:center;gap:12px;padding:10px 12px;border-radius:999px;color:#CFC8BB;text-align:left;white-space:nowrap;transition:background var(--fast),color var(--fast)}
nav a:hover{background:#ffffff14;color:#fff}
nav a[aria-current=page]{background:var(--brand);color:#1B1B1B;font-weight:700}
.collapsed .lbl,.collapsed .brand span{display:none}
.main{min-width:0}
header{position:sticky;top:0;z-index:20;display:flex;align-items:center;gap:10px;padding:12px 24px;background:color-mix(in srgb,var(--bg) 88%,transparent);backdrop-filter:blur(8px);border-bottom:1px solid var(--line)}
.icon-btn{width:40px;height:40px;border-radius:999px;display:grid;place-items:center;border:1px solid var(--line);background:var(--surface);transition:transform var(--fast),border-color var(--fast)}
.icon-btn:hover{border-color:var(--brand)}.icon-btn:active,.pill:active{transform:scale(.97)}
.search{flex:1;max-width:420px;display:flex;align-items:center;gap:8px;padding:0 14px;height:40px;border-radius:999px;border:1px solid var(--line);background:var(--surface)}
.search input{border:0;background:none;outline:0;width:100%}.search:focus-within{border-color:var(--brand)}
.seg{display:flex;border:1.5px solid var(--ink);border-radius:999px;padding:2px}
.seg button{padding:5px 12px;border-radius:999px;font-weight:700;font-size:13px;transition:background var(--fast)}
.seg button[aria-pressed=true]{background:var(--ink);color:var(--bg)}
.sp{flex:1}.avatar{width:40px;height:40px;border-radius:999px;background:var(--accent);color:#1B1B1B;display:grid;place-items:center;font-weight:800;flex:none}
.avatar.sm{width:32px;height:32px;font-size:12px}
.bell{position:relative}
main{padding:24px;max-width:1400px;margin:0 auto}
h1{font-size:28px;font-weight:800;letter-spacing:-.02em}
h2{font-size:17px;font-weight:700}
.head{display:flex;flex-wrap:wrap;gap:12px;align-items:flex-end;justify-content:space-between;margin-bottom:6px}
.sub{color:var(--muted);margin-top:2px}
.note{margin:14px 0 20px;padding:10px 16px;border-radius:999px;background:var(--accent);color:#1B1B1B;font-size:13px;display:inline-block}
.chips{display:flex;flex-wrap:wrap;gap:8px}
.pill{border:1.5px solid var(--ink);border-radius:999px;padding:6px 14px;font-weight:600;font-size:13px;background:transparent;transition:transform var(--fast),background var(--fast)}
.pill:hover{background:color-mix(in srgb,var(--ink) 8%,transparent)}
.pill[aria-pressed=true]{background:var(--ink);color:var(--bg)}
.pill.solid{background:var(--ink);color:var(--accent)}
.grid{display:grid;gap:16px}
.kpis{grid-template-columns:repeat(auto-fit,minmax(200px,1fr))}
.two{grid-template-columns:2fr 1fr}.three{grid-template-columns:repeat(3,1fr)}
.card{background:var(--surface);border:1px solid var(--line);border-radius:var(--r);padding:18px;min-width:0;transition:border-color var(--fast),box-shadow var(--norm)}
.card:hover{border-color:var(--brand);box-shadow:0 6px 20px #0000000d}
.card header{position:static;padding:0 0 12px;border:0;background:none;backdrop-filter:none;justify-content:space-between}
.kpi .v{font-size:26px;font-weight:800;letter-spacing:-.02em;margin:6px 0 2px}
.kpi .l{color:var(--muted);font-size:13px}
.d{font-size:12px;font-weight:700}.up{color:var(--ok)}.down{color:var(--bad)}.flat{color:var(--muted)}
.spark{width:100%;height:30px;margin-top:6px}
.chart{width:100%;height:auto;display:block}
.chart text{fill:var(--muted);font-size:11px}
.legend{display:flex;flex-direction:column;gap:8px;font-size:14px}
.legend div{display:flex;align-items:center;gap:8px}.legend i{width:10px;height:10px;border-radius:50%;flex:none}.legend b{margin-left:auto}
.donut{display:flex;gap:18px;align-items:center;flex-wrap:wrap}.donut svg{width:140px;height:140px;flex:none}
.list{display:flex;flex-direction:column;gap:12px;list-style:none;padding:0}
.list li{display:flex;flex-direction:column;gap:6px;font-size:14px}
.row{display:flex;justify-content:space-between;gap:8px}
.bar{height:8px;border-radius:99px;background:var(--line);overflow:hidden;display:flex}.bar>i{display:block;height:100%;transition:width .6s var(--ease)}
.tw{overflow-x:auto}
table{width:100%;border-collapse:collapse;font-size:14px;min-width:560px}
th{text-align:left;color:var(--muted);font-weight:600;padding:8px 10px;border-bottom:1px solid var(--line);white-space:nowrap}
td{padding:11px 10px;border-bottom:1px solid var(--line);white-space:nowrap}tr:last-child td{border:0}
.st{display:inline-block;padding:2px 10px;border:1.5px solid currentColor;border-radius:999px;font-size:12px;font-weight:700}
.empty{text-align:center;padding:60px 20px;color:var(--muted)}.empty h2{color:var(--ink);margin-bottom:6px}
.qa{display:flex;flex-wrap:wrap;gap:8px}
.skel .card>*{opacity:0}.skel .card{position:relative;overflow:hidden}
.skel .card::after{content:"";position:absolute;inset:0;background:linear-gradient(90deg,transparent,color-mix(in srgb,var(--line) 70%,transparent),transparent);animation:sh 1s infinite}
@keyframes sh{from{transform:translateX(-100%)}to{transform:translateX(100%)}}
.spin{animation:rot .6s linear}@keyframes rot{to{transform:rotate(360deg)}}
#toasts{position:fixed;top:14px;right:14px;display:flex;flex-direction:column;gap:8px;z-index:100;width:min(340px,calc(100vw - 28px))}
.toast{background:var(--ink);color:var(--bg);padding:12px 16px;border-radius:14px;border-left:5px solid var(--brand);animation:tin .3s var(--ease);box-shadow:0 8px 24px #0004}
.toast.ok{border-color:var(--ok)}@keyframes tin{from{opacity:0;transform:translateY(-8px)}}
.scrim{display:none}
@media(max-width:1000px){.two,.three{grid-template-columns:1fr}}
@media(max-width:820px){
.app,.app.collapsed{grid-template-columns:1fr}
aside{position:fixed;left:0;width:272px;transform:translateX(-100%);transition:transform var(--norm) var(--ease)}
.collapsed .lbl,.collapsed .brand span{display:inline}
.open aside{transform:none}.open .scrim{display:block;position:fixed;inset:0;background:#0007;z-index:25}
header{padding:10px 14px}main{padding:16px 14px}h1{font-size:23px}.search{display:none}
}
@media(prefers-reduced-motion:reduce){*{animation:none!important;transition:none!important}}
/* ---- Analytics module ---- */
.an-toolbar{display:flex;flex-wrap:wrap;gap:10px;align-items:flex-end;margin:14px 0 18px}
.an-field{display:flex;flex-direction:column;gap:4px}
.an-field>span{font-size:12px;color:var(--muted);font-weight:600}
.an-select,.an-input{height:38px;padding:0 14px;border-radius:999px;border:1px solid var(--line);background:var(--surface);min-width:132px}
.an-input[type=date]{min-width:152px}
.an-grow{flex:1}
.an-actions{display:flex;gap:8px;flex-wrap:wrap;align-items:flex-end}
.an-seg{display:flex;border:1.5px solid var(--ink);border-radius:999px;padding:2px}
.an-seg button{padding:6px 12px;border-radius:999px;font-weight:700;font-size:13px;transition:background var(--fast)}
.an-seg button[aria-pressed=true]{background:var(--ink);color:var(--bg)}
.an-kpis{grid-template-columns:repeat(auto-fit,minmax(224px,1fr))}
.an-kpi{display:flex;flex-direction:column;gap:3px}
.an-kpi .lbl{color:var(--muted);font-size:13px}
.an-kpi .val{font-size:26px;font-weight:800;letter-spacing:-.02em}
.an-kpi .foot{display:flex;align-items:center;gap:8px;font-size:12px;color:var(--muted);flex-wrap:wrap}
.an-trend{display:inline-flex;align-items:center;gap:4px;font-weight:700;padding:1px 9px;border-radius:999px;border:1.5px solid currentColor}
.an-trend.up{color:var(--ok)}.an-trend.down{color:var(--bad)}.an-trend.flat{color:var(--muted)}
.an-spark{height:34px;margin-top:2px}
.an-grid{display:grid;gap:16px;margin-top:16px}
.an-2{grid-template-columns:1.7fr 1fr}
.an-3{grid-template-columns:repeat(auto-fit,minmax(320px,1fr))}
.an-mini{display:grid;grid-template-columns:repeat(auto-fit,minmax(140px,1fr));gap:12px;margin-top:6px}
.an-mini .box{border:1px solid var(--line);border-radius:12px;padding:12px}
.an-mini .box .lbl{font-size:12px;color:var(--muted)}
.an-mini .box .val{font-size:20px;font-weight:800;margin-top:2px}
.ac{width:100%;min-height:180px}
.an-chartcard header{display:flex;justify-content:space-between;align-items:center;gap:10px;flex-wrap:wrap}
.an-hint{font-size:12px;color:var(--muted)}
.an-tablectl{display:flex;flex-wrap:wrap;gap:10px;align-items:center;justify-content:space-between;margin-bottom:12px}
.an-search{display:flex;align-items:center;gap:8px;padding:0 14px;height:38px;border-radius:999px;border:1px solid var(--line);background:var(--surface);max-width:280px;flex:1}
.an-search input{border:0;background:none;outline:0;width:100%}
.an-search:focus-within{border-color:var(--brand)}
th.an-sort{cursor:pointer;user-select:none}th.an-sort:hover{color:var(--ink)}
th.an-sort::after{content:"";margin-left:4px;opacity:.5}
th.an-sort[data-dir=asc]::after{content:"▲";opacity:1;font-size:9px}
th.an-sort[data-dir=desc]::after{content:"▼";opacity:1;font-size:9px}
.an-pager{display:flex;align-items:center;gap:8px;justify-content:flex-end;margin-top:12px;font-size:13px;color:var(--muted)}
.an-pager button{border:1px solid var(--line);border-radius:8px;padding:4px 10px}
.an-pager button:disabled{opacity:.4;cursor:default}
.an-state{padding:46px 20px;text-align:center;color:var(--muted)}
.an-state b{display:block;color:var(--ink);margin-bottom:4px;font-size:16px}
.an-skel{border-radius:12px;min-height:200px;background:linear-gradient(90deg,transparent,color-mix(in srgb,var(--line) 80%,transparent),transparent);background-size:220% 100%;animation:sh 1.2s infinite}
@media(max-width:1000px){.an-2{grid-template-columns:1fr}}
/* ---- Sidebar groups (collapsible) ---- */
.nav-title{display:flex;align-items:center;gap:6px;width:100%;margin:12px 0 4px;padding:2px 10px;font-size:11px;letter-spacing:.08em;text-transform:uppercase;color:#8A8375;font-weight:700;text-align:left;border-radius:6px;transition:color var(--fast)}
.nav-title:hover{color:#CFC8BB}
.nav-title .caret{width:13px;height:13px;margin-left:auto;opacity:.75;transition:transform var(--fast) var(--ease)}
.nav-group.closed .nav-title .caret{transform:rotate(-90deg)}
.nav-sub{display:flex;flex-direction:column;gap:2px;margin-left:16px;padding-left:8px;border-left:1px solid #ffffff1f}
nav .nav-sub a{padding-left:10px}
.nav-group.closed .nav-sub{display:none}
nav .nav-group:first-child .nav-title{margin-top:2px}
.collapsed .nav-title{font-size:0;text-align:center;margin:10px 0 2px;pointer-events:none}
.collapsed .nav-title .caret{display:none}
.collapsed .nav-title::after{content:"•";font-size:11px}
.collapsed .nav-sub,.collapsed .nav-group.closed .nav-sub{display:flex;margin-left:0;padding-left:0;border-left:0}
/* ---- Header dropdown menus ---- */
.wrap{position:relative}
.menu{position:absolute;top:calc(100% + 10px);right:0;z-index:60;width:min(340px,calc(100vw - 28px));background:var(--surface);border:1px solid var(--line);border-radius:14px;box-shadow:0 14px 40px #0000001f;padding:8px;animation:tin .18s var(--ease)}
.menu[hidden]{display:none}
.menu-head{display:flex;align-items:center;justify-content:space-between;gap:10px;padding:8px 10px;border-bottom:1px solid var(--line);margin-bottom:6px}
.menu-head strong{font-size:14px}
.menu-head .mini{font-size:12px;color:var(--brand-text);font-weight:700}
.menu-item{display:flex;align-items:center;gap:10px;width:100%;text-align:left;padding:9px 10px;border-radius:10px;color:var(--ink);transition:background var(--fast)}
.menu-item:hover{background:color-mix(in srgb,var(--ink) 7%,transparent)}
.menu-item .i{width:16px;height:16px}
.menu-user{display:flex;align-items:center;gap:12px;padding:10px}
.menu-user .who{min-width:0;line-height:1.3}
.menu-user .who b{display:block;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
.menu-user .who span{font-size:12px;color:var(--muted)}
.menu-sep{height:1px;background:var(--line);margin:6px 4px}
.notif-list{list-style:none;padding:0;margin:0;max-height:360px;overflow:auto}
.notif-item{display:flex;gap:10px;width:100%;text-align:left;padding:10px;border-radius:10px;transition:background var(--fast)}
.notif-item:hover{background:color-mix(in srgb,var(--ink) 6%,transparent)}
.notif-item .dot{width:34px;height:34px;border-radius:10px;display:grid;place-items:center;flex:none;background:color-mix(in srgb,var(--brand) 16%,transparent);color:var(--brand-text)}
.notif-item .txt{min-width:0}
.notif-item .txt b{display:block;font-size:13.5px;font-weight:600;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
.notif-item .txt span{font-size:12px;color:var(--muted)}
.menu-empty{padding:26px 12px;text-align:center;color:var(--muted);font-size:13px}
.bell.has::after{content:"";position:absolute;top:8px;right:9px;width:8px;height:8px;border-radius:50%;background:var(--bad);border:2px solid var(--surface)}
/* ---- Modals ---- */
.overlay{position:fixed;inset:0;z-index:90;opacity:0;visibility:hidden;transition:opacity var(--norm),visibility var(--norm)}
.overlay.center{display:grid;place-items:center;padding:16px}
.overlay.open{opacity:1;visibility:visible}
.modal-scrim{position:absolute;inset:0;background:#000000a6}
.modal{position:relative;z-index:1;width:min(480px,100%);max-height:92vh;overflow:auto;background:var(--surface);border:1px solid var(--line);border-radius:var(--r);padding:22px;box-shadow:0 24px 60px #00000040;transform:scale(.97) translateY(8px);opacity:0;transition:transform var(--norm) var(--ease),opacity var(--norm)}
.modal[data-size=lg]{width:min(620px,100%)}
.overlay.open .modal{transform:none;opacity:1}
.modal-head{display:flex;align-items:flex-start;justify-content:space-between;gap:12px;margin-bottom:16px}
.modal-head h2{font-size:19px}
.modal-form{display:flex;flex-direction:column;gap:14px}
.field label{display:block;font-size:12.5px;font-weight:600;color:var(--muted);margin-bottom:6px}
.field input,.field select,.field textarea{width:100%;min-height:42px;padding:10px 14px;border-radius:12px;border:1px solid var(--line);background:var(--bg);color:var(--ink);outline:0;transition:border-color var(--fast),box-shadow var(--fast)}
.field textarea{min-height:88px;resize:vertical;font:inherit}
.field input:focus,.field select:focus,.field textarea:focus{border-color:var(--brand);box-shadow:0 0 0 3px color-mix(in srgb,var(--brand) 22%,transparent)}
.field-2{display:grid;grid-template-columns:1fr 1fr;gap:14px}
.modal-foot{display:flex;justify-content:flex-end;gap:10px;margin-top:6px;flex-wrap:wrap}
.modal-note{font-size:12px;color:var(--muted);text-align:center}
.field-3{display:grid;grid-template-columns:repeat(3,1fr);gap:14px}
.flags{display:flex;flex-wrap:wrap;gap:16px}
.check{display:inline-flex;align-items:center;gap:8px;font-size:13.5px;font-weight:600;color:var(--ink);cursor:pointer}
.check input{width:16px;height:16px;min-height:auto;padding:0;accent-color:var(--brand);cursor:pointer}
.covers{display:grid;grid-template-columns:1fr 1fr;gap:14px}
.cover-slot{display:flex;flex-direction:column;gap:8px;padding:12px;border:1px solid var(--line);border-radius:14px;background:var(--surface)}
.cover-cap{font-size:12.5px;font-weight:600;color:var(--muted)}
.cover-thumb{height:150px;border-radius:10px;overflow:hidden;border:1px solid var(--line);background:var(--bg)}
.cover-thumb img{width:100%;height:100%;object-fit:contain;display:block}
.cover-pick{display:flex;align-items:center;gap:10px;position:relative;cursor:pointer}
.cover-pick input{position:absolute;width:1px;height:1px;min-height:0;padding:0;border:0;opacity:0;overflow:hidden}
.cover-pick-btn{flex:none;font-size:12.5px;font-weight:600;padding:8px 14px;border-radius:10px;border:1px solid var(--line);background:var(--bg);color:var(--ink);transition:border-color var(--fast),color var(--fast)}
.cover-pick:hover .cover-pick-btn{border-color:var(--brand);color:var(--brand-text)}
.cover-pick-name{font-size:12px;color:var(--muted);overflow:hidden;text-overflow:ellipsis;white-space:nowrap}
.pill.danger{background:var(--bad);color:#fff;border-color:var(--bad)}
.confirm-text{text-align:left;color:var(--ink);font-size:14px;margin:0 0 6px}
.cat-error{text-align:left;color:var(--bad);font-weight:600}
/* ---- Catalogue module ---- */
.cat-name{display:block;font-weight:600}
.cat-sub{color:var(--muted);font-size:12px}
s.cat-sub{font-weight:400}
.cat-low{color:var(--bad);font-weight:700}
.cat-actions{display:flex;gap:6px;justify-content:flex-end}
.row-act{width:34px;height:34px;border-radius:9px;display:grid;place-items:center;border:1px solid var(--line);background:var(--surface);transition:border-color var(--fast),color var(--fast)}
.row-act:hover{border-color:var(--brand);color:var(--brand-text)}
.row-act.danger:hover{border-color:var(--bad);color:var(--bad)}
.row-act .i{width:16px;height:16px}
/* ---- Generic resource module ---- */
.res-tabs{display:flex;flex-wrap:wrap;gap:8px;margin:0 0 18px;border-bottom:1px solid var(--line);padding-bottom:10px}
.res-tab{border:1.5px solid transparent;border-radius:999px;padding:6px 14px;font-size:13px;font-weight:600;color:var(--muted);transition:background var(--fast),color var(--fast)}
.res-tab:hover{color:var(--ink);background:color-mix(in srgb,var(--ink) 6%,transparent)}
.res-tab[aria-pressed=true]{background:var(--ink);color:var(--accent);border-color:var(--ink)}
.res-toolbar{margin:14px 0}
.badge{display:inline-flex;align-items:center;gap:4px;border:1px solid var(--line);border-radius:999px;padding:2px 9px;font-size:11.5px;font-weight:600;background:var(--bg);white-space:nowrap}
.badge.ok{border-color:color-mix(in srgb,var(--ok) 45%,var(--line));color:var(--ok)}
.res-muted{color:var(--muted)}
@media(max-width:720px){.field-3{grid-template-columns:1fr}}
@media(max-width:520px){.field-2,.covers{grid-template-columns:1fr}}
</style>
@if (is_file(public_path('build/manifest.json')) || is_file(public_path('hot')))
@vite('resources/js/analytics.js')
@endif
</head>
<body>
<div class="app" id="app">
<aside aria-label="Main">
  <div class="brand"><b>N</b><span>Nakala Supply</span></div>
  <nav id="nav"></nav>
</aside>
<div class="scrim" id="scrim"></div>
<div class="main">
<header>
  <button class="icon-btn" id="menu" aria-label="Menu"><svg class="i" viewBox="0 0 24 24"><path d="M4 6h16M4 12h16M4 18h16"/></svg></button>
  <label class="search"><svg class="i" viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path d="M21 21l-4-4"/></svg><input id="q" type="search" data-ph="search" autocomplete="off"></label>
  <span class="sp"></span>
  <div class="seg" role="group" aria-label="Language"><button data-lang="en" aria-pressed="true">EN</button><button data-lang="sw" aria-pressed="false">SW</button></div>
  <button class="icon-btn" id="theme" aria-label="Theme"><svg class="i" viewBox="0 0 24 24"><path d="M21 13A9 9 0 1 1 11 3a7 7 0 0 0 10 10z"/></svg></button>
  @include('admin.partials.dropdowns.notifications')
  @include('admin.partials.dropdowns.profile')
</header>
<main id="view">@yield('content')</main>
</div>
</div>
{{-- Global quick-action modals (hierarchy: admin/partials/modals) --}}
@auth
@include('admin.partials.modals.new-order')
@include('admin.partials.modals.add-book')
@include('admin.partials.modals.receive-stock')
@include('admin.partials.modals.assign-courier')
@include('admin.partials.modals.confirm')
@endauth
<div id="toasts" aria-live="polite"></div>
@stack('scripts')
</body>
</html>
