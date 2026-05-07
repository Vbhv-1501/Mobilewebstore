<?php
require_once __DIR__ . '/includes/functions.php';
requireAdmin();
$currentPage = 'messages';
$pageTitle   = 'Contact Messages';

if (isset($_GET['delete'])) {
    $pdo->prepare("DELETE FROM contact_messages WHERE id=?")->execute([(int)$_GET['delete']]);
    setFlash('success','Message deleted.'); header('Location: messages.php'); exit;
}
if (isset($_GET['read'])) {
    $pdo->prepare("UPDATE contact_messages SET is_read=1 WHERE id=?")->execute([(int)$_GET['read']]);
    header('Location: messages.php?view='.(int)$_GET['read']); exit;
}

$view = !empty($_GET['view']) ? $pdo->prepare("SELECT * FROM contact_messages WHERE id=?") : null;
if ($view) { $view->execute([(int)$_GET['view']]); $view = $view->fetch();
    if ($view && !$view['is_read']) {
        $pdo->prepare("UPDATE contact_messages SET is_read=1 WHERE id=?")->execute([$view['id']]);
    }
}

$messages = $pdo->query("SELECT * FROM contact_messages ORDER BY created_at DESC LIMIT 50")->fetchAll();

include 'includes/header.php';
$flash = getFlash(); if ($flash): ?>
<div class="alert alert-<?= $flash['type'] ?>"><?= htmlspecialchars($flash['message']) ?></div>
<?php endif; ?>

<div style="display:grid;grid-template-columns:300px 1fr;gap:24px;">
    
    <div class="admin-card" style="overflow:hidden;">
        <div class="admin-card-header"><div class="admin-card-title">All Messages (<?= count($messages) ?>)</div></div>
        <div style="max-height:600px;overflow-y:auto;">
            <?php foreach ($messages as $m): ?>
            <a href="messages.php?view=<?= $m['id'] ?>" style="display:block;padding:14px 16px;border-bottom:1px solid var(--border);<?= (!$m['is_read']?'background:#fff3ed;':'') ?><?= (isset($_GET['view'])&&$_GET['view']==$m['id']?'border-left:3px solid var(--accent);':'border-left:3px solid transparent;') ?>">
                <div style="display:flex;justify-content:space-between;align-items:flex-start;margin-bottom:4px;">
                    <strong style="font-size:0.85rem;color:var(--black);"><?= htmlspecialchars($m['name']) ?></strong>
                    <?php if (!$m['is_read']): ?><span style="background:var(--accent);color:white;font-size:0.65rem;padding:1px 6px;border-radius:10px;flex-shrink:0;">New</span><?php endif; ?>
                </div>
                <div style="font-size:0.78rem;color:var(--mid);"><?= htmlspecialchars($m['subject'] ?: substr($m['message'],0,40)) ?></div>
                <div style="font-size:0.72rem;color:#bbb;margin-top:3px;"><?= date('d M, h:i A', strtotime($m['created_at'])) ?></div>
            </a>
            <?php endforeach; ?>
            <?php if (empty($messages)): ?><div style="text-align:center;padding:30px;color:var(--mid);">No messages yet.</div><?php endif; ?>
        </div>
    </div>

    <div>
        <?php if ($view): ?>
        <div class="admin-card">
            <div class="admin-card-header">
                <div>
                    <div class="admin-card-title"><?= htmlspecialchars($view['subject'] ?: 'No Subject') ?></div>
                    <div style="font-size:0.78rem;color:var(--mid);margin-top:3px;"><?= date('d M Y, h:i A', strtotime($view['created_at'])) ?></div>
                </div>
                <a href="messages.php?delete=<?= $view['id'] ?>" class="btn btn-danger btn-sm confirm-delete"><i class="fa fa-trash"></i> Delete</a>
            </div>
            <div class="admin-card-body">
                <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:16px;margin-bottom:20px;padding-bottom:20px;border-bottom:1px solid var(--border);">
                    <div><div style="font-size:0.75rem;color:var(--mid);text-transform:uppercase;letter-spacing:.5px;margin-bottom:4px;">From</div><strong><?= htmlspecialchars($view['name']) ?></strong></div>
                    <div><div style="font-size:0.75rem;color:var(--mid);text-transform:uppercase;letter-spacing:.5px;margin-bottom:4px;">Email</div><a href="mailto:<?= htmlspecialchars($view['email']) ?>" style="color:var(--accent);"><?= htmlspecialchars($view['email']) ?></a></div>
                    <div><div style="font-size:0.75rem;color:var(--mid);text-transform:uppercase;letter-spacing:.5px;margin-bottom:4px;">Phone</div><?= htmlspecialchars($view['phone'] ?: 'N/A') ?></div>
                </div>
                <div style="font-size:0.9rem;color:var(--charcoal);line-height:1.8;white-space:pre-wrap;"><?= htmlspecialchars($view['message']) ?></div>
                <div style="margin-top:20px;">
                    <a href="mailto:<?= htmlspecialchars($view['email']) ?>" class="btn btn-primary btn-sm"><i class="fa fa-reply"></i> Reply via Email</a>
                </div>
            </div>
        </div>
        <?php else: ?>
        <div style="text-align:center;padding:60px;background:var(--white);border:1px solid var(--border);border-radius:10px;">
            <i class="fa fa-envelope" style="font-size:2.5rem;color:var(--border);margin-bottom:12px;"></i>
            <p style="color:var(--mid);">Select a message from the left to read it.</p>
        </div>
        <?php endif; ?>
    </div>
</div>
<?php include 'includes/footer.php'; ?>
