<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

class StageDeck extends BaseConfig
{
    /** Repositorio de la aplicación, de donde salen las versiones. */
    public string $repo = 'alonsoggdev/stagedesk';

    /** Versión que trae lo marcado como «Llega en la versión…». */
    public string $pendingVersion = '0.5.20';

    /** Segundos que se guarda la lista de versiones antes de volver a preguntar a GitHub. */
    public int $cacheSeconds = 600;

    /**
     * Enlaces fijos a la última versión publicada.
     *
     * @return array<string, string>
     */
    public function downloads(): array
    {
        $latest = "https://github.com/{$this->repo}/releases/latest/download/";
        $links  = [];

        foreach (['StageDeck-macos-arm64.dmg', 'StageDeck-macos-arm64.zip', 'StageDeck-windows-x64-setup.exe', 'stagedeck-windows-x64.zip'] as $file) {
            $links[$file] = $latest . $file;
        }

        $apk         = 'StageDeck-practica-android.apk';
        $links[$apk] = "https://github.com/{$this->repo}/raw/main/descargas/{$apk}";

        return $links;
    }
}
