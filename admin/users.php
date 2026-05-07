<?php
require_once __DIR__ . '/includes/functions.php';
requireAdmin();
$currentPage = 'users';
$pageTitle   = 'User Management';

if (isset($_GET['toggle'])) {
    $uid = (int)$_GET['toggle'];
    $pdo->prepare("UPDATE users SET status = 1 - status WHERE id=?")->execute([$uid]);
    setFlash('success','User status updated.'); header('Location: users.php'); exit;
}

$search  = sanitize($_GET['search'] ?? '');
$perPage = 20;
$page    = max(1,(int)($_GET['page'] ?? 1));
$offset  = ($page-1)*$perPage;
$where   = $search ? "WHERE name LIKE '%$search%' OR email LIKE '%$search%' OR phone LIKE '%$search%'" : '';
$total   = $pdo->query("SELECT COUNT(*) FROM users $where")->fetchColumn();
$users   = $pdo->query("SELECT u.*, (SELECT COUNT(*) FROM orders o WHERE o.user_id=u.id) AS order_count FROM users u $where ORDER BY u.created_at DESC LIMIT $perPage OFFSET $offset")->fetchAll();
$totalPages = ceil($total/$perPage);

include 'includes/header.php';
$flash = getFlash(); if ($flash): ?>
<div class="alert alert-<?= $flash['type'] ?>"><?= htmlspecialchars($flash['message']) ?></div>
<?php endif; ?>

<div class="admin-toolbar">
    <form method="GET" style="display:flex;gap:10px;flex:1;">
        <div class="admin-search"><input type="text" name="search" placeholder="Search by name, email, phone..." value="<?= htmlspecialchars($search) ?>"></div>
        <button type="submit" class="btn btn-dark btn-sm"><i class="fa fa-search"></i></button>
        <?php if ($search): ?><a href="users.php" class="btn btn-outline btn-sm">Clear</a><?php endif; ?>
    </form>
    <div style="font-size:0.85rem;color:var(--mid);"><?= $total ?> users registered</div>
</div>

<div class="admin-card">
    <div style="overflow-x:auto;">
        <table class="admin-table">
            <thead><tr><th>#</th><th>Name</th><th>Email</th><th>Phone</th><th>Orders</th><th>Joined</th><th>Status</th><th>Actions</th></tr></thead>
            <tbody>
            <?php foreach ($users as $u): ?>
            <tr>
                <td><?= $u['id'] ?></td>
                <td><div style="display:flex;align-items:center;gap:10px;">
                    <div style="width:32px;height:32px;background:var(--accent);color:white;border-radius:50%;display:grid;place-items:center;font-weight:700;font-size:0.85rem;flex-shrink:0;"><?= strtoupper(substr($u['name'],0,1)) ?></div>
                    <strong><?= htmlspecialchars($u['name']) ?></strong>
                </div></td>
                <td><?= htmlspecialchars($u['email']) ?></td>
                <td><?= htmlspecialchars($u['phone'] ?? '-') ?></td>
                <td><span class="badge badge-active"><?= $u['order_count'] ?></span></td>
                <td><?= date('d M Y', strtotime($u['created_at'])) ?></td>
                <td><span class="badge badge-<?= $u['status']?'active':'inactive' ?>"><?= $u['status']?'Active':'Blocked' ?></span></td>
                <td><a href="users.php?toggle=<?= $u['id'] ?>" class="btn btn-outline btn-sm"><?= $u['status']?'Block':'Unblock' ?></a></td>
            </tr>
            <?php endforeach; ?>
            <?php if (empty($users)): ?><tr><td colspan="8" style="text-align:center;padding:30px;color:var(--mid);">No users found.</td></tr><?php endif; ?>
            </tbody>
        </table>
    </div>
    <?php if ($totalPages>1): ?>
    <div style="padding:16px 20px;border-top:1px solid var(--border);">
        <div class="admin-pagination">
            <?php for ($i=1;$i<=$totalPages;$i++): ?><a href="?page=<?= $i ?>&search=<?= urlencode($search) ?>" class="page-link <?= $i==$page?'active':'' ?>"><?= $i ?></a><?php endfor; ?>
        </div>
    </div>
    <?php endif; ?>
</div>
<?php include 'includes/footer.php'; ?>
