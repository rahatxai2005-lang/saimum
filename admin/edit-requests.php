<?php
$title = 'Edit Requests - Saimum Admin';
include __DIR__ . '/includes/header.php';

// Only super_admin can approve/reject; director can create (not implemented UI here), others read-only
$role = $user->role ?? 'applicant';
$canApprove = in_array($role, ['super_admin']);

if ($canApprove && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)($_POST['id'] ?? 0);
    $action = $_POST['action'] ?? '';
    $req = \App\Models\EditRequest::find($id);
  if ($req) {
        if ($action === 'approve') {
      $req->update(['status' => \App\Models\EditRequest::STATUS_APPROVED, 'approved_by' => ($user->id ?? null), 'approved_at' => now()]);
        } elseif ($action === 'reject') {
      $req->update(['status' => \App\Models\EditRequest::STATUS_REJECTED, 'approved_by' => ($user->id ?? null), 'approved_at' => now()]);
        }
        echo '<div class="p-3 bg-green-50 text-green-700 rounded mb-4">Request updated.</div>';
    }
}

$requests = \App\Models\EditRequest::with('requester','approver')->orderByDesc('created_at')->limit(50)->get();
?>

<div class="mb-6">
  <h1 class="text-2xl font-bold">Edit Requests</h1>
  <p class="text-gray-600">পরিবর্তন অনুরোধসমূহ</p>
</div>

<div class="bg-white rounded-xl shadow-card p-4">
  <table class="min-w-full">
    <thead>
      <tr class="text-left text-gray-500 text-sm">
        <th class="py-2">ID</th>
        <th class="py-2">Entity</th>
        <th class="py-2">Status</th>
        <th class="py-2">Requested By</th>
        <th class="py-2">Approved By</th>
        <th class="py-2">Actions</th>
      </tr>
    </thead>
    <tbody>
    <?php foreach ($requests as $r): ?>
      <tr class="border-t">
        <td class="py-2">#<?php echo $r->id; ?></td>
        <td class="py-2 text-sm text-gray-700"><?php echo htmlspecialchars($r->entity_type) . ' @ ' . $r->entity_id; ?></td>
        <td class="py-2"><?php echo ucfirst($r->status); ?></td>
        <td class="py-2 text-sm"><?php echo htmlspecialchars($r->requester->name ?? ''); ?></td>
        <td class="py-2 text-sm"><?php echo htmlspecialchars($r->approver->name ?? ''); ?></td>
        <td class="py-2">
          <?php if ($canApprove && $r->status === \App\Models\EditRequest::STATUS_PENDING): ?>
          <form method="post" class="inline">
            <?php echo csrf_field(); ?>
            <input type="hidden" name="id" value="<?php echo $r->id; ?>" />
            <input type="hidden" name="action" value="approve" />
            <input type="hidden" name="_token" value="<?php echo $_SESSION['csrf_token']; ?>">
            <button class="btn btn-success btn-sm">Approve</button>
          </form>
          <form method="post" class="inline ml-2">
            <?php echo csrf_field(); ?>
            <input type="hidden" name="id" value="<?php echo $r->id; ?>" />
            <input type="hidden" name="action" value="reject" />
            <input type="hidden" name="_token" value="<?php echo $_SESSION['csrf_token']; ?>">
            <button class="btn btn-danger btn-sm">Reject</button>
          </form>
          <?php else: ?>
            <span class="text-gray-400 text-sm">No actions</span>
          <?php endif; ?>
        </td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table>
  <?php if ($requests->count() === 0): ?>
    <div class="text-gray-500 p-4">No edit requests.</div>
  <?php endif; ?>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
