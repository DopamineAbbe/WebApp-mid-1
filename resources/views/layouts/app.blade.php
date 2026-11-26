<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>@yield('title', 'BabyTrack')</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:wght@600;700&family=DM+Sans:wght@400;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('css/babytrack.css') }}">
<script>document.documentElement.classList.add('js')</script>
@stack('head')
</head>
<body class="{{ auth()->check() ? 'with-side' : 'guest' }}">
<div id="progress"></div>
<nav class="nav">
  <a class="brand" href="{{ route('home') }}">BabyTrack</a>
  @auth
    <a href="{{ route('dashboard') }}" @class(['on'=>request()->routeIs('dashboard','babies.*')])>My babies</a>
    <a href="{{ route('clinics') }}" @class(['on'=>request()->routeIs('clinics')])>Clinics</a>
    <a href="{{ route('feedback') }}" @class(['on'=>request()->routeIs('feedback')])>Feedback</a>
    @if(auth()->user()->is_admin)
      <span class="sidehead">Admin</span>
      <a href="{{ route('admin.clinics') }}" @class(['on'=>request()->routeIs('admin.clinics*')])>Manage clinics</a>
      <a href="{{ route('admin.feedback') }}" @class(['on'=>request()->routeIs('admin.feedback')])>Parent feedback</a>
    @endif
    <form class="inline logout" method="POST" action="{{ route('logout') }}">@csrf<span class="who">{{ auth()->user()->name }}</span><button class="small">Log out</button></form>
  @else
    <a href="{{ route('login') }}">Log in</a>
    <a href="{{ route('register') }}">Create account</a>
  @endauth
</nav>
<main class="@yield('mainclass', 'wrap')">
  @if(session('ok'))<div class="ok-msg">{{ session('ok') }}</div>@endif
  @yield('content')
  <p class="muted" style="margin-top:2rem;font-size:.85rem">BabyTrack helps you keep track of dates. It does not give medical advice. Ask your doctor about your baby's health.</p>
</main>
<script src="{{ asset('js/babytrack.js') }}" defer></script>
@stack('scripts')
</body>
</html>
