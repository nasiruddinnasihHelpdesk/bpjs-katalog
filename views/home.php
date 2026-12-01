<?php
declare(strict_types=1);

use BpjsKatalog\ViewHelper as V;

/** @var array<string, mixed> $meta */
/** @var array<string, array<string, mixed>> $groups */
/** @var array<string, mixed> $stats */
?>
<section class="hero-card">
    <div class="hero-eyebrow">
        <?= V::icon('shield', 14) ?>
        <span>BPJS Kesehatan Trust Mark · Lingkungan <?= V::e($meta['environment']) ?> · Update <?= V::e($meta['updated_at']) ?></span>
    </div>
    <h1 class="hero-title">Katalog Interaktif Web Service BPJS Kesehatan</h1>
    <p class="hero-desc">
        Portal dokumentasi &amp; developer workbench lengkap untuk seluruh katalog API <strong>Trust Mark</strong>
        (<code><?= V::e($meta['source_host']) ?></code>) — dilengkapi pencarian instan <code>Ctrl+K</code>,
        generator Signature HMAC-SHA256, Decryptor AES-256-CBC + LZ-String, Enkripsi e-Rekam Medis GZip,
        Try-It Sandbox, serta ekspor Postman Collection v2.1.
    </p>
    <div class="hero-actions">
        <a class="btn btn-primary" href="?group=vclaim&amp;page=sep">
            <?= V::icon('hospital', 16) ?> Jelajahi VClaim (SEP)
        </a>
        <a class="btn btn-blue" href="?tool=signature">
            <?= V::icon('zap', 16) ?> Buka Developer Tools
        </a>
        <button type="button" class="btn btn-secondary" data-open-cmd>
            <?= V::icon('search', 16) ?> Cari Endpoint (Ctrl+K)
        </button>
        <a class="btn btn-secondary" href="api.php?action=export_postman">
            <?= V::icon('download', 16) ?> Export Postman v2.1
        </a>
    </div>

    <div class="stats-grid">
        <div class="stat-box">
            <div class="stat-value"><?= (int) $stats['groups'] ?></div>
            <div class="stat-label">Kelompok Layanan</div>
        </div>
        <div class="stat-box">
            <div class="stat-value"><?= (int) $stats['pages'] ?></div>
            <div class="stat-label">Halaman Katalog</div>
        </div>
        <div class="stat-box">
            <div class="stat-value"><?= (int) $stats['endpoints'] ?></div>
            <div class="stat-label">Endpoint API</div>
        </div>
        <div class="stat-box">
            <div class="stat-value"><?= (int) $stats['fhir_resources'] ?></div>
            <div class="stat-label">Skema HL7 FHIR</div>
        </div>
    </div>

    <div class="method-bar">
        <span>Distribusi HTTP Method:</span>
        <span class="method-stat-chip"><span class="method-badge method-get">GET</span> <?= (int) $stats['methods']['GET'] ?></span>
        <span class="method-stat-chip"><span class="method-badge method-post">POST</span> <?= (int) $stats['methods']['POST'] ?></span>
        <span class="method-stat-chip"><span class="method-badge method-put">PUT</span> <?= (int) $stats['methods']['PUT'] ?></span>
        <span class="method-stat-chip"><span class="method-badge method-delete">DELETE</span> <?= (int) $stats['methods']['DELETE'] ?></span>
        <span class="tag-pill tag-new"><?= (int) $stats['new_count'] ?> New</span>
        <span class="tag-pill tag-decrypt"><?= (int) $stats['decrypt_count'] ?> Terenkripsi</span>
    </div>
</section>

<section class="flow-card">
    <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:8px;">
        <div>
            <h2 style="margin:0;font-size:16px;font-weight:800;">Alur Keamanan &amp; Bridging Trust Mark</h2>
            <p style="margin:2px 0 0;font-size:12.8px;color:var(--text-secondary);">
                Ringkasan autentikasi request hingga dekripsi response antara SIMRS/FKTP dan server BPJS Kesehatan.
            </p>
        </div>
        <a class="btn btn-secondary btn-sm" href="?tool=decrypt"><?= V::icon('lock', 14) ?> Uji Decryptor Live</a>
    </div>
    <div class="flow-steps">
        <div class="flow-step">
            <div class="flow-step-num">1</div>
            <h4>Buat Signature</h4>
            <p>Generate UTC <code>X-timestamp</code> &amp; <code>X-signature</code> via <code>HMAC-SHA256(consId&amp;tStamp, secret)</code>.</p>
        </div>
        <div class="flow-step">
            <div class="flow-step-num">2</div>
            <h4>Lengkapi Header</h4>
            <p>Sertakan <code>X-cons-id</code> dan <code>user_key</code>. Khusus PCare/i-Care FKTP tambahkan <code>X-authorization</code> Base64.</p>
        </div>
        <div class="flow-step">
            <div class="flow-step-num">3</div>
            <h4>Dekripsi AES-256</h4>
            <p>Response terenkripsi didekripsi AES-256-CBC menggunakan SHA-256 dari <code>consid+secret+timestamp</code>.</p>
        </div>
        <div class="flow-step">
            <div class="flow-step-num">4</div>
            <h4>Dekompresi LZ-String</h4>
            <p>Hasil dekripsi didekompresi via <code>decompressFromEncodedURIComponent</code> menjadi JSON siap pakai.</p>
        </div>
    </div>
</section>

<div class="section-heading">
    <h2>8 Kelompok Layanan Web Service</h2>
    <span style="font-size:12.5px;color:var(--text-muted);">Klik modul untuk menelusuri seluruh halaman &amp; endpoint</span>
</div>

<div class="module-grid">
    <?php foreach ($groups as $g):
        $firstPage = $g['pages'][0] ?? null;
        $href = $firstPage ? ('?group=' . urlencode($g['id']) . '&page=' . urlencode($firstPage['id'])) : '#';
        $epCount = 0;
        foreach ($g['pages'] ?? [] as $pg) {
            $epCount += count($pg['endpoints'] ?? []);
        }
    ?>
    <a class="module-card" href="<?= V::e($href) ?>">
        <div class="module-card-top">
            <div style="display:flex;gap:12px;align-items:center;">
                <div class="module-icon-wrap" style="background: <?= V::e($g['accent']) ?>;">
                    <?= V::icon($g['icon'], 20) ?>
                </div>
                <div>
                    <div style="font-family:var(--font-mono);font-size:11px;font-weight:700;color:var(--text-muted);">§<?= V::e($g['section_num']) ?></div>
                    <h3><?= V::e($g['name']) ?></h3>
                </div>
            </div>
            <span class="mini-pill mono"><?= count($g['pages'] ?? []) ?> hal</span>
        </div>
        <p class="module-card-tagline"><?= V::e($g['tagline']) ?></p>
        <div class="module-card-chips">
            <?php if ($epCount > 0): ?>
                <span class="mini-pill mono"><?= $epCount ?> endpoint</span>
            <?php endif; ?>
            <span class="mini-pill"><?= V::e($g['auth_label']) ?></span>
        </div>
    </a>
    <?php endforeach; ?>
</div>

<div class="section-heading">
    <h2>Base URL Web Service (Development)</h2>
    <a class="btn btn-secondary btn-sm" href="?group=base-url&amp;page=development">Lihat Detail §1</a>
</div>

<div class="table-card">
    <div class="table-scroll">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Layanan</th>
                    <th>Base URL Development</th>
                    <th>Autentikasi</th>
                    <th style="width:90px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($meta['base_urls'] as $bu): ?>
                <tr>
                    <td><strong><?= V::e($bu['service']) ?></strong></td>
                    <td><code style="color:var(--brand);font-size:12.4px;"><?= V::e($bu['url']) ?></code></td>
                    <td style="font-size:12.4px;color:var(--text-secondary);"><?= V::e($bu['auth']) ?></td>
                    <td>
                        <button type="button" class="btn btn-secondary btn-sm" data-copy-text="<?= V::e($bu['url']) ?>">
                            <?= V::icon('copy', 13) ?> Salin
                        </button>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="section-heading">
    <h2>Catatan Umum Integrasi</h2>
</div>

<div class="notes-grid">
    <?php foreach ($meta['general_notes'] as $note): ?>
    <div class="note-card">
        <div class="note-card-icon"><?= V::icon($note['icon'], 17) ?></div>
        <div>
            <h4><?= V::e($note['title']) ?></h4>
            <p><?= V::e($note['text']) ?></p>
        </div>
    </div>
    <?php endforeach; ?>
</div>
