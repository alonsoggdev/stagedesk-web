<section class="downloads" id="descargas">
  <h2 class="section-title reveal">Descarga <span class="amber">StageDeck</span></h2>
  <p class="version reveal">Última versión publicada: <span class="mono"><?= $latest === null ? 'ver en GitHub' : 'v' . esc($latest) ?></span></p>
  <div class="dl-grid">
    <article class="dl reveal" data-os="mac">
      <h3>Mac</h3>
      <p>Chip de Apple (M1 o posterior)</p>
      <a class="btn btn-amber" href="<?= esc($downloads['StageDeck-macos-arm64.dmg'], 'attr') ?>">Descargar .dmg</a>
      <a class="btn" href="<?= esc($downloads['StageDeck-macos-arm64.zip'], 'attr') ?>">Descargar .zip</a>
      <details><summary>Si el Mac no la abre</summary><p>Ajustes del Sistema ▸ Privacidad y seguridad ▸ <b>Abrir igualmente</b>. Si dice que está dañada: <code>xattr -cr /Applications/StageDeck.app</code></p></details>
    </article>
    <article class="dl reveal" data-os="win">
      <h3>Windows <span class="badge">en pruebas</span></h3>
      <p>Windows 10 y 11 de 64 bits</p>
      <a class="btn btn-amber" href="<?= esc($downloads['StageDeck-windows-x64-setup.exe'], 'attr') ?>">Descargar instalador</a>
      <a class="btn" href="<?= esc($downloads['stagedeck-windows-x64.zip'], 'attr') ?>">Versión portátil .zip</a>
      <details><summary>Si Windows avisa</summary><p>Pulsa <b>Más información ▸ Ejecutar de todas formas</b>.</p></details>
    </article>
    <article class="dl reveal" data-os="android">
      <h3>Android <span class="badge">solo práctica</span></h3>
      <p>Android 8 o posterior. No controla la mesa.</p>
      <a class="btn btn-amber" href="<?= esc($downloads['StageDeck-practica-android.apk'], 'attr') ?>">Descargar .apk</a>
      <details><summary>Cómo instalarla</summary><p>Ábrela desde el móvil y permite «instalar de esta fuente».</p></details>
    </article>
  </div>

  <details class="history reveal" id="history">
    <summary>Versiones anteriores</summary>
    <ul>
<?php foreach ($releases as $release): ?>
      <li>
        <span><?= esc($release['tag']) ?></span>
        <span class="muted"><?= esc($release['date']) ?></span>
<?php foreach ($release['assets'] as $asset): ?>
        <a href="<?= esc($asset['url'], 'attr') ?>"><?= esc($asset['name']) ?></a>
<?php endforeach ?>
      </li>
<?php endforeach ?>
<?php if ($releases === []): ?>
      <li><a href="https://github.com/<?= esc($repo, 'attr') ?>/releases">Ver todas en GitHub</a></li>
<?php endif ?>
    </ul>
  </details>
</section>
