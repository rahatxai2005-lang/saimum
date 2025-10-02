<?php
/**
 * Finance Overview Page
 */
$title = 'Finance Report - Saimum Shilpigosthi Admin';
include 'includes/header.php';
?>

<div class="mb-8">
    <h1 class="text-3xl font-bold text-gray-900 mb-2">Financial Overview</h1>
    <p class="text-gray-600">Track income, expenses, and financial performance</p>
</div>

<!-- Financial Summary -->
<div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
    <div class="bg-white rounded-xl shadow-card p-6 border-l-4 border-success">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-gray-600">Total Income</p>
                <p class="text-2xl font-bold text-gray-900">$124,580</p>
            </div>
            <div class="p-3 bg-green-100 rounded-full">
                <i class="fas fa-arrow-circle-up text-success text-xl"></i>
            </div>
        </div>
        <div class="mt-4 flex items-center">
            <span class="text-success text-sm font-medium">+12.5%</span>
            <span class="text-gray-500 text-sm ml-2">from last month</span>
        </div>
    </div>
    
    <div class="bg-white rounded-xl shadow-card p-6 border-l-4 border-danger">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-gray-600">Total Expenses</p>
                <p class="text-2xl font-bold text-gray-900">$87,340</p>
            </div>
            <div class="p-3 bg-red-100 rounded-full">
                <i class="fas fa-arrow-circle-down text-danger text-xl"></i>
            </div>
        </div>
        <div class="mt-4 flex items-center">
            <span class="text-danger text-sm font-medium">+8.2%</span>
            <span class="text-gray-500 text-sm ml-2">from last month</span>
        </div>
    </div>
    
    <div class="bg-white rounded-xl shadow-card p-6 border-l-4 border-primary">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-gray-600">Net Profit</p>
                <p class="text-2xl font-bold text-gray-900">$37,240</p>
            </div>
            <div class="p-3 bg-blue-100 rounded-full">
                <i class="fas fa-wallet text-primary text-xl"></i>
            </div>
        </div>
        <div class="mt-4 flex items-center">
            <span class="text-success text-sm font-medium">+18.7%</span>
            <span class="text-gray-500 text-sm ml-2">from last month</span>
        </div>
    </div>
    
    <div class="bg-white rounded-xl shadow-card p-6 border-l-4 border-warning">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-gray-600">Pending Payments</p>
                <p class="text-2xl font-bold text-gray-900">$15,680</p>
            </div>
            <div class="p-3 bg-yellow-100 rounded-full">
                <i class="fas fa-hourglass-half text-warning text-xl"></i>
            </div>
        </div>
        <div class="mt-4 flex items-center">
            <span class="text-warning text-sm font-medium">24</span>
            <span class="text-gray-500 text-sm ml-2">pending invoices</span>
        </div>
    </div>
</div>

<!-- Income vs Expenses Chart -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-8">
    <div class="bg-white rounded-xl shadow-card p-6">
        <div class="flex items-center justify-between mb-6">
            <h2 class="text-xl font-semibold text-gray-900">Income vs Expenses</h2>
            <div class="relative" x-data="{ open: false }">
                <button @click="open = !open" class="text-gray-500 hover:text-gray-700">
                    <i class="fas fa-ellipsis-v"></i>
                </button>
                <div x-show="open" @click.outside="open = false" class="absolute right-0 mt-2 w-48 bg-white rounded-md shadow-lg py-1 z-50">
                    <a href="#" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">View report</a>
                    <a href="#" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Export data</a>
                    <a href="#" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Share</a>
                </div>
            </div>
        </div>
        <div class="h-64 flex items-center justify-center bg-gray-50 rounded-lg">
            <div class="text-center">
                <i class="fas fa-chart-bar text-4xl text-gray-400 mb-4"></i>
                <p class="text-gray-500">Chart will be displayed here</p>
                <p class="text-sm text-gray-400">(Chart.js or other library implementation)</p>
            </div>
        </div>
    </div>
    
    <div class="bg-white rounded-xl shadow-card p-6">
        <h2 class="text-xl font-semibold text-gray-900 mb-6">Revenue by Department</h2>
        <div class="space-y-4">
            <div>
                <div class="flex justify-between mb-1">
                    <span class="text-sm font-medium text-gray-700">Qirat Department</span>
                    <span class="text-sm font-medium text-gray-700">$48,250</span>
                </div>
                <div class="w-full bg-gray-200 rounded-full h-2">
                    <div class="bg-primary h-2 rounded-full" style="width: 65%"></div>
                </div>
            </div>
            
            <div>
                <div class="flex justify-between mb-1">
                    <span class="text-sm font-medium text-gray-700">Children Department</span>
                    <span class="text-sm font-medium text-gray-700">$35,780</span>
                </div>
                <div class="w-full bg-gray-200 rounded-full h-2">
                    <div class="bg-success h-2 rounded-full" style="width: 48%"></div>
                </div>
            </div>
            
            <div>
                <div class="flex justify-between mb-1">
                    <span class="text-sm font-medium text-gray-700">Youth Department</span>
                    <span class="text-sm font-medium text-gray-700">$28,960</span>
                </div>
                <div class="w-full bg-gray-200 rounded-full h-2">
                    <div class="bg-warning h-2 rounded-full" style="width: 39%"></div>
                </div>
            </div>
            
            <div>
                <div class="flex justify-between mb-1">
                    <span class="text-sm font-medium text-gray-700">Other Income</span>
                    <span class="text-sm font-medium text-gray-700">$11,590</span>
                </div>
                <div class="w-full bg-gray-200 rounded-full h-2">
                    <div class="bg-secondary h-2 rounded-full" style="width: 16%"></div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Recent Transactions -->
<div class="bg-white rounded-xl shadow-card p-6 mb-8">
    <div class="flex items-center justify-between mb-6">
        <h2 class="text-xl font-semibold text-gray-900">Recent Transactions</h2>
        <a href="accounting.php" class="text-primary hover:underline">View All</a>
    </div>
    
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Description</th>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Category</th>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Amount</th>
                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                <tr>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">Sep 28, 2025</td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="text-sm font-medium text-gray-900">Monthly Tuition Fee</div>
                        <div class="text-sm text-gray-500">Student ID: STU-2025-001</div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">Tuition</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-success">+$150.00</td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="badge badge-success">Completed</span>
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
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="badge badge-success">Completed</span>
                    </td>
                </tr>
                <tr>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">Sep 26, 2025</td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="text-sm font-medium text-gray-900">Faculty Salary Payment</div>
                        <div class="text-sm text-gray-500">Employee: EMP-2025-012</div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">Salaries</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-danger">-$1,250.00</td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="badge badge-success">Completed</span>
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
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="badge badge-success">Completed</span>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

<?php include 'includes/footer.php'; ?>