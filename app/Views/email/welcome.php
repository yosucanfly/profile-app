<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: 'Segoe UI', Arial, sans-serif; background: #f4f6f9; margin: 0; padding: 0; }
        .wrapper { max-width: 560px; margin: 30px auto; background: #fff; border-radius: 12px; overflow: hidden; box-shadow: 0 2px 12px rgba(0,0,0,.08); }
        .header { background: linear-gradient(135deg, #1a73e8, #0d47a1); padding: 32px 36px; text-align: center; }
        .header h1 { color: #fff; font-size: 1.5rem; margin: 0; }
        .header p  { color: rgba(255,255,255,.8); margin: 6px 0 0; font-size: .9rem; }
        .body { padding: 32px 36px; color: #444; line-height: 1.7; font-size: .95rem; }
        .body h2 { color: #1a73e8; font-size: 1.15rem; margin-bottom: 12px; }
        .cta { display: inline-block; margin: 20px 0; padding: 12px 28px; background: #1a73e8; color: #fff; border-radius: 8px; text-decoration: none; font-weight: 600; }
        .footer { background: #f8f9fa; padding: 16px 36px; text-align: center; font-size: .78rem; color: #999; }
    </style>
</head>
<body>
<div class="wrapper">
    <div class="header">
        <h1>🧑‍💼 CI4 Profile App</h1>
        <p>Welcome aboard!</p>
    </div>
    <div class="body">
        <h2>Hello, <?= esc($name) ?>! 👋</h2>
        <p>
            Your profile has been successfully created on <strong>CI4 Profile App</strong>.
            You are now part of our system and can be found in the user listing.
        </p>
        <p>
            This application was built using <strong>CodeIgniter 4</strong>, featuring:
        </p>
        <ul style="padding-left:18px; margin:10px 0;">
            <li>Secure file upload with MIME validation</li>
            <li>Paginated user listing with search</li>
            <li>SMTP email delivery</li>
            <li>Robust error handling &amp; logging</li>
        </ul>
        <a href="#" class="cta">View Your Profile</a>
        <p style="font-size:.85rem; color:#999; margin-top:16px;">
            If you did not create this account, please disregard this email.
        </p>
    </div>
    <div class="footer">
        &copy; <?= date('Y') ?> CI4 Profile App &mdash; Weeks 12–13 Activity &mdash; BS IT
    </div>
</div>
</body>
</html>
