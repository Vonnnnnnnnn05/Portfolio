<!doctype html>
<html lang="en" class="scroll-smooth">

<head>
  <meta charset="UTF-8">
  <meta name="chat-endpoint" content="{{ route('chat', [], false) }}">
  <meta name="github-activity-endpoint" content="/github-activity">
  <meta name="service-worker-url" content="{{ asset('sw.js') }}">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description"
    content="Von Esson A. Vergara | Full-Stack Software Developer & Cloud/Linux Systems Specialist building PHP, Laravel, and JavaScript web applications on AWS EC2, Microsoft Azure, Ubuntu, Nginx, and Docker.">
  <link rel="canonical" href="{{ url('/') }}">
  <meta property="og:type" content="website">
  <meta property="og:url" content="{{ url('/') }}">
  <meta property="og:title" content="Von Esson Vergara | Full-Stack Developer & Cloud/DevOps Specialist">
  <meta property="og:description"
    content="Full-Stack Web Development, Backend Engineering, and Cloud Application Deployment (PHP, Laravel, CodeIgniter 4, JavaScript, MySQL, AWS EC2, Azure, Nginx, Docker).">
  <meta property="og:image" content="{{ asset('image.png') }}">
  <meta name="twitter:card" content="summary_large_image">
  <meta name="theme-color" content="#ffffff">
  <script>try { const t = localStorage.getItem('portfolio-theme'); document.documentElement.dataset.theme = t === 'dark' ? 'dark' : 'light' } catch (e) { }</script>
  <link rel="manifest" href="{{ asset('manifest.json?v=3') }}">
  <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg?v=5') }}">
  <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('images/favicon-32x32.png?v=3') }}">
  <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('images/favicon-16x16.png?v=3') }}">
  <link rel="icon" type="image/png" sizes="192x192" href="{{ asset('images/vt-logo-badge.png?v=3') }}">
  <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('images/vt-logo-badge.png?v=3') }}">
  <link rel="shortcut icon" href="{{ asset('favicon.ico?v=3') }}">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = {
      darkMode: ['selector', '[data-theme="dark"]'],
      corePlugins: {
        preflight: false,
      },
      theme: {
        extend: {
          fontFamily: {
            sans: ['Inter', 'Arial', 'sans-serif'],
          },
        },
      },
    };
  </script>
  <link rel="stylesheet" href="{{ asset('styles.css') }}">
  <link rel="stylesheet" href="{{ asset('enhancements.css?v=36') }}">
  <style>
    *,
    ::before,
    ::after {
      border-width: 0;
      border-style: solid;
    }

    @keyframes stack-marquee-rtl {
      0% {
        transform: translateX(0);
      }

      100% {
        transform: translateX(-50%);
      }
    }

    .stack-marquee-track {
      display: flex;
      width: max-content;
      animation: stack-marquee-rtl 55s linear infinite;
      will-change: transform;
    }

    .stack-marquee:hover .stack-marquee-track {
      animation-play-state: paused;
    }

    /* Smooth, unhurried editorial reveal & staggered card transitions */
    .reveal {
      opacity: 0;
      transform: translateY(22px);
      transition: opacity 1050ms cubic-bezier(0.16, 1, 0.3, 1), transform 1050ms cubic-bezier(0.16, 1, 0.3, 1);
    }

    .reveal.visible {
      opacity: 1;
      transform: translateY(0);
    }

    .reveal-item {
      opacity: 0;
      transform: translateY(22px);
      transition: opacity 1100ms cubic-bezier(0.16, 1, 0.3, 1), transform 1100ms cubic-bezier(0.16, 1, 0.3, 1), border-color 450ms ease, box-shadow 450ms ease !important;
      transition-delay: var(--reveal-delay, 0ms);
    }

    .reveal-item.is-visible {
      opacity: 1;
      transform: translateY(0);
    }

    .reveal-item.is-visible:hover {
      transition-delay: 0ms !important;
      transition-duration: 500ms !important;
    }

    .site-nav a {
      transition: color 300ms ease, border-color 380ms ease;
    }

    /* Smooth crossfade for Featured Projects carousel */
    .project-slide {
      grid-column: 1 / 1;
      grid-row: 1 / 1;
      opacity: 0;
      visibility: hidden;
      pointer-events: none;
      transform: translateY(6px);
      transition: opacity 850ms cubic-bezier(0.22, 1, 0.36, 1), transform 850ms cubic-bezier(0.22, 1, 0.36, 1), visibility 850ms;
      z-index: 1;
    }

    .project-slide.is-active {
      opacity: 1;
      visibility: visible;
      pointer-events: auto;
      transform: translateY(0);
      z-index: 2;
    }

    @media (prefers-reduced-motion: reduce) {
      .stack-marquee-track {
        animation: none;
        flex-wrap: wrap;
        width: 100%;
        gap: 0.75rem;
      }

      .reveal,
      .reveal-item {
        opacity: 1 !important;
        transform: none !important;
        transition: none !important;
      }

      body.splash-active #main-content,
      body.splash-active .site-header,
      #main-content,
      .site-header {
        opacity: 1 !important;
        transform: none !important;
        filter: none !important;
        transition: none !important;
      }
    }

    #main-content,
    .site-header {
      transition: opacity 1050ms cubic-bezier(0.16, 1, 0.3, 1), transform 1050ms cubic-bezier(0.16, 1, 0.3, 1), filter 1050ms cubic-bezier(0.16, 1, 0.3, 1);
      transform-origin: center top;
    }

    body.splash-active #main-content,
    body.splash-active .site-header {
      opacity: 0;
      transform: scale(1.035) translateY(14px);
      filter: blur(6px);
    }

    body:not(.splash-active) .site-header {
      transition: transform 360ms cubic-bezier(0.22, 1, 0.36, 1), opacity 1050ms cubic-bezier(0.16, 1, 0.3, 1), filter 1050ms cubic-bezier(0.16, 1, 0.3, 1);
    }

    .site-header.nav-hidden {
      transform: translateY(-100%);
    }

    /* Modern, crisp GitHub contribution calendar styling */
    .calendar-table {
      border-collapse: separate !important;
      border-spacing: 3px !important;
    }

    .calendar-day-cell {
      width: 11px !important;
      height: 11px !important;
      border-radius: 2px !important;
      outline: 1px solid rgba(27, 31, 36, 0.06) !important;
      outline-offset: -1px;
      transition: transform 140ms ease, outline-color 140ms ease !important;
    }

    html[data-theme="dark"] .calendar-day-cell {
      outline-color: rgba(255, 255, 255, 0.06) !important;
    }

    html[data-theme="dark"] .level-4 {
      box-shadow: none !important;
    }

    .calendar-day-cell:hover,
    .calendar-day-cell:focus-visible {
      transform: scale(1.18) !important;
      outline: 1.5px solid #2563eb !important;
      box-shadow: none !important;
    }

    .calendar-tooltip {
      background: #0f172a !important;
      color: #f8fafc !important;
      font-size: 0.72rem !important;
      font-weight: 500 !important;
      padding: 6px 10px !important;
      border-radius: 6px !important;
      border: 1px solid rgba(148, 163, 184, 0.2) !important;
      box-shadow: 0 10px 25px -5px rgba(15, 23, 42, 0.35) !important;
    }

    body.splash-active {
      overflow: hidden !important;
      height: 100vh !important;
    }

    #splash-screen {
      position: fixed;
      inset: 0;
      width: 100vw;
      height: 100vh;
      background-color: #ffffff;
      z-index: 999999;
      display: flex;
      align-items: center;
      justify-content: center;
    }
  </style>
  <title>Von Esson Vergara | Full-Stack Developer &amp; Cloud/DevOps</title>
  <script
    type="application/ld+json">{"@@context":"https://schema.org","@@type":"Person","name":"Von Esson A. Vergara","url":"{{ url('/') }}","image":"{{ asset('image.png') }}","jobTitle":"Full-Stack Software Developer","email":"mailto:von.vergara.399@gmail.com","telephone":"+63-948-244-4339","address":{"@@type":"PostalAddress","addressLocality":"Sto. Niño","addressRegion":"South Cotabato","addressCountry":"PH"},"sameAs":["https://github.com/Vonnnnnnnnn05","https://ph.linkedin.com/in/von-esson-vergara-8454063b8"],"knowsAbout":["PHP","Laravel","CodeIgniter 4","JavaScript","Python","Java","MySQL","REST APIs","AWS EC2","Microsoft Azure","Ubuntu Server","Docker","Docker Compose","Nginx","PHP-FPM","DNS","Arduino","ESP32"]}</script>
</head>

<body class="splash-active bg-white text-slate-900 dark:bg-[#0b1120] dark:text-slate-100 antialiased">
  <!-- Splash Screen -->
  <div id="splash-screen" class="splash-screen" role="status" aria-live="polite"
    aria-label="Loading Von Tech Portfolio">
    <div class="splash-backdrop">
      <div class="splash-cyber-grid"></div>
      <div class="splash-radial-glow"></div>
    </div>
    <div class="splash-container">
      <div class="splash-badge-wrap">
        <div class="splash-logo-core"
          style="border-radius: 22px; overflow: hidden; background: transparent; box-shadow: none;">
          <svg width="104" height="104" viewBox="0 0 64 64" fill="none" xmlns="http://www.w3.org/2000/svg" role="img"
            aria-label="Von Esson Vergara Logo">
            <rect x="2" y="2" width="60" height="60" rx="14" fill="#0f172a" stroke="#1e293b" stroke-width="2" />
            <path d="M17 18L32 47" stroke="#ffffff" stroke-width="6" stroke-linecap="round" stroke-linejoin="round" />
            <path d="M32 47L47 18" stroke="#3b82f6" stroke-width="6" stroke-linecap="round" stroke-linejoin="round" />
          </svg>
        </div>
      </div>
      <div class="splash-text-group">
        <div class="splash-title"
          style="white-space: nowrap; display: flex; align-items: center; justify-content: center; gap: 0.45em; font-size: clamp(1.25rem, 2.8vw, 1.75rem); letter-spacing: 0.14em;">
          <span class="brand-von">VON ESSON</span>
          <span class="brand-tech" style="color: #2563eb;">VERGARA</span>
        </div>
        <p class="splash-caption">FULL-STACK DEVELOPER &bull; CLOUD &amp; DEVOPS</p>
      </div>
      <div class="splash-progress-container">
        <div class="splash-progress-track">
          <div class="splash-progress-bar" id="splash-progress-bar"></div>
        </div>
        <div class="splash-status-row">
          <span class="splash-status-label" id="splash-status-label">INITIALIZING SYSTEM...</span>
          <span class="splash-percent" id="splash-percent">0%</span>
        </div>
      </div>
      <button type="button" class="splash-skip" id="splash-skip-btn" aria-label="Skip splash screen">
        <span>Skip</span>
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"
          stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
          <polyline points="9 18 15 12 9 6" />
        </svg>
      </button>
    </div>
  </div>

  <a class="skip-link" href="#main-content">Skip to content</a>

  <!-- Sticky Navigation -->
  <header
    class="site-header sticky top-0 z-40 border-b border-slate-200 dark:border-slate-800 bg-white/95 dark:bg-[#0b1120]/95 backdrop-blur">
    <div class="shell nav-wrap">
      <a href="#top" class="wordmark group inline-flex items-center gap-2.5 no-underline"
        aria-label="Von Esson Vergara - Home">
        <span
          class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-[#0f172a] dark:bg-slate-800 border border-slate-800 dark:border-slate-700 shadow-sm transition-transform duration-300 group-hover:scale-105">
          <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" aria-hidden="true">
            <path d="M6 6.5L12 17.5" stroke="#ffffff" stroke-width="2.5" stroke-linecap="round"
              stroke-linejoin="round" />
            <path d="M12 17.5L18 6.5" stroke="#3b82f6" stroke-width="2.5" stroke-linecap="round"
              stroke-linejoin="round" />
          </svg>
        </span>
        <span class="text-sm font-extrabold tracking-tight text-slate-900 dark:text-white leading-none">VON ESSON
          VERGARA</span>
      </a>
      <button class="menu-toggle" type="button" aria-expanded="false" aria-controls="site-nav">Menu</button>
      <nav id="site-nav" class="site-nav" aria-label="Main navigation">
        <a href="#about">About</a>
        <a href="#skills">Skills</a>
        <a href="#projects">Projects</a>
        <a href="#cloud-devops">Cloud &amp; DevOps</a>
        <a href="#experience">Experience</a>
        <a href="#contact">Contact</a>
      </nav>
      <button class="theme-toggle" type="button" aria-label="Switch to dark mode" aria-pressed="false">
        <svg class="theme-icon theme-icon-moon" aria-hidden="true" viewBox="0 0 24 24">
          <path d="M20.2 15.7A8.5 8.5 0 0 1 8.3 3.8 8.5 8.5 0 1 0 20.2 15.7Z" />
        </svg>
        <svg class="theme-icon theme-icon-sun" aria-hidden="true" viewBox="0 0 24 24">
          <circle cx="12" cy="12" r="3.5" />
          <path
            d="M12 2v2M12 20v2M4.93 4.93l1.42 1.42M17.66 17.66l1.41 1.41M2 12h2M20 12h2M4.93 19.07l1.42-1.41M17.66 6.34l1.41-1.41" />
        </svg>
      </button>
      <a class="nav-cta rounded-lg" href="{{ asset('Von_Esson_Vergara_Resume.pdf') }}" target="_blank"
        rel="noopener noreferrer">View Resume <span aria-hidden="true">↗</span></a>
    </div>
  </header>

  <main id="main-content">
    <!-- A. Hero Section -->
    <section id="top" class="shell reveal py-10 md:py-14">
      <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-center">
        <div class="lg:col-span-7 space-y-5">
          <p class="text-xs font-bold tracking-[0.14em] uppercase text-blue-600 dark:text-blue-400 m-0">
            FULL-STACK DEVELOPER &bull; CLOUD &amp; DEVOPS
          </p>
          <h1
            class="text-5xl sm:text-6xl lg:text-7xl font-extrabold tracking-tight leading-[0.95] text-slate-900 dark:text-white m-0">
            Von Esson<br>Vergara<span class="text-blue-600 dark:text-blue-400">.</span>
          </h1>
          <p class="max-w-2xl text-lg sm:text-xl leading-relaxed text-slate-600 dark:text-slate-300 m-0">
            Software Developer building database-driven <strong>PHP</strong>, <strong>Laravel</strong>, and
            <strong>JavaScript</strong> web applications and deploying them on <strong>AWS EC2</strong>,
            <strong>Microsoft Azure</strong>, <strong>Ubuntu Linux</strong>, <strong>Nginx</strong>, and
            <strong>Docker</strong>.
          </p>
          <div
            class="inline-flex items-center gap-2.5 rounded-full border border-blue-200 dark:border-blue-800/70 bg-blue-50/80 dark:bg-blue-950/40 px-4 py-2 text-xs sm:text-sm font-medium text-slate-700 dark:text-slate-200">
            <span class="relative flex h-2 w-2 shrink-0" aria-hidden="true">
              <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-blue-400 opacity-75"></span>
              <span class="relative inline-flex rounded-full h-2 w-2 bg-blue-600 dark:bg-blue-400"></span>
            </span>
            <span>Open to Full-Stack, Backend &amp; Cloud/DevOps Roles</span>
          </div>
          <div class="flex flex-wrap items-center gap-4 pt-1">
            <a href="#projects"
              class="inline-flex items-center gap-2 rounded-lg bg-[#0f172a] dark:bg-blue-600 px-5 py-3 text-sm font-semibold text-white shadow-sm transition-all hover:bg-blue-600 dark:hover:bg-blue-500 hover:-translate-y-0.5">
              <span>View Projects</span>
              <span aria-hidden="true">↓</span>
            </a>
            <a href="{{ asset('Von_Esson_Vergara_Resume.pdf') }}" download
              class="inline-flex items-center gap-2 rounded-lg border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900/60 px-5 py-3 text-sm font-semibold text-slate-900 dark:text-slate-100 transition-all hover:border-[#0f172a] dark:hover:border-slate-400 hover:-translate-y-0.5">
              Download Resume
            </a>
          </div>
          <ul
            class="flex flex-wrap items-center gap-6 pt-1 list-none p-0 m-0 text-sm font-semibold text-slate-600 dark:text-slate-400"
            aria-label="Professional links">
            <li><a href="https://github.com/Vonnnnnnnnn05" target="_blank" rel="noopener noreferrer"
                class="hover:text-blue-600 dark:hover:text-blue-400 transition-colors">GitHub ↗</a></li>
            <li><a href="https://ph.linkedin.com/in/von-esson-vergara-8454063b8" target="_blank"
                rel="noopener noreferrer"
                class="hover:text-blue-600 dark:hover:text-blue-400 transition-colors">LinkedIn
                ↗</a></li>
            <li><a href="mailto:von.vergara.399@gmail.com"
                class="hover:text-blue-600 dark:hover:text-blue-400 transition-colors">von.vergara.399@gmail.com</a>
            </li>
          </ul>
        </div>
        <div class="lg:col-span-5 order-first lg:order-last">
          <figure
            class="group relative mx-auto lg:ml-auto lg:mr-0 w-full max-w-[260px] sm:max-w-[300px] lg:max-w-[340px] aspect-square overflow-hidden rounded-xl border border-slate-300 dark:border-slate-700 bg-slate-100 dark:bg-slate-900 shadow-md m-0">
            <img src="{{ asset('image.png') }}" width="1024" height="1055"
              class="w-full h-full object-cover object-top block grayscale group-hover:grayscale-0 transition-all duration-700 ease-out"
              alt="Portrait of Von Esson A. Vergara">
            @if (file_exists(public_path('image-doom.png')))
              <img src="{{ asset('image-doom.png') }}" width="1024" height="1055"
                class="absolute inset-0 w-full h-full object-cover object-top opacity-0 group-hover:opacity-100 transition-opacity duration-700 ease-out pointer-events-none"
                alt="Portrait of Von Esson A. Vergara as Victor Von Doom">
            @endif
          </figure>
        </div>
      </div>
    </section>

    <!-- B. About Me -->
    <section id="about" class="shell section reveal border-t border-slate-200 dark:border-slate-800 py-16 md:py-20">
      <div class="text-xs font-bold tracking-[0.14em] uppercase text-blue-600 dark:text-blue-400 mb-4">01 / About</div>
      <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-14">
        <div class="lg:col-span-5">
          <h2 class="text-2xl sm:text-3xl font-bold tracking-tight leading-tight text-slate-900 dark:text-white m-0">
            Designing, building, and deploying dependable web systems from code to cloud.
          </h2>
        </div>
        <div class="lg:col-span-7 space-y-4 text-slate-600 dark:text-slate-300 leading-relaxed text-sm sm:text-base">
          <p class="m-0">
            I am a Full-Stack Software Developer with hands-on experience building database-driven web applications and
            deploying them to cloud-hosted and Ubuntu-based servers. My core development stack includes <strong>PHP
              (Laravel and CodeIgniter 4)</strong>, <strong>JavaScript</strong>,
            <strong>MySQL</strong>, and <strong>REST API integration</strong> following clean MVC architecture.
          </p>
          <p class="m-0">
            Beyond application code, I configure and maintain hosting environments using <strong>AWS EC2</strong>,
            <strong>Microsoft Azure</strong>, <strong>Nginx</strong>, <strong>PHP-FPM</strong>, <strong>Docker</strong>,
            <strong>Docker Compose</strong>, <strong>Git</strong>, <strong>SSH</strong>, and custom <strong>DNS
              records</strong>. Across 100+ repositories, I also connect web dashboards with hardware and IoT systems
            using <strong>Arduino</strong>, <strong>ESP32</strong>, <strong>ESP8266</strong>, <strong>RFID</strong>,
            and <strong>QR codes</strong>.
          </p>
        </div>
      </div>
    </section>

    <!-- C. Technical Expertise -->
    <section id="skills" class="shell section reveal border-t border-slate-200 dark:border-slate-800 py-16 md:py-20">
      <div class="flex flex-col md:flex-row md:items-baseline md:justify-between gap-4 mb-10">
        <div>
          <div class="text-xs font-bold tracking-[0.14em] uppercase text-blue-600 dark:text-blue-400">02 / Technical
            Expertise</div>
          <h2 class="mt-2 text-2xl sm:text-3xl font-bold tracking-tight text-slate-900 dark:text-white m-0">
            Core Engineering &amp; Infrastructure Stack
          </h2>
        </div>
        <p class="max-w-md text-sm text-slate-600 dark:text-slate-400 m-0">
          Capabilities across full-stack application architecture, relational databases, cloud servers, and IoT systems.
        </p>
      </div>

      @php
        $skillCategories = [
          [
            'code' => '01',
            'title' => 'Frontend Development',
            'summary' => 'Responsive, accessible user interfaces and client-side interactivity.',
            'items' => ['HTML5', 'CSS3', 'JavaScript', 'Blade', 'Tailwind CSS', 'Bootstrap'],
          ],
          [
            'code' => '02',
            'title' => 'Backend Development',
            'summary' => 'Structured MVC applications, authentication, and third-party API workflows.',
            'items' => ['PHP', 'Laravel', 'CodeIgniter 4', 'Python', 'Java', 'REST APIs', 'JSON', 'MVC'],
          ],
          [
            'code' => '03',
            'title' => 'Database Management',
            'summary' => 'Normalized relational schemas, migrations, and reporting queries.',
            'items' => ['MySQL', 'Relational Design', 'Migrations', 'Query Optimization'],
          ],
          [
            'code' => '04',
            'title' => 'Cloud & Infrastructure',
            'summary' => 'Virtual machine provisioning, domain routing, and live production hosting.',
            'items' => ['AWS EC2', 'Microsoft Azure', 'Ubuntu Server', 'VPS Hosting', 'DNS / A Records'],
          ],
          [
            'code' => '05',
            'title' => 'DevOps & Deployment',
            'summary' => 'Web server configuration, containerized stacks, and remote administration.',
            'items' => ['Nginx', 'PHP-FPM', 'Docker', 'Docker Compose', 'SSH', 'Linux CLI'],
          ],
          [
            'code' => '06',
            'title' => 'Tools & Hardware / IoT',
            'summary' => 'Version control, dependency management, and microcontroller-connected UIs.',
            'items' => ['Git', 'GitHub', 'GitHub CLI', 'Composer', 'npm / Node.js', 'Arduino', 'ESP32 / ESP8266', 'RFID & QR'],
          ],
        ];
      @endphp

      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
        @foreach ($skillCategories as $cat)
          <article
            class="rounded-lg border border-slate-200 dark:border-slate-800 bg-slate-50/70 dark:bg-slate-900/50 p-6 transition-all duration-500 ease-out hover:-translate-y-0.5 hover:border-blue-300 dark:hover:border-blue-800 hover:shadow-sm">
            <div class="text-[11px] font-bold tracking-[0.14em] uppercase text-blue-600 dark:text-blue-400 mb-2">
              {{ $cat['code'] }}
            </div>
            <h3 class="text-base font-bold text-slate-900 dark:text-white m-0">{{ $cat['title'] }}</h3>
            <p class="mt-1.5 text-xs text-slate-600 dark:text-slate-400 leading-relaxed">{{ $cat['summary'] }}</p>
            <div class="mt-4 flex flex-wrap gap-1.5">
              @foreach ($cat['items'] as $skill)
                <span
                  class="rounded border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800/80 px-2.5 py-1 text-[11px] font-semibold text-slate-700 dark:text-slate-200">
                  {{ $skill }}
                </span>
              @endforeach
            </div>
          </article>
        @endforeach
      </div>

      @php
        $stackLogos = [
          ['name' => 'PHP', 'icon' => 'https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/php/php-original.svg'],
          ['name' => 'Laravel', 'icon' => 'https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/laravel/laravel-original.svg'],
          ['name' => 'CodeIgniter 4', 'icon' => 'https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/codeigniter/codeigniter-plain.svg'],
          ['name' => 'JavaScript', 'icon' => 'https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/javascript/javascript-original.svg'],
          ['name' => 'Python', 'icon' => 'https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/python/python-original.svg'],
          ['name' => 'Java', 'icon' => 'https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/java/java-original.svg'],
          ['name' => 'HTML5', 'icon' => 'https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/html5/html5-original.svg'],
          ['name' => 'CSS3', 'icon' => 'https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/css3/css3-original.svg'],
          ['name' => 'Tailwind CSS', 'icon' => 'https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/tailwindcss/tailwindcss-original.svg'],
          ['name' => 'Bootstrap', 'icon' => 'https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/bootstrap/bootstrap-original.svg'],
          ['name' => 'MySQL', 'icon' => 'https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/mysql/mysql-original.svg'],
          ['name' => 'AWS EC2', 'icon' => 'aws-inline'],
          ['name' => 'Azure', 'icon' => 'https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/azure/azure-original.svg'],
          ['name' => 'Ubuntu', 'icon' => 'https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/ubuntu/ubuntu-original.svg'],
          ['name' => 'Nginx', 'icon' => 'https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/nginx/nginx-original.svg'],
          ['name' => 'Docker', 'icon' => 'https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/docker/docker-original.svg'],
          ['name' => 'Git', 'icon' => 'https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/git/git-original.svg'],
          ['name' => 'Composer', 'icon' => 'https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/composer/composer-original.svg'],
          ['name' => 'Node.js', 'icon' => 'https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/nodejs/nodejs-original.svg'],
          ['name' => 'Arduino', 'icon' => 'https://cdn.jsdelivr.net/gh/devicons/devicon@latest/icons/arduino/arduino-original.svg'],
        ];
      @endphp

      <div class="mt-10" aria-label="Technology stack logos">
        <div class="text-xs font-bold tracking-[0.14em] uppercase text-slate-500 dark:text-slate-400 mb-4">
          Technologies &amp; Tools
        </div>
        <div
          class="stack-marquee overflow-hidden py-1 [mask-image:linear-gradient(to_right,transparent,black_5%,black_95%,transparent)]">
          <div class="stack-marquee-track">
            <div class="flex items-center gap-3 shrink-0 pr-3">
              @foreach ($stackLogos as $stack)
                <div
                  class="group flex items-center gap-2.5 shrink-0 rounded-lg border border-slate-200 dark:border-slate-800 bg-slate-50/80 dark:bg-slate-900/60 px-3.5 py-2.5 transition-all duration-500 ease-out hover:-translate-y-0.5 hover:border-blue-300 dark:hover:border-blue-700 hover:shadow-sm">
                  @if ($stack['icon'] === 'aws-inline')
                    <svg class="h-5 w-5 shrink-0 text-amber-500 transition-transform duration-200 group-hover:scale-110"
                      viewBox="0 0 24 24" fill="none" aria-hidden="true">
                      <path d="M6.7 13.8c3.4 2.2 7.7 2.4 11.4.4" stroke="currentColor" stroke-width="2"
                        stroke-linecap="round" />
                      <path d="M16.8 12.8l2 .8-.6 2.1" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                        stroke-linejoin="round" />
                      <text x="12" y="10.5" text-anchor="middle" fill="currentColor" font-size="6.8" font-weight="800"
                        font-family="Inter, Arial, sans-serif">AWS</text>
                    </svg>
                  @else
                    <img src="{{ $stack['icon'] }}" width="20" height="20" loading="lazy" alt="{{ $stack['name'] }} logo"
                      class="h-5 w-5 shrink-0 object-contain transition-transform duration-200 group-hover:scale-110">
                  @endif
                  <span
                    class="text-xs font-semibold text-slate-800 dark:text-slate-200 whitespace-nowrap">{{ $stack['name'] }}</span>
                </div>
              @endforeach
            </div>
            <div class="flex items-center gap-3 shrink-0 pr-3" aria-hidden="true">
              @foreach ($stackLogos as $stack)
                <div
                  class="group flex items-center gap-2.5 shrink-0 rounded-lg border border-slate-200 dark:border-slate-800 bg-slate-50/80 dark:bg-slate-900/60 px-3.5 py-2.5 transition-all duration-500 ease-out hover:-translate-y-0.5 hover:border-blue-300 dark:hover:border-blue-700 hover:shadow-sm">
                  @if ($stack['icon'] === 'aws-inline')
                    <svg class="h-5 w-5 shrink-0 text-amber-500 transition-transform duration-200 group-hover:scale-110"
                      viewBox="0 0 24 24" fill="none" aria-hidden="true">
                      <path d="M6.7 13.8c3.4 2.2 7.7 2.4 11.4.4" stroke="currentColor" stroke-width="2"
                        stroke-linecap="round" />
                      <path d="M16.8 12.8l2 .8-.6 2.1" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                        stroke-linejoin="round" />
                      <text x="12" y="10.5" text-anchor="middle" fill="currentColor" font-size="6.8" font-weight="800"
                        font-family="Inter, Arial, sans-serif">AWS</text>
                    </svg>
                  @else
                    <img src="{{ $stack['icon'] }}" width="20" height="20" loading="lazy" alt=""
                      class="h-5 w-5 shrink-0 object-contain transition-transform duration-200 group-hover:scale-110">
                  @endif
                  <span
                    class="text-xs font-semibold text-slate-800 dark:text-slate-200 whitespace-nowrap">{{ $stack['name'] }}</span>
                </div>
              @endforeach
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- D. Featured Projects -->
    <section id="projects"
      class="shell reveal border-t border-slate-200 dark:border-slate-800 py-10 md:py-12 scroll-mt-4">
      <div class="flex flex-col md:flex-row md:items-baseline md:justify-between gap-3 mb-6">
        <div>
          <div class="text-xs font-bold tracking-[0.14em] uppercase text-blue-600 dark:text-blue-400">03 / Featured
            Projects</div>
          <h2 class="mt-2 text-2xl sm:text-3xl font-bold tracking-tight text-slate-900 dark:text-white m-0">
            Production Web Systems &amp; Case Studies
          </h2>
        </div>
        <p class="max-w-md text-sm text-slate-600 dark:text-slate-400 m-0">
          Selected systems demonstrating full-stack architecture, database operations, and live cloud deployment.
        </p>
      </div>

      <!-- Featured Projects Carousel (1 Project at a Time, 3.0s Auto-Advance) -->
      <div id="projects-carousel-wrap" class="relative">
        <div class="overflow-hidden rounded-lg">
          <div id="projects-carousel-track" class="grid">
            <!-- Slide 1: ScholarSync / Scholarship Data Profiling -->
            <div class="project-slide is-active w-full px-0.5" aria-hidden="false">
              <article
                class="grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-8 items-center rounded-lg border border-slate-200 dark:border-slate-800 bg-slate-50/70 dark:bg-slate-900/50 p-5 sm:p-6 transition-all duration-500 ease-out hover:border-blue-300 dark:hover:border-blue-800 hover:shadow-md">
                <a href="https://scholarship.vonessonvergara.me/" target="_blank" rel="noopener noreferrer"
                  title="View live Scholarship Data Profiling system"
                  class="lg:col-span-6 group block overflow-hidden rounded-md border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-950">
                  <div
                    class="flex items-center justify-between border-b border-slate-200 dark:border-slate-800 bg-slate-100/80 dark:bg-slate-900 px-3 py-2">
                    <div class="flex items-center gap-1.5" aria-hidden="true">
                      <span class="h-2 w-2 rounded-full bg-slate-300 dark:bg-slate-600"></span>
                      <span class="h-2 w-2 rounded-full bg-slate-300 dark:bg-slate-600"></span>
                      <span class="h-2 w-2 rounded-full bg-slate-300 dark:bg-slate-600"></span>
                    </div>
                    <span
                      class="inline-flex items-center gap-1.5 rounded-full bg-emerald-500/10 border border-emerald-500/20 px-2 py-0.5 text-[10px] font-bold tracking-wider uppercase text-emerald-700 dark:text-emerald-300">
                      <span class="h-1.5 w-1.5 rounded-full bg-emerald-500" aria-hidden="true"></span>
                      Live Demo
                    </span>
                  </div>
                  <div class="w-full overflow-hidden bg-white dark:bg-slate-950">
                    <img src="{{ asset('images/sdp.png') }}" width="1898" height="866" loading="lazy"
                      class="w-full h-auto block object-contain transition-transform duration-700 ease-out group-hover:scale-[1.02]"
                      alt="Dashboard of the Scholarship Data Profiling System">
                  </div>
                </a>

                <div class="lg:col-span-6 flex flex-col">
                  <div
                    class="flex items-center justify-between text-[11px] font-bold tracking-[0.12em] uppercase text-slate-500 dark:text-slate-400">
                    <span>01</span>
                    <span>Records &amp; Analytics</span>
                  </div>
                  <h3 class="mt-1.5 text-xl font-bold tracking-tight text-slate-900 dark:text-white m-0">
                    ScholarSync &amp; Scholarship Profiling
                  </h3>
                  <p class="mt-2 text-sm text-slate-600 dark:text-slate-300 leading-relaxed m-0">
                    Centralized scholarship management and profiling workspace for applicant records and compliance
                    monitoring.
                  </p>

                  <dl class="mt-4 space-y-2.5 border-t border-slate-200 dark:border-slate-800 pt-3.5 text-xs">
                    <div>
                      <dt class="font-bold tracking-wider uppercase text-slate-500 dark:text-slate-400">Problem</dt>
                      <dd class="mt-0.5 text-slate-600 dark:text-slate-300 leading-relaxed m-0">
                        Scholar records, eligibility verification, and compliance reporting were fragmented across
                        disconnected spreadsheets.
                      </dd>
                    </div>
                    <div>
                      <dt class="font-bold tracking-wider uppercase text-slate-500 dark:text-slate-400">Solution</dt>
                      <dd class="mt-0.5 text-slate-600 dark:text-slate-300 leading-relaxed m-0">
                        Built an MVC-structured PHP/Laravel &amp; MySQL platform with Composer dependencies, migrations,
                        and visual analytics.
                      </dd>
                    </div>
                    <div>
                      <dt class="font-bold tracking-wider uppercase text-slate-500 dark:text-slate-400">Key Features
                      </dt>
                      <dd class="mt-0.5 text-slate-600 dark:text-slate-300 leading-relaxed m-0">
                        Scholar profiles &middot; Eligibility checker &middot; Reporting &amp; Chart.js analytics
                      </dd>
                    </div>
                  </dl>

                  <div class="mt-4 flex flex-wrap gap-1.5">
                    <span
                      class="rounded border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800/70 px-2 py-0.5 text-[11px] font-semibold text-slate-700 dark:text-slate-300">PHP
                      / Laravel</span>
                    <span
                      class="rounded border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800/70 px-2 py-0.5 text-[11px] font-semibold text-slate-700 dark:text-slate-300">MySQL</span>
                    <span
                      class="rounded border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800/70 px-2 py-0.5 text-[11px] font-semibold text-slate-700 dark:text-slate-300">Blade</span>
                    <span
                      class="rounded border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800/70 px-2 py-0.5 text-[11px] font-semibold text-slate-700 dark:text-slate-300">Azure</span>
                  </div>

                  <div
                    class="mt-4 flex items-center justify-between border-t border-slate-200 dark:border-slate-800 pt-3 text-xs font-bold">
                    <a href="https://github.com/Vonnnnnnnnn05/Scholarship-Data-Profiling-System" target="_blank"
                      rel="noopener noreferrer"
                      class="text-slate-700 dark:text-slate-300 hover:text-blue-600 dark:hover:text-blue-400 transition-colors">
                      GitHub Repository ↗
                    </a>
                    <a href="https://scholarship.vonessonvergara.me/" target="_blank" rel="noopener noreferrer"
                      class="inline-flex items-center gap-1.5 text-emerald-700 dark:text-emerald-300 hover:underline">
                      <span class="h-1.5 w-1.5 rounded-full bg-emerald-500" aria-hidden="true"></span>
                      Live demo ↗
                    </a>
                  </div>
                </div>
              </article>
            </div>

            <!-- Slide 2: Carwash CRM -->
            <div class="project-slide w-full px-0.5" aria-hidden="true">
              <article
                class="grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-8 items-center rounded-lg border border-slate-200 dark:border-slate-800 bg-slate-50/70 dark:bg-slate-900/50 p-5 sm:p-6 transition-all duration-500 ease-out hover:border-blue-300 dark:hover:border-blue-800 hover:shadow-md">
                <a href="https://carwash.vongarces.tech/" target="_blank" rel="noopener noreferrer"
                  title="View live Carwash CRM system"
                  class="lg:col-span-6 group block overflow-hidden rounded-md border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-950">
                  <div
                    class="flex items-center justify-between border-b border-slate-200 dark:border-slate-800 bg-slate-100/80 dark:bg-slate-900 px-3 py-2">
                    <div class="flex items-center gap-1.5" aria-hidden="true">
                      <span class="h-2 w-2 rounded-full bg-slate-300 dark:bg-slate-600"></span>
                      <span class="h-2 w-2 rounded-full bg-slate-300 dark:bg-slate-600"></span>
                      <span class="h-2 w-2 rounded-full bg-slate-300 dark:bg-slate-600"></span>
                    </div>
                    <span
                      class="inline-flex items-center gap-1.5 rounded-full bg-emerald-500/10 border border-emerald-500/20 px-2 py-0.5 text-[10px] font-bold tracking-wider uppercase text-emerald-700 dark:text-emerald-300">
                      <span class="h-1.5 w-1.5 rounded-full bg-emerald-500" aria-hidden="true"></span>
                      Live Demo
                    </span>
                  </div>
                  <div class="w-full overflow-hidden bg-white dark:bg-slate-950">
                    <img src="{{ asset('images/carwash.png') }}" width="1919" height="878" loading="lazy"
                      class="w-full h-auto block object-contain transition-transform duration-700 ease-out group-hover:scale-[1.02]"
                      alt="Interface of the Carwash CRM system">
                  </div>
                </a>

                <div class="lg:col-span-6 flex flex-col">
                  <div
                    class="flex items-center justify-between text-[11px] font-bold tracking-[0.12em] uppercase text-slate-500 dark:text-slate-400">
                    <span>02</span>
                    <span>POS &amp; Customer Workflow</span>
                  </div>
                  <h3 class="mt-1.5 text-xl font-bold tracking-tight text-slate-900 dark:text-white m-0">
                    Carwash CRM &amp; Operations
                  </h3>
                  <p class="mt-2 text-sm text-slate-600 dark:text-slate-300 leading-relaxed m-0">
                    Operational management system unifying customer records, service transactions, and daily visit
                    tracking.
                  </p>

                  <dl class="mt-4 space-y-2.5 border-t border-slate-200 dark:border-slate-800 pt-3.5 text-xs">
                    <div>
                      <dt class="font-bold tracking-wider uppercase text-slate-500 dark:text-slate-400">Problem</dt>
                      <dd class="mt-0.5 text-slate-600 dark:text-slate-300 leading-relaxed m-0">
                        Manual logbooks made it difficult to track repeat customer visits, service packages, and daily
                        revenue.
                      </dd>
                    </div>
                    <div>
                      <dt class="font-bold tracking-wider uppercase text-slate-500 dark:text-slate-400">Solution</dt>
                      <dd class="mt-0.5 text-slate-600 dark:text-slate-300 leading-relaxed m-0">
                        Engineered a relational PHP &amp; MySQL workflow linking reusable customer profiles to service
                        transactions on AWS EC2.
                      </dd>
                    </div>
                    <div>
                      <dt class="font-bold tracking-wider uppercase text-slate-500 dark:text-slate-400">Key Features
                      </dt>
                      <dd class="mt-0.5 text-slate-600 dark:text-slate-300 leading-relaxed m-0">
                        Customer directory &middot; Service billing &middot; Visit history &amp; reports
                      </dd>
                    </div>
                  </dl>

                  <div class="mt-4 flex flex-wrap gap-1.5">
                    <span
                      class="rounded border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800/70 px-2 py-0.5 text-[11px] font-semibold text-slate-700 dark:text-slate-300">PHP</span>
                    <span
                      class="rounded border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800/70 px-2 py-0.5 text-[11px] font-semibold text-slate-700 dark:text-slate-300">MySQL</span>
                    <span
                      class="rounded border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800/70 px-2 py-0.5 text-[11px] font-semibold text-slate-700 dark:text-slate-300">JavaScript</span>
                    <span
                      class="rounded border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800/70 px-2 py-0.5 text-[11px] font-semibold text-slate-700 dark:text-slate-300">AWS
                      EC2</span>
                  </div>

                  <div
                    class="mt-4 flex items-center justify-between border-t border-slate-200 dark:border-slate-800 pt-3 text-xs font-bold">
                    <a href="https://github.com/Vonnnnnnnnn05/Carwash-Management-System" target="_blank"
                      rel="noopener noreferrer"
                      class="text-slate-700 dark:text-slate-300 hover:text-blue-600 dark:hover:text-blue-400 transition-colors">
                      GitHub Repository ↗
                    </a>
                    <a href="https://carwash.vongarces.tech/" target="_blank" rel="noopener noreferrer"
                      class="inline-flex items-center gap-1.5 text-emerald-700 dark:text-emerald-300 hover:underline">
                      <span class="h-1.5 w-1.5 rounded-full bg-emerald-500" aria-hidden="true"></span>
                      Live demo ↗
                    </a>
                  </div>
                </div>
              </article>
            </div>

            <!-- Slide 3: DentaFlow -->
            <div class="project-slide w-full px-0.5" aria-hidden="true">
              <article
                class="grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-8 items-center rounded-lg border border-slate-200 dark:border-slate-800 bg-slate-50/70 dark:bg-slate-900/50 p-5 sm:p-6 transition-all duration-500 ease-out hover:border-blue-300 dark:hover:border-blue-800 hover:shadow-md">
                <a href="https://dentaflow.vonessonvergara.me/" target="_blank" rel="noopener noreferrer"
                  title="View live DentaFlow system"
                  class="lg:col-span-6 group block overflow-hidden rounded-md border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-950">
                  <div
                    class="flex items-center justify-between border-b border-slate-200 dark:border-slate-800 bg-slate-100/80 dark:bg-slate-900 px-3 py-2">
                    <div class="flex items-center gap-1.5" aria-hidden="true">
                      <span class="h-2 w-2 rounded-full bg-slate-300 dark:bg-slate-600"></span>
                      <span class="h-2 w-2 rounded-full bg-slate-300 dark:bg-slate-600"></span>
                      <span class="h-2 w-2 rounded-full bg-slate-300 dark:bg-slate-600"></span>
                    </div>
                    <span
                      class="inline-flex items-center gap-1.5 rounded-full bg-emerald-500/10 border border-emerald-500/20 px-2 py-0.5 text-[10px] font-bold tracking-wider uppercase text-emerald-700 dark:text-emerald-300">
                      <span class="h-1.5 w-1.5 rounded-full bg-emerald-500" aria-hidden="true"></span>
                      Live Demo
                    </span>
                  </div>
                  <div class="w-full overflow-hidden bg-white dark:bg-slate-950">
                    <img src="{{ asset('images/dentaflow.png') }}" width="1024" height="477" loading="lazy"
                      class="w-full h-auto block object-contain transition-transform duration-700 ease-out group-hover:scale-[1.02]"
                      alt="Interface of the DentaFlow Dental Clinic Management System">
                  </div>
                </a>

                <div class="lg:col-span-6 flex flex-col">
                  <div
                    class="flex items-center justify-between text-[11px] font-bold tracking-[0.12em] uppercase text-slate-500 dark:text-slate-400">
                    <span>03</span>
                    <span>Clinic Management</span>
                  </div>
                  <h3 class="mt-1.5 text-xl font-bold tracking-tight text-slate-900 dark:text-white m-0">
                    DentaFlow Clinic System
                  </h3>
                  <p class="mt-2 text-sm text-slate-600 dark:text-slate-300 leading-relaxed m-0">
                    Web-based dental clinic platform centralizing patient profiles, appointments, treatments, and
                    billing.
                  </p>

                  <dl class="mt-4 space-y-2.5 border-t border-slate-200 dark:border-slate-800 pt-3.5 text-xs">
                    <div>
                      <dt class="font-bold tracking-wider uppercase text-slate-500 dark:text-slate-400">Problem</dt>
                      <dd class="mt-0.5 text-slate-600 dark:text-slate-300 leading-relaxed m-0">
                        Clinics struggled with scattered paper charts, scheduling conflicts, and manual payment
                        tracking.
                      </dd>
                    </div>
                    <div>
                      <dt class="font-bold tracking-wider uppercase text-slate-500 dark:text-slate-400">Solution</dt>
                      <dd class="mt-0.5 text-slate-600 dark:text-slate-300 leading-relaxed m-0">
                        Built a centralized administrative web portal deployed on Microsoft Azure &amp; Nginx with
                        structured MySQL schemas.
                      </dd>
                    </div>
                    <div>
                      <dt class="font-bold tracking-wider uppercase text-slate-500 dark:text-slate-400">Key Features
                      </dt>
                      <dd class="mt-0.5 text-slate-600 dark:text-slate-300 leading-relaxed m-0">
                        Patient records &middot; Appointments &middot; Treatment history &amp; billing
                      </dd>
                    </div>
                  </dl>

                  <div class="mt-4 flex flex-wrap gap-1.5">
                    <span
                      class="rounded border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800/70 px-2 py-0.5 text-[11px] font-semibold text-slate-700 dark:text-slate-300">PHP</span>
                    <span
                      class="rounded border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800/70 px-2 py-0.5 text-[11px] font-semibold text-slate-700 dark:text-slate-300">MySQL</span>
                    <span
                      class="rounded border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800/70 px-2 py-0.5 text-[11px] font-semibold text-slate-700 dark:text-slate-300">Azure</span>
                    <span
                      class="rounded border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800/70 px-2 py-0.5 text-[11px] font-semibold text-slate-700 dark:text-slate-300">Nginx</span>
                  </div>

                  <div
                    class="mt-4 flex items-center justify-between border-t border-slate-200 dark:border-slate-800 pt-3 text-xs font-bold">
                    <a href="https://github.com/Vonnnnnnnnn05/DentComs" target="_blank" rel="noopener noreferrer"
                      class="text-slate-700 dark:text-slate-300 hover:text-blue-600 dark:hover:text-blue-400 transition-colors">
                      GitHub Repository ↗
                    </a>
                    <a href="https://dentaflow.vonessonvergara.me/" target="_blank" rel="noopener noreferrer"
                      class="inline-flex items-center gap-1.5 text-emerald-700 dark:text-emerald-300 hover:underline">
                      <span class="h-1.5 w-1.5 rounded-full bg-emerald-500" aria-hidden="true"></span>
                      Live demo ↗
                    </a>
                  </div>
                </div>
              </article>
            </div>

            <!-- Slide 4: Barangay Health System -->
            <div class="project-slide w-full px-0.5" aria-hidden="true">
              <article
                class="grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-8 items-center rounded-lg border border-slate-200 dark:border-slate-800 bg-slate-50/70 dark:bg-slate-900/50 p-5 sm:p-6 transition-all duration-500 ease-out hover:border-blue-300 dark:hover:border-blue-800 hover:shadow-md">
                <a href="http://barangay.vongarces.tech/" target="_blank" rel="noopener noreferrer"
                  title="View live Barangay Health Management System"
                  class="lg:col-span-6 group block overflow-hidden rounded-md border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-950">
                  <div
                    class="flex items-center justify-between border-b border-slate-200 dark:border-slate-800 bg-slate-100/80 dark:bg-slate-900 px-3 py-2">
                    <div class="flex items-center gap-1.5" aria-hidden="true">
                      <span class="h-2 w-2 rounded-full bg-slate-300 dark:bg-slate-600"></span>
                      <span class="h-2 w-2 rounded-full bg-slate-300 dark:bg-slate-600"></span>
                      <span class="h-2 w-2 rounded-full bg-slate-300 dark:bg-slate-600"></span>
                    </div>
                    <span
                      class="inline-flex items-center gap-1.5 rounded-full bg-emerald-500/10 border border-emerald-500/20 px-2 py-0.5 text-[10px] font-bold tracking-wider uppercase text-emerald-700 dark:text-emerald-300">
                      <span class="h-1.5 w-1.5 rounded-full bg-emerald-500" aria-hidden="true"></span>
                      Live Demo
                    </span>
                  </div>
                  <div class="w-full overflow-hidden bg-white dark:bg-slate-950">
                    <img src="{{ asset('images/barangay-health.jpg') }}" width="1024" height="472" loading="lazy"
                      class="w-full h-auto block object-contain transition-transform duration-700 ease-out group-hover:scale-[1.02]"
                      alt="Barangay Health Center Community Health Portal">
                  </div>
                </a>

                <div class="lg:col-span-6 flex flex-col">
                  <div
                    class="flex items-center justify-between text-[11px] font-bold tracking-[0.12em] uppercase text-slate-500 dark:text-slate-400">
                    <span>04</span>
                    <span>Public Health &amp; Inventory</span>
                  </div>
                  <h3 class="mt-1.5 text-xl font-bold tracking-tight text-slate-900 dark:text-white m-0">
                    Barangay Health Management System
                  </h3>
                  <p class="mt-2 text-sm text-slate-600 dark:text-slate-300 leading-relaxed m-0">
                    Community health center admin panel for tracking patients, appointments, medicine inventory, and
                    immunizations.
                  </p>

                  <dl class="mt-4 space-y-2.5 border-t border-slate-200 dark:border-slate-800 pt-3.5 text-xs">
                    <div>
                      <dt class="font-bold tracking-wider uppercase text-slate-500 dark:text-slate-400">Problem</dt>
                      <dd class="mt-0.5 text-slate-600 dark:text-slate-300 leading-relaxed m-0">
                        Local health centers relied on paper logs for patient visits, medicine stock levels, and
                        immunization schedules.
                      </dd>
                    </div>
                    <div>
                      <dt class="font-bold tracking-wider uppercase text-slate-500 dark:text-slate-400">Solution</dt>
                      <dd class="mt-0.5 text-slate-600 dark:text-slate-300 leading-relaxed m-0">
                        Built a role-based PHP &amp; MySQL dashboard featuring real-time metrics, 6-month trend charts,
                        and report generation.
                      </dd>
                    </div>
                    <div>
                      <dt class="font-bold tracking-wider uppercase text-slate-500 dark:text-slate-400">Key Features
                      </dt>
                      <dd class="mt-0.5 text-slate-600 dark:text-slate-300 leading-relaxed m-0">
                        Patient records &middot; Appointments &middot; Medicine inventory &middot; Immunizations
                      </dd>
                    </div>
                  </dl>

                  <div class="mt-4 flex flex-wrap gap-1.5">
                    <span
                      class="rounded border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800/70 px-2 py-0.5 text-[11px] font-semibold text-slate-700 dark:text-slate-300">PHP</span>
                    <span
                      class="rounded border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800/70 px-2 py-0.5 text-[11px] font-semibold text-slate-700 dark:text-slate-300">MySQL</span>
                    <span
                      class="rounded border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800/70 px-2 py-0.5 text-[11px] font-semibold text-slate-700 dark:text-slate-300">JavaScript</span>
                    <span
                      class="rounded border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800/70 px-2 py-0.5 text-[11px] font-semibold text-slate-700 dark:text-slate-300">AWS
                      EC2</span>
                  </div>

                  <div
                    class="mt-4 flex items-center justify-between border-t border-slate-200 dark:border-slate-800 pt-3 text-xs font-bold">
                    <a href="https://github.com/Vonnnnnnnnn05/Healthworker-Patient-System" target="_blank"
                      rel="noopener noreferrer"
                      class="text-slate-700 dark:text-slate-300 hover:text-blue-600 dark:hover:text-blue-400 transition-colors">
                      GitHub Repository ↗
                    </a>
                    <a href="http://barangay.vongarces.tech/" target="_blank" rel="noopener noreferrer"
                      class="inline-flex items-center gap-1.5 text-emerald-700 dark:text-emerald-300 hover:underline">
                      <span class="h-1.5 w-1.5 rounded-full bg-emerald-500" aria-hidden="true"></span>
                      Live demo ↗
                    </a>
                  </div>
                </div>
              </article>
            </div>

            <!-- Slide 5: RecoSystem (Job Recommendation System) -->
            <div class="project-slide w-full px-0.5" aria-hidden="true">
              <article
                class="grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-8 items-center rounded-lg border border-slate-200 dark:border-slate-800 bg-slate-50/70 dark:bg-slate-900/50 p-5 sm:p-6 transition-all duration-500 ease-out hover:border-blue-300 dark:hover:border-blue-800 hover:shadow-md">
                <a href="https://jobreco.vongarces.tech/" target="_blank" rel="noopener noreferrer"
                  title="View live RecoSystem Job Recommendation System"
                  class="lg:col-span-6 group block overflow-hidden rounded-md border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-950">
                  <div
                    class="flex items-center justify-between border-b border-slate-200 dark:border-slate-800 bg-slate-100/80 dark:bg-slate-900 px-3 py-2">
                    <div class="flex items-center gap-1.5" aria-hidden="true">
                      <span class="h-2 w-2 rounded-full bg-slate-300 dark:bg-slate-600"></span>
                      <span class="h-2 w-2 rounded-full bg-slate-300 dark:bg-slate-600"></span>
                      <span class="h-2 w-2 rounded-full bg-slate-300 dark:bg-slate-600"></span>
                    </div>
                    <span
                      class="inline-flex items-center gap-1.5 rounded-full bg-emerald-500/10 border border-emerald-500/20 px-2 py-0.5 text-[10px] font-bold tracking-wider uppercase text-emerald-700 dark:text-emerald-300">
                      <span class="h-1.5 w-1.5 rounded-full bg-emerald-500" aria-hidden="true"></span>
                      Live Demo
                    </span>
                  </div>
                  <div class="w-full overflow-hidden bg-white dark:bg-slate-950">
                    <img src="{{ asset('images/jobreco.jpg') }}" width="1024" height="474" loading="lazy"
                      class="w-full h-auto block object-contain transition-transform duration-700 ease-out group-hover:scale-[1.02]"
                      alt="RecoSystem Skill-Based Job Recommendation System">
                  </div>
                </a>

                <div class="lg:col-span-6 flex flex-col">
                  <div
                    class="flex items-center justify-between text-[11px] font-bold tracking-[0.12em] uppercase text-slate-500 dark:text-slate-400">
                    <span>05</span>
                    <span>Job Matching &amp; Recruitment</span>
                  </div>
                  <h3 class="mt-1.5 text-xl font-bold tracking-tight text-slate-900 dark:text-white m-0">
                    RecoSystem Job Matching
                  </h3>
                  <p class="mt-2 text-sm text-slate-600 dark:text-slate-300 leading-relaxed m-0">
                    Skill-based job recommendation platform connecting applicants with hiring companies and built-in
                    interview scheduling.
                  </p>

                  <dl class="mt-4 space-y-2.5 border-t border-slate-200 dark:border-slate-800 pt-3.5 text-xs">
                    <div>
                      <dt class="font-bold tracking-wider uppercase text-slate-500 dark:text-slate-400">Problem</dt>
                      <dd class="mt-0.5 text-slate-600 dark:text-slate-300 leading-relaxed m-0">
                        Job seekers and employers spent too much time sorting through mismatched listings and
                        disconnected interview threads.
                      </dd>
                    </div>
                    <div>
                      <dt class="font-bold tracking-wider uppercase text-slate-500 dark:text-slate-400">Solution</dt>
                      <dd class="mt-0.5 text-slate-600 dark:text-slate-300 leading-relaxed m-0">
                        Built a full-stack PHP &amp; MySQL recruitment portal matching candidate skills to open roles
                        with streamlined applications.
                      </dd>
                    </div>
                    <div>
                      <dt class="font-bold tracking-wider uppercase text-slate-500 dark:text-slate-400">Key Features
                      </dt>
                      <dd class="mt-0.5 text-slate-600 dark:text-slate-300 leading-relaxed m-0">
                        Skill-based matching &middot; Employer &amp; applicant portals &middot; Interview scheduling
                      </dd>
                    </div>
                  </dl>

                  <div class="mt-4 flex flex-wrap gap-1.5">
                    <span
                      class="rounded border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800/70 px-2 py-0.5 text-[11px] font-semibold text-slate-700 dark:text-slate-300">PHP</span>
                    <span
                      class="rounded border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800/70 px-2 py-0.5 text-[11px] font-semibold text-slate-700 dark:text-slate-300">MySQL</span>
                    <span
                      class="rounded border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800/70 px-2 py-0.5 text-[11px] font-semibold text-slate-700 dark:text-slate-300">JavaScript</span>
                    <span
                      class="rounded border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800/70 px-2 py-0.5 text-[11px] font-semibold text-slate-700 dark:text-slate-300">AWS
                      EC2</span>
                  </div>

                  <div
                    class="mt-4 flex items-center justify-between border-t border-slate-200 dark:border-slate-800 pt-3 text-xs font-bold">
                    <a href="https://github.com/Vonnnnnnnnn05" target="_blank" rel="noopener noreferrer"
                      class="text-slate-700 dark:text-slate-300 hover:text-blue-600 dark:hover:text-blue-400 transition-colors">
                      GitHub Profile ↗
                    </a>
                    <a href="https://jobreco.vongarces.tech/" target="_blank" rel="noopener noreferrer"
                      class="inline-flex items-center gap-1.5 text-emerald-700 dark:text-emerald-300 hover:underline">
                      <span class="h-1.5 w-1.5 rounded-full bg-emerald-500" aria-hidden="true"></span>
                      Live demo ↗
                    </a>
                  </div>
                </div>
              </article>
            </div>

            <!-- Slide 6: VPS Deployment Notebook -->
            <div class="project-slide w-full px-0.5" aria-hidden="true">
              <article
                class="grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-8 items-center rounded-lg border border-slate-200 dark:border-slate-800 bg-slate-50/70 dark:bg-slate-900/50 p-5 sm:p-6 transition-all duration-500 ease-out hover:border-blue-300 dark:hover:border-blue-800 hover:shadow-md">
                <a href="https://deploymentnotes-xi.vercel.app/" target="_blank" rel="noopener noreferrer"
                  title="View live VPS Deployment Notebook"
                  class="lg:col-span-6 group block overflow-hidden rounded-md border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-950">
                  <div
                    class="flex items-center justify-between border-b border-slate-200 dark:border-slate-800 bg-slate-100/80 dark:bg-slate-900 px-3 py-2">
                    <div class="flex items-center gap-1.5" aria-hidden="true">
                      <span class="h-2 w-2 rounded-full bg-slate-300 dark:bg-slate-600"></span>
                      <span class="h-2 w-2 rounded-full bg-slate-300 dark:bg-slate-600"></span>
                      <span class="h-2 w-2 rounded-full bg-slate-300 dark:bg-slate-600"></span>
                    </div>
                    <span
                      class="inline-flex items-center gap-1.5 rounded-full bg-emerald-500/10 border border-emerald-500/20 px-2 py-0.5 text-[10px] font-bold tracking-wider uppercase text-emerald-700 dark:text-emerald-300">
                      <span class="h-1.5 w-1.5 rounded-full bg-emerald-500" aria-hidden="true"></span>
                      Live Docs
                    </span>
                  </div>
                  <div class="w-full overflow-hidden bg-white dark:bg-slate-950">
                    <img src="{{ asset('images/deploymentnotes.jpg') }}" width="1024" height="517" loading="lazy"
                      class="w-full h-auto block object-contain transition-transform duration-700 ease-out group-hover:scale-[1.02]"
                      alt="VPS Deployment Notebook Documentation">
                  </div>
                </a>

                <div class="lg:col-span-6 flex flex-col">
                  <div
                    class="flex items-center justify-between text-[11px] font-bold tracking-[0.12em] uppercase text-slate-500 dark:text-slate-400">
                    <span>06</span>
                    <span>DevOps &amp; VPS Documentation</span>
                  </div>
                  <h3 class="mt-1.5 text-xl font-bold tracking-tight text-slate-900 dark:text-white m-0">
                    VPS Deployment Notebook
                  </h3>
                  <p class="mt-2 text-sm text-slate-600 dark:text-slate-300 leading-relaxed m-0">
                    Step-by-step technical documentation built from my hands-on Ubuntu VPS learning—covering SSH setup,
                    Nginx server blocks, MySQL, DNS, and free Certbot SSL.
                  </p>

                  <dl class="mt-4 space-y-2.5 border-t border-slate-200 dark:border-slate-800 pt-3.5 text-xs">
                    <div>
                      <dt class="font-bold tracking-wider uppercase text-slate-500 dark:text-slate-400">Problem</dt>
                      <dd class="mt-0.5 text-slate-600 dark:text-slate-300 leading-relaxed m-0">
                        Deploying PHP &amp; MySQL apps to a fresh Ubuntu server involves scattered CLI commands,
                        permissions, and Nginx configs that are easy to forget.
                      </dd>
                    </div>
                    <div>
                      <dt class="font-bold tracking-wider uppercase text-slate-500 dark:text-slate-400">Solution</dt>
                      <dd class="mt-0.5 text-slate-600 dark:text-slate-300 leading-relaxed m-0">
                        Organized my VPS deployment workflow into a searchable 10-chapter notebook with color-coded
                        terminal, SQL, Nginx, and PHP references.
                      </dd>
                    </div>
                    <div>
                      <dt class="font-bold tracking-wider uppercase text-slate-500 dark:text-slate-400">Key Features
                      </dt>
                      <dd class="mt-0.5 text-slate-600 dark:text-slate-300 leading-relaxed m-0">
                        10-chapter guide &middot; Instant command search &middot; Personal server notes &middot; SSL
                        &amp; DNS setup
                      </dd>
                    </div>
                  </dl>

                  <div class="mt-4 flex flex-wrap gap-1.5">
                    <span
                      class="rounded border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800/70 px-2 py-0.5 text-[11px] font-semibold text-slate-700 dark:text-slate-300">Ubuntu
                      VPS</span>
                    <span
                      class="rounded border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800/70 px-2 py-0.5 text-[11px] font-semibold text-slate-700 dark:text-slate-300">Nginx</span>
                    <span
                      class="rounded border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800/70 px-2 py-0.5 text-[11px] font-semibold text-slate-700 dark:text-slate-300">MySQL</span>
                    <span
                      class="rounded border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800/70 px-2 py-0.5 text-[11px] font-semibold text-slate-700 dark:text-slate-300">Vercel</span>
                  </div>

                  <div
                    class="mt-4 flex items-center justify-between border-t border-slate-200 dark:border-slate-800 pt-3 text-xs font-bold">
                    <a href="https://github.com/Vonnnnnnnnn05" target="_blank" rel="noopener noreferrer"
                      class="text-slate-700 dark:text-slate-300 hover:text-blue-600 dark:hover:text-blue-400 transition-colors">
                      GitHub Profile ↗
                    </a>
                    <a href="https://deploymentnotes-xi.vercel.app/" target="_blank" rel="noopener noreferrer"
                      class="inline-flex items-center gap-1.5 text-emerald-700 dark:text-emerald-300 hover:underline">
                      <span class="h-1.5 w-1.5 rounded-full bg-emerald-500" aria-hidden="true"></span>
                      Live demo ↗
                    </a>
                  </div>
                </div>
              </article>
            </div>

            <!-- Slide 7: UP Cebu TTBDO Website (OJT Task) -->
            <div class="project-slide w-full px-0.5" aria-hidden="true">
              <article
                class="grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-8 items-center rounded-lg border border-slate-200 dark:border-slate-800 bg-slate-50/70 dark:bg-slate-900/50 p-5 sm:p-6 transition-all duration-500 ease-out hover:border-blue-300 dark:hover:border-blue-800 hover:shadow-md">
                <a href="https://upttbdo.vonessonvergara.me/" target="_blank" rel="noopener noreferrer"
                  title="View live UP Cebu TTBDO Website"
                  class="lg:col-span-6 group block overflow-hidden rounded-md border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-950">
                  <div
                    class="flex items-center justify-between border-b border-slate-200 dark:border-slate-800 bg-slate-100/80 dark:bg-slate-900 px-3 py-2">
                    <div class="flex items-center gap-1.5" aria-hidden="true">
                      <span class="h-2 w-2 rounded-full bg-slate-300 dark:bg-slate-600"></span>
                      <span class="h-2 w-2 rounded-full bg-slate-300 dark:bg-slate-600"></span>
                      <span class="h-2 w-2 rounded-full bg-slate-300 dark:bg-slate-600"></span>
                    </div>
                    <span
                      class="inline-flex items-center gap-1.5 rounded-full bg-emerald-500/10 border border-emerald-500/20 px-2 py-0.5 text-[10px] font-bold tracking-wider uppercase text-emerald-700 dark:text-emerald-300">
                      <span class="h-1.5 w-1.5 rounded-full bg-emerald-500" aria-hidden="true"></span>
                      Live Demo
                    </span>
                  </div>
                  <div class="w-full overflow-hidden bg-white dark:bg-slate-950">
                    <img src="{{ asset('images/upttbdo.jpg') }}" width="1024" height="476" loading="lazy"
                      class="w-full h-auto block object-contain transition-transform duration-700 ease-out group-hover:scale-[1.02]"
                      alt="UP Cebu TTBDO Official Portal">
                  </div>
                </a>

                <div class="lg:col-span-6 flex flex-col">
                  <div
                    class="flex items-center justify-between text-[11px] font-bold tracking-[0.12em] uppercase text-slate-500 dark:text-slate-400">
                    <span>07</span>
                    <span>OJT Project &middot; UP Cebu</span>
                  </div>
                  <h3 class="mt-1.5 text-xl font-bold tracking-tight text-slate-900 dark:text-white m-0">
                    UP Cebu TTBDO Web Portal
                  </h3>
                  <p class="mt-2 text-sm text-slate-600 dark:text-slate-300 leading-relaxed m-0">
                    Official web portal developed as my OJT task for the UP Cebu Technology Transfer and Business
                    Development Office, connecting university research with industry and community partners.
                  </p>

                  <dl class="mt-4 space-y-2.5 border-t border-slate-200 dark:border-slate-800 pt-3.5 text-xs">
                    <div>
                      <dt class="font-bold tracking-wider uppercase text-slate-500 dark:text-slate-400">Problem</dt>
                      <dd class="mt-0.5 text-slate-600 dark:text-slate-300 leading-relaxed m-0">
                        Research programs, upcoming events, and technology transfer initiatives needed a dedicated,
                        accessible web presence for industry and community stakeholders.
                      </dd>
                    </div>
                    <div>
                      <dt class="font-bold tracking-wider uppercase text-slate-500 dark:text-slate-400">Solution</dt>
                      <dd class="mt-0.5 text-slate-600 dark:text-slate-300 leading-relaxed m-0">
                        Designed and deployed an institutional portal featuring UP Cebu branding, structured program
                        &amp; event navigation, news updates, and site search.
                      </dd>
                    </div>
                    <div>
                      <dt class="font-bold tracking-wider uppercase text-slate-500 dark:text-slate-400">Key Features
                      </dt>
                      <dd class="mt-0.5 text-slate-600 dark:text-slate-300 leading-relaxed m-0">
                        Programs directory &middot; News &amp; events &middot; Site search &middot; Responsive UP Cebu
                        branding
                      </dd>
                    </div>
                  </dl>

                  <div class="mt-4 flex flex-wrap gap-1.5">
                    <span
                      class="rounded border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800/70 px-2 py-0.5 text-[11px] font-semibold text-slate-700 dark:text-slate-300">OJT
                      Task</span>
                    <span
                      class="rounded border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800/70 px-2 py-0.5 text-[11px] font-semibold text-slate-700 dark:text-slate-300">PHP</span>
                    <span
                      class="rounded border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800/70 px-2 py-0.5 text-[11px] font-semibold text-slate-700 dark:text-slate-300">JavaScript</span>
                    <span
                      class="rounded border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800/70 px-2 py-0.5 text-[11px] font-semibold text-slate-700 dark:text-slate-300">Nginx</span>
                  </div>

                  <div
                    class="mt-4 flex items-center justify-between border-t border-slate-200 dark:border-slate-800 pt-3 text-xs font-bold">
                    <a href="https://github.com/Vonnnnnnnnn05" target="_blank" rel="noopener noreferrer"
                      class="text-slate-700 dark:text-slate-300 hover:text-blue-600 dark:hover:text-blue-400 transition-colors">
                      GitHub Profile ↗
                    </a>
                    <a href="https://upttbdo.vonessonvergara.me/" target="_blank" rel="noopener noreferrer"
                      class="inline-flex items-center gap-1.5 text-emerald-700 dark:text-emerald-300 hover:underline">
                      <span class="h-1.5 w-1.5 rounded-full bg-emerald-500" aria-hidden="true"></span>
                      Live demo ↗
                    </a>
                  </div>
                </div>
              </article>
            </div>
          </div>
        </div>

        <!-- Carousel Controls & Dots -->
        <div class="mt-5 flex items-center justify-center gap-3">
          <button type="button" id="projects-prev" aria-label="Previous project"
            class="inline-flex h-8 w-8 items-center justify-center rounded-full border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900 text-slate-700 dark:text-slate-200 transition-colors hover:border-blue-500 hover:text-blue-600 dark:hover:text-blue-400 cursor-pointer">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.25"
              stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
              <polyline points="15 18 9 12 15 6"></polyline>
            </svg>
          </button>

          <div id="projects-dots" class="flex items-center justify-center gap-2" role="tablist"
            aria-label="Select featured project">
            <button type="button" data-slide="0" aria-label="Project 1" aria-selected="true"
              class="h-2 w-6 rounded-full bg-blue-600 dark:bg-blue-400 transition-all duration-300 cursor-pointer"></button>
            <button type="button" data-slide="1" aria-label="Project 2" aria-selected="false"
              class="h-2 w-2 rounded-full bg-slate-300 dark:bg-slate-700 transition-all duration-300 cursor-pointer"></button>
            <button type="button" data-slide="2" aria-label="Project 3" aria-selected="false"
              class="h-2 w-2 rounded-full bg-slate-300 dark:bg-slate-700 transition-all duration-300 cursor-pointer"></button>
            <button type="button" data-slide="3" aria-label="Project 4" aria-selected="false"
              class="h-2 w-2 rounded-full bg-slate-300 dark:bg-slate-700 transition-all duration-300 cursor-pointer"></button>
            <button type="button" data-slide="4" aria-label="Project 5" aria-selected="false"
              class="h-2 w-2 rounded-full bg-slate-300 dark:bg-slate-700 transition-all duration-300 cursor-pointer"></button>
            <button type="button" data-slide="5" aria-label="Project 6" aria-selected="false"
              class="h-2 w-2 rounded-full bg-slate-300 dark:bg-slate-700 transition-all duration-300 cursor-pointer"></button>
            <button type="button" data-slide="6" aria-label="Project 7" aria-selected="false"
              class="h-2 w-2 rounded-full bg-slate-300 dark:bg-slate-700 transition-all duration-300 cursor-pointer"></button>
          </div>

          <button type="button" id="projects-next" aria-label="Next project"
            class="inline-flex h-8 w-8 items-center justify-center rounded-full border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900 text-slate-700 dark:text-slate-200 transition-colors hover:border-blue-500 hover:text-blue-600 dark:hover:text-blue-400 cursor-pointer">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.25"
              stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
              <polyline points="9 18 15 12 9 6"></polyline>
            </svg>
          </button>
        </div>
      </div>

      <!-- Additional Systems & Domains Index -->
      <div class="mt-14 border-t border-slate-200 dark:border-slate-800 pt-10">
        <div class="flex flex-col md:flex-row md:items-baseline md:justify-between gap-3 mb-8">
          <div class="text-xs font-bold tracking-[0.14em] uppercase text-blue-600 dark:text-blue-400">More Repositories
            &amp; Live Domains (100+ Total)</div>
          <p class="text-sm text-slate-600 dark:text-slate-400 m-0">
            Enterprise POS/inventory systems, API integrations, IoT prototypes, and hosted web applications.
          </p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
          <div class="work-group">
            <h3>Web &amp; API Systems</h3>
            <a href="https://github.com/Vonnnnnnnnn05/CodeIgnighter4-Crud" target="_blank"
              rel="noopener noreferrer"><span>Product Management System</span><small>CodeIgniter 4 ·
                MySQL</small><b>↗</b></a>
            <a href="https://github.com/Vonnnnnnnnn05/Weather-API-Integration" target="_blank"
              rel="noopener noreferrer"><span>Weather &amp; API Integrations</span><small>REST API ·
                JSON</small><b>↗</b></a>
            <a href="https://github.com/Vonnnnnnnnn05/Boarding-House-V2" target="_blank"
              rel="noopener noreferrer"><span>Boarding House Billing</span><small>PHP · MySQL ·
                Bootstrap</small><b>↗</b></a>
            <a href="https://github.com/Vonnnnnnnnn05/Healthworker-Patient-System" target="_blank"
              rel="noopener noreferrer"><span>Barangay Health &amp; Patient</span><small>PHP · MySQL</small><b>↗</b></a>
            <a href="https://github.com/Vonnnnnnnnn05/cosmetics-Inventory-Management-System" target="_blank"
              rel="noopener noreferrer"><span>POS &amp; Inventory Tracking</span><small>PHP · Barcode ·
                Chart.js</small><b>↗</b></a>
          </div>

          <div class="work-group">
            <h3>IoT, RFID &amp; Hardware</h3>
            <a href="https://github.com/Vonnnnnnnnn05/RFID-ATTENDANCE-WITH-WEB-UI-AND-DATABASE" target="_blank"
              rel="noopener noreferrer"><span>RFID Attendance System</span><small>Arduino · RFID ·
                MySQL</small><b>↗</b></a>
            <a href="https://github.com/Vonnnnnnnnn05/Motion-Detector-with-Web-Based-UI-and-Database" target="_blank"
              rel="noopener noreferrer"><span>Motion Detector Web UI</span><small>Arduino · PIR ·
                MySQL</small><b>↗</b></a>
            <a href="https://github.com/Vonnnnnnnnn05/Security-System-Using-Keypad-with-Web-UI-and-Database"
              target="_blank" rel="noopener noreferrer"><span>Keypad Security System</span><small>Arduino · Keypad ·
                MySQL</small><b>↗</b></a>
            <a href="https://github.com/Vonnnnnnnnn05/LDR-System-with-Web-UI-and-Database" target="_blank"
              rel="noopener noreferrer"><span>LDR Sensor Monitoring</span><small>Arduino · LDR ·
                MySQL</small><b>↗</b></a>
            <a href="https://github.com/Vonnnnnnnnn05/Arduino-Reaction-Time-Game-With-Web-UI-and-Database"
              target="_blank" rel="noopener noreferrer"><span>Reaction Time Telemetry</span><small>Arduino · Web UI ·
                MySQL</small><b>↗</b></a>
          </div>

          <div class="work-group">
            <h3>Live Hosted Domains</h3>
            <a href="https://scholarship.vonessonvergara.me/" target="_blank"
              rel="noopener noreferrer"><span>scholarship.vonessonvergara.me</span><small>Live · PHP · MySQL ·
                Azure</small><b>↗</b></a>
            <a href="https://dentaflow.vonessonvergara.me/" target="_blank"
              rel="noopener noreferrer"><span>dentaflow.vonessonvergara.me</span><small>Live · PHP · Nginx ·
                Azure</small><b>↗</b></a>
            <a href="https://carwash.vongarces.tech/" target="_blank"
              rel="noopener noreferrer"><span>carwash.vongarces.tech</span><small>Live · PHP · MySQL · AWS
                EC2</small><b>↗</b></a>
            <a href="http://barangay.vongarces.tech/" target="_blank"
              rel="noopener noreferrer"><span>barangay.vongarces.tech</span><small>Live · PHP · MySQL · AWS
                EC2</small><b>↗</b></a>
            <a href="https://jobreco.vongarces.tech/" target="_blank"
              rel="noopener noreferrer"><span>jobreco.vongarces.tech</span><small>Live · PHP · MySQL · AWS
                EC2</small><b>↗</b></a>
            <a href="https://deploymentnotes-xi.vercel.app/" target="_blank"
              rel="noopener noreferrer"><span>deploymentnotes-xi.vercel.app</span><small>Docs · Ubuntu · Nginx ·
                Vercel</small><b>↗</b></a>
            <a href="https://upttbdo.vonessonvergara.me/" target="_blank"
              rel="noopener noreferrer"><span>upttbdo.vonessonvergara.me</span><small>OJT · UP Cebu
                TTBDO</small><b>↗</b></a>
            <a href="https://vonessonvergara.me/" target="_blank"
              rel="noopener noreferrer"><span>vonessonvergara.me</span><small>Portfolio · AWS EC2 ·
                Nginx</small><b>↗</b></a>
          </div>
        </div>
      </div>

      <!-- Live GitHub Contributions Calendar -->
      <div class="mt-14 border-t border-slate-200 dark:border-slate-800 pt-10"
        aria-label="GitHub contribution activity">
        <div class="flex flex-col lg:flex-row lg:items-start gap-6">
          <div class="flex-1 min-w-0">
            <div class="flex flex-wrap items-center justify-between gap-3 mb-3">
              <h3 class="calendar-headline text-base sm:text-lg font-bold text-slate-900 dark:text-white m-0">
                <span id="github-total-contributions">{{ $githubData['totals']['2026'] ?? '—' }}</span> contributions in
                <span id="github-selected-year">2026</span>
              </h3>
            </div>

            <div
              class="rounded-lg border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900/60 p-4 sm:p-5">
              <div id="calendar-scroll-wrapper" class="calendar-scroll-wrapper">
                <div id="calendar-stage" class="calendar-stage">
                  <p class="calendar-skeleton">Loading GitHub contributions…</p>
                </div>
              </div>
              <div class="calendar-footer mt-4 pt-3 border-t border-slate-200 dark:border-slate-800">
                <a class="calendar-info-link" href="https://github.com/Vonnnnnnnnn05" target="_blank"
                  rel="noopener noreferrer">github.com/Vonnnnnnnnn05 ↗</a>
                <div class="calendar-legend" aria-label="Contribution intensity legend">
                  <span class="legend-text">Less</span>
                  <span class="legend-cell level-0" aria-hidden="true"></span>
                  <span class="legend-cell level-1" aria-hidden="true"></span>
                  <span class="legend-cell level-2" aria-hidden="true"></span>
                  <span class="legend-cell level-3" aria-hidden="true"></span>
                  <span class="legend-cell level-4" aria-hidden="true"></span>
                  <span class="legend-text">More</span>
                </div>
              </div>
            </div>
          </div>

          <!-- Year Selector Sidebar -->
          <div class="flex lg:flex-col gap-2 shrink-0 lg:pt-9" role="tablist" aria-label="Select contribution year">
            <button type="button" class="year-btn active" data-year="2026" aria-selected="true">2026</button>
            <button type="button" class="year-btn" data-year="2025" aria-selected="false">2025</button>
            <button type="button" class="year-btn" data-year="2024" aria-selected="false">2024</button>
          </div>
        </div>
      </div>

      <script id="github-initial-data" type="application/json">@json($githubData ?? null)</script>
    </section>

    <!-- F. Cloud & DevOps Section -->
    <section id="cloud-devops"
      class="shell section reveal border-t border-slate-200 dark:border-slate-800 py-16 md:py-20">
      <div class="flex flex-col md:flex-row md:items-baseline md:justify-between gap-4 mb-10">
        <div>
          <div class="text-xs font-bold tracking-[0.14em] uppercase text-blue-600 dark:text-blue-400">04 / Cloud &amp;
            DevOps</div>
          <h2 class="mt-2 text-2xl sm:text-3xl font-bold tracking-tight text-slate-900 dark:text-white m-0">
            Infrastructure, Linux Servers &amp; Application Deployment
          </h2>
        </div>
        <p class="max-w-md text-sm text-slate-600 dark:text-slate-400 m-0">
          Hands-on deployment, server administration, and container workflows from my Cloud &amp; DevOps practice.
        </p>
      </div>

      <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <article
          class="rounded-lg border border-slate-200 dark:border-slate-800 bg-slate-50/70 dark:bg-slate-900/50 p-6">
          <p class="text-[11px] font-bold tracking-[0.14em] uppercase text-blue-600 dark:text-blue-400 m-0">
            CLOUD HOSTING &amp; LINUX
          </p>
          <h3 class="mt-2 text-base font-bold text-slate-900 dark:text-white m-0">
            AWS EC2, Azure &amp; Ubuntu Server
          </h3>
          <p class="mt-2.5 text-sm text-slate-600 dark:text-slate-300 leading-relaxed m-0">
            Hosted and maintained client and personal web applications on cloud virtual machines. Administered remote
            servers via SSH and Linux CLI, managed services, and configured DNS / A records for custom domains.
          </p>
          <div class="mt-4 flex flex-wrap gap-1.5">
            <span
              class="rounded border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800/70 px-2 py-0.5 text-[11px] font-semibold text-slate-700 dark:text-slate-300">AWS
              EC2</span>
            <span
              class="rounded border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800/70 px-2 py-0.5 text-[11px] font-semibold text-slate-700 dark:text-slate-300">Azure</span>
            <span
              class="rounded border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800/70 px-2 py-0.5 text-[11px] font-semibold text-slate-700 dark:text-slate-300">SSH</span>
            <span
              class="rounded border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800/70 px-2 py-0.5 text-[11px] font-semibold text-slate-700 dark:text-slate-300">DNS</span>
          </div>
        </article>

        <article
          class="rounded-lg border border-slate-200 dark:border-slate-800 bg-slate-50/70 dark:bg-slate-900/50 p-6">
          <p class="text-[11px] font-bold tracking-[0.14em] uppercase text-blue-600 dark:text-blue-400 m-0">
            WEB SERVERS &amp; RUNTIME
          </p>
          <h3 class="mt-2 text-base font-bold text-slate-900 dark:text-white m-0">
            Nginx, PHP-FPM &amp; Git Workflows
          </h3>
          <p class="mt-2.5 text-sm text-slate-600 dark:text-slate-300 leading-relaxed m-0">
            Configured Nginx virtual hosts, reverse proxies, and PHP-FPM pools for dynamic PHP/Laravel applications.
            Managed production updates via Git repository cloning and pulls, Composer dependencies, and environment
            configs.
          </p>
          <div class="mt-4 flex flex-wrap gap-1.5">
            <span
              class="rounded border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800/70 px-2 py-0.5 text-[11px] font-semibold text-slate-700 dark:text-slate-300">Nginx</span>
            <span
              class="rounded border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800/70 px-2 py-0.5 text-[11px] font-semibold text-slate-700 dark:text-slate-300">PHP-FPM</span>
            <span
              class="rounded border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800/70 px-2 py-0.5 text-[11px] font-semibold text-slate-700 dark:text-slate-300">Git</span>
            <span
              class="rounded border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800/70 px-2 py-0.5 text-[11px] font-semibold text-slate-700 dark:text-slate-300">Composer</span>
          </div>
        </article>

        <article
          class="rounded-lg border border-slate-200 dark:border-slate-800 bg-slate-50/70 dark:bg-slate-900/50 p-6">
          <p class="text-[11px] font-bold tracking-[0.14em] uppercase text-blue-600 dark:text-blue-400 m-0">
            CONTAINERS &amp; DATABASES
          </p>
          <h3 class="mt-2 text-base font-bold text-slate-900 dark:text-white m-0">
            Docker Compose &amp; Multi-Service Stacks
          </h3>
          <p class="mt-2.5 text-sm text-slate-600 dark:text-slate-300 leading-relaxed m-0">
            Built and ran multi-service containerized application environments, including Nginx and MySQL, using Docker
            Compose to eliminate local XAMPP dependencies and keep development and deployment consistent.
          </p>
          <div class="mt-4 flex flex-wrap gap-1.5">
            <span
              class="rounded border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800/70 px-2 py-0.5 text-[11px] font-semibold text-slate-700 dark:text-slate-300">Docker</span>
            <span
              class="rounded border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800/70 px-2 py-0.5 text-[11px] font-semibold text-slate-700 dark:text-slate-300">Docker
              Compose</span>
            <span
              class="rounded border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800/70 px-2 py-0.5 text-[11px] font-semibold text-slate-700 dark:text-slate-300">MySQL</span>
          </div>
        </article>
      </div>

      <!-- Verified cPanel University Certifications -->
      <div class="mt-12 border-t border-slate-200 dark:border-slate-800 pt-10">
        <div class="flex flex-col md:flex-row md:items-baseline md:justify-between gap-3 mb-6">
          <div class="text-xs font-bold tracking-[0.14em] uppercase text-slate-900 dark:text-white">
            Verified Certifications &middot; cPanel &amp; Plesk University (13)
          </div>
          <p class="text-sm text-slate-600 dark:text-slate-400 m-0">
            Server administration, security, LiteSpeed web servers, and automated backup credentials.
          </p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
          <a href="https://university.cpanel.net/certificate/3db86c9b-6c39-4023-aff8-b6ce52093bdb/" target="_blank"
            rel="noopener noreferrer"
            class="group flex flex-col justify-between rounded-lg border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-950 p-4 transition-all duration-300 hover:border-slate-900 dark:hover:border-white hover:shadow-sm">
            <div>
              <div
                class="flex items-center justify-between gap-2 text-[11px] font-bold tracking-wider uppercase text-slate-500 dark:text-slate-400">
                <span>cPanel University</span>
                <span>2026-12-27</span>
              </div>
              <h3 class="mt-1.5 text-sm font-bold text-slate-900 dark:text-white m-0">
                cPanel &amp; WHM System Administrator I
              </h3>
            </div>
            <div
              class="mt-3 flex items-center justify-between border-t border-slate-200 dark:border-slate-800 pt-2.5 text-[11px] text-slate-500 dark:text-slate-400">
              <span class="font-mono truncate pr-2">ID: 3db86c9b-6c39-4023-aff8-b6ce52093bdb</span>
              <span class="shrink-0 font-bold text-slate-900 dark:text-white">Verify ↗</span>
            </div>
          </a>

          <a href="https://university.cpanel.net/certificate/5a64f43d-df26-4a8a-ac16-3f97af47bbc8/" target="_blank"
            rel="noopener noreferrer"
            class="group flex flex-col justify-between rounded-lg border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-950 p-4 transition-all duration-300 hover:border-slate-900 dark:hover:border-white hover:shadow-sm">
            <div>
              <div
                class="flex items-center justify-between gap-2 text-[11px] font-bold tracking-wider uppercase text-slate-500 dark:text-slate-400">
                <span>cPanel University</span>
                <span>2026-12-27</span>
              </div>
              <h3 class="mt-1.5 text-sm font-bold text-slate-900 dark:text-white m-0">
                cPanel &amp; WHM System Administrator II
              </h3>
            </div>
            <div
              class="mt-3 flex items-center justify-between border-t border-slate-200 dark:border-slate-800 pt-2.5 text-[11px] text-slate-500 dark:text-slate-400">
              <span class="font-mono truncate pr-2">ID: 5a64f43d-df26-4a8a-ac16-3f97af47bbc8</span>
              <span class="shrink-0 font-bold text-slate-900 dark:text-white">Verify ↗</span>
            </div>
          </a>

          <a href="https://university.cpanel.net/certificate/a3cc5611-88bb-4ed6-98fc-7cce6fa7f4de/" target="_blank"
            rel="noopener noreferrer"
            class="group flex flex-col justify-between rounded-lg border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-950 p-4 transition-all duration-300 hover:border-slate-900 dark:hover:border-white hover:shadow-sm">
            <div>
              <div
                class="flex items-center justify-between gap-2 text-[11px] font-bold tracking-wider uppercase text-slate-500 dark:text-slate-400">
                <span>cPanel University</span>
                <span>2026-12-27</span>
              </div>
              <h3 class="mt-1.5 text-sm font-bold text-slate-900 dark:text-white m-0">
                cPanel Professional
              </h3>
            </div>
            <div
              class="mt-3 flex items-center justify-between border-t border-slate-200 dark:border-slate-800 pt-2.5 text-[11px] text-slate-500 dark:text-slate-400">
              <span class="font-mono truncate pr-2">ID: a3cc5611-88bb-4ed6-98fc-7cce6fa7f4de</span>
              <span class="shrink-0 font-bold text-slate-900 dark:text-white">Verify ↗</span>
            </div>
          </a>

          <a href="https://university.cpanel.net/certificate/f22a8b36-b016-423b-8de3-7abc5e703fcf/" target="_blank"
            rel="noopener noreferrer"
            class="group flex flex-col justify-between rounded-lg border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-950 p-4 transition-all duration-300 hover:border-slate-900 dark:hover:border-white hover:shadow-sm">
            <div>
              <div
                class="flex items-center justify-between gap-2 text-[11px] font-bold tracking-wider uppercase text-slate-500 dark:text-slate-400">
                <span>cPanel University</span>
                <span>2026-12-28</span>
              </div>
              <h3 class="mt-1.5 text-sm font-bold text-slate-900 dark:text-white m-0">
                Imunify360
              </h3>
            </div>
            <div
              class="mt-3 flex items-center justify-between border-t border-slate-200 dark:border-slate-800 pt-2.5 text-[11px] text-slate-500 dark:text-slate-400">
              <span class="font-mono truncate pr-2">ID: f22a8b36-b016-423b-8de3-7abc5e703fcf</span>
              <span class="shrink-0 font-bold text-slate-900 dark:text-white">Verify ↗</span>
            </div>
          </a>

          <a href="https://university.cpanel.net/certificate/d6c91e08-ebc8-4455-950e-ec9f9b4a1132/" target="_blank"
            rel="noopener noreferrer"
            class="group flex flex-col justify-between rounded-lg border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-950 p-4 transition-all duration-300 hover:border-slate-900 dark:hover:border-white hover:shadow-sm">
            <div>
              <div
                class="flex items-center justify-between gap-2 text-[11px] font-bold tracking-wider uppercase text-slate-500 dark:text-slate-400">
                <span>cPanel University</span>
                <span>2026-12-28</span>
              </div>
              <h3 class="mt-1.5 text-sm font-bold text-slate-900 dark:text-white m-0">
                LiteSpeed
              </h3>
            </div>
            <div
              class="mt-3 flex items-center justify-between border-t border-slate-200 dark:border-slate-800 pt-2.5 text-[11px] text-slate-500 dark:text-slate-400">
              <span class="font-mono truncate pr-2">ID: d6c91e08-ebc8-4455-950e-ec9f9b4a1132</span>
              <span class="shrink-0 font-bold text-slate-900 dark:text-white">Verify ↗</span>
            </div>
          </a>

          <a href="https://university.cpanel.net/certificate/6ecfed25-2a12-428c-8b6b-01c0c0aca8aa/" target="_blank"
            rel="noopener noreferrer"
            class="group flex flex-col justify-between rounded-lg border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-950 p-4 transition-all duration-300 hover:border-slate-900 dark:hover:border-white hover:shadow-sm">
            <div>
              <div
                class="flex items-center justify-between gap-2 text-[11px] font-bold tracking-wider uppercase text-slate-500 dark:text-slate-400">
                <span>cPanel University</span>
                <span>2026-12-28</span>
              </div>
              <h3 class="mt-1.5 text-sm font-bold text-slate-900 dark:text-white m-0">
                JetBackup 5
              </h3>
            </div>
            <div
              class="mt-3 flex items-center justify-between border-t border-slate-200 dark:border-slate-800 pt-2.5 text-[11px] text-slate-500 dark:text-slate-400">
              <span class="font-mono truncate pr-2">ID: 6ecfed25-2a12-428c-8b6b-01c0c0aca8aa</span>
              <span class="shrink-0 font-bold text-slate-900 dark:text-white">Verify ↗</span>
            </div>
          </a>

          <a href="https://university.cpanel.net/certificate/a6acf35f-d887-4b42-9ae3-78baad84aa49/" target="_blank"
            rel="noopener noreferrer"
            class="group flex flex-col justify-between rounded-lg border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-950 p-4 transition-all duration-300 hover:border-slate-900 dark:hover:border-white hover:shadow-sm">
            <div>
              <div
                class="flex items-center justify-between gap-2 text-[11px] font-bold tracking-wider uppercase text-slate-500 dark:text-slate-400">
                <span>cPanel University</span>
                <span>2026-12-28</span>
              </div>
              <h3 class="mt-1.5 text-sm font-bold text-slate-900 dark:text-white m-0">
                cPanel &amp; WHM Sales Professional
              </h3>
            </div>
            <div
              class="mt-3 flex items-center justify-between border-t border-slate-200 dark:border-slate-800 pt-2.5 text-[11px] text-slate-500 dark:text-slate-400">
              <span class="font-mono truncate pr-2">ID: a6acf35f-d887-4b42-9ae3-78baad84aa49</span>
              <span class="shrink-0 font-bold text-slate-900 dark:text-white">Verify ↗</span>
            </div>
          </a>

          <a href="https://university.cpanel.net/certificate/b8136f68-43ce-41b9-b282-816ad649153f/" target="_blank"
            rel="noopener noreferrer"
            class="group flex flex-col justify-between rounded-lg border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-950 p-4 transition-all duration-300 hover:border-slate-900 dark:hover:border-white hover:shadow-sm">
            <div>
              <div
                class="flex items-center justify-between gap-2 text-[11px] font-bold tracking-wider uppercase text-slate-500 dark:text-slate-400">
                <span>cPanel University</span>
                <span>2026-12-28</span>
              </div>
              <h3 class="mt-1.5 text-sm font-bold text-slate-900 dark:text-white m-0">
                WHM Administration
              </h3>
            </div>
            <div
              class="mt-3 flex items-center justify-between border-t border-slate-200 dark:border-slate-800 pt-2.5 text-[11px] text-slate-500 dark:text-slate-400">
              <span class="font-mono truncate pr-2">ID: b8136f68-43ce-41b9-b282-816ad649153f</span>
              <span class="shrink-0 font-bold text-slate-900 dark:text-white">Verify ↗</span>
            </div>
          </a>

          <a href="https://university.plesk.com/certificate/3800e94b-bd85-46a3-b8e8-00d48c2d9750/" target="_blank"
            rel="noopener noreferrer"
            class="group flex flex-col justify-between rounded-lg border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-950 p-4 transition-all duration-300 hover:border-slate-900 dark:hover:border-white hover:shadow-sm">
            <div>
              <div
                class="flex items-center justify-between gap-2 text-[11px] font-bold tracking-wider uppercase text-slate-500 dark:text-slate-400">
                <span>Plesk University</span>
                <span>2026-12-30</span>
              </div>
              <h3 class="mt-1.5 text-sm font-bold text-slate-900 dark:text-white m-0">
                Plesk Obsidian Associate Certification
              </h3>
            </div>
            <div
              class="mt-3 flex items-center justify-between border-t border-slate-200 dark:border-slate-800 pt-2.5 text-[11px] text-slate-500 dark:text-slate-400">
              <span class="font-mono truncate pr-2">ID: 3800e94b-bd85-46a3-b8e8-00d48c2d9750</span>
              <span class="shrink-0 font-bold text-slate-900 dark:text-white">Verify ↗</span>
            </div>
          </a>

          <a href="https://university.plesk.com/certificate/479279c1-3cda-4abb-b059-42f72074688d/" target="_blank"
            rel="noopener noreferrer"
            class="group flex flex-col justify-between rounded-lg border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-950 p-4 transition-all duration-300 hover:border-slate-900 dark:hover:border-white hover:shadow-sm">
            <div>
              <div
                class="flex items-center justify-between gap-2 text-[11px] font-bold tracking-wider uppercase text-slate-500 dark:text-slate-400">
                <span>Plesk University</span>
                <span>2026-12-30</span>
              </div>
              <h3 class="mt-1.5 text-sm font-bold text-slate-900 dark:text-white m-0">
                Plesk Obsidian Professional Certification
              </h3>
            </div>
            <div
              class="mt-3 flex items-center justify-between border-t border-slate-200 dark:border-slate-800 pt-2.5 text-[11px] text-slate-500 dark:text-slate-400">
              <span class="font-mono truncate pr-2">ID: 479279c1-3cda-4abb-b059-42f72074688d</span>
              <span class="shrink-0 font-bold text-slate-900 dark:text-white">Verify ↗</span>
            </div>
          </a>

          <a href="https://university.plesk.com/certificate/fda5805b-61ec-4d53-bcf2-96951899396e/" target="_blank"
            rel="noopener noreferrer"
            class="group flex flex-col justify-between rounded-lg border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-950 p-4 transition-all duration-300 hover:border-slate-900 dark:hover:border-white hover:shadow-sm">
            <div>
              <div
                class="flex items-center justify-between gap-2 text-[11px] font-bold tracking-wider uppercase text-slate-500 dark:text-slate-400">
                <span>Plesk University</span>
                <span>2026-12-30</span>
              </div>
              <h3 class="mt-1.5 text-sm font-bold text-slate-900 dark:text-white m-0">
                Plesk Obsidian for Linux Expert Certification
              </h3>
            </div>
            <div
              class="mt-3 flex items-center justify-between border-t border-slate-200 dark:border-slate-800 pt-2.5 text-[11px] text-slate-500 dark:text-slate-400">
              <span class="font-mono truncate pr-2">ID: fda5805b-61ec-4d53-bcf2-96951899396e</span>
              <span class="shrink-0 font-bold text-slate-900 dark:text-white">Verify ↗</span>
            </div>
          </a>

          <a href="https://university.plesk.com/certificate/2bfe1bd8-b34f-4534-9486-63086ca2f95b/" target="_blank"
            rel="noopener noreferrer"
            class="group flex flex-col justify-between rounded-lg border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-950 p-4 transition-all duration-300 hover:border-slate-900 dark:hover:border-white hover:shadow-sm">
            <div>
              <div
                class="flex items-center justify-between gap-2 text-[11px] font-bold tracking-wider uppercase text-slate-500 dark:text-slate-400">
                <span>Plesk University</span>
                <span>2026-12-30</span>
              </div>
              <h3 class="mt-1.5 text-sm font-bold text-slate-900 dark:text-white m-0">
                Plesk Obsidian for Windows Expert Certification
              </h3>
            </div>
            <div
              class="mt-3 flex items-center justify-between border-t border-slate-200 dark:border-slate-800 pt-2.5 text-[11px] text-slate-500 dark:text-slate-400">
              <span class="font-mono truncate pr-2">ID: 2bfe1bd8-b34f-4534-9486-63086ca2f95b</span>
              <span class="shrink-0 font-bold text-slate-900 dark:text-white">Verify ↗</span>
            </div>
          </a>

          <a href="https://university.plesk.com/certificate/2bf27049-b923-442b-b91b-ef03631bb243/" target="_blank"
            rel="noopener noreferrer"
            class="group flex flex-col justify-between rounded-lg border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-950 p-4 transition-all duration-300 hover:border-slate-900 dark:hover:border-white hover:shadow-sm">
            <div>
              <div
                class="flex items-center justify-between gap-2 text-[11px] font-bold tracking-wider uppercase text-slate-500 dark:text-slate-400">
                <span>Plesk University</span>
                <span>2026-12-30</span>
              </div>
              <h3 class="mt-1.5 text-sm font-bold text-slate-900 dark:text-white m-0">
                SolusVM 2 Professional Certification
              </h3>
            </div>
            <div
              class="mt-3 flex items-center justify-between border-t border-slate-200 dark:border-slate-800 pt-2.5 text-[11px] text-slate-500 dark:text-slate-400">
              <span class="font-mono truncate pr-2">ID: 2bf27049-b923-442b-b91b-ef03631bb243</span>
              <span class="shrink-0 font-bold text-slate-900 dark:text-white">Verify ↗</span>
            </div>
          </a>
        </div>
      </div>
    </section>

    <!-- E & G. Technical Experience & Professional Journey (Branching Zigzag) -->
    <section id="experience"
      class="shell section reveal border-t border-slate-200 dark:border-slate-800 py-16 md:py-20">
      <div class="text-xs font-bold tracking-[0.14em] uppercase text-blue-600 dark:text-blue-400">05 / Technical
        Experience &amp; Journey</div>
      <div class="mt-3 mb-6">
        <h2 class="text-2xl md:text-3xl font-semibold tracking-tight text-neutral-900 dark:text-neutral-100 m-0">
          Experience, Projects &amp; Education
        </h2>
      </div>

      <div
        class="relative space-y-8 pl-6 border-l border-slate-300 dark:border-slate-700 md:pl-0 md:border-l-0 md:before:content-[''] md:before:absolute md:before:left-1/2 md:before:top-4 md:before:bottom-4 md:before:w-px md:before:-translate-x-1/2 md:before:bg-slate-300 dark:md:before:bg-slate-700">
        <!-- Entry 1 (Odd: Card Left, Media Right on md+) -->
        <article class="relative grid grid-cols-1 md:grid-cols-2 items-center gap-6 md:gap-14 lg:gap-16 py-2">
          <span
            class="absolute -left-[30.5px] top-8 md:left-1/2 md:top-1/2 md:-translate-x-1/2 md:-translate-y-1/2 h-3.5 w-3.5 rounded-full border-2 border-blue-600 dark:border-blue-400 bg-white dark:bg-[#0b1120] z-10 shadow-sm"
            aria-hidden="true"></span>
          <span
            class="hidden md:block absolute right-1/2 top-1/2 -translate-y-1/2 w-6 lg:w-8 h-px bg-slate-300 dark:bg-slate-700"
            aria-hidden="true"></span>
          <div
            class="order-last md:order-first rounded-lg border border-slate-200 dark:border-slate-800 bg-slate-50/80 dark:bg-slate-900/60 p-6 transition-all duration-500 ease-out hover:border-blue-300 dark:hover:border-blue-700 hover:shadow-sm">
            <div class="flex flex-wrap items-center justify-between gap-2 mb-2">
              <span class="text-[11px] font-bold tracking-[0.14em] uppercase text-blue-600 dark:text-blue-400">01 &bull;
                Software Development</span>
              <span
                class="rounded border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 px-2 py-0.5 text-[11px] font-semibold text-slate-600 dark:text-slate-300">2022
                – Present</span>
            </div>
            <h3 class="text-lg sm:text-xl font-bold tracking-tight text-slate-900 dark:text-white m-0">
              Full-Stack &amp; Project-Based Developer
            </h3>
            <p class="mt-0.5 text-sm font-medium text-slate-500 dark:text-slate-400 m-0">
              Independent &amp; Client-Focused Systems
            </p>
            <ul
              class="mt-3.5 space-y-2 list-none p-0 m-0 text-xs sm:text-sm text-slate-600 dark:text-slate-300 leading-relaxed">
              <li class="flex items-start gap-2">
                <span class="mt-1.5 h-1.5 w-1.5 shrink-0 rounded-full bg-blue-600 dark:bg-blue-400"
                  aria-hidden="true"></span>
                <span>Built database-driven web applications and REST APIs using PHP, Laravel, CodeIgniter 4,
                  JavaScript, and MySQL.</span>
              </li>
              <li class="flex items-start gap-2">
                <span class="mt-1.5 h-1.5 w-1.5 shrink-0 rounded-full bg-blue-600 dark:bg-blue-400"
                  aria-hidden="true"></span>
                <span>Deployed and maintained production apps on Ubuntu cloud servers with Nginx, PHP-FPM, Docker, and
                  Git.</span>
              </li>
            </ul>
            <div class="mt-4 flex flex-wrap gap-1.5">
              <span
                class="rounded border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800/70 px-2 py-0.5 text-[11px] font-semibold text-slate-700 dark:text-slate-300">Laravel</span>
              <span
                class="rounded border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800/70 px-2 py-0.5 text-[11px] font-semibold text-slate-700 dark:text-slate-300">CodeIgniter
                4</span>
              <span
                class="rounded border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800/70 px-2 py-0.5 text-[11px] font-semibold text-slate-700 dark:text-slate-300">MySQL</span>
              <span
                class="rounded border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800/70 px-2 py-0.5 text-[11px] font-semibold text-slate-700 dark:text-slate-300">Nginx</span>
            </div>
          </div>
          <figure
            class="order-first md:order-last m-0 mx-auto max-w-[400px] aspect-[4/3] w-full overflow-hidden rounded-lg border border-slate-300 dark:border-slate-700 shadow-sm bg-slate-100 dark:bg-slate-900">
            <img src="{{ asset('developer/download%20(2).jpg') }}" width="1536" height="2048" loading="lazy"
              class="w-full h-full object-cover transition-transform duration-700 ease-out hover:scale-[1.02]"
              alt="Dual-screen software development workspace with application code open">
          </figure>
        </article>

        <!-- Entry 2 (Even: Media Left, Card Right on md+) -->
        <article class="relative grid grid-cols-1 md:grid-cols-2 items-center gap-6 md:gap-14 lg:gap-16 py-2">
          <span
            class="absolute -left-[30.5px] top-8 md:left-1/2 md:top-1/2 md:-translate-x-1/2 md:-translate-y-1/2 h-3.5 w-3.5 rounded-full border-2 border-blue-600 dark:border-blue-400 bg-white dark:bg-[#0b1120] z-10 shadow-sm"
            aria-hidden="true"></span>
          <span
            class="hidden md:block absolute left-1/2 top-1/2 -translate-y-1/2 w-6 lg:w-8 h-px bg-slate-300 dark:bg-slate-700"
            aria-hidden="true"></span>
          <div
            class="order-last md:order-last rounded-lg border border-slate-200 dark:border-slate-800 bg-slate-50/80 dark:bg-slate-900/60 p-6 transition-all duration-500 ease-out hover:border-blue-300 dark:hover:border-blue-700 hover:shadow-sm">
            <div class="flex flex-wrap items-center justify-between gap-2 mb-2">
              <span class="text-[11px] font-bold tracking-[0.14em] uppercase text-blue-600 dark:text-blue-400">02 &bull;
                Operations &amp; Data</span>
              <span
                class="rounded border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 px-2 py-0.5 text-[11px] font-semibold text-slate-600 dark:text-slate-300">Retail
                Systems</span>
            </div>
            <h3 class="text-lg sm:text-xl font-bold tracking-tight text-slate-900 dark:text-white m-0">
              Encoder / Inventory Manager
            </h3>
            <p class="mt-0.5 text-sm font-medium text-slate-500 dark:text-slate-400 m-0">
              Alocada Enterprises
            </p>
            <ul
              class="mt-3.5 space-y-2 list-none p-0 m-0 text-xs sm:text-sm text-slate-600 dark:text-slate-300 leading-relaxed">
              <li class="flex items-start gap-2">
                <span class="mt-1.5 h-1.5 w-1.5 shrink-0 rounded-full bg-blue-600 dark:bg-blue-400"
                  aria-hidden="true"></span>
                <span>Audited and maintained product master lists, pricing sheets, and stock-control records in digital
                  inventory tools.</span>
              </li>
              <li class="flex items-start gap-2">
                <span class="mt-1.5 h-1.5 w-1.5 shrink-0 rounded-full bg-blue-600 dark:bg-blue-400"
                  aria-hidden="true"></span>
                <span>Verified SKUs, reconciled stock discrepancies, and standardized barcode labeling workflows for
                  daily operations.</span>
              </li>
            </ul>
            <div class="mt-4 flex flex-wrap gap-1.5">
              <span
                class="rounded border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800/70 px-2 py-0.5 text-[11px] font-semibold text-slate-700 dark:text-slate-300">Inventory
                Control</span>
              <span
                class="rounded border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800/70 px-2 py-0.5 text-[11px] font-semibold text-slate-700 dark:text-slate-300">Data
                Auditing</span>
              <span
                class="rounded border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800/70 px-2 py-0.5 text-[11px] font-semibold text-slate-700 dark:text-slate-300">Barcode
                Labeling</span>
            </div>
          </div>
          <figure
            class="order-first md:order-first m-0 mx-auto max-w-[400px] aspect-[4/3] w-full overflow-hidden rounded-lg border border-slate-300 dark:border-slate-700 shadow-sm bg-slate-100 dark:bg-slate-900">
            <img src="{{ asset('encoding/inventory-management.jpg') }}" width="506" height="1024" loading="lazy"
              class="w-full h-full object-cover object-[center_35%] transition-transform duration-700 ease-out hover:scale-[1.02]"
              alt="MAINSITE Inventory Management software displaying Search Product records and product IDs">
          </figure>
        </article>

        <!-- Entry 3 (Odd: Card Left, Media Right on md+) -->
        <article class="relative grid grid-cols-1 md:grid-cols-2 items-center gap-6 md:gap-14 lg:gap-16 py-2">
          <span
            class="absolute -left-[30.5px] top-8 md:left-1/2 md:top-1/2 md:-translate-x-1/2 md:-translate-y-1/2 h-3.5 w-3.5 rounded-full border-2 border-blue-600 dark:border-blue-400 bg-white dark:bg-[#0b1120] z-10 shadow-sm"
            aria-hidden="true"></span>
          <span
            class="hidden md:block absolute right-1/2 top-1/2 -translate-y-1/2 w-6 lg:w-8 h-px bg-slate-300 dark:bg-slate-700"
            aria-hidden="true"></span>
          <div
            class="order-last md:order-first rounded-lg border border-slate-200 dark:border-slate-800 bg-slate-50/80 dark:bg-slate-900/60 p-6 transition-all duration-500 ease-out hover:border-blue-300 dark:hover:border-blue-700 hover:shadow-sm">
            <div class="flex flex-wrap items-center justify-between gap-2 mb-2">
              <span class="text-[11px] font-bold tracking-[0.14em] uppercase text-blue-600 dark:text-blue-400">03 &bull;
                Cloud &amp; Systems</span>
              <span
                class="rounded border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 px-2 py-0.5 text-[11px] font-semibold text-slate-600 dark:text-slate-300">Infrastructure</span>
            </div>
            <h3 class="text-lg sm:text-xl font-bold tracking-tight text-slate-900 dark:text-white m-0">
              IT Support &amp; Application Hosting
            </h3>
            <p class="mt-0.5 text-sm font-medium text-slate-500 dark:text-slate-400 m-0">
              Client &amp; Personal Infrastructure
            </p>
            <ul
              class="mt-3.5 space-y-2 list-none p-0 m-0 text-xs sm:text-sm text-slate-600 dark:text-slate-300 leading-relaxed">
              <li class="flex items-start gap-2">
                <span class="mt-1.5 h-1.5 w-1.5 shrink-0 rounded-full bg-blue-600 dark:bg-blue-400"
                  aria-hidden="true"></span>
                <span>Hosted and configured live web applications, including the UP Cebu webpage, on Azure, AWS EC2, and
                  GitHub Pages.</span>
              </li>
              <li class="flex items-start gap-2">
                <span class="mt-1.5 h-1.5 w-1.5 shrink-0 rounded-full bg-blue-600 dark:bg-blue-400"
                  aria-hidden="true"></span>
                <span>Delivered workstation OS provisioning, driver setup, and responsive web prototyping with Bootstrap
                  and Tailwind CSS.</span>
              </li>
            </ul>
            <div class="mt-4 flex flex-wrap gap-1.5">
              <span
                class="rounded border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800/70 px-2 py-0.5 text-[11px] font-semibold text-slate-700 dark:text-slate-300">AWS
                EC2</span>
              <span
                class="rounded border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800/70 px-2 py-0.5 text-[11px] font-semibold text-slate-700 dark:text-slate-300">Azure</span>
              <span
                class="rounded border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800/70 px-2 py-0.5 text-[11px] font-semibold text-slate-700 dark:text-slate-300">OS
                Provisioning</span>
            </div>
          </div>
          <figure
            class="order-first md:order-last m-0 mx-auto max-w-[400px] aspect-[4/3] w-full overflow-hidden rounded-lg border border-slate-300 dark:border-slate-700 shadow-sm bg-slate-100 dark:bg-slate-900">
            <img src="{{ asset('images/additional/server-prototyping.png') }}" width="1024" height="768" loading="lazy"
              class="w-full h-full object-cover transition-transform duration-700 ease-out hover:scale-[1.02]"
              alt="Multi-display web prototyping and server configuration environment">
          </figure>
        </article>

        <!-- Entry 4 (Even: Media Left, Card Right on md+) -->
        <article class="relative grid grid-cols-1 md:grid-cols-2 items-center gap-6 md:gap-14 lg:gap-16 py-2">
          <span
            class="absolute -left-[30.5px] top-8 md:left-1/2 md:top-1/2 md:-translate-x-1/2 md:-translate-y-1/2 h-3.5 w-3.5 rounded-full border-2 border-blue-600 dark:border-blue-400 bg-white dark:bg-[#0b1120] z-10 shadow-sm"
            aria-hidden="true"></span>
          <span
            class="hidden md:block absolute left-1/2 top-1/2 -translate-y-1/2 w-6 lg:w-8 h-px bg-slate-300 dark:bg-slate-700"
            aria-hidden="true"></span>
          <div
            class="order-last md:order-last rounded-lg border border-slate-200 dark:border-slate-800 bg-slate-50/80 dark:bg-slate-900/60 p-6 transition-all duration-500 ease-out hover:border-blue-300 dark:hover:border-blue-700 hover:shadow-sm">
            <div class="flex flex-wrap items-center justify-between gap-2 mb-2">
              <span class="text-[11px] font-bold tracking-[0.14em] uppercase text-blue-600 dark:text-blue-400">04 &bull;
                Project Leadership</span>
              <span
                class="rounded border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 px-2 py-0.5 text-[11px] font-semibold text-slate-600 dark:text-slate-300">Capstone
                Delivery</span>
            </div>
            <h3 class="text-lg sm:text-xl font-bold tracking-tight text-slate-900 dark:text-white m-0">
              Development Team Lead
            </h3>
            <p class="mt-0.5 text-sm font-medium text-slate-500 dark:text-slate-400 m-0">
              Software &amp; Hardware Capstone Delivery
            </p>
            <ul
              class="mt-3.5 space-y-2 list-none p-0 m-0 text-xs sm:text-sm text-slate-600 dark:text-slate-300 leading-relaxed">
              <li class="flex items-start gap-2">
                <span class="mt-1.5 h-1.5 w-1.5 shrink-0 rounded-full bg-blue-600 dark:bg-blue-400"
                  aria-hidden="true"></span>
                <span>Led cross-functional engineering teams across backend architecture, relational schemas, and IoT
                  hardware integration.</span>
              </li>
              <li class="flex items-start gap-2">
                <span class="mt-1.5 h-1.5 w-1.5 shrink-0 rounded-full bg-blue-600 dark:bg-blue-400"
                  aria-hidden="true"></span>
                <span>Coordinated GitHub workflows, sprint milestones, and technical documentation through successful
                  panel defense.</span>
              </li>
            </ul>
            <div class="mt-4 flex flex-wrap gap-1.5">
              <span
                class="rounded border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800/70 px-2 py-0.5 text-[11px] font-semibold text-slate-700 dark:text-slate-300">System
                Architecture</span>
              <span
                class="rounded border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800/70 px-2 py-0.5 text-[11px] font-semibold text-slate-700 dark:text-slate-300">GitHub
                Workflows</span>
              <span
                class="rounded border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800/70 px-2 py-0.5 text-[11px] font-semibold text-slate-700 dark:text-slate-300">Team
                Lead</span>
            </div>
          </div>
          <figure
            class="order-first md:order-first m-0 mx-auto max-w-[420px] aspect-[16/10] w-full overflow-hidden rounded-lg border border-slate-300 dark:border-slate-700 shadow-sm bg-slate-100 dark:bg-slate-900">
            <img src="{{ asset('team_leader/team_leader.jpg') }}" width="2048" height="1152" loading="lazy"
              class="w-full h-full object-cover object-center transition-transform duration-700 ease-out hover:scale-[1.02]"
              alt="Von Esson Vergara and his project team after completing system defense">
          </figure>
        </article>

        <!-- Entry 5 (Odd: Card Left, Media Right on md+) -->
        <article class="relative grid grid-cols-1 md:grid-cols-2 items-center gap-6 md:gap-14 lg:gap-16 py-2">
          <span
            class="absolute -left-[30.5px] top-8 md:left-1/2 md:top-1/2 md:-translate-x-1/2 md:-translate-y-1/2 h-3.5 w-3.5 rounded-full border-2 border-blue-600 dark:border-blue-400 bg-white dark:bg-[#0b1120] z-10 shadow-sm"
            aria-hidden="true"></span>
          <span
            class="hidden md:block absolute right-1/2 top-1/2 -translate-y-1/2 w-6 lg:w-8 h-px bg-slate-300 dark:bg-slate-700"
            aria-hidden="true"></span>
          <div
            class="order-last md:order-first rounded-lg border border-slate-200 dark:border-slate-800 bg-slate-50/80 dark:bg-slate-900/60 p-6 transition-all duration-500 ease-out hover:border-blue-300 dark:hover:border-blue-700 hover:shadow-sm">
            <div class="flex flex-wrap items-center justify-between gap-2 mb-2">
              <span class="text-[11px] font-bold tracking-[0.14em] uppercase text-blue-600 dark:text-blue-400">05 &bull;
                Higher Education</span>
              <span
                class="rounded border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 px-2 py-0.5 text-[11px] font-semibold text-slate-600 dark:text-slate-300">2022
                – Present</span>
            </div>
            <h3 class="text-lg sm:text-xl font-bold tracking-tight text-slate-900 dark:text-white m-0">
              BS Information Technology
            </h3>
            <p class="mt-0.5 text-sm font-medium text-slate-500 dark:text-slate-400 m-0">
              Sultan Kudarat State University
            </p>
            <ul
              class="mt-3.5 space-y-2 list-none p-0 m-0 text-xs sm:text-sm text-slate-600 dark:text-slate-300 leading-relaxed">
              <li class="flex items-start gap-2">
                <span class="mt-1.5 h-1.5 w-1.5 shrink-0 rounded-full bg-blue-600 dark:bg-blue-400"
                  aria-hidden="true"></span>
                <span>Specialized in software engineering, relational database design, networking, and Linux systems
                  administration.</span>
              </li>
              <li class="flex items-start gap-2">
                <span class="mt-1.5 h-1.5 w-1.5 shrink-0 rounded-full bg-blue-600 dark:bg-blue-400"
                  aria-hidden="true"></span>
                <span>Consistently recognized on the Dean’s List and President’s List while deploying live institutional
                  web systems.</span>
              </li>
            </ul>
            <div class="mt-4 flex flex-wrap gap-1.5">
              <span
                class="rounded border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800/70 px-2 py-0.5 text-[11px] font-semibold text-slate-700 dark:text-slate-300">Dean’s
                List</span>
              <span
                class="rounded border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800/70 px-2 py-0.5 text-[11px] font-semibold text-slate-700 dark:text-slate-300">President’s
                List</span>
              <span
                class="rounded border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800/70 px-2 py-0.5 text-[11px] font-semibold text-slate-700 dark:text-slate-300">Full-Stack</span>
            </div>
          </div>
          <figure
            class="order-first md:order-last m-0 mx-auto max-w-[400px] aspect-[4/3] w-full overflow-hidden rounded-lg border border-slate-300 dark:border-slate-700 shadow-sm bg-slate-100 dark:bg-slate-900">
            <img src="{{ asset('education/photo_2026-01-18_14-28-47.jpg') }}" width="1920" height="2560" loading="lazy"
              class="w-full h-full object-cover object-[center_72%] transition-transform duration-700 ease-out hover:scale-[1.02]"
              alt="Von holding President's List certificates at the university academic recognition ceremony">
          </figure>
        </article>

        <!-- Entry 6 (Even: Media Left, Card Right on md+) -->
        <article class="relative grid grid-cols-1 md:grid-cols-2 items-center gap-6 md:gap-14 lg:gap-16 py-2">
          <span
            class="absolute -left-[30.5px] top-8 md:left-1/2 md:top-1/2 md:-translate-x-1/2 md:-translate-y-1/2 h-3.5 w-3.5 rounded-full border-2 border-blue-600 dark:border-blue-400 bg-white dark:bg-[#0b1120] z-10 shadow-sm"
            aria-hidden="true"></span>
          <span
            class="hidden md:block absolute left-1/2 top-1/2 -translate-y-1/2 w-6 lg:w-8 h-px bg-slate-300 dark:bg-slate-700"
            aria-hidden="true"></span>
          <div
            class="order-last md:order-last rounded-lg border border-slate-200 dark:border-slate-800 bg-slate-50/80 dark:bg-slate-900/60 p-6 transition-all duration-500 ease-out hover:border-blue-300 dark:hover:border-blue-700 hover:shadow-sm">
            <div class="flex flex-wrap items-center justify-between gap-2 mb-2">
              <span class="text-[11px] font-bold tracking-[0.14em] uppercase text-blue-600 dark:text-blue-400">06 &bull;
                Secondary Education</span>
              <span
                class="rounded border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 px-2 py-0.5 text-[11px] font-semibold text-slate-600 dark:text-slate-300">With
                Honors</span>
            </div>
            <h3 class="text-lg sm:text-xl font-bold tracking-tight text-slate-900 dark:text-white m-0">
              STEM Track, With Honors
            </h3>
            <p class="mt-0.5 text-sm font-medium text-slate-500 dark:text-slate-400 m-0">
              Sto. Niño National High School
            </p>
            <ul
              class="mt-3.5 space-y-2 list-none p-0 m-0 text-xs sm:text-sm text-slate-600 dark:text-slate-300 leading-relaxed">
              <li class="flex items-start gap-2">
                <span class="mt-1.5 h-1.5 w-1.5 shrink-0 rounded-full bg-blue-600 dark:bg-blue-400"
                  aria-hidden="true"></span>
                <span>Completed the Science, Technology, Engineering, and Mathematics (STEM) strand with academic
                  honors.</span>
              </li>
              <li class="flex items-start gap-2">
                <span class="mt-1.5 h-1.5 w-1.5 shrink-0 rounded-full bg-blue-600 dark:bg-blue-400"
                  aria-hidden="true"></span>
                <span>Built a strong analytical foundation in mathematics, logic, and technical problem-solving for
                  software engineering.</span>
              </li>
            </ul>
            <div class="mt-4 flex flex-wrap gap-1.5">
              <span
                class="rounded border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800/70 px-2 py-0.5 text-[11px] font-semibold text-slate-700 dark:text-slate-300">STEM</span>
              <span
                class="rounded border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800/70 px-2 py-0.5 text-[11px] font-semibold text-slate-700 dark:text-slate-300">With
                Honors</span>
              <span
                class="rounded border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800/70 px-2 py-0.5 text-[11px] font-semibold text-slate-700 dark:text-slate-300">Analytical
                Logic</span>
            </div>
          </div>
          <figure
            class="order-first md:order-first m-0 mx-auto max-w-[290px] aspect-[4/5] w-full overflow-hidden rounded-lg border border-slate-300 dark:border-slate-700 shadow-sm bg-slate-100 dark:bg-slate-900">
            <img src="{{ asset('education/stem-graduate.jpg') }}" width="768" height="1024" loading="lazy"
              class="w-full h-full object-cover object-center transition-transform duration-700 ease-out hover:scale-[1.02]"
              alt="Von Esson Vergara at his Sto. Niño National High School STEM graduation holding his diploma and honors medals">
          </figure>
        </article>
      </div>
    </section>

    <!-- H. Contact Section -->
    <section id="contact" class="contact-section reveal bg-[#0f172a] text-white py-20">
      <div class="shell grid grid-cols-1 lg:grid-cols-12 gap-10 items-end">
        <div class="lg:col-span-7">
          <p class="text-xs font-bold tracking-[0.14em] uppercase text-blue-400 m-0">06 / Contact</p>
          <h2 class="mt-4 text-4xl sm:text-5xl lg:text-6xl font-extrabold tracking-tight leading-[0.95] text-white m-0">
            Let’s build something reliable.
          </h2>
          <p class="mt-4 text-xs sm:text-sm text-slate-400 m-0">
            Sto. Niño, South Cotabato, Philippines &middot; 0948-244-4339
          </p>
        </div>
        <div class="lg:col-span-5 space-y-6">
          <p class="text-slate-300 leading-relaxed m-0">
            Open to Full-Stack Developer, Backend Developer, and Cloud/DevOps opportunities, as well as technical
            collaborations and web system builds.
          </p>
          <div class="flex flex-wrap items-center gap-3">
            <a class="inline-flex items-center gap-2 rounded-lg bg-white px-5 py-3 text-sm font-bold text-slate-900 transition-all hover:bg-blue-50 hover:-translate-y-0.5"
              href="mailto:von.vergara.399@gmail.com">
              <span>Email Von</span>
              <span aria-hidden="true">↗</span>
            </a>
            <button type="button" id="copy-email-btn" data-email="von.vergara.399@gmail.com"
              class="inline-flex items-center gap-2 rounded-lg border border-slate-700 bg-slate-800/80 px-5 py-3 text-sm font-semibold text-slate-100 transition-all hover:border-blue-400 hover:bg-slate-800 cursor-pointer">
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <rect x="9" y="9" width="13" height="13" rx="2" ry="2"></rect>
                <path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"></path>
              </svg>
              <span id="copy-email-label">Copy Email</span>
            </button>
          </div>
        </div>
      </div>
    </section>
  </main>

  <footer
    class="site-footer border-t border-slate-200 dark:border-slate-800 py-6 text-xs text-slate-500 dark:text-slate-400">
    <div class="shell flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
      <span>© 2026 Von Esson A. Vergara</span>
      <div class="flex items-center gap-5">
        <a href="mailto:von.vergara.399@gmail.com" class="hover:text-slate-900 dark:hover:text-white">Email</a>
        <a href="https://github.com/Vonnnnnnnnn05" target="_blank" rel="noopener noreferrer"
          class="hover:text-slate-900 dark:hover:text-white">GitHub</a>
        <a href="https://ph.linkedin.com/in/von-esson-vergara-8454063b8" target="_blank" rel="noopener noreferrer"
          class="hover:text-slate-900 dark:hover:text-white">LinkedIn</a>
      </div>
    </div>
  </footer>

  <div id="calendar-tooltip" class="calendar-tooltip" role="tooltip" aria-hidden="true"></div>

  <!-- Floating AI Portfolio Assistant -->
  <div class="chat-widget fixed bottom-4 left-4 z-40 flex flex-col items-start">
    <section id="chat-panel"
      class="chat-panel absolute left-0 w-[min(360px,calc(100vw-2rem))] overflow-hidden rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 shadow-2xl [&:not([hidden])]:flex flex-col"
      aria-label="Portfolio AI Assistant" hidden>
      <header
        class="flex items-center justify-between border-b border-slate-200 dark:border-slate-800 bg-slate-50 dark:bg-slate-950 px-4 py-3">
        <div class="flex items-center gap-2.5">
          <span
            class="inline-flex h-8 w-8 items-center justify-center rounded-lg bg-slate-900 dark:bg-white text-white dark:text-slate-900"
            aria-hidden="true">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1"
              stroke-linecap="round" stroke-linejoin="round">
              <path d="M12 8V4H8" />
              <rect width="16" height="12" x="4" y="8" rx="2" />
              <path d="M2 14h2" />
              <path d="M20 14h2" />
              <path d="M15 13v2" />
              <path d="M9 13v2" />
            </svg>
          </span>
          <div>
            <strong class="block text-sm font-bold text-slate-900 dark:text-white leading-tight">Ask Von’s AI
              Bot</strong>
            <span class="block text-[11px] text-slate-500 dark:text-slate-400">Powered by Groq</span>
          </div>
        </div>
        <button type="button"
          class="chat-close inline-flex h-7 w-7 items-center justify-center rounded-md border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-600 dark:text-slate-300 hover:text-slate-900 dark:hover:text-white cursor-pointer"
          aria-label="Close assistant">
          <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"
            stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <line x1="18" y1="6" x2="6" y2="18"></line>
            <line x1="6" y1="6" x2="18" y2="18"></line>
          </svg>
        </button>
      </header>

      <div
        class="chat-messages flex max-h-72 min-h-[180px] flex-col gap-2.5 overflow-y-auto p-4 text-xs leading-relaxed"
        aria-live="polite">
        <p
          class="chat-message bot m-0 max-w-[88%] self-start rounded-lg bg-slate-100 dark:bg-slate-800 px-3 py-2 text-slate-800 dark:text-slate-100">
          Hi! Ask me about Von’s projects (including UP Cebu TTBDO, RecoSystem, or DentaFlow), tech stack, or how to
          reach him.
        </p>
      </div>

      <div class="chat-suggestions flex flex-wrap gap-1.5 border-t border-slate-200 dark:border-slate-800 px-3 py-2">
        <button type="button" data-message="Tell me about Von Esson Vergara."
          class="rounded-full border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800/80 px-2.5 py-1 text-[11px] font-semibold text-slate-700 dark:text-slate-200 hover:border-slate-900 hover:text-slate-900 dark:hover:border-white dark:hover:text-white cursor-pointer">
          About Von
        </button>
        <button type="button" data-message="What is Von's tech stack?"
          class="rounded-full border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800/80 px-2.5 py-1 text-[11px] font-semibold text-slate-700 dark:text-slate-200 hover:border-slate-900 hover:text-slate-900 dark:hover:border-white dark:hover:text-white cursor-pointer">
          Tech Stack
        </button>
        <button type="button" data-message="How can I contact Von?"
          class="rounded-full border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800/80 px-2.5 py-1 text-[11px] font-semibold text-slate-700 dark:text-slate-200 hover:border-slate-900 hover:text-slate-900 dark:hover:border-white dark:hover:text-white cursor-pointer">
          Contact
        </button>
      </div>

      <form class="chat-form flex items-center gap-2 border-t border-slate-200 dark:border-slate-800 p-3">
        <label for="chat-input" class="sr-only">Ask a question about Von</label>
        <input id="chat-input" type="text" maxlength="1000" autocomplete="off"
          placeholder="Ask about projects or skills…"
          class="flex-1 rounded-lg border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-950 px-3 py-2 text-xs text-slate-900 dark:text-white placeholder-slate-400 focus:border-slate-900 dark:focus:border-white focus:outline-none">
        <button type="submit"
          class="rounded-lg bg-slate-900 dark:bg-white px-3.5 py-2 text-xs font-bold text-white dark:text-slate-900 transition-colors hover:bg-slate-800 dark:hover:bg-slate-200 disabled:opacity-50 cursor-pointer">
          Send
        </button>
      </form>

      <p class="chat-privacy">Answers are generated from Von’s portfolio details via Groq.</p>
    </section>

    <button type="button" class="chat-toggle inline-flex items-center justify-center cursor-pointer"
      aria-expanded="false" aria-controls="chat-panel" aria-label="Open AI assistant" title="Ask Von's AI Bot">
      <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
        stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <path d="M12 8V4H8" />
        <rect width="16" height="12" x="4" y="8" rx="2" />
        <path d="M2 14h2" />
        <path d="M20 14h2" />
        <path d="M15 13v2" />
        <path d="M9 13v2" />
      </svg>
    </button>
  </div>

  <button class="back-to-top" type="button" aria-label="Back to top"><svg width="24" height="24" viewBox="0 0 24 24"
      fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
      <polyline points="18 15 12 9 6 15" />
    </svg></button>
  <script src="{{ asset('script.js?v=38') }}"></script>
</body>

</html>