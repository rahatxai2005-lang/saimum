<?php
/**
 * Help & Support Page
 */
$title = 'Help & Support - Saimum Shilpigosthi Admin';
include 'includes/header.php';
?>

<div class="mb-8">
    <h1 class="text-3xl font-bold text-gray-900 mb-2">Help & Support</h1>
    <p class="text-gray-600">Get assistance with using the admin panel and troubleshoot issues</p>
</div>

<!-- Help Categories -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <div class="bg-white rounded-xl shadow-card p-6 card-hover">
        <div class="flex items-center">
            <div class="p-3 bg-blue-100 rounded-full">
                <i class="fas fa-question-circle text-primary text-xl"></i>
            </div>
            <div class="ml-4">
                <h3 class="text-lg font-semibold text-gray-900">FAQ</h3>
                <p class="text-sm text-gray-500">Frequently asked questions</p>
            </div>
        </div>
        <button class="btn btn-primary mt-4 w-full">
            <i class="fas fa-arrow-right mr-2"></i>Browse
        </button>
    </div>
    
    <div class="bg-white rounded-xl shadow-card p-6 card-hover">
        <div class="flex items-center">
            <div class="p-3 bg-green-100 rounded-full">
                <i class="fas fa-book text-success text-xl"></i>
            </div>
            <div class="ml-4">
                <h3 class="text-lg font-semibold text-gray-900">Documentation</h3>
                <p class="text-sm text-gray-500">User guides and manuals</p>
            </div>
        </div>
        <button class="btn btn-success mt-4 w-full">
            <i class="fas fa-arrow-right mr-2"></i>Read Docs
        </button>
    </div>
    
    <div class="bg-white rounded-xl shadow-card p-6 card-hover">
        <div class="flex items-center">
            <div class="p-3 bg-yellow-100 rounded-full">
                <i class="fas fa-video text-warning text-xl"></i>
            </div>
            <div class="ml-4">
                <h3 class="text-lg font-semibold text-gray-900">Video Tutorials</h3>
                <p class="text-sm text-gray-500">Step-by-step guides</p>
            </div>
        </div>
        <button class="btn btn-warning mt-4 w-full">
            <i class="fas fa-arrow-right mr-2"></i>Watch
        </button>
    </div>
    
    <div class="bg-white rounded-xl shadow-card p-6 card-hover">
        <div class="flex items-center">
            <div class="p-3 bg-purple-100 rounded-full">
                <i class="fas fa-headset text-secondary text-xl"></i>
            </div>
            <div class="ml-4">
                <h3 class="text-lg font-semibold text-gray-900">Contact Support</h3>
                <p class="text-sm text-gray-500">Get direct assistance</p>
            </div>
        </div>
        <button class="btn btn-secondary mt-4 w-full">
            <i class="fas fa-arrow-right mr-2"></i>Contact
        </button>
    </div>
</div>

<!-- Knowledge Base -->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mb-8">
    <div class="lg:col-span-2">
        <div class="bg-white rounded-xl shadow-card p-6">
            <h2 class="text-xl font-semibold text-gray-900 mb-6">Knowledge Base</h2>
            
            <div class="mb-6">
                <div class="relative">
                    <input type="text" class="form-input pl-10" placeholder="Search help articles...">
                    <i class="fas fa-search absolute left-3 top-3 text-gray-400"></i>
                </div>
            </div>
            
            <div class="space-y-4">
                <div class="p-4 border border-gray-200 rounded-lg hover:bg-gray-50">
                    <h3 class="font-medium text-gray-900 mb-2">How to add a new student to the system</h3>
                    <p class="text-sm text-gray-600 mb-3">Learn how to register new students and assign them to appropriate programs.</p>
                    <div class="flex items-center text-xs text-gray-500">
                        <span class="mr-4"><i class="fas fa-clock mr-1"></i> 3 min read</span>
                        <span><i class="fas fa-thumbs-up mr-1"></i> 24 helpful</span>
                    </div>
                </div>
                
                <div class="p-4 border border-gray-200 rounded-lg hover:bg-gray-50">
                    <h3 class="font-medium text-gray-900 mb-2">Managing financial records and invoices</h3>
                    <p class="text-sm text-gray-600 mb-3">Step-by-step guide to recording income, expenses, and generating financial reports.</p>
                    <div class="flex items-center text-xs text-gray-500">
                        <span class="mr-4"><i class="fas fa-clock mr-1"></i> 5 min read</span>
                        <span><i class="fas fa-thumbs-up mr-1"></i> 18 helpful</span>
                    </div>
                </div>
                
                <div class="p-4 border border-gray-200 rounded-lg hover:bg-gray-50">
                    <h3 class="font-medium text-gray-900 mb-2">Creating and scheduling reports</h3>
                    <p class="text-sm text-gray-600 mb-3">Learn how to generate custom reports and schedule automatic report delivery.</p>
                    <div class="flex items-center text-xs text-gray-500">
                        <span class="mr-4"><i class="fas fa-clock mr-1"></i> 4 min read</span>
                        <span><i class="fas fa-thumbs-up mr-1"></i> 15 helpful</span>
                    </div>
                </div>
                
                <div class="p-4 border border-gray-200 rounded-lg hover:bg-gray-50">
                    <h3 class="font-medium text-gray-900 mb-2">Setting up website content and pages</h3>
                    <p class="text-sm text-gray-600 mb-3">Guide to managing your website content through the admin panel.</p>
                    <div class="flex items-center text-xs text-gray-500">
                        <span class="mr-4"><i class="fas fa-clock mr-1"></i> 6 min read</span>
                        <span><i class="fas fa-thumbs-up mr-1"></i> 22 helpful</span>
                    </div>
                </div>
            </div>
            
            <div class="mt-6 text-center">
                <button class="btn btn-outline">
                    <i class="fas fa-arrow-down mr-2"></i>Load More Articles
                </button>
            </div>
        </div>
    </div>
    
    <div>
        <div class="bg-white rounded-xl shadow-card p-6 mb-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Popular Topics</h3>
            <div class="space-y-3">
                <a href="#" class="block p-3 bg-gray-50 hover:bg-gray-100 rounded-lg">
                    <div class="flex items-center">
                        <i class="fas fa-graduation-cap text-gray-400 mr-3"></i>
                        <span class="text-sm font-medium text-gray-900">Academy Management</span>
                    </div>
                </a>
                
                <a href="#" class="block p-3 bg-gray-50 hover:bg-gray-100 rounded-lg">
                    <div class="flex items-center">
                        <i class="fas fa-file-invoice-dollar text-gray-400 mr-3"></i>
                        <span class="text-sm font-medium text-gray-900">Financial Records</span>
                    </div>
                </a>
                
                <a href="#" class="block p-3 bg-gray-50 hover:bg-gray-100 rounded-lg">
                    <div class="flex items-center">
                        <i class="fas fa-users text-gray-400 mr-3"></i>
                        <span class="text-sm font-medium text-gray-900">User Management</span>
                    </div>
                </a>
                
                <a href="#" class="block p-3 bg-gray-50 hover:bg-gray-100 rounded-lg">
                    <div class="flex items-center">
                        <i class="fas fa-chart-bar text-gray-400 mr-3"></i>
                        <span class="text-sm font-medium text-gray-900">Reports & Analytics</span>
                    </div>
                </a>
                
                <a href="#" class="block p-3 bg-gray-50 hover:bg-gray-100 rounded-lg">
                    <div class="flex items-center">
                        <i class="fas fa-cog text-gray-400 mr-3"></i>
                        <span class="text-sm font-medium text-gray-900">System Settings</span>
                    </div>
                </a>
            </div>
        </div>
        
        <div class="bg-white rounded-xl shadow-card p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">System Status</h3>
            <div class="space-y-4">
                <div class="flex items-center justify-between p-3 bg-green-50 rounded-lg">
                    <div class="flex items-center">
                        <i class="fas fa-check-circle text-success mr-2"></i>
                        <span class="text-sm font-medium text-gray-900">All Systems Operational</span>
                    </div>
                    <span class="text-xs text-gray-500">100%</span>
                </div>
                
                <div class="p-3 bg-gray-50 rounded-lg">
                    <div class="flex justify-between mb-2">
                        <span class="text-sm text-gray-600">Uptime (30 days)</span>
                        <span class="text-sm font-medium text-gray-900">99.8%</span>
                    </div>
                    <div class="w-full bg-gray-200 rounded-full h-1.5">
                        <div class="bg-success h-1.5 rounded-full" style="width: 99.8%"></div>
                    </div>
                </div>
                
                <div class="p-3 bg-gray-50 rounded-lg">
                    <div class="flex justify-between mb-2">
                        <span class="text-sm text-gray-600">Response Time</span>
                        <span class="text-sm font-medium text-gray-900">125ms</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Contact Support -->
<div class="bg-white rounded-xl shadow-card p-6">
    <h2 class="text-xl font-semibold text-gray-900 mb-6">Contact Support</h2>
    
    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
        <div>
            <form class="space-y-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Subject</label>
                    <input type="text" class="form-input" placeholder="Brief description of your issue">
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Category</label>
                    <select class="form-input">
                        <option>Select category</option>
                        <option>Technical Issue</option>
                        <option>Account Access</option>
                        <option>Feature Request</option>
                        <option>Billing Question</option>
                        <option>Other</option>
                    </select>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Description</label>
                    <textarea class="form-input" rows="5" placeholder="Please provide detailed information about your issue"></textarea>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Attachments (Optional)</label>
                    <div class="flex items-center justify-center w-full">
                        <label class="flex flex-col items-center justify-center w-full h-32 border-2 border-gray-300 border-dashed rounded-lg cursor-pointer bg-gray-50 hover:bg-gray-100">
                            <div class="flex flex-col items-center justify-center pt-5 pb-6">
                                <i class="fas fa-cloud-upload-alt text-gray-400 text-2xl mb-2"></i>
                                <p class="text-sm text-gray-500">Click to upload or drag and drop</p>
                                <p class="text-xs text-gray-500">PNG, JPG, GIF up to 10MB</p>
                            </div>
                            <input type="file" class="hidden" multiple>
                        </label>
                    </div>
                </div>
                
                <div class="flex space-x-4">
                    <button type="submit" class="btn btn-primary flex-1">
                        <i class="fas fa-paper-plane mr-2"></i>Submit Ticket
                    </button>
                    <button type="reset" class="btn btn-outline">
                        <i class="fas fa-redo mr-2"></i>Reset
                    </button>
                </div>
            </form>
        </div>
        
        <div>
            <div class="bg-gray-50 rounded-lg p-6 h-full">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Support Information</h3>
                
                <div class="space-y-6">
                    <div>
                        <h4 class="font-medium text-gray-900 mb-2">Response Times</h4>
                        <ul class="text-sm text-gray-600 space-y-1">
                            <li class="flex items-center">
                                <i class="fas fa-circle text-success text-xs mr-2"></i>
                                <span>High Priority: Within 1 hour</span>
                            </li>
                            <li class="flex items-center">
                                <i class="fas fa-circle text-warning text-xs mr-2"></i>
                                <span>Normal Priority: Within 24 hours</span>
                            </li>
                            <li class="flex items-center">
                                <i class="fas fa-circle text-gray-400 text-xs mr-2"></i>
                                <span>Low Priority: Within 48 hours</span>
                            </li>
                        </ul>
                    </div>
                    
                    <div>
                        <h4 class="font-medium text-gray-900 mb-2">Contact Methods</h4>
                        <ul class="text-sm text-gray-600 space-y-2">
                            <li class="flex items-start">
                                <i class="fas fa-envelope text-gray-400 mt-1 mr-2"></i>
                                <span>support@saimum.com</span>
                            </li>
                            <li class="flex items-start">
                                <i class="fas fa-phone text-gray-400 mt-1 mr-2"></i>
                                <span>+880 1234 567890</span>
                            </li>
                            <li class="flex items-start">
                                <i class="fas fa-comments text-gray-400 mt-1 mr-2"></i>
                                <span>Live Chat (Available 9AM-6PM BST)</span>
                            </li>
                        </ul>
                    </div>
                    
                    <div>
                        <h4 class="font-medium text-gray-900 mb-2">Office Hours</h4>
                        <ul class="text-sm text-gray-600 space-y-1">
                            <li class="flex justify-between">
                                <span>Monday - Friday</span>
                                <span>9:00 AM - 6:00 PM</span>
                            </li>
                            <li class="flex justify-between">
                                <span>Saturday</span>
                                <span>10:00 AM - 4:00 PM</span>
                            </li>
                            <li class="flex justify-between">
                                <span>Sunday</span>
                                <span>Closed</span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>