<?php
/**
 * Website Management Page
 */
$title = 'Website Management - Saimum Shilpigosthi Admin';
include 'includes/header.php';
?>

<div class="mb-8">
    <h1 class="text-3xl font-bold text-gray-900 mb-2">Website Management</h1>
    <p class="text-gray-600">Manage website content, pages, and settings</p>
</div>

<!-- Website Stats -->
<div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
    <div class="bg-white rounded-xl shadow-card p-6 border-l-4 border-primary">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-gray-600">Total Pages</p>
                <p class="text-2xl font-bold text-gray-900">24</p>
            </div>
            <div class="p-3 bg-blue-100 rounded-full">
                <i class="fas fa-file-alt text-primary text-xl"></i>
            </div>
        </div>
    </div>
    
    <div class="bg-white rounded-xl shadow-card p-6 border-l-4 border-success">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-gray-600">Active Users</p>
                <p class="text-2xl font-bold text-gray-900">1,248</p>
            </div>
            <div class="p-3 bg-green-100 rounded-full">
                <i class="fas fa-users text-success text-xl"></i>
            </div>
        </div>
    </div>
    
    <div class="bg-white rounded-xl shadow-card p-6 border-l-4 border-warning">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-gray-600">Pending Comments</p>
                <p class="text-2xl font-bold text-gray-900">16</p>
            </div>
            <div class="p-3 bg-yellow-100 rounded-full">
                <i class="fas fa-comments text-warning text-xl"></i>
            </div>
        </div>
    </div>
    
    <div class="bg-white rounded-xl shadow-card p-6 border-l-4 border-danger">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-gray-600">Uptime</p>
                <p class="text-2xl font-bold text-gray-900">99.8%</p>
            </div>
            <div class="p-3 bg-red-100 rounded-full">
                <i class="fas fa-server text-danger text-xl"></i>
            </div>
        </div>
    </div>
</div>

<!-- Website Management Sections -->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mb-8">
    <div class="lg:col-span-2">
        <div class="bg-white rounded-xl shadow-card p-6">
            <div class="flex items-center justify-between mb-6">
                <h2 class="text-xl font-semibold text-gray-900">Content Management</h2>
                <button class="btn btn-primary">
                    <i class="fas fa-plus mr-2"></i>Add New Page
                </button>
            </div>
            
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Page</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Last Updated</th>
                            <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm font-medium text-gray-900">Home Page</div>
                                <div class="text-sm text-gray-500">/</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="badge badge-success">Published</span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">Sep 28, 2025</td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                <a href="#" class="text-primary hover:text-primary-dark mr-3">Edit</a>
                                <a href="#" class="text-danger hover:text-danger-dark">Delete</a>
                            </td>
                        </tr>
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm font-medium text-gray-900">About Us</div>
                                <div class="text-sm text-gray-500">/about</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="badge badge-success">Published</span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">Sep 25, 2025</td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                <a href="#" class="text-primary hover:text-primary-dark mr-3">Edit</a>
                                <a href="#" class="text-danger hover:text-danger-dark">Delete</a>
                            </td>
                        </tr>
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm font-medium text-gray-900">Academy Programs</div>
                                <div class="text-sm text-gray-500">/academy</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="badge badge-warning">Draft</span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">Sep 20, 2025</td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                <a href="#" class="text-primary hover:text-primary-dark mr-3">Edit</a>
                                <a href="#" class="text-danger hover:text-danger-dark">Delete</a>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    
    <div>
        <div class="bg-white rounded-xl shadow-card p-6 mb-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Quick Actions</h3>
            <div class="space-y-3">
                <button class="w-full text-left p-3 bg-gray-50 hover:bg-gray-100 rounded-lg flex items-center">
                    <i class="fas fa-cog text-gray-400 mr-3"></i>
                    <span class="text-sm font-medium text-gray-900">Website Settings</span>
                </button>
                
                <button class="w-full text-left p-3 bg-gray-50 hover:bg-gray-100 rounded-lg flex items-center">
                    <i class="fas fa-palette text-gray-400 mr-3"></i>
                    <span class="text-sm font-medium text-gray-900">Theme Customizer</span>
                </button>
                
                <button class="w-full text-left p-3 bg-gray-50 hover:bg-gray-100 rounded-lg flex items-center">
                    <i class="fas fa-plug text-gray-400 mr-3"></i>
                    <span class="text-sm font-medium text-gray-900">Plugins</span>
                </button>
                
                <button class="w-full text-left p-3 bg-gray-50 hover:bg-gray-100 rounded-lg flex items-center">
                    <i class="fas fa-chart-line text-gray-400 mr-3"></i>
                    <span class="text-sm font-medium text-gray-900">Analytics</span>
                </button>
            </div>
        </div>
        
        <div class="bg-white rounded-xl shadow-card p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">SEO Status</h3>
            <div class="space-y-4">
                <div>
                    <div class="flex justify-between mb-1">
                        <span class="text-sm font-medium text-gray-700">Page Titles</span>
                        <span class="text-sm font-medium text-success">95%</span>
                    </div>
                    <div class="w-full bg-gray-200 rounded-full h-2">
                        <div class="bg-success h-2 rounded-full" style="width: 95%"></div>
                    </div>
                </div>
                
                <div>
                    <div class="flex justify-between mb-1">
                        <span class="text-sm font-medium text-gray-700">Meta Descriptions</span>
                        <span class="text-sm font-medium text-warning">78%</span>
                    </div>
                    <div class="w-full bg-gray-200 rounded-full h-2">
                        <div class="bg-warning h-2 rounded-full" style="width: 78%"></div>
                    </div>
                </div>
                
                <div>
                    <div class="flex justify-between mb-1">
                        <span class="text-sm font-medium text-gray-700">Image Alt Text</span>
                        <span class="text-sm font-medium text-danger">62%</span>
                    </div>
                    <div class="w-full bg-gray-200 rounded-full h-2">
                        <div class="bg-danger h-2 rounded-full" style="width: 62%"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Website Settings -->
<div class="bg-white rounded-xl shadow-card p-6">
    <h2 class="text-xl font-semibold text-gray-900 mb-6">Website Settings</h2>
    
    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
        <div>
            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 mb-2">Website Name</label>
                <input type="text" class="form-input" value="Saimum Shilpigosthi - Developing Creative Talents">
            </div>
            
            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 mb-2">Tagline</label>
                <textarea class="form-input" rows="3">Saimum Shilpigosthi is dedicated to nurturing creative talents through specialized departments for Qirat, Children, and Youth programs.</textarea>
            </div>
            
            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 mb-2">Admin Email</label>
                <input type="email" class="form-input" value="admin@saimum.com">
            </div>
        </div>
        
        <div>
            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 mb-2">Logo</label>
                <div class="flex items-center">
                    <img src="https://ui-avatars.com/api/?name=Saimum+Shilpigosthi&size=60&background=0D8ABC&color=fff" alt="Logo" class="w-15 h-15 rounded">
                    <button class="btn btn-outline ml-4">
                        <i class="fas fa-upload mr-2"></i>Change Logo
                    </button>
                </div>
            </div>
            
            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 mb-2">Favicon</label>
                <div class="flex items-center">
                    <div class="w-10 h-10 bg-gray-200 rounded flex items-center justify-center">
                        <i class="fas fa-icons text-gray-400"></i>
                    </div>
                    <button class="btn btn-outline ml-4">
                        <i class="fas fa-upload mr-2"></i>Upload Favicon
                    </button>
                </div>
            </div>
            
            <div class="flex space-x-4">
                <button class="btn btn-primary flex-1">
                    <i class="fas fa-save mr-2"></i>Save Changes
                </button>
                <button class="btn btn-outline">
                    <i class="fas fa-redo mr-2"></i>Reset
                </button>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>