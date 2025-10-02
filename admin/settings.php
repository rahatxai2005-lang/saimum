<?php
/**
 * Admin Settings Page
 */
$title = 'Settings - Saimum Shilpigosthi Admin Panel';

// Set the correct include path for when this file is included through Laravel
$basePath = dirname(__FILE__);
include $basePath . '/includes/header.php';
?>

<!-- Settings Header -->
<div class="mb-8">
    <h1 class="text-3xl font-bold text-gray-900 mb-2">Settings</h1>
    <p class="text-gray-600">Manage your application settings and preferences</p>
</div>

<!-- Settings Content -->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    <!-- Settings Navigation -->
    <div class="lg:col-span-1">
        <div class="bg-white rounded-xl shadow-card p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Settings Menu</h3>
            <nav class="space-y-2">
                <a href="#" class="block px-4 py-2 text-sm text-white bg-primary rounded-lg">General</a>
                <a href="#" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 rounded-lg">User Management</a>
                <a href="#" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 rounded-lg">Security</a>
                <a href="#" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 rounded-lg">Notifications</a>
                <a href="#" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 rounded-lg">Email</a>
                <a href="#" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 rounded-lg">Payment</a>
            </nav>
        </div>
    </div>
    
    <!-- Settings Form -->
    <div class="lg:col-span-2">
        <div class="bg-white rounded-xl shadow-card p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-6">General Settings</h3>
            
            <form class="space-y-6">
                <!-- Site Name -->
                <div>
                    <label class="block text-gray-700 text-sm font-medium mb-2" for="site_name">
                        Site Name
                    </label>
                    <input 
                        type="text" 
                        id="site_name" 
                        name="site_name" 
                        class="form-input w-full" 
                        placeholder="Enter site name"
                        value="Saimum Shilpigosthi"
                    >
                </div>
                
                <!-- Site Description -->
                <div>
                    <label class="block text-gray-700 text-sm font-medium mb-2" for="site_description">
                        Site Description
                    </label>
                    <textarea 
                        id="site_description" 
                        name="site_description" 
                        rows="3" 
                        class="form-input w-full" 
                        placeholder="Enter site description">Premier arts institution dedicated to nurturing talent in various creative disciplines.</textarea>
                </div>
                
                <!-- Contact Email -->
                <div>
                    <label class="block text-gray-700 text-sm font-medium mb-2" for="contact_email">
                        Contact Email
                    </label>
                    <input 
                        type="email" 
                        id="contact_email" 
                        name="contact_email" 
                        class="form-input w-full" 
                        placeholder="Enter contact email"
                        value="info@saimum.org"
                    >
                </div>
                
                <!-- Contact Phone -->
                <div>
                    <label class="block text-gray-700 text-sm font-medium mb-2" for="contact_phone">
                        Contact Phone
                    </label>
                    <input 
                        type="text" 
                        id="contact_phone" 
                        name="contact_phone" 
                        class="form-input w-full" 
                        placeholder="Enter contact phone"
                        value="+880 1234 567890"
                    >
                </div>
                
                <!-- Address -->
                <div>
                    <label class="block text-gray-700 text-sm font-medium mb-2" for="address">
                        Address
                    </label>
                    <textarea 
                        id="address" 
                        name="address" 
                        rows="2" 
                        class="form-input w-full" 
                        placeholder="Enter full address">123 Arts Street, Creative District, Dhaka 1234, Bangladesh</textarea>
                </div>
                
                <!-- Timezone -->
                <div>
                    <label class="block text-gray-700 text-sm font-medium mb-2" for="timezone">
                        Timezone
                    </label>
                    <select id="timezone" name="timezone" class="form-input w-full">
                        <option value="Asia/Dhaka" selected>Bangladesh (UTC+6)</option>
                        <option value="UTC">UTC</option>
                        <option value="Asia/Kolkata">India (UTC+5:30)</option>
                        <option value="America/New_York">Eastern Time (UTC-5)</option>
                        <option value="America/Chicago">Central Time (UTC-6)</option>
                        <option value="America/Denver">Mountain Time (UTC-7)</option>
                        <option value="America/Los_Angeles">Pacific Time (UTC-8)</option>
                    </select>
                </div>
                
                <!-- Language -->
                <div>
                    <label class="block text-gray-700 text-sm font-medium mb-2" for="language">
                        Default Language
                    </label>
                    <select id="language" name="language" class="form-input w-full">
                        <option value="en" selected>English</option>
                        <option value="bn">Bangla</option>
                    </select>
                </div>
                
                <!-- Save Button -->
                <div class="flex justify-end">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save mr-2"></i>Save Settings
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>