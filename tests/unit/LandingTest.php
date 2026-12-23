<?php

use App\Libraries\Releases;
use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\FeatureTestTrait;
use Config\Services;

/**
 * @internal
 */
final class LandingTest extends CIUnitTestCase
{
    use FeatureTestTrait;

    private function withReleases(array $list): void
    {
        $fake = $this->createMock(Releases::class);
        $fake->method('all')->willReturn($list);
        Services::injectMock('releases', $fake);
    }

    private function release(string $tag): array
    {
        return Releases::parse([[
            'tag_name'     => $tag,
            'published_at' => '2026-12-17T14:29:02Z',
            'assets'       => [
                ['name' => 'StageDeck-macos-arm64.dmg', 'browser_download_url' => 'https://github.com/x/y/releases/download/a.dmg'],
                ['name' => 'SHA256SUMS.txt', 'browser_download_url' => 'https://github.com/x/y/releases/download/s.txt'],
                ['name' => 'malo.exe', 'browser_download_url' => 'javascript:alert(1)'],
            ],
        ]]);
    }

    public function testParseSoloDejaPaquetesDeGitHub(): void
    {
        $assets = $this->release('v0.5.19')[0]['assets'];
        $this->assertSame(['macos-arm64.dmg'], array_column($assets, 'name'));
        $this->assertSame([], Releases::parse([['tag_name' => 'v1', 'draft' => true]]));
    }

    public function testMuestraLaVersionYMarcaLoPendiente(): void
    {
        $this->withReleases($this->release('v0.5.19'));
        $result = $this->get('/');
        $result->assertOK();
        $result->assertSee('v0.5.19');
        $result->assertSee('Llega en la');
        $result->assertSee('StageDeck-windows-x64-setup.exe');
    }

    public function testLaMarcaDesapareceAlPublicarse(): void
    {
        $this->withReleases($this->release('v0.5.20'));
        $this->get('/')->assertDontSee('Llega en la');
    }

    public function testSinGitHubLaPaginaSigueEntera(): void
    {
        $this->withReleases([]);
        $result = $this->get('/');
        $result->assertOK();
        $result->assertSee('Ver todas en GitHub');
        $result->assertSee('StageDeck-practica-android.apk');
    }
}
