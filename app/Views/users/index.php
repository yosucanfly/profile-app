<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Profiles — CI4 App</title>
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f0f4f8;
            color: #333;
            min-height: 100vh;
        }

        /* ── NAV ── */
        nav {
            background: linear-gradient(135deg, #1a73e8, #0d47a1);
            padding: 14px 32px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            box-shadow: 0 2px 8px rgba(0,0,0,.25);
        }
        nav .brand { color: #fff; font-size: 1.3rem; font-weight: 700; letter-spacing: .5px; }
        nav a.btn-nav {
            background: rgba(255,255,255,.15);
            color: #fff;
            padding: 8px 18px;
            border-radius: 6px;
            text-decoration: none;
            font-size: .9rem;
            transition: background .2s;
        }
        nav a.btn-nav:hover { background: rgba(255,255,255,.3); }

        /* ── CONTAINER ── */
        .container { max-width: 960px; margin: 36px auto; padding: 0 16px; }

        /* ── ALERTS ── */
        .alert {
            padding: 12px 18px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: .93rem;
        }
        .alert-success { background: #d4edda; color: #155724; border-left: 4px solid #28a745; }
        .alert-danger  { background: #f8d7da; color: #721c24; border-left: 4px solid #dc3545; }

        /* ── CARD ── */
        .card {
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 2px 12px rgba(0,0,0,.08);
            padding: 28px;
        }

        /* ── SEARCH BAR ── */
        .search-bar {
            display: flex;
            gap: 10px;
            margin-bottom: 22px;
        }
        .search-bar input {
            flex: 1;
            padding: 10px 16px;
            border: 1px solid #d0d7de;
            border-radius: 8px;
            font-size: .95rem;
            outline: none;
            transition: border-color .2s;
        }
        .search-bar input:focus { border-color: #1a73e8; }
        .search-bar button {
            padding: 10px 22px;
            background: #1a73e8;
            color: #fff;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: .95rem;
            transition: background .2s;
        }
        .search-bar button:hover { background: #1558b0; }
        .search-bar a.clear {
            padding: 10px 16px;
            background: #e9ecef;
            color: #555;
            border-radius: 8px;
            text-decoration: none;
            font-size: .9rem;
            display: flex;
            align-items: center;
        }

        /* ── TABLE ── */
        .result-meta { font-size: .88rem; color: #666; margin-bottom: 14px; }
        table { width: 100%; border-collapse: collapse; }
        thead th {
            background: #f6f8fa;
            text-align: left;
            padding: 11px 14px;
            font-size: .85rem;
            font-weight: 600;
            color: #555;
            border-bottom: 2px solid #e1e4e8;
        }
        tbody tr { border-bottom: 1px solid #f0f0f0; transition: background .15s; }
        tbody tr:hover { background: #f9fbff; }
        tbody td { padding: 12px 14px; font-size: .93rem; vertical-align: middle; }

        .avatar-thumb {
            width: 42px;
            height: 42px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid #e1e4e8;
        }
        .avatar-placeholder {
            width: 42px;
            height: 42px;
            border-radius: 50%;
            background: #d0e6ff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.1rem;
            font-weight: 700;
            color: #1a73e8;
        }

        .badge {
            display: inline-block;
            padding: 3px 10px;
            border-radius: 20px;
            font-size: .78rem;
            background: #e8f0fe;
            color: #1a73e8;
        }

        .actions { display: flex; gap: 8px; }
        .btn-sm {
            padding: 5px 14px;
            border-radius: 6px;
            font-size: .82rem;
            text-decoration: none;
            cursor: pointer;
            border: none;
            transition: opacity .2s;
        }
        .btn-sm:hover { opacity: .8; }
        .btn-view   { background: #e8f0fe; color: #1a73e8; }
        .btn-delete { background: #fdecea; color: #c0392b; }

        /* ── EMPTY STATE ── */
        .empty-state {
            text-align: center;
            padding: 48px 0;
            color: #999;
        }
        .empty-state .icon { font-size: 3rem; margin-bottom: 12px; }
        .empty-state p { font-size: 1rem; }

        /* ── PAGINATION ── */
        .pagination-wrap {
            margin-top: 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
        }
        .pagination-wrap .info { font-size: .85rem; color: #666; }

        /* CI4 pager overrides */
        .pagination { display: flex; gap: 6px; list-style: none; }
        .pagination li a, .pagination li span {
            display: block;
            padding: 7px 13px;
            border-radius: 6px;
            font-size: .88rem;
            text-decoration: none;
            color: #1a73e8;
            background: #e8f0fe;
            transition: background .2s;
        }
        .pagination li.active span,
        .pagination li a:hover {
            background: #1a73e8;
            color: #fff;
        }
        .pagination li.disabled span {
            background: #f0f0f0;
            color: #bbb;
            cursor: default;
        }
    </style>
</head>
<body>

<nav>
    <span class="brand">🧑‍💼 CI4 Profile App</span>
    <a href="<?= base_url('users/create') ?>" class="btn-nav">+ Add User</a>
</nav>

<div class="container">

    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger"><?= session()->getFlashdata('error') ?></div>
    <?php endif; ?>

    <div class="card">
        <h2 style="margin-bottom:20px; font-size:1.3rem; color:#222;">User Profiles</h2>

        <!-- Search -->
        <form method="get" action="<?= base_url('users') ?>" class="search-bar">
            <input
                type="text"
                name="search"
                placeholder="Search by name or email…"
                value="<?= esc($keyword ?? '') ?>"
            >
            <button type="submit">🔍 Search</button>
            <?php if ($keyword): ?>
                <a href="<?= base_url('users') ?>" class="clear">✕ Clear</a>
            <?php endif; ?>
        </form>

        <!-- Result meta -->
        <?php if ($total > 0): ?>
            <p class="result-meta">
                <?php if ($keyword): ?>
                    Results for <strong>"<?= esc($keyword) ?>"</strong> —
                <?php endif; ?>
                Showing <strong><?= $start ?>–<?= $end ?></strong> of <strong><?= $total ?></strong> users
            </p>
        <?php endif; ?>

        <!-- Table -->
        <?php if (empty($users)): ?>
            <div class="empty-state">
                <div class="icon">👤</div>
                <p><?= $keyword ? 'No users match your search.' : 'No users yet. Add one!' ?></p>
            </div>
        <?php else: ?>
            <table>
                <thead>
                    <tr>
                        <th style="width:60px">Avatar</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Joined</th>
                        <th style="width:130px">Actions</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($users as $user): ?>
                    <tr>
                        <td>
                            <?php if ($user['avatar'] && file_exists(FCPATH . 'uploads/' . $user['avatar'])): ?>
                                <img
                                    src="<?= base_url('uploads/' . $user['avatar']) ?>"
                                    alt="<?= esc($user['name']) ?>"
                                    class="avatar-thumb"
                                >
                            <?php else: ?>
                                <div class="avatar-placeholder">
                                    <?= strtoupper(substr($user['name'], 0, 1)) ?>
                                </div>
                            <?php endif; ?>
                        </td>
                        <td><strong><?= esc($user['name']) ?></strong></td>
                        <td><?= esc($user['email']) ?></td>
                        <td>
                            <span class="badge">
                                <?= date('M d, Y', strtotime($user['created_at'])) ?>
                            </span>
                        </td>
                        <td>
                            <div class="actions">
                                <a href="<?= base_url('users/' . $user['id']) ?>" class="btn-sm btn-view">View</a>
                                <form method="post" action="<?= base_url('users/delete/' . $user['id']) ?>"
                                      onsubmit="return confirm('Delete this user?')">
                                    <?= csrf_field() ?>
                                    <button type="submit" class="btn-sm btn-delete">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>

            <!-- Pagination -->
            <div class="pagination-wrap">
                <span class="info">Page <?= $pager->getCurrentPage() ?> of <?= $pager->getPageCount() ?></span>
                <?= $pager->links() ?>
            </div>
        <?php endif; ?>
    </div>
</div>

</body>
</html>
