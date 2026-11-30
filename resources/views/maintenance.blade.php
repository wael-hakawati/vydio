<!DOCTYPE html>
<html lang="{{ $locale }}" dir="{{ $locale === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>{{ $siteName }} — Maintenance</title>
    <style>
        body { font-family: Inter, system-ui, -apple-system, sans-serif; background: #f8fafc; color: #0f172a; margin: 0; min-height: 100vh; display: grid; place-items: center; padding: 1.5rem; }
        .card { max-width: 32rem; width: 100%; background: #ffffff; border: 1px solid #e2e8f0; border-radius: 1rem; padding: 2rem; box-shadow: 0 10px 30px rgba(15, 23, 42, 0.06); text-align: center; }
        .badge { display: inline-block; background: #eef2ff; color: #4f46e5; font-size: 0.75rem; font-weight: 600; padding: 0.25rem 0.75rem; border-radius: 9999px; margin-bottom: 1rem; }
        h1 { font-size: 1.5rem; margin: 0 0 0.75rem; }
        p { color: #475569; line-height: 1.6; margin: 0; }
    </style>
</head>
<body>
    <main class="card">
        <span class="badge">{{ $siteName }}</span>
        <h1>{{ $locale === 'ar' ? 'الموقع تحت الصيانة' : 'Scheduled Maintenance' }}</h1>
        <p>{{ $message }}</p>
    </main>
</body>
</html>
