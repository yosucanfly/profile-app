<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add User — CI4 App</title>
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

        .container { max-width: 560px; margin: 40px auto; padding: 0 16px; }

        .card {
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 2px 12px rgba(0,0,0,.08);
            padding: 36px;
        }
        .card h2 { font-size: 1.35rem; color: #222; margin-bottom: 26px; }

        .alert-danger {
            background: #fdecea;
            border-left: 4px solid #e53935;
            padding: 12px 16px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: .9rem;
            color: #b71c1c;
        }
        .alert-danger ul { padding-left: 18px; margin-top: 6px; }

        .form-group { margin-bottom: 20px; }
        label {
            display: block;
            font-size: .88rem;
            font-weight: 600;
            color: #555;
            margin-bottom: 7px;
        }
        input[type="text"],
        input[type="email"] {
            width: 100%;
            padding: 10px 14px;
            border: 1px solid #d0d7de;
            border-radius: 8px;
            font-size: .95rem;
            outline: none;
            transition: border-color .2s;
        }
        input[type="text"]:focus,
        input[type="email"]:focus {
            border-color: #1a73e8;
            box-shadow: 0 0 0 3px rgba(26,115,232,.12);
        }
        .field-error {
            font-size: .8rem;
            color: #c0392b;
            margin-top: 5px;
        }

        /* ── File Upload Drop Zone ── */
        .upload-zone {
            border: 2px dashed #c8d8f0;
            border-radius: 10px;
            padding: 28px;
            text-align: center;
            cursor: pointer;
            transition: border-color .2s, background .2s;
            background: #f7f9ff;
            position: relative;
        }
        .upload-zone:hover,
        .upload-zone.drag-over {
            border-color: #1a73e8;
            background: #eef3fd;
        }
        .upload-zone input[type="file"] {
            position: absolute;
            inset: 0;
            opacity: 0;
            cursor: pointer;
            width: 100%;
            height: 100%;
        }
        .upload-zone .icon { font-size: 2.2rem; margin-bottom: 8px; }
        .upload-zone p { font-size: .88rem; color: #666; }
        .upload-zone .hint { font-size: .77rem; color: #999; margin-top: 4px; }
        #preview-wrap { margin-top: 14px; text-align: center; display: none; }
        #preview-wrap img {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid #1a73e8;
        }
        #preview-wrap p { font-size: .8rem; color: #666; margin-top: 6px; }

        /* ── Submit ── */
        .form-actions { margin-top: 28px; display: flex; gap: 12px; }
        .btn-primary {
            flex: 1;
            padding: 12px;
            background: linear-gradient(135deg, #1a73e8, #0d47a1);
            color: #fff;
            border: none;
            border-radius: 8px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: opacity .2s;
        }
        .btn-primary:hover { opacity: .88; }
        .btn-back {
            padding: 12px 22px;
            background: #f0f4f8;
            color: #555;
            border: none;
            border-radius: 8px;
            font-size: .95rem;
            cursor: pointer;
            text-decoration: none;
            display: flex;
            align-items: center;
        }
        .btn-back:hover { background: #e2e8f0; }

        /* Info box */
        .info-box {
            background: #e8f0fe;
            border-radius: 8px;
            padding: 12px 16px;
            font-size: .82rem;
            color: #1a56c4;
            margin-bottom: 24px;
        }
        .info-box strong { display: block; margin-bottom: 4px; font-size: .85rem; }
    </style>
</head>
<body>

<nav>
    <span class="brand">🧑‍💼 CI4 Profile App</span>
    <a href="<?= base_url('users') ?>">← Back to Users</a>
</nav>

<div class="container">
    <div class="card">
        <h2>➕ Add New User</h2>

        <?php if (session()->getFlashdata('errors') || isset($errors)): ?>
            <div class="alert-danger">
                <strong>Please fix the following:</strong>
                <ul>
                    <?php foreach ((session()->getFlashdata('errors') ?? $errors ?? []) as $err): ?>
                        <li><?= esc($err) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <div class="info-box">
            <strong>📋 Upload Requirements</strong>
            Accepted formats: PNG, JPG, JPEG, GIF — Max size: 2 MB
        </div>

        <form action="<?= base_url('users/store') ?>" method="post" enctype="multipart/form-data">
            <?= csrf_field() ?>

            <div class="form-group">
                <label for="name">Full Name</label>
                <input
                    type="text"
                    id="name"
                    name="name"
                    value="<?= old('name') ?>"
                    placeholder="e.g. Juan dela Cruz"
                    required
                >
            </div>

            <div class="form-group">
                <label for="email">Email Address</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    value="<?= old('email') ?>"
                    placeholder="e.g. juan@example.com"
                    required
                >
            </div>

            <div class="form-group">
                <label>Profile Photo</label>
                <div class="upload-zone" id="drop-zone">
                    <input type="file" name="avatar" id="avatar" accept="image/*">
                    <div class="icon">🖼️</div>
                    <p>Click to browse or drag & drop your photo</p>
                    <p class="hint">PNG, JPG, JPEG, GIF · Max 2 MB</p>
                </div>
                <div id="preview-wrap">
                    <img id="preview-img" src="" alt="Preview">
                    <p id="preview-name"></p>
                </div>
            </div>

            <div class="form-actions">
                <a href="<?= base_url('users') ?>" class="btn-back">Cancel</a>
                <button type="submit" class="btn-primary">Create User</button>
            </div>
        </form>
    </div>
</div>

<script>
    const input     = document.getElementById('avatar');
    const dropZone  = document.getElementById('drop-zone');
    const previewW  = document.getElementById('preview-wrap');
    const previewI  = document.getElementById('preview-img');
    const previewN  = document.getElementById('preview-name');

    input.addEventListener('change', function () {
        const file = this.files[0];
        if (!file) return;
        previewI.src   = URL.createObjectURL(file);
        previewN.textContent = file.name + ' (' + (file.size / 1024).toFixed(1) + ' KB)';
        previewW.style.display = 'block';
    });

    // Drag & drop visual feedback
    dropZone.addEventListener('dragover',  e => { e.preventDefault(); dropZone.classList.add('drag-over'); });
    dropZone.addEventListener('dragleave', () => dropZone.classList.remove('drag-over'));
    dropZone.addEventListener('drop',      e => {
        e.preventDefault();
        dropZone.classList.remove('drag-over');
        const file = e.dataTransfer.files[0];
        if (file && file.type.startsWith('image/')) {
            const dt   = new DataTransfer();
            dt.items.add(file);
            input.files = dt.files;
            previewI.src = URL.createObjectURL(file);
            previewN.textContent = file.name + ' (' + (file.size / 1024).toFixed(1) + ' KB)';
            previewW.style.display = 'block';
        }
    });
</script>

</body>
</html>
