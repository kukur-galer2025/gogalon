<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>403 — Akses Ditolak | GO GALON</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Inter', sans-serif; background: #0f172a; min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 1rem; }
        .card { background: white; border-radius: 1.5rem; padding: 3rem; text-align: center; max-width: 420px; width: 100%; box-shadow: 0 25px 50px rgba(0,0,0,0.4); }
        .icon { width: 80px; height: 80px; background: #fef2f2; border-radius: 1.25rem; display: flex; align-items: center; justify-content: center; margin: 0 auto 1.5rem; }
        .icon svg { width: 40px; height: 40px; color: #ef4444; }
        h1 { font-size: 4rem; font-weight: 800; color: #1e293b; line-height: 1; }
        h2 { font-size: 1.25rem; font-weight: 700; color: #1e293b; margin-top: 0.5rem; }
        p { color: #64748b; font-size: 0.875rem; margin-top: 0.75rem; line-height: 1.6; }
        .role-badge { display: inline-block; background: #eff6ff; color: #1d4ed8; font-size: 0.75rem; font-weight: 700; padding: 0.25rem 0.75rem; border-radius: 0.5rem; margin-top: 1rem; }
        .btn { display: inline-flex; align-items: center; gap: 0.5rem; margin-top: 1.5rem; padding: 0.75rem 1.5rem; background: #2563eb; color: white; font-weight: 600; font-size: 0.875rem; border-radius: 0.75rem; text-decoration: none; transition: all 0.2s; }
        .btn:hover { background: #1d4ed8; transform: translateY(-1px); box-shadow: 0 4px 12px rgba(37,99,235,0.4); }
    </style>
</head>
<body>
    <div class="card">
        <div class="icon">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"></path></svg>
        </div>
        <h1>403</h1>
        <h2>Akses Ditolak</h2>
        <p>Anda tidak memiliki hak akses untuk menggunakan halaman ini. Silakan hubungi Admin untuk informasi lebih lanjut.</p>
        @auth
            <div class="role-badge">Role Anda: {{ auth()->user()->role_label }}</div>
        @endauth
        <a href="{{ url()->previous() === url()->current() ? route('sales.index') : url()->previous() }}" class="btn">
            <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            Kembali
        </a>
    </div>
</body>
</html>
