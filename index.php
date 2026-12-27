<?php
$defaultProjects = [
    [
        'title' => 'LLDIKTI XI Wilayah Kalimantan',
        'badge' => 'Sistem Informasi · Web App',
        'desc' => 'Sistem Informasi Angka Kredit Online (SINGKRON) untuk layanan pengajuan dan verifikasi jabatan akademik dosen wilayah Kalimantan.',
        'img' => 'assets/projects/singkron.jpg',
        'service' => 'Application',
        'cta' => 'Konsultasi Sistem Informasi',
        'url' => '',
        'isProduct' => false,
    ],
    [
        'title' => 'DISKOMINFO Kota Banjarbaru',
        'badge' => 'Web Portal & Dedicated Server',
        'desc' => 'Pengembangan portal website resmi dan pengelolaan Dedicated Server untuk layanan informasi publik DISKOMINFO Kota Banjarbaru.',
        'img' => 'assets/projects/diskominfo.jpg',
        'service' => 'Server & Hosting',
        'cta' => 'Tanya Infrastruktur & Web',
        'url' => '',
        'isProduct' => false,
    ],
    [
        'title' => 'PDAM Intan Banjar',
        'badge' => 'Website & Aplikasi Android',
        'desc' => 'Website informasi layanan pelanggan dan aplikasi mobile Android untuk mendukung akses layanan air bersih PDAM Intan Banjar.',
        'img' => 'assets/projects/webpdam.jpg',
        'service' => 'Application',
        'cta' => 'Diskusikan Aplikasi Mobile',
        'url' => '',
        'isProduct' => false,
    ],
    [
        'title' => 'Bagian EKOBANG Banjarbaru',
        'badge' => 'Portal Pemerintahan',
        'desc' => 'Portal website Bagian Ekonomi dan Pembangunan Pemerintah Kota Banjarbaru untuk transparansi data dan informasi pembangunan daerah.',
        'img' => 'assets/projects/ekobang.jpg',
        'service' => 'Web Design',
        'cta' => 'Bangun Portal Instansi',
        'url' => '',
        'isProduct' => false,
    ],
];

$projectsFile = __DIR__ . '/data/projects.json';
$projectsData = $defaultProjects;
if (is_file($projectsFile)) {
    $decoded = json_decode((string) file_get_contents($projectsFile), true);
    if (is_array($decoded) && count($decoded) > 0) {
        $normalized = [];
        foreach ($decoded as $item) {
            if (!is_array($item) || empty($item['title']) || empty($item['img'])) {
                continue;
            }
            $normalized[] = [
                'title' => (string) $item['title'],
                'badge' => (string) ($item['badge'] ?? 'Portofolio Klien'),
                'desc' => (string) ($item['desc'] ?? ''),
                'img' => (string) $item['img'],
                'service' => (string) ($item['service'] ?? 'Application'),
                'cta' => (string) ($item['cta'] ?? 'Konsultasi Proyek Serupa'),
                'url' => (string) ($item['url'] ?? ''),
                'isProduct' => !empty($item['isProduct']),
            ];
        }
        if (count($normalized) > 0) {
            $projectsData = $normalized;
        }
    }
}

$projectsJson = json_encode($projectsData, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP);
$projectCount = count($projectsData);
$firstProject = $projectsData[0];
$prevProject = $projectsData[$projectCount - 1];
$nextProject = $projectsData[$projectCount > 1 ? 1 : 0];
$esc = static function (string $value): string {
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
};
?>
<!DOCTYPE html>
<html lang="id" data-theme="light">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Teknobara — Upgrade Teknologi Bersama Kami</title>
  <meta name="description" content="Teknobara — Konsultan IT, pengembangan aplikasi, website, server &amp; hosting, serta pengembang LembarSuara dari Banjarbaru, Kalimantan Selatan.">
  <meta name="keywords" content="Teknobara, CV Teknobara, Konsultan IT Banjarbaru, Pengembangan Aplikasi, Website, Server Hosting, LembarSuara">
  <link rel="canonical" href="https://teknobara.co.id/">
  <meta property="og:type" content="website">
  <meta property="og:site_name" content="Teknobara">
  <meta property="og:url" content="https://teknobara.co.id/">
  <meta property="og:title" content="Teknobara — Upgrade Teknologi Bersama Kami">
  <meta property="og:description" content="Solusi aplikasi, website, server &amp; hosting, jaringan, dan platform buku digital LembarSuara.">
  <meta property="og:image" content="https://teknobara.co.id/tekno/assets/og-image-1200x630.png">
  <meta name="twitter:card" content="summary_large_image">
  <meta name="twitter:title" content="Teknobara — Upgrade Teknologi Bersama Kami">
  <meta name="twitter:description" content="Solusi aplikasi, website, server &amp; hosting, jaringan, dan platform buku digital LembarSuara.">
  <meta name="twitter:image" content="https://teknobara.co.id/tekno/assets/og-image-1200x630.png">
  <link rel="icon" type="image/svg+xml" href="assets/favicon.svg">
  <link rel="icon" href="assets/favicon.ico" sizes="any">
  <link rel="apple-touch-icon" href="assets/apple-touch-icon.png">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@600;700;800;900&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
  <style>
    :root {
      --bg-stage: #07090e;
      --bg-canvas: #0c0c0c;
      --bg-surface: #13161e;
      --bg-surface-2: #181c26;
      --bg-card: rgba(12, 13, 18, 0.96);
      --bg-mobile-rail: rgba(12, 12, 12, 0.94);
      --border-subtle: rgba(255, 255, 255, 0.11);
      --border-strong: rgba(255, 255, 255, 0.22);
      --border-input: rgba(255, 255, 255, 0.26);
      --border-chip: rgba(255, 255, 255, 0.30);
      --text-primary: #f8fafc;
      --text-heading: #ffffff;
      --text-secondary: #a1abbd;
      --text-muted: #6e788a;
      --accent-soft: #48bdf7;
      --teal-accent: #2dd4bf;
      --cobalt: #255ddd;
      --cobalt-hover: #1e4ed8;
      --cobalt-bright: #3b7bff;
      --cyan: #48bdf7;
      --canvas-glow-1: rgba(37, 93, 221, 0.10);
      --canvas-glow-2: rgba(72, 189, 247, 0.04);
      --stage-glow-1: rgba(37, 93, 221, 0.16);
      --stage-glow-2: rgba(72, 189, 247, 0.08);
      --rail-line: rgba(255, 255, 255, 0.16);
      --rail-dot: rgba(255, 255, 255, 0.26);
      --outer-text: rgba(248, 250, 252, 0.65);
      --frame-bg: #10141d;
      --frame-bar: #151a25;
      --frame-foot: rgba(12, 14, 20, 0.96);
      --story-bg: linear-gradient(90deg, rgba(37, 93, 221, 0.08), rgba(255, 255, 255, 0.01));
      --card-shadow: 0 28px 70px rgba(0, 0, 0, 0.78);
      --circle-shadow: 0 24px 60px rgba(0, 0, 0, 0.72), 0 0 0 10px rgba(37, 93, 221, 0.08), 0 0 42px rgba(37, 93, 221, 0.24);
      --map-bg: #0b0e15;
      --map-grid: #181e2c;
      --map-block: #101521;
      --map-block-stroke: #1b2234;
      --map-road: #1e273b;
      --map-arterial: #23314d;
      --map-arterial-dash: #2d4169;
      --map-label: #5b6b88;
      --map-label-accent: #6ca9df;
      --map-vignette:
        radial-gradient(circle at 38% 52%, transparent 18%, rgba(10, 12, 16, 0.78) 78%),
        linear-gradient(90deg, rgba(12, 12, 12, 0.85) 0%, rgba(12, 12, 12, 0.18) 32%, rgba(12, 12, 12, 0.55) 100%);
      --pin-tag-bg: rgba(12, 12, 12, 0.90);
      --pin-tag-color: #ffffff;
      --err-color: #fca5a5;
      --ok-color: #7dd3fc;
      --font-display: 'Montserrat', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
      --font-body: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
      --ease-studio: cubic-bezier(0.22, 1, 0.36, 1);
      --header-h: 76px;
    }

    html[data-theme="light"] {
      --bg-stage: #e6ecf5;
      --bg-canvas: #f8fafc;
      --bg-surface: #ffffff;
      --bg-surface-2: #eef2f8;
      --bg-card: rgba(255, 255, 255, 0.96);
      --bg-mobile-rail: rgba(248, 250, 252, 0.95);
      --border-subtle: rgba(15, 23, 42, 0.11);
      --border-strong: rgba(15, 23, 42, 0.22);
      --border-input: rgba(15, 23, 42, 0.24);
      --border-chip: rgba(15, 23, 42, 0.24);
      --text-primary: #0f172a;
      --text-heading: #0b1220;
      --text-secondary: #475569;
      --text-muted: #64748b;
      --accent-soft: #255ddd;
      --teal-accent: #0d9488;
      --cyan: #1e4ed8;
      --canvas-glow-1: rgba(37, 93, 221, 0.06);
      --canvas-glow-2: rgba(72, 189, 247, 0.05);
      --stage-glow-1: rgba(37, 93, 221, 0.10);
      --stage-glow-2: rgba(72, 189, 247, 0.06);
      --rail-line: rgba(15, 23, 42, 0.14);
      --rail-dot: rgba(15, 23, 42, 0.24);
      --outer-text: rgba(15, 23, 42, 0.50);
      --frame-bg: #ffffff;
      --frame-bar: #f1f5f9;
      --frame-foot: #f8fafc;
      --story-bg: linear-gradient(90deg, rgba(37, 93, 221, 0.06), rgba(37, 93, 221, 0.01));
      --card-shadow: 0 24px 60px rgba(15, 23, 42, 0.14);
      --circle-shadow: 0 22px 52px rgba(15, 23, 42, 0.16), 0 0 0 10px rgba(37, 93, 221, 0.08), 0 0 36px rgba(37, 93, 221, 0.14);
      --map-bg: #edf2f8;
      --map-grid: #dfe7f2;
      --map-block: #e3ebf5;
      --map-block-stroke: #cfdbe9;
      --map-road: #f8fafd;
      --map-arterial: #ffffff;
      --map-arterial-dash: #cbd5e1;
      --map-label: #64748b;
      --map-label-accent: #1e4ed8;
      --map-vignette:
        radial-gradient(circle at 38% 52%, transparent 24%, rgba(237, 242, 248, 0.72) 82%),
        linear-gradient(90deg, rgba(248, 250, 252, 0.86) 0%, rgba(248, 250, 252, 0.12) 30%, rgba(248, 250, 252, 0.45) 100%);
      --pin-tag-bg: rgba(255, 255, 255, 0.96);
      --pin-tag-color: #0f172a;
      --err-color: #dc2626;
      --ok-color: #1e4ed8;
    }

    *, *::before, *::after {
      box-sizing: border-box;
    }

    html, body {
      margin: 0;
      padding: 0;
      width: 100%;
      height: 100%;
      overflow: hidden;
      background-color: var(--bg-stage);
      color: var(--text-primary);
      font-family: var(--font-body);
      -webkit-font-smoothing: antialiased;
      -moz-osx-font-smoothing: grayscale;
    }

    ::selection {
      background: var(--cobalt);
      color: #ffffff;
    }

    button, input, a {
      font-family: inherit;
      color: inherit;
    }

    img {
      max-width: 100%;
      display: block;
    }

    /* ============================================================
       3D PERSPECTIVE SHELL (Signature Global Template Architecture)
       ============================================================ */
    .perspective {
      position: relative;
      width: 100%;
      height: 100%;
      overflow: hidden;
      background:
        radial-gradient(circle at 82% 24%, var(--stage-glow-1), transparent 46%),
        radial-gradient(circle at 18% 82%, var(--stage-glow-2), transparent 42%),
        var(--bg-stage);
      perspective: 1500px;
      transition: background-color 0.3s ease;
    }

    .container {
      position: relative;
      width: 100%;
      height: 100%;
      background-color: var(--bg-canvas);
      background-image:
        radial-gradient(ellipse 65% 55% at 78% 36%, var(--canvas-glow-1), transparent 68%),
        radial-gradient(ellipse 40% 40% at 15% 88%, var(--canvas-glow-2), transparent 70%);
      transform-origin: 0% 50%;
      transition:
        transform 0.55s var(--ease-studio),
        border-radius 0.55s var(--ease-studio),
        box-shadow 0.55s var(--ease-studio),
        outline-color 0.55s var(--ease-studio),
        background-color 0.3s ease;
      outline: 0px solid transparent;
      will-change: transform;
      overflow: hidden;
    }

    .perspective.is-nav-open .container {
      transform: translateX(-6%) translateZ(-320px) rotateY(24deg) scale(0.84);
      border-radius: 6px;
      outline: 10px solid var(--cobalt);
      box-shadow:
        -30px 30px 90px rgba(0, 0, 0, 0.42),
        0 0 60px rgba(37, 93, 221, 0.22);
      cursor: pointer;
    }

    .outer-nav-return {
      position: absolute;
      inset: 0;
      z-index: 60;
      display: none;
      background: rgba(7, 9, 14, 0.18);
    }

    .perspective.is-nav-open .outer-nav-return {
      display: block;
    }

    /* Outer 3D Navigation List (Revealed on right when tilted) */
    .outer-nav {
      position: absolute;
      top: 50%;
      right: clamp(32px, 7vw, 110px);
      transform: translateY(-50%);
      z-index: 5;
      list-style: none;
      margin: 0;
      padding: 0;
      display: flex;
      flex-direction: column;
      gap: 10px;
      pointer-events: none;
    }

    .perspective.is-nav-open .outer-nav {
      pointer-events: auto;
    }

    .outer-nav li {
      opacity: 0;
      transform: translateX(48px);
      transition:
        opacity 0.35s var(--ease-studio),
        transform 0.45s var(--ease-studio);
    }

    .perspective.is-nav-open .outer-nav li {
      opacity: 1;
      transform: translateX(0);
    }

    .perspective.is-nav-open .outer-nav li:nth-child(1) { transition-delay: 0.06s; }
    .perspective.is-nav-open .outer-nav li:nth-child(2) { transition-delay: 0.10s; }
    .perspective.is-nav-open .outer-nav li:nth-child(3) { transition-delay: 0.14s; }
    .perspective.is-nav-open .outer-nav li:nth-child(4) { transition-delay: 0.18s; }
    .perspective.is-nav-open .outer-nav li:nth-child(5) { transition-delay: 0.22s; }
    .perspective.is-nav-open .outer-nav li:nth-child(6) { transition-delay: 0.26s; }

    .outer-nav button {
      position: relative;
      background: none;
      border: none;
      padding: 6px 0;
      cursor: pointer;
      display: inline-flex;
      align-items: baseline;
      gap: 14px;
      text-align: left;
      font-family: var(--font-display);
      font-size: clamp(28px, 3.8vw, 48px);
      font-weight: 900;
      letter-spacing: -0.02em;
      color: var(--outer-text);
      transition: color 0.22s ease, transform 0.22s ease;
    }

    .outer-nav button .outer-idx {
      font-size: 13px;
      font-weight: 700;
      letter-spacing: 0.14em;
      color: var(--accent-soft);
      opacity: 0.75;
    }

    .outer-nav button::after {
      content: "";
      position: absolute;
      left: 34px;
      right: 0;
      bottom: 2px;
      height: 4px;
      background: var(--cobalt);
      transform: scaleX(0);
      transform-origin: left center;
      transition: transform 0.28s var(--ease-studio);
    }

    .outer-nav button:hover,
    .outer-nav button:focus-visible {
      color: var(--text-heading);
      transform: translateX(6px);
      outline: none;
    }

    .outer-nav li.is-active button {
      color: var(--text-heading);
    }

    .outer-nav li.is-active button::after {
      transform: scaleX(1);
    }

    .outer-nav-close {
      position: absolute;
      top: 26px;
      right: clamp(24px, 5vw, 56px);
      z-index: 10;
      width: 44px;
      height: 44px;
      border-radius: 999px;
      border: 1px solid var(--border-strong);
      background: var(--bg-surface);
      color: var(--text-heading);
      display: grid;
      place-items: center;
      cursor: pointer;
      opacity: 0;
      pointer-events: none;
      transform: scale(0.85);
      transition: opacity 0.25s ease, transform 0.25s ease, background 0.2s ease, border-color 0.2s ease, color 0.2s ease;
    }

    .perspective.is-nav-open .outer-nav-close {
      opacity: 1;
      pointer-events: auto;
      transform: scale(1);
    }

    .outer-nav-close:hover {
      background: var(--cobalt);
      border-color: var(--cobalt);
      color: #ffffff;
    }

    /* ============================================================
       MAIN VIEWPORT WRAPPER, HEADER & LEFT NUMBERED RAIL
       ============================================================ */
    .l-wrapper {
      position: relative;
      width: 100%;
      max-width: 1360px;
      height: 100%;
      margin: 0 auto;
      padding: 0 clamp(20px, 4vw, 52px);
    }

    /* Top Header */
    .header {
      position: absolute;
      top: 0;
      left: clamp(20px, 4vw, 52px);
      right: clamp(20px, 4vw, 52px);
      height: var(--header-h);
      display: flex;
      align-items: center;
      justify-content: space-between;
      z-index: 30;
    }

    .header-logo {
      display: inline-flex;
      align-items: center;
      text-decoration: none;
      background: none;
      border: none;
      padding: 4px 0;
      cursor: pointer;
    }

    .header-logo img {
      height: 36px;
      width: auto;
    }

    .header-cta {
      position: absolute;
      left: 50%;
      transform: translateX(-50%) translateY(-6px);
      padding: 9px 22px;
      background: var(--cobalt);
      border: 1px solid rgba(255, 255, 255, 0.14);
      border-radius: 2px;
      font-family: var(--font-display);
      font-size: 12px;
      font-weight: 800;
      letter-spacing: 0.12em;
      text-transform: uppercase;
      text-decoration: none;
      color: #ffffff;
      cursor: pointer;
      opacity: 0;
      visibility: hidden;
      pointer-events: none;
      transition:
        opacity 0.3s ease,
        transform 0.3s var(--ease-studio),
        background-color 0.2s ease,
        visibility 0.3s ease;
    }

    .header-cta.is-visible {
      opacity: 1;
      visibility: visible;
      pointer-events: auto;
      transform: translateX(-50%) translateY(0);
    }

    .header-cta:hover {
      background: var(--cobalt-bright);
    }

    .header-right {
      display: inline-flex;
      align-items: center;
      gap: 10px;
    }

    .theme-toggle {
      height: 38px;
      padding: 0 13px;
      border-radius: 2px;
      border: 1px solid var(--border-subtle);
      background: var(--bg-surface);
      color: var(--text-primary);
      display: inline-flex;
      align-items: center;
      gap: 7px;
      font-family: var(--font-display);
      font-size: 11px;
      font-weight: 700;
      letter-spacing: 0.09em;
      text-transform: uppercase;
      cursor: pointer;
      transition: border-color 0.2s ease, background-color 0.2s ease, color 0.2s ease;
    }

    .theme-toggle:hover,
    .theme-toggle:focus-visible {
      border-color: var(--accent-soft);
      color: var(--accent-soft);
      outline: none;
    }

    .theme-toggle svg {
      flex-shrink: 0;
    }

    .theme-toggle .icon-moon { display: none; }
    html[data-theme="light"] .theme-toggle .icon-sun { display: none; }
    html[data-theme="light"] .theme-toggle .icon-moon { display: block; }

    .header-nav-toggle {
      width: 44px;
      height: 44px;
      padding: 0;
      background: transparent;
      border: 1px solid transparent;
      border-radius: 4px;
      display: flex;
      flex-direction: column;
      align-items: flex-end;
      justify-content: center;
      gap: 6px;
      cursor: pointer;
      transition: border-color 0.2s ease, background-color 0.2s ease;
    }

    .header-nav-toggle:hover,
    .header-nav-toggle:focus-visible {
      border-color: var(--border-subtle);
      background: rgba(37, 93, 221, 0.06);
      outline: none;
    }

    .header-nav-toggle span {
      display: block;
      height: 2px;
      background: var(--text-heading);
      border-radius: 2px;
      margin-right: 9px;
      transition: width 0.25s var(--ease-studio), background-color 0.2s ease;
    }

    .header-nav-toggle span:nth-child(1) { width: 24px; }
    .header-nav-toggle span:nth-child(2) { width: 16px; }
    .header-nav-toggle span:nth-child(3) { width: 24px; }

    .header-nav-toggle:hover span:nth-child(2) {
      width: 24px;
      background: var(--cobalt);
    }

    /* Left Vertical Numbered Rail (01 - 05) */
    .l-side-nav {
      position: absolute;
      left: clamp(20px, 4vw, 52px);
      top: 50%;
      transform: translateY(-50%);
      z-index: 25;
      display: flex;
      align-items: center;
    }

    .side-nav {
      position: relative;
      list-style: none;
      margin: 0;
      padding: 18px 0;
      display: flex;
      flex-direction: column;
      gap: 34px;
    }

    .side-nav::before {
      content: "";
      position: absolute;
      left: 5px;
      top: 0;
      bottom: 0;
      width: 1px;
      background: linear-gradient(
        to bottom,
        transparent,
        var(--rail-line) 14%,
        var(--rail-line) 86%,
        transparent
      );
    }

    .side-nav li {
      position: relative;
    }

    .side-nav button {
      background: none;
      border: none;
      padding: 4px 0 4px 24px;
      cursor: pointer;
      display: flex;
      align-items: center;
      gap: 10px;
      position: relative;
      color: var(--text-muted);
      transition: color 0.25s ease;
    }

    .side-nav button::before {
      content: "";
      position: absolute;
      left: 2px;
      top: 50%;
      width: 7px;
      height: 7px;
      border-radius: 50%;
      background: var(--rail-dot);
      transform: translateY(-50%);
      transition: background-color 0.25s ease, transform 0.25s var(--ease-studio), box-shadow 0.25s ease;
    }

    .side-nav .rail-num {
      font-family: var(--font-display);
      font-size: 11px;
      font-weight: 700;
      letter-spacing: 0.08em;
      font-variant-numeric: tabular-nums;
      opacity: 0.65;
      transition: opacity 0.25s ease, color 0.25s ease;
    }

    .side-nav .rail-label {
      font-family: var(--font-body);
      font-size: 12px;
      font-weight: 600;
      letter-spacing: 0.02em;
      color: var(--text-primary);
      opacity: 0;
      transform: translateX(-6px);
      transition: opacity 0.25s ease, transform 0.25s var(--ease-studio);
      white-space: nowrap;
    }

    .side-nav button:hover .rail-num,
    .side-nav button:focus-visible .rail-num {
      opacity: 1;
      color: var(--text-primary);
    }

    .side-nav button:hover .rail-label,
    .side-nav button:focus-visible .rail-label {
      opacity: 0.72;
      transform: translateX(0);
    }

    .side-nav button:focus-visible {
      outline: none;
    }

    .side-nav li.is-active button::before {
      background: var(--cyan);
      transform: translateY(-50%) scale(1.25);
      box-shadow: 0 0 0 4px rgba(37, 93, 221, 0.34), 0 0 12px rgba(72, 189, 247, 0.75);
    }

    .side-nav li.is-active .rail-num {
      opacity: 1;
      color: var(--cyan);
    }

    .side-nav li.is-active .rail-label {
      opacity: 1;
      transform: translateX(0);
    }

    /* Subtle slide counter / scroll hint bottom-left */
    .slide-hint {
      position: absolute;
      left: clamp(20px, 4vw, 52px);
      bottom: 24px;
      z-index: 20;
      display: flex;
      align-items: center;
      gap: 10px;
      font-size: 11px;
      font-weight: 600;
      letter-spacing: 0.1em;
      text-transform: uppercase;
      color: var(--text-muted);
      user-select: none;
    }

    .slide-hint-keys {
      display: inline-flex;
      gap: 4px;
    }

    .slide-hint-keys kbd {
      display: inline-grid;
      place-items: center;
      width: 20px;
      height: 20px;
      border-radius: 3px;
      border: 1px solid var(--border-subtle);
      background: rgba(255, 255, 255, 0.03);
      font-family: inherit;
      font-size: 10px;
      color: var(--text-secondary);
    }

    /* ============================================================
       SLIDE STAGE & SECTIONS
       ============================================================ */
    .l-main-content {
      position: relative;
      width: 100%;
      height: 100%;
      margin: 0;
      padding: 0;
      list-style: none;
    }

    .l-section {
      position: absolute;
      inset: 0;
      padding: calc(var(--header-h) + 12px) 0 36px 136px;
      display: flex;
      align-items: center;
      opacity: 0;
      visibility: hidden;
      pointer-events: none;
      transform: translateY(22px);
      transition:
        opacity 0.45s var(--ease-studio),
        transform 0.55s var(--ease-studio),
        visibility 0.45s ease;
    }

    .l-section.is-active {
      opacity: 1;
      visibility: visible;
      pointer-events: auto;
      transform: translateY(0);
      z-index: 10;
    }

    .section-inner {
      width: 100%;
      max-width: 1040px;
      margin: 0 auto;
    }

    /* ============================================================
       SLIDE 01: HOME (Faithful Dark Studio Editorial Hero)
       ============================================================ */
    .intro {
      display: flex;
      flex-direction: column;
      justify-content: center;
      width: 100%;
      gap: clamp(28px, 4.5vh, 48px);
    }

    .intro-banner {
      display: grid;
      grid-template-columns: minmax(0, 1.25fr) minmax(240px, 0.75fr);
      align-items: center;
      gap: clamp(24px, 4vw, 56px);
      position: relative;
    }

    .intro-copy {
      position: relative;
      z-index: 2;
    }

    .intro-eyebrow {
      display: inline-flex;
      align-items: center;
      gap: 10px;
      margin: 0 0 16px;
      font-family: var(--font-display);
      font-size: 11px;
      font-weight: 700;
      letter-spacing: 0.18em;
      text-transform: uppercase;
      color: var(--cyan);
    }

    .intro-eyebrow::before {
      content: "";
      width: 24px;
      height: 2px;
      background: var(--cobalt);
    }

    .intro-title {
      margin: 0 0 20px;
      font-family: var(--font-display);
      font-size: clamp(42px, 5.4vw, 74px);
      font-weight: 900;
      line-height: 1.02;
      letter-spacing: -0.025em;
      color: var(--text-heading);
    }

    .intro-lead {
      margin: 0 0 30px;
      max-width: 470px;
      font-size: clamp(14px, 1.15vw, 16px);
      line-height: 1.65;
      color: var(--text-secondary);
    }

    .intro-actions {
      display: flex;
      align-items: center;
      flex-wrap: wrap;
      gap: 20px;
    }

    /* Modernized Global Kinetic HIRE US Button (Zero misaligned H!) */
    .cta-primary {
      position: relative;
      display: inline-flex;
      align-items: center;
      gap: 12px;
      padding: 14px 26px;
      background: var(--cobalt);
      border: 1px solid rgba(255, 255, 255, 0.12);
      border-radius: 2px;
      font-family: var(--font-display);
      font-size: 13px;
      font-weight: 800;
      letter-spacing: 0.12em;
      text-transform: uppercase;
      text-decoration: none;
      color: #ffffff;
      cursor: pointer;
      overflow: hidden;
      transition: background-color 0.22s ease, transform 0.22s var(--ease-studio), box-shadow 0.22s ease;
    }

    .cta-primary:hover,
    .cta-primary:focus-visible {
      background: var(--cobalt-bright);
      transform: translateY(-2px);
      box-shadow: 0 12px 30px rgba(37, 93, 221, 0.36);
      outline: none;
    }

    .cta-primary svg {
      transition: transform 0.25s var(--ease-studio);
    }

    .cta-primary:hover svg {
      transform: translateX(4px);
    }

    .cta-ghost {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      background: none;
      border: none;
      padding: 10px 4px;
      font-family: var(--font-display);
      font-size: 12px;
      font-weight: 700;
      letter-spacing: 0.1em;
      text-transform: uppercase;
      color: var(--text-secondary);
      cursor: pointer;
      transition: color 0.2s ease;
    }

    .cta-ghost:hover,
    .cta-ghost:focus-visible {
      color: var(--text-heading);
      outline: none;
    }

    .cta-ghost svg {
      transition: transform 0.25s var(--ease-studio);
    }

    .cta-ghost:hover svg {
      transform: translateX(4px);
    }

    /* Sculptural b-Flame Brand Emblem on Right */
    .intro-visual {
      position: relative;
      display: grid;
      place-items: center;
      min-height: 290px;
    }

    .flame-stage {
      position: relative;
      width: clamp(230px, 26vw, 330px);
      aspect-ratio: 1;
      display: grid;
      place-items: center;
    }

    .flame-halo {
      position: absolute;
      inset: 10%;
      border-radius: 50%;
      background: radial-gradient(circle, rgba(37, 93, 221, 0.32) 0%, rgba(72, 189, 247, 0.10) 45%, transparent 72%);
      filter: blur(22px);
      pointer-events: none;
    }

    .flame-orbit {
      position: absolute;
      inset: 4%;
      border-radius: 50%;
      border: 1px dashed var(--border-subtle);
      pointer-events: none;
    }

    .flame-orbit::after {
      content: "";
      position: absolute;
      top: 14%;
      right: 12%;
      width: 7px;
      height: 7px;
      border-radius: 50%;
      background: var(--accent-soft);
      box-shadow: 0 0 12px var(--accent-soft);
    }

    .flame-orbit-inner {
      position: absolute;
      inset: 18%;
      border-radius: 50%;
      border: 1px solid rgba(37, 93, 221, 0.22);
      pointer-events: none;
    }

    .flame-mark {
      position: relative;
      z-index: 2;
      height: 76%;
      width: auto;
      filter: drop-shadow(0 20px 36px rgba(37, 93, 221, 0.24));
    }

    /* Bottom 3 Editorial Pillars (Signature Thin Rule + Sliding Cobalt Bar) */
    .intro-pillars-wrap {
      position: relative;
      border-top: 1px solid var(--border-subtle);
      padding-top: 26px;
    }

    .pillars-indicator {
      position: absolute;
      top: -2px;
      left: 0;
      width: 44px;
      height: 3px;
      background: var(--cobalt);
      box-shadow: 0 0 12px rgba(72, 189, 247, 0.45);
      transition: transform 0.38s var(--ease-studio);
    }

    .intro-pillars {
      display: grid;
      grid-template-columns: repeat(3, minmax(0, 1fr));
      gap: clamp(20px, 3vw, 44px);
    }

    .pillar-item {
      cursor: default;
      text-decoration: none;
      display: block;
      transition: opacity 0.25s ease;
    }

    .pillar-item h3 {
      margin: 0 0 10px;
      font-family: var(--font-display);
      font-size: 13px;
      font-weight: 800;
      letter-spacing: 0.08em;
      text-transform: uppercase;
      color: var(--text-primary);
      transition: color 0.25s ease;
    }

    .pillar-item p {
      margin: 0;
      font-size: 13.5px;
      line-height: 1.6;
      color: var(--text-secondary);
      transition: color 0.25s ease;
    }

    .pillar-item.is-lit h3 {
      color: var(--text-heading);
    }

    .pillar-item:not(.is-lit) {
      opacity: 0.72;
    }

    .pillar-item:hover {
      opacity: 1;
    }

    /* ============================================================
       SLIDE 02: PROJECTS (Signature 3-Circle Spotlight Carousel)
       ============================================================ */
    .projects-wrap {
      display: flex;
      flex-direction: column;
      align-items: center;
      text-align: center;
      width: 100%;
    }

    .section-kicker {
      display: inline-flex;
      align-items: center;
      gap: 10px;
      margin: 0 0 8px;
      font-family: var(--font-display);
      font-size: 11px;
      font-weight: 700;
      letter-spacing: 0.16em;
      text-transform: uppercase;
      color: var(--cyan);
    }

    .section-heading {
      margin: 0 0 clamp(22px, 3.6vh, 36px);
      font-family: var(--font-display);
      font-size: clamp(26px, 3vw, 36px);
      font-weight: 900;
      letter-spacing: -0.02em;
      color: var(--text-heading);
    }

    .carousel-stage {
      position: relative;
      width: 100%;
      display: grid;
      grid-template-columns: 52px minmax(0, 1fr) 52px;
      align-items: center;
      gap: 16px;
    }

    .carousel-arrow {
      width: 48px;
      height: 48px;
      border-radius: 50%;
      border: 1px solid var(--border-subtle);
      background: var(--bg-surface);
      color: var(--text-heading);
      display: grid;
      place-items: center;
      cursor: pointer;
      transition: background-color 0.22s ease, border-color 0.22s ease, color 0.22s ease, transform 0.22s var(--ease-studio);
      z-index: 4;
    }

    .carousel-arrow:hover,
    .carousel-arrow:focus-visible {
      background: var(--cobalt);
      border-color: var(--cobalt);
      color: #ffffff;
      transform: scale(1.06);
      outline: none;
    }

    .carousel-triad {
      display: grid;
      grid-template-columns: minmax(150px, 210px) minmax(320px, 460px) minmax(150px, 210px);
      justify-content: center;
      align-items: center;
      gap: clamp(16px, 2.8vw, 36px);
      min-height: 295px;
    }

    .carousel-triad.is-single {
      grid-template-columns: minmax(300px, 500px);
    }

    .proj-slot {
      display: flex;
      flex-direction: column;
      align-items: center;
      width: 100%;
      background: none;
      border: none;
      padding: 0;
      cursor: pointer;
      transition: opacity 0.35s var(--ease-studio), transform 0.35s var(--ease-studio);
    }

    .proj-slot-side {
      opacity: 0.48;
    }

    .proj-slot-side:hover {
      opacity: 0.9;
      transform: translateY(-4px);
    }

    .proj-card {
      position: relative;
      width: 100%;
      aspect-ratio: 16 / 10;
      border-radius: 8px;
      overflow: hidden;
      background: var(--bg-surface);
      border: 1px solid var(--border-subtle);
      transition: border-color 0.3s ease, box-shadow 0.3s ease, transform 0.35s var(--ease-studio);
    }

    .proj-slot-side .proj-card {
      border-radius: 6px;
      filter: grayscale(40%) contrast(1.03);
    }

    .proj-slot-side:hover .proj-card {
      filter: grayscale(0%);
      border-color: rgba(37, 93, 221, 0.55);
    }

    .proj-slot-center {
      cursor: default;
    }

    .proj-slot-center .proj-card {
      border: 2px solid rgba(37, 93, 221, 0.45);
      box-shadow: var(--card-shadow);
    }

    .proj-card img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      object-position: center top;
      transition: transform 0.55s var(--ease-studio);
    }

    .proj-slot-center:hover .proj-card img {
      transform: scale(1.035);
    }

    .proj-side-name {
      margin-top: 12px;
      font-family: var(--font-display);
      font-size: 11px;
      font-weight: 700;
      letter-spacing: 0.06em;
      text-transform: uppercase;
      color: var(--text-secondary);
      max-width: 100%;
      white-space: nowrap;
      overflow: hidden;
      text-overflow: ellipsis;
    }

    .proj-center-meta {
      margin-top: 22px;
      max-width: 560px;
      display: flex;
      flex-direction: column;
      align-items: center;
      gap: 8px;
    }

    .proj-badge {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      padding: 4px 12px;
      border-radius: 2px;
      background: rgba(37, 93, 221, 0.12);
      border: 1px solid rgba(37, 93, 221, 0.32);
      font-family: var(--font-display);
      font-size: 10.5px;
      font-weight: 700;
      letter-spacing: 0.12em;
      text-transform: uppercase;
      color: var(--cyan);
    }

    .proj-title {
      margin: 4px 0 0;
      font-family: var(--font-display);
      font-size: clamp(19px, 2vw, 24px);
      font-weight: 800;
      letter-spacing: -0.01em;
      color: var(--text-heading);
    }

    .proj-desc {
      margin: 0;
      font-size: 14.5px;
      line-height: 1.6;
      color: var(--text-secondary);
      min-height: 46px;
    }

    .proj-action-row {
      margin-top: 6px;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 16px;
      min-height: 32px;
    }

    .proj-cta-link {
      background: none;
      border: none;
      padding: 4px 0;
      font-family: var(--font-display);
      font-size: 12px;
      font-weight: 700;
      letter-spacing: 0.1em;
      text-transform: uppercase;
      text-decoration: none;
      color: var(--cyan);
      display: inline-flex;
      align-items: center;
      gap: 8px;
      cursor: pointer;
      transition: color 0.2s ease;
    }

    .proj-cta-link:hover {
      color: var(--text-heading);
    }

    .proj-ext-link {
      padding: 5px 12px;
      border: 1px solid var(--border-strong);
      border-radius: 2px;
      font-family: var(--font-display);
      font-size: 11px;
      font-weight: 700;
      letter-spacing: 0.08em;
      text-transform: uppercase;
      text-decoration: none;
      color: var(--text-secondary);
      display: inline-flex;
      align-items: center;
      gap: 6px;
      transition: border-color 0.2s ease, color 0.2s ease, background-color 0.2s ease;
    }

    .proj-ext-link:hover {
      border-color: var(--cobalt);
      color: var(--text-heading);
      background: rgba(37, 93, 221, 0.08);
    }

    .proj-ext-link[hidden] {
      display: none;
    }

    .carousel-dots {
      margin-top: 18px;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 8px;
    }

    .carousel-dot {
      width: 24px;
      height: 3px;
      border: none;
      padding: 0;
      background: var(--border-strong);
      cursor: pointer;
      transition: width 0.25s var(--ease-studio), background-color 0.25s ease;
    }

    .carousel-dot.is-active {
      width: 44px;
      background: var(--cobalt);
    }

    /* ============================================================
       SLIDE 03: PRODUK (LembarSuara — Dedicated Editorial Showcase)
       ============================================================ */
    .product-grid {
      display: grid;
      grid-template-columns: minmax(0, 1.05fr) minmax(0, 0.95fr);
      gap: clamp(28px, 4.5vw, 60px);
      align-items: center;
      width: 100%;
    }

    .product-brand {
      height: 36px;
      width: auto;
      margin-bottom: 18px;
    }

    .product-title {
      margin: 0 0 16px;
      font-family: var(--font-display);
      font-size: clamp(30px, 3.6vw, 48px);
      font-weight: 900;
      line-height: 1.06;
      letter-spacing: -0.025em;
      color: var(--text-heading);
    }

    .product-lead {
      margin: 0 0 24px;
      font-size: 14.5px;
      line-height: 1.68;
      color: var(--text-secondary);
      max-width: 500px;
    }

    .product-specs {
      display: grid;
      grid-template-columns: repeat(3, minmax(0, 1fr));
      gap: 16px;
      padding: 18px 0;
      margin-bottom: 26px;
      border-top: 1px solid var(--border-subtle);
      border-bottom: 1px solid var(--border-subtle);
    }

    .product-spec h3 {
      margin: 0 0 5px;
      font-family: var(--font-display);
      font-size: 11.5px;
      font-weight: 800;
      letter-spacing: 0.08em;
      text-transform: uppercase;
      color: var(--text-heading);
    }

    .product-spec p {
      margin: 0;
      font-size: 12.5px;
      line-height: 1.5;
      color: var(--text-secondary);
    }

    .product-visual {
      position: relative;
    }

    .product-glow {
      position: absolute;
      inset: -10%;
      background:
        radial-gradient(circle at 60% 45%, rgba(45, 212, 191, 0.14), transparent 55%),
        radial-gradient(circle at 30% 65%, rgba(37, 93, 221, 0.18), transparent 62%);
      filter: blur(26px);
      pointer-events: none;
    }

    .product-frame {
      position: relative;
      z-index: 2;
      background: var(--frame-bg);
      border: 1px solid var(--border-subtle);
      border-radius: 4px;
      overflow: hidden;
      box-shadow: var(--card-shadow);
    }

    .product-frame-bar {
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 10px 14px;
      background: var(--frame-bar);
      border-bottom: 1px solid var(--border-subtle);
    }

    .frame-dots {
      display: inline-flex;
      gap: 6px;
    }

    .frame-dots i {
      display: block;
      width: 8px;
      height: 8px;
      border-radius: 50%;
      background: var(--border-strong);
    }

    .frame-url {
      font-family: var(--font-display);
      font-size: 10.5px;
      font-weight: 700;
      letter-spacing: 0.08em;
      color: var(--text-secondary);
    }

    .product-shot {
      width: 100%;
      aspect-ratio: 16 / 10;
      object-fit: cover;
      object-position: center top;
      display: block;
      background: var(--frame-bg);
    }

    .product-frame-foot {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 12px;
      padding: 12px 16px;
      background: var(--frame-foot);
      border-top: 1px solid var(--border-subtle);
      font-size: 12px;
      color: var(--text-secondary);
    }

    .product-frame-foot strong {
      font-family: var(--font-display);
      font-size: 11.5px;
      font-weight: 800;
      letter-spacing: 0.04em;
      color: var(--teal-accent);
    }

    /* ============================================================
       SLIDE 04: ABOUT (Asymmetric Headline + 3 Interactive Cards)
       ============================================================ */
    .about-grid {
      display: flex;
      flex-direction: column;
      gap: clamp(24px, 3.8vh, 38px);
      width: 100%;
    }

    .about-top {
      display: grid;
      grid-template-columns: minmax(0, 1.15fr) minmax(240px, 0.85fr);
      gap: clamp(24px, 4vw, 52px);
      align-items: end;
    }

    .about-headline {
      margin: 0 0 18px;
      font-family: var(--font-display);
      font-size: clamp(34px, 4.4vw, 58px);
      font-weight: 900;
      line-height: 1.04;
      letter-spacing: -0.025em;
      color: var(--text-heading);
    }

    .about-headline .accent-dot {
      color: var(--cobalt);
    }

    .about-story-panel {
      position: relative;
      padding: 20px 22px;
      border-left: 2px solid var(--cobalt);
      background: var(--story-bg);
    }

    .about-story-kicker {
      font-family: var(--font-display);
      font-size: 11px;
      font-weight: 800;
      letter-spacing: 0.14em;
      text-transform: uppercase;
      color: var(--cyan);
      margin: 0 0 8px;
    }

    .about-story-text {
      margin: 0 0 14px;
      font-size: 14.5px;
      line-height: 1.68;
      color: var(--text-secondary);
      min-height: 74px;
    }

    .about-meta-row {
      display: flex;
      flex-wrap: wrap;
      gap: 20px;
      padding-top: 12px;
      border-top: 1px solid var(--border-subtle);
      font-size: 12px;
      color: var(--text-muted);
    }

    .about-meta-row strong {
      color: var(--text-primary);
      font-family: var(--font-display);
      font-weight: 800;
      margin-right: 4px;
    }

    /* 3 Signature Dark Framed Cards (Fixing original dead #0 links) */
    .about-cards {
      display: grid;
      grid-template-columns: repeat(3, minmax(0, 1fr));
      gap: clamp(14px, 2.2vw, 24px);
    }

    .about-card {
      position: relative;
      height: 112px;
      border: 2px solid var(--border-strong);
      background-color: #0e1118;
      padding: 0;
      cursor: pointer;
      text-align: left;
      overflow: visible;
      transition: border-color 0.25s ease, transform 0.25s var(--ease-studio), box-shadow 0.25s ease;
    }

    .about-card-bg {
      position: absolute;
      inset: 0;
      overflow: hidden;
      pointer-events: none;
    }

    .about-card-bg img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      object-position: center;
      opacity: 0.30;
      filter: grayscale(65%) contrast(1.12);
      transition: opacity 0.3s ease, transform 0.45s var(--ease-studio), filter 0.3s ease;
    }

    .about-card::before {
      content: "";
      position: absolute;
      inset: 0;
      z-index: 1;
      background: linear-gradient(135deg, rgba(10, 12, 18, 0.78) 0%, rgba(12, 16, 28, 0.48) 100%);
      transition: background 0.25s ease;
    }

    .about-card:hover,
    .about-card:focus-visible {
      border-color: rgba(72, 189, 247, 0.7);
      transform: translateY(-3px);
      outline: none;
    }

    .about-card:hover .about-card-bg img,
    .about-card.is-active .about-card-bg img {
      opacity: 0.48;
      filter: grayscale(20%) contrast(1.06);
      transform: scale(1.04);
    }

    .about-card.is-active {
      border-color: var(--cobalt);
      box-shadow: 0 12px 30px rgba(37, 93, 221, 0.28);
    }

    .about-card.is-active::before {
      background: linear-gradient(135deg, rgba(13, 22, 46, 0.74) 0%, rgba(37, 93, 221, 0.24) 100%);
    }

    .about-card-num {
      position: absolute;
      top: 12px;
      right: 14px;
      font-family: var(--font-display);
      font-size: 11px;
      font-weight: 800;
      letter-spacing: 0.12em;
      color: rgba(255, 255, 255, 0.55);
      z-index: 2;
    }

    .about-card.is-active .about-card-num {
      color: var(--cyan);
    }

    .about-card-label {
      position: absolute;
      left: 16px;
      bottom: -11px;
      z-index: 3;
      padding: 3px 10px 3px 0;
      background: var(--bg-canvas);
      font-family: var(--font-display);
      font-size: 13px;
      font-weight: 800;
      letter-spacing: 0.1em;
      text-transform: uppercase;
      color: var(--text-primary);
      transition: color 0.22s ease;
    }

    .about-card.is-active .about-card-label {
      color: var(--cyan);
    }

    /* ============================================================
       SLIDE 04: CONTACT (Full-Bleed Dark Banjarbaru Map + Floating Card)
       ============================================================ */
    .l-section-contact {
      padding: 0;
    }

    .contact-stage {
      position: relative;
      width: 100%;
      height: 100%;
      display: flex;
      align-items: center;
      justify-content: flex-end;
      padding: calc(var(--header-h) + 20px) clamp(24px, 7vw, 120px) 44px 160px;
      overflow: hidden;
    }

    .contact-map-bg {
      position: absolute;
      inset: 0;
      z-index: 1;
      background: var(--map-bg);
      overflow: hidden;
    }

    .contact-map-svg {
      width: 100%;
      height: 100%;
      object-fit: cover;
      opacity: 0.94;
    }

    .contact-map-vignette {
      position: absolute;
      inset: 0;
      background: var(--map-vignette);
      pointer-events: none;
    }

    /* Animated Map Location Marker */
    .map-pin {
      position: absolute;
      left: 38%;
      top: 50%;
      transform: translate(-50%, -50%);
      z-index: 3;
      display: flex;
      flex-direction: column;
      align-items: center;
      pointer-events: none;
    }

    .map-pin-pulse {
      position: absolute;
      width: 54px;
      height: 54px;
      border-radius: 50%;
      background: rgba(37, 93, 221, 0.28);
      border: 1px solid rgba(72, 189, 247, 0.5);
      animation: pinPulse 2.4s ease-out infinite;
    }

    .map-pin-dot {
      position: relative;
      width: 16px;
      height: 16px;
      border-radius: 50%;
      background: var(--cobalt);
      border: 3px solid #ffffff;
      box-shadow: 0 0 22px rgba(72, 189, 247, 0.85);
    }

    .map-pin-tag {
      margin-top: 14px;
      padding: 6px 12px;
      background: var(--pin-tag-bg);
      border: 1px solid rgba(37, 93, 221, 0.38);
      border-radius: 2px;
      font-family: var(--font-display);
      font-size: 11px;
      font-weight: 700;
      letter-spacing: 0.08em;
      text-transform: uppercase;
      color: var(--pin-tag-color);
      white-space: nowrap;
      box-shadow: 0 10px 24px rgba(15, 23, 42, 0.24);
    }

    @keyframes pinPulse {
      0% { transform: scale(0.45); opacity: 0.9; }
      100% { transform: scale(1.75); opacity: 0; }
    }

    /* Signature Floating Contact Card */
    .contact-card {
      position: relative;
      z-index: 5;
      width: 100%;
      max-width: 370px;
      padding: 34px 32px 30px;
      background: var(--bg-card);
      border: 1px solid var(--border-subtle);
      border-top: 3px solid var(--cobalt);
      box-shadow: var(--card-shadow);
      text-align: center;
    }

    .contact-card-kicker {
      margin: 0 0 10px;
      font-family: var(--font-display);
      font-size: 10.5px;
      font-weight: 800;
      letter-spacing: 0.16em;
      text-transform: uppercase;
      color: var(--cyan);
    }

    .contact-address {
      margin: 0 0 18px;
      font-size: 14.5px;
      line-height: 1.65;
      color: var(--text-primary);
    }

    .contact-lines {
      display: flex;
      flex-direction: column;
      gap: 8px;
      margin-bottom: 24px;
      padding-bottom: 20px;
      border-bottom: 1px solid var(--border-subtle);
    }

    .contact-link {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 8px;
      font-size: 14px;
      font-weight: 600;
      color: var(--text-secondary);
      text-decoration: none;
      transition: color 0.2s ease;
    }

    .contact-link:hover {
      color: var(--text-heading);
    }

    .contact-note {
      font-size: 11px;
      color: var(--text-muted);
    }

    .contact-actions {
      display: flex;
      flex-direction: column;
      gap: 10px;
    }

    .contact-btn {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 8px;
      width: 100%;
      padding: 12px 16px;
      border-radius: 2px;
      border: 1px solid var(--border-strong);
      background: transparent;
      font-family: var(--font-display);
      font-size: 11.5px;
      font-weight: 800;
      letter-spacing: 0.1em;
      text-transform: uppercase;
      text-decoration: none;
      color: var(--text-heading);
      cursor: pointer;
      transition: background-color 0.22s ease, border-color 0.22s ease, color 0.22s ease, transform 0.2s ease;
    }

    .contact-btn:hover {
      border-color: var(--cobalt);
      background: rgba(37, 93, 221, 0.10);
    }

    .contact-btn.is-primary {
      background: var(--cobalt);
      border-color: var(--cobalt);
      color: #ffffff;
    }

    .contact-btn.is-primary:hover {
      background: var(--cobalt-bright);
      border-color: var(--cobalt-bright);
      color: #ffffff;
    }

    /* ============================================================
       SLIDE 05: HIRE US (Signature Minimalist Service Chips + Line Form)
       ============================================================ */
    .hire-wrap {
      width: 100%;
      max-width: 720px;
      margin: 0 auto;
      text-align: center;
    }

    .hire-sub {
      margin: -18px 0 28px;
      font-size: 14.5px;
      color: var(--text-secondary);
    }

    .hire-services {
      display: flex;
      flex-wrap: wrap;
      justify-content: center;
      gap: 12px;
      margin: 0 auto 30px;
      max-width: 680px;
    }

    .service-chip {
      position: relative;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 8px;
      min-width: 162px;
      padding: 12px 18px;
      border: 1.5px solid var(--border-chip);
      border-radius: 2px;
      background: var(--bg-surface);
      font-family: var(--font-display);
      font-size: 12px;
      font-weight: 700;
      letter-spacing: 0.06em;
      color: var(--text-primary);
      cursor: pointer;
      user-select: none;
      transition:
        background-color 0.22s ease,
        border-color 0.22s ease,
        color 0.22s ease,
        transform 0.2s var(--ease-studio),
        box-shadow 0.22s ease;
    }

    .service-chip input[type="checkbox"] {
      position: absolute;
      opacity: 0;
      width: 1px;
      height: 1px;
      margin: 0;
      padding: 0;
      border: 0;
      pointer-events: none;
    }

    .service-chip .chip-check {
      width: 14px;
      height: 14px;
      display: inline-grid;
      place-items: center;
      opacity: 0;
      margin-left: -14px;
      transform: scale(0.5);
      transition: opacity 0.2s ease, margin-left 0.22s var(--ease-studio), transform 0.22s var(--ease-studio);
    }

    .service-chip:hover {
      border-color: var(--cobalt);
      transform: translateY(-1px);
    }

    .service-chip.is-selected {
      background: var(--cobalt);
      border-color: var(--cobalt);
      color: #ffffff;
      box-shadow: 0 10px 24px rgba(37, 93, 221, 0.30);
    }

    .service-chip.is-selected .chip-check {
      opacity: 1;
      margin-left: 0;
      transform: scale(1);
    }

    .service-chip:focus-within {
      outline: 2px solid var(--cyan);
      outline-offset: 2px;
    }

    /* Minimalist Bottom-Border Inputs (Classic Global Form) */
    .hire-fields {
      display: grid;
      grid-template-columns: repeat(2, minmax(0, 1fr));
      gap: 24px 32px;
      margin-bottom: 28px;
      text-align: left;
    }

    .line-field {
      position: relative;
    }

    .line-field.is-full {
      grid-column: 1 / -1;
    }

    .line-field label {
      display: block;
      font-family: var(--font-display);
      font-size: 10.5px;
      font-weight: 700;
      letter-spacing: 0.14em;
      text-transform: uppercase;
      color: var(--text-muted);
      margin-bottom: 6px;
      transition: color 0.2s ease;
    }

    .line-field input {
      width: 100%;
      padding: 8px 0 10px;
      background: transparent;
      border: none;
      border-bottom: 1.5px solid var(--border-input);
      font-size: 16px;
      font-weight: 500;
      color: var(--text-heading);
      border-radius: 0;
      transition: border-color 0.25s ease;
    }

    .line-field input::placeholder {
      color: var(--text-muted);
      opacity: 0.72;
    }

    .line-field input:focus {
      outline: none;
      border-bottom-color: var(--cobalt);
    }

    .line-field:focus-within label {
      color: var(--cyan);
    }

    .hire-submit-row {
      display: flex;
      flex-direction: column;
      align-items: center;
      gap: 12px;
    }

    .hire-submit-btn {
      width: 100%;
      max-width: 340px;
      padding: 15px 28px;
      background: var(--cobalt);
      border: none;
      border-radius: 2px;
      font-family: var(--font-display);
      font-size: 13px;
      font-weight: 800;
      letter-spacing: 0.14em;
      text-transform: uppercase;
      text-decoration: none;
      color: #ffffff;
      cursor: pointer;
      transition: background-color 0.22s ease, transform 0.2s var(--ease-studio), box-shadow 0.22s ease;
    }

    .hire-submit-btn:hover {
      background: var(--cobalt-bright);
      transform: translateY(-2px);
      box-shadow: 0 12px 30px rgba(37, 93, 221, 0.38);
    }

    .hire-feedback {
      min-height: 22px;
      font-size: 13px;
      color: var(--text-secondary);
      display: flex;
      flex-wrap: wrap;
      align-items: center;
      justify-content: center;
      gap: 10px;
    }

    .hire-feedback.is-error {
      color: var(--err-color);
    }

    .hire-feedback.is-success {
      color: var(--ok-color);
    }

    .hire-copy-btn {
      background: var(--bg-surface);
      border: 1px solid var(--border-strong);
      border-radius: 2px;
      padding: 6px 12px;
      font-size: 12px;
      font-weight: 600;
      color: var(--text-heading);
      text-decoration: none;
      cursor: pointer;
      transition: background-color 0.2s ease, border-color 0.2s ease, color 0.2s ease;
    }

    .hire-copy-btn:hover {
      background: var(--cobalt);
      border-color: var(--cobalt);
      color: #ffffff;
    }

    .hire-copy-btn.is-wa {
      background: #0d9488;
      border-color: #0d9488;
      color: #ffffff;
    }

    .hire-copy-btn.is-wa:hover {
      background: #0f766e;
      border-color: #0f766e;
      color: #ffffff;
    }

    /* ============================================================
       MOBILE BOTTOM PAGER (Shown on <= 960px when left rail hides)
       ============================================================ */
    .mobile-rail {
      display: none;
    }

    /* ============================================================
       RESPONSIVE BREAKPOINTS
       ============================================================ */
    @media (max-width: 1080px) {
      .l-section {
        padding: calc(var(--header-h) + 12px) 0 32px 110px;
      }

      .carousel-triad {
        grid-template-columns: 140px minmax(260px, 380px) 140px;
        gap: 18px;
        min-height: 245px;
      }
    }

    @media (max-width: 900px) {
      .l-side-nav,
      .slide-hint {
        display: none;
      }

      .l-section {
        padding: calc(var(--header-h) + 10px) 0 74px 0;
        align-items: flex-start;
        overflow-y: auto;
        -webkit-overflow-scrolling: touch;
      }

      .l-section-contact {
        padding: 0;
      }

      .section-inner {
        padding-top: 8px;
        padding-bottom: 24px;
      }

      .intro-banner {
        grid-template-columns: 1fr;
        gap: 20px;
      }

      .intro-visual {
        order: -1;
        min-height: 150px;
        justify-items: start;
      }

      .flame-stage {
        width: 144px;
      }

      .intro-title {
        font-size: clamp(34px, 9.4vw, 48px);
      }

      .intro-pillars {
        grid-template-columns: 1fr;
        gap: 18px;
      }

      .pillars-indicator {
        display: none;
      }

      .carousel-stage {
        grid-template-columns: 40px minmax(0, 1fr) 40px;
        gap: 8px;
      }

      .carousel-arrow {
        width: 40px;
        height: 40px;
      }

      .carousel-triad {
        grid-template-columns: 1fr;
        min-height: 0;
      }

      .proj-slot-side {
        display: none;
      }

      .proj-slot-center .proj-card {
        max-width: 420px;
      }

      .about-top {
        grid-template-columns: 1fr;
        gap: 18px;
      }

      .product-grid {
        grid-template-columns: 1fr;
        gap: 22px;
      }

      .product-brand {
        height: 28px;
      }

      .product-title {
        font-size: clamp(26px, 7.6vw, 36px);
      }

      .product-specs {
        grid-template-columns: 1fr;
        gap: 12px;
      }

      .product-frame-foot {
        flex-direction: column;
        align-items: flex-start;
        gap: 4px;
      }

      .about-headline {
        font-size: clamp(30px, 8.2vw, 42px);
      }

      .about-cards {
        grid-template-columns: 1fr;
        gap: 20px;
      }

      .about-card {
        height: 86px;
      }

      .contact-stage {
        padding: calc(var(--header-h) + 16px) 20px 84px 20px;
        justify-content: center;
        align-items: flex-end;
      }

      .map-pin {
        left: 50%;
        top: 24%;
      }

      .contact-card {
        max-width: 100%;
        padding: 24px 20px;
      }

      .hire-services {
        gap: 8px;
      }

      .service-chip {
        min-width: calc(50% - 6px);
        padding: 11px 10px;
        font-size: 11.5px;
      }

      .hire-fields {
        grid-template-columns: 1fr;
        gap: 18px;
      }

      .header-cta {
        display: none;
      }

      /* Sleek mobile bottom slide rail */
      .mobile-rail {
        position: absolute;
        left: 0;
        right: 0;
        bottom: 0;
        height: 58px;
        z-index: 30;
        display: grid;
        grid-template-columns: repeat(6, 1fr);
        background: var(--bg-mobile-rail);
        backdrop-filter: blur(10px);
        border-top: 1px solid var(--border-subtle);
      }

      .mobile-rail button {
        background: none;
        border: none;
        padding: 6px 2px;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 3px;
        font-family: var(--font-display);
        font-size: 9px;
        font-weight: 700;
        letter-spacing: 0.02em;
        color: var(--text-muted);
        cursor: pointer;
        position: relative;
      }

      .mobile-rail button span.m-num {
        font-size: 10px;
        opacity: 0.7;
      }

      .mobile-rail button.is-active {
        color: var(--text-heading);
      }

      .theme-toggle-text {
        display: none;
      }

      .theme-toggle {
        width: 38px;
        padding: 0;
        justify-content: center;
      }

      .mobile-rail button.is-active span.m-num {
        color: var(--cyan);
        opacity: 1;
      }

      .mobile-rail button.is-active::before {
        content: "";
        position: absolute;
        top: 0;
        left: 22%;
        right: 22%;
        height: 2px;
        background: var(--cobalt);
      }

      /* Mobile 3D menu transform */
      .perspective.is-nav-open .container {
        transform: translateX(-56%) translateZ(-260px) rotateY(22deg) scale(0.84);
      }

      .outer-nav {
        right: 24px;
      }

      .outer-nav button {
        font-size: 26px;
      }
    }

    @media (max-width: 360px) {
      .header-logo img {
        height: 28px;
      }

      .service-chip {
        min-width: 100%;
      }
    }

    @media (prefers-reduced-motion: reduce) {
      *, *::before, *::after {
        animation-duration: 0.01ms !important;
        transition-duration: 0.01ms !important;
      }
    }
  </style>
</head>
<body>
  <div class="perspective" id="perspective">
    <!-- Main 3D-Tiltable Viewport Container -->
    <div class="container" id="viewportContainer">
      <div class="outer-nav-return" id="outerNavReturn" aria-hidden="true"></div>

      <div class="l-wrapper">
        <!-- Fixed Minimal Header -->
        <header class="header">
          <button type="button" class="header-logo" data-goto="0" aria-label="Teknobara — Kembali ke Beranda">
            <img id="headerBrandLogo" src="assets/teknobara-horizontal-light.svg" data-dark="assets/teknobara-horizontal-dark.svg" data-light="assets/teknobara-horizontal-light.svg" alt="Teknobara">
          </button>

          <button type="button" class="header-cta" id="headerHireCta" data-goto="5">
            Hire Us
          </button>

          <div class="header-right">
            <button
              type="button"
              class="theme-toggle"
              id="themeToggleBtn"
              aria-label="Ganti ke mode gelap"
              aria-pressed="true"
            >
              <svg class="icon-sun" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <circle cx="12" cy="12" r="4"/>
                <path d="M12 2v2M12 20v2M4.93 4.93l1.41 1.41M17.66 17.66l1.41 1.41M2 12h2M20 12h2M6.34 17.66l-1.41 1.41M19.07 4.93l-1.41 1.41"/>
              </svg>
              <svg class="icon-moon" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/>
              </svg>
              <span class="theme-toggle-text" id="themeToggleLabel">Dark</span>
            </button>

            <button
              type="button"
              class="header-nav-toggle"
              id="navToggleBtn"
              aria-label="Buka navigasi 3D"
              aria-expanded="false"
              aria-controls="outerNav"
            >
              <span></span>
              <span></span>
              <span></span>
            </button>
          </div>
        </header>

        <!-- Left Vertical Numbered Rail (01 - 06) -->
        <nav class="l-side-nav" aria-label="Navigasi Slide">
          <ul class="side-nav" id="sideNav">
            <li class="is-active"><button type="button" data-goto="0"><span class="rail-num">01</span><span class="rail-label">Home</span></button></li>
            <li><button type="button" data-goto="1"><span class="rail-num">02</span><span class="rail-label">Projects</span></button></li>
            <li><button type="button" data-goto="2"><span class="rail-num">03</span><span class="rail-label">Produk</span></button></li>
            <li><button type="button" data-goto="3"><span class="rail-num">04</span><span class="rail-label">About</span></button></li>
            <li><button type="button" data-goto="4"><span class="rail-num">05</span><span class="rail-label">Contact</span></button></li>
            <li><button type="button" data-goto="5"><span class="rail-num">06</span><span class="rail-label">Hire Us</span></button></li>
          </ul>
        </nav>

        <!-- Subtle Scroll / Keyboard Cue -->
        <div class="slide-hint" aria-hidden="true">
          <span class="slide-hint-keys"><kbd>↑</kbd><kbd>↓</kbd></span>
          <span>Scroll / Navigasi</span>
        </div>

        <!-- 5 Full-Viewport Slides -->
        <main class="l-main-content" id="mainSlides">
          <!-- ==================== SLIDE 01: HOME ==================== -->
          <section class="l-section is-active" data-slide="0" aria-label="Home">
            <div class="section-inner">
              <div class="intro">
                <div class="intro-banner">
                  <div class="intro-copy">
                    <p class="intro-eyebrow">Banjarbaru · Kalimantan Selatan</p>
                    <h1 class="intro-title">Upgrade<br>Teknologi<br>Bersama Kami</h1>
                    <p class="intro-lead">
                      Konsultan IT, pengembangan aplikasi instansi &amp; bisnis, infrastruktur server, serta pengembang platform buku digital LembarSuara.
                    </p>
                    <div class="intro-actions">
                      <button type="button" class="cta-primary" data-goto="5">
                        <span>Hire Us</span>
                        <svg width="18" height="14" viewBox="0 0 18 14" fill="none" aria-hidden="true">
                          <path d="M1 7H16.5M16.5 7L10.8 1.3M16.5 7L10.8 12.7" stroke="currentColor" stroke-width="2" stroke-linecap="square"/>
                        </svg>
                      </button>
                      <button type="button" class="cta-ghost" data-goto="2">
                        <span>Produk LembarSuara</span>
                        <svg width="16" height="12" viewBox="0 0 16 12" fill="none" aria-hidden="true">
                          <path d="M1 6H14.5M14.5 6L9.5 1M14.5 6L9.5 11" stroke="currentColor" stroke-width="1.6" stroke-linecap="square"/>
                        </svg>
                      </button>
                    </div>
                  </div>

                  <div class="intro-visual" aria-hidden="true">
                    <div class="flame-stage">
                      <div class="flame-halo"></div>
                      <div class="flame-orbit"></div>
                      <div class="flame-orbit-inner"></div>
                      <img src="assets/teknobara-icon-light.svg" data-dark="assets/teknobara-icon-dark.svg" data-light="assets/teknobara-icon-light.svg" alt="" class="flame-mark">
                    </div>
                  </div>
                </div>

                <div class="intro-pillars-wrap" id="pillarsWrap">
                  <div class="pillars-indicator" id="pillarsIndicator"></div>
                  <div class="intro-pillars">
                    <div class="pillar-item is-lit" data-pillar="0" tabindex="0">
                      <h3>Upgrade Level</h3>
                      <p>Langkah berikutnya bersama kami untuk meningkatkan transformasi teknologi di sekitar Anda.</p>
                    </div>
                    <div class="pillar-item" data-pillar="1" tabindex="0">
                      <h3>IT Consult &amp; Support</h3>
                      <p>Tenaga profesional, akademisi, dan praktisi berdedikasi tinggi pada bidang teknologi informasi.</p>
                    </div>
                    <div class="pillar-item" data-pillar="2" tabindex="0">
                      <h3>Dipercaya Klien</h3>
                      <p>Kepercayaan jangka panjang bersama instansi pemerintahan, BUMD, perguruan tinggi, dan penerbit.</p>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </section>

          <!-- ==================== SLIDE 02: PROJECTS ==================== -->
          <section class="l-section" data-slide="1" aria-label="Selected Projects">
            <div class="section-inner">
              <div class="projects-wrap">
                <p class="section-kicker" id="projCounter">01 / 04 · Portofolio Klien</p>
                <h2 class="section-heading">Selected Projects</h2>

                <div class="carousel-stage" id="carouselStage">
                  <button type="button" class="carousel-arrow" id="projPrev" aria-label="Proyek sebelumnya">
                    <svg width="18" height="14" viewBox="0 0 18 14" fill="none" aria-hidden="true">
                      <path d="M17 7H1.5M1.5 7L7.2 1.3M1.5 7L7.2 12.7" stroke="currentColor" stroke-width="2" stroke-linecap="square"/>
                    </svg>
                  </button>

                  <div class="carousel-triad" id="carouselTriad">
                    <button type="button" class="proj-slot proj-slot-side" id="projLeftBtn" aria-label="Pilih proyek sebelumnya">
                      <div class="proj-card">
                        <img id="projLeftImg" src="<?= $esc($prevProject['img']) ?>" alt="<?= $esc($prevProject['title']) ?>" loading="lazy">
                      </div>
                      <span class="proj-side-name" id="projLeftName"><?= $esc($prevProject['title']) ?></span>
                    </button>

                    <div class="proj-slot proj-slot-center">
                      <div class="proj-card">
                        <img id="projCenterImg" src="<?= $esc($firstProject['img']) ?>" alt="<?= $esc($firstProject['title']) ?>">
                      </div>
                    </div>

                    <button type="button" class="proj-slot proj-slot-side" id="projRightBtn" aria-label="Pilih proyek berikutnya">
                      <div class="proj-card">
                        <img id="projRightImg" src="<?= $esc($nextProject['img']) ?>" alt="<?= $esc($nextProject['title']) ?>" loading="lazy">
                      </div>
                      <span class="proj-side-name" id="projRightName"><?= $esc($nextProject['title']) ?></span>
                    </button>
                  </div>

                  <button type="button" class="carousel-arrow" id="projNext" aria-label="Proyek berikutnya">
                    <svg width="18" height="14" viewBox="0 0 18 14" fill="none" aria-hidden="true">
                      <path d="M1 7H16.5M16.5 7L10.8 1.3M16.5 7L10.8 12.7" stroke="currentColor" stroke-width="2" stroke-linecap="square"/>
                    </svg>
                  </button>
                </div>

                <div class="proj-center-meta">
                  <span class="proj-badge" id="projBadge"><?= $esc($firstProject['badge']) ?></span>
                  <h3 class="proj-title" id="projTitle"><?= $esc($firstProject['title']) ?></h3>
                  <p class="proj-desc" id="projDesc"><?= $esc($firstProject['desc']) ?></p>
                  <div class="proj-action-row" id="projActionRow">
                    <button type="button" class="proj-cta-link" id="projCtaBtn">
                      <span><?= $esc($firstProject['cta']) ?></span>
                      <svg width="14" height="12" viewBox="0 0 16 12" fill="none" aria-hidden="true">
                        <path d="M1 6H14.5M14.5 6L9.5 1M14.5 6L9.5 11" stroke="currentColor" stroke-width="1.8" stroke-linecap="square"/>
                      </svg>
                    </button>
                    <a
                      href="#"
                      target="_blank"
                      rel="noopener noreferrer"
                      class="proj-ext-link"
                      id="projExtLink"
                      hidden
                    >
                      <span>Lihat Website</span>
                      <svg width="11" height="11" viewBox="0 0 12 12" fill="none" aria-hidden="true">
                        <path d="M3 9L9 3M9 3H4.2M9 3V7.8" stroke="currentColor" stroke-width="1.6" stroke-linecap="square"/>
                      </svg>
                    </a>
                  </div>
                </div>

                <div class="carousel-dots" id="carouselDots" role="tablist" aria-label="Daftar proyek"></div>
              </div>
            </div>
          </section>

          <!-- ==================== SLIDE 03: PRODUK (LEMBARSUARA) ==================== -->
          <section class="l-section" data-slide="2" aria-label="Produk LembarSuara">
            <div class="section-inner">
              <div class="product-grid">
                <div>
                  <p class="intro-eyebrow">Produk In-House Teknobara</p>
                  <img src="assets/lembarsuara-logo-light.svg" data-dark="assets/lembarsuara-logo-dark.svg" data-light="assets/lembarsuara-logo-light.svg" alt="LembarSuara" class="product-brand">
                  <h2 class="product-title">Buku Digital Flipbook &amp; Audio Otomatis.</h2>
                  <p class="product-lead">
                    Platform siap pakai untuk penerbit dan perpustakaan Indonesia — ubah naskah PDF menjadi flipbook interaktif dengan narasi suara (TTS) sinkron per halaman tanpa produksi studio manual.
                  </p>

                  <div class="product-specs">
                    <div class="product-spec">
                      <h3>Flipbook 3D</h3>
                      <p>Pengalaman baca dua halaman responsif di desktop maupun ponsel.</p>
                    </div>
                    <div class="product-spec">
                      <h3>Audio TTS</h3>
                      <p>Narasi suara otomatis tersinkronisasi dengan highlight teks aktif.</p>
                    </div>
                    <div class="product-spec">
                      <h3>Portal Penerbit</h3>
                      <p>Unggah buku, kelola akses pembaca, &amp; pantau performa mandiri.</p>
                    </div>
                  </div>

                  <div class="intro-actions">
                    <a
                      href="https://lembarsuara.teknobara.co.id"
                      target="_blank"
                      rel="noopener noreferrer"
                      class="cta-primary"
                    >
                      <span>Buka LembarSuara</span>
                      <svg width="18" height="14" viewBox="0 0 18 14" fill="none" aria-hidden="true">
                        <path d="M1 7H16.5M16.5 7L10.8 1.3M16.5 7L10.8 12.7" stroke="currentColor" stroke-width="2" stroke-linecap="square"/>
                      </svg>
                    </a>
                    <button type="button" class="cta-ghost" id="productDemoBtn">
                      <span>Jadwalkan Demo</span>
                      <svg width="16" height="12" viewBox="0 0 16 12" fill="none" aria-hidden="true">
                        <path d="M1 6H14.5M14.5 6L9.5 1M14.5 6L9.5 11" stroke="currentColor" stroke-width="1.6" stroke-linecap="square"/>
                      </svg>
                    </button>
                  </div>
                </div>

                <div class="product-visual">
                  <div class="product-glow" aria-hidden="true"></div>
                  <div class="product-frame">
                    <div class="product-frame-bar">
                      <span class="frame-dots" aria-hidden="true"><i></i><i></i><i></i></span>
                      <span class="frame-url">lembarsuara.teknobara.co.id</span>
                    </div>
                    <img src="assets/lembarsuara-preview.png" alt="Pratinjau antarmuka pembaca LembarSuara" class="product-shot">
                    <div class="product-frame-foot">
                      <strong>Mulai Rp595.000 / buku</strong>
                      <span>Coba 1 Buku · Seri 5 Buku · Penerbit Mandiri</span>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </section>

          <!-- ==================== SLIDE 04: ABOUT ==================== -->
          <section class="l-section" data-slide="3" aria-label="About Teknobara">
            <div class="section-inner">
              <div class="about-grid">
                <div class="about-top">
                  <div>
                    <p class="intro-eyebrow">Tentang Teknobara</p>
                    <h2 class="about-headline">Kami<br>mempercayai<br>tenaga ahli<br>kami<span class="accent-dot">.</span></h2>
                    <button type="button" class="cta-ghost" data-goto="5">
                      <span>Diskusikan Proyek Anda</span>
                      <svg width="16" height="12" viewBox="0 0 16 12" fill="none" aria-hidden="true">
                        <path d="M1 6H14.5M14.5 6L9.5 1M14.5 6L9.5 11" stroke="currentColor" stroke-width="1.6" stroke-linecap="square"/>
                      </svg>
                    </button>
                  </div>

                  <div class="about-story-panel" id="aboutStoryPanel" aria-live="polite">
                    <p class="about-story-kicker" id="aboutStoryKicker">01 · Tim Profesional &amp; Akademisi</p>
                    <p class="about-story-text" id="aboutStoryText">
                      Teknobara digerakkan oleh kolaborasi praktisi teknologi informasi dan akademisi yang berpengalaman membangun sistem pemerintahan, aplikasi layanan publik, hingga infrastruktur server berstandar produksi.
                    </p>
                    <div class="about-meta-row">
                      <span><strong>6+</strong> Bidang Layanan IT</span>
                      <span><strong>Kalsel</strong> Basis Operasional</span>
                      <span><strong>In-House</strong> Produk LembarSuara</span>
                    </div>
                  </div>
                </div>

                <div class="about-cards" role="tablist" aria-label="Sorotan profil Teknobara">
                  <button
                    type="button"
                    class="about-card is-active"
                    data-about="0"
                    role="tab"
                    aria-selected="true"
                  >
                    <span class="about-card-bg" aria-hidden="true"><img src="assets/projects/diskominfo.jpg" alt=""></span>
                    <span class="about-card-num">01</span>
                    <span class="about-card-label">Tim Ahli</span>
                  </button>

                  <button
                    type="button"
                    class="about-card"
                    data-about="1"
                    role="tab"
                    aria-selected="false"
                  >
                    <span class="about-card-bg" aria-hidden="true"><img src="assets/projects/singkron.jpg" alt=""></span>
                    <span class="about-card-num">02</span>
                    <span class="about-card-label">Filosofi</span>
                  </button>

                  <button
                    type="button"
                    class="about-card"
                    data-about="2"
                    role="tab"
                    aria-selected="false"
                  >
                    <span class="about-card-bg" aria-hidden="true"><img src="assets/lembarsuara-preview.png" alt=""></span>
                    <span class="about-card-num">03</span>
                    <span class="about-card-label">Rekam Jejak</span>
                  </button>
                </div>
              </div>
            </div>
          </section>

          <!-- ==================== SLIDE 05: CONTACT ==================== -->
          <section class="l-section l-section-contact" data-slide="4" aria-label="Contact Teknobara">
            <div class="contact-stage">
              <!-- Full-Bleed Crisp Dark Architectural Map of Banjarbaru -->
              <div class="contact-map-bg" aria-hidden="true">
                <svg class="contact-map-svg" viewBox="0 0 1440 900" preserveAspectRatio="xMidYMid slice" xmlns="http://www.w3.org/2000/svg">
                  <defs>
                    <pattern id="mapGrid" width="72" height="72" patternUnits="userSpaceOnUse">
                      <path d="M 72 0 L 0 0 0 72" fill="none" stroke="var(--map-grid)" stroke-width="1"/>
                    </pattern>
                  </defs>
                  <rect width="1440" height="900" fill="var(--map-bg)"/>
                  <rect width="1440" height="900" fill="url(#mapGrid)"/>

                  <!-- Secondary neighborhood blocks -->
                  <g fill="var(--map-block)" stroke="var(--map-block-stroke)" stroke-width="1">
                    <polygon points="160,130 390,105 420,270 185,295"/>
                    <polygon points="445,100 710,120 695,280 450,260"/>
                    <polygon points="210,335 430,315 470,515 245,545"/>
                    <polygon points="475,320 740,335 720,565 495,535"/>
                    <polygon points="775,150 1080,125 1045,355 755,325"/>
                    <polygon points="765,375 1030,395 1005,650 740,610"/>
                    <polygon points="240,590 505,575 535,790 275,815"/>
                    <polygon points="545,595 790,635 765,830 560,800"/>
                  </g>

                  <!-- Minor roads -->
                  <g fill="none" stroke="var(--map-road)" stroke-width="2.2" stroke-linecap="round">
                    <path d="M 40 245 L 1380 185"/>
                    <path d="M 110 470 L 1320 435"/>
                    <path d="M 180 680 L 1220 715"/>
                    <path d="M 320 40 L 415 870"/>
                    <path d="M 655 30 L 605 875"/>
                    <path d="M 940 50 L 890 865"/>
                    <path d="M 1180 40 L 1125 870"/>
                  </g>

                  <!-- Primary Arterials (Jl. A. Yani, Jl. Panglima Batur, Jl. Cahaya II) -->
                  <g fill="none" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M -40 315 C 240 285, 520 275, 860 310 C 1110 335, 1290 310, 1500 265" stroke="var(--map-arterial)" stroke-width="11"/>
                    <path d="M -40 315 C 240 285, 520 275, 860 310 C 1110 335, 1290 310, 1500 265" stroke="var(--map-arterial-dash)" stroke-width="2" stroke-dasharray="10 10"/>

                    <path d="M 485 -20 C 510 210, 540 420, 560 620 C 572 745, 595 830, 625 940" stroke="var(--map-arterial)" stroke-width="8"/>

                    <!-- Highlighted Jl. Cahaya II corridor -->
                    <path d="M 390 482 L 548 450 L 715 478" stroke="#255ddd" stroke-width="4" opacity="0.78"/>
                  </g>

                  <!-- Subtle Map Labels -->
                  <g fill="var(--map-label)" font-family="Montserrat, sans-serif" font-size="11" font-weight="700" letter-spacing="2.2">
                    <text x="235" y="274" transform="rotate(-4 235 274)">JL. A. YANI KM 34</text>
                    <text x="645" y="286" transform="rotate(4 645 286)">BANJARBARU</text>
                    <text x="412" y="514" fill="var(--map-label-accent)">GUNTUNG PAIKAT · JL. CAHAYA II</text>
                    <text x="260" y="654">LAPANGAN MURDJANI</text>
                  </g>
                </svg>
                <div class="contact-map-vignette"></div>
              </div>

              <!-- Pulsing Pin at Teknobara Location -->
              <div class="map-pin" aria-hidden="true">
                <div class="map-pin-pulse"></div>
                <div class="map-pin-dot"></div>
                <div class="map-pin-tag">Teknobara · Banjarbaru</div>
              </div>

              <!-- Signature Floating Matte-Black Contact Card -->
              <div class="contact-card">
                <p class="contact-card-kicker">Kantor &amp; Kontak</p>
                <p class="contact-address">
                  Jl. Cahaya II, Guntung Paikat,<br>
                  Banjarbaru, Kalimantan Selatan
                </p>

                <div class="contact-lines">
                  <a href="mailto:teknobara.corp@gmail.com" class="contact-link">
                    teknobara.corp@gmail.com
                  </a>
                  <a
                    href="https://wa.me/6282211334545?text=Halo%20Teknobara%2C%20saya%20ingin%20konsultasi%20layanan%20IT%20%2F%20LembarSuara."
                    target="_blank"
                    rel="noopener noreferrer"
                    class="contact-link"
                    style="flex-direction: column; gap: 2px;"
                  >
                    <span class="contact-note">Narahubung Teknobara (WhatsApp)</span>
                    <span>+62 822-1133-4545</span>
                  </a>
                </div>

                <div class="contact-actions">
                  <a
                    href="https://wa.me/6282211334545?text=Halo%20Teknobara%2C%20saya%20ingin%20konsultasi%20layanan%20IT%20%2F%20LembarSuara."
                    target="_blank"
                    rel="noopener noreferrer"
                    class="contact-btn is-primary"
                  >
                    Chat WhatsApp Sekarang
                  </a>
                  <a
                    href="https://maps.google.com/?q=-3.448297,114.836049"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="contact-btn"
                  >
                    Buka di Google Maps
                  </a>
                  <button type="button" class="contact-btn" id="contactLembarSuaraBtn">
                    Lihat Produk LembarSuara
                  </button>
                </div>
              </div>
            </div>
          </section>

          <!-- ==================== SLIDE 06: HIRE US ==================== -->
          <section class="l-section" data-slide="5" aria-label="Hire Us">
            <div class="section-inner">
              <div class="hire-wrap">
                <p class="section-kicker">Mulai Kolaborasi</p>
                <h2 class="section-heading">Apa yang ingin kami bangun?</h2>
                <p class="hire-sub">Pilih satu atau lebih layanan, lalu tinggalkan nama dan kontak Anda.</p>

                <form id="hireForm" novalidate>
                  <div class="hire-services" role="group" aria-label="Pilih layanan Teknobara">
                    <label class="service-chip">
                      <input type="checkbox" name="service" value="Application">
                      <span class="chip-check" aria-hidden="true">
                        <svg width="13" height="10" viewBox="0 0 13 10" fill="none"><path d="M1 5L4.8 8.6L12 1.4" stroke="currentColor" stroke-width="2" stroke-linecap="square"/></svg>
                      </span>
                      <span>Application</span>
                    </label>

                    <label class="service-chip">
                      <input type="checkbox" name="service" value="Web Design">
                      <span class="chip-check" aria-hidden="true">
                        <svg width="13" height="10" viewBox="0 0 13 10" fill="none"><path d="M1 5L4.8 8.6L12 1.4" stroke="currentColor" stroke-width="2" stroke-linecap="square"/></svg>
                      </span>
                      <span>Web Design</span>
                    </label>

                    <label class="service-chip">
                      <input type="checkbox" name="service" value="Server &amp; Hosting">
                      <span class="chip-check" aria-hidden="true">
                        <svg width="13" height="10" viewBox="0 0 13 10" fill="none"><path d="M1 5L4.8 8.6L12 1.4" stroke="currentColor" stroke-width="2" stroke-linecap="square"/></svg>
                      </span>
                      <span>Server &amp; Hosting</span>
                    </label>

                    <label class="service-chip">
                      <input type="checkbox" name="service" value="Networking">
                      <span class="chip-check" aria-hidden="true">
                        <svg width="13" height="10" viewBox="0 0 13 10" fill="none"><path d="M1 5L4.8 8.6L12 1.4" stroke="currentColor" stroke-width="2" stroke-linecap="square"/></svg>
                      </span>
                      <span>Networking</span>
                    </label>

                    <label class="service-chip">
                      <input type="checkbox" name="service" value="Graphic Design">
                      <span class="chip-check" aria-hidden="true">
                        <svg width="13" height="10" viewBox="0 0 13 10" fill="none"><path d="M1 5L4.8 8.6L12 1.4" stroke="currentColor" stroke-width="2" stroke-linecap="square"/></svg>
                      </span>
                      <span>Graphic Design</span>
                    </label>

                    <label class="service-chip">
                      <input type="checkbox" name="service" value="Outsourcing">
                      <span class="chip-check" aria-hidden="true">
                        <svg width="13" height="10" viewBox="0 0 13 10" fill="none"><path d="M1 5L4.8 8.6L12 1.4" stroke="currentColor" stroke-width="2" stroke-linecap="square"/></svg>
                      </span>
                      <span>Outsourcing</span>
                    </label>

                    <label class="service-chip" id="chipLembarSuara">
                      <input type="checkbox" name="service" value="Demo LembarSuara">
                      <span class="chip-check" aria-hidden="true">
                        <svg width="13" height="10" viewBox="0 0 13 10" fill="none"><path d="M1 5L4.8 8.6L12 1.4" stroke="currentColor" stroke-width="2" stroke-linecap="square"/></svg>
                      </span>
                      <span>Demo LembarSuara</span>
                    </label>
                  </div>

                  <div class="hire-fields">
                    <div class="line-field">
                      <label for="hireName">Nama Lengkap</label>
                      <input id="hireName" name="name" type="text" placeholder="cth. Budi Santoso" autocomplete="name" required>
                    </div>

                    <div class="line-field">
                      <label for="hireContact">Email atau WhatsApp</label>
                      <input id="hireContact" name="contact" type="text" placeholder="cth. budi@instansi.go.id / 0812..." autocomplete="email" required>
                    </div>

                    <div class="line-field is-full">
                      <label for="hireNote">Ringkasan Kebutuhan (Opsional)</label>
                      <input id="hireNote" name="note" type="text" placeholder="Ceritakan singkat proyek atau target jadwal">
                    </div>
                  </div>

                  <div class="hire-submit-row">
                    <button type="submit" class="hire-submit-btn">Kirim Permintaan</button>
                    <div class="hire-feedback" id="hireFeedback" role="status" aria-live="polite"></div>
                  </div>
                </form>
              </div>
            </div>
          </section>
        </main>
      </div>

      <!-- Mobile Bottom 6-Slide Bar -->
      <nav class="mobile-rail" id="mobileRail" aria-label="Navigasi Slide Mobile">
        <button type="button" class="is-active" data-goto="0"><span class="m-num">01</span><span>Home</span></button>
        <button type="button" data-goto="1"><span class="m-num">02</span><span>Projects</span></button>
        <button type="button" data-goto="2"><span class="m-num">03</span><span>Produk</span></button>
        <button type="button" data-goto="3"><span class="m-num">04</span><span>About</span></button>
        <button type="button" data-goto="4"><span class="m-num">05</span><span>Contact</span></button>
        <button type="button" data-goto="5"><span class="m-num">06</span><span>Hire Us</span></button>
      </nav>
    </div>

    <!-- Outer 3D Perspective Menu -->
    <button type="button" class="outer-nav-close" id="outerNavClose" aria-label="Tutup navigasi">
      <svg width="16" height="16" viewBox="0 0 16 16" fill="none" aria-hidden="true">
        <path d="M2 2L14 14M14 2L2 14" stroke="currentColor" stroke-width="2" stroke-linecap="square"/>
      </svg>
    </button>

    <ul class="outer-nav" id="outerNav" aria-label="Menu Utama 3D">
      <li class="is-active"><button type="button" data-goto="0"><span class="outer-idx">01</span><span>Home</span></button></li>
      <li><button type="button" data-goto="1"><span class="outer-idx">02</span><span>Projects</span></button></li>
      <li><button type="button" data-goto="2"><span class="outer-idx">03</span><span>Produk</span></button></li>
      <li><button type="button" data-goto="3"><span class="outer-idx">04</span><span>About</span></button></li>
      <li><button type="button" data-goto="4"><span class="outer-idx">05</span><span>Contact</span></button></li>
      <li><button type="button" data-goto="5"><span class="outer-idx">06</span><span>Hire Us</span></button></li>
    </ul>
  </div>

  <script>
    (function () {
      const perspective = document.getElementById('perspective');
      const navToggleBtn = document.getElementById('navToggleBtn');
      const themeToggleBtn = document.getElementById('themeToggleBtn');
      const themeToggleLabel = document.getElementById('themeToggleLabel');
      const outerNavReturn = document.getElementById('outerNavReturn');
      const outerNavClose = document.getElementById('outerNavClose');
      const headerHireCta = document.getElementById('headerHireCta');

      /* ============================================================
         LIGHT / DARK THEME SWITCHER (Persisted + Auto Logo Swap)
         ============================================================ */
      const THEME_KEY = 'teknobara-theme-v2';
      const themeImgs = Array.from(document.querySelectorAll('img[data-dark][data-light]'));

      function applyTheme(theme) {
        const isLight = theme === 'light';
        document.documentElement.setAttribute('data-theme', isLight ? 'light' : 'dark');
        themeToggleBtn.setAttribute('aria-pressed', String(isLight));
        themeToggleBtn.setAttribute('aria-label', isLight ? 'Ganti ke mode gelap' : 'Ganti ke mode terang');
        if (themeToggleLabel) {
          themeToggleLabel.textContent = isLight ? 'Dark' : 'Light';
        }
        themeImgs.forEach((img) => {
          const targetSrc = isLight ? img.getAttribute('data-light') : img.getAttribute('data-dark');
          if (targetSrc && img.getAttribute('src') !== targetSrc) {
            img.setAttribute('src', targetSrc);
          }
        });
        try {
          localStorage.setItem(THEME_KEY, isLight ? 'light' : 'dark');
        } catch (err) {
          // Ignore storage restrictions on local file:// contexts
        }
      }

      let initialTheme = 'light';
      try {
        const saved = localStorage.getItem(THEME_KEY);
        if (saved === 'light' || saved === 'dark') {
          initialTheme = saved;
        }
      } catch (err) {
        initialTheme = 'light';
      }
      applyTheme(initialTheme);

      themeToggleBtn.addEventListener('click', () => {
        const nextTheme = document.documentElement.getAttribute('data-theme') === 'light' ? 'dark' : 'light';
        applyTheme(nextTheme);
      });

      const sections = Array.from(document.querySelectorAll('.l-section'));
      const sideItems = Array.from(document.querySelectorAll('#sideNav li'));
      const outerItems = Array.from(document.querySelectorAll('#outerNav li'));
      const mobileButtons = Array.from(document.querySelectorAll('#mobileRail button'));

      let currentSlide = 0;
      let wheelLocked = false;
      const totalSlides = sections.length;

      function setNavOpen(open) {
        perspective.classList.toggle('is-nav-open', open);
        navToggleBtn.setAttribute('aria-expanded', String(open));
      }

      function goToSlide(index) {
        const next = ((index % totalSlides) + totalSlides) % totalSlides;
        currentSlide = next;

        sections.forEach((sec, i) => {
          sec.classList.toggle('is-active', i === next);
          if (i === next) {
            sec.scrollTop = 0;
          }
        });

        sideItems.forEach((li, i) => li.classList.toggle('is-active', i === next));
        outerItems.forEach((li, i) => li.classList.toggle('is-active', i === next));
        mobileButtons.forEach((btn, i) => btn.classList.toggle('is-active', i === next));

        // Show top-center HIRE US CTA only on middle slides (02, 03, 04), matching original Global flow
        headerHireCta.classList.toggle('is-visible', next > 0 && next < totalSlides - 1);

        if (perspective.classList.contains('is-nav-open')) {
          setNavOpen(false);
        }
      }

      // Bind all [data-goto] controls
      document.querySelectorAll('[data-goto]').forEach((el) => {
        el.addEventListener('click', (e) => {
          e.preventDefault();
          const idx = Number(el.getAttribute('data-goto'));
          if (!Number.isNaN(idx)) {
            goToSlide(idx);
          }
        });
      });

      // 3D Outer Menu toggles
      navToggleBtn.addEventListener('click', () => {
        setNavOpen(!perspective.classList.contains('is-nav-open'));
      });
      outerNavReturn.addEventListener('click', () => setNavOpen(false));
      outerNavClose.addEventListener('click', () => setNavOpen(false));

      // Keyboard navigation (ArrowUp / ArrowDown / Escape)
      document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && perspective.classList.contains('is-nav-open')) {
          setNavOpen(false);
          return;
        }
        const tag = document.activeElement && document.activeElement.tagName;
        if (tag === 'INPUT' || tag === 'TEXTAREA') return;

        if (e.key === 'ArrowDown' || e.key === 'PageDown') {
          e.preventDefault();
          goToSlide(currentSlide + 1);
        } else if (e.key === 'ArrowUp' || e.key === 'PageUp') {
          e.preventDefault();
          goToSlide(currentSlide - 1);
        } else if (currentSlide === 1 && e.key === 'ArrowRight') {
          e.preventDefault();
          stepProject(1);
        } else if (currentSlide === 1 && e.key === 'ArrowLeft') {
          e.preventDefault();
          stepProject(-1);
        }
      });

      // Mouse wheel slide switch on desktop (respects internal scroll on small screens)
      window.addEventListener('wheel', (e) => {
        if (perspective.classList.contains('is-nav-open') || wheelLocked) return;
        if (window.innerWidth <= 900) return;
        if (Math.abs(e.deltaY) < 28) return;

        wheelLocked = true;
        if (e.deltaY > 0) {
          goToSlide(currentSlide + 1);
        } else {
          goToSlide(currentSlide - 1);
        }
        setTimeout(() => { wheelLocked = false; }, 650);
      }, { passive: true });

      /* ============================================================
         SLIDE 01: Sliding Cobalt Bar Above Bottom 3 Pillars
         ============================================================ */
      const pillars = Array.from(document.querySelectorAll('.pillar-item'));
      const pillarsIndicator = document.getElementById('pillarsIndicator');

      function highlightPillar(idx) {
        pillars.forEach((p, i) => p.classList.toggle('is-lit', i === idx));
        const target = pillars[idx];
        if (target && pillarsIndicator) {
          pillarsIndicator.style.transform = `translateX(${target.offsetLeft}px)`;
        }
      }

      pillars.forEach((p, i) => {
        p.addEventListener('mouseenter', () => highlightPillar(i));
        p.addEventListener('focus', () => highlightPillar(i));
      });
      window.addEventListener('resize', () => {
        const activeIdx = pillars.findIndex((p) => p.classList.contains('is-lit'));
        highlightPillar(activeIdx >= 0 ? activeIdx : 0);
      });

      /* ============================================================
         SLIDE 02: Dynamic Rectangular Project Carousel (data/projects.json)
         ============================================================ */
      const projects = <?= $projectsJson ?>;

      let projIndex = 0;
      const carouselStage = document.getElementById('carouselStage');
      const carouselTriad = document.getElementById('carouselTriad');
      const projPrevBtn = document.getElementById('projPrev');
      const projNextBtn = document.getElementById('projNext');
      const projLeftBtn = document.getElementById('projLeftBtn');
      const projRightBtn = document.getElementById('projRightBtn');
      const projCounter = document.getElementById('projCounter');
      const projLeftImg = document.getElementById('projLeftImg');
      const projLeftName = document.getElementById('projLeftName');
      const projCenterImg = document.getElementById('projCenterImg');
      const projRightImg = document.getElementById('projRightImg');
      const projRightName = document.getElementById('projRightName');
      const projBadge = document.getElementById('projBadge');
      const projTitle = document.getElementById('projTitle');
      const projDesc = document.getElementById('projDesc');
      const projCtaBtn = document.getElementById('projCtaBtn');
      const projExtLink = document.getElementById('projExtLink');
      const carouselDots = document.getElementById('carouselDots');

      function pad2(n) {
        return String(n).padStart(2, '0');
      }

      function renderCarouselDots() {
        carouselDots.innerHTML = '';
        if (projects.length <= 1) {
          carouselDots.hidden = true;
          return;
        }
        carouselDots.hidden = false;
        projects.forEach((item, i) => {
          const btn = document.createElement('button');
          btn.type = 'button';
          btn.className = 'carousel-dot' + (i === projIndex ? ' is-active' : '');
          btn.setAttribute('aria-label', `Tampilkan proyek ${item.title}`);
          btn.addEventListener('click', () => {
            projIndex = i;
            renderProject();
          });
          carouselDots.appendChild(btn);
        });
      }

      function renderProject() {
        const len = projects.length;
        if (len === 0) return;

        const isSingle = len === 1;
        carouselTriad.classList.toggle('is-single', isSingle);
        projPrevBtn.style.visibility = isSingle ? 'hidden' : 'visible';
        projNextBtn.style.visibility = isSingle ? 'hidden' : 'visible';
        projLeftBtn.hidden = isSingle;
        projRightBtn.hidden = isSingle;

        const left = projects[(projIndex - 1 + len) % len];
        const center = projects[projIndex];
        const right = projects[(projIndex + 1) % len];

        projCounter.textContent = `${pad2(projIndex + 1)} / ${pad2(len)} · ${center.isProduct ? 'Produk In-House' : 'Portofolio Klien'}`;
        projLeftImg.src = left.img;
        projLeftImg.alt = left.title;
        projLeftName.textContent = left.title;

        projCenterImg.src = center.img;
        projCenterImg.alt = center.title;

        projRightImg.src = right.img;
        projRightImg.alt = right.title;
        projRightName.textContent = right.title;

        projBadge.textContent = center.badge || 'Portofolio Klien';
        projBadge.classList.toggle('is-product', Boolean(center.isProduct));
        projTitle.textContent = center.title;
        projDesc.textContent = center.desc || '';
        projCtaBtn.querySelector('span').textContent = center.cta || 'Konsultasi Proyek Serupa';

        const url = typeof center.url === 'string' ? center.url.trim() : '';
        if (url && /^https?:\/\//i.test(url)) {
          projExtLink.href = url;
          projExtLink.hidden = false;
        } else {
          projExtLink.removeAttribute('href');
          projExtLink.hidden = true;
        }

        Array.from(carouselDots.children).forEach((dot, i) => {
          dot.classList.toggle('is-active', i === projIndex);
        });
      }

      function stepProject(delta) {
        if (projects.length <= 1) return;
        projIndex = (projIndex + delta + projects.length) % projects.length;
        renderProject();
      }

      projPrevBtn.addEventListener('click', () => stepProject(-1));
      projNextBtn.addEventListener('click', () => stepProject(1));
      projLeftBtn.addEventListener('click', () => stepProject(-1));
      projRightBtn.addEventListener('click', () => stepProject(1));

      // Touch swipe support on mobile for project carousel
      let touchStartX = null;
      carouselStage.addEventListener('touchstart', (e) => {
        if (e.touches.length === 1) touchStartX = e.touches[0].clientX;
      }, { passive: true });
      carouselStage.addEventListener('touchend', (e) => {
        if (touchStartX === null || e.changedTouches.length === 0) return;
        const dx = e.changedTouches[0].clientX - touchStartX;
        touchStartX = null;
        if (Math.abs(dx) > 42) {
          stepProject(dx < 0 ? 1 : -1);
        }
      }, { passive: true });

      projCtaBtn.addEventListener('click', () => {
        const svc = (projects[projIndex] && projects[projIndex].service) || 'Application';
        preselectService(svc);
        goToSlide(5);
      });

      document.getElementById('productDemoBtn').addEventListener('click', () => {
        preselectService('Demo LembarSuara');
        goToSlide(5);
      });

      document.getElementById('contactLembarSuaraBtn').addEventListener('click', () => {
        goToSlide(2);
      });

      renderCarouselDots();
      renderProject();

      /* ============================================================
         SLIDE 03: Interactive About Cards (Replacing Dead #0 Links)
         ============================================================ */
      const aboutStories = [
        {
          kicker: '01 · Tim Profesional & Akademisi',
          text: 'Teknobara digerakkan oleh kolaborasi praktisi teknologi informasi dan akademisi yang berpengalaman membangun sistem pemerintahan, aplikasi layanan publik, hingga infrastruktur server berstandar produksi.'
        },
        {
          kicker: '02 · Filosofi Kerja',
          text: 'Kami percaya teknologi terbaik adalah sistem yang stabil di infrastruktur, mudah dioperasikan tim harian Anda, dan dirancang agar siap berkembang tanpa perlu membangun ulang dari nol.'
        },
        {
          kicker: '03 · Rekam Jejak & Inovasi',
          text: 'Berawal dari proyek-proyek strategis di Kalimantan Selatan seperti DISKOMINFO Banjarbaru, PDAM Intan Banjar, dan LLDIKTI XI, kini Teknobara juga melahirkan produk SaaS mandiri: LembarSuara.'
        }
      ];

      const aboutCards = Array.from(document.querySelectorAll('.about-card'));
      const aboutStoryKicker = document.getElementById('aboutStoryKicker');
      const aboutStoryText = document.getElementById('aboutStoryText');

      aboutCards.forEach((card, i) => {
        card.addEventListener('click', () => {
          aboutCards.forEach((c, idx) => {
            const active = idx === i;
            c.classList.toggle('is-active', active);
            c.setAttribute('aria-selected', String(active));
          });
          aboutStoryKicker.textContent = aboutStories[i].kicker;
          aboutStoryText.textContent = aboutStories[i].text;
        });
      });

      /* ============================================================
         SLIDE 05: Service Pill Selection & Hire Us Form Submission
         ============================================================ */
      const serviceChips = Array.from(document.querySelectorAll('.service-chip'));

      function syncChipStyles() {
        serviceChips.forEach((chip) => {
          const cb = chip.querySelector('input[type="checkbox"]');
          chip.classList.toggle('is-selected', Boolean(cb && cb.checked));
        });
      }

      function preselectService(serviceName) {
        serviceChips.forEach((chip) => {
          const cb = chip.querySelector('input[type="checkbox"]');
          if (cb && cb.value === serviceName) {
            cb.checked = true;
          }
        });
        syncChipStyles();
      }

      serviceChips.forEach((chip) => {
        const cb = chip.querySelector('input[type="checkbox"]');
        if (cb) {
          cb.addEventListener('change', syncChipStyles);
        }
      });

      const hireForm = document.getElementById('hireForm');
      const hireFeedback = document.getElementById('hireFeedback');

      hireForm.addEventListener('submit', (e) => {
        e.preventDefault();
        const selected = serviceChips
          .map((c) => c.querySelector('input'))
          .filter((cb) => cb && cb.checked)
          .map((cb) => cb.value);

        const name = document.getElementById('hireName').value.trim();
        const contact = document.getElementById('hireContact').value.trim();
        const note = document.getElementById('hireNote').value.trim();

        hireFeedback.className = 'hire-feedback';
        hireFeedback.innerHTML = '';

        if (selected.length === 0) {
          hireFeedback.classList.add('is-error');
          hireFeedback.textContent = 'Pilih minimal satu layanan terlebih dahulu.';
          return;
        }
        if (!name || !contact) {
          hireFeedback.classList.add('is-error');
          hireFeedback.textContent = 'Mohon lengkapi nama dan email / WhatsApp Anda.';
          return;
        }

        const summary = [
          `Halo Tim Teknobara,`,
          ``,
          `Nama: ${name}`,
          `Kontak: ${contact}`,
          `Layanan: ${selected.join(', ')}`,
          note ? `Catatan: ${note}` : ''
        ].filter(Boolean).join('\n');

        const waHref = `https://wa.me/6282211334545?text=${encodeURIComponent(summary)}`;
        const mailtoHref = `mailto:teknobara.corp@gmail.com?subject=${encodeURIComponent('Permintaan Layanan: ' + selected.join(', '))}&body=${encodeURIComponent(summary)}`;

        hireFeedback.classList.add('is-success');
        hireFeedback.innerHTML = `<span>Siap dikirim (${selected.join(', ')}).</span>`;

        const waLink = document.createElement('a');
        waLink.href = waHref;
        waLink.target = '_blank';
        waLink.rel = 'noopener noreferrer';
        waLink.className = 'hire-copy-btn is-wa';
        waLink.textContent = 'Kirim via WhatsApp';

        const mailLink = document.createElement('a');
        mailLink.href = mailtoHref;
        mailLink.className = 'hire-copy-btn';
        mailLink.textContent = 'Buka Draft Email';

        const copyBtn = document.createElement('button');
        copyBtn.type = 'button';
        copyBtn.className = 'hire-copy-btn';
        copyBtn.textContent = 'Salin Ringkasan';
        copyBtn.addEventListener('click', () => {
          if (navigator.clipboard) {
            navigator.clipboard.writeText(summary).then(() => {
              copyBtn.textContent = 'Tersalin!';
            }).catch(() => {
              copyBtn.textContent = 'Gagal menyalin';
            });
          }
        });

        hireFeedback.appendChild(waLink);
        hireFeedback.appendChild(mailLink);
        hireFeedback.appendChild(copyBtn);
      });
    })();
  </script>
</body>
</html>
