<?php
declare(strict_types=1);

require_once __DIR__ . '/src/LZString.php';
require_once __DIR__ . '/src/CryptoHelper.php';
require_once __DIR__ . '/src/CatalogRepository.php';
require_once __DIR__ . '/src/ViewHelper.php';

use BpjsKatalog\CatalogRepository;
use BpjsKatalog\ViewHelper as V;

$repo = new CatalogRepository(__DIR__ . '/data');
$meta = $repo->getMeta();
$groups = $repo->getGroups();
$stats = $repo->getStats();

$groupParam = isset($_GET['group']) ? trim((string) $_GET['group']) : '';
$pageParam  = isset($_GET['page']) ? trim((string) $_GET['page']) : '';
$toolParam  = isset($_GET['tool']) ? trim((string) $_GET['tool']) : '';

$viewMode = 'home';
$currentGroup = null;
$currentPage = null;
$activeTool = 'signature';
$docTitle = $meta['title'];

if ($toolParam !== '') {
    $viewMode = 'tools';
    $activeTool = $toolParam;
    $docTitle = 'Developer Tools — ' . $meta['short_title'];
} elseif ($groupParam !== '') {
    $foundGroup = $repo->getGroup($groupParam);
    if ($foundGroup !== null) {
        $targetPageId = $pageParam !== '' ? $pageParam : ($foundGroup['pages'][0]['id'] ?? '');
        $foundPage = $repo->getPage($groupParam, $targetPageId);
        if ($foundPage !== null) {
            $viewMode = 'page';
            $currentGroup = $foundPage['group'];
            $currentPage = $foundPage['page'];
            $docTitle = $currentPage['title'] . ' (' . $currentGroup['name'] . ') — ' . $meta['short_title'];
        }
    }
}

// Build search index JSON for instant client-side Ctrl+K search
$searchIndexJson = (string) json_encode(
    $repo->getSearchIndex(),
    JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE
);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= V::e($docTitle) ?></title>
    <meta name="description" content="<?= V::e($meta['subtitle']) ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
    <script>
        (function() {
            const saved = localStorage.getItem('bpjs_theme');
            if (saved === 'dark' || (!saved && window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
                document.documentElement.setAttribute('data-theme', 'dark');
            }
        })();
    </script>
</head>
<body>

<!-- Sticky Top Bar -->
<header class="topbar">
    <div class="topbar-left">
        <button type="button" class="icon-btn mobile-menu-btn" id="mobileMenuBtn" aria-label="Toggle menu">
            <?= V::icon('menu', 18) ?>
        </button>
        <a href="?" class="brand-link">
            <div class="brand-logo" aria-hidden="true">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
                    <path d="M12 8v8"/>
                    <path d="M8 12h8"/>
                </svg>
            </div>
            <div class="brand-meta">
                <span class="brand-title">
                    BPJS Trust Mark
                    <span class="env-pill">DEV</span>
                </span>
                <span class="brand-sub">Web Service API Catalog · <?= (int) $stats['endpoints'] ?> Endpoint</span>
            </div>
        </a>
    </div>

    <button type="button" class="topbar-search-btn" data-open-cmd aria-label="Cari endpoint">
        <span class="search-hint">
            <?= V::icon('search', 15) ?>
            <span>Cari SEP, Rujukan, Antrean, PCare, FHIR...</span>
        </span>
        <span class="kbd">Ctrl K</span>
    </button>

    <div class="topbar-actions">
        <button type="button" class="pill-btn" id="resolveUrlToggle" title="Beralih antara placeholder {Base URL} dan URL Development lengkap">
            <?= V::icon('link', 14) ?>
            <span class="hide-mobile" id="resolveUrlLabel">Template URL</span>
        </button>

        <button type="button" class="pill-btn" id="credProfileBtn" data-open-creds title="Atur Kredensial Cons-ID / Secret / User Key">
            <span class="dot-status"></span>
            <?= V::icon('key', 14) ?>
            <span class="hide-mobile">Kredensial</span>
        </button>

        <button type="button" class="pill-btn" id="openBookmarksBtn" title="Endpoint Tersimpan">
            <?= V::icon('star', 14) ?>
            <span class="badge-count" id="bookmarkCountBadge">0</span>
        </button>

        <button type="button" class="icon-btn" id="themeToggleBtn" aria-label="Ubah tema terang/gelap" title="Ganti tema Light / Dark">
            <span id="themeIconSun" style="display:none;"><?= V::icon('sun', 17) ?></span>
            <span id="themeIconMoon"><?= V::icon('moon', 17) ?></span>
        </button>
    </div>
</header>

<div class="app-shell">
    <!-- Left Navigation Sidebar -->
    <aside class="sidebar" id="sidebarNav" aria-label="Navigasi Katalog">
        <div class="sidebar-quick-links">
            <a class="nav-item <?= $viewMode === 'home' ? 'active' : '' ?>" href="?">
                <span class="nav-item-left"><?= V::icon('home', 16) ?><span>Dashboard &amp; Ringkasan</span></span>
            </a>
            <a class="nav-item <?= $viewMode === 'tools' ? 'active' : '' ?>" href="?tool=signature">
                <span class="nav-item-left"><?= V::icon('wrench', 16) ?><span>Developer Tools</span></span>
                <span class="tag-pill tag-new" style="font-size:9.5px;padding:1px 6px;">LIVE</span>
            </a>
            <a class="nav-item" href="api.php?action=export_postman">
                <span class="nav-item-left"><?= V::icon('download', 16) ?><span>Export Postman v2.1</span></span>
            </a>
        </div>

        <div class="sidebar-filter-wrap">
            <?= V::icon('search', 14) ?>
            <input type="search" class="sidebar-filter" id="sidebarFilterInput" placeholder="Filter modul / halaman...">
        </div>

        <div class="sidebar-section-label">8 Kelompok Layanan (50 Hal)</div>

        <nav id="sidebarGroups">
            <?php foreach ($groups as $g):
                $isActiveGroup = ($currentGroup !== null && $currentGroup['id'] === $g['id']);
                $defaultOpen = $isActiveGroup || ($viewMode === 'home' && in_array($g['id'], ['vclaim', 'antrean-rs'], true));
            ?>
            <div class="nav-group <?= $defaultOpen ? 'open' : '' ?>" data-nav-group="<?= V::e($g['id']) ?>">
                <button type="button" class="nav-group-trigger" data-group-toggle>
                    <span class="nav-group-title">
                        <span class="group-dot" style="background: <?= V::e($g['accent']) ?>;"><?= V::e($g['section_num']) ?></span>
                        <span style="overflow:hidden;text-overflow:ellipsis;white-space:nowrap;"><?= V::e($g['name']) ?></span>
                    </span>
                    <span class="nav-group-chevron"><?= V::icon('chevron-right', 15) ?></span>
                </button>
                <div class="nav-group-pages">
                    <?php foreach ($g['pages'] ?? [] as $pg):
                        $isActivePage = $isActiveGroup && $currentPage !== null && $currentPage['id'] === $pg['id'];
                        $cnt = count($pg['endpoints'] ?? []);
                        if ($cnt === 0 && !empty($pg['fhir_resources'])) {
                            $cnt = count($pg['fhir_resources']);
                        }
                    ?>
                        <a
                            class="nav-page-link <?= $isActivePage ? 'active' : '' ?>"
                            href="?group=<?= urlencode($g['id']) ?>&amp;page=<?= urlencode($pg['id']) ?>"
                            data-sidebar-text="<?= V::e(strtolower($g['name'] . ' ' . $pg['code'] . ' ' . $pg['title'])) ?>"
                        >
                            <span class="nav-page-name"><?= V::e($pg['code']) ?> <?= V::e($pg['title']) ?></span>
                            <?php if ($cnt > 0): ?>
                                <span class="nav-page-count"><?= $cnt ?></span>
                            <?php endif; ?>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endforeach; ?>
        </nav>
    </aside>

    <!-- Main Content Container + Right TOC -->
    <main class="main-content">
        <div class="content-container">
            <?php
            if ($viewMode === 'tools') {
                require __DIR__ . '/views/tools.php';
            } elseif ($viewMode === 'page' && $currentGroup !== null && $currentPage !== null) {
                require __DIR__ . '/views/page.php';
            } else {
                require __DIR__ . '/views/home.php';
            }
            ?>
        </div>

        <?php if ($viewMode === 'page' && $currentPage !== null && (!empty($currentPage['endpoints']) || !empty($currentPage['fhir_resources']))): ?>
        <aside class="toc-rail" aria-label="Di halaman ini">
            <h4 class="toc-title">Di Halaman Ini</h4>
            <ul class="toc-list">
                <?php foreach ($currentPage['endpoints'] ?? [] as $ep): ?>
                    <li>
                        <a class="toc-link" href="#<?= V::e($ep['id']) ?>" data-toc-target="<?= V::e($ep['id']) ?>">
                            <span class="toc-method-dot <?= V::methodClass((string) $ep['method']) ?>"></span>
                            <span><?= V::e($ep['code']) ?> <?= V::e($ep['title']) ?></span>
                        </a>
                    </li>
                <?php endforeach; ?>
                <?php foreach ($currentPage['fhir_resources'] ?? [] as $res): ?>
                    <li>
                        <a class="toc-link" href="#<?= V::e($res['id']) ?>" data-toc-target="<?= V::e($res['id']) ?>">
                            <span class="toc-method-dot method-fhir"></span>
                            <span><?= V::e($res['name']) ?></span>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
        </aside>
        <?php endif; ?>
    </main>
</div>

<!-- Command Palette Modal (Ctrl+K) -->
<div class="backdrop" id="cmdBackdrop" role="dialog" aria-modal="true" aria-label="Pencarian cepat katalog API">
    <div class="cmd-modal">
        <div class="cmd-input-row">
            <?= V::icon('search', 18) ?>
            <input type="text" class="cmd-input" id="cmdInput" placeholder="Ketik nama endpoint, URL, kode (mis. SEP 2.0, PRB, PCare, DPHO, FHIR)..." autocomplete="off">
            <button type="button" class="icon-btn" style="width:28px;height:28px;" data-close-cmd aria-label="Tutup">
                <?= V::icon('x', 15) ?>
            </button>
        </div>
        <div class="cmd-filters" id="cmdMethodFilters">
            <button type="button" class="filter-pill active" data-cmd-method="">Semua</button>
            <button type="button" class="filter-pill" data-cmd-method="GET">GET</button>
            <button type="button" class="filter-pill" data-cmd-method="POST">POST</button>
            <button type="button" class="filter-pill" data-cmd-method="PUT">PUT</button>
            <button type="button" class="filter-pill" data-cmd-method="DELETE">DELETE</button>
            <button type="button" class="filter-pill" data-cmd-method="FHIR">FHIR</button>
        </div>
        <div class="cmd-results" id="cmdResults"></div>
        <div class="cmd-footer">
            <span>Gunakan <span class="kbd">↑</span> <span class="kbd">↓</span> untuk navigasi, <span class="kbd">Enter</span> untuk buka</span>
            <span id="cmdCountLabel"></span>
        </div>
    </div>
</div>

<!-- Credential Profile Modal -->
<div class="backdrop" id="credBackdrop" role="dialog" aria-modal="true" aria-label="Profil Kredensial BPJS">
    <div class="cmd-modal" style="max-width:560px;">
        <div class="drawer-header">
            <h3><?= V::icon('key', 17) ?> Profil Kredensial BPJS (Lokal Browser)</h3>
            <button type="button" class="icon-btn" style="width:30px;height:30px;" data-close-creds><?= V::icon('x', 15) ?></button>
        </div>
        <div style="padding:18px 20px;">
            <p style="margin:0 0 14px;font-size:12.8px;color:var(--text-secondary);">
                Kredensial disimpan aman hanya di <code>localStorage</code> browser Anda untuk mengisi otomatis Signature Generator, Decryptor, dan Try-It Sandbox.
            </p>
            <form id="credForm">
                <div class="form-grid">
                    <div class="form-field">
                        <label class="form-label">Consumer ID (<code>X-cons-id</code>)</label>
                        <input type="text" class="form-input mono" id="credConsId" placeholder="743627386">
                    </div>
                    <div class="form-field">
                        <label class="form-label">Consumer Secret</label>
                        <input type="password" class="form-input mono" id="credSecretKey" placeholder="secretkey">
                    </div>
                    <div class="form-field full">
                        <label class="form-label"><code>user_key</code></label>
                        <input type="text" class="form-input mono" id="credUserKey" placeholder="d795b04f4a72d74fae727be9da0xxxxx">
                    </div>
                    <div class="form-field">
                        <label class="form-label">Username PCare / WS RS</label>
                        <input type="text" class="form-input mono" id="credUsername" placeholder="opsional">
                    </div>
                    <div class="form-field">
                        <label class="form-label">Password PCare / WS RS</label>
                        <input type="password" class="form-input mono" id="credPassword" placeholder="opsional">
                    </div>
                    <div class="form-field">
                        <label class="form-label">Kode Aplikasi PCare</label>
                        <input type="text" class="form-input mono" id="credKdAplikasi" value="095">
                    </div>
                    <div class="form-field">
                        <label class="form-label"><code>x-token</code> (WS Antrean RS/FKTP)</label>
                        <input type="text" class="form-input mono" id="credXToken" placeholder="opsional">
                    </div>
                </div>
                <div style="display:flex;justify-content:space-between;align-items:center;margin-top:16px;gap:8px;">
                    <button type="button" class="btn btn-secondary btn-sm" id="clearCredsBtn">Hapus Kredensial</button>
                    <div style="display:flex;gap:8px;">
                        <button type="button" class="btn btn-secondary btn-sm" data-close-creds>Batal</button>
                        <button type="submit" class="btn btn-primary btn-sm">Simpan ke Browser</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Try-It Slide-Over Drawer -->
<div class="drawer-backdrop" id="tryDrawerBackdrop" role="dialog" aria-modal="true" aria-label="Try It API Sandbox">
    <div class="drawer-panel">
        <div class="drawer-header">
            <div style="display:flex;align-items:center;gap:10px;min-width:0;">
                <span class="method-badge method-get" id="tryMethodBadge">GET</span>
                <div style="min-width:0;">
                    <h3 id="tryTitle" style="white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">Try Endpoint</h3>
                    <div id="trySubtitle" style="font-size:11.5px;color:var(--text-muted);"></div>
                </div>
            </div>
            <button type="button" class="icon-btn" style="width:32px;height:32px;" data-close-try><?= V::icon('x', 16) ?></button>
        </div>
        <div class="drawer-body">
            <div class="form-field" style="margin-bottom:12px;">
                <label class="form-label">
                    <span>Mode Eksekusi</span>
                    <button type="button" class="btn btn-secondary btn-sm" style="padding:2px 8px;font-size:11px;" data-open-creds>Atur Kredensial</button>
                </label>
                <select class="form-select" id="tryModeSelect">
                    <option value="simulate">Mode Simulasi (Instan + Demo Enkripsi AES/LZ-String)</option>
                    <option value="live">Mode Live Proxy (PHP cURL ke Server BPJS)</option>
                </select>
            </div>

            <div class="form-field" style="margin-bottom:12px;">
                <label class="form-label">Request URL</label>
                <input type="text" class="form-input mono" id="tryUrlInput">
            </div>

            <div id="tryPathParamsWrap" style="margin-bottom:12px;"></div>

            <div class="form-field" id="tryBodyWrap" style="margin-bottom:14px;">
                <label class="form-label">Request Body (JSON)</label>
                <textarea class="form-textarea mono" id="tryBodyInput" style="min-height:130px;"></textarea>
            </div>

            <div style="display:flex;gap:8px;margin-bottom:16px;">
                <button type="button" class="btn btn-primary" id="trySendBtn" style="flex:1;">
                    <?= V::icon('play', 14) ?> Jalankan Request
                </button>
                <button type="button" class="btn btn-secondary" id="tryCopyCurlBtn">
                    <?= V::icon('copy', 14) ?> cURL
                </button>
            </div>

            <div class="result-box" id="tryResultBox">
                <div class="result-meta">
                    <span class="status-pill status-ok" id="tryStatusPill">HTTP 200</span>
                    <span class="mono" style="font-size:11.5px;color:var(--text-muted);" id="tryLatencyPill"></span>
                </div>
                <div style="padding:12px;">
                    <div class="code-stage" data-code-stage>
                        <div class="code-stage-bar">
                            <div class="code-tabs">
                                <button type="button" class="code-tab active" data-tab-idx="0">Decrypted JSON</button>
                                <button type="button" class="code-tab" data-tab-idx="1" id="tryWireTabBtn">Wire Encrypted</button>
                                <button type="button" class="code-tab" data-tab-idx="2">Headers Terkirim</button>
                            </div>
                            <button type="button" class="copy-code-btn" data-copy-active-code><?= V::icon('copy', 13) ?> Salin</button>
                        </div>
                        <pre class="code-pane active" data-pane-idx="0" data-lang="json" id="tryRespPretty"></pre>
                        <pre class="code-pane" data-pane-idx="1" data-lang="json" id="tryRespWire"></pre>
                        <pre class="code-pane" data-pane-idx="2" data-lang="json" id="tryRespHeaders"></pre>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Bookmarks Slide-Over Drawer -->
<div class="drawer-backdrop" id="bmDrawerBackdrop" role="dialog" aria-modal="true" aria-label="Endpoint Tersimpan">
    <div class="drawer-panel" style="max-width:440px;">
        <div class="drawer-header">
            <h3><?= V::icon('star', 17) ?> Endpoint Tersimpan</h3>
            <button type="button" class="icon-btn" style="width:32px;height:32px;" data-close-bm><?= V::icon('x', 16) ?></button>
        </div>
        <div class="drawer-body" id="bookmarksListContainer"></div>
    </div>
</div>

<!-- Toast Feedback -->
<div class="toast" id="toastEl" role="status" aria-live="polite"></div>

<script>
window.BPJS_SEARCH_INDEX = <?= $searchIndexJson ?>;
</script>
<script src="assets/js/app.js"></script>
</body>
</html>
