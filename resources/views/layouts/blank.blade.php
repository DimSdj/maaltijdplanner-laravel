<!doctype html>
<html lang="nl">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>@yield('title','Planner')</title>

  <!-- Tailwind via CDN -->
  <script src="https://cdn.tailwindcss.com"></script>
  <style>
    :root {
      --bg: #0f0f0f; --card:#171717; --muted:#9ca3af;
      --ring-carb:#ef4444; --ring-prot:#22c55e; --ring-fat:#fb923c; --accent:#22c55e;
    }
    body { background: var(--bg); }
    .ring-chart circle.bg{ stroke:#262626; }
    .ring-chart text { font-weight:700; }
  </style>
</head>
<body class="text-white min-h-screen flex flex-col">
  @yield('content')
</body>
</html>
