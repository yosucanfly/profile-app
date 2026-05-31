<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($user['name']) ?> — Profile</title>
    <script>
        tailwind.config = {
            theme: { extend: { colors: { brand: { DEFAULT: '#4f46e5', hover: '#4338ca', focus: '#6366f1' } } } }
        <!DOCTYPE html>
        <html lang="en">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title><?= esc($user['name']) ?> — Profile</title>
            <style>
                *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

                body {
                    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
                    background: #f0f4f8;
                    color: #333;
                    min-height: 100vh;
                }

                nav {
                    background: linear-gradient(135deg, #1a73e8, #0d47a1);
                    padding: 14px 32px;
                    display: flex;
                    align-items: center;
                    justify-content: space-between;
                    box-shadow: 0 2px 8px rgba(0,0,0,.25);
                }
                nav .brand { color: #fff; font-size: 1.3rem; font-weight: 700; }
                nav a { color: rgba(255,255,255,.85); text-decoration: none; font-size: .9rem; }
                nav a:hover { color: #fff; }

                .container { max-width: 480px; margin: 40px auto; padding: 0 16px; }

                .profile-card {
                    background: #fff;
                    border-radius: 16px;
                    box-shadow: 0 2px 16px rgba(0,0,0,.1);
                    overflow: hidden;
                    text-align: center;
                }

                .profile-header {
                    background: linear-gradient(135deg, #1a73e8, #0d47a1);
                    padding: 36px 24px 20px;
                }
                .profile-header .avatar-wrap {
                    width: 100px;
                    height: 100px;
                    border-radius: 50%;
                    border: 4px solid rgba(255,255,255,.8);
                    margin: 0 auto 14px;
                    overflow: hidden;
                    background: #d0e6ff;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    font-size: 2.5rem;
                    font-weight: 700;
                    color: #1a73e8;
                }
                .profile-header .avatar-wrap img {
                    width: 100%;
                    height: 100%;
                    object-fit: cover;
                }
                .profile-header h1 { color: #fff; font-size: 1.5rem; font-weight: 700; }
                .profile-header p  { color: rgba(255,255,255,.8); font-size: .9rem; margin-top: 4px; }

                .profile-body { padding: 28px; }

                .info-row {
                    display: flex;
                    align-items: center;
                    gap: 12px;
                    padding: 14px 0;
                    border-bottom: 1px solid #f0f0f0;
                }
                .info-row:last-of-type { border-bottom: none; }
                .info-row .icon { font-size: 1.3rem; width: 32px; text-align: center; }
                .info-row .text {}
                .info-row .text .label { font-size: .75rem; color: #999; font-weight: 600; text-transform: uppercase; letter-spacing: .5px; }
                .info-row .text .value { font-size: .98rem; color: #333; margin-top: 2px; }

                .btn-back {
                    display: inline-block;
                    margin-top: 24px;
                    padding: 11px 28px;
                    background: linear-gradient(135deg, #1a73e8, #0d47a1);
                    color: #fff;
                    border-radius: 8px;
                    text-decoration: none;
                    font-size: .95rem;
                    font-weight: 600;
                    transition: opacity .2s;
                }
                .btn-back:hover { opacity: .85; }
            </style>
        </head>
        <body>

        <nav>
            <span class="brand">🧑‍💼 CI4 Profile App</span>
            <a href="<?= base_url('users') ?>">← Back to Users</a>
        </nav>

        <div class="container">
            <div class="profile-card">
                <div class="profile-header">
                    <div class="avatar-wrap">
                        <?php if ($user['avatar'] && file_exists(FCPATH . 'uploads/' . $user['avatar'])): ?>
                            <img src="<?= base_url('uploads/' . $user['avatar']) ?>" alt="Avatar">
                        <?php else: ?>
                            <?= strtoupper(substr($user['name'], 0, 1)) ?>
                        <?php endif; ?>
                    </div>
                    <h1><?= esc($user['name']) ?></h1>
                    <p>User Profile</p>
                </div>

                <div class="profile-body">
                    <div class="info-row">
                        <span class="icon">🆔</span>
                        <div class="text">
                            <div class="label">User ID</div>
                            <div class="value">#<?= $user['id'] ?></div>
                        </div>
                    </div>
                    <div class="info-row">
                        <span class="icon">📧</span>
                        <div class="text">
                            <div class="label">Email Address</div>
                            <div class="value"><?= esc($user['email']) ?></div>
                        </div>
                    </div>
                    <div class="info-row">
                        <span class="icon">📅</span>
                        <div class="text">
                            <div class="label">Joined</div>
                            <div class="value"><?= date('F d, Y — h:i A', strtotime($user['created_at'])) ?></div>
                        </div>
                    </div>
                    <div class="info-row">
                        <span class="icon">🖼️</span>
                        <div class="text">
                            <div class="label">Profile Photo</div>
                            <div class="value"><?= $user['avatar'] ? esc($user['avatar']) : 'No photo uploaded' ?></div>
                        </div>
                    </div>

                    <a href="<?= base_url('users') ?>" class="btn-back">← Back to All Users</a>
                </div>
            </div>
        </div>

        </body>
        </html>
