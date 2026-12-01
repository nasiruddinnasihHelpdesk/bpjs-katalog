/* ==========================================================================
   BPJS Kesehatan Trust Mark — Interactive API Catalog Frontend
   Zero-dependency vanilla ES6+ client for Command Palette, Syntax Highlighting,
   Dynamic Code Snippets, Bookmarks, Try-It Drawer, and PHP Crypto Tools.
   ========================================================================== */

(() => {
  'use strict';

  const STORAGE_KEYS = {
    theme: 'bpjs_theme',
    resolveUrl: 'bpjs_resolve_url',
    creds: 'bpjs_creds_v1',
    bookmarks: 'bpjs_bookmarks_v1',
  };

  /* ---------- Helpers ---------- */
  const $ = (sel, root = document) => root.querySelector(sel);
  const $$ = (sel, root = document) => Array.from(root.querySelectorAll(sel));

  let toastTimer = null;
  function showToast(message) {
    const el = $('#toastEl');
    if (!el) return;
    el.textContent = message;
    el.classList.add('show');
    clearTimeout(toastTimer);
    toastTimer = setTimeout(() => el.classList.remove('show'), 2400);
  }

  async function copyText(text, label = 'Disalin ke clipboard!') {
    try {
      if (navigator.clipboard && window.isSecureContext) {
        await navigator.clipboard.writeText(text);
      } else {
        const ta = document.createElement('textarea');
        ta.value = text;
        ta.style.position = 'fixed';
        ta.style.left = '-9999px';
        document.body.appendChild(ta);
        ta.select();
        document.execCommand('copy');
        ta.remove();
      }
      showToast(label);
    } catch {
      showToast('Gagal menyalin teks.');
    }
  }

  function escapeHtml(str) {
    return String(str)
      .replace(/&/g, '&amp;')
      .replace(/</g, '&lt;')
      .replace(/>/g, '&gt;')
      .replace(/"/g, '&quot;');
  }

  function highlightUrlHtml(url) {
    return escapeHtml(url).replace(/(\{[^}]+\})/g, '<span class="url-param">$1</span>');
  }

  function highlightJsonHtml(raw) {
    const escaped = escapeHtml(raw);
    return escaped.replace(
      /("(\\u[a-zA-Z0-9]{4}|\\[^u]|[^\\"])*"(\s*:)?|\b(true|false|null)\b|-?\d+(?:\.\d*)?(?:[eE][+\-]?\d+)?)/g,
      (match) => {
        if (/^"/.test(match)) {
          if (/:$/.test(match)) {
            return '<span class="tok-key">' + match.slice(0, -1) + '</span>:';
          }
          return '<span class="tok-str">' + match + '</span>';
        }
        if (/true|false/.test(match)) return '<span class="tok-bool">' + match + '</span>';
        if (/null/.test(match)) return '<span class="tok-null">' + match + '</span>';
        return '<span class="tok-num">' + match + '</span>';
      }
    );
  }

  function renderCodeElement(preEl, text, lang) {
    preEl.dataset.rawCode = text;
    if (lang === 'json') {
      preEl.innerHTML = highlightJsonHtml(text);
    } else {
      preEl.textContent = text;
    }
  }

  function loadCreds() {
    try {
      return JSON.parse(localStorage.getItem(STORAGE_KEYS.creds) || '{}');
    } catch {
      return {};
    }
  }

  function saveCreds(obj) {
    localStorage.setItem(STORAGE_KEYS.creds, JSON.stringify(obj));
    syncCredIndicator();
  }

  function syncCredIndicator() {
    const c = loadCreds();
    const btn = $('#credProfileBtn');
    if (btn) {
      btn.classList.toggle('configured', Boolean(c.cons_id && c.secret_key));
    }
  }

  function loadBookmarks() {
    try {
      return JSON.parse(localStorage.getItem(STORAGE_KEYS.bookmarks) || '[]');
    } catch {
      return [];
    }
  }

  function saveBookmarks(list) {
    localStorage.setItem(STORAGE_KEYS.bookmarks, JSON.stringify(list));
    syncBookmarkUI();
  }

  /* ---------- 1. Theme Toggle ---------- */
  function syncThemeIcons() {
    const isDark = document.documentElement.getAttribute('data-theme') === 'dark';
    const sun = $('#themeIconSun');
    const moon = $('#themeIconMoon');
    if (sun && moon) {
      sun.style.display = isDark ? 'inline-flex' : 'none';
      moon.style.display = isDark ? 'none' : 'inline-flex';
    }
  }

  const themeBtn = $('#themeToggleBtn');
  if (themeBtn) {
    syncThemeIcons();
    themeBtn.addEventListener('click', () => {
      const next = document.documentElement.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
      document.documentElement.setAttribute('data-theme', next);
      localStorage.setItem(STORAGE_KEYS.theme, next);
      syncThemeIcons();
    });
  }

  /* ---------- 2. Sidebar Navigation & Filter ---------- */
  const sidebar = $('#sidebarNav');
  const mobileMenuBtn = $('#mobileMenuBtn');
  if (mobileMenuBtn && sidebar) {
    mobileMenuBtn.addEventListener('click', () => sidebar.classList.toggle('mobile-open'));
    document.addEventListener('click', (e) => {
      if (
        sidebar.classList.contains('mobile-open') &&
        !sidebar.contains(e.target) &&
        !mobileMenuBtn.contains(e.target)
      ) {
        sidebar.classList.remove('mobile-open');
      }
    });
  }

  $$('[data-group-toggle]').forEach((btn) => {
    btn.addEventListener('click', () => {
      const grp = btn.closest('.nav-group');
      if (grp) grp.classList.toggle('open');
    });
  });

  const sidebarFilterInput = $('#sidebarFilterInput');
  if (sidebarFilterInput) {
    sidebarFilterInput.addEventListener('input', () => {
      const q = sidebarFilterInput.value.trim().toLowerCase();
      $$('.nav-group', $('#sidebarGroups')).forEach((grp) => {
        const links = $$('.nav-page-link', grp);
        let anyMatch = false;
        links.forEach((link) => {
          const text = link.dataset.sidebarText || '';
          const visible = !q || text.includes(q);
          link.style.display = visible ? '' : 'none';
          if (visible) anyMatch = true;
        });
        grp.style.display = anyMatch ? '' : 'none';
        if (q && anyMatch) grp.classList.add('open');
      });
    });
  }

  /* ---------- 3. Resolve URL Toggle (Template vs Dev URL) ---------- */
  let resolveUrls = localStorage.getItem(STORAGE_KEYS.resolveUrl) === '1';

  function applyUrlResolution() {
    const toggleBtn = $('#resolveUrlToggle');
    const toggleLbl = $('#resolveUrlLabel');
    if (toggleBtn) toggleBtn.classList.toggle('active', resolveUrls);
    if (toggleLbl) toggleLbl.textContent = resolveUrls ? 'Dev URL Aktif' : 'Template URL';

    $$('[data-url-display]').forEach((el) => {
      el.textContent = resolveUrls ? el.dataset.resolvedUrl : el.dataset.templateUrl;
    });
    $$('[data-url-html]').forEach((el) => {
      const target = resolveUrls ? el.dataset.resolvedUrl : el.dataset.templateUrl;
      el.innerHTML = highlightUrlHtml(target || '');
    });

    // Refresh dynamic client snippets on visible endpoint cards
    $$('[data-endpoint-card]').forEach((card) => {
      hydrateDynamicSnippets(card);
    });
  }

  const resolveToggleBtn = $('#resolveUrlToggle');
  if (resolveToggleBtn) {
    resolveToggleBtn.addEventListener('click', () => {
      resolveUrls = !resolveUrls;
      localStorage.setItem(STORAGE_KEYS.resolveUrl, resolveUrls ? '1' : '0');
      applyUrlResolution();
      showToast(resolveUrls ? 'Menampilkan Base URL Development lengkap' : 'Menampilkan Template Placeholder URL');
    });
  }

  /* ---------- 4. Dynamic Multi-Language Snippet Generator ---------- */
  function buildSnippet(lang, ep, activeUrl) {
    const method = ep.method || 'GET';
    const ct = ep.content_type || 'application/json; charset=utf-8';
    const body = (ep.request_json || '').trim();
    const isWsToken = activeUrl.includes('{RS BASE URL}') || activeUrl.includes('{BASE_URL}');
    const isPcare = ep.auth_type === 'hmac_pcare';

    const headers = isWsToken
      ? [
          ['Content-Type', ct],
          ['x-token', '<TOKEN_JWT>'],
          ['x-username', '<USERNAME>'],
        ]
      : [
          ['Content-Type', ct],
          ['X-cons-id', '<CONS_ID>'],
          ['X-timestamp', '<UTC_TIMESTAMP>'],
          ['X-signature', '<HMAC_SHA256_BASE64>'],
          ['user_key', '<USER_KEY>'],
          ...(isPcare ? [['X-authorization', 'Basic <BASE64_USER_PASS_095>']] : []),
        ];

    if (lang === 'curl') {
      const hLines = headers.map(([k, v]) => `  -H "${k}: ${v}"`).join(' \\\n');
      const dLine = body && method !== 'GET' ? ` \\\n  -d '${body.replace(/'/g, "'\\''")}'` : '';
      return `curl -X ${method} "${activeUrl}" \\\n${hLines}${dLine}`;
    }

    if (lang === 'php') {
      const hPhp = headers.map(([k, v]) => `    "${k}: ${v}",`).join('\n');
      const payloadPart = body && method !== 'GET'
        ? `\n$payload = <<<'JSON'\n${body}\nJSON;\ncurl_setopt($ch, CURLOPT_POSTFIELDS, $payload);\n`
        : '';
      return `<?php
// Generate X-timestamp & X-signature (HMAC-SHA256)
date_default_timezone_set('UTC');
$tStamp = strval(time() - strtotime('1970-01-01 00:00:00'));
$signature = base64_encode(hash_hmac('sha256', $consId . '&' . $tStamp, $secretKey, true));

$ch = curl_init("${activeUrl}");
curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_CUSTOMREQUEST  => "${method}",
    CURLOPT_HTTPHEADER     => [
${hPhp}
    ],
]);${payloadPart}
$response = curl_exec($ch);
curl_close($ch);

echo $response;`;
    }

    if (lang === 'js') {
      const hObj = headers.map(([k, v]) => `    "${k}": "${v}"`).join(',\n');
      const bodyLine = body && method !== 'GET' ? `,\n  body: JSON.stringify(${body})` : '';
      return `const response = await fetch("${activeUrl}", {
  method: "${method}",
  headers: {
${hObj}
  }${bodyLine}
});

const data = await response.json();
console.log(data);`;
    }

    if (lang === 'python') {
      const hPy = headers.map(([k, v]) => `    "${k}": "${v}",`).join('\n');
      const bodyArg = body && method !== 'GET' ? `,\n    data=payload` : '';
      const payloadDef = body && method !== 'GET' ? `\npayload = """${body}"""\n` : '';
      return `import requests
${payloadDef}
url = "${activeUrl}"
headers = {
${hPy}
}

resp = requests.request("${method}", url, headers=headers${bodyArg})
print(resp.status_code, resp.text)`;
    }

    return '';
  }

  function hydrateDynamicSnippets(card) {
    const rawJson = card.dataset.endpointJson;
    if (!rawJson) return;
    let ep;
    try {
      ep = JSON.parse(rawJson);
    } catch {
      return;
    }
    const urlBox = $('[data-url-html]', card);
    const activeUrl = urlBox
      ? (resolveUrls ? urlBox.dataset.resolvedUrl : urlBox.dataset.templateUrl)
      : (resolveUrls ? ep.resolved_url : ep.template_url);

    $$('[data-dynamic-pane]', card).forEach((pre) => {
      const lang = pre.dataset.dynamicPane;
      const code = buildSnippet(lang, ep, activeUrl);
      renderCodeElement(pre, code, lang);
    });
  }

  /* ---------- 5. Syntax Highlight Initial JSON Blocks & Tabs ---------- */
  $$('.code-pane[data-lang="json"]').forEach((pre) => {
    const txt = pre.textContent || '';
    if (txt.trim()) renderCodeElement(pre, txt, 'json');
  });

  $$('[data-code-stage]').forEach((stage) => {
    const tabs = $$('.code-tab', stage);
    const panes = $$('.code-pane', stage);
    tabs.forEach((tab) => {
      tab.addEventListener('click', () => {
        const idx = tab.dataset.tabIdx;
        tabs.forEach((t) => t.classList.toggle('active', t.dataset.tabIdx === idx));
        panes.forEach((p) => p.classList.toggle('active', p.dataset.paneIdx === idx));
      });
    });

    const copyBtn = $('[data-copy-active-code]', stage);
    if (copyBtn) {
      copyBtn.addEventListener('click', () => {
        const activePane = $('.code-pane.active', stage);
        if (!activePane) return;
        const text = activePane.dataset.rawCode ?? activePane.textContent ?? '';
        copyText(text, 'Kode berhasil disalin!');
      });
    }
  });

  // Global data-copy-text buttons
  $$('[data-copy-text]').forEach((btn) => {
    btn.addEventListener('click', () => copyText(btn.dataset.copyText || '', 'URL disalin ke clipboard!'));
  });

  /* ---------- 6. Endpoint Cards, Alt URLs, & Page Filters ---------- */
  $$('[data-toggle-card]').forEach((head) => {
    head.addEventListener('click', () => {
      const card = head.closest('.endpoint-card');
      if (card) card.classList.toggle('is-open');
    });
  });

  $$('[data-copy-url]').forEach((btn) => {
    btn.addEventListener('click', () => {
      const box = btn.closest('.url-box');
      const target = $('[data-url-html]', box);
      if (!target) return;
      const url = resolveUrls ? target.dataset.resolvedUrl : target.dataset.templateUrl;
      copyText(url || '', 'URL endpoint disalin!');
    });
  });

  $$('[data-switch-alt-url]').forEach((chip) => {
    chip.addEventListener('click', () => {
      const card = chip.closest('.endpoint-card');
      if (!card) return;
      $$('[data-switch-alt-url]', card).forEach((c) => c.classList.remove('active'));
      chip.classList.add('active');
      const tpl = chip.dataset.templateUrl || '';
      const res = chip.dataset.resolvedUrl || '';

      const urlBoxText = $('[data-url-html]', card);
      const urlPreview = $('[data-url-display]', card);
      if (urlBoxText) {
        urlBoxText.dataset.templateUrl = tpl;
        urlBoxText.dataset.resolvedUrl = res;
        urlBoxText.innerHTML = highlightUrlHtml(resolveUrls ? res : tpl);
      }
      if (urlPreview) {
        urlPreview.dataset.templateUrl = tpl;
        urlPreview.dataset.resolvedUrl = res;
        urlPreview.textContent = resolveUrls ? res : tpl;
      }
      hydrateDynamicSnippets(card);
    });
  });

  // Page endpoint filters
  let activeMethodFilter = 'ALL';
  let activeBadgeFilter = '';
  const pageSearch = $('#pageEndpointSearch');
  const toggleAllBtn = $('#toggleAllCardsBtn');

  function applyPageFilters() {
    const q = (pageSearch ? pageSearch.value : '').trim().toLowerCase();
    $$('[data-endpoint-card]').forEach((card) => {
      const m = card.dataset.method || '';
      const badges = (card.dataset.badges || '').split('|');
      const txt = card.dataset.searchText || '';
      const okMethod = activeMethodFilter === 'ALL' || m === activeMethodFilter;
      const okBadge = !activeBadgeFilter || badges.includes(activeBadgeFilter);
      const okText = !q || txt.includes(q);
      card.style.display = (okMethod && okBadge && okText) ? '' : 'none';
    });
  }

  $$('[data-filter-method]').forEach((pill) => {
    pill.addEventListener('click', () => {
      activeMethodFilter = pill.dataset.filterMethod || 'ALL';
      activeBadgeFilter = '';
      $$('.filter-pill', pill.parentElement).forEach((p) => p.classList.remove('active'));
      pill.classList.add('active');
      applyPageFilters();
    });
  });

  $$('[data-filter-badge]').forEach((pill) => {
    pill.addEventListener('click', () => {
      const target = pill.dataset.filterBadge || '';
      if (activeBadgeFilter === target) {
        activeBadgeFilter = '';
        pill.classList.remove('active');
        $('[data-filter-method="ALL"]')?.classList.add('active');
      } else {
        activeMethodFilter = 'ALL';
        activeBadgeFilter = target;
        $$('.filter-pill', pill.parentElement).forEach((p) => p.classList.remove('active'));
        pill.classList.add('active');
      }
      applyPageFilters();
    });
  });

  if (pageSearch) {
    pageSearch.addEventListener('input', applyPageFilters);
  }

  if (toggleAllBtn) {
    toggleAllBtn.addEventListener('click', () => {
      const cards = $$('[data-endpoint-card]');
      const anyClosed = cards.some((c) => !c.classList.contains('is-open'));
      cards.forEach((c) => c.classList.toggle('is-open', anyClosed));
      toggleAllBtn.textContent = anyClosed ? 'Tutup Semua' : 'Buka Semua';
    });
  }

  // Send FHIR Resource directly to dataMR encrypt tool
  $$('[data-send-datamg]').forEach((btn) => {
    btn.addEventListener('click', () => {
      const id = btn.dataset.sendDatamg;
      const pre = $(`[data-fhir-source="${id}"]`);
      if (pre) {
        sessionStorage.setItem('bpjs_pending_fhir', pre.dataset.rawCode ?? pre.textContent ?? '');
      }
      window.location.href = '?tool=datamg';
    });
  });

  // Auto-open & highlight endpoint if URL has hash
  function openHashTarget() {
    if (!window.location.hash) return;
    const id = decodeURIComponent(window.location.hash.slice(1));
    const el = document.getElementById(id);
    if (el && el.classList.contains('endpoint-card')) {
      el.classList.add('is-open', 'is-highlight');
      setTimeout(() => el.scrollIntoView({ behavior: 'smooth', block: 'start' }), 60);
      setTimeout(() => el.classList.remove('is-highlight'), 2400);
    }
  }
  window.addEventListener('hashchange', openHashTarget);
  openHashTarget();

  // Initialize URL resolution & snippets on load
  applyUrlResolution();

  /* ---------- 7. Bookmarks Manager ---------- */
  function syncBookmarkUI() {
    const list = loadBookmarks();
    const badge = $('#bookmarkCountBadge');
    if (badge) badge.textContent = String(list.length);

    const ids = new Set(list.map((b) => b.id));
    $$('[data-bookmark-btn]').forEach((btn) => {
      btn.classList.toggle('starred', ids.has(btn.dataset.bookmarkBtn));
    });

    const container = $('#bookmarksListContainer');
    if (!container) return;
    if (!list.length) {
      container.innerHTML = `
        <div style="text-align:center;padding:40px 16px;color:var(--text-muted);">
          <p style="margin:0 0 6px;font-weight:700;color:var(--text-primary);">Belum ada endpoint tersimpan</p>
          <p style="margin:0;font-size:13px;">Klik ikon bintang (★) pada endpoint mana saja untuk menyimpan akses cepat saat bridging.</p>
        </div>`;
      return;
    }

    container.innerHTML = list.map((item) => `
      <div class="cmd-item" style="border:1px solid var(--border);margin-bottom:8px;">
        <a href="${escapeHtml(item.href)}" class="cmd-item-left" style="flex:1;color:inherit;">
          <span class="method-badge method-${escapeHtml(item.method.toLowerCase())}">${escapeHtml(item.method)}</span>
          <div style="min-width:0;">
            <div class="cmd-item-title">${escapeHtml(item.code ? item.code + ' ' : '')}${escapeHtml(item.title)}</div>
            <div class="cmd-item-sub">${escapeHtml(item.group_name)} · ${escapeHtml(item.page_title)}</div>
          </div>
        </a>
        <button type="button" class="icon-btn" style="width:28px;height:28px;" data-remove-bm="${escapeHtml(item.id)}" title="Hapus">✕</button>
      </div>
    `).join('');

    $$('[data-remove-bm]', container).forEach((btn) => {
      btn.addEventListener('click', () => {
        const next = loadBookmarks().filter((b) => b.id !== btn.dataset.removeBm);
        saveBookmarks(next);
        showToast('Dihapus dari Bookmark');
      });
    });
  }

  $$('[data-bookmark-btn]').forEach((btn) => {
    btn.addEventListener('click', () => {
      const card = btn.closest('[data-endpoint-card]');
      if (!card) return;
      const ep = JSON.parse(card.dataset.endpointJson || '{}');
      const list = loadBookmarks();
      const exists = list.some((b) => b.id === ep.id);
      if (exists) {
        saveBookmarks(list.filter((b) => b.id !== ep.id));
        showToast('Dihapus dari Bookmark');
      } else {
        list.unshift({
          id: ep.id,
          code: ep.code,
          title: ep.title,
          method: ep.method,
          group_name: ep.group_name,
          page_title: ep.page_title,
          href: ep.href,
        });
        saveBookmarks(list);
        showToast('Disimpan ke Bookmark ★');
      }
    });
  });

  const bmBackdrop = $('#bmDrawerBackdrop');
  $('#openBookmarksBtn')?.addEventListener('click', () => bmBackdrop?.classList.add('open'));
  $$('[data-close-bm]').forEach((b) => b.addEventListener('click', () => bmBackdrop?.classList.remove('open')));
  bmBackdrop?.addEventListener('click', (e) => {
    if (e.target === bmBackdrop) bmBackdrop.classList.remove('open');
  });
  syncBookmarkUI();

  /* ---------- 8. Command Palette (Ctrl+K) ---------- */
  const cmdBackdrop = $('#cmdBackdrop');
  const cmdInput = $('#cmdInput');
  const cmdResults = $('#cmdResults');
  const cmdCountLabel = $('#cmdCountLabel');
  let cmdMethodFilter = '';
  let cmdSelectedIdx = 0;
  let cmdCurrentItems = [];

  function renderCmdResults() {
    const index = Array.isArray(window.BPJS_SEARCH_INDEX) ? window.BPJS_SEARCH_INDEX : [];
    const q = (cmdInput?.value || '').trim().toLowerCase();

    const filtered = [];
    for (const item of index) {
      if (cmdMethodFilter && (item.method || '') !== cmdMethodFilter) continue;
      if (!q) {
        if (item.type === 'endpoint') filtered.push({ ...item, _score: 1 });
        continue;
      }
      const titleL = (item.title || '').toLowerCase();
      const urlL = (item.url || '').toLowerCase();
      const hay = `${item.code || ''} ${titleL} ${item.group_name || ''} ${item.page_title || ''} ${item.method || ''} ${urlL} ${item.summary || ''}`.toLowerCase();
      let score = 0;
      if (titleL.includes(q)) score += 10;
      if (urlL.includes(q)) score += 7;
      if ((item.code || '').toLowerCase().includes(q)) score += 6;
      if (hay.includes(q)) score += 3;
      if (score === 0 && q.includes(' ')) {
        const tokens = q.split(/\s+/).filter(Boolean);
        if (tokens.every((t) => hay.includes(t))) score = 2;
      }
      if (score > 0) filtered.push({ ...item, _score: score });
    }

    filtered.sort((a, b) => b._score - a._score);
    cmdCurrentItems = filtered.slice(0, 35);
    cmdSelectedIdx = 0;

    if (cmdCountLabel) {
      cmdCountLabel.textContent = `${filtered.length} hasil ditemukan`;
    }

    if (!cmdCurrentItems.length) {
      cmdResults.innerHTML = `<div style="text-align:center;padding:34px 16px;color:var(--text-muted);">Tidak ada endpoint yang cocok untuk "<strong>${escapeHtml(q)}</strong>".</div>`;
      return;
    }

    cmdResults.innerHTML = cmdCurrentItems.map((item, idx) => {
      const mBadge = item.method
        ? `<span class="method-badge method-${escapeHtml(item.method.toLowerCase())}">${escapeHtml(item.method)}</span>`
        : `<span class="method-badge" style="background:var(--bg-subtle);color:var(--text-secondary);">HAL</span>`;
      return `
        <a class="cmd-item ${idx === 0 ? 'selected' : ''}" href="${escapeHtml(item.href)}" data-cmd-idx="${idx}">
          <div class="cmd-item-left" style="flex:1;">
            ${mBadge}
            <div style="min-width:0;">
              <div class="cmd-item-title">${escapeHtml(item.code ? item.code + ' ' : '')}${escapeHtml(item.title)}</div>
              <div class="cmd-item-sub">${escapeHtml(item.group_name)} › ${escapeHtml(item.page_title)}${item.url ? ' · ' + escapeHtml(item.url) : ''}</div>
            </div>
          </div>
        </a>
      `;
    }).join('');
  }

  function openCmd() {
    if (!cmdBackdrop) return;
    cmdBackdrop.classList.add('open');
    renderCmdResults();
    setTimeout(() => cmdInput?.focus(), 30);
  }

  function closeCmd() {
    cmdBackdrop?.classList.remove('open');
  }

  $$('[data-open-cmd]').forEach((b) => b.addEventListener('click', openCmd));
  $$('[data-close-cmd]').forEach((b) => b.addEventListener('click', closeCmd));
  cmdBackdrop?.addEventListener('click', (e) => {
    if (e.target === cmdBackdrop) closeCmd();
  });

  cmdInput?.addEventListener('input', renderCmdResults);

  $$('[data-cmd-method]').forEach((btn) => {
    btn.addEventListener('click', () => {
      cmdMethodFilter = btn.dataset.cmdMethod || '';
      $$('[data-cmd-method]').forEach((b) => b.classList.remove('active'));
      btn.classList.add('active');
      renderCmdResults();
      cmdInput?.focus();
    });
  });

  document.addEventListener('keydown', (e) => {
    if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 'k') {
      e.preventDefault();
      if (cmdBackdrop?.classList.contains('open')) closeCmd();
      else openCmd();
      return;
    }
    if (e.key === 'Escape') {
      closeCmd();
      $('#credBackdrop')?.classList.remove('open');
      $('#tryDrawerBackdrop')?.classList.remove('open');
      bmBackdrop?.classList.remove('open');
      return;
    }
    if (cmdBackdrop?.classList.contains('open') && cmdCurrentItems.length) {
      if (e.key === 'ArrowDown') {
        e.preventDefault();
        cmdSelectedIdx = (cmdSelectedIdx + 1) % cmdCurrentItems.length;
        updateCmdSelection();
      } else if (e.key === 'ArrowUp') {
        e.preventDefault();
        cmdSelectedIdx = (cmdSelectedIdx - 1 + cmdCurrentItems.length) % cmdCurrentItems.length;
        updateCmdSelection();
      } else if (e.key === 'Enter') {
        e.preventDefault();
        const chosen = cmdCurrentItems[cmdSelectedIdx];
        if (chosen) window.location.href = chosen.href;
      }
    }
  });

  function updateCmdSelection() {
    $$('.cmd-item', cmdResults).forEach((el, idx) => {
      el.classList.toggle('selected', idx === cmdSelectedIdx);
      if (idx === cmdSelectedIdx) el.scrollIntoView({ block: 'nearest' });
    });
  }

  /* ---------- 9. Credential Profile Modal ---------- */
  const credBackdrop = $('#credBackdrop');
  function openCredModal() {
    const c = loadCreds();
    $('#credConsId').value = c.cons_id || '';
    $('#credSecretKey').value = c.secret_key || '';
    $('#credUserKey').value = c.user_key || '';
    $('#credUsername').value = c.username || '';
    $('#credPassword').value = c.password || '';
    $('#credKdAplikasi').value = c.kd_aplikasi || '095';
    $('#credXToken').value = c.x_token || '';
    credBackdrop?.classList.add('open');
  }

  $$('[data-open-creds]').forEach((b) => b.addEventListener('click', openCredModal));
  $$('[data-close-creds]').forEach((b) => b.addEventListener('click', () => credBackdrop?.classList.remove('open')));
  credBackdrop?.addEventListener('click', (e) => {
    if (e.target === credBackdrop) credBackdrop.classList.remove('open');
  });

  $('#credForm')?.addEventListener('submit', (e) => {
    e.preventDefault();
    saveCreds({
      cons_id: $('#credConsId').value.trim(),
      secret_key: $('#credSecretKey').value,
      user_key: $('#credUserKey').value.trim(),
      username: $('#credUsername').value.trim(),
      password: $('#credPassword').value,
      kd_aplikasi: $('#credKdAplikasi').value.trim() || '095',
      x_token: $('#credXToken').value.trim(),
    });
    credBackdrop?.classList.remove('open');
    showToast('Profil kredensial disimpan di browser!');
  });

  $('#clearCredsBtn')?.addEventListener('click', () => {
    localStorage.removeItem(STORAGE_KEYS.creds);
    syncCredIndicator();
    credBackdrop?.classList.remove('open');
    showToast('Profil kredensial dihapus.');
  });
  syncCredIndicator();

  /* ---------- 10. Slide-Over Try-It Sandbox Drawer ---------- */
  const tryBackdrop = $('#tryDrawerBackdrop');
  let activeTryEndpoint = null;
  let tryBaseResolvedUrl = '';

  function openTryDrawer(ep) {
    activeTryEndpoint = ep;
    tryBaseResolvedUrl = ep.resolved_url || ep.template_url || '';

    const badge = $('#tryMethodBadge');
    badge.textContent = ep.method;
    badge.className = 'method-badge method-' + ep.method.toLowerCase();
    $('#tryTitle').textContent = `${ep.code ? ep.code + ' ' : ''}${ep.title}`;
    $('#trySubtitle').textContent = `${ep.group_name} › ${ep.page_title}`;

    // Extract {placeholder} tokens from URL to render live path inputs
    const placeholders = Array.from(new Set((tryBaseResolvedUrl.match(/\{[^}]+\}/g) || [])));
    const wrap = $('#tryPathParamsWrap');
    const exampleMap = {};
    (ep.params || []).forEach((p) => {
      if (p.name && p.example) {
        exampleMap[p.name.toLowerCase()] = p.example;
      }
    });

    if (placeholders.length) {
      wrap.innerHTML = `<div style="font-size:12px;font-weight:700;color:var(--text-secondary);margin-bottom:6px;">Parameter Path URL</div>` +
        `<div class="form-grid">` +
        placeholders.map((ph, i) => {
          const cleanName = ph.slice(1, -1);
          const defVal = exampleMap[cleanName.toLowerCase()] || '';
          return `
            <div class="form-field">
              <label class="form-label"><code>${escapeHtml(ph)}</code></label>
              <input type="text" class="form-input mono" data-try-param="${escapeHtml(ph)}" value="${escapeHtml(defVal)}" placeholder="${escapeHtml(cleanName)}">
            </div>`;
        }).join('') +
        `</div>`;

      const recomputeUrl = () => {
        let out = tryBaseResolvedUrl;
        $$('[data-try-param]', wrap).forEach((inp) => {
          const v = inp.value.trim();
          if (v) out = out.replaceAll(inp.dataset.tryParam, encodeURIComponent(v));
        });
        $('#tryUrlInput').value = out;
      };
      $$('[data-try-param]', wrap).forEach((inp) => inp.addEventListener('input', recomputeUrl));
      recomputeUrl();
    } else {
      wrap.innerHTML = '';
      $('#tryUrlInput').value = tryBaseResolvedUrl;
    }

    const bodyWrap = $('#tryBodyWrap');
    const hasBody = ['POST', 'PUT', 'DELETE'].includes(ep.method);
    bodyWrap.style.display = hasBody ? '' : 'none';
    $('#tryBodyInput').value = ep.request_json || '';
    $('#tryResultBox').classList.remove('visible');

    tryBackdrop?.classList.add('open');
  }

  $$('[data-try-endpoint]').forEach((btn) => {
    btn.addEventListener('click', () => {
      const card = btn.closest('[data-endpoint-card]');
      if (!card) return;
      const ep = JSON.parse(card.dataset.endpointJson || '{}');
      openTryDrawer(ep);
    });
  });

  $$('[data-close-try]').forEach((b) => b.addEventListener('click', () => tryBackdrop?.classList.remove('open')));
  tryBackdrop?.addEventListener('click', (e) => {
    if (e.target === tryBackdrop) tryBackdrop.classList.remove('open');
  });

  $('#tryCopyCurlBtn')?.addEventListener('click', () => {
    if (!activeTryEndpoint) return;
    const url = $('#tryUrlInput').value.trim();
    const epClone = { ...activeTryEndpoint, request_json: $('#tryBodyInput').value };
    copyText(buildSnippet('curl', epClone, url), 'Perintah cURL disalin!');
  });

  async function executeTryRequest({ endpointId, mode, method, url, contentType, body, outBox, statusEl, latencyEl, prettyEl, wireEl, headersEl, wireTabBtn }) {
    const creds = loadCreds();
    try {
      const resp = await fetch('api.php?action=try_endpoint', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({
          endpoint_id: endpointId,
          mode,
          method,
          url,
          content_type: contentType,
          body,
          ...creds,
        }),
      });
      const data = await resp.json();
      outBox.classList.add('visible');

      if (!data.ok) {
        statusEl.textContent = 'ERROR';
        statusEl.className = 'status-pill status-err';
        latencyEl.textContent = data.latency_ms ? `${data.latency_ms} ms` : '';
        renderCodeElement(prettyEl, JSON.stringify(data, null, 2), 'json');
        renderCodeElement(wireEl, '// Tidak tersedia', 'text');
        renderCodeElement(headersEl, JSON.stringify(data.request?.headers || {}, null, 2), 'json');
        return;
      }

      statusEl.textContent = `HTTP ${data.http_status} (${data.mode === 'live' ? 'LIVE' : 'SIMULASI'})`;
      statusEl.className = 'status-pill ' + (data.http_status >= 200 && data.http_status < 300 ? 'status-ok' : 'status-err');
      latencyEl.textContent = `${data.latency_ms} ms`;

      renderCodeElement(prettyEl, data.response_pretty || '', 'json');
      if (data.encrypted_wire) {
        renderCodeElement(wireEl, data.encrypted_wire, 'json');
        if (wireTabBtn) wireTabBtn.style.display = '';
      } else {
        renderCodeElement(wireEl, '// Endpoint ini tidak mengembalikan response terenkripsi pada simulasi/response ini.', 'text');
      }
      renderCodeElement(headersEl, JSON.stringify(data.request?.headers || {}, null, 2), 'json');
    } catch (err) {
      showToast('Gagal memanggil backend PHP: ' + err.message);
    }
  }

  $('#trySendBtn')?.addEventListener('click', async () => {
    if (!activeTryEndpoint) return;
    const btn = $('#trySendBtn');
    const orig = btn.innerHTML;
    btn.disabled = true;
    btn.textContent = 'Memproses...';
    await executeTryRequest({
      endpointId: activeTryEndpoint.id,
      mode: $('#tryModeSelect').value,
      method: activeTryEndpoint.method,
      url: $('#tryUrlInput').value.trim(),
      contentType: activeTryEndpoint.content_type,
      body: $('#tryBodyInput').value,
      outBox: $('#tryResultBox'),
      statusEl: $('#tryStatusPill'),
      latencyEl: $('#tryLatencyPill'),
      prettyEl: $('#tryRespPretty'),
      wireEl: $('#tryRespWire'),
      headersEl: $('#tryRespHeaders'),
      wireTabBtn: $('#tryWireTabBtn'),
    });
    btn.disabled = false;
    btn.innerHTML = orig;
  });

  /* ---------- 11. Developer Tools Workbench (?tool=...) ---------- */
  $$('[data-tool-tab]').forEach((btn) => {
    btn.addEventListener('click', () => {
      const target = btn.dataset.toolTab;
      $$('[data-tool-tab]').forEach((b) => b.classList.toggle('active', b.dataset.toolTab === target));
      $$('[data-tool-panel]').forEach((p) => p.classList.toggle('active', p.dataset.toolPanel === target));
      const url = new URL(window.location.href);
      url.searchParams.set('tool', target);
      history.replaceState({}, '', url.toString());
    });
  });

  // 11a. Signature Generator
  $('#sigNowBtn')?.addEventListener('click', () => {
    $('#sigTimestamp').value = String(Math.floor(Date.now() / 1000));
  });

  $('#sigPresetBtn')?.addEventListener('click', () => {
    $('#sigConsId').value = '1234';
    $('#sigSecretKey').value = 'pwd';
    $('#sigTimestamp').value = '433223232';
    $('#sigUserKey').value = 'd795b04f4a72d74fae727be9da0xxxxx';
    $('#sigUsername').value = 'usernamePcare';
    $('#sigPassword').value = 'passwordPcare';
    $('#sigKdAplikasi').value = '095';
    $('#sigForm')?.requestSubmit();
  });

  $('#sigLoadCredsBtn')?.addEventListener('click', () => {
    const c = loadCreds();
    if (!c.cons_id) {
      showToast('Belum ada kredensial tersimpan. Buka menu Kredensial dulu.');
      return;
    }
    $('#sigConsId').value = c.cons_id || '';
    $('#sigSecretKey').value = c.secret_key || '';
    $('#sigUserKey').value = c.user_key || '';
    $('#sigUsername').value = c.username || '';
    $('#sigPassword').value = c.password || '';
    $('#sigKdAplikasi').value = c.kd_aplikasi || '095';
    showToast('Kredensial dimuat!');
  });

  $('#sigForm')?.addEventListener('submit', async (e) => {
    e.preventDefault();
    const payload = {
      cons_id: $('#sigConsId').value.trim(),
      secret_key: $('#sigSecretKey').value,
      timestamp: $('#sigTimestamp').value.trim(),
      user_key: $('#sigUserKey').value.trim(),
      username: $('#sigUsername').value.trim(),
      password: $('#sigPassword').value,
      kd_aplikasi: $('#sigKdAplikasi').value.trim() || '095',
    };
    const resp = await fetch('api.php?action=generate_signature', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify(payload),
    });
    const res = await resp.json();
    if (!res.ok) {
      showToast(res.error || 'Gagal generate signature.');
      return;
    }

    const d = res.data;
    $('#sigResultBox').classList.add('visible');
    $('#sigMetaTime').textContent = `UTC: ${d.timestamp_utc_iso}`;

    const rows = [
      ['X-cons-id', d.cons_id],
      ['X-timestamp', d.timestamp],
      ['Salt (consId&timestamp)', d.salt],
      ['X-signature (Base64)', d.signature],
      ['X-signature (URL-encoded)', d.signature_urlencoded],
      ...(d.headers.user_key ? [['user_key', d.headers.user_key]] : []),
      ...(d.x_authorization ? [['X-authorization', 'Basic ' + d.x_authorization]] : []),
      ['Decrypt Key (cons+sec+ts)', d.decrypt_key],
    ];

    const tbody = $('#sigOutputTable tbody');
    tbody.innerHTML = rows.map(([k, v]) => `
      <tr>
        <td><strong>${escapeHtml(k)}</strong></td>
        <td><code style="word-break:break-all;font-size:12.3px;color:var(--brand);">${escapeHtml(v)}</code></td>
        <td><button type="button" class="btn btn-secondary btn-sm" data-copy-val="${escapeHtml(v)}">Salin</button></td>
      </tr>
    `).join('');
    $$('[data-copy-val]', tbody).forEach((b) => {
      b.addEventListener('click', () => copyText(b.dataset.copyVal || '', 'Nilai disalin!'));
    });

    const headerLines = Object.entries(d.headers).map(([k, v]) => `${k}: ${v}`).join('\n');
    $('#sigHeadersPreview').textContent = headerLines;
    $('#copySigHeadersBtn').onclick = () => copyText(headerLines, 'HTTP Headers disalin!');
  });

  // 11b. AES-256-CBC + LZ-String Decryptor
  $('#decForm')?.addEventListener('submit', async (e) => {
    e.preventDefault();
    const resp = await fetch('api.php?action=decrypt', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({
        cons_id: $('#decConsId').value.trim(),
        secret_key: $('#decSecretKey').value,
        timestamp: $('#decTimestamp').value.trim(),
        custom_key: $('#decCustomKey').value.trim(),
        cipher: $('#decCipher').value.trim(),
      }),
    });
    const res = await resp.json();
    const box = $('#decResultBox');
    box.classList.add('visible');
    const pill = $('#decStatusPill');
    const stageLbl = $('#decStageLabel');
    const pre = $('#decOutputPre');

    if (!res.ok) {
      pill.textContent = 'Gagal Dekripsi';
      pill.className = 'status-pill status-err';
      stageLbl.textContent = '';
      renderCodeElement(pre, res.error || 'Terjadi kesalahan.', 'text');
      return;
    }

    pill.textContent = 'Dekripsi Berhasil';
    pill.className = 'status-pill status-ok';
    stageLbl.textContent = res.stage === 'aes_and_lzstring'
      ? 'AES-256-CBC → LZ-String Decompress OK'
      : (res.note || 'AES-256-CBC OK');
    const outText = res.pretty_json || res.plaintext || '';
    renderCodeElement(pre, outText, res.is_json ? 'json' : 'text');
    $('#copyDecOutputBtn').onclick = () => copyText(outText, 'Hasil dekripsi disalin!');
  });

  $('#decDemoBtn')?.addEventListener('click', async () => {
    const resp = await fetch('api.php?action=encrypt_demo', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({
        cons_id: $('#decConsId').value.trim() || '743627386',
        secret_key: $('#decSecretKey').value || 'bpjs-demo-secret',
        timestamp: $('#decTimestamp').value.trim() || String(Math.floor(Date.now() / 1000)),
      }),
    });
    const res = await resp.json();
    if (!res.ok) return;
    $('#decConsId').value = res.cons_id;
    $('#decSecretKey').value = res.secret_key;
    $('#decTimestamp').value = res.timestamp;
    $('#decCustomKey').value = '';
    $('#decCipher').value = res.data.cipher_base64;
    showToast('Contoh ciphertext dibuat — langsung mendekripsi...');
    $('#decForm')?.requestSubmit();
  });

  // 11c. e-Rekam Medis dataMR GZip + AES
  const pendingFhir = sessionStorage.getItem('bpjs_pending_fhir');
  if (pendingFhir && $('#mrPlaintext')) {
    $('#mrPlaintext').value = pendingFhir;
    sessionStorage.removeItem('bpjs_pending_fhir');
  }

  $('#mrLoadSampleBtn')?.addEventListener('click', () => {
    $('#mrPlaintext').value = JSON.stringify({
      resourceType: 'Bundle',
      id: '0901R001-1193709-34-19c94c1a-1b06-4716-a952-6127c45a09a8',
      meta: { lastUpdated: '2026-08-19 10:18:25' },
      identifier: { system: 'sep', value: '0901R0011218V047118' },
      type: 'document',
      entry: [{ resource: { resourceType: 'Patient', name: [{ text: 'NURUL' }], gender: 'female' } }],
    }, null, 2);
  });

  $('#mrEncryptBtn')?.addEventListener('click', async () => {
    const resp = await fetch('api.php?action=datamg_encrypt', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({
        cons_id: $('#mrConsId').value.trim(),
        secret_key: $('#mrSecretKey').value,
        kode_rs: $('#mrKodeRs').value.trim(),
        payload: $('#mrPlaintext').value,
        mode: $('#mrMode').value,
      }),
    });
    const res = await resp.json();
    if (!res.ok) {
      showToast(res.error || 'Gagal mengenkripsi dataMR.');
      return;
    }
    $('#mrCiphertext').value = res.dataMR;
    $('#mrCompressionStats').textContent = `${res.original_bytes}B → ${res.compressed_bytes}B (hemat ${res.ratio_percent}%)`;
    showToast('Berhasil kompresi GZip & enkripsi AES-256-CBC!');
  });

  $('#mrDecryptBtn')?.addEventListener('click', async () => {
    const resp = await fetch('api.php?action=datamg_decrypt', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({
        cons_id: $('#mrConsId').value.trim(),
        secret_key: $('#mrSecretKey').value,
        kode_rs: $('#mrKodeRs').value.trim(),
        data_mr: $('#mrCiphertext').value.trim(),
      }),
    });
    const res = await resp.json();
    if (!res.ok) {
      showToast(res.error || 'Gagal mendekripsi dataMR.');
      return;
    }
    $('#mrPlaintext').value = res.pretty_json || res.plaintext || '';
    showToast('Dekripsi & dekompresi GZip dataMR berhasil!');
  });

  $('#mrCopyCipherBtn')?.addEventListener('click', () => {
    const v = $('#mrCiphertext')?.value || '';
    if (v) copyText(v, 'String dataMR disalin!');
  });

  // 11d. API Playground Tab
  const pgSelect = $('#pgEndpointSelect');
  pgSelect?.addEventListener('change', () => {
    const opt = pgSelect.selectedOptions[0];
    if (!opt || !opt.value) return;
    $('#pgMethod').value = opt.dataset.method || 'GET';
    $('#pgUrl').value = opt.dataset.url || '';
    $('#pgBody').value = opt.dataset.body || '';
  });

  $('#pgSendBtn')?.addEventListener('click', async () => {
    const opt = pgSelect?.selectedOptions[0];
    await executeTryRequest({
      endpointId: opt?.value || '',
      mode: $('#pgMode').value,
      method: $('#pgMethod').value,
      url: $('#pgUrl').value.trim(),
      contentType: opt?.dataset.ct || 'application/json; charset=utf-8',
      body: $('#pgBody').value,
      outBox: $('#pgResultBox'),
      statusEl: $('#pgStatusBadge'),
      latencyEl: $('#pgLatency'),
      prettyEl: $('#pgRespDecoded'),
      wireEl: $('#pgRespWire'),
      headersEl: $('#pgRespHeaders'),
      wireTabBtn: $('#pgWireTab'),
    });
  });

  /* ---------- 12. Right Rail TOC Scroll-Spy ---------- */
  const tocLinks = $$('[data-toc-target]');
  if (tocLinks.length && 'IntersectionObserver' in window) {
    const linkMap = new Map(tocLinks.map((a) => [a.dataset.tocTarget, a]));
    const observer = new IntersectionObserver(
      (entries) => {
        entries.forEach((entry) => {
          if (entry.isIntersecting) {
            tocLinks.forEach((a) => a.classList.remove('active'));
            const active = linkMap.get(entry.target.id);
            if (active) active.classList.add('active');
          }
        });
      },
      { rootMargin: '-85px 0px -70% 0px', threshold: 0.01 }
    );
    tocLinks.forEach((a) => {
      const target = document.getElementById(a.dataset.tocTarget);
      if (target) observer.observe(target);
    });
  }
})();
