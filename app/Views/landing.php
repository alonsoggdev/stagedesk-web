<!doctype html>
<html lang="es">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>StageDeck · Tu concierto, bajo control</title>
<meta name="description" content="Pistas, clic, mesa XR18, grabación multipista y visuales desde un solo portátil. Para Mac, Windows y Android (práctica).">
<meta name="theme-color" content="#0e1116">
<meta property="og:title" content="StageDeck · Tu concierto, bajo control">
<meta property="og:description" content="Pistas, clic, mesa, grabación y visuales desde un solo portátil.">
<meta property="og:image" content="<?= base_url('assets/img/directo.webp') ?>">
<link rel="icon" href="<?= base_url('assets/img/icon.png') ?>">
<link rel="stylesheet" href="<?= base_url('css/styles.css') ?>">
<script>document.documentElement.classList.add('js')</script>
</head>
<body>
<div class="progress" aria-hidden="true"><i id="progress"></i></div>

<header class="nav">
  <a class="brand" href="#top"><img src="<?= base_url('assets/img/icon.png') ?>" alt="" width="28" height="28">StageDeck</a>
  <nav>
    <a href="#concierto">Cómo funciona</a>
    <a href="#pantallas">Pantallas</a>
    <a href="#mas">Más</a>
  </nav>
  <a class="btn btn-amber btn-sm" href="#descargas">Descargar</a>
</header>

<main id="top">

<section class="hero">
  <canvas id="wave" aria-hidden="true"></canvas>
  <div class="hero-copy">
    <p class="pill"><span class="dot"></span>Hecha para tocar en directo</p>
    <h1><span class="line"><span>Tu concierto,</span></span><span class="line"><span class="amber">bajo control.</span></span></h1>
    <p class="lead">Pistas, clic, mesa de mezclas, grabación y visuales desde el mismo portátil. Tú te centras en tocar.</p>
    <div class="cta">
      <a class="btn btn-amber" id="heroDownload" href="#descargas">Pruébalo en tu próximo ensayo</a>
      <a class="btn" href="#concierto">Ver cómo funciona</a>
    </div>
  </div>
  <figure class="hero-shot" id="heroShot">
    <img src="<?= base_url('assets/img/directo.webp') ?>" width="1782" height="830" alt="Pantalla de directo de StageDeck: canción actual en grande, forma de onda con sus secciones y botones de transporte">
  </figure>
</section>

<div class="marquee" aria-hidden="true">
  <div class="marquee-track" id="marquee">
    <span>PISTAS</span><b>●</b><span>CLIC</span><b>●</b><span>SETLISTS</span><b>●</b><span>PEDAL MIDI</span><b>●</b><span>XR18</span><b>●</b><span>MULTIPISTA</span><b>●</b><span>VISUALES</span><b>●</b>
  </div>
</div>

<section class="story" id="concierto">
  <h2 class="section-title reveal">Un concierto, <span class="cyan">de principio a fin</span></h2>
  <div class="story-grid">
    <div class="stage-wrap">
      <div class="stage" id="stage" data-step="0" aria-hidden="true">
        <div class="stage-bar"><span class="tag" id="stageTag">EDITAR</span><span class="mono" id="stageClock">0:00.0</span></div>

        <div class="scene scene-0">
          <div class="row"><span>Bombo</span><i class="meter"></i></div>
          <div class="row"><span>Caja</span><i class="meter"></i></div>
          <div class="row"><span>Bajo</span><i class="meter"></i></div>
          <div class="row"><span>Sintes</span><i class="meter"></i></div>
          <div class="row"><span>Guitarra</span><i class="meter"></i></div>
          <div class="row"><span>Coros</span><i class="meter"></i></div>
        </div>

        <div class="scene scene-1">
          <ol class="setlist">
            <li><b>Luces de neón</b><small>sigue sola</small></li>
            <li class="on"><b>Carretera norte</b><small>espera tu señal</small></li>
            <li><b>Última parada</b><small>sigue sola</small></li>
            <li><b>Marea baja</b><small>espera tu señal</small></li>
            <li><b>Fuego lento</b><small>fin</small></li>
          </ol>
        </div>

        <div class="scene scene-2">
          <p class="now">Carretera norte</p>
          <p class="mono muted">120 bpm</p>
          <div class="bars" id="bars"></div>
          <div class="sections"><span>Intro</span><span>Estrofa</span><span class="on">Estribillo</span><span>Puente</span></div>
          <div class="play">▶ Play</div>
        </div>

        <div class="scene scene-3">
          <div class="faders" id="faders"></div>
        </div>

        <div class="scene scene-4">
          <p class="rec"><span></span>REC</p>
          <div class="tracks" id="tracks"></div>
        </div>

        <div class="scene scene-5">
          <div class="screen"><span>Carretera norte<small>Estribillo</small></span></div>
          <p class="mono muted">Pantalla de salida · siguiente: Última parada</p>
        </div>
      </div>
    </div>

    <ol class="steps">
      <li class="step" data-step="0" data-tag="EDITAR">
        <em>01 · Prepara</em>
        <h3>Cada canción, con sus pistas</h3>
        <p>Arrastra tus WAV, marca estrofas y estribillos, ajusta el volumen de cada pista o cambia el tempo.</p>
      </li>
      <li class="step" data-step="1" data-tag="SETLIST">
        <em>02 · Ordena</em>
        <h3>El concierto como una lista</h3>
        <p>Decide canción a canción si al terminar sigue sola o espera a que tú des la señal.</p>
      </li>
      <li class="step" data-step="2" data-tag="DIRECTO">
        <em>03 · Toca</em>
        <h3>Botones grandes, cero dudas</h3>
        <p>El título se lee desde lejos, saltas entre secciones y lo manejas con el ratón o con un pedal.</p>
      </li>
      <li class="step" data-step="3" data-tag="MESA XR18">
        <em>04 · Mezcla</em>
        <h3>La Behringer XR18, desde el ordenador</h3>
        <p>Faders, ecualizador, compresor, efectos y escenas, sin abrir otro programa.</p>
      </li>
      <li class="step" data-step="4" data-tag="GRABANDO">
        <em>05 · Graba</em>
        <h3>Un archivo por cada canal</h3>
        <p>Al empezar el directo te pregunta si grabas. Si la grabación falla, el concierto sigue sonando.</p>
        <?php if ($pending): ?><small class="since">Llega en la versión 0.5.20</small><?php endif ?>
      </li>
      <li class="step" data-step="5" data-tag="VISUALES">
        <em>06 · Proyecta</em>
        <h3>Visuales que cambian solas</h3>
        <p>Vídeos, imágenes o webs en la pantalla que elijas, al empezar cada canción o sección.</p>
        <?php if ($pending): ?><small class="since">Llega en la versión 0.5.20</small><?php endif ?>
      </li>
    </ol>
  </div>
</section>

<section class="gallery" id="pantallas">
  <div class="gallery-pin">
    <h2 class="section-title">La app, <span class="amber">tal cual es</span></h2>
    <div class="gallery-track" id="track">
      <figure><img loading="lazy" src="<?= base_url('assets/img/directo.webp') ?>" alt="Vista de directo"><figcaption><b>Directo</b> Lo que suena, lo que viene y nada más.</figcaption></figure>
      <figure><img loading="lazy" src="<?= base_url('assets/img/editor.webp') ?>" alt="Editor de canciones con pistas, mezcla y secciones"><figcaption><b>Editor</b> Pistas, salidas, ganancia y secciones.</figcaption></figure>
      <figure><img loading="lazy" src="<?= base_url('assets/img/mesa.webp') ?>" alt="Control de la mesa XR18 con faders y compresor"><figcaption><b>Mesa XR18</b> Los 16 canales y su procesado.</figcaption></figure>
    </div>
    <p class="note">Capturas reales con canciones de demostración.</p>
  </div>
</section>

<section class="more" id="mas">
  <h2 class="section-title reveal">Pensada para <span class="cyan">lo que pasa en una sala</span></h2>
  <div class="cards">
    <article class="card reveal"><h3>El audio manda</h3><p>Grabación y visuales van aparte. Si un cable se suelta o un disco se llena, la música no se para.</p></article>
    <article class="card reveal"><h3>¿No te dan HDMI?</h3><p>Descarga las visuales numeradas en un ZIP con su hoja de cues, o enseña al técnico una página con lo que toca ahora.</p><?php if ($pending): ?><small class="since">Llega en la versión 0.5.20</small><?php endif ?></article>
    <article class="card reveal"><h3>Ensaya desde el móvil</h3><p>En Android silencias tu instrumento, repites una parte o la pones más despacio.</p></article>
    <article class="card reveal"><h3>Todo en un archivo</h3><p>Exporta el proyecto con su audio y pásalo a otro ordenador o al móvil de la banda.</p></article>
    <article class="card reveal"><h3>Con los pies</h3><p>Asigna un pedal MIDI y cambia de canción o de sección sin soltar el instrumento.</p></article>
    <article class="card reveal"><h3>Se deja ayudar</h3><p>Incluye un servidor MCP para que Claude prepare canciones y setlists contigo.</p></article>
  </div>
</section>

<?= view('partials/downloads') ?>
</main>

<footer>
  <span>StageDeck</span>
  <a href="https://github.com/alonsoggdev/stagedesk">Código en GitHub</a>
  <a href="#top">Volver arriba ↑</a>
</footer>

<script src="<?= base_url('js/main.js') ?>"></script>
</body>
</html>
