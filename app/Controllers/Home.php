<?php

namespace App\Controllers;

use Config\StageDeck;

class Home extends BaseController
{
    public function index(): string
    {
        $config   = config(StageDeck::class);
        $releases = service('releases')->all();
        $latest   = $releases === [] ? null : ltrim($releases[0]['tag'], 'v');

        return view('landing', [
            'repo'      => $config->repo,
            'releases'  => $releases,
            'latest'    => $latest,
            'pending'   => $latest === null || version_compare($latest, $config->pendingVersion, '<'),
            'downloads' => $config->downloads(),
        ]);
    }
}
