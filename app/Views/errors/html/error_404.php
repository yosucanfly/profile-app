<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>404 — Page Not Found</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #f0f4f8; display: flex; align-items: center; justify-content: center; min-height: 100vh; margin: 0; }
        .box { text-align: center; background: #fff; padding: 56px 48px; border-radius: 16px; box-shadow: 0 2px 16px rgba(0,0,0,.1); max-width: 440px; }
        .box .code { font-size: 5rem; font-weight: 900; color: #1a73e8; line-height: 1; }
        .box h2 { font-size: 1.4rem; color: #333; margin: 12px 0 8px; }
        .box p  { color: #777; font-size: .95rem; margin-bottom: 28px; }
        .box a  { display: inline-block; padding: 11px 28px; background: #1a73e8; color: #fff; border-radius: 8px; text-decoration: none; font-weight: 600; }
        .box a:hover { background: #1558b0; }
    </style>
</head>
<body>
<div class="box">
    <div class="code">404</div>
    <h2>Page Not Found</h2>
    <p><?= esc($message ?? 'The page you requested could not be found.') ?></p>
    <a href="<?= base_url('users') ?>">← Go Back Home</a>
</div>
</body>
</html>
