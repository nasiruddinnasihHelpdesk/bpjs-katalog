<?php
declare(strict_types=1);

namespace BpjsKatalog;

/**
 * Central repository for the BPJS Kesehatan Trust Mark API Catalog.
 * Loads modular PHP data definitions, provides full-text search, URL resolution,
 * catalog statistics, and Postman Collection v2.1 export.
 */
final class CatalogRepository
{
    /** @var array<string, mixed>|null */
    private ?array $meta = null;

    /** @var array<string, array<string, mixed>>|null */
    private ?array $groups = null;

    private string $dataDir;

    public function __construct(?string $dataDir = null)
    {
        $this->dataDir = $dataDir ?? dirname(__DIR__) . DIRECTORY_SEPARATOR . 'data';
    }

    /**
     * @return array<string, mixed>
     */
    public function getMeta(): array
    {
        if ($this->meta === null) {
            $this->meta = require $this->dataDir . DIRECTORY_SEPARATOR . 'meta.php';
        }
        return $this->meta;
    }

    /**
     * @return array<string, array<string, mixed>>
     */
    public function getGroups(): array
    {
        if ($this->groups !== null) {
            return $this->groups;
        }

        $files = [
            'baseurl.php',
            'aplicares.php',
            'vclaim.php',
            'antrean_rs.php',
            'apotek.php',
            'pcare.php',
            'antrean_fktp.php',
            'icare.php',
        ];

        $loaded = [];
        foreach ($files as $file) {
            $path = $this->dataDir . DIRECTORY_SEPARATOR . $file;
            if (is_file($path)) {
                $group = require $path;
                if (is_array($group) && isset($group['id'])) {
                    $loaded[$group['id']] = $group;
                }
            }
        }

        $this->groups = $loaded;
        return $this->groups;
    }

    /**
     * @return array<string, mixed>|null
     */
    public function getGroup(string $groupId): ?array
    {
        $groups = $this->getGroups();
        return $groups[$groupId] ?? null;
    }

    /**
     * Find a specific page inside a group or across all groups.
     *
     * @return array{group: array<string, mixed>, page: array<string, mixed>}|null
     */
    public function getPage(string $groupId, string $pageId): ?array
    {
        $group = $this->getGroup($groupId);
        if ($group === null) {
            return null;
        }
        foreach ($group['pages'] ?? [] as $page) {
            if (($page['id'] ?? '') === $pageId) {
                return ['group' => $group, 'page' => $page];
            }
        }
        return null;
    }

    /**
     * Find an endpoint by its unique ID across the entire catalog.
     *
     * @return array{group: array<string, mixed>, page: array<string, mixed>, endpoint: array<string, mixed>}|null
     */
    public function findEndpoint(string $endpointId): ?array
    {
        foreach ($this->getGroups() as $group) {
            foreach ($group['pages'] ?? [] as $page) {
                foreach ($page['endpoints'] ?? [] as $endpoint) {
                    if (($endpoint['id'] ?? '') === $endpointId) {
                        return [
                            'group'    => $group,
                            'page'     => $page,
                            'endpoint' => $endpoint,
                        ];
                    }
                }
            }
        }
        return null;
    }

    /**
     * Resolve template placeholders like {Base URL}/{Service Name} into actual Dev URL.
     */
    public function resolveUrl(string $templateUrl, ?string $baseUrl): string
    {
        if ($baseUrl === null || $baseUrl === '') {
            return $templateUrl;
        }
        $cleanBase = rtrim($baseUrl, '/');
        $resolved = preg_replace('/\{BASE URL\}\/\{Service Name\}/i', $cleanBase, $templateUrl);
        $resolved = preg_replace('/\{BASE_URL\}/i', $cleanBase, (string) $resolved);
        $resolved = preg_replace('/\{Base URL\}/i', $cleanBase, (string) $resolved);
        // Handle missing slash typos preserved faithfully from BPJS docs (e.g. {Service Name}referensi/poli)
        $resolved = preg_replace('/\{BASE URL\}\/\{Service Name\}([^\/])/i', $cleanBase . '/$1', (string) $resolved);
        return (string) $resolved;
    }

    /**
     * Compute aggregate statistics across the catalog.
     *
     * @return array<string, mixed>
     */
    public function getStats(): array
    {
        $groups = $this->getGroups();
        $totalGroups = count($groups);
        $totalPages = 0;
        $totalEndpoints = 0;
        $totalFhir = 0;
        $methods = ['GET' => 0, 'POST' => 0, 'PUT' => 0, 'DELETE' => 0];
        $newCount = 0;
        $decryptCount = 0;

        foreach ($groups as $group) {
            foreach ($group['pages'] ?? [] as $page) {
                $totalPages++;
                $totalFhir += count($page['fhir_resources'] ?? []);
                foreach ($page['endpoints'] ?? [] as $ep) {
                    $totalEndpoints++;
                    $m = strtoupper((string) ($ep['method'] ?? 'GET'));
                    if (isset($methods[$m])) {
                        $methods[$m]++;
                    }
                    $badges = $ep['badges'] ?? [];
                    if (in_array('New', $badges, true)) {
                        $newCount++;
                    }
                    if (in_array('Perlu Dekripsi', $badges, true)) {
                        $decryptCount++;
                    }
                }
            }
        }

        return [
            'groups'         => $totalGroups,
            'pages'          => $totalPages,
            'endpoints'      => $totalEndpoints,
            'fhir_resources' => $totalFhir,
            'methods'        => $methods,
            'new_count'      => $newCount,
            'decrypt_count'  => $decryptCount,
        ];
    }

    /**
     * Build a compact search index for instant client-side & server-side search.
     *
     * @return array<int, array<string, mixed>>
     */
    public function getSearchIndex(): array
    {
        $items = [];
        foreach ($this->getGroups() as $group) {
            $groupId = $group['id'];
            $groupName = $group['name'];
            $baseUrl = $group['base_url'] ?? '';

            foreach ($group['pages'] ?? [] as $page) {
                $pageId = $page['id'];
                $pageTitle = $page['title'];

                $items[] = [
                    'type'       => 'page',
                    'id'         => $groupId . ':' . $pageId,
                    'group_id'   => $groupId,
                    'group_name' => $groupName,
                    'page_id'    => $pageId,
                    'page_title' => $pageTitle,
                    'title'      => $pageTitle,
                    'code'       => $page['code'] ?? '',
                    'method'     => null,
                    'url'        => $baseUrl,
                    'summary'    => $page['summary'] ?? '',
                    'badges'     => [],
                    'href'       => '?group=' . urlencode($groupId) . '&page=' . urlencode($pageId),
                ];

                foreach ($page['endpoints'] ?? [] as $ep) {
                    $items[] = [
                        'type'       => 'endpoint',
                        'id'         => $ep['id'],
                        'group_id'   => $groupId,
                        'group_name' => $groupName,
                        'page_id'    => $pageId,
                        'page_title' => $pageTitle,
                        'title'      => $ep['title'],
                        'code'       => $ep['code'] ?? '',
                        'method'     => strtoupper((string) ($ep['method'] ?? 'GET')),
                        'url'        => $ep['url'] ?? '',
                        'summary'    => $ep['summary'] ?? '',
                        'badges'     => $ep['badges'] ?? [],
                        'href'       => '?group=' . urlencode($groupId) . '&page=' . urlencode($pageId) . '#' . urlencode($ep['id']),
                    ];
                }

                foreach ($page['fhir_resources'] ?? [] as $res) {
                    $items[] = [
                        'type'       => 'fhir',
                        'id'         => $res['id'],
                        'group_id'   => $groupId,
                        'group_name' => $groupName,
                        'page_id'    => $pageId,
                        'page_title' => $pageTitle,
                        'title'      => 'FHIR ' . $res['name'],
                        'code'       => $res['code'] ?? '',
                        'method'     => 'FHIR',
                        'url'        => $res['ref_url'] ?? '',
                        'summary'    => $res['summary'] ?? '',
                        'badges'     => ['HL7 FHIR'],
                        'href'       => '?group=' . urlencode($groupId) . '&page=' . urlencode($pageId) . '#' . urlencode($res['id']),
                    ];
                }
            }
        }
        return $items;
    }

    /**
     * Full-text search across endpoints, pages, and FHIR schemas.
     *
     * @return array<int, array<string, mixed>>
     */
    public function search(string $query, ?string $methodFilter = null, ?string $groupFilter = null, int $limit = 40): array
    {
        $q = mb_strtolower(trim($query));
        $index = $this->getSearchIndex();
        $results = [];

        foreach ($index as $item) {
            if ($groupFilter !== null && $groupFilter !== '' && $item['group_id'] !== $groupFilter) {
                continue;
            }
            if ($methodFilter !== null && $methodFilter !== '' && strtoupper((string) $item['method']) !== strtoupper($methodFilter)) {
                continue;
            }
            if ($q === '') {
                $results[] = $item;
                continue;
            }

            $haystack = mb_strtolower(
                implode(' ', [
                    $item['code'],
                    $item['title'],
                    $item['group_name'],
                    $item['page_title'],
                    (string) $item['method'],
                    (string) $item['url'],
                    (string) $item['summary'],
                    implode(' ', $item['badges']),
                ])
            );

            $score = 0;
            if (str_contains(mb_strtolower($item['title']), $q)) {
                $score += 10;
            }
            if (str_contains(mb_strtolower((string) $item['url']), $q)) {
                $score += 7;
            }
            if (str_contains(mb_strtolower($item['code']), $q)) {
                $score += 6;
            }
            if (str_contains($haystack, $q)) {
                $score += 3;
            }

            // Multi-word AND match
            if ($score === 0 && str_contains($q, ' ')) {
                $tokens = array_filter(explode(' ', $q));
                $allMatched = true;
                foreach ($tokens as $tok) {
                    if (!str_contains($haystack, $tok)) {
                        $allMatched = false;
                        break;
                    }
                }
                if ($allMatched) {
                    $score = 2;
                }
            }

            if ($score > 0) {
                $item['_score'] = $score;
                $results[] = $item;
            }
        }

        usort($results, static function (array $a, array $b): int {
            return ($b['_score'] ?? 0) <=> ($a['_score'] ?? 0);
        });

        return array_slice($results, 0, $limit);
    }

    /**
     * Export a single group or entire catalog as a valid Postman Collection v2.1 JSON array.
     *
     * @return array<string, mixed>
     */
    public function exportPostmanCollection(?string $groupId = null): array
    {
        $groups = ($groupId !== null && $groupId !== '')
            ? array_filter([$this->getGroup($groupId)])
            : array_values($this->getGroups());

        $collectionName = 'BPJS Kesehatan Trust Mark Web Service';
        if ($groupId !== null && $groupId !== '' && count($groups) === 1) {
            $collectionName .= ' — ' . $groups[0]['name'];
        }

        $folders = [];
        foreach ($groups as $group) {
            $pageFolders = [];
            $baseUrl = $group['base_url'] ?? 'https://apijkn-dev.bpjs-kesehatan.go.id';

            foreach ($group['pages'] ?? [] as $page) {
                $epItems = [];
                foreach ($page['endpoints'] ?? [] as $ep) {
                    $rawUrl = $ep['url'] ?? ($ep['alt_urls'][0]['url'] ?? '');
                    if ($rawUrl === '') {
                        $rawUrl = '{{base_url}}/' . $ep['id'];
                    } else {
                        $rawUrl = $this->resolveUrl($rawUrl, $baseUrl);
                    }

                    $headers = [];
                    $ct = $ep['content_type'] ?? 'application/json; charset=utf-8';
                    $headers[] = ['key' => 'Content-Type', 'value' => $ct];

                    $authType = $group['auth_type'] ?? 'hmac';
                    if ($authType === 'hmac' || $authType === 'hmac_pcare') {
                        $headers[] = ['key' => 'X-cons-id', 'value' => '{{cons_id}}'];
                        $headers[] = ['key' => 'X-timestamp', 'value' => '{{timestamp}}'];
                        $headers[] = ['key' => 'X-signature', 'value' => '{{signature}}'];
                        $headers[] = ['key' => 'user_key', 'value' => '{{user_key}}'];
                    }
                    if ($authType === 'hmac_pcare') {
                        $headers[] = ['key' => 'X-authorization', 'value' => 'Basic {{x_authorization}}'];
                    }
                    if ($authType === 'token' || str_contains(strtolower($page['id']), 'ws-rs') || str_contains(strtolower($page['id']), 'ws-fktp')) {
                        $headers[] = ['key' => 'x-token', 'value' => '{{x_token}}'];
                        $headers[] = ['key' => 'x-username', 'value' => '{{x_username}}'];
                    }

                    $requestDef = [
                        'method'      => strtoupper((string) ($ep['method'] ?? 'GET')),
                        'header'      => $headers,
                        'url'         => ['raw' => $rawUrl],
                        'description' => trim(($ep['summary'] ?? '') . "\n\nCatalog Code: " . ($ep['code'] ?? '')),
                    ];

                    if (!empty($ep['request'])) {
                        $bodyRaw = is_array($ep['request'])
                            ? ($ep['request'][0]['json'] ?? '')
                            : (string) $ep['request'];
                        if ($bodyRaw !== '') {
                            $requestDef['body'] = [
                                'mode' => 'raw',
                                'raw'  => $bodyRaw,
                            ];
                        }
                    }

                    $epItems[] = [
                        'name'    => trim(($ep['code'] ? $ep['code'] . ' ' : '') . $ep['title']),
                        'request' => $requestDef,
                    ];
                }

                if (!empty($epItems)) {
                    $pageFolders[] = [
                        'name' => trim(($page['code'] ? $page['code'] . ' ' : '') . $page['title']),
                        'item' => $epItems,
                    ];
                }
            }

            if (!empty($pageFolders)) {
                $folders[] = [
                    'name' => $group['name'],
                    'item' => $pageFolders,
                ];
            }
        }

        return [
            'info' => [
                'name'        => $collectionName,
                'description' => 'Diekspor dari Aplikasi Katalog API BPJS Kesehatan — Trust Mark (Development).',
                'schema'      => 'https://schema.getpostman.com/json/collection/v2.1.0/collection.json',
            ],
            'variable' => [
                ['key' => 'cons_id', 'value' => ''],
                ['key' => 'secret_key', 'value' => ''],
                ['key' => 'user_key', 'value' => ''],
                ['key' => 'timestamp', 'value' => ''],
                ['key' => 'signature', 'value' => ''],
                ['key' => 'x_authorization', 'value' => ''],
                ['key' => 'x_token', 'value' => ''],
                ['key' => 'x_username', 'value' => ''],
            ],
            'item' => $folders,
        ];
    }
}
