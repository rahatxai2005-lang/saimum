<?php
/**
 * Form Submissions List
 * Usage: /admin/form-submissions?form_id=123
 */
$title = 'Form Submissions - Saimum Shilpigosthi Admin';
include 'includes/header.php';

$hasLaravel = function_exists('app') && app() instanceof \Illuminate\Foundation\Application;
$formId = isset($_GET['form_id']) ? (int)$_GET['form_id'] : 0;
?>

<div class="mb-6">
  <h1 class="text-2xl font-bold text-gray-900 mb-1">Form Submissions</h1>
  <p class="text-gray-600 text-sm">View recent submissions for a selected form.</p>
</div>

<div class="bg-white rounded-xl shadow-card p-6 mb-6">
  <div class="flex items-center justify-between mb-4">
    <div>
      <label for="form-id-input" class="block text-sm font-medium text-gray-700 mb-1">Form ID</label>
      <div class="flex items-center space-x-2">
        <input id="form-id-input" type="number" value="<?php echo htmlspecialchars((string)$formId, ENT_QUOTES); ?>" class="form-input w-40" placeholder="e.g. 1">
        <button id="btn-load" class="btn btn-primary"><i class="fas fa-sync mr-2"></i>Load</button>
        <a href="<?php echo route('admin.form-management'); ?>" class="btn btn-outline"><i class="fas fa-arrow-left mr-2"></i>Back to Form Management</a>
      </div>
    </div>
    <div class="text-sm text-gray-600">
      <div>Tips</div>
      <ul class="list-disc ml-5">
        <li>Use the Form Management page to copy the Form ID.</li>
        <li>Click Details to view a submission payload.</li>
      </ul>
    </div>
  </div>

  <div id="empty-hint" class="text-gray-600 text-sm <?php echo $formId ? 'hidden' : ''; ?>">Enter a Form ID and press Load to fetch submissions.</div>
  <div id="list-wrap" class="overflow-x-auto <?php echo $formId ? '' : 'hidden'; ?>">
    <table class="min-w-full divide-y divide-gray-200">
      <thead class="bg-gray-50">
        <tr>
          <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ID</th>
          <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">User</th>
          <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">IP</th>
          <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Created</th>
          <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
        </tr>
      </thead>
      <tbody id="tbody" class="bg-white divide-y divide-gray-200">
        <tr><td colspan="5" class="px-4 py-6 text-center text-gray-500">Loading…</td></tr>
      </tbody>
    </table>
    <div id="pager" class="mt-4 flex justify-between items-center hidden">
      <button id="prev" class="btn btn-outline"><i class="fas fa-chevron-left mr-2"></i>Prev</button>
      <div id="page-info" class="text-sm text-gray-600"></div>
      <button id="next" class="btn btn-outline">Next<i class="fas fa-chevron-right ml-2"></i></button>
    </div>
  </div>
</div>

<!-- Details Modal -->
<div id="details-modal" class="fixed inset-0 z-50 hidden">
  <div class="absolute inset-0 bg-black bg-opacity-40"></div>
  <div class="absolute inset-0 flex items-center justify-center p-4">
    <div class="bg-white rounded-xl shadow-card w-full max-w-3xl p-6">
      <div class="flex items-center justify-between mb-3">
        <h3 class="text-lg font-semibold text-gray-900">Submission Details</h3>
        <button id="details-close" class="text-gray-500 hover:text-gray-700"><i class="fas fa-times"></i></button>
      </div>
      <pre id="details-json" class="bg-gray-50 border border-gray-200 rounded-lg p-4 overflow-auto text-sm" style="max-height: 60vh;"></pre>
      <div class="mt-4 text-right">
        <button id="details-ok" class="btn btn-primary">Close</button>
      </div>
    </div>
  </div>
</div>

<script>
(function(){
  const token = '<?php echo csrf_token(); ?>';
  const base = '<?php echo route('admin.form-builder.forms.index'); ?>';
  const routeSubs = (id, page=1)=> `/admin/form-builder/forms/${id}/submissions?page=${page}`;
  const tbody = document.getElementById('tbody');
  const empty = document.getElementById('empty-hint');
  const wrap = document.getElementById('list-wrap');
  const pager = document.getElementById('pager');
  const pageInfo = document.getElementById('page-info');
  const prevBtn = document.getElementById('prev');
  const nextBtn = document.getElementById('next');
  const detailsModal = document.getElementById('details-modal');
  const detailsJson = document.getElementById('details-json');
  const detailsClose = document.getElementById('details-close');
  const detailsOk = document.getElementById('details-ok');

  let currentFormId = <?php echo (int)$formId; ?>;
  let currentPage = 1;
  let lastPage = 1;

  function showDetails(data){
    detailsJson.textContent = JSON.stringify(data, null, 2);
    detailsModal.classList.remove('hidden');
  }
  function hideDetails(){ detailsModal.classList.add('hidden'); }
  detailsClose.addEventListener('click', hideDetails);
  detailsOk.addEventListener('click', hideDetails);

  async function fetchJSON(url){
    const res = await fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest', 'X-CSRF-TOKEN': token, 'Accept': 'application/json' } });
    if(!res.ok) throw new Error('Request failed');
    return res.json();
  }

  async function load(page=1){
    if(!currentFormId){ empty.classList.remove('hidden'); wrap.classList.add('hidden'); return; }
    empty.classList.add('hidden'); wrap.classList.remove('hidden');
    tbody.innerHTML = '<tr><td colspan="5" class="px-4 py-6 text-center text-gray-500">Loading…</td></tr>';
    try {
      const data = await fetchJSON(routeSubs(currentFormId, page));
      const items = data.data || [];
      currentPage = data.current_page || 1;
      lastPage = data.last_page || 1;
      pager.classList.toggle('hidden', lastPage <= 1);
      pageInfo.textContent = `Page ${currentPage} of ${lastPage}`;
      prevBtn.disabled = currentPage <= 1; nextBtn.disabled = currentPage >= lastPage;
      if(!items.length){
        tbody.innerHTML = '<tr><td colspan="5" class="px-4 py-6 text-center text-gray-500">No submissions found.</td></tr>';
        return;
      }
      tbody.innerHTML = items.map(row => {
        const user = row.user ? (row.user.name || row.user.email || `#${row.user.id}`) : '-';
        const created = row.created_at ? new Date(row.created_at).toLocaleString() : '-';
        const ip = row.ip || '-';
        return `
          <tr>
            <td class="px-4 py-3 text-sm text-gray-900">${row.id}</td>
            <td class="px-4 py-3 text-sm text-gray-700">${user}</td>
            <td class="px-4 py-3 text-sm text-gray-700">${ip}</td>
            <td class="px-4 py-3 text-sm text-gray-700">${created}</td>
            <td class="px-4 py-3 text-right text-sm"><button class="btn btn-outline btn-sm btn-details" data-id="${row.id}">Details</button></td>
          </tr>`;
      }).join('');
    } catch(err){
      tbody.innerHTML = '<tr><td colspan="5" class="px-4 py-6 text-center text-red-500">Failed to load submissions.</td></tr>';
    }
  }

  document.getElementById('btn-load').addEventListener('click', ()=>{
    const val = parseInt(document.getElementById('form-id-input').value, 10);
    if(!val){ window.showToast && showToast('Please enter a valid Form ID', 'error'); return; }
    currentFormId = val; currentPage = 1; load(1);
  });
  prevBtn.addEventListener('click', ()=>{ if(currentPage>1) load(currentPage-1); });
  nextBtn.addEventListener('click', ()=>{ if(currentPage<lastPage) load(currentPage+1); });

  document.addEventListener('click', (e)=>{
    const btn = e.target.closest('.btn-details');
    if(btn){
      const tr = btn.closest('tr');
      const idCell = tr ? tr.firstElementChild : null;
      // The list API response doesn't include full data payload expand; fetch the page again and find by id
      try {
        const id = parseInt(btn.getAttribute('data-id'),10);
        // Quick fetch of current page and find by id
        fetchJSON(routeSubs(currentFormId, currentPage)).then(data=>{
          const items = data.data || [];
          const row = items.find(x=> Number(x.id)===id);
          if(row){ showDetails(row); }
        });
      } catch(_) {}
    }
  });

  // Auto-load if form_id provided in query
  if(currentFormId){ load(1); }
})();
</script>

<?php include 'includes/footer.php'; ?>
