(function () {
  'use strict';

  const cfg = window.NAKALA || {};
  const ROUTES = cfg.routes || {};
  const YEAR = cfg.year || new Date().getFullYear();

  const I18N = {
    en: {
      'a11y.skip': 'Skip to content',
      announce: 'Free delivery on orders above TZS 100,000 — nationwide',
      announceShort: 'Free delivery over TZS 100,000',
      'nav.home': 'Home',
      'nav.promotions': 'Promotions',
      'nav.books': 'Books',
      'nav.ebooks': 'Ebooks',
      'nav.audiobooks': 'Audiobooks',
      'nav.podcasts': 'Podcasts',
      'nav.games': 'Games',
      'aria.menu': 'Open menu',
      'aria.search': 'Search',
      'aria.wishlist': 'Wishlist',
      'aria.cart': 'Cart',
      'aria.account': 'Account',
      'aria.theme': 'Toggle theme',
      'aria.close': 'Close',
      'aria.prev': 'Previous',
      'aria.next': 'Next',
      'menu.title': 'Menu',
      'hero.eyebrow': 'Bookstore Nakala Supply',
      'hero.t1': 'Best sellers with',
      'hero.off': '40% off',
      'hero.t2': ' + free shipping',
      'hero.cta': 'BUY NOW',
      'hero.b1': 'Only until 11/12',
      'hero.b2': 'Online purchases only',
      'hero.fine': '*Valid for purchases over TZS 100,000',
      'best.title': 'Best sellers',
      'best.sub': 'Hand-picked titles our readers can’t put down',
      'best.all': 'View all',
      'cat.title': 'Browse by category',
      'card.add': 'Add to cart',
      'card.added': 'Added',
      'card.wishAdd': 'Save to wishlist',
      'card.wishRemove': 'Remove from wishlist',
      'news.title': 'Join the reading list',
      'news.text': 'New arrivals, offers and staff picks — once a week.',
      'news.ph': 'Your email address',
      'news.btn': 'Subscribe',
      'news.ok': 'You’re subscribed. Karibu!',
      'news.err': 'Please enter a valid email address.',
      'foot.about': 'A Tanzanian bookstore for printed and digital publications — academic, fiction, religious, professional and more.',
      'foot.shop': 'Shop',
      'foot.support': 'Support',
      'foot.company': 'Company',
      'foot.track': 'Track order',
      'foot.returns': 'Returns',
      'foot.delivery': 'Delivery info',
      'foot.contact': 'Contact us',
      'foot.aboutus': 'About us',
      'foot.terms': 'Terms',
      'foot.privacy': 'Privacy',
      'foot.rights': `© ${YEAR} Nakala Supply. All rights reserved.`,
      'foot.pay': 'Mobile money · Bank transfer · Cash on delivery',
      'cart.title': 'Your cart',
      'cart.empty': 'Your cart is empty.',
      'cart.emptySub': 'Add a book and it will show up here.',
      'cart.subtotal': 'Subtotal',
      'cart.delivery': 'Delivery calculated at checkout',
      'cart.checkout': 'Checkout',
      'cart.remove': 'Remove',
      'cart.items': 'items',
      'wish.title': 'Wishlist',
      'wish.empty': 'Nothing saved yet.',
      'wish.emptySub': 'Tap the heart on a book cover to save it.',
      'search.ph': 'Search books, authors, ISBN…',
      'search.empty': 'No matches. Try another title or author.',
      'search.label': 'Results',
      'acct.login': 'Login',
      'acct.register': 'Register',
      'toast.added': 'Added to cart',
      'toast.removed': 'Removed from cart',
      'toast.wish': 'Saved to wishlist',
      'toast.unwish': 'Removed from wishlist',
      'toast.error': 'Something went wrong. Please try again.',
      'toast.theme': 'Theme updated',
    },
    sw: {
      'a11y.skip': 'Ruka hadi maudhui',
      announce: 'Usafirishaji bure kwa oda zaidi ya TZS 100,000 — nchini kote',
      announceShort: 'Usafirishaji bure zaidi ya TZS 100,000',
      'nav.home': 'Mwanzo',
      'nav.promotions': 'Matangazo',
      'nav.books': 'Vitabu',
      'nav.ebooks': 'Vitabu pepe',
      'nav.audiobooks': 'Vitabu vya sauti',
      'nav.podcasts': 'Podikasti',
      'nav.games': 'Michezo',
      'aria.menu': 'Fungua menyu',
      'aria.search': 'Tafuta',
      'aria.wishlist': 'Vilivyohifadhiwa',
      'aria.cart': 'Kikapu',
      'aria.account': 'Akaunti',
      'aria.theme': 'Badilisha mandhari',
      'aria.close': 'Funga',
      'aria.prev': 'Nyuma',
      'aria.next': 'Mbele',
      'menu.title': 'Menyu',
      'hero.eyebrow': 'Duka la Vitabu Nakala Supply',
      'hero.t1': 'Vitabu vinavyouzwa zaidi kwa',
      'hero.off': 'punguzo 40%',
      'hero.t2': ' + usafirishaji bure',
      'hero.cta': 'NUNUA SASA',
      'hero.b1': 'Hadi tarehe 11/12',
      'hero.b2': 'Manunuzi ya mtandaoni pekee',
      'hero.fine': '*Inatumika kwa manunuzi zaidi ya TZS 100,000',
      'best.title': 'Vinavyouzwa zaidi',
      'best.sub': 'Vitabu vilivyochaguliwa na wasomaji wetu',
      'best.all': 'Ona vyote',
      'cat.title': 'Vinjari kwa kundi',
      'card.add': 'Weka kwenye kikapu',
      'card.added': 'Imeongezwa',
      'card.wishAdd': 'Hifadhi',
      'card.wishRemove': 'Ondoa kwenye vilivyohifadhiwa',
      'news.title': 'Jiunge na orodha ya wasomaji',
      'news.text': 'Vitabu vipya, ofa na mapendekezo — mara moja kwa wiki.',
      'news.ph': 'Barua pepe yako',
      'news.btn': 'Jiandikishe',
      'news.ok': 'Umejiandikisha. Karibu!',
      'news.err': 'Tafadhali weka barua pepe sahihi.',
      'foot.about': 'Duka la vitabu la Kitanzania kwa machapisho ya karatasi na kidijitali — taaluma, hadithi, dini, taaluma na zaidi.',
      'foot.shop': 'Duka',
      'foot.support': 'Msaada',
      'foot.company': 'Kampuni',
      'foot.track': 'Fuatilia oda',
      'foot.returns': 'Marejesho',
      'foot.delivery': 'Taarifa za usafirishaji',
      'foot.contact': 'Wasiliana nasi',
      'foot.aboutus': 'Kuhusu sisi',
      'foot.terms': 'Masharti',
      'foot.privacy': 'Faragha',
      'foot.rights': `© ${YEAR} Nakala Supply. Haki zote zimehifadhiwa.`,
      'foot.pay': 'Pesa za simu · Benki · Malipo cash on delivery',
      'cart.title': 'Kikapu chako',
      'cart.empty': 'Kikapu chako ni tupu.',
      'cart.emptySub': 'Ongeza kitabu na kitaonekana hapa.',
      'cart.subtotal': 'Jumla ndogo',
      'cart.delivery': 'Usafirishaji huhesabiwa wakati wa malipo',
      'cart.checkout': 'Nenda kwa malipo',
      'cart.remove': 'Ondoa',
      'cart.items': 'vitu',
      'wish.title': 'Vilivyohifadhiwa',
      'wish.empty': 'Hakuna kilichohifadhiwa bado.',
      'wish.emptySub': 'Gusa moyo kwenye jalada la kitabu ili kuhifadhi.',
      'search.ph': 'Tafuta vitabu, waandishi, ISBN…',
      'search.empty': 'Hakuna matokeo. Jaribu jina lingine.',
      'search.label': 'Matokeo',
      'acct.login': 'Ingia',
      'acct.register': 'Jisajili',
      'toast.added': 'Imeongezwa kwenye kikapu',
      'toast.removed': 'Imeondolewa kwenye kikapu',
      'toast.wish': 'Imehifadhiwa',
      'toast.unwish': 'Imeondolewa kwenye vilivyohifadhiwa',
      'toast.error': 'Kuna hitilafu. Tafadhali jaribu tena.',
      'toast.theme': 'Mandhari imebadilishwa',
    },
  };

  const STORE = { lang: 'nakala:lang', theme: 'nakala:theme' };

  const state = {
    lang: localStorage.getItem(STORE.lang) || 'en',
    theme:
      localStorage.getItem(STORE.theme) ||
      (window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light'),
    cart: cfg.cart || { count: 0, subtotal: 0, items: [] },
    wish: Array.isArray(cfg.wishlist) ? cfg.wishlist : [],
    searchTimer: null,
  };

  const $ = (sel, root) => (root || document).querySelector(sel);
  const $$ = (sel, root) => Array.prototype.slice.call((root || document).querySelectorAll(sel));

  const esc = (s) =>
    String(s == null ? '' : s).replace(/[&<>"']/g, (c) => ({
      '&': '&amp;',
      '<': '&lt;',
      '>': '&gt;',
      '"': '&quot;',
      "'": '&#39;',
    }[c]));

  const csrf = () => {
    const m = document.querySelector('meta[name=csrf-token]');
    return m ? m.content : '';
  };

  function t(key) {
    const dict = I18N[state.lang] || I18N.en;
    return dict[key] != null ? dict[key] : I18N.en[key] != null ? I18N.en[key] : key;
  }

  function money(n) {
    return 'TZS ' + Number(n || 0).toLocaleString('en-US');
  }

  function persistPrefs() {
    try {
      localStorage.setItem(STORE.lang, state.lang);
      localStorage.setItem(STORE.theme, state.theme);
    } catch (e) {
      // ignore storage errors
    }
  }

  const ICONS = {
    success: '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg>',
    error: '<svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 8v5M12 16.2v.1"/></svg>',
    warning: '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3.5 2.6 20h18.8z"/><path d="M12 9.5v5M12 17.4v.1"/></svg>',
    info: '<svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 11v5M12 7.8v.1"/></svg>',
    cartEmpty: '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 5h2l2.2 10.2A2 2 0 0 0 10.2 17h7.4a2 2 0 0 0 2-1.6L21 8H6.4"/><circle cx="10" cy="20" r="1.4"/><circle cx="17.6" cy="20" r="1.4"/></svg>',
    heartEmpty: '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 20s-7-4.4-7-9.3A3.9 3.9 0 0 1 12 7.9 3.9 3.9 0 0 1 19 10.7C19 15.6 12 20 12 20z"/></svg>',
  };

  const toastHost = $('#toasts');
  const TOAST_MS = { success: 3500, info: 4500, warning: 6000, error: 6500 };

  function toast(type, message) {
    if (!toastHost) return;
    const kind = ICONS[type] ? type : 'info';
    const duration = TOAST_MS[kind];
    const el = document.createElement('div');
    el.className = 'toast toast-' + kind;
    el.style.setProperty('--d', duration + 'ms');
    el.innerHTML =
      '<span class="toast-icon">' +
      ICONS[kind] +
      '</span><div class="toast-body"></div><button class="toast-close" type="button" aria-label="' +
      esc(t('aria.close')) +
      '">&times;</button><span class="toast-bar"></span>';
    el.querySelector('.toast-body').textContent = message;
    toastHost.appendChild(el);

    const timer = setTimeout(remove, duration);
    function remove() {
      clearTimeout(timer);
      el.classList.add('out');
      setTimeout(() => el.remove(), 220);
    }
    el.querySelector('.toast-close').addEventListener('click', remove);

    const all = $$('.toast', toastHost);
    if (all.length > 3) all[0].remove();
  }

  let openStack = [];

  function openOverlay(el, focusSel) {
    if (!el) return;
    el.classList.add('open');
    el.setAttribute('aria-hidden', 'false');
    if (openStack.indexOf(el) === -1) openStack.push(el);
    document.body.classList.add('no-scroll');
    const target = focusSel ? $(focusSel, el) : $('input, button, a[href]', el);
    if (target) setTimeout(() => target.focus(), 60);
  }

  function closeOverlay(el) {
    if (!el) return;
    el.classList.remove('open');
    el.setAttribute('aria-hidden', 'true');
    openStack = openStack.filter((o) => o !== el);
    if (!openStack.length) document.body.classList.remove('no-scroll');
  }

  document.addEventListener('click', (e) => {
    const closer = e.target.closest('[data-close]');
    if (closer) {
      const overlay = closer.closest('.overlay');
      if (overlay) closeOverlay(overlay);
    }
  });

  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape' && openStack.length) {
      closeOverlay(openStack[openStack.length - 1]);
    }
    if (e.key === 'Tab' && openStack.length) {
      const root = openStack[openStack.length - 1];
      const nodes = $$('a[href],button:not([disabled]),input,select,textarea,[tabindex]:not([tabindex="-1"])', root).filter(
        (n) => n.offsetParent !== null,
      );
      if (!nodes.length) return;
      const first = nodes[0];
      const last = nodes[nodes.length - 1];
      if (e.shiftKey && document.activeElement === first) {
        e.preventDefault();
        last.focus();
      } else if (!e.shiftKey && document.activeElement === last) {
        e.preventDefault();
        first.focus();
      }
    }
  });

  const sunPath =
    '<path d="M12 4.5v-2M12 21.5v-2M4.5 12h-2M21.5 12h-2M6.7 6.7 5.3 5.3M18.7 18.7l-1.4-1.4M6.7 17.3l-1.4 1.4M18.7 5.3l-1.4 1.4"/><circle cx="12" cy="12" r="4"/>';
  const moonPath = '<path d="M21 12.8A8.4 8.4 0 1 1 11.2 3a6.6 6.6 0 0 0 9.8 9.8z"/>';

  function applyTheme() {
    document.documentElement.setAttribute('data-theme', state.theme);
    const icon = $('#themeIcon');
    if (icon) icon.innerHTML = state.theme === 'dark' ? sunPath : moonPath;
  }

  function toggleTheme() {
    state.theme = state.theme === 'dark' ? 'light' : 'dark';
    applyTheme();
    persistPrefs();
  }

  function miniCoverHtml(item) {
    const bg = esc(item.cover?.bg || 'linear-gradient(160deg,#EBDCC6,#C9AE8A)');
    const fg = esc(item.cover?.fg || '#2a2118');
    if (item.coverUrl) {
      return `<div class="mini-cover" style="background:${bg};color:${fg}"><img src="${esc(item.coverUrl)}" alt="${esc(item.title)}" loading="lazy"></div>`;
    }
    return `<div class="mini-cover" style="background:${bg};color:${fg}">${esc(item.title)}</div>`;
  }

  function syncWishButtons() {
    const ids = new Set(state.wish.map((b) => String(b.id)));
    $$('.wish-btn').forEach((btn) => {
      const id = String(btn.getAttribute('data-wish'));
      const on = ids.has(id);
      btn.classList.toggle('is-on', on);
      btn.setAttribute('aria-pressed', String(on));
      btn.setAttribute('aria-label', on ? t('card.wishRemove') : t('card.wishAdd'));
    });
  }

  function renderCart() {
    const body = $('#cartBody');
    if (!body) return;
    const lines = state.cart.items || [];

    if (!lines.length) {
      body.innerHTML =
        '<div class="empty-state">' +
        ICONS.cartEmpty +
        '<strong>' +
        esc(t('cart.empty')) +
        '</strong><p>' +
        esc(t('cart.emptySub')) +
        '</p></div>';
    } else {
      body.innerHTML = lines
        .map(
          (l) =>
            '<div class="line-item">' +
            miniCoverHtml(l) +
            '<div class="line-info">' +
            '<h4><a href="' +
            esc(l.url || '#') +
            '">' +
            esc(l.title) +
            '</a></h4>' +
            '<p class="book-author">' +
            esc(l.author) +
            '</p>' +
            '<div class="qty">' +
            '<button type="button" data-dec="' +
            esc(l.id) +
            '" data-qty="' +
            esc(l.quantity) +
            '" aria-label="-">−</button>' +
            '<span>' +
            esc(l.quantity) +
            '</span>' +
            '<button type="button" data-inc="' +
            esc(l.id) +
            '" data-qty="' +
            esc(l.quantity) +
            '" aria-label="+">+</button>' +
            '</div>' +
            '</div>' +
            '<div class="line-right">' +
            '<span class="price">' +
            esc(money(l.lineTotal)) +
            '</span>' +
            '<button class="line-remove" type="button" data-remove="' +
            esc(l.id) +
            '">' +
            esc(t('cart.remove')) +
            '</button>' +
            '</div>' +
            '</div>',
        )
        .join('');
    }

    const totalEl = $('#cartTotal');
    if (totalEl) totalEl.textContent = money(state.cart.subtotal || 0);
  }

  function renderWishlist() {
    const body = $('#wishBody');
    if (!body) return;
    const items = state.wish || [];

    if (!items.length) {
      body.innerHTML =
        '<div class="empty-state">' +
        ICONS.heartEmpty +
        '<strong>' +
        esc(t('wish.empty')) +
        '</strong><p>' +
        esc(t('wish.emptySub')) +
        '</p></div>';
      return;
    }

    body.innerHTML = items
      .map(
        (b) =>
          '<div class="line-item">' +
          miniCoverHtml(b) +
          '<div class="line-info">' +
          '<h4><a href="' +
          esc(b.url || '#') +
          '">' +
          esc(b.title) +
          '</a></h4>' +
          '<p class="book-author">' +
          esc(b.author) +
          '</p>' +
          '<div class="price">' +
          esc(money(b.price)) +
          '</div>' +
          '</div>' +
          '<div class="line-right">' +
          '<button class="btn btn-sm btn-outline" type="button" data-add="' +
          esc(b.id) +
          '">' +
          esc(t('card.add')) +
          '</button>' +
          '<button class="line-remove" type="button" data-wish="' +
          esc(b.id) +
          '">' +
          esc(t('cart.remove')) +
          '</button>' +
          '</div>' +
          '</div>',
      )
      .join('');
  }

  function updateBadges() {
    const cartCount = Number(state.cart.count || 0);
    const cartEl = $('#cartCount');
    if (cartEl) {
      cartEl.textContent = cartCount;
      cartEl.hidden = cartCount === 0;
    }

    const wishEl = $('#wishCount');
    if (wishEl) {
      wishEl.textContent = state.wish.length;
      wishEl.hidden = state.wish.length === 0;
    }
  }

  async function apiJson(url, method, payload) {
    const res = await fetch(url, {
      method,
      headers: {
        Accept: 'application/json',
        'Content-Type': 'application/json',
        'X-Requested-With': 'XMLHttpRequest',
        'X-CSRF-TOKEN': csrf(),
      },
      body: payload ? JSON.stringify(payload) : undefined,
    });
    const data = await res.json().catch(() => ({}));
    if (!res.ok) {
      throw new Error(data.message || `HTTP ${res.status}`);
    }
    return data;
  }

  async function addToCart(bookId, btn) {
    if (!ROUTES.cartAdd) return;
    try {
      const res = await apiJson(ROUTES.cartAdd, 'POST', { book_id: Number(bookId), quantity: 1 });
      state.cart = res.cart;
      renderCart();
      updateBadges();
      toast('success', t('toast.added'));

      if (btn && btn.classList.contains('add-btn')) {
        const label = btn.querySelector('span');
        if (label) {
          const original = label.textContent;
          btn.classList.add('is-added');
          label.textContent = t('card.added');
          setTimeout(() => {
            btn.classList.remove('is-added');
            label.textContent = original;
          }, 1300);
        }
      }
    } catch (err) {
      toast('error', err.message || t('toast.error'));
    }
  }

  async function removeFromCart(itemId) {
    if (!ROUTES.cartRemove) return;
    try {
      const res = await apiJson(ROUTES.cartRemove.replace('__ID__', itemId), 'DELETE');
      state.cart = res.cart;
      renderCart();
      updateBadges();
      toast('info', t('toast.removed'));
    } catch (err) {
      toast('error', err.message || t('toast.error'));
    }
  }

  async function changeQty(itemId, currentQty, delta) {
    const next = Number(currentQty) + delta;
    if (next <= 0) {
      await removeFromCart(itemId);
      return;
    }
    if (!ROUTES.cartUpdate) return;
    try {
      const res = await apiJson(ROUTES.cartUpdate.replace('__ID__', itemId), 'PATCH', {
        quantity: Math.min(20, next),
      });
      state.cart = res.cart;
      renderCart();
      updateBadges();
    } catch (err) {
      toast('error', err.message || t('toast.error'));
    }
  }

  async function toggleWish(bookId) {
    if (!ROUTES.wishlistToggle) return;
    try {
      const res = await apiJson(ROUTES.wishlistToggle, 'POST', { book_id: Number(bookId) });
      state.wish = res.items || [];
      syncWishButtons();
      renderWishlist();
      updateBadges();
      toast(res.saved ? 'success' : 'info', res.saved ? t('toast.wish') : t('toast.unwish'));
    } catch (err) {
      toast('error', err.message || t('toast.error'));
    }
  }

  async function renderSearch(query) {
    const host = $('#searchResults');
    if (!host || !ROUTES.search) return;

    try {
      const res = await fetch(ROUTES.search + '?q=' + encodeURIComponent((query || '').trim()), {
        headers: { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
      });
      if (!res.ok) throw new Error('HTTP ' + res.status);
      const data = await res.json();
      const results = data.books || [];

      if (!results.length) {
        host.innerHTML = '<div class="search-empty">' + esc(t('search.empty')) + '</div>';
        return;
      }

      host.innerHTML =
        '<div class="search-label">' +
        esc(t('search.label')) +
        '</div>' +
        results
          .map(
            (b) =>
              '<div class="search-row">' +
              miniCoverHtml(b) +
              '<div class="search-row-info"><h4><a href="' +
              esc(b.url || '#') +
              '">' +
              esc(b.title) +
              '</a></h4><span>' +
              esc(b.author) +
              '</span></div>' +
              '<span class="price">' +
              esc(money(b.price)) +
              '</span>' +
              '<button class="btn btn-sm btn-soft" type="button" data-add="' +
              esc(b.id) +
              '">' +
              esc(t('card.add')) +
              '</button>' +
              '</div>',
          )
          .join('');
    } catch (err) {
      host.innerHTML = '<div class="search-empty">' + esc(t('toast.error')) + '</div>';
    }
  }

  function applyLanguage() {
    document.documentElement.lang = state.lang;

    $$('[data-i18n]').forEach((el) => {
      el.textContent = t(el.getAttribute('data-i18n'));
    });
    $$('[data-i18n-ph]').forEach((el) => {
      el.setAttribute('placeholder', t(el.getAttribute('data-i18n-ph')));
    });
    $$('[data-i18n-aria]').forEach((el) => {
      el.setAttribute('aria-label', t(el.getAttribute('data-i18n-aria')));
    });

    $$('.lang-switch button').forEach((b) => {
      b.classList.toggle('is-active', b.getAttribute('data-lang') === state.lang);
    });

    syncWishButtons();
    renderCart();
    renderWishlist();
    updateBadges();
  }

  document.addEventListener('click', (e) => {
    const addBtn = e.target.closest('[data-add]');
    if (addBtn) {
      addToCart(addBtn.getAttribute('data-add'), addBtn);
      return;
    }

    const wishBtn = e.target.closest('[data-wish]');
    if (wishBtn) {
      toggleWish(wishBtn.getAttribute('data-wish'));
      return;
    }

    const inc = e.target.closest('[data-inc]');
    if (inc) {
      changeQty(inc.getAttribute('data-inc'), inc.getAttribute('data-qty'), 1);
      return;
    }

    const dec = e.target.closest('[data-dec]');
    if (dec) {
      changeQty(dec.getAttribute('data-dec'), dec.getAttribute('data-qty'), -1);
      return;
    }

    const rem = e.target.closest('[data-remove]');
    if (rem) {
      removeFromCart(rem.getAttribute('data-remove'));
    }
  });

  $$('.lang-switch button').forEach((btn) => {
    btn.addEventListener('click', () => {
      const lang = btn.getAttribute('data-lang');
      if (lang === state.lang) return;
      state.lang = lang;
      persistPrefs();
      applyLanguage();
    });
  });

  const menuBtn = $('#menuBtn');
  if (menuBtn) {
    menuBtn.addEventListener('click', () => openOverlay($('#menuOverlay'), '.mobile-nav a'));
  }

  const searchBtn = $('#searchBtn');
  if (searchBtn) {
    searchBtn.addEventListener('click', () => {
      openOverlay($('#searchOverlay'), '#searchInput');
      renderSearch($('#searchInput')?.value || '');
    });
  }

  const wishBtn = $('#wishBtn');
  if (wishBtn) wishBtn.addEventListener('click', () => openOverlay($('#wishOverlay')));

  const cartBtn = $('#cartBtn');
  if (cartBtn) cartBtn.addEventListener('click', () => openOverlay($('#cartOverlay')));

  const accountBtn = $('#accountBtn');
  const accountMenu = $('#accountMenu');
  function closeAccountMenu() {
    if (!accountMenu || accountMenu.hidden) return;
    accountMenu.hidden = true;
    accountBtn?.setAttribute('aria-expanded', 'false');
  }
  if (accountBtn) {
    accountBtn.addEventListener('click', (e) => {
      const url = accountBtn.getAttribute('data-account-url');
      if (url) {
        window.location.href = url;
        return;
      }
      if (!accountMenu) return;
      e.stopPropagation();
      const willOpen = accountMenu.hidden;
      accountMenu.hidden = !willOpen;
      accountBtn.setAttribute('aria-expanded', String(willOpen));
    });
  }
  document.addEventListener('click', (e) => {
    if (accountMenu && !accountMenu.hidden && !e.target.closest('.account-wrap')) {
      closeAccountMenu();
    }
  });
  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') closeAccountMenu();
  });

  const themeBtn = $('#themeBtn');
  if (themeBtn) themeBtn.addEventListener('click', toggleTheme);

  const wishMobile = $('#wishMobile');
  if (wishMobile) {
    wishMobile.addEventListener('click', () => {
      closeOverlay($('#menuOverlay'));
      setTimeout(() => openOverlay($('#wishOverlay')), 180);
    });
  }

  const themeMobile = $('#themeMobile');
  if (themeMobile) themeMobile.addEventListener('click', toggleTheme);

  const searchInput = $('#searchInput');
  if (searchInput) {
    searchInput.addEventListener('input', (e) => {
      clearTimeout(state.searchTimer);
      const q = e.target.value;
      state.searchTimer = setTimeout(() => renderSearch(q), 220);
    });
  }

  const heroBuy = $('#heroBuy');
  if (heroBuy) {
    heroBuy.addEventListener('click', () => {
      const target = $('#bestsellers');
      if (target) target.scrollIntoView({ behavior: 'smooth', block: 'start' });
    });
  }

  const trackPrev = $('#trackPrev');
  if (trackPrev) {
    trackPrev.addEventListener('click', () => {
      const track = $('#bookTrack');
      if (track) track.scrollBy({ left: -track.clientWidth * 0.8, behavior: 'smooth' });
    });
  }

  const trackNext = $('#trackNext');
  if (trackNext) {
    trackNext.addEventListener('click', () => {
      const track = $('#bookTrack');
      if (track) track.scrollBy({ left: track.clientWidth * 0.8, behavior: 'smooth' });
    });
  }

  const newsForm = $('#newsForm');
  if (newsForm) {
    newsForm.addEventListener('submit', (e) => {
      e.preventDefault();
      const input = $('#newsEmail');
      const value = input.value.trim();
      const valid = /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(value);
      if (!valid) {
        input.focus();
        toast('error', t('news.err'));
        return;
      }
      input.value = '';
      toast('success', t('news.ok'));
    });
  }

  const header = $('#siteHeader');
  const onScroll = () => {
    if (header) header.classList.toggle('is-stuck', window.scrollY > 6);
  };
  window.addEventListener('scroll', onScroll, { passive: true });

  applyTheme();
  applyLanguage();
  onScroll();
})();
