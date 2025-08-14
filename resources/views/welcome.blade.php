<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>{{ config('app.name', 'Pioneer Management') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net" />
    <link
      href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700"
      rel="stylesheet"
    />

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
      tailwind.config = {
        darkMode: 'class',
        theme: {
          container: { center: true, padding: { DEFAULT: '1rem', lg: '2rem' } },
          extend: {
            fontFamily: {
              sans: ['Instrument Sans', 'ui-sans-serif', 'system-ui'],
            },
            colors: {
              brand: {
                50: '#eef6ff',
                100: '#d9ebff',
                200: '#b9d7ff',
                300: '#8fbaff',
                400: '#5b92ff',
                500: '#3c76fe',
                600: '#2e5cf1',
                700: '#2649c6',
                800: '#213ea0',
                900: '#1f377f',
              },
            },
            boxShadow: {
              soft: '0 10px 20px -10px rgba(0,0,0,.15)',
              glow: '0 0 0 6px rgba(60,118,254,.08)',
            },
            backgroundImage: {
              'hero-grid':
                'radial-gradient(circle at 1px 1px, rgba(0,0,0,.08) 1px, transparent 0) ',
            },
          },
        },
      };
    </script>

    <style type="text/tailwindcss">
      .text-gradient { @apply bg-gradient-to-r from-brand-500 via-indigo-500 to-sky-500 bg-clip-text text-transparent; }
      .btn-primary { @apply inline-flex items-center justify-center rounded-xl bg-gradient-to-r from-brand-600 to-indigo-600 px-5 py-3 text-white font-semibold shadow-soft hover:shadow-glow hover:brightness-110 transition; }
      .card { @apply rounded-2xl border border-black/5 bg-white/70 backdrop-blur supports-[backdrop-filter]:bg-white/60 shadow-soft dark:bg-white/5 dark:border-white/10; }
      .feature-icon { @apply h-11 w-11 inline-flex items-center justify-center rounded-xl bg-brand-50 text-brand-600 ring-1 ring-brand-100 dark:bg-white/10 dark:text-brand-300 dark:ring-white/10; }
    </style>

    <!-- Favicon (optional) -->
    <link rel="icon" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='black'%3E%3Crect x='4' y='4' width='16' height='16' rx='3'/%3E%3Cpath d='M8 9h8M8 13h5'/%3E%3C/svg%3E" />
  </head>
  <body class="antialiased bg-gray-50 text-gray-900 dark:bg-gray-950 dark:text-gray-100">
    <!-- Background decorations -->
    <div class="pointer-events-none fixed inset-0 -z-10 overflow-hidden">
      <div class="absolute -right-24 -top-24 h-[36rem] w-[36rem] rounded-full bg-gradient-to-br from-brand-400/25 via-indigo-400/20 to-sky-400/20 blur-3xl"></div>
      <div class="absolute -left-24 top-1/3 h-[28rem] w-[28rem] rounded-full bg-gradient-to-tr from-sky-400/20 via-fuchsia-400/10 to-emerald-400/20 blur-3xl"></div>
      <div class="absolute inset-0 [background-size:24px_24px] opacity-[0.12] dark:opacity-[0.06]" style="background-image: radial-gradient(circle at 1px 1px, #111 1px, transparent 0)"></div>
    </div>

    <header class="sticky top-0 z-30 w-full border-b border-black/5 bg-white/70 backdrop-blur supports-[backdrop-filter]:bg-white/60 dark:bg-gray-900/60 dark:border-white/10">
      <div class="container flex h-16 items-center justify-between gap-4">
        <!-- Brand -->
        <a href="/" class="group flex items-center gap-2">
          <span class="grid h-9 w-9 place-items-center rounded-xl bg-brand-600 text-white shadow-soft group-hover:shadow-glow transition">
            <!-- Logo icon -->
            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <path d="M5 8H19M5 8C3.9 8 3 7.1 3 6s.9-2 2-2h14a2 2 0 0 1 2 2c0 1.1-.9 2-2 2M5 8v10a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V8M10 12h4" />
            </svg>
          </span>
          <span class="text-lg font-semibold">Pioneer Management</span>
        </a>

        <!-- Nav & Auth -->
        <nav class="hidden md:flex items-center gap-6 text-sm">
          <a href="#features" class="text-gray-600 hover:text-gray-900 dark:text-gray-300 dark:hover:text-white">Features</a>
          <a href="#how" class="text-gray-600 hover:text-gray-900 dark:text-gray-300 dark:hover:text-white">How it works</a>
          <a href="#pricing" class="text-gray-600 hover:text-gray-900 dark:text-gray-300 dark:hover:text-white">Pricing</a>
        </nav>

        <div class="flex items-center gap-2 md:gap-3">
          <button id="themeToggle" aria-label="Toggle dark mode" class="inline-flex h-9 w-9 items-center justify-center rounded-lg border border-black/5 bg-white text-gray-700 shadow-soft hover:bg-gray-50 dark:bg-gray-800 dark:text-gray-100 dark:border-white/10">
            <svg id="sun" class="h-5 w-5 block dark:hidden" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="4"/><path d="M12 2v2m0 16v2m10-10h-2M4 12H2m15.364-7.364-1.414 1.414M8.05 16.95l-1.414 1.414m0-11.314L8.05 8.05m9.9 9.9-1.414-1.414"/></svg>
            <svg id="moon" class="h-5 w-5 hidden dark:block" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/></svg>
          </button>

          @if (Route::has('login'))
            <div class="hidden sm:flex items-center gap-2">
              @auth
                <a href="{{ url('/dashboard') }}" class="px-4 py-2 text-sm font-medium text-gray-700 hover:text-brand-600 dark:text-gray-200">Dashboard</a>
              @else
                <a href="{{ route('login') }}" class="px-4 py-2 text-sm font-medium text-gray-700 hover:text-brand-600 dark:text-gray-200">Log in</a>
                @if (Route::has('register'))
                  <a href="{{ route('register') }}" class="rounded-xl border border-black/5 px-4 py-2 text-sm font-semibold text-gray-800 hover:bg-gray-50 dark:text-white dark:border-white/10 dark:hover:bg-white/10">Register</a>
                @endif
              @endauth
            </div>
          @endif

          <!-- Mobile menu button -->
          <button id="menuBtn" class="md:hidden inline-flex h-9 w-9 items-center justify-center rounded-lg border border-black/5 bg-white text-gray-700 shadow-soft hover:bg-gray-50 dark:bg-gray-800 dark:text-gray-100 dark:border-white/10" aria-label="Open menu">
            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 6h16M4 12h16M4 18h16"/></svg>
          </button>
        </div>
      </div>

      <!-- Mobile dropdown -->
      <div id="mobileMenu" class="md:hidden hidden border-t border-black/5 bg-white/70 backdrop-blur dark:bg-gray-900/60 dark:border-white/10">
        <div class="container py-3 flex flex-col gap-2 text-sm">
          <a href="#features" class="px-3 py-2 rounded-lg hover:bg-gray-50 dark:hover:bg-white/10">Features</a>
          <a href="#how" class="px-3 py-2 rounded-lg hover:bg-gray-50 dark:hover:bg-white/10">How it works</a>
          <a href="#pricing" class="px-3 py-2 rounded-lg hover:bg-gray-50 dark:hover:bg-white/10">Pricing</a>
          @if (Route::has('login'))
            @auth
              <a href="{{ url('/dashboard') }}" class="px-3 py-2 rounded-lg hover:bg-gray-50 dark:hover:bg-white/10">Dashboard</a>
            @else
              <div class="h-px bg-black/5 dark:bg-white/10 my-2"></div>
              <a href="{{ route('login') }}" class="px-3 py-2 rounded-lg hover:bg-gray-50 dark:hover:bg-white/10">Log in</a>
              @if (Route::has('register'))
                <a href="{{ route('register') }}" class="px-3 py-2 rounded-lg hover:bg-gray-50 dark:hover:bg-white/10">Register</a>
              @endif
            @endauth
          @endif
        </div>
      </div>
    </header>

    <!-- HERO -->
    <main class="relative">
      <section class="container pt-16 md:pt-24">
        <div class="grid items-center gap-10 md:grid-cols-2">
          <div class="text-center md:text-left">
            <div class="inline-flex items-center gap-2 rounded-full border border-black/5 bg-white/70 px-3 py-1 text-xs font-medium text-gray-600 shadow-soft dark:bg-white/10 dark:text-gray-300 dark:border-white/10">
              <span class="inline-block h-2 w-2 animate-pulse rounded-full bg-emerald-500"></span>
              New: Real‑time boards & reports
            </div>
            <h1 class="mt-5 text-4xl font-bold tracking-tight sm:text-5xl lg:text-6xl">
              Project Management <span class="text-gradient">Simplified</span>
            </h1>
            <p class="mt-5 text-lg text-gray-600 dark:text-gray-300">
              Streamline your workflow with an intuitive, collaborative tool designed for teams of all sizes—boards, tasks, and progress analytics in one place.
            </p>
            <div class="mt-8 flex flex-col items-center gap-3 sm:flex-row md:justify-start">
              <a href="/admin" class="btn-primary">Access Admin Panel</a>
              <a href="#features" class="inline-flex items-center gap-2 rounded-xl px-5 py-3 font-semibold ring-1 ring-inset ring-black/10 hover:bg-gray-50 dark:ring-white/20 dark:hover:bg-white/10">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m5 12 5 5L20 7"/></svg>
                See Features
              </a>
            </div>
            <p class="mt-4 text-sm text-gray-500 dark:text-gray-400">No credit card needed · 14‑day trial</p>
          </div>

          <!-- Illustrative card -->
          <div class="relative">
            <div class="card p-4 md:p-6">
              <div class="rounded-xl border border-black/5 bg-white p-4 shadow-soft dark:bg-gray-900 dark:border-white/10">
                <div class="flex items-center justify-between">
                  <div class="flex items-center gap-2">
                    <span class="h-3 w-3 rounded-full bg-rose-400"></span>
                    <span class="h-3 w-3 rounded-full bg-amber-400"></span>
                    <span class="h-3 w-3 rounded-full bg-emerald-400"></span>
                  </div>
                  <span class="text-xs font-medium text-gray-500">Sprint Board</span>
                </div>
                <div class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-3">
                  <div class="rounded-lg border border-black/5 p-3 text-sm dark:border-white/10">
                    <p class="font-semibold">To Do</p>
                    <ul class="mt-2 space-y-2">
                      <li class="rounded-md bg-gray-50 p-2 dark:bg-white/5">Create backlog</li>
                      <li class="rounded-md bg-gray-50 p-2 dark:bg-white/5">Invite team</li>
                    </ul>
                  </div>
                  <div class="rounded-lg border border-black/5 p-3 text-sm dark:border-white/10">
                    <p class="font-semibold">In Progress</p>
                    <ul class="mt-2 space-y-2">
                      <li class="rounded-md bg-gray-50 p-2 dark:bg-white/5">Design dashboard</li>
                    </ul>
                  </div>
                  <div class="rounded-lg border border-black/5 p-3 text-sm dark:border-white/10">
                    <p class="font-semibold">Done</p>
                    <ul class="mt-2 space-y-2">
                      <li class="rounded-md bg-gray-50 p-2 dark:bg-white/5">Project setup</li>
                    </ul>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>

      <!-- FEATURES -->
      <section id="features" class="container py-16 sm:py-24">
        <div class="mx-auto max-w-3xl text-center">
          <h2 class="text-3xl font-bold tracking-tight sm:text-4xl">Everything you need to ship on time</h2>
          <p class="mt-3 text-gray-600 dark:text-gray-300">Powerful features with a clean, modern experience.</p>
        </div>
        <div class="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
          <!-- Feature 1 -->
          <div class="card p-6">
            <span class="feature-icon">
              <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 5H7A2 2 0 0 0 5 7v12a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2h-2M9 5a2 2 0 0 0 2 2h2a2 2 0 0 0 2-2M12 12h3M12 16h3M9 12h.01M9 16h.01"/></svg>
            </span>
            <h3 class="mt-4 text-lg font-semibold">Task Management</h3>
            <p class="mt-2 text-gray-600 dark:text-gray-300">Create, assign, and track tasks. Set priorities and deadlines to keep everyone aligned.</p>
          </div>
          <!-- Feature 2 -->
          <div class="card p-6">
            <span class="feature-icon">
              <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 20h5v-2a4 4 0 0 0-7.356-1.857M7 20H2v-2a4 4 0 0 1 7.356-1.857M15 7a3 3 0 1 1-6 0 3 3 0 0 1 6 0z"/></svg>
            </span>
            <h3 class="mt-4 text-lg font-semibold">Team Collaboration</h3>
            <p class="mt-2 text-gray-600 dark:text-gray-300">Real-time updates, mentions, and activity feed. Keep everyone in the loop.</p>
          </div>
          <!-- Feature 3 -->
          <div class="card p-6">
            <span class="feature-icon">
              <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 21V13a2 2 0 0 1 2-2h2a2 2 0 0 1 2 2v8M11 21V9a2 2 0 0 1 2-2h2a2 2 0 0 1 2 2v12M17 21V5a2 2 0 0 1 2-2h2"/></svg>
            </span>
            <h3 class="mt-4 text-lg font-semibold">Progress Tracking</h3>
            <p class="mt-2 text-gray-600 dark:text-gray-300">Visualize progress with boards and reports. Identify bottlenecks quickly.</p>
          </div>
          <!-- Feature 4 -->
          <div class="card p-6">
            <span class="feature-icon">
              <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 20l9-5-9-5-9 5 9 5z"/><path d="M12 12l9-5-9-5-9 5 9 5z"/></svg>
            </span>
            <h3 class="mt-4 text-lg font-semibold">Secure & Reliable</h3>
            <p class="mt-2 text-gray-600 dark:text-gray-300">Best‑practice security and robust infrastructure to keep your data safe.</p>
          </div>
          <!-- Feature 5 -->
          <div class="card p-6">
            <span class="feature-icon">
              <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 3h7v7H3zM14 3h7v7h-7zM14 14h7v7h-7zM3 14h7v7H3z"/></svg>
            </span>
            <h3 class="mt-4 text-lg font-semibold">Customizable Boards</h3>
            <p class="mt-2 text-gray-600 dark:text-gray-300">Fit your team’s workflow with flexible columns, tags, and filters.</p>
          </div>
          <!-- Feature 6 -->
          <div class="card p-6">
            <span class="feature-icon">
              <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 18V5l12-2v13"/><circle cx="6" cy="18" r="3"/><circle cx="18" cy="16" r="3"/></svg>
            </span>
            <h3 class="mt-4 text-lg font-semibold">Integrations</h3>
            <p class="mt-2 text-gray-600 dark:text-gray-300">Connect with Slack, Git, and your favorite tools for seamless work.</p>
          </div>
        </div>

        <!-- CTA under features -->
        <div class="mt-12 flex flex-col items-center gap-3 text-center">
          <a href="/admin" class="btn-primary">Start Managing Now</a>
          <p class="text-sm text-gray-500 dark:text-gray-400">Manage your projects and team from our powerful admin dashboard</p>
        </div>
      </section>

      <!-- SIMPLE PRICING PREVIEW (anchor target) -->
      <section id="pricing" class="container pb-20">
        <div class="mx-auto max-w-3xl text-center">
          <h2 class="text-3xl font-bold tracking-tight sm:text-4xl">Fair, simple pricing</h2>
          <p class="mt-3 text-gray-600 dark:text-gray-300">Only pay for what you use. Upgrade or cancel anytime.</p>
        </div>
        <div class="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
          <div class="card p-6">
            <p class="text-sm font-semibold text-gray-600 dark:text-gray-300">Starter</p>
            <p class="mt-2 text-3xl font-bold">Free</p>
            <ul class="mt-4 space-y-2 text-sm text-gray-600 dark:text-gray-300">
              <li>Up to 3 projects</li>
              <li>Kanban board</li>
              <li>Email support</li>
            </ul>
            <a href="#" class="mt-6 w-full btn-primary">Get Started</a>
          </div>
          <div class="card ring-2 ring-brand-500 p-6">
            <p class="text-sm font-semibold text-brand-600">Pro</p>
            <p class="mt-2 text-3xl font-bold">$4<span class="text-base font-medium text-gray-500">/user</span></p>
            <ul class="mt-4 space-y-2 text-sm text-gray-600 dark:text-gray-300">
              <li>Unlimited projects</li>
              <li>Advanced reports</li>
              <li>Priority support</li>
            </ul>
            <a href="#" class="mt-6 w-full btn-primary">Try Pro</a>
          </div>
          <div class="card p-6">
            <p class="text-sm font-semibold text-gray-600 dark:text-gray-300">Enterprise</p>
            <p class="mt-2 text-3xl font-bold">Custom</p>
            <ul class="mt-4 space-y-2 text-sm text-gray-600 dark:text-gray-300">
              <li>SAML/SSO</li>
              <li>Dedicated success manager</li>
              <li>Uptime SLA</li>
            </ul>
<a href="https://wa.me/6285161597598" target="_blank" rel="noopener" class="mt-6 w-full btn-primary">Contact Sales</a>
          </div>
        </div>
      </section>
    </main>

    <footer class="border-t border-black/5 bg-white/70 py-10 text-center backdrop-blur dark:bg-gray-900/60 dark:border-white/10">
      <div class="container">
        <p class="text-gray-600 dark:text-gray-300">© {{ date('Y') }} PioneerSolve. All rights reserved.</p>
        <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">pioneersolve.id</p>
      </div>
    </footer>

    <script>
      // Dark mode preference
      const root = document.documentElement;
      const storedTheme = localStorage.getItem('theme');
      if (storedTheme === 'dark' || (!storedTheme && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
        root.classList.add('dark');
      }

      document.getElementById('themeToggle')?.addEventListener('click', () => {
        root.classList.toggle('dark');
        localStorage.setItem('theme', root.classList.contains('dark') ? 'dark' : 'light');
      });

      // Mobile menu toggle
      const menuBtn = document.getElementById('menuBtn');
      const mobileMenu = document.getElementById('mobileMenu');
      menuBtn?.addEventListener('click', () => mobileMenu.classList.toggle('hidden'));
    </script>
  </body>
</html>