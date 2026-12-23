<?php

namespace App\Libraries;

use CodeIgniter\Cache\CacheInterface;
use CodeIgniter\HTTP\CURLRequest;
use Composer\CaBundle\CaBundle;
use Throwable;

/**
 * Versiones publicadas en GitHub, con caché. Si GitHub no responde se usa la última lista buena,
 * y la página sigue funcionando aunque no haya ninguna.
 */
class Releases
{
    private const FRESH = 'releases_fresh';
    private const LAST  = 'releases_last';

    public function __construct(
        private readonly CURLRequest $http,
        private readonly CacheInterface $cache,
        private readonly string $repo,
        private readonly int $seconds,
    ) {
    }

    /** @return list<array{tag: string, date: string, assets: list<array{name: string, url: string}>}> */
    public function all(): array
    {
        $fresh = $this->cache->get(self::FRESH);
        if (is_array($fresh)) {
            return $fresh;
        }

        try {
            $response = $this->http->get("https://api.github.com/repos/{$this->repo}/releases?per_page=100", [
                'headers'     => ['Accept' => 'application/vnd.github+json', 'User-Agent' => 'stagedesk-web'],
                'timeout'     => 5,
                'http_errors' => false,
                // Certificados raíz aunque PHP no tenga ninguno configurado (habitual en Windows).
                'verify' => CaBundle::getSystemCaRootBundlePath(),
            ]);
            $data = $response->getStatusCode() === 200 ? json_decode((string) $response->getBody(), true) : null;
        } catch (Throwable $e) {
            log_message('warning', 'No se pudo consultar GitHub: {error}', ['error' => $e->getMessage()]);
            $data = null;
        }

        if (! is_array($data)) {
            $last = $this->cache->get(self::LAST);
            $list = is_array($last) ? $last : [];
            // Un fallo se recuerda un minuto para no hacer esperar a cada visitante.
            $this->cache->save(self::FRESH, $list, 60);

            return $list;
        }

        $list = self::parse($data);
        $this->cache->save(self::FRESH, $list, $this->seconds);
        $this->cache->save(self::LAST, $list, MONTH);

        return $list;
    }

    /**
     * @param array<int, array<string, mixed>> $data respuesta de la API de GitHub
     *
     * @return list<array{tag: string, date: string, assets: list<array{name: string, url: string}>}>
     */
    public static function parse(array $data): array
    {
        $list = [];

        foreach ($data as $release) {
            if (! is_array($release) || ! empty($release['draft']) || ! empty($release['prerelease']) || empty($release['tag_name'])) {
                continue;
            }

            $assets = [];

            foreach ($release['assets'] ?? [] as $asset) {
                $name = (string) ($asset['name'] ?? '');
                $url  = (string) ($asset['browser_download_url'] ?? '');

                if (preg_match('/\.(dmg|zip|exe|apk)$/', $name) === 1 && str_starts_with($url, 'https://github.com/')) {
                    $assets[] = ['name' => (string) preg_replace('/^stagedeck-/i', '', $name), 'url' => $url];
                }
            }

            $time   = strtotime((string) ($release['published_at'] ?? ''));
            $list[] = ['tag' => (string) $release['tag_name'], 'date' => $time === false ? '' : date('d/m/Y', $time), 'assets' => $assets];
        }

        return $list;
    }
}
