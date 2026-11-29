<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title')</title>
    <style>
        body { font-family: Arial, sans-serif; background:#f3f4f6; display:flex; justify-content:center; padding:40px 16px; }
        .card { background:#fff; padding:28px; border-radius:10px; width:100%; max-width:400px; box-shadow:0 2px 10px rgba(0,0,0,.08); }
        h1 { margin-top:0; font-size:22px; }
        label { display:block; margin:12px 0 4px; font-size:14px; }
        input { width:100%; padding:10px; border:1px solid #ccc; border-radius:6px; box-sizing:border-box; }
        button { width:100%; margin-top:18px; padding:11px; background:#2563eb; color:#fff; border:0; border-radius:6px; cursor:pointer; font-size:15px; }
        .success { background:#dcfce7; color:#166534; padding:10px; border-radius:6px; margin-bottom:12px; }
        .error { color:#b91c1c; font-size:13px; margin-top:4px; }
        .link { text-align:center; margin-top:16px; font-size:14px; }
    </style>
</head>
<body>
    <div class="card">
        @yield('content')
    </div>
</body>
</html>