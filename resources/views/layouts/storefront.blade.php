<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>@yield('title', 'NAKALA SUPPLY — Books & Publications')</title>
<meta name="description" content="NAKALA SUPPLY — a modern bookstore for printed and digital publications. Best sellers, offers and nationwide delivery.">
<meta name="theme-color" content="#E08A2E">
@fonts

<style>
/* ============================================================
   1. DESIGN TOKENS
   ============================================================ */
:root{
  --font: 'DM Sans',ui-sans-serif,system-ui,-apple-system,'Segoe UI',Roboto,'Helvetica Neue',Arial,sans-serif;

  --brand:#E08A2E;
  --brand-600:#C9761F;
  --brand-soft:#FBEBD5;

  --ink:#191512;
  --ink-2:#3F3830;
  --muted:#756B60;

  --bg:#F4EFE8;
  --bg-elev:#FBF8F3;
  --surface:#FFFFFF;
  --hover:rgba(25,21,18,.055);

  --border:#E5DCD0;
  --border-strong:#D3C5B2;

  --success:#1F9D55;
  --danger:#C0392B;
  --info:#2C6FA8;
  --warn:#B7791F;

  --shadow-sm:0 1px 2px rgba(25,21,18,.06);
  --shadow-md:0 12px 28px -14px rgba(25,21,18,.35);
  --shadow-lg:0 30px 60px -24px rgba(25,21,18,.45);

  --r-sm:10px; --r-md:14px; --r-lg:22px; --r-xl:30px; --r-pill:999px;

  --ease:cubic-bezier(.22,.61,.36,1);
  --dur-1:140ms; --dur-2:220ms; --dur-3:320ms; --dur-4:420ms;

  --z-header:50; --z-drawer:80; --z-modal:90; --z-toast:100;

  --header-h:70px;
}

[data-theme="dark"]{
  --ink:#F4EFE8;
  --ink-2:#D9D1C6;
  --muted:#A2978A;
  --bg:#131110;
  --bg-elev:#1C1916;
  --surface:#1F1B17;
  --hover:rgba(255,255,255,.07);
  --border:#332D26;
  --border-strong:#463D33;
  --brand-soft:#3A2A16;
  --shadow-sm:0 1px 2px rgba(0,0,0,.5);
  --shadow-md:0 12px 28px -14px rgba(0,0,0,.8);
  --shadow-lg:0 30px 60px -24px rgba(0,0,0,.9);
}

/* ============================================================
   2. BASE
   ============================================================ */
*,*::before,*::after{box-sizing:border-box}
html{scroll-behavior:smooth}
html,body{margin:0;padding:0}
body{
  font-family:var(--font);
  background:var(--bg);
  color:var(--ink);
  line-height:1.5;
  -webkit-font-smoothing:antialiased;
  text-rendering:optimizeLegibility;
  transition:background var(--dur-3) var(--ease), color var(--dur-3) var(--ease);
}
body.no-scroll{overflow:hidden}
img,svg{display:block;max-width:100%}
button{font:inherit;color:inherit;background:none;border:0;cursor:pointer}
a{color:inherit;text-decoration:none}
p{margin:0}
h1,h2,h3,h4{margin:0;font-weight:600;letter-spacing:-.015em;line-height:1.15}
ul{margin:0;padding:0;list-style:none}
:focus-visible{outline:2px solid var(--brand);outline-offset:2px;border-radius:8px}

.container{width:min(1240px, 100% - 40px);margin-inline:auto}
@media (max-width:600px){ .container{width:calc(100% - 32px)} }

.sr-only{
  position:absolute;width:1px;height:1px;padding:0;margin:-1px;
  overflow:hidden;clip:rect(0 0 0 0);white-space:nowrap;border:0;
}
.skip{
  position:fixed;top:-60px;left:16px;z-index:var(--z-toast);
  background:var(--ink);color:var(--bg);padding:10px 16px;border-radius:0 0 12px 12px;
  transition:top var(--dur-2) var(--ease);
}
.skip:focus{top:0}

/* ============================================================
   3. SHARED CONTROLS
   ============================================================ */
.icon-btn{
  position:relative;display:inline-grid;place-items:center;
  width:42px;height:42px;border-radius:50%;color:var(--ink);
  transition:background var(--dur-2) var(--ease), transform var(--dur-1) var(--ease), color var(--dur-2) var(--ease);
}
.icon-btn:hover{background:var(--hover)}
.icon-btn:active{transform:scale(.93)}
.icon-btn svg{width:21px;height:21px;stroke:currentColor;fill:none;stroke-width:1.7;stroke-linecap:round;stroke-linejoin:round}

.count{
  position:absolute;top:1px;right:1px;min-width:18px;height:18px;padding:0 5px;
  display:grid;place-items:center;border-radius:var(--r-pill);
  background:var(--brand);color:#fff;font-size:11px;font-weight:700;line-height:1;
  box-shadow:0 0 0 2px var(--surface);
  animation:pop var(--dur-3) var(--ease);
}
.count[hidden]{display:none}
@keyframes pop{0%{transform:scale(.4);opacity:0}60%{transform:scale(1.15)}100%{transform:scale(1);opacity:1}}

.btn{
  display:inline-flex;align-items:center;justify-content:center;gap:9px;
  padding:13px 26px;border-radius:var(--r-pill);
  font-weight:600;font-size:14.5px;letter-spacing:.01em;
  border:1px solid transparent;white-space:nowrap;
  transition:transform var(--dur-1) var(--ease), background var(--dur-2) var(--ease),
             color var(--dur-2) var(--ease), border-color var(--dur-2) var(--ease),
             box-shadow var(--dur-2) var(--ease);
}
.btn:active{transform:scale(.975)}
.btn-primary{background:var(--ink);color:var(--bg)}
.btn-primary:hover{background:var(--brand);color:#fff;box-shadow:0 10px 24px -12px rgba(224,138,46,.9)}
.btn-outline{border-color:var(--border-strong);color:var(--ink)}
.btn-outline:hover{background:var(--ink);color:var(--bg);border-color:var(--ink)}
.btn-soft{background:var(--brand);color:#fff}
.btn-soft:hover{background:var(--brand-600)}
.btn-sm{padding:9px 14px;font-size:13px}
.btn svg{width:16px;height:16px;stroke:currentColor;fill:none;stroke-width:2;stroke-linecap:round;stroke-linejoin:round}

.pill{
  display:inline-flex;align-items:center;gap:7px;
  padding:9px 18px;border-radius:var(--r-pill);
  border:1px solid var(--border-strong);
  font-size:12px;font-weight:600;letter-spacing:.06em;text-transform:uppercase;
  color:var(--ink-2);background:transparent;
}

/* ============================================================
   4. ANNOUNCEMENT BAR
   ============================================================ */
.announce{background:var(--ink);color:var(--bg-elev);font-size:12.5px}
[data-theme="dark"] .announce{background:#000;color:#EFE8DE}
.announce-inner{
  display:flex;align-items:center;justify-content:space-between;gap:16px;
  min-height:38px;padding-block:6px;
}
.announce-msg{display:flex;align-items:center;gap:9px;letter-spacing:.015em;opacity:.92}
.announce-msg svg{width:15px;height:15px;stroke:currentColor;fill:none;stroke-width:1.8;stroke-linecap:round;stroke-linejoin:round;flex:none}
.announce-short{display:none}

.lang-switch{
  display:inline-flex;align-items:center;gap:2px;padding:3px;
  border-radius:var(--r-pill);border:1px solid rgba(255,255,255,.22);flex:none;
}
.lang-switch button{
  padding:3px 10px;border-radius:var(--r-pill);font-size:11.5px;font-weight:700;
  letter-spacing:.08em;color:rgba(255,255,255,.62);
  transition:background var(--dur-2) var(--ease), color var(--dur-2) var(--ease);
}
.lang-switch button:hover{color:#fff}
.lang-switch button.is-active{background:var(--brand);color:#fff}

/* ============================================================
   5. HEADER
   ============================================================ */
.site-header{
  position:sticky;top:0;z-index:var(--z-header);
  background:var(--surface);
  border-bottom:1px solid var(--border);
  transition:background var(--dur-3) var(--ease), border-color var(--dur-3) var(--ease);
}
.site-header.is-stuck{box-shadow:var(--shadow-sm)}
.header-inner{display:flex;align-items:center;gap:20px;height:var(--header-h)}

.brand{display:flex;align-items:center;gap:10px;flex:none}
.brand-mark{
  width:34px;height:34px;border-radius:10px;display:grid;place-items:center;
  background:linear-gradient(150deg,var(--brand),#B8651A);
  box-shadow:0 6px 14px -8px rgba(224,138,46,.9);
}
.brand-mark svg{width:18px;height:18px;stroke:#fff;fill:none;stroke-width:1.9;stroke-linecap:round;stroke-linejoin:round}
.brand-name{
  font-size:19px;font-weight:700;letter-spacing:.055em;color:var(--brand);
  text-transform:uppercase;line-height:1;
}
.brand-name .thin{color:var(--ink);font-weight:500}

.main-nav{display:flex;align-items:center;gap:2px;margin-inline:auto}
.main-nav a{
  position:relative;padding:9px 13px;border-radius:var(--r-pill);
  font-size:14px;font-weight:500;color:var(--ink-2);
  transition:color var(--dur-2) var(--ease), background var(--dur-2) var(--ease);
}
.main-nav a:hover{background:var(--hover);color:var(--ink)}
.main-nav a::after{
  content:"";position:absolute;left:50%;bottom:3px;height:2px;width:0;
  background:var(--brand);border-radius:2px;transform:translateX(-50%);
  transition:width var(--dur-2) var(--ease);
}
.main-nav a:hover::after{width:18px}
.main-nav a.is-active{color:var(--ink);font-weight:600}
.main-nav a.is-active::after{width:18px}

.header-actions{display:flex;align-items:center;gap:2px;flex:none}
.account-wrap{position:relative;display:inline-flex}
.account-menu{
  position:absolute;top:calc(100% + 10px);right:0;z-index:var(--z-header);
  display:flex;flex-direction:column;gap:8px;min-width:190px;padding:12px;
  background:var(--surface);border:1px solid var(--border);border-radius:var(--r-md);
  box-shadow:var(--shadow-md);transform-origin:top right;
  animation:menuIn var(--dur-2) var(--ease);
}
.account-menu[hidden]{display:none}
.account-menu .btn{width:100%;padding:11px 18px}
@keyframes menuIn{from{opacity:0;transform:translateY(-6px) scale(.98)}to{opacity:1;transform:translateY(0) scale(1)}}
.menu-btn{display:none}

/* ============================================================
   6. HERO
   ============================================================ */
.hero{padding:clamp(26px,4vw,50px) 0 clamp(34px,5vw,60px)}
.hero-grid{
  display:grid;grid-template-columns:1.02fr .98fr;
  gap:clamp(24px,4vw,56px);align-items:center;
}
.hero-eyebrow{
  display:flex;align-items:center;gap:12px;
  font-size:11px;font-weight:600;letter-spacing:.16em;text-transform:uppercase;
  color:var(--muted);margin-bottom:22px;
}
.hero-eyebrow::after{content:"";flex:1;height:1px;background:var(--border-strong)}

.hero-title{
  font-size:clamp(2.15rem,5vw,3.85rem);
  font-weight:600;line-height:1.06;letter-spacing:-.028em;
  max-width:15ch;
}
.hero-off{position:relative;display:inline-block;white-space:nowrap}
.off-ring{
  position:absolute;left:-4%;top:-6%;width:108%;height:112%;
  fill:none;stroke:currentColor;stroke-width:2.2;opacity:.85;
  stroke-dasharray:1;stroke-dashoffset:1;
  animation:draw 1000ms var(--ease) 350ms forwards;
  pointer-events:none;
}
@keyframes draw{to{stroke-dashoffset:0}}

.hero-actions{display:flex;flex-wrap:wrap;align-items:center;gap:12px;margin-top:30px}
.hero-fine{margin-top:18px;font-size:13px;color:var(--muted)}

.hero-art{
  position:relative;isolation:isolate;overflow:hidden;
  border-radius:190px 190px 26px 26px;
  background:linear-gradient(155deg,#EBDCC6 0%,#DCC4A3 55%,#C9AE8A 100%);
  min-height:clamp(300px,34vw,430px);
  display:flex;align-items:flex-end;justify-content:center;
  padding:0 26px;
  box-shadow:var(--shadow-md);
}
[data-theme="dark"] .hero-art{background:linear-gradient(155deg,#2A241E,#1A1612 60%,#12100E)}
.hero-art::before{
  content:"";position:absolute;inset:0;
  background:radial-gradient(120% 80% at 50% 0%, rgba(255,255,255,.55), transparent 62%);
  mix-blend-mode:soft-light;
}
.shelf{display:flex;align-items:flex-end;gap:7px;width:100%;max-width:420px;padding-bottom:0}
.spine{
  flex:1 1 0;min-width:0;
  height:var(--h,160px);background:var(--c,#7C4B3A);
  border-radius:7px 7px 0 0;
  box-shadow:inset -5px 0 0 rgba(0,0,0,.16), inset 5px 0 0 rgba(255,255,255,.14);
  transform-origin:bottom center;
  transition:transform var(--dur-3) var(--ease);
}
.spine:nth-child(odd){transform:rotate(-1.2deg)}
.spine:nth-child(3n){transform:rotate(1.4deg)}
.hero-art:hover .spine:nth-child(odd){transform:rotate(-1.8deg) translateY(-3px)}
.hero-art:hover .spine:nth-child(3n){transform:rotate(2deg) translateY(-3px)}
.shelf-line{
  position:absolute;left:0;right:0;bottom:0;height:16px;
  background:linear-gradient(180deg,#8A6C4B,#5F4730);
  box-shadow:0 -6px 18px rgba(0,0,0,.22);
}

/* ============================================================
   7. SECTION HEADERS
   ============================================================ */
.section{padding:clamp(34px,5vw,64px) 0}
.section-head{
  display:flex;align-items:flex-end;justify-content:space-between;gap:20px;
  margin-bottom:26px;
}
.section-title{font-size:clamp(1.35rem,2.4vw,1.75rem);font-weight:600}
.section-sub{margin-top:6px;font-size:14px;color:var(--muted)}
.section-tools{display:flex;align-items:center;gap:8px;flex:none}
.view-all{
  display:inline-flex;align-items:center;gap:6px;font-size:13.5px;font-weight:600;
  color:var(--brand-600);padding:8px 4px;border-radius:8px;
  transition:gap var(--dur-2) var(--ease), color var(--dur-2) var(--ease);
}
.view-all:hover{gap:11px;color:var(--brand)}
.view-all svg{width:15px;height:15px;stroke:currentColor;fill:none;stroke-width:2;stroke-linecap:round;stroke-linejoin:round}

/* ============================================================
   8. BOOK TRACK / CARDS
   ============================================================ */
.track{
  display:grid;grid-auto-flow:column;
  grid-auto-columns:minmax(178px,1fr);
  gap:22px;
  overflow-x:auto;scroll-snap-type:x mandatory;
  padding:4px 4px 12px;margin:-4px -4px -12px;
  scrollbar-width:none;
}
.track::-webkit-scrollbar{display:none}
.track > *{scroll-snap-align:start}

.book-card{display:flex;flex-direction:column;gap:12px;min-width:0}
.cover-wrap{
  position:relative;aspect-ratio:2/3;border-radius:10px;overflow:hidden;
  box-shadow:var(--shadow-md);background:var(--bg-elev);
  transition:transform var(--dur-3) var(--ease), box-shadow var(--dur-3) var(--ease);
}
a.cover-wrap{display:block}
.book-card:hover .cover-wrap{transform:translateY(-6px) rotate(-.7deg);box-shadow:var(--shadow-lg)}
.cover-wrap img{position:absolute;inset:0;width:100%;height:100%;object-fit:cover}

.cover{
  position:absolute;inset:0;display:grid;
  grid-template-rows:auto 1fr auto;
  align-items:center;justify-items:center;
  padding:15px 12px;text-align:center;overflow:hidden;
}
.cover::after{
  content:"";position:absolute;inset:0;pointer-events:none;
  background:repeating-linear-gradient(90deg,rgba(255,255,255,.055) 0 1px,transparent 1px 3px);
}
.cover-deco{
  position:absolute;left:50%;top:52%;width:76%;aspect-ratio:1;
  transform:translate(-50%,-50%);border-radius:50%;opacity:.2;filter:blur(1px);
}
.cover-kicker{font-size:8px;letter-spacing:.16em;text-transform:uppercase;opacity:.72;z-index:1}
.cover-title{
  position:relative;z-index:1;
  font-size:clamp(12px,1.15vw,15px);font-weight:700;
  line-height:1.14;letter-spacing:.03em;text-transform:uppercase;
  max-width:12ch;
}
.cover-author{font-size:9px;letter-spacing:.15em;text-transform:uppercase;opacity:.82;z-index:1}

.cover-tag{
  position:absolute;top:9px;left:9px;z-index:2;
  padding:4px 8px;border-radius:var(--r-pill);
  background:#fff;color:#191512;font-size:10.5px;font-weight:800;letter-spacing:.03em;
  box-shadow:var(--shadow-sm);
}
.wish-btn{
  position:absolute;top:8px;right:8px;z-index:2;
  width:32px;height:32px;border-radius:50%;display:grid;place-items:center;
  background:rgba(255,255,255,.9);color:#191512;backdrop-filter:blur(4px);
  transition:transform var(--dur-1) var(--ease), background var(--dur-2) var(--ease), color var(--dur-2) var(--ease);
}
.wish-btn svg{width:16px;height:16px;stroke:currentColor;fill:none;stroke-width:1.9;stroke-linecap:round;stroke-linejoin:round}
.wish-btn:hover{transform:scale(1.1)}
.wish-btn:active{transform:scale(.9)}
.wish-btn.is-on{background:#fff;color:#D64545}
.wish-btn.is-on svg{fill:#D64545}

.book-meta{display:flex;flex-direction:column;gap:5px;min-width:0}
.book-title{
  font-size:14px;font-weight:600;line-height:1.3;
  display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden;
}
.book-author{font-size:12.5px;color:var(--muted)}
.rating{display:flex;align-items:center;gap:5px;font-size:12px;color:var(--muted)}
.rating svg{width:13px;height:13px;fill:var(--brand);stroke:none}
.rating b{color:var(--ink-2);font-weight:600}
.price-row{display:flex;align-items:baseline;gap:8px;margin-top:2px;flex-wrap:wrap}
.price{font-size:14.5px;font-weight:700;letter-spacing:-.01em}
.price-old{font-size:12px;color:var(--muted);text-decoration:line-through}
.add-btn{
  margin-top:6px;width:100%;background:var(--bg-elev);
  border:1px solid var(--border);color:var(--ink);
  transition:background var(--dur-2) var(--ease), color var(--dur-2) var(--ease),
             border-color var(--dur-2) var(--ease), transform var(--dur-1) var(--ease);
}
.add-btn:hover{background:var(--ink);color:var(--bg);border-color:var(--ink)}
.add-btn.is-added{background:var(--success);color:#fff;border-color:var(--success)}

/* ============================================================
   9. CATEGORIES
   ============================================================ */
.cat-scroll{display:flex;gap:10px;overflow-x:auto;padding-bottom:6px;scrollbar-width:none}
.cat-scroll::-webkit-scrollbar{display:none}
.chip{
  flex:none;padding:11px 20px;border-radius:var(--r-pill);
  border:1px solid var(--border);background:var(--surface);
  font-size:13.5px;font-weight:500;color:var(--ink-2);
  transition:border-color var(--dur-2) var(--ease), color var(--dur-2) var(--ease),
             background var(--dur-2) var(--ease), transform var(--dur-1) var(--ease);
}
.chip:hover{border-color:var(--brand);color:var(--brand-600);background:var(--brand-soft);transform:translateY(-2px)}

/* ============================================================
   10. NEWSLETTER
   ============================================================ */
.newsletter{
  background:var(--ink);color:var(--bg-elev);
  border-radius:var(--r-xl);padding:clamp(28px,4vw,46px);
  display:grid;grid-template-columns:1fr 1fr;gap:28px;align-items:center;
}
[data-theme="dark"] .newsletter{background:#000;border:1px solid var(--border)}
.newsletter h2{font-size:clamp(1.3rem,2.3vw,1.7rem)}
.newsletter p{margin-top:9px;font-size:14px;opacity:.72;max-width:42ch}
.news-form{display:flex;gap:10px;flex-wrap:wrap}
.news-form input{
  flex:1 1 200px;min-width:0;padding:14px 18px;border-radius:var(--r-pill);
  border:1px solid rgba(255,255,255,.24);background:rgba(255,255,255,.08);
  color:#fff;font:inherit;font-size:14px;
  transition:border-color var(--dur-2) var(--ease), background var(--dur-2) var(--ease);
}
.news-form input::placeholder{color:rgba(255,255,255,.5)}
.news-form input:focus{outline:none;border-color:var(--brand);background:rgba(255,255,255,.13)}
.news-form .btn{background:var(--brand);color:#fff}
.news-form .btn:hover{background:#fff;color:#191512}

/* ============================================================
   11. FOOTER
   ============================================================ */
.site-footer{border-top:1px solid var(--border);margin-top:clamp(40px,6vw,80px);padding:clamp(36px,5vw,58px) 0 0}
.footer-grid{display:grid;grid-template-columns:1.5fr 1fr 1fr 1fr;gap:32px}
.footer-brand p{margin-top:14px;font-size:13.5px;color:var(--muted);max-width:32ch;line-height:1.65}
.footer-col h4{font-size:12px;letter-spacing:.14em;text-transform:uppercase;color:var(--muted);font-weight:700;margin-bottom:14px}
.footer-col li + li{margin-top:10px}
.footer-col a{font-size:13.5px;color:var(--ink-2);transition:color var(--dur-2) var(--ease)}
.footer-col a:hover{color:var(--brand-600)}
.footer-bottom{
  margin-top:clamp(30px,4vw,48px);padding:20px 0;
  border-top:1px solid var(--border);
  display:flex;justify-content:space-between;gap:16px;flex-wrap:wrap;
  font-size:12.5px;color:var(--muted);
}

/* ============================================================
   12. OVERLAYS: SCRIM, SEARCH, DRAWERS, MODAL
   ============================================================ */
.overlay{
  position:fixed;inset:0;z-index:var(--z-modal);
  opacity:0;visibility:hidden;
  transition:opacity var(--dur-2) var(--ease), visibility var(--dur-2) var(--ease);
}
.overlay.open{opacity:1;visibility:visible}
.scrim{position:absolute;inset:0;background:rgba(18,14,10,.5);backdrop-filter:blur(2px)}

/* Search */
.search-panel{
  position:relative;z-index:1;
  width:min(880px,100%);margin:0 auto;padding:0 16px;
  transform:translateY(-18px);opacity:0;
  transition:transform var(--dur-3) var(--ease), opacity var(--dur-3) var(--ease);
}
.overlay.open .search-panel{transform:none;opacity:1}
.search-bar{
  display:flex;align-items:center;gap:10px;
  background:var(--surface);border:1px solid var(--border);
  border-radius:var(--r-pill);padding:8px 8px 8px 20px;margin-top:14px;
  box-shadow:var(--shadow-lg);
}
.search-bar > svg{width:20px;height:20px;stroke:var(--muted);fill:none;stroke-width:1.8;stroke-linecap:round;stroke-linejoin:round;flex:none}
.search-bar input{
  flex:1;min-width:0;border:0;background:none;font:inherit;font-size:15.5px;color:var(--ink);padding:10px 0;
}
.search-bar input:focus{outline:none}
.search-results{
  background:var(--surface);border:1px solid var(--border);border-radius:var(--r-lg);
  margin-top:12px;max-height:min(58vh,520px);overflow-y:auto;box-shadow:var(--shadow-lg);
}
.search-row{
  display:flex;align-items:center;gap:14px;padding:12px 16px;
  transition:background var(--dur-2) var(--ease);
}
.search-row + .search-row{border-top:1px solid var(--border)}
.search-row:hover{background:var(--bg-elev)}
.mini-cover{
  width:38px;height:56px;border-radius:5px;flex:none;position:relative;overflow:hidden;
  display:grid;place-items:center;text-align:center;
  font-size:6.5px;font-weight:700;letter-spacing:.04em;text-transform:uppercase;
  padding:4px;line-height:1.1;box-shadow:var(--shadow-sm);
}
.search-row-info{min-width:0;flex:1}
.search-row-info h4{font-size:14px;font-weight:600;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
.search-row-info span{font-size:12.5px;color:var(--muted)}
.search-row .price{font-size:13.5px;flex:none}
.search-empty{padding:32px 20px;text-align:center;color:var(--muted);font-size:14px}
.search-label{
  padding:14px 16px 8px;font-size:11px;font-weight:700;letter-spacing:.14em;
  text-transform:uppercase;color:var(--muted);
}

/* Drawers */
.drawer{
  position:absolute;top:0;right:0;bottom:0;z-index:1;
  width:min(420px,100%);background:var(--surface);
  display:flex;flex-direction:column;
  transform:translateX(100%);
  transition:transform var(--dur-3) var(--ease);
  box-shadow:var(--shadow-lg);
}
.overlay.open .drawer{transform:none}
.drawer-head{
  display:flex;align-items:center;justify-content:space-between;gap:12px;
  padding:18px 20px;border-bottom:1px solid var(--border);flex:none;
}
.drawer-head h2{font-size:16px;font-weight:600}
.drawer-body{flex:1;overflow-y:auto;padding:16px 20px}
.drawer-foot{flex:none;border-top:1px solid var(--border);padding:18px 20px}

.line-item{display:flex;gap:14px;padding:12px 0}
.line-item + .line-item{border-top:1px solid var(--border)}
.line-item .mini-cover{width:52px;height:76px;font-size:7.5px}
.line-info{flex:1;min-width:0;display:flex;flex-direction:column;gap:6px}
.line-info h4{font-size:13.5px;font-weight:600;line-height:1.3}
.line-info .book-author{font-size:12px}
.qty{
  display:inline-flex;align-items:center;gap:2px;
  border:1px solid var(--border);border-radius:var(--r-pill);padding:2px;
  width:fit-content;
}
.qty button{
  width:26px;height:26px;border-radius:50%;display:grid;place-items:center;
  font-size:15px;line-height:1;color:var(--ink-2);
  transition:background var(--dur-2) var(--ease);
}
.qty button:hover{background:var(--hover)}
.qty span{min-width:24px;text-align:center;font-size:13px;font-weight:600}
.line-right{display:flex;flex-direction:column;align-items:flex-end;justify-content:space-between;gap:8px;flex:none}
.line-remove{font-size:12px;color:var(--muted);transition:color var(--dur-2) var(--ease)}
.line-remove:hover{color:var(--danger)}
.subtotal{display:flex;justify-content:space-between;align-items:baseline;margin-bottom:6px}
.subtotal span{font-size:14px;color:var(--muted)}
.subtotal b{font-size:19px;font-weight:700}
.drawer-note{font-size:12px;color:var(--muted);margin-bottom:14px}
.empty-state{text-align:center;padding:56px 20px;color:var(--muted)}
.empty-state svg{width:44px;height:44px;margin:0 auto 14px;stroke:var(--border-strong);fill:none;stroke-width:1.4;stroke-linecap:round;stroke-linejoin:round}
.empty-state strong{display:block;color:var(--ink);font-size:15px;margin-bottom:6px}
.empty-state p{font-size:13.5px}

/* Modal */
.modal{
  position:relative;z-index:1;width:min(420px,100%);margin:auto;
  background:var(--surface);border-radius:var(--r-lg);padding:28px;
  box-shadow:var(--shadow-lg);
  transform:scale(.96) translateY(8px);opacity:0;
  transition:transform var(--dur-3) var(--ease), opacity var(--dur-3) var(--ease);
}
.overlay.open .modal{transform:none;opacity:1}
.overlay.center{display:grid;place-items:center;padding:16px}
.modal h2{font-size:19px;margin-bottom:6px}
.modal .muted{font-size:13.5px;color:var(--muted);margin-bottom:20px}
.field{margin-bottom:14px}
.field label{display:block;font-size:12.5px;font-weight:600;color:var(--ink-2);margin-bottom:6px}
.field input{
  width:100%;padding:12px 14px;border-radius:var(--r-sm);
  border:1px solid var(--border);background:var(--bg-elev);color:var(--ink);
  font:inherit;font-size:14px;
  transition:border-color var(--dur-2) var(--ease), box-shadow var(--dur-2) var(--ease);
}
.field input:focus{
  outline:none;border-color:var(--brand);
  box-shadow:0 0 0 3px rgba(224,138,46,.18);
}
.modal .btn{width:100%;margin-top:6px}
.modal-note{margin-top:14px;font-size:12px;color:var(--muted);text-align:center}

/* ============================================================
   13. TOASTS
   ============================================================ */
.toasts{
  position:fixed;top:calc(var(--header-h) + 14px);right:16px;z-index:var(--z-toast);
  display:flex;flex-direction:column;gap:10px;
  width:min(370px, calc(100% - 32px));
  pointer-events:none;
}
.toast{
  pointer-events:auto;position:relative;overflow:hidden;
  display:flex;align-items:flex-start;gap:11px;
  padding:13px 14px 15px;border-radius:var(--r-md);
  background:var(--surface);border:1px solid var(--border);
  box-shadow:var(--shadow-lg);
  animation:toastIn var(--dur-3) var(--ease);
}
.toast.out{animation:toastOut var(--dur-2) var(--ease) forwards}
@keyframes toastIn{from{transform:translateX(24px);opacity:0}to{transform:none;opacity:1}}
@keyframes toastOut{to{transform:translateX(24px);opacity:0}}
.toast-icon{width:20px;height:20px;flex:none;margin-top:1px}
.toast-icon svg{width:20px;height:20px;stroke:currentColor;fill:none;stroke-width:2;stroke-linecap:round;stroke-linejoin:round}
.toast-success .toast-icon{color:var(--success)}
.toast-error .toast-icon{color:var(--danger)}
.toast-warning .toast-icon{color:var(--warn)}
.toast-info .toast-icon{color:var(--info)}
.toast-body{flex:1;min-width:0;font-size:13.5px;line-height:1.45;color:var(--ink)}
.toast-close{
  flex:none;width:22px;height:22px;border-radius:6px;display:grid;place-items:center;
  color:var(--muted);font-size:17px;line-height:1;
  transition:background var(--dur-2) var(--ease), color var(--dur-2) var(--ease);
}
.toast-close:hover{background:var(--hover);color:var(--ink)}
.toast-bar{
  position:absolute;left:0;bottom:0;height:2px;width:100%;
  background:currentColor;opacity:.35;transform-origin:left;
  animation:shrink var(--d,4s) linear forwards;
}
.toast-success .toast-bar{color:var(--success)}
.toast-error .toast-bar{color:var(--danger)}
.toast-warning .toast-bar{color:var(--warn)}
.toast-info .toast-bar{color:var(--info)}
@keyframes shrink{to{transform:scaleX(0)}}

/* ============================================================
   14. MOBILE DRAWER (navigation)
   ============================================================ */
.mobile-drawer{
  position:absolute;top:0;left:0;bottom:0;z-index:1;
  width:min(320px,86%);background:var(--surface);
  display:flex;flex-direction:column;
  transform:translateX(-100%);
  transition:transform var(--dur-3) var(--ease);
  box-shadow:var(--shadow-lg);
}
.overlay.open .mobile-drawer{transform:none}
.mobile-nav{padding:10px 12px;overflow-y:auto;flex:1}
.mobile-nav a{
  display:block;padding:13px 14px;border-radius:var(--r-sm);
  font-size:15px;font-weight:500;color:var(--ink-2);
  transition:background var(--dur-2) var(--ease), color var(--dur-2) var(--ease);
}
.mobile-nav a:hover{background:var(--hover);color:var(--ink)}
.mobile-nav a.is-active{color:var(--brand-600);font-weight:600;background:var(--brand-soft)}
.mobile-tools{border-top:1px solid var(--border);padding:14px 16px;display:flex;flex-direction:column;gap:10px}
.mobile-tools button{
  display:flex;align-items:center;gap:10px;padding:11px 12px;border-radius:var(--r-sm);
  font-size:14px;font-weight:500;color:var(--ink-2);
  transition:background var(--dur-2) var(--ease);
}
.mobile-tools button:hover{background:var(--hover)}
.mobile-tools svg{width:18px;height:18px;stroke:currentColor;fill:none;stroke-width:1.8;stroke-linecap:round;stroke-linejoin:round}

/* ============================================================
   15. RESPONSIVE
   ============================================================ */
@media (max-width:1080px){
  .main-nav a{padding:9px 9px;font-size:13.5px}
  .brand-name{font-size:17px}
}
@media (max-width:960px){
  .main-nav{display:none}
  .menu-btn{display:inline-grid}
  .header-inner{gap:10px}
  .brand{margin-inline:auto}
  .header-actions{margin-left:0}
  .hero-grid{grid-template-columns:1fr;gap:32px}
  .hero-art{order:-1;min-height:270px;border-radius:150px 150px 22px 22px}
  .hero-title{max-width:none}
  .footer-grid{grid-template-columns:1fr 1fr;gap:28px}
  .newsletter{grid-template-columns:1fr}
}
@media (max-width:720px){
  .track{
    grid-auto-flow:row;grid-template-columns:repeat(2,minmax(0,1fr));
    overflow:visible;gap:18px 14px;
  }
  .section-tools .track-arrow{display:none}
  .cover-title{font-size:12.5px}
}
@media (max-width:640px){
  .header-actions #wishBtn,
  .header-actions #themeBtn{display:none}
  .announce-msg .announce-long{display:none}
  .announce-short{display:inline}
  .announce{font-size:11.5px}
  .toasts{
    top:12px;left:12px;right:12px;width:auto;
    align-items:stretch;
  }
  .footer-grid{grid-template-columns:1fr 1fr}
  .footer-brand{grid-column:1/-1}
}
@media (max-width:420px){
  .brand-name{font-size:15px}
  .brand-mark{width:30px;height:30px}
  .icon-btn{width:38px;height:38px}
  .footer-grid{grid-template-columns:1fr}
}

/* ============================================================
   16. REDUCED MOTION
   ============================================================ */
@media (prefers-reduced-motion: reduce){
  *,*::before,*::after{
    animation-duration:.001ms !important;
    animation-iteration-count:1 !important;
    transition-duration:.001ms !important;
    scroll-behavior:auto !important;
  }
  .off-ring{stroke-dashoffset:0 !important}
}

/* ============================================================
   17. LEGACY UTILITIES (used by other storefront/admin pages)
   ============================================================ */
.muted{color:var(--muted)}
.grid{display:grid;gap:22px}
.grid-4{grid-template-columns:repeat(4,minmax(0,1fr))}
.card{background:var(--surface);border:1px solid var(--border);border-radius:var(--r-md);overflow:hidden;box-shadow:var(--shadow-sm)}
.book-cover{aspect-ratio:2/3;background:linear-gradient(160deg,#EBDCC6,#C9AE8A);display:grid;place-items:center;padding:18px;text-align:center;font-weight:700;color:#2a2118}
.book-body{padding:14px}
.auth-wrap{max-width:520px;margin:48px auto;padding:28px;background:var(--surface);border:1px solid var(--border);border-radius:20px;box-shadow:var(--shadow-sm)}
.badge{display:inline-flex;padding:3px 10px;border-radius:999px;font-size:12px;font-weight:600;border:1px solid currentColor}
.field select,.field textarea{width:100%;padding:11px 13px;border-radius:12px;border:1px solid var(--border-strong);background:var(--surface);color:var(--ink);font:inherit;font-size:14px}
table{width:100%;border-collapse:collapse}
th,td{padding:11px 10px;border-bottom:1px solid var(--border);text-align:left;font-size:14px}
th{color:var(--muted);font-weight:600}
.alert{padding:12px 14px;border-radius:12px;margin-bottom:16px;font-size:14px}
.alert-success{background:#eaf7ef;color:#1c7a43}
.alert-error{background:#fdecea;color:#b3261e}
@media (max-width:1000px){ .grid-4{grid-template-columns:repeat(2,minmax(0,1fr))} }
@media (max-width:640px){ .grid-4{grid-template-columns:1fr} }
</style>
@stack('styles')
</head>

<body id="top">
<a class="skip" href="#main" data-i18n="a11y.skip">Skip to content</a>

<!-- ================= ANNOUNCEMENT BAR ================= -->
<div class="announce">
  <div class="container announce-inner">
    <div class="announce-msg">
      <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 7h11v10H3z"/><path d="M14 10h4l3 3v4h-7z"/><circle cx="7" cy="18" r="2"/><circle cx="17.5" cy="18" r="2"/></svg>
      <span class="announce-long" data-i18n="announce">Free delivery on orders above TZS 100,000 — nationwide</span>
      <span class="announce-short" data-i18n="announceShort">Free delivery over TZS 100,000</span>
    </div>
    <div class="lang-switch" role="group" aria-label="Language / Lugha">
      <button type="button" data-lang="en" class="is-active">EN</button>
      <button type="button" data-lang="sw">SW</button>
    </div>
  </div>
</div>

<!-- ================= HEADER ================= -->
<header class="site-header" id="siteHeader">
  <div class="container header-inner">
    <button class="icon-btn menu-btn" id="menuBtn" aria-label="Open menu" data-i18n-aria="aria.menu" aria-expanded="false" aria-controls="menuOverlay">
      <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 6h18M3 12h18M3 18h18"/></svg>
    </button>

    <a class="brand" href="{{ route('home') }}" aria-label="NAKALA SUPPLY">
      <span class="brand-mark" aria-hidden="true">
        <svg viewBox="0 0 24 24"><path d="M4 5.5A2.5 2.5 0 0 1 6.5 3H19v15H6.5A2.5 2.5 0 0 0 4 20.5z"/><path d="M4 20.5A2.5 2.5 0 0 1 6.5 18H19v3H6.5A2.5 2.5 0 0 1 4 20.5z"/></svg>
      </span>
      <span class="brand-name">Nakala <span class="thin">Supply</span></span>
    </a>

    <nav class="main-nav" aria-label="Main">
      <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'is-active' : '' }}" data-i18n="nav.home">Home</a>
      <a href="{{ route('home') }}#bestsellers" data-i18n="nav.promotions">Promotions</a>
      <a href="{{ route('books.index') }}" class="{{ request()->routeIs('books.*') ? 'is-active' : '' }}" data-i18n="nav.books">Books</a>
      <a href="{{ route('books.index') }}#categories" data-i18n="nav.ebooks">Ebooks</a>
      <a href="{{ route('books.index') }}#categories" data-i18n="nav.audiobooks">Audiobooks</a>
      <a href="{{ route('books.index') }}#categories" data-i18n="nav.podcasts">Podcasts</a>
      <a href="{{ route('books.index') }}#categories" data-i18n="nav.games">Games</a>
    </nav>

    <div class="header-actions">
      <button class="icon-btn" id="searchBtn" aria-label="Search" data-i18n-aria="aria.search">
        <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg>
      </button>
      <button class="icon-btn" id="wishBtn" aria-label="Wishlist" data-i18n-aria="aria.wishlist">
        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 20s-7-4.4-7-9.3A3.9 3.9 0 0 1 12 7.9 3.9 3.9 0 0 1 19 10.7C19 15.6 12 20 12 20z"/></svg>
        <span class="count" id="wishCount" hidden>0</span>
      </button>
      <button class="icon-btn" id="cartBtn" aria-label="Cart" data-i18n-aria="aria.cart">
        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 5h2l2.2 10.2A2 2 0 0 0 10.2 17h7.4a2 2 0 0 0 2-1.6L21 8H6.4"/><circle cx="10" cy="20" r="1.4"/><circle cx="17.6" cy="20" r="1.4"/></svg>
        <span class="count" id="cartCount" hidden>0</span>
      </button>
      <div class="account-wrap">
        <button class="icon-btn" id="accountBtn" aria-label="Account" data-i18n-aria="aria.account" aria-haspopup="true" aria-expanded="false" @auth data-account-url="{{ route('admin.dashboard') }}" @endauth>
          <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="8.5" r="3.6"/><path d="M4.5 20a7.5 7.5 0 0 1 15 0"/></svg>
        </button>
        @guest
        <div class="account-menu" id="accountMenu" role="menu" hidden>
          <a class="btn btn-primary" role="menuitem" href="{{ route('login') }}" data-i18n="acct.login">Login</a>
          <a class="btn btn-outline" role="menuitem" href="{{ route('register') }}" data-i18n="acct.register">Register</a>
        </div>
        @endguest
      </div>
      <button class="icon-btn" id="themeBtn" aria-label="Toggle theme" data-i18n-aria="aria.theme">
        <svg id="themeIcon" viewBox="0 0 24 24" aria-hidden="true"><path d="M21 12.8A8.4 8.4 0 1 1 11.2 3a6.6 6.6 0 0 0 9.8 9.8z"/></svg>
      </button>
    </div>
  </div>
</header>

<main id="main">
  @if(session('success'))<div class="container" style="padding-top:16px"><div class="alert alert-success">{{ session('success') }}</div></div>@endif
  @if($errors->any())<div class="container" style="padding-top:16px"><div class="alert alert-error">{{ $errors->first() }}</div></div>@endif
  @yield('content')
</main>

<!-- ================= FOOTER ================= -->
<footer class="site-footer">
  <div class="container">
    <div class="footer-grid">
      <div class="footer-brand">
        <a class="brand" href="{{ route('home') }}" aria-label="NAKALA SUPPLY">
          <span class="brand-mark" aria-hidden="true">
            <svg viewBox="0 0 24 24"><path d="M4 5.5A2.5 2.5 0 0 1 6.5 3H19v15H6.5A2.5 2.5 0 0 0 4 20.5z"/><path d="M4 20.5A2.5 2.5 0 0 1 6.5 18H19v3H6.5A2.5 2.5 0 0 1 4 20.5z"/></svg>
          </span>
          <span class="brand-name">Nakala <span class="thin">Supply</span></span>
        </a>
        <p data-i18n="foot.about">A Tanzanian bookstore for printed and digital publications — academic, fiction, religious, professional and more.</p>
      </div>

      <div class="footer-col">
        <h4 data-i18n="foot.shop">Shop</h4>
        <ul>
          <li><a href="{{ route('books.index') }}" data-i18n="nav.books">Books</a></li>
          <li><a href="{{ route('books.index') }}#categories" data-i18n="nav.ebooks">Ebooks</a></li>
          <li><a href="{{ route('books.index') }}#categories" data-i18n="nav.audiobooks">Audiobooks</a></li>
          <li><a href="{{ route('home') }}#bestsellers" data-i18n="nav.promotions">Promotions</a></li>
        </ul>
      </div>

      <div class="footer-col">
        <h4 data-i18n="foot.support">Support</h4>
        <ul>
          <li><a href="{{ route('home') }}" data-i18n="foot.track">Track order</a></li>
          <li><a href="{{ route('home') }}" data-i18n="foot.returns">Returns</a></li>
          <li><a href="{{ route('home') }}" data-i18n="foot.delivery">Delivery info</a></li>
          <li><a href="{{ route('home') }}" data-i18n="foot.contact">Contact us</a></li>
        </ul>
      </div>

      <div class="footer-col">
        <h4 data-i18n="foot.company">Company</h4>
        <ul>
          <li><a href="{{ route('home') }}" data-i18n="foot.aboutus">About us</a></li>
          <li><a href="{{ route('home') }}" data-i18n="foot.terms">Terms</a></li>
          <li><a href="{{ route('home') }}" data-i18n="foot.privacy">Privacy</a></li>
        </ul>
      </div>
    </div>

    <div class="footer-bottom">
      <span data-i18n="foot.rights">© {{ date('Y') }} Nakala Supply. All rights reserved.</span>
      <span data-i18n="foot.pay">Mobile money · Bank transfer · Cash on delivery</span>
    </div>
  </div>
</footer>

<!-- ================= MOBILE MENU ================= -->
<div class="overlay" id="menuOverlay" aria-hidden="true">
  <div class="scrim" data-close></div>
  <div class="mobile-drawer" role="dialog" aria-modal="true" aria-label="Menu">
    <div class="drawer-head">
      <h2 data-i18n="menu.title">Menu</h2>
      <button class="icon-btn" data-close aria-label="Close" data-i18n-aria="aria.close">
        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 6l12 12M18 6 6 18"/></svg>
      </button>
    </div>
    <nav class="mobile-nav" aria-label="Mobile">
      <a href="{{ route('home') }}" class="is-active" data-close data-i18n="nav.home">Home</a>
      <a href="{{ route('home') }}#bestsellers" data-close data-i18n="nav.promotions">Promotions</a>
      <a href="{{ route('books.index') }}" data-close data-i18n="nav.books">Books</a>
      <a href="{{ route('books.index') }}#categories" data-close data-i18n="nav.ebooks">Ebooks</a>
      <a href="{{ route('books.index') }}#categories" data-close data-i18n="nav.audiobooks">Audiobooks</a>
      <a href="{{ route('books.index') }}#categories" data-close data-i18n="nav.podcasts">Podcasts</a>
      <a href="{{ route('books.index') }}#categories" data-close data-i18n="nav.games">Games</a>
    </nav>
    <div class="mobile-tools">
      <button type="button" id="wishMobile">
        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 20s-7-4.4-7-9.3A3.9 3.9 0 0 1 12 7.9 3.9 3.9 0 0 1 19 10.7C19 15.6 12 20 12 20z"/></svg>
        <span data-i18n="aria.wishlist">Wishlist</span>
      </button>
      <button type="button" id="themeMobile">
        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M21 12.8A8.4 8.4 0 1 1 11.2 3a6.6 6.6 0 0 0 9.8 9.8z"/></svg>
        <span data-i18n="aria.theme">Toggle theme</span>
      </button>
    </div>
  </div>
</div>

<!-- ================= SEARCH ================= -->
<div class="overlay" id="searchOverlay" aria-hidden="true">
  <div class="scrim" data-close></div>
  <div class="search-panel" role="dialog" aria-modal="true" aria-label="Search">
    <div class="search-bar">
      <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg>
      <input id="searchInput" type="search" autocomplete="off" data-i18n-ph="search.ph" placeholder="Search books, authors, ISBN…">
      <button class="icon-btn" data-close aria-label="Close" data-i18n-aria="aria.close">
        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 6l12 12M18 6 6 18"/></svg>
      </button>
    </div>
    <div class="search-results" id="searchResults"></div>
  </div>
</div>

<!-- ================= CART DRAWER ================= -->
<div class="overlay" id="cartOverlay" aria-hidden="true">
  <div class="scrim" data-close></div>
  <aside class="drawer" role="dialog" aria-modal="true" aria-label="Cart">
    <div class="drawer-head">
      <h2 data-i18n="cart.title">Your cart</h2>
      <button class="icon-btn" data-close aria-label="Close" data-i18n-aria="aria.close">
        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 6l12 12M18 6 6 18"/></svg>
      </button>
    </div>
    <div class="drawer-body" id="cartBody"></div>
    <div class="drawer-foot">
      <div class="subtotal">
        <span data-i18n="cart.subtotal">Subtotal</span>
        <b id="cartTotal">TZS 0</b>
      </div>
      <p class="drawer-note" data-i18n="cart.delivery">Delivery calculated at checkout</p>
      <a class="btn btn-soft" id="checkoutBtn" href="{{ route('checkout.index') }}" style="width:100%" data-i18n="cart.checkout">Checkout</a>
    </div>
  </aside>
</div>

<!-- ================= WISHLIST DRAWER ================= -->
<div class="overlay" id="wishOverlay" aria-hidden="true">
  <div class="scrim" data-close></div>
  <aside class="drawer" role="dialog" aria-modal="true" aria-label="Wishlist">
    <div class="drawer-head">
      <h2 data-i18n="wish.title">Wishlist</h2>
      <button class="icon-btn" data-close aria-label="Close" data-i18n-aria="aria.close">
        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 6l12 12M18 6 6 18"/></svg>
      </button>
    </div>
    <div class="drawer-body" id="wishBody"></div>
  </aside>
</div>

<!-- ================= TOASTS ================= -->
<div class="toasts" id="toasts" role="status" aria-live="polite" aria-atomic="false"></div>

<script>
window.NAKALA = { books: @json($cartBooks ?? []) };
</script>
<script>
(function () {
  "use strict";

  /* ==========================================================
     i18n
     ========================================================== */
  const I18N = {
    en: {
      "a11y.skip": "Skip to content",
      "announce": "Free delivery on orders above TZS 100,000 — nationwide",
      "announceShort": "Free delivery over TZS 100,000",
      "nav.home": "Home", "nav.promotions": "Promotions", "nav.books": "Books",
      "nav.ebooks": "Ebooks", "nav.audiobooks": "Audiobooks",
      "nav.podcasts": "Podcasts", "nav.games": "Games",
      "aria.menu": "Open menu", "aria.search": "Search", "aria.wishlist": "Wishlist",
      "aria.cart": "Cart", "aria.account": "Account", "aria.theme": "Toggle theme",
      "aria.close": "Close", "aria.prev": "Previous", "aria.next": "Next",
      "menu.title": "Menu",

      "hero.eyebrow": "Bookstore Nakala Supply",
      "hero.t1": "Best sellers with",
      "hero.off": "40% off",
      "hero.t2": " + free shipping",
      "hero.cta": "BUY NOW",
      "hero.b1": "Only until 11/12",
      "hero.b2": "Online purchases only",
      "hero.fine": "*Valid for purchases over TZS 100,000",

      "best.title": "Best sellers",
      "best.sub": "Hand-picked titles our readers can’t put down",
      "best.all": "View all",

      "cat.title": "Browse by category",

      "card.add": "Add to cart",
      "card.added": "Added",
      "card.wishAdd": "Save to wishlist",
      "card.wishRemove": "Remove from wishlist",

      "news.title": "Join the reading list",
      "news.text": "New arrivals, offers and staff picks — once a week.",
      "news.ph": "Your email address",
      "news.btn": "Subscribe",
      "news.ok": "You’re subscribed. Karibu!",
      "news.err": "Please enter a valid email address.",

      "foot.about": "A Tanzanian bookstore for printed and digital publications — academic, fiction, religious, professional and more.",
      "foot.shop": "Shop", "foot.support": "Support", "foot.company": "Company",
      "foot.track": "Track order", "foot.returns": "Returns",
      "foot.delivery": "Delivery info", "foot.contact": "Contact us",
      "foot.aboutus": "About us", "foot.terms": "Terms", "foot.privacy": "Privacy",
      "foot.rights": "© 2025 Nakala Supply. All rights reserved.",
      "foot.pay": "Mobile money · Bank transfer · Cash on delivery",

      "cart.title": "Your cart",
      "cart.empty": "Your cart is empty.",
      "cart.emptySub": "Add a book and it will show up here.",
      "cart.subtotal": "Subtotal",
      "cart.delivery": "Delivery calculated at checkout",
      "cart.checkout": "Checkout",
      "cart.remove": "Remove",
      "cart.items": "items",

      "wish.title": "Wishlist",
      "wish.empty": "Nothing saved yet.",
      "wish.emptySub": "Tap the heart on a book cover to save it.",

      "search.ph": "Search books, authors, ISBN…",
      "search.empty": "No matches. Try another title or author.",
      "search.label": "Results",

      "acct.login": "Login",
      "acct.register": "Register",

      "toast.added": "{title} added to cart",
      "toast.removed": "Removed from cart",
      "toast.wish": "Saved to wishlist",
      "toast.unwish": "Removed from wishlist",
      "toast.demo": "Demo only — checkout isn’t connected in this preview.",
      "toast.theme": "Theme updated"
    },

    sw: {
      "a11y.skip": "Ruka hadi maudhui",
      "announce": "Usafirishaji bure kwa oda zaidi ya TZS 100,000 — nchini kote",
      "announceShort": "Usafirishaji bure zaidi ya TZS 100,000",
      "nav.home": "Mwanzo", "nav.promotions": "Matangazo", "nav.books": "Vitabu",
      "nav.ebooks": "Vitabu pepe", "nav.audiobooks": "Vitabu vya sauti",
      "nav.podcasts": "Podikasti", "nav.games": "Michezo",
      "aria.menu": "Fungua menyu", "aria.search": "Tafuta", "aria.wishlist": "Vilivyohifadhiwa",
      "aria.cart": "Kikapu", "aria.account": "Akaunti", "aria.theme": "Badilisha mandhari",
      "aria.close": "Funga", "aria.prev": "Nyuma", "aria.next": "Mbele",
      "menu.title": "Menyu",

      "hero.eyebrow": "Duka la Vitabu Nakala Supply",
      "hero.t1": "Vitabu vinavyouzwa zaidi kwa",
      "hero.off": "punguzo 40%",
      "hero.t2": " + usafirishaji bure",
      "hero.cta": "NUNUA SASA",
      "hero.b1": "Hadi tarehe 11/12",
      "hero.b2": "Manunuzi ya mtandaoni pekee",
      "hero.fine": "*Inatumika kwa manunuzi zaidi ya TZS 100,000",

      "best.title": "Vinavyouzwa zaidi",
      "best.sub": "Vitabu vilivyochaguliwa na wasomaji wetu",
      "best.all": "Ona vyote",

      "cat.title": "Vinjari kwa kundi",

      "card.add": "Weka kwenye kikapu",
      "card.added": "Imeongezwa",
      "card.wishAdd": "Hifadhi",
      "card.wishRemove": "Ondoa kwenye vilivyohifadhiwa",

      "news.title": "Jiunge na orodha ya wasomaji",
      "news.text": "Vitabu vipya, ofa na mapendekezo — mara moja kwa wiki.",
      "news.ph": "Barua pepe yako",
      "news.btn": "Jiandikishe",
      "news.ok": "Umejiandikisha. Karibu!",
      "news.err": "Tafadhali weka barua pepe sahihi.",

      "foot.about": "Duka la vitabu la Kitanzania kwa machapisho ya karatasi na kidijitali — taaluma, hadithi, dini, taaluma na zaidi.",
      "foot.shop": "Duka", "foot.support": "Msaada", "foot.company": "Kampuni",
      "foot.track": "Fuatilia oda", "foot.returns": "Marejesho",
      "foot.delivery": "Taarifa za usafirishaji", "foot.contact": "Wasiliana nasi",
      "foot.aboutus": "Kuhusu sisi", "foot.terms": "Masharti", "foot.privacy": "Faragha",
      "foot.rights": "© 2025 Nakala Supply. Haki zote zimehifadhiwa.",
      "foot.pay": "Pesa za simu · Benki · Malipo cash on delivery",

      "cart.title": "Kikapu chako",
      "cart.empty": "Kikapu chako ni tupu.",
      "cart.emptySub": "Ongeza kitabu na kitaonekana hapa.",
      "cart.subtotal": "Jumla ndogo",
      "cart.delivery": "Usafirishaji huhesabiwa wakati wa malipo",
      "cart.checkout": "Nenda kwa malipo",
      "cart.remove": "Ondoa",
      "cart.items": "vitu",

      "wish.title": "Vilivyohifadhiwa",
      "wish.empty": "Hakuna kilichohifadhiwa bado.",
      "wish.emptySub": "Gusa moyo kwenye jalada la kitabu ili kuhifadhi.",

      "search.ph": "Tafuta vitabu, waandishi, ISBN…",
      "search.empty": "Hakuna matokeo. Jaribu jina lingine.",
      "search.label": "Matokeo",

      "acct.login": "Ingia",
      "acct.register": "Jisajili",

      "toast.added": "{title} imeongezwa kwenye kikapu",
      "toast.removed": "Imeondolewa kwenye kikapu",
      "toast.wish": "Imehifadhiwa",
      "toast.unwish": "Imeondolewa kwenye vilivyohifadhiwa",
      "toast.demo": "Onyesho pekee — malipo hayajaunganishwa kwenye toleo hili.",
      "toast.theme": "Mandhari imebadilishwa"
    }
  };

  /* ==========================================================
     DATA (server-rendered books, provided by the page)
     ========================================================== */
  const BOOKS = (window.NAKALA && window.NAKALA.books) || [];

  /* ==========================================================
     STATE
     ========================================================== */
  const STORE = {
    lang: "nakala:lang",
    theme: "nakala:theme",
    cart: "nakala:cart",
    wish: "nakala:wish"
  };

  const state = {
    lang: localStorage.getItem(STORE.lang) || "en",
    theme: localStorage.getItem(STORE.theme) ||
      (window.matchMedia && window.matchMedia("(prefers-color-scheme: dark)").matches ? "dark" : "light"),
    cart: safeParse(localStorage.getItem(STORE.cart), {}),
    wish: safeParse(localStorage.getItem(STORE.wish), [])
  };

  function safeParse(raw, fallback) {
    try { return raw ? JSON.parse(raw) : fallback; }
    catch (e) { return fallback; }
  }

  const $ = (sel, root) => (root || document).querySelector(sel);
  const $$ = (sel, root) => Array.prototype.slice.call((root || document).querySelectorAll(sel));

  function t(key) {
    const dict = I18N[state.lang] || I18N.en;
    return dict[key] != null ? dict[key] : (I18N.en[key] != null ? I18N.en[key] : key);
  }

  function money(n) {
    return "TZS " + Number(n).toLocaleString("en-US");
  }

  function persist() {
    localStorage.setItem(STORE.cart, JSON.stringify(state.cart));
    localStorage.setItem(STORE.wish, JSON.stringify(state.wish));
    localStorage.setItem(STORE.lang, state.lang);
    localStorage.setItem(STORE.theme, state.theme);
  }

  function bookById(id) {
    return BOOKS.filter(function (b) { return String(b.id) === String(id); })[0] || null;
  }

  /* ==========================================================
     ICONS
     ========================================================== */
  const ICONS = {
    success: '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg>',
    error: '<svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 8v5M12 16.2v.1"/></svg>',
    warning: '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3.5 2.6 20h18.8z"/><path d="M12 9.5v5M12 17.4v.1"/></svg>',
    info: '<svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 11v5M12 7.8v.1"/></svg>',
    star: '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="m12 2.6 2.9 5.9 6.5.9-4.7 4.6 1.1 6.5-5.8-3-5.8 3 1.1-6.5L2.6 9.4l6.5-.9z"/></svg>',
    heart: '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 20s-7-4.4-7-9.3A3.9 3.9 0 0 1 12 7.9 3.9 3.9 0 0 1 19 10.7C19 15.6 12 20 12 20z"/></svg>',
    cartEmpty: '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 5h2l2.2 10.2A2 2 0 0 0 10.2 17h7.4a2 2 0 0 0 2-1.6L21 8H6.4"/><circle cx="10" cy="20" r="1.4"/><circle cx="17.6" cy="20" r="1.4"/></svg>',
    heartEmpty: '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 20s-7-4.4-7-9.3A3.9 3.9 0 0 1 12 7.9 3.9 3.9 0 0 1 19 10.7C19 15.6 12 20 12 20z"/></svg>'
  };

  /* ==========================================================
     TOASTS
     ========================================================== */
  const toastHost = $("#toasts");
  const TOAST_MS = { success: 3500, info: 4500, warning: 6000, error: 6500 };

  function toast(type, message) {
    const kind = ICONS[type] ? type : "info";
    const duration = TOAST_MS[kind];
    const el = document.createElement("div");
    el.className = "toast toast-" + kind;
    el.style.setProperty("--d", duration + "ms");
    el.innerHTML =
      '<span class="toast-icon">' + ICONS[kind] + "</span>" +
      '<div class="toast-body"></div>' +
      '<button class="toast-close" type="button" aria-label="' + t("aria.close") + '">&times;</button>' +
      '<span class="toast-bar"></span>';
    el.querySelector(".toast-body").textContent = message;
    toastHost.appendChild(el);

    let timer = setTimeout(remove, duration);
    function remove() {
      clearTimeout(timer);
      el.classList.add("out");
      setTimeout(function () { el.remove(); }, 220);
    }
    el.querySelector(".toast-close").addEventListener("click", remove);

    const all = $$(".toast", toastHost);
    if (all.length > 3) { all[0].remove(); }
  }

  /* ==========================================================
     OVERLAYS
     ========================================================== */
  let openStack = [];

  function openOverlay(el, focusSel) {
    if (!el) return;
    el.classList.add("open");
    el.setAttribute("aria-hidden", "false");
    if (openStack.indexOf(el) === -1) openStack.push(el);
    document.body.classList.add("no-scroll");
    const target = focusSel ? $(focusSel, el) : $("input, button, a[href]", el);
    if (target) setTimeout(function () { target.focus(); }, 60);
  }

  function closeOverlay(el) {
    if (!el) return;
    el.classList.remove("open");
    el.setAttribute("aria-hidden", "true");
    openStack = openStack.filter(function (o) { return o !== el; });
    if (!openStack.length) document.body.classList.remove("no-scroll");
  }

  document.addEventListener("click", function (e) {
    const closer = e.target.closest("[data-close]");
    if (closer) {
      const overlay = closer.closest(".overlay");
      if (overlay) closeOverlay(overlay);
    }
  });

  document.addEventListener("keydown", function (e) {
    if (e.key === "Escape" && openStack.length) {
      closeOverlay(openStack[openStack.length - 1]);
    }
    if (e.key === "Tab" && openStack.length) {
      const root = openStack[openStack.length - 1];
      const nodes = $$('a[href],button:not([disabled]),input,select,textarea,[tabindex]:not([tabindex="-1"])', root)
        .filter(function (n) { return n.offsetParent !== null; });
      if (!nodes.length) return;
      const first = nodes[0], last = nodes[nodes.length - 1];
      if (e.shiftKey && document.activeElement === first) { e.preventDefault(); last.focus(); }
      else if (!e.shiftKey && document.activeElement === last) { e.preventDefault(); first.focus(); }
    }
  });

  /* ==========================================================
     THEME
     ========================================================== */
  const sunPath = '<path d="M12 4.5v-2M12 21.5v-2M4.5 12h-2M21.5 12h-2M6.7 6.7 5.3 5.3M18.7 18.7l-1.4-1.4M6.7 17.3l-1.4 1.4M18.7 5.3l-1.4 1.4"/><circle cx="12" cy="12" r="4"/>';
  const moonPath = '<path d="M21 12.8A8.4 8.4 0 1 1 11.2 3a6.6 6.6 0 0 0 9.8 9.8z"/>';

  function applyTheme() {
    document.documentElement.setAttribute("data-theme", state.theme);
    const icon = $("#themeIcon");
    if (icon) icon.innerHTML = state.theme === "dark" ? sunPath : moonPath;
  }

  function toggleTheme() {
    state.theme = state.theme === "dark" ? "light" : "dark";
    applyTheme();
    persist();
  }

  /* ==========================================================
     SYNC WISHLIST BUTTONS (cards are server-rendered)
     ========================================================== */
  function syncWishButtons() {
    $$(".wish-btn").forEach(function (btn) {
      const id = btn.getAttribute("data-wish");
      const on = state.wish.indexOf(id) !== -1;
      btn.classList.toggle("is-on", on);
      btn.setAttribute("aria-pressed", String(on));
      btn.setAttribute("aria-label", on ? t("card.wishRemove") : t("card.wishAdd"));
    });
  }

  /* ==========================================================
     RENDER: CART
     ========================================================== */
  function cartLines() {
    return Object.keys(state.cart).map(function (id) {
      const book = bookById(id);
      return book ? { book: book, qty: state.cart[id] } : null;
    }).filter(Boolean);
  }

  function renderCart() {
    const body = $("#cartBody");
    if (!body) return;
    const lines = cartLines();
    const total = lines.reduce(function (sum, l) { return sum + l.book.price * l.qty; }, 0);

    if (!lines.length) {
      body.innerHTML =
        '<div class="empty-state">' + ICONS.cartEmpty +
        "<strong>" + t("cart.empty") + "</strong><p>" + t("cart.emptySub") + "</p></div>";
    } else {
      body.innerHTML = lines.map(function (l) {
        return '<div class="line-item">' +
          '<div class="mini-cover" style="background:' + l.book.cover.bg + ";color:" + l.book.cover.fg + '">' +
            l.book.title + "</div>" +
          '<div class="line-info">' +
            "<h4>" + l.book.title + "</h4>" +
            '<p class="book-author">' + l.book.author + "</p>" +
            '<div class="qty">' +
              '<button type="button" data-dec="' + l.book.id + '" aria-label="-">−</button>' +
              "<span>" + l.qty + "</span>" +
              '<button type="button" data-inc="' + l.book.id + '" aria-label="+">+</button>' +
            "</div>" +
          "</div>" +
          '<div class="line-right">' +
            '<span class="price">' + money(l.book.price * l.qty) + "</span>" +
            '<button class="line-remove" type="button" data-remove="' + l.book.id + '">' + t("cart.remove") + "</button>" +
          "</div>" +
        "</div>";
      }).join("");
    }

    $("#cartTotal").textContent = money(total);
  }

  /* ==========================================================
     RENDER: WISHLIST
     ========================================================== */
  function renderWishlist() {
    const body = $("#wishBody");
    if (!body) return;
    const items = state.wish.map(bookById).filter(Boolean);

    if (!items.length) {
      body.innerHTML =
        '<div class="empty-state">' + ICONS.heartEmpty +
        "<strong>" + t("wish.empty") + "</strong><p>" + t("wish.emptySub") + "</p></div>";
      return;
    }

    body.innerHTML = items.map(function (b) {
      return '<div class="line-item">' +
        '<div class="mini-cover" style="background:' + b.cover.bg + ";color:" + b.cover.fg + '">' + b.title + "</div>" +
        '<div class="line-info">' +
          "<h4>" + b.title + "</h4>" +
          '<p class="book-author">' + b.author + "</p>" +
          '<div class="price">' + money(b.price) + "</div>" +
        "</div>" +
        '<div class="line-right">' +
          '<button class="btn btn-sm btn-outline" type="button" data-add="' + b.id + '">' + t("card.add") + "</button>" +
          '<button class="line-remove" type="button" data-wish="' + b.id + '">' + t("cart.remove") + "</button>" +
        "</div>" +
      "</div>";
    }).join("");
  }

  /* ==========================================================
     BADGES
     ========================================================== */
  function updateBadges() {
    const cartCount = Object.keys(state.cart).reduce(function (n, id) { return n + state.cart[id]; }, 0);
    const cartEl = $("#cartCount");
    cartEl.textContent = cartCount;
    cartEl.hidden = cartCount === 0;

    const wishEl = $("#wishCount");
    wishEl.textContent = state.wish.length;
    wishEl.hidden = state.wish.length === 0;
  }

  /* ==========================================================
     CART ACTIONS
     ========================================================== */
  function addToCart(id, btn) {
    const book = bookById(id);
    if (!book) return;
    state.cart[id] = (state.cart[id] || 0) + 1;
    persist();
    renderCart();
    updateBadges();
    toast("success", t("toast.added").replace("{title}", book.title));

    if (btn && btn.classList.contains("add-btn")) {
      const label = btn.querySelector("span");
      const original = label.textContent;
      btn.classList.add("is-added");
      label.textContent = t("card.added");
      setTimeout(function () {
        btn.classList.remove("is-added");
        label.textContent = original;
      }, 1300);
    }
  }

  function removeFromCart(id) {
    delete state.cart[id];
    persist();
    renderCart();
    updateBadges();
    toast("info", t("toast.removed"));
  }

  function changeQty(id, delta) {
    const next = (state.cart[id] || 0) + delta;
    if (next <= 0) { removeFromCart(id); return; }
    state.cart[id] = next;
    persist();
    renderCart();
    updateBadges();
  }

  /* ==========================================================
     WISHLIST ACTIONS
     ========================================================== */
  function toggleWish(id) {
    const idx = state.wish.indexOf(id);
    if (idx === -1) {
      state.wish.push(id);
      toast("success", t("toast.wish"));
    } else {
      state.wish.splice(idx, 1);
      toast("info", t("toast.unwish"));
    }
    persist();
    syncWishButtons();
    renderWishlist();
    updateBadges();
  }

  /* ==========================================================
     SEARCH
     ========================================================== */
  function renderSearch(query) {
    const q = (query || "").trim().toLowerCase();
    const host = $("#searchResults");
    if (!host) return;

    const results = q
      ? BOOKS.filter(function (b) {
          return (b.title + " " + b.author + " " + b.kicker).toLowerCase().indexOf(q) !== -1;
        })
      : BOOKS;

    if (!results.length) {
      host.innerHTML = '<div class="search-empty">' + t("search.empty") + "</div>";
      return;
    }

    host.innerHTML = '<div class="search-label">' + t("search.label") + "</div>" +
      results.map(function (b) {
        return '<div class="search-row">' +
          '<div class="mini-cover" style="background:' + b.cover.bg + ";color:" + b.cover.fg + '">' + b.title + "</div>" +
          '<div class="search-row-info"><h4>' + b.title + "</h4><span>" + b.author + "</span></div>" +
          '<span class="price">' + money(b.price) + "</span>" +
          '<button class="btn btn-sm btn-soft" type="button" data-add="' + b.id + '">' + t("card.add") + "</button>" +
        "</div>";
      }).join("");
  }

  /* ==========================================================
     LANGUAGE
     ========================================================== */
  function applyLanguage() {
    document.documentElement.lang = state.lang;

    $$("[data-i18n]").forEach(function (el) {
      el.textContent = t(el.getAttribute("data-i18n"));
    });
    $$("[data-i18n-ph]").forEach(function (el) {
      el.setAttribute("placeholder", t(el.getAttribute("data-i18n-ph")));
    });
    $$("[data-i18n-aria]").forEach(function (el) {
      el.setAttribute("aria-label", t(el.getAttribute("data-i18n-aria")));
    });

    $$(".lang-switch button").forEach(function (b) {
      b.classList.toggle("is-active", b.getAttribute("data-lang") === state.lang);
    });

    syncWishButtons();
    renderCart();
    renderWishlist();
    updateBadges();

    const searchOverlay = $("#searchOverlay");
    if (searchOverlay && searchOverlay.classList.contains("open")) {
      renderSearch($("#searchInput").value);
    }
  }

  /* ==========================================================
     EVENT BINDING
     ========================================================== */
  document.addEventListener("click", function (e) {
    const addBtn = e.target.closest("[data-add]");
    if (addBtn) { addToCart(addBtn.getAttribute("data-add"), addBtn); return; }

    const wishBtn = e.target.closest("[data-wish]");
    if (wishBtn) { toggleWish(wishBtn.getAttribute("data-wish")); return; }

    const inc = e.target.closest("[data-inc]");
    if (inc) { changeQty(inc.getAttribute("data-inc"), 1); return; }

    const dec = e.target.closest("[data-dec]");
    if (dec) { changeQty(dec.getAttribute("data-dec"), -1); return; }

    const rem = e.target.closest("[data-remove]");
    if (rem) { removeFromCart(rem.getAttribute("data-remove")); return; }
  });

  $$(".lang-switch button").forEach(function (btn) {
    btn.addEventListener("click", function () {
      const lang = btn.getAttribute("data-lang");
      if (lang === state.lang) return;
      state.lang = lang;
      persist();
      applyLanguage();
    });
  });

  $("#menuBtn").addEventListener("click", function () {
    openOverlay($("#menuOverlay"), ".mobile-nav a");
  });
  $("#searchBtn").addEventListener("click", function () {
    openOverlay($("#searchOverlay"), "#searchInput");
    renderSearch($("#searchInput").value);
  });
  $("#wishBtn").addEventListener("click", function () { openOverlay($("#wishOverlay")); });
  $("#cartBtn").addEventListener("click", function () { openOverlay($("#cartOverlay")); });
  const accountBtn = $("#accountBtn");
  const accountMenu = $("#accountMenu");
  function closeAccountMenu() {
    if (!accountMenu || accountMenu.hidden) { return; }
    accountMenu.hidden = true;
    accountBtn.setAttribute("aria-expanded", "false");
  }
  accountBtn.addEventListener("click", function (e) {
    const url = this.getAttribute("data-account-url");
    if (url) { window.location.href = url; return; }
    if (!accountMenu) { return; }
    e.stopPropagation();
    const willOpen = accountMenu.hidden;
    accountMenu.hidden = !willOpen;
    accountBtn.setAttribute("aria-expanded", String(willOpen));
  });
  document.addEventListener("click", function (e) {
    if (accountMenu && !accountMenu.hidden && !e.target.closest(".account-wrap")) { closeAccountMenu(); }
  });
  document.addEventListener("keydown", function (e) {
    if (e.key === "Escape") { closeAccountMenu(); }
  });
  $("#themeBtn").addEventListener("click", toggleTheme);

  $("#wishMobile").addEventListener("click", function () {
    closeOverlay($("#menuOverlay"));
    setTimeout(function () { openOverlay($("#wishOverlay")); }, 180);
  });
  $("#themeMobile").addEventListener("click", toggleTheme);

  $("#searchInput").addEventListener("input", function (e) {
    renderSearch(e.target.value);
  });

  const heroBuy = $("#heroBuy");
  if (heroBuy) {
    heroBuy.addEventListener("click", function () {
      const target = $("#bestsellers");
      if (target) target.scrollIntoView({ behavior: "smooth", block: "start" });
    });
  }

  const trackPrev = $("#trackPrev");
  if (trackPrev) {
    trackPrev.addEventListener("click", function () {
      $("#bookTrack").scrollBy({ left: -$("#bookTrack").clientWidth * 0.8, behavior: "smooth" });
    });
  }
  const trackNext = $("#trackNext");
  if (trackNext) {
    trackNext.addEventListener("click", function () {
      $("#bookTrack").scrollBy({ left: $("#bookTrack").clientWidth * 0.8, behavior: "smooth" });
    });
  }

  const newsForm = $("#newsForm");
  if (newsForm) {
    newsForm.addEventListener("submit", function (e) {
      e.preventDefault();
      const input = $("#newsEmail");
      const value = input.value.trim();
      const valid = /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(value);
      if (!valid) {
        input.focus();
        toast("error", t("news.err"));
        return;
      }
      input.value = "";
      toast("success", t("news.ok"));
    });
  }

  const header = $("#siteHeader");
  const onScroll = function () {
    if (header) header.classList.toggle("is-stuck", window.scrollY > 6);
  };
  window.addEventListener("scroll", onScroll, { passive: true });

  /* ==========================================================
     BOOT
     ========================================================== */
  applyTheme();
  applyLanguage();
  onScroll();
})();
</script>
@stack('scripts')
</body>
</html>
