<?php
declare(strict_types=1);

use BpjsKatalog\CatalogRepository;
use BpjsKatalog\ViewHelper as V;

/** @var CatalogRepository $repo */
/** @var array<string, mixed> $currentGroup */
/** @var array<string, mixed> $currentPage */

$baseUrl = (string) ($currentGroup['base_url'] ?? '');
$endpoints = $currentPage['endpoints'] ?? [];
$fhirResources = $currentPage['fhir_resources'] ?? [];
$pageType = (string) ($currentPage['type'] ?? 'endpoints');
?>
<nav class="breadcrumbs" aria-label="Breadcrumb">
    <a href="?">Dashboard</a>
    <span>/</span>
    <span>§<?= V::e($currentGroup['section_num']) ?> <?= V::e($currentGroup['name']) ?></span>
    <span>/</span>
    <span style="color:var(--text-primary);font-weight:700;"><?= V::e($currentPage['title']) ?></span>
</nav>

<header class="page-header">
    <div class="page-header-top">
        <div>
            <div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap;">
                <span class="page-code-badge">§<?= V::e($currentPage['code']) ?></span>
                <span class="tag-pill tag-neutral"><?= V::e($currentGroup['auth_label']) ?></span>
                <?php if (!empty($endpoints)): ?>
                    <span class="tag-pill tag-new"><?= count($endpoints) ?> Endpoint</span>
                <?php elseif (!empty($fhirResources)): ?>
                    <span class="tag-pill tag-new"><?= count($fhirResources) ?> Resource FHIR</span>
                <?php endif; ?>
            </div>
            <h1><?= V::e($currentPage['title']) ?></h1>
        </div>
        <div style="display:flex;gap:8px;flex-wrap:wrap;">
            <?php if (!empty($currentPage['tool_cta'])): ?>
                <a class="btn btn-primary btn-sm" href="?tool=<?= urlencode($currentPage['tool_cta']) ?>">
                    <?= V::icon('zap', 14) ?> Buka Tool Interaktif
                </a>
            <?php endif; ?>
            <a class="btn btn-secondary btn-sm" href="api.php?action=export_postman&amp;group=<?= urlencode($currentGroup['id']) ?>">
                <?= V::icon('download', 14) ?> Export Postman (<?= V::e($currentGroup['name']) ?>)
            </a>
        </div>
    </div>

    <?php if (!empty($currentPage['summary'])): ?>
        <p class="page-summary"><?= V::e($currentPage['summary']) ?></p>
    <?php endif; ?>

    <?php if ($baseUrl !== ''): ?>
        <div class="baseurl-strip">
            <span style="font-weight:700;color:var(--text-muted);">Base URL Dev:</span>
            <code><?= V::e($baseUrl) ?></code>
            <button type="button" class="btn btn-secondary btn-sm" style="margin-left:auto;" data-copy-text="<?= V::e($baseUrl) ?>">
                <?= V::icon('copy', 13) ?> Salin Base URL
            </button>
        </div>
    <?php endif; ?>
</header>

<?php /* Callout / formula blocks */ ?>
<?php foreach ($currentPage['blocks'] ?? [] as $blk):
    $kind = $blk['kind'] ?? 'info';
?>
    <div class="callout callout-<?= V::e($kind) ?>">
        <div class="callout-title">
            <?= V::icon($kind === 'warning' ? 'lock' : ($kind === 'formula' ? 'code' : 'shield'), 15) ?>
            <span><?= V::e($blk['title']) ?></span>
        </div>
        <?php if ($kind === 'formula'): ?>
            <pre><?= V::e($blk['body']) ?></pre>
        <?php else: ?>
            <div><?= V::e($blk['body']) ?></div>
        <?php endif; ?>
    </div>
<?php endforeach; ?>

<?php /* Page-level Reference Tables (e.g. Base URL, Header Wajib, formPRB, Ref_TACC, LOINC) */ ?>
<?php foreach ($currentPage['tables'] ?? [] as $tbl): ?>
    <div class="table-card table-card--ref">
        <div class="table-card-header">
            <span class="table-card-title"><?= V::icon('code', 14) ?> <?= V::e($tbl['title']) ?></span>
            <span class="table-count-pill"><?= count($tbl['rows']) ?> baris</span>
        </div>
        <div class="table-scroll">
            <table class="data-table">
                <thead>
                    <tr>
                        <?php foreach ($tbl['columns'] as $col): ?>
                            <th><?= V::e($col) ?></th>
                        <?php endforeach; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($tbl['rows'] as $row): ?>
                        <tr>
                            <?php foreach ($row as $idx => $cell): ?>
                                <td>
                                    <?php if ($idx === 0 || str_starts_with((string) $cell, 'https://')): ?>
                                        <code style="font-size:12.3px;color:<?= str_starts_with((string) $cell, 'https://') ? 'var(--brand)' : 'var(--blue)' ?>;"><?= V::e((string) $cell) ?></code>
                                    <?php else: ?>
                                        <?= V::e((string) $cell) ?>
                                    <?php endif; ?>
                                </td>
                            <?php endforeach; ?>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
<?php endforeach; ?>

<?php /* Multi-language code tabs for Guide pages (Signature / Decrypt / Help) */ ?>
<?php if (!empty($currentPage['code_tabs'])): ?>
    <div class="code-stage" data-code-stage>
        <div class="code-stage-bar">
            <div class="code-tabs">
                <?php foreach ($currentPage['code_tabs'] as $i => $tab): ?>
                    <button type="button" class="code-tab <?= $i === 0 ? 'active' : '' ?>" data-tab-idx="<?= $i ?>">
                        <?= V::e($tab['lang']) ?>
                    </button>
                <?php endforeach; ?>
            </div>
            <button type="button" class="copy-code-btn" data-copy-active-code>
                <?= V::icon('copy', 13) ?> Salin Kode
            </button>
        </div>
        <?php foreach ($currentPage['code_tabs'] as $i => $tab): ?>
            <pre class="code-pane <?= $i === 0 ? 'active' : '' ?>" data-pane-idx="<?= $i ?>" data-lang="<?= V::e($tab['syntax']) ?>"><?= V::e($tab['code']) ?></pre>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<?php /* HL7 FHIR Medical Record Explorer (§8.3) */ ?>
<?php if ($pageType === 'fhir' && !empty($fhirResources)): ?>
    <section class="fhir-diagram">
        <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:10px;">
            <div>
                <div class="fhir-root"><?= V::icon('file-medical', 16) ?> Bundle (type: "document")</div>
                <p style="margin:6px 0 0;font-size:12.8px;color:var(--text-secondary);">
                    Klik salah satu resource HL7 FHIR di bawah ini untuk melompat langsung ke struktur JSON &amp; dokumentasinya.
                </p>
            </div>
            <a class="btn btn-primary btn-sm" href="?tool=datamg"><?= V::icon('lock', 14) ?> Enkripsi FHIR ke dataMR</a>
        </div>
        <div class="fhir-tree">
            <?php foreach ($fhirResources as $res): ?>
                <a class="fhir-node" href="#<?= V::e($res['id']) ?>">
                    <span class="fhir-node-code"><?= V::e($res['code']) ?></span>
                    <span class="fhir-node-name"><?= V::e($res['name']) ?></span>
                </a>
            <?php endforeach; ?>
        </div>
    </section>

    <?php foreach ($fhirResources as $res): ?>
        <article class="endpoint-card is-open" id="<?= V::e($res['id']) ?>">
            <div class="endpoint-head" data-toggle-card>
                <div class="endpoint-head-main">
                    <span class="method-badge method-fhir">FHIR</span>
                    <div class="endpoint-title-wrap">
                        <div class="endpoint-title-row">
                            <span class="endpoint-code"><?= V::e($res['code']) ?></span>
                            <h3 class="endpoint-title"><?= V::e($res['name']) ?></h3>
                        </div>
                        <div class="endpoint-url-preview"><?= V::e($res['summary']) ?></div>
                    </div>
                </div>
                <div class="endpoint-head-actions">
                    <a class="btn btn-secondary btn-sm" href="<?= V::e($res['ref_url']) ?>" target="_blank" rel="noopener noreferrer" onclick="event.stopPropagation()">
                        <?= V::icon('external', 13) ?> HL7 Spec
                    </a>
                    <span class="expand-chevron"><?= V::icon('chevron-down', 16) ?></span>
                </div>
            </div>
            <div class="endpoint-body">
                <p class="endpoint-summary"><?= V::e($res['summary']) ?></p>
                <div class="code-stage" data-code-stage>
                    <div class="code-stage-bar">
                        <div class="code-tabs">
                            <button type="button" class="code-tab active" data-tab-idx="0">JSON Schema (<?= V::e($res['name']) ?>)</button>
                        </div>
                        <div style="display:flex;gap:6px;">
                            <button type="button" class="copy-code-btn" data-send-datamg="<?= V::e($res['id']) ?>">
                                <?= V::icon('lock', 13) ?> Enkripsi dataMR
                            </button>
                            <button type="button" class="copy-code-btn" data-copy-active-code>
                                <?= V::icon('copy', 13) ?> Salin JSON
                            </button>
                        </div>
                    </div>
                    <pre class="code-pane active" data-pane-idx="0" data-lang="json" data-fhir-source="<?= V::e($res['id']) ?>"><?= V::e($res['json']) ?></pre>
                </div>
            </div>
        </article>
    <?php endforeach; ?>
<?php endif; ?>

<?php /* Endpoints List */ ?>
<?php if (!empty($endpoints)):
    $presentMethods = [];
    foreach ($endpoints as $ep) {
        $presentMethods[strtoupper((string) $ep['method'])] = true;
    }
?>
    <div class="filter-bar">
        <div class="filter-pills">
            <button type="button" class="filter-pill active" data-filter-method="ALL">Semua (<?= count($endpoints) ?>)</button>
            <?php foreach (['GET', 'POST', 'PUT', 'DELETE'] as $m): if (!isset($presentMethods[$m])) continue; ?>
                <button type="button" class="filter-pill" data-filter-method="<?= $m ?>"><?= $m ?></button>
            <?php endforeach; ?>
            <button type="button" class="filter-pill" data-filter-badge="New">New</button>
            <button type="button" class="filter-pill" data-filter-badge="Perlu Dekripsi">Dekripsi</button>
        </div>
        <div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap;">
            <input type="search" class="inline-filter-input" id="pageEndpointSearch" placeholder="Filter di halaman ini...">
            <button type="button" class="btn btn-secondary btn-sm" id="toggleAllCardsBtn">Buka Semua</button>
        </div>
    </div>

    <div id="endpointsContainer">
        <?php foreach ($endpoints as $idx => $ep):
            $method = strtoupper((string) ($ep['method'] ?? 'GET'));
            $templateUrl = (string) ($ep['url'] ?? '');
            $resolvedUrl = $repo->resolveUrl($templateUrl, $baseUrl);
            $contentType = (string) ($ep['content_type'] ?? 'application/json; charset=utf-8');
            $badges = $ep['badges'] ?? [];

            // Prepare request & response variants
            $requestTabs = [];
            if (!empty($ep['request'])) {
                $requestTabs = is_array($ep['request'])
                    ? $ep['request']
                    : [['label' => 'Request Body', 'json' => (string) $ep['request']]];
            }
            $responseTabs = [];
            if (!empty($ep['response'])) {
                $responseTabs = is_array($ep['response'])
                    ? $ep['response']
                    : [['label' => 'Response', 'json' => (string) $ep['response']]];
            }

            // Prepare Try-It payload JSON for JS drawer
            $tryPayload = [
                'id'           => $ep['id'],
                'code'         => $ep['code'] ?? '',
                'title'        => $ep['title'],
                'method'       => $method,
                'template_url' => $templateUrl,
                'resolved_url' => $resolvedUrl,
                'content_type' => $contentType,
                'auth_type'    => $currentGroup['auth_type'] ?? 'hmac',
                'group_name'   => $currentGroup['name'],
                'page_title'   => $currentPage['title'],
                'params'       => $ep['params'] ?? [],
                'request_json' => !empty($requestTabs) ? $requestTabs[0]['json'] : '',
                'badges'       => $badges,
                'href'         => '?group=' . urlencode($currentGroup['id']) . '&page=' . urlencode($currentPage['id']) . '#' . urlencode($ep['id']),
            ];

            // Default open first 2 cards so page feels rich immediately
            $isOpen = ($idx < 2 || count($endpoints) <= 5);
        ?>
            <?php if (!empty($ep['group_label'])): ?>
                <div class="subgroup-divider"><?= V::e($ep['group_label']) ?></div>
            <?php endif; ?>

            <article
                class="endpoint-card <?= $isOpen ? 'is-open' : '' ?>"
                id="<?= V::e($ep['id']) ?>"
                data-endpoint-card
                data-method="<?= V::e($method) ?>"
                data-badges="<?= V::e(implode('|', $badges)) ?>"
                data-search-text="<?= V::e(strtolower(($ep['code'] ?? '') . ' ' . $ep['title'] . ' ' . $templateUrl . ' ' . ($ep['summary'] ?? ''))) ?>"
                data-endpoint-json="<?= V::e((string) json_encode($tryPayload, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE)) ?>"
            >
                <div class="endpoint-head" data-toggle-card>
                    <div class="endpoint-head-main">
                        <span class="method-badge <?= V::methodClass($method) ?>"><?= V::e($method) ?></span>
                        <div class="endpoint-title-wrap">
                            <div class="endpoint-title-row">
                                <?php if (!empty($ep['code'])): ?>
                                    <span class="endpoint-code"><?= V::e($ep['code']) ?></span>
                                <?php endif; ?>
                                <h3 class="endpoint-title"><?= V::e($ep['title']) ?></h3>
                                <?php foreach ($badges as $b): ?>
                                    <span class="tag-pill <?= V::badgeClass($b) ?>"><?= V::e($b) ?></span>
                                <?php endforeach; ?>
                            </div>
                            <div class="endpoint-url-preview" data-url-display data-template-url="<?= V::e($templateUrl) ?>" data-resolved-url="<?= V::e($resolvedUrl) ?>">
                                <?= V::e($templateUrl) ?>
                            </div>
                        </div>
                    </div>
                    <div class="endpoint-head-actions">
                        <button type="button" class="star-btn" title="Simpan ke Bookmark" data-bookmark-btn="<?= V::e($ep['id']) ?>" onclick="event.stopPropagation()">
                            <?= V::icon('star', 15) ?>
                        </button>
                        <button type="button" class="try-btn" data-try-endpoint="<?= V::e($ep['id']) ?>" onclick="event.stopPropagation()">
                            <?= V::icon('play', 12) ?> Try It
                        </button>
                        <span class="expand-chevron"><?= V::icon('chevron-down', 16) ?></span>
                    </div>
                </div>

                <div class="endpoint-body">
                    <?php if (!empty($ep['summary'])): ?>
                        <p class="endpoint-summary"><?= V::e($ep['summary']) ?></p>
                    <?php endif; ?>

                    <div class="url-box">
                        <div class="url-box-text" data-url-html data-template-url="<?= V::e($templateUrl) ?>" data-resolved-url="<?= V::e($resolvedUrl) ?>">
                            <?= V::formatUrlHtml($templateUrl) ?>
                        </div>
                        <button type="button" class="btn btn-secondary btn-sm" data-copy-url>
                            <?= V::icon('copy', 13) ?> Salin URL
                        </button>
                    </div>

                    <?php if (!empty($ep['alt_urls'])): ?>
                        <div class="alt-urls-row">
                            <span style="font-size:11.5px;color:var(--text-muted);align-self:center;">Sumber URL:</span>
                            <?php foreach ($ep['alt_urls'] as $ai => $alt):
                                $altResolved = $repo->resolveUrl($alt['url'], $baseUrl);
                            ?>
                                <button
                                    type="button"
                                    class="alt-url-chip <?= $ai === 0 ? 'active' : '' ?>"
                                    data-switch-alt-url
                                    data-template-url="<?= V::e($alt['url']) ?>"
                                    data-resolved-url="<?= V::e($altResolved) ?>"
                                >
                                    <?= V::e($alt['label']) ?>: <code><?= V::e($alt['url']) ?></code>
                                </button>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>

                    <div class="meta-strip">
                        <span class="meta-chip"><strong>Content-Type:</strong> <code><?= V::e($contentType) ?></code></span>
                        <span class="meta-chip"><strong>Format:</strong> <?= V::e($ep['format'] ?? 'JSON') ?></span>
                        <?php if (!empty($ep['example_url'])): ?>
                            <span class="meta-chip"><strong>Contoh:</strong> <code><?= V::e($ep['example_url']) ?></code></span>
                        <?php endif; ?>
                    </div>

                    <?php if (!empty($ep['headers'])): ?>
                        <div class="table-card table-card--headers" style="margin:12px 0;">
                            <div class="table-card-header">
                                <span class="table-card-title"><?= V::icon('key', 14) ?> Header Khusus</span>
                                <span class="table-count-pill"><?= count($ep['headers']) ?> header</span>
                            </div>
                            <div class="table-scroll">
                                <table class="data-table">
                                    <thead><tr><th>Header</th><th>Nilai</th></tr></thead>
                                    <tbody>
                                        <?php foreach ($ep['headers'] as $h): ?>
                                            <tr>
                                                <td><code class="header-name-chip"><?= V::e($h['name']) ?></code></td>
                                                <td><code><?= V::e($h['value']) ?></code></td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    <?php endif; ?>

                    <?php if (!empty($ep['params'])): ?>
                        <div class="table-card table-card--params" style="margin:12px 0;">
                            <div class="table-card-header">
                                <span class="table-card-title"><?= V::icon('link', 14) ?> Parameter Request</span>
                                <span class="table-count-pill"><?= count($ep['params']) ?> parameter</span>
                            </div>
                            <div class="table-scroll">
                                <table class="data-table">
                                    <thead>
                                        <tr>
                                            <th style="width:185px;">Nama</th>
                                            <th style="width:92px;">Lokasi</th>
                                            <th>Keterangan</th>
                                            <th style="width:170px;">Contoh</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($ep['params'] as $p):
                                            $loc = strtolower((string) ($p['in'] ?? 'path'));
                                            $locClass = in_array($loc, ['path', 'body', 'header', 'query'], true) ? 'param-loc--' . $loc : 'param-loc--path';
                                        ?>
                                            <tr>
                                                <td><code class="param-name-chip"><?= V::e($p['name']) ?></code></td>
                                                <td><span class="param-loc <?= $locClass ?>"><?= V::e($loc) ?></span></td>
                                                <td><?= V::e($p['desc']) ?></td>
                                                <td><?php if (!empty($p['example'])): ?><code class="param-example-chip"><?= V::e((string) $p['example']) ?></code><?php else: ?><span style="color:var(--text-muted);">—</span><?php endif; ?></td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    <?php endif; ?>

                    <?php foreach ($ep['tables'] ?? [] as $etbl): ?>
                        <div class="table-card table-card--ref" style="margin:12px 0;">
                            <div class="table-card-header">
                                <span class="table-card-title"><?= V::icon('code', 14) ?> <?= V::e($etbl['title']) ?></span>
                                <span class="table-count-pill"><?= count($etbl['rows']) ?> item</span>
                            </div>
                            <div class="table-scroll">
                                <table class="data-table">
                                    <thead>
                                        <tr>
                                            <?php foreach ($etbl['columns'] as $col): ?><th><?= V::e($col) ?></th><?php endforeach; ?>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($etbl['rows'] as $row): ?>
                                            <tr>
                                                <?php foreach ($row as $cIdx => $val): ?>
                                                    <td><?= $cIdx === 0 ? '<code class="ref-code-chip">' . V::e((string) $val) . '</code>' : V::e((string) $val) ?></td>
                                                <?php endforeach; ?>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    <?php endforeach; ?>

                    <?php
                    // Build tabbed payload + dynamic client snippet inspector
                    $panes = [];
                    foreach ($requestTabs as $rt) {
                        $panes[] = ['label' => $rt['label'], 'lang' => 'json', 'content' => $rt['json']];
                    }
                    if (!empty($ep['request_spec'])) {
                        $panes[] = ['label' => 'Keterangan Field', 'lang' => 'text', 'content' => (string) $ep['request_spec']];
                    }
                    foreach ($responseTabs as $resp) {
                        $panes[] = ['label' => $resp['label'], 'lang' => 'json', 'content' => $resp['json']];
                    }
                    // Dynamic client snippet tabs (hydrated live in JS with actual resolved URL & method!)
                    $panes[] = ['label' => 'cURL', 'lang' => 'bash', 'dynamic' => 'curl'];
                    $panes[] = ['label' => 'PHP', 'lang' => 'php', 'dynamic' => 'php'];
                    $panes[] = ['label' => 'JS (fetch)', 'lang' => 'js', 'dynamic' => 'js'];
                    $panes[] = ['label' => 'Python', 'lang' => 'python', 'dynamic' => 'python'];
                    ?>

                    <div class="code-stage" data-code-stage>
                        <div class="code-stage-bar">
                            <div class="code-tabs">
                                <?php foreach ($panes as $pi => $pane): ?>
                                    <button type="button" class="code-tab <?= $pi === 0 ? 'active' : '' ?>" data-tab-idx="<?= $pi ?>" <?= !empty($pane['dynamic']) ? 'data-dynamic-lang="' . V::e($pane['dynamic']) . '"' : '' ?>>
                                        <?= V::e($pane['label']) ?>
                                    </button>
                                <?php endforeach; ?>
                            </div>
                            <button type="button" class="copy-code-btn" data-copy-active-code>
                                <?= V::icon('copy', 13) ?> Salin
                            </button>
                        </div>
                        <?php foreach ($panes as $pi => $pane): ?>
                            <pre
                                class="code-pane <?= $pi === 0 ? 'active' : '' ?>"
                                data-pane-idx="<?= $pi ?>"
                                data-lang="<?= V::e($pane['lang']) ?>"
                                <?= !empty($pane['dynamic']) ? 'data-dynamic-pane="' . V::e($pane['dynamic']) . '"' : '' ?>
                            ><?= isset($pane['content']) ? V::e($pane['content']) : '' ?></pre>
                        <?php endforeach; ?>
                    </div>

                    <?php if (!empty($ep['notes'])): ?>
                        <div class="notes-box">
                            <strong>Catatan Penting:</strong>
                            <ul>
                                <?php foreach ($ep['notes'] as $note): ?>
                                    <li><?= V::e($note) ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    <?php endif; ?>
                </div>
            </article>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
