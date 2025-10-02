<?php
$title = 'Subjects - Saimum Admin';
include __DIR__ . '/includes/header.php';

// Permissions: super_admin, director can manage; central_editor can view
$userRole = $user->role ?? 'applicant';
$canManage = in_array($userRole, ['super_admin','director']);

if ($canManage && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    if ($name) {
        $slug = \Illuminate\Support\Str::slug($name);
        \App\Models\Subject::firstOrCreate(['slug' => $slug], ['name' => $name]);
        echo '<div class="p-3 bg-green-50 text-green-700 rounded mb-4">Subject added.</div>';
    }
}

$subjects = \App\Models\Subject::orderBy('name')->get();
?>

<div class="mb-6">
  <h1 class="text-2xl font-bold">Subjects</h1>
  <p class="text-gray-600">বিষয়সমূহ</p>
</div>

<?php if ($canManage): ?>
<form method="post" class="mb-6 flex gap-2">
  <?php echo csrf_field(); ?>
  <input type="text" name="name" placeholder="নতুন বিষয়ের নাম" class="form-input" />
  <button class="btn btn-primary">Add</button>
  <a href="<?php echo route('admin.subjects'); ?>" class="btn btn-secondary">Refresh</a>
  <input type="hidden" name="_token" value="<?php echo $_SESSION['csrf_token']; ?>">
  <input type="hidden" name="_method" value="POST">
  <input type="hidden" name="_origin" value="subjects">
</form>
<?php endif; ?>

<div class="bg-white rounded-xl shadow-card p-4">
  <table class="min-w-full">
    <thead>
      <tr class="text-left text-gray-500 text-sm">
        <th class="py-2">Name</th>
        <th class="py-2">Slug</th>
        <th class="py-2">Active</th>
      </tr>
    </thead>
    <tbody>
    <?php foreach ($subjects as $s): ?>
      <tr class="border-t">
        <td class="py-2"><?php echo htmlspecialchars($s->name); ?></td>
        <td class="py-2 text-gray-500"><?php echo htmlspecialchars($s->slug); ?></td>
        <td class="py-2"><?php echo $s->is_active ? 'Yes' : 'No'; ?></td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table>
  <?php if ($subjects->count() === 0): ?>
    <div class="text-gray-500 p-4">No subjects found.</div>
  <?php endif; ?>
  <div class="mt-4 text-sm text-gray-500">You can add more subjects anytime; no limit.</div>
  <div class="mt-2 text-xs text-gray-400">Initial subjects: তেলাওয়াত, গান, অভিনয়, আবৃত্তি ও উপস্থাপনা</div>
  <div class="mt-2 text-xs text-gray-400">Initial departments: কিরাত, কিশোর, সঙ্গীত, থিয়েটার, আবৃত্তি ও উপস্থাপনা</div>
  <div class="mt-2 text-xs text-gray-400">Only Super Admin and Director can add/edit.</div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
