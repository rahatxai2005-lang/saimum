<?php
/**
 * User Profile Page
 */
$title = 'Profile - Saimum Shilpigosthi Admin';
include 'includes/header.php';
?>

<div class="mb-8">
    <h1 class="text-3xl font-bold text-gray-900 mb-2">My Profile</h1>
    <p class="text-gray-600">Manage your account settings and preferences</p>
</div>

<!-- Profile Header -->
<div class="bg-white rounded-xl shadow-card p-6 mb-8">
    <div class="flex flex-col md:flex-row items-center">
        <div class="relative">
            <img src="https://ui-avatars.com/api/?name=Admin+User&size=120&background=0D8ABC&color=fff" alt="Profile" class="w-30 h-30 rounded-full">
            <button class="absolute bottom-2 right-2 bg-white rounded-full p-2 shadow-md hover:bg-gray-100">
                <i class="fas fa-camera text-gray-600"></i>
            </button>
        </div>
        
        <div class="md:ml-8 mt-6 md:mt-0 text-center md:text-left">
            <h2 class="text-2xl font-bold text-gray-900">Admin User</h2>
            <p class="text-gray-600 mt-1">System Administrator</p>
            <p class="text-sm text-gray-500 mt-2">Member since January 2025</p>
            
            <div class="flex flex-wrap justify-center md:justify-start mt-4 space-x-2">
                <span class="badge badge-success">Active</span>
                <span class="badge badge-primary">Admin</span>
            </div>
        </div>
        
        <div class="md:ml-auto mt-6 md:mt-0">
            <button class="btn btn-primary">
                <i class="fas fa-edit mr-2"></i>Edit Profile
            </button>
        </div>
    </div>
</div>

<!-- Profile Content -->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    <div class="lg:col-span-2">
        <div class="bg-white rounded-xl shadow-card p-6 mb-8">
            <h2 class="text-xl font-semibold text-gray-900 mb-6">Personal Information</h2>
            
            <form class="space-y-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">First Name</label>
                        <input type="text" class="form-input" value="Admin">
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Last Name</label>
                        <input type="text" class="form-input" value="User">
                    </div>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Email Address</label>
                    <input type="email" class="form-input" value="admin@saimum.com">
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Phone Number</label>
                        <input type="tel" class="form-input" value="+880 1234 567890">
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Role</label>
                        <input type="text" class="form-input" value="System Administrator" readonly>
                    </div>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Bio</label>
                    <textarea class="form-input" rows="4">System administrator with over 5 years of experience managing educational platforms.</textarea>
                </div>
                
                <div class="flex space-x-4">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save mr-2"></i>Save Changes
                    </button>
                    <button type="reset" class="btn btn-outline">
                        <i class="fas fa-redo mr-2"></i>Reset
                    </button>
                </div>
            </form>
        </div>
        
        <div class="bg-white rounded-xl shadow-card p-6">
            <h2 class="text-xl font-semibold text-gray-900 mb-6">Security Settings</h2>
            
            <div class="space-y-6">
                <div>
                    <h3 class="font-medium text-gray-900 mb-2">Change Password</h3>
                    <form class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Current Password</label>
                            <input type="password" class="form-input">
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">New Password</label>
                            <input type="password" class="form-input">
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Confirm New Password</label>
                            <input type="password" class="form-input">
                        </div>
                        
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-lock mr-2"></i>Update Password
                        </button>
                    </form>
                </div>
                
                <div class="border-t border-gray-200 pt-6">
                    <h3 class="font-medium text-gray-900 mb-4">Two-Factor Authentication</h3>
                    <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg">
                        <div>
                            <p class="font-medium text-gray-900">Enable 2FA</p>
                            <p class="text-sm text-gray-600">Add an extra layer of security to your account</p>
                        </div>
                        <label class="relative inline-flex items-center cursor-pointer">
                            <input type="checkbox" class="sr-only peer" checked>
                            <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-primary"></div>
                        </label>
                    </div>
                </div>
                
                <div class="border-t border-gray-200 pt-6">
                    <h3 class="font-medium text-gray-900 mb-4">Recent Activity</h3>
                    <div class="space-y-4">
                        <div class="flex items-start">
                            <div class="flex-shrink-0">
                                <div class="w-8 h-8 bg-green-100 rounded-full flex items-center justify-center">
                                    <i class="fas fa-sign-in-alt text-green-600 text-sm"></i>
                                </div>
                            </div>
                            <div class="ml-3">
                                <p class="text-sm font-medium text-gray-900">Successful login</p>
                                <p class="text-xs text-gray-500">From 192.168.1.100 • Sep 28, 2025 at 9:42 AM</p>
                            </div>
                        </div>
                        
                        <div class="flex items-start">
                            <div class="flex-shrink-0">
                                <div class="w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center">
                                    <i class="fas fa-edit text-blue-600 text-sm"></i>
                                </div>
                            </div>
                            <div class="ml-3">
                                <p class="text-sm font-medium text-gray-900">Profile updated</p>
                                <p class="text-xs text-gray-500">Sep 25, 2025 at 3:15 PM</p>
                            </div>
                        </div>
                        
                        <div class="flex items-start">
                            <div class="flex-shrink-0">
                                <div class="w-8 h-8 bg-yellow-100 rounded-full flex items-center justify-center">
                                    <i class="fas fa-key text-yellow-600 text-sm"></i>
                                </div>
                            </div>
                            <div class="ml-3">
                                <p class="text-sm font-medium text-gray-900">Password changed</p>
                                <p class="text-xs text-gray-500">Sep 20, 2025 at 11:30 AM</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div>
        <div class="bg-white rounded-xl shadow-card p-6 mb-8">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Account Statistics</h3>
            <div class="space-y-4">
                <div class="flex justify-between items-center p-3 bg-blue-50 rounded-lg">
                    <div>
                        <p class="text-sm text-gray-600">Total Logins</p>
                        <p class="text-lg font-bold text-gray-900">142</p>
                    </div>
                    <i class="fas fa-sign-in-alt text-primary"></i>
                </div>
                
                <div class="flex justify-between items-center p-3 bg-green-50 rounded-lg">
                    <div>
                        <p class="text-sm text-gray-600">Last Login</p>
                        <p class="text-lg font-bold text-gray-900">Today</p>
                    </div>
                    <i class="fas fa-clock text-success"></i>
                </div>
                
                <div class="flex justify-between items-center p-3 bg-purple-50 rounded-lg">
                    <div>
                        <p class="text-sm text-gray-600">Account Age</p>
                        <p class="text-lg font-bold text-gray-900">9 months</p>
                    </div>
                    <i class="fas fa-calendar-alt text-secondary"></i>
                </div>
            </div>
        </div>
        
        <div class="bg-white rounded-xl shadow-card p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Preferences</h3>
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Language</label>
                    <select class="form-input">
                        <option>English</option>
                        <option>Bangla</option>
                    </select>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Timezone</label>
                    <select class="form-input">
                        <option>(GMT+06:00) Dhaka</option>
                        <option>(GMT+05:00) Karachi</option>
                        <option>(GMT+05:30) Colombo</option>
                    </select>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Notifications</label>
                    <div class="space-y-2">
                        <label class="flex items-center">
                            <input type="checkbox" class="form-checkbox" checked>
                            <span class="ml-2 text-sm text-gray-700">Email notifications</span>
                        </label>
                        <label class="flex items-center">
                            <input type="checkbox" class="form-checkbox" checked>
                            <span class="ml-2 text-sm text-gray-700">Push notifications</span>
                        </label>
                        <label class="flex items-center">
                            <input type="checkbox" class="form-checkbox">
                            <span class="ml-2 text-sm text-gray-700">SMS notifications</span>
                        </label>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>