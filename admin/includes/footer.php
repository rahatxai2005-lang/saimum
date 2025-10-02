        </div>
    </main>

    <!-- Footer -->
    <footer class="bg-white border-t border-gray-200 py-4 px-6 mt-8">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between">
            <div class="text-sm text-gray-500">
                &copy; 2025 Saimum Shilpigosthi. All rights reserved.
            </div>
            <div class="mt-2 md:mt-0 flex space-x-6">
                <a href="#" class="text-gray-400 hover:text-gray-500">
                    <i class="fab fa-facebook-f"></i>
                </a>
                <a href="#" class="text-gray-400 hover:text-gray-500">
                    <i class="fab fa-twitter"></i>
                </a>
                <a href="#" class="text-gray-400 hover:text-gray-500">
                    <i class="fab fa-instagram"></i>
                </a>
                <a href="#" class="text-gray-400 hover:text-gray-500">
                    <i class="fab fa-youtube"></i>
                </a>
            </div>
        </div>
    </footer>

    <!-- Global Toasts & Modals -->
    <div id="toast-wrap" class="fixed top-4 right-4 z-50 space-y-2"></div>

    <!-- Global Confirm Modal -->
    <div id="global-confirm" class="fixed inset-0 z-50 hidden">
        <div class="absolute inset-0 bg-black bg-opacity-40"></div>
        <div class="absolute inset-0 flex items-center justify-center p-4">
            <div class="bg-white rounded-xl shadow-card w-full max-w-md p-6">
                <div class="mb-4">
                    <h3 class="text-lg font-semibold text-gray-900">Confirm</h3>
                </div>
                <p id="global-confirm-message" class="text-sm text-gray-700">Are you sure?</p>
                <div class="mt-6 flex items-center justify-end space-x-2">
                    <button id="global-confirm-cancel" class="btn btn-outline">Cancel</button>
                    <button id="global-confirm-ok" class="btn btn-danger">Confirm</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Global Prompt Modal -->
    <div id="global-prompt" class="fixed inset-0 z-50 hidden">
        <div class="absolute inset-0 bg-black bg-opacity-40"></div>
        <div class="absolute inset-0 flex items-center justify-center p-4">
            <div class="bg-white rounded-xl shadow-card w-full max-w-md p-6">
                <div class="mb-4">
                    <h3 id="global-prompt-title" class="text-lg font-semibold text-gray-900">Input</h3>
                </div>
                <div>
                    <label id="global-prompt-label" class="block text-sm font-medium text-gray-700 mb-1">Please enter a value</label>
                    <textarea id="global-prompt-input" class="form-input" rows="4" placeholder="Type here..."></textarea>
                </div>
                <div class="mt-6 flex items-center justify-end space-x-2">
                    <button id="global-prompt-cancel" class="btn btn-outline">Cancel</button>
                    <button id="global-prompt-ok" class="btn btn-primary">OK</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Alpine.js for interactive components -->
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    
    <!-- Custom JavaScript -->
    <script>
        // Global helpers: Toast, Confirm, Prompt
        (function(){
            const toastWrap = document.getElementById('toast-wrap');
            function showToast(message, type='info'){
                if(!toastWrap) { console.log(type.toUpperCase()+': '+message); return; }
                const el = document.createElement('div');
                const color = type==='error' ? 'bg-red-600' : (type==='success' ? 'bg-green-600' : 'bg-gray-800');
                el.className = `${color} text-white rounded-lg px-4 py-2 shadow-card text-sm`;
                el.textContent = message;
                toastWrap.appendChild(el);
                setTimeout(()=>{ el.style.opacity='0'; el.style.transition='opacity .4s'; setTimeout(()=>el.remove(), 400); }, 2500);
            }
            window.showToast = showToast;

            // Confirm
            const cRoot = document.getElementById('global-confirm');
            const cMsg = document.getElementById('global-confirm-message');
            const cOk = document.getElementById('global-confirm-ok');
            const cCancel = document.getElementById('global-confirm-cancel');
            let cResolve = null;
            function openConfirm(message){
                cMsg.textContent = message || 'Are you sure?';
                cRoot.classList.remove('hidden');
                return new Promise((resolve)=>{ cResolve = resolve; });
            }
            function closeConfirm(){ cRoot.classList.add('hidden'); }
            cOk.addEventListener('click', ()=>{ closeConfirm(); cResolve && cResolve(true); });
            cCancel.addEventListener('click', ()=>{ closeConfirm(); cResolve && cResolve(false); });
            window.openConfirm = openConfirm;

            // Prompt
            const pRoot = document.getElementById('global-prompt');
            const pTitle = document.getElementById('global-prompt-title');
            const pLabel = document.getElementById('global-prompt-label');
            const pInput = document.getElementById('global-prompt-input');
            const pOk = document.getElementById('global-prompt-ok');
            const pCancel = document.getElementById('global-prompt-cancel');
            let pResolve = null;
            function openPrompt(message, placeholder=''){
                pTitle.textContent = 'Input';
                pLabel.textContent = message || 'Please enter a value';
                pInput.value = '';
                pInput.placeholder = placeholder || '';
                pRoot.classList.remove('hidden');
                return new Promise((resolve)=>{ pResolve = resolve; });
            }
            function closePrompt(){ pRoot.classList.add('hidden'); }
            pOk.addEventListener('click', ()=>{ const val = pInput.value.trim(); closePrompt(); pResolve && pResolve(val); });
            pCancel.addEventListener('click', ()=>{ closePrompt(); pResolve && pResolve(null); });
            window.openPrompt = openPrompt;
        })();

        // Sidebar toggle functionality with enhanced animations
        document.addEventListener('DOMContentLoaded', function() {
            const sidebarToggle = document.getElementById('sidebar-toggle');
            const sidebar = document.getElementById('sidebar');
            const mainContent = document.getElementById('main-content');
            const toggleIcon = sidebarToggle.querySelector('i');
            
            // Check for saved sidebar state in localStorage
            const isSidebarCollapsed = localStorage.getItem('sidebarCollapsed') === 'true';
            
            // Apply saved state on page load
            if (isSidebarCollapsed) {
                sidebar.classList.remove('sidebar-expanded');
                sidebar.classList.add('sidebar-collapsed');
                mainContent.classList.remove('main-content');
                mainContent.classList.add('main-content-collapsed');
                toggleIcon.classList.remove('fa-bars');
                toggleIcon.classList.add('fa-times');
            }
            
            sidebarToggle.addEventListener('click', function() {
                // Toggle sidebar classes
                sidebar.classList.toggle('sidebar-expanded');
                sidebar.classList.toggle('sidebar-collapsed');
                mainContent.classList.toggle('main-content');
                mainContent.classList.toggle('main-content-collapsed');
                
                // Toggle icon with smooth rotation
                if (sidebar.classList.contains('sidebar-collapsed')) {
                    toggleIcon.classList.remove('fa-bars');
                    toggleIcon.classList.add('fa-times');
                    localStorage.setItem('sidebarCollapsed', 'true');
                } else {
                    toggleIcon.classList.remove('fa-times');
                    toggleIcon.classList.add('fa-bars');
                    localStorage.setItem('sidebarCollapsed', 'false');
                }
            });
            
            // Initialize tooltips
            const tooltips = document.querySelectorAll('[data-tooltip]');
            tooltips.forEach(tooltip => {
                const title = tooltip.getAttribute('data-tooltip');
                tooltip.setAttribute('title', title);
            });
        });
    </script>
</body>
</html>