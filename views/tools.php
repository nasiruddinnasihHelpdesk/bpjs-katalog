<?php
declare(strict_types=1);

use BpjsKatalog\CatalogRepository;
use BpjsKatalog\ViewHelper as V;

/** @var CatalogRepository $repo */
/** @var string $activeTool */
$activeTool = in_array($activeTool, ['signature', 'decrypt', 'datamg', 'playground'], true) ? $activeTool : 'signature';
$allGroups = $repo->getGroups();
?>
<nav class="breadcrumbs" aria-label="Breadcrumb">
    <a href="?">Dashboard</a>
    <span>/</span>
    <span style="color:var(--text-primary);font-weight:700;">Developer Tools &amp; Workbench</span>
</nav>

<header class="page-header">
    <div class="page-header-top">
        <div>
            <span class="page-code-badge">PHP 8.5 Native Engine</span>
            <h1>BPJS Bridging Developer Workbench</h1>
        </div>
        <button type="button" class="btn btn-secondary btn-sm" data-open-creds>
            <?= V::icon('key', 14) ?> Muat / Simpan Kredensial
        </button>
    </div>
    <p class="page-summary">
        Seluruh alat kriptografi di bawah dieksekusi secara native menggunakan <strong>PHP OpenSSL, HMAC-SHA256, Zlib, dan Pure-PHP LZ-String</strong>
        tanpa dependensi eksternal — cocok untuk verifikasi bridging VClaim, Antrean RS/FKTP, Apotek, PCare, i-Care, dan e-Rekam Medis.
    </p>
</header>

<div class="tools-nav" role="tablist">
    <button type="button" class="tool-tab-btn <?= $activeTool === 'signature' ? 'active' : '' ?>" data-tool-tab="signature">
        <?= V::icon('key', 16) ?> Signature &amp; Auth Generator
    </button>
    <button type="button" class="tool-tab-btn <?= $activeTool === 'decrypt' ? 'active' : '' ?>" data-tool-tab="decrypt">
        <?= V::icon('lock', 16) ?> Decrypt AES-256 + LZ-String
    </button>
    <button type="button" class="tool-tab-btn <?= $activeTool === 'datamg' ? 'active' : '' ?>" data-tool-tab="datamg">
        <?= V::icon('file-medical', 16) ?> Enkripsi / Dekripsi dataMR (GZip)
    </button>
    <button type="button" class="tool-tab-btn <?= $activeTool === 'playground' ? 'active' : '' ?>" data-tool-tab="playground">
        <?= V::icon('play', 16) ?> API Playground
    </button>
</div>

<!-- 1. Signature & Authorization Generator -->
<section class="tool-panel <?= $activeTool === 'signature' ? 'active' : '' ?>" data-tool-panel="signature">
    <h2 style="margin:0 0 6px;font-size:18px;font-weight:800;">Generator X-signature (HMAC-SHA256) &amp; X-authorization (Base64)</h2>
    <p style="margin:0 0 18px;font-size:13.2px;color:var(--text-secondary);">
        Menghasilkan header HTTP siap pakai untuk VClaim, Antrean, Apotek, PCare, dan i-Care JKN.
    </p>

    <form id="sigForm">
        <div class="form-grid">
            <div class="form-field">
                <label class="form-label">Consumer ID (<code>X-cons-id</code>) *</label>
                <input type="text" class="form-input mono" name="cons_id" id="sigConsId" placeholder="Contoh: 743627386" required>
            </div>
            <div class="form-field">
                <label class="form-label">Consumer Secret *</label>
                <input type="text" class="form-input mono" name="secret_key" id="sigSecretKey" placeholder="Contoh: pwd" required>
            </div>
            <div class="form-field">
                <label class="form-label">
                    <span>Timestamp UTC (kosongkan = otomatis sekarang)</span>
                    <button type="button" class="btn btn-secondary btn-sm" style="padding:2px 7px;font-size:11px;" id="sigNowBtn">UTC Now</button>
                </label>
                <input type="text" class="form-input mono" name="timestamp" id="sigTimestamp" placeholder="Unix UTC seconds">
            </div>
            <div class="form-field">
                <label class="form-label"><code>user_key</code> (Opsional)</label>
                <input type="text" class="form-input mono" name="user_key" id="sigUserKey" placeholder="d795b04f4a72d74fae727be9da0xxxxx">
            </div>
        </div>

        <div class="callout callout-info" style="margin:12px 0;">
            <div class="callout-title">Khusus PCare &amp; i-Care FKTP (Opsional — untuk generate <code>X-authorization</code>)</div>
            <div class="form-grid form-grid-3" style="margin-top:10px;margin-bottom:0;">
                <div class="form-field">
                    <label class="form-label">Username PCare</label>
                    <input type="text" class="form-input mono" name="username" id="sigUsername" placeholder="usernamePcare">
                </div>
                <div class="form-field">
                    <label class="form-label">Password PCare</label>
                    <input type="text" class="form-input mono" name="password" id="sigPassword" placeholder="passwordPcare">
                </div>
                <div class="form-field">
                    <label class="form-label">Kode Aplikasi</label>
                    <input type="text" class="form-input mono" name="kd_aplikasi" id="sigKdAplikasi" value="095">
                </div>
            </div>
        </div>

        <div class="tool-actions">
            <button type="submit" class="btn btn-primary"><?= V::icon('zap', 15) ?> Generate Signature</button>
            <button type="button" class="btn btn-secondary" id="sigPresetBtn">Muat Contoh Trust Mark (1234 / pwd)</button>
            <button type="button" class="btn btn-secondary" id="sigLoadCredsBtn">Isi dari Profil Kredensial</button>
        </div>
    </form>

    <div class="result-box" id="sigResultBox">
        <div class="result-meta">
            <span class="status-pill status-ok">Signature Berhasil Dibuat</span>
            <span class="mono" style="font-size:12px;color:var(--text-muted);" id="sigMetaTime"></span>
        </div>
        <div style="padding:14px;">
            <div class="table-card" style="margin:0 0 12px;">
                <div class="table-scroll">
                    <table class="data-table" id="sigOutputTable">
                        <thead><tr><th style="width:200px;">Field / Header</th><th>Nilai</th><th style="width:84px;">Salin</th></tr></thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
            <div class="code-stage">
                <div class="code-stage-bar">
                    <div class="code-tabs"><button type="button" class="code-tab active">HTTP Headers Siap Pakai</button></div>
                    <button type="button" class="copy-code-btn" id="copySigHeadersBtn"><?= V::icon('copy', 13) ?> Salin Header</button>
                </div>
                <pre class="code-pane active" id="sigHeadersPreview"></pre>
            </div>
        </div>
    </div>
</section>

<!-- 2. AES-256-CBC + LZ-String Decryptor -->
<section class="tool-panel <?= $activeTool === 'decrypt' ? 'active' : '' ?>" data-tool-panel="decrypt">
    <h2 style="margin:0 0 6px;font-size:18px;font-weight:800;">Decryptor Response BPJS (AES-256-CBC + LZ-String)</h2>
    <p style="margin:0 0 18px;font-size:13.2px;color:var(--text-secondary);">
        Mendekripsi field <code>response</code> dari VClaim, PCare, i-Care, dan Antrean menggunakan key <code>consid + conspwd + timestamp</code>.
    </p>

    <form id="decForm">
        <div class="form-grid form-grid-3">
            <div class="form-field">
                <label class="form-label">Consumer ID</label>
                <input type="text" class="form-input mono" id="decConsId" placeholder="12345">
            </div>
            <div class="form-field">
                <label class="form-label">Consumer Secret (conspwd)</label>
                <input type="text" class="form-input mono" id="decSecretKey" placeholder="secretkey">
            </div>
            <div class="form-field">
                <label class="form-label">Timestamp Request</label>
                <input type="text" class="form-input mono" id="decTimestamp" placeholder="1700000000">
            </div>
            <div class="form-field full">
                <label class="form-label">Atau Masukkan Key Gabungan Langsung (Opsional — menggantikan 3 kolom di atas)</label>
                <input type="text" class="form-input mono" id="decCustomKey" placeholder="consid + conspwd + timestamp">
            </div>
            <div class="form-field full">
                <label class="form-label">String Terenkripsi (nilai field <code>response</code> Base64)</label>
                <textarea class="form-textarea mono" id="decCipher" placeholder="Tempel ciphertext Base64 dari response server BPJS di sini..."></textarea>
            </div>
        </div>

        <div class="tool-actions">
            <button type="submit" class="btn btn-primary"><?= V::icon('lock', 15) ?> Dekripsi &amp; Dekompresi</button>
            <button type="button" class="btn btn-blue" id="decDemoBtn"><?= V::icon('zap', 15) ?> Buat &amp; Uji Data Terenkripsi (Demo Roundtrip)</button>
        </div>
    </form>

    <div class="result-box" id="decResultBox">
        <div class="result-meta">
            <span class="status-pill status-ok" id="decStatusPill">Sukses</span>
            <span style="font-size:12px;color:var(--text-muted);" id="decStageLabel"></span>
        </div>
        <div style="padding:14px;">
            <div class="code-stage">
                <div class="code-stage-bar">
                    <div class="code-tabs"><button type="button" class="code-tab active">Hasil Dekripsi (JSON)</button></div>
                    <button type="button" class="copy-code-btn" id="copyDecOutputBtn"><?= V::icon('copy', 13) ?> Salin JSON</button>
                </div>
                <pre class="code-pane active" id="decOutputPre" data-lang="json"></pre>
            </div>
        </div>
    </div>
</section>

<!-- 3. e-Rekam Medis dataMR GZip + AES-256-CBC -->
<section class="tool-panel <?= $activeTool === 'datamg' ? 'active' : '' ?>" data-tool-panel="datamg">
    <h2 style="margin:0 0 6px;font-size:18px;font-weight:800;">Generator &amp; Verifikator <code>dataMR</code> (e-Rekam Medis)</h2>
    <p style="margin:0 0 18px;font-size:13.2px;color:var(--text-secondary);">
        Kompresi GZip + Enkripsi AES-256-CBC memakai key <code>consid + secretkey + koders</code> sesuai spesifikasi §8.2 &amp; §8.7.
    </p>

    <div class="form-grid form-grid-3">
        <div class="form-field">
            <label class="form-label">Consumer ID *</label>
            <input type="text" class="form-input mono" id="mrConsId" value="12345">
        </div>
        <div class="form-field">
            <label class="form-label">Secret Key *</label>
            <input type="text" class="form-input mono" id="mrSecretKey" value="secretkey">
        </div>
        <div class="form-field">
            <label class="form-label">Kode RS / Faskes (8 digit) *</label>
            <input type="text" class="form-input mono" id="mrKodeRs" value="0901R001">
        </div>
    </div>

    <div class="form-grid">
        <div class="form-field">
            <label class="form-label">
                <span>JSON HL7 FHIR Bundle (Plaintext)</span>
                <button type="button" class="btn btn-secondary btn-sm" style="padding:2px 8px;font-size:11px;" id="mrLoadSampleBtn">Muat Contoh Bundle FHIR</button>
            </label>
            <textarea class="form-textarea mono" id="mrPlaintext" style="min-height:180px;" placeholder='{"resourceType":"Bundle","type":"document",...}'></textarea>
            <div style="display:flex;gap:8px;margin-top:8px;align-items:center;">
                <select class="form-select" id="mrMode" style="max-width:190px;padding:7px 10px;font-size:12.5px;">
                    <option value="gzip">gzencode (GZip Header)</option>
                    <option value="gzcompress">gzcompress (Zlib PHP Doc)</option>
                </select>
                <button type="button" class="btn btn-primary btn-sm" id="mrEncryptBtn"><?= V::icon('lock', 14) ?> Compress &amp; Encrypt →</button>
            </div>
        </div>
        <div class="form-field">
            <label class="form-label">
                <span>Hasil <code>dataMR</code> (Base64 Ciphertext)</span>
                <span class="mono" style="font-size:11px;color:var(--brand);" id="mrCompressionStats"></span>
            </label>
            <textarea class="form-textarea mono" id="mrCiphertext" style="min-height:180px;" placeholder="String dataMR terenkripsi muncul di sini..."></textarea>
            <div style="display:flex;gap:8px;margin-top:8px;">
                <button type="button" class="btn btn-blue btn-sm" id="mrDecryptBtn">← Decrypt &amp; Decompress</button>
                <button type="button" class="btn btn-secondary btn-sm" id="mrCopyCipherBtn"><?= V::icon('copy', 13) ?> Salin dataMR</button>
            </div>
        </div>
    </div>
</section>

<!-- 4. API Playground -->
<section class="tool-panel <?= $activeTool === 'playground' ? 'active' : '' ?>" data-tool-panel="playground">
    <h2 style="margin:0 0 6px;font-size:18px;font-weight:800;">API Playground &amp; Simulator</h2>
    <p style="margin:0 0 18px;font-size:13.2px;color:var(--text-secondary);">
        Pilih salah satu dari 203 endpoint BPJS Trust Mark untuk menguji simulasi response (lengkap dengan contoh enkripsi AES-256-CBC + LZ-String) atau mengirim live request melalui PHP cURL proxy.
    </p>

    <div class="form-grid">
        <div class="form-field full">
            <label class="form-label">Pilih Endpoint Katalog</label>
            <select class="form-select" id="pgEndpointSelect">
                <option value="">-- Pilih endpoint untuk diuji --</option>
                <?php foreach ($allGroups as $g): ?>
                    <?php foreach ($g['pages'] ?? [] as $p): if (empty($p['endpoints'])) continue; ?>
                        <optgroup label="§<?= V::e($p['code']) ?> <?= V::e($g['name']) ?> — <?= V::e($p['title']) ?>">
                            <?php foreach ($p['endpoints'] as $ep):
                                $resolved = $repo->resolveUrl((string) ($ep['url'] ?? ''), (string) ($g['base_url'] ?? ''));
                                $reqSample = !empty($ep['request'])
                                    ? (is_array($ep['request']) ? $ep['request'][0]['json'] : (string) $ep['request'])
                                    : '';
                            ?>
                                <option
                                    value="<?= V::e($ep['id']) ?>"
                                    data-method="<?= V::e(strtoupper((string) $ep['method'])) ?>"
                                    data-url="<?= V::e($resolved) ?>"
                                    data-ct="<?= V::e((string) ($ep['content_type'] ?? 'application/json')) ?>"
                                    data-body="<?= V::e($reqSample) ?>"
                                >[<?= V::e($ep['method']) ?>] <?= V::e($ep['code']) ?> <?= V::e($ep['title']) ?></option>
                            <?php endforeach; ?>
                        </optgroup>
                    <?php endforeach; ?>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-field">
            <label class="form-label">HTTP Method</label>
            <select class="form-select mono" id="pgMethod">
                <option>GET</option>
                <option>POST</option>
                <option>PUT</option>
                <option>DELETE</option>
            </select>
        </div>
        <div class="form-field">
            <label class="form-label">Mode Eksekusi</label>
            <select class="form-select" id="pgMode">
                <option value="simulate">Mode Simulasi (Offline Mock + Demo Enkripsi AES/LZ)</option>
                <option value="live">Mode Live Proxy (PHP cURL ke Server BPJS)</option>
            </select>
        </div>

        <div class="form-field full">
            <label class="form-label">Request URL</label>
            <input type="text" class="form-input mono" id="pgUrl" placeholder="https://apijkn-dev.bpjs-kesehatan.go.id/vclaim-rest-dev/Peserta/nokartu/0011336526592/tglSEP/2026-08-19">
        </div>

        <div class="form-field full" id="pgBodyWrap">
            <label class="form-label">Request Body (JSON)</label>
            <textarea class="form-textarea mono" id="pgBody" placeholder='{"request": {...}}'></textarea>
        </div>
    </div>

    <div class="tool-actions">
        <button type="button" class="btn btn-primary" id="pgSendBtn"><?= V::icon('play', 14) ?> Kirim Request</button>
        <button type="button" class="btn btn-secondary" data-open-creds><?= V::icon('key', 14) ?> Atur Kredensial BPJS</button>
    </div>

    <div class="result-box" id="pgResultBox">
        <div class="result-meta">
            <span class="status-pill status-ok" id="pgStatusBadge">HTTP 200</span>
            <span class="mono" style="font-size:12px;color:var(--text-muted);" id="pgLatency"></span>
        </div>
        <div style="padding:14px;">
            <div class="code-stage" data-code-stage id="pgOutputStage">
                <div class="code-stage-bar">
                    <div class="code-tabs">
                        <button type="button" class="code-tab active" data-tab-idx="0">Response (Decrypted JSON)</button>
                        <button type="button" class="code-tab" data-tab-idx="1" id="pgWireTab">Encrypted Wire Response</button>
                        <button type="button" class="code-tab" data-tab-idx="2">Headers Terkirim</button>
                    </div>
                    <button type="button" class="copy-code-btn" data-copy-active-code><?= V::icon('copy', 13) ?> Salin</button>
                </div>
                <pre class="code-pane active" data-pane-idx="0" data-lang="json" id="pgRespDecoded"></pre>
                <pre class="code-pane" data-pane-idx="1" data-lang="json" id="pgRespWire"></pre>
                <pre class="code-pane" data-pane-idx="2" data-lang="json" id="pgRespHeaders"></pre>
            </div>
        </div>
    </div>
</section>
