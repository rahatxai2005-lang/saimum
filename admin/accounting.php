<?php
/**
 * Accounting Management Page
 */
$title = 'Accounting - Saimum Shilpigosthi Admin';
include 'includes/header.php';
?>

<div class="mb-8">
    <h1 class="text-3xl font-bold text-gray-900 mb-2">Accounting</h1>
    <p class="text-gray-600">Manage financial records, invoices, and accounting entries</p>
</div>

<!-- Accounting Actions -->
<div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
    <div class="bg-white rounded-xl shadow-card p-6 card-hover">
        <div class="flex items-center">
            <div class="p-3 bg-blue-100 rounded-full">
                <i class="fas fa-file-invoice text-primary text-xl"></i>
            </div>
            <div class="ml-4">
                <h3 class="text-lg font-semibold text-gray-900">Create Invoice</h3>
                <p class="text-sm text-gray-500">Generate new invoices</p>
            </div>
        </div>
        <button class="btn btn-primary mt-4 w-full">
            <i class="fas fa-plus mr-2"></i>Create
        </button>
    </div>
    
    <div class="bg-white rounded-xl shadow-card p-6 card-hover">
        <div class="flex items-center">
            <div class="p-3 bg-green-100 rounded-full">
                <i class="fas fa-receipt text-success text-xl"></i>
            </div>
            <div class="ml-4">
                <h3 class="text-lg font-semibold text-gray-900">Record Payment</h3>
                <p class="text-sm text-gray-500">Log incoming payments</p>
            </div>
        </div>
        <button class="btn btn-success mt-4 w-full">
            <i class="fas fa-money-bill-wave mr-2"></i>Record
        </button>
    </div>
    
    <div class="bg-white rounded-xl shadow-card p-6 card-hover">
        <div class="flex items-center">
            <div class="p-3 bg-yellow-100 rounded-full">
                <i class="fas fa-file-alt text-warning text-xl"></i>
            </div>
            <div class="ml-4">
                <h3 class="text-lg font-semibold text-gray-900">Expense Entry</h3>
                <p class="text-sm text-gray-500">Record business expenses</p>
            </div>
        </div>
        <button class="btn btn-warning mt-4 w-full">
            <i class="fas fa-shopping-cart mr-2"></i>Add Expense
        </button>
    </div>
    
    <div class="bg-white rounded-xl shadow-card p-6 card-hover">
        <div class="flex items-center">
            <div class="p-3 bg-purple-100 rounded-full">
                <i class="fas fa-chart-line text-secondary text-xl"></i>
            </div>
            <div class="ml-4">
                <h3 class="text-lg font-semibold text-gray-900">Financial Reports</h3>
                <p class="text-sm text-gray-500">Generate detailed reports</p>
            </div>
        </div>
        <button class="btn btn-secondary mt-4 w-full">
            <i class="fas fa-file-contract mr-2"></i>Generate
        </button>
    </div>
</div>

<!-- Financial Records -->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mb-8">
    <div class="lg:col-span-2">
        <div class="bg-white rounded-xl shadow-card p-6">
            <div class="flex items-center justify-between mb-6">
                <h2 class="text-xl font-semibold text-gray-900">Financial Records</h2>
                <div class="flex space-x-2">
                    <select class="form-input text-sm">
                        <option>All Categories</option>
                        <option>Tuition</option>
                        <option>Salaries</option>
                        <option>Supplies</option>
                        <option>Utilities</option>
                    </select>
                    <select class="form-input text-sm">
                        <option>This Month</option>
                        <option>Last Month</option>
                        <option>Last 3 Months</option>
                        <option>This Year</option>
                    </select>
                </div>
            </div>
            
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Description</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Category</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Amount</th>
                            <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">Sep 28, 2025</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm font-medium text-gray-900">Monthly Tuition Fee</div>
                                <div class="text-sm text-gray-500">Student: Ahmed Hassan</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">Tuition</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-success">+$150.00</td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                <a href="#" class="text-primary hover:text-primary-dark mr-3">Edit</a>
                                <a href="#" class="text-danger hover:text-danger-dark">Delete</a>
                            </td>
                        </tr>
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">Sep 27, 2025</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm font-medium text-gray-900">Art Supplies Purchase</div>
                                <div class="text-sm text-gray-500">Invoice #INV-2025-045</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">Supplies</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-danger">-$285.50</td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                <a href="#" class="text-primary hover:text-primary-dark mr-3">Edit</a>
                                <a href="#" class="text-danger hover:text-danger-dark">Delete</a>
                            </td>
                        </tr>
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">Sep 26, 2025</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm font-medium text-gray-900">Faculty Salary Payment</div>
                                <div class="text-sm text-gray-500">Employee: Fatima Begum</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">Salaries</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-danger">-$1,250.00</td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                <a href="#" class="text-primary hover:text-primary-dark mr-3">Edit</a>
                                <a href="#" class="text-danger hover:text-danger-dark">Delete</a>
                            </td>
                        </tr>
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">Sep 25, 2025</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm font-medium text-gray-900">Performance Workshop Registration</div>
                                <div class="text-sm text-gray-500">External Participant</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">Workshop</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-success">+$75.00</td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                <a href="#" class="text-primary hover:text-primary-dark mr-3">Edit</a>
                                <a href="#" class="text-danger hover:text-danger-dark">Delete</a>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
            
            <div class="mt-6 flex items-center justify-between">
                <div class="text-sm text-gray-700">
                    Showing <span class="font-medium">1</span> to <span class="font-medium">4</span> of <span class="font-medium">24</span> results
                </div>
                <div class="flex space-x-2">
                    <button class="btn btn-outline btn-sm">
                        Previous
                    </button>
                    <button class="btn btn-primary btn-sm">
                        Next
                    </button>
                </div>
            </div>
        </div>
    </div>
    
    <div>
        <div class="bg-white rounded-xl shadow-card p-6 mb-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Quick Stats</h3>
            <div class="space-y-4">
                <div class="flex justify-between items-center p-3 bg-green-50 rounded-lg">
                    <div>
                        <p class="text-sm text-gray-600">Total Income</p>
                        <p class="text-lg font-bold text-gray-900">$124,580</p>
                    </div>
                    <i class="fas fa-arrow-up text-success"></i>
                </div>
                
                <div class="flex justify-between items-center p-3 bg-red-50 rounded-lg">
                    <div>
                        <p class="text-sm text-gray-600">Total Expenses</p>
                        <p class="text-lg font-bold text-gray-900">$87,340</p>
                    </div>
                    <i class="fas fa-arrow-down text-danger"></i>
                </div>
                
                <div class="flex justify-between items-center p-3 bg-blue-50 rounded-lg">
                    <div>
                        <p class="text-sm text-gray-600">Net Profit</p>
                        <p class="text-lg font-bold text-gray-900">$37,240</p>
                    </div>
                    <i class="fas fa-wallet text-primary"></i>
                </div>
            </div>
        </div>
        
        <div class="bg-white rounded-xl shadow-card p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Pending Actions</h3>
            <div class="space-y-4">
                <div class="p-3 bg-yellow-50 rounded-lg">
                    <div class="flex items-center">
                        <i class="fas fa-exclamation-circle text-warning mr-2"></i>
                        <span class="text-sm font-medium text-gray-900">3 Overdue Invoices</span>
                    </div>
                    <p class="text-xs text-gray-500 mt-1">Total: $1,250.00</p>
                </div>
                
                <div class="p-3 bg-blue-50 rounded-lg">
                    <div class="flex items-center">
                        <i class="fas fa-clock text-primary mr-2"></i>
                        <span class="text-sm font-medium text-gray-900">5 Pending Payments</span>
                    </div>
                    <p class="text-xs text-gray-500 mt-1">Total: $2,480.00</p>
                </div>
                
                <div class="p-3 bg-purple-50 rounded-lg">
                    <div class="flex items-center">
                        <i class="fas fa-file-invoice text-secondary mr-2"></i>
                        <span class="text-sm font-medium text-gray-900">2 Reports Due</span>
                    </div>
                    <p class="text-xs text-gray-500 mt-1">Monthly financial report</p>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>