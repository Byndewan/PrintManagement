@extends('layouts.app')

@section('title', 'Reports')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6 bg-white border-b border-gray-200">
                <h2 class="text-2xl font-semibold mb-6">Reports</h2>

                <div class="mb-8 bg-gray-50 p-4 rounded-lg">
                    <form id="reportFilterForm" @submit.prevent="generateReport">
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <div>
                                <label for="start_date" class="block text-sm font-medium text-gray-700">Start Date</label>
                                <input type="date" id="start_date" name="start_date" x-model="filters.start_date" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                            </div>
                            <div>
                                <label for="end_date" class="block text-sm font-medium text-gray-700">End Date</label>
                                <input type="date" id="end_date" name="end_date" x-model="filters.end_date" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                            </div>
                            <div class="flex items-end">
                                <button type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded-md hover:bg-indigo-700">
                                    Generate Report
                                </button>
                                <button type="button" @click="exportReport('pdf')" class="ml-2 bg-red-600 text-white px-4 py-2 rounded-md hover:bg-red-700" x-show="reportData">
                                    Export PDF
                                </button>
                                <button type="button" @click="exportReport('excel')" class="ml-2 bg-green-600 text-white px-4 py-2 rounded-md hover:bg-green-700" x-show="reportData">
                                    Export Excel
                                </button>
                            </div>
                        </div>
                    </form>
                </div>

                <div x-show="loading" class="text-center py-8">
                    <div class="inline-block animate-spin rounded-full h-8 w-8 border-4 border-indigo-500 border-t-transparent"></div>
                    <p class="mt-2 text-gray-600">Generating report...</p>
                </div>

                <div x-show="reportData && !loading" x-cloak>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                        <div class="bg-white p-6 rounded-lg shadow">
                            <div class="flex items-center">
                                <div class="p-3 rounded-full bg-indigo-100 text-indigo-600">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                                    </svg>
                                </div>
                                <div class="ml-4">
                                    <h3 class="text-sm font-medium text-gray-500">Total Orders</h3>
                                    <p class="text-2xl font-semibold text-gray-900" x-text="reportData.total_orders"></p>
                                </div>
                            </div>
                        </div>

                        <div class="bg-white p-6 rounded-lg shadow">
                            <div class="flex items-center">
                                <div class="p-3 rounded-full bg-green-100 text-green-600">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                </div>
                                <div class="ml-4">
                                    <h3 class="text-sm font-medium text-gray-500">Total Revenue</h3>
                                    <p class="text-2xl font-semibold text-gray-900" x-text="'$' + reportData.total_revenue.toFixed(2)"></p>
                                </div>
                            </div>
                        </div>

                        <div class="bg-white p-6 rounded-lg shadow">
                            <div class="flex items-center">
                                <div class="p-3 rounded-full bg-blue-100 text-blue-600">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                    </svg>
                                </div>
                                <div class="ml-4">
                                    <h3 class="text-sm font-medium text-gray-500">Date Range</h3>
                                    <p class="text-sm font-semibold text-gray-900" x-text="reportData.date_range"></p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="mb-8">
                        <h3 class="text-lg font-medium mb-4">Order Status Distribution</h3>
                        <div class="bg-white p-6 rounded-lg shadow">
                            <canvas id="statusChart" height="150"></canvas>
                        </div>
                    </div>

                    <div class="mb-8">
                        <h3 class="text-lg font-medium mb-4">Revenue by Product</h3>
                        <div class="bg-white p-6 rounded-lg shadow">
                            <canvas id="productChart" height="150"></canvas>
                        </div>
                    </div>

                    <div>
                        <h3 class="text-lg font-medium mb-4">Recent Orders</h3>
                        <div class="bg-white shadow overflow-hidden sm:rounded-lg">
                            <div class="overflow-x-auto">
                                <table class="min-w-full divide-y divide-gray-200">
                                    <thead class="bg-gray-50">
                                        <tr>
                                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Order ID</th>
                                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Customer</th>
                                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Total</th>
                                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                                        </tr>
                                    </thead>
                                    <tbody class="bg-white divide-y divide-gray-200">
                                        <template x-for="order in reportData.recent_orders" :key="order.id">
                                            <tr>
                                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900" x-text="'#' + order.id"></td>
                                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500" x-text="order.user.name"></td>
                                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500" x-text="'$' + order.total_price.toFixed(2)"></td>
                                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full"
                                                          :class="{
                                                            'bg-gray-100 text-gray-800': order.status === 'pending',
                                                            'bg-yellow-100 text-yellow-800': order.status === 'processing',
                                                            'bg-green-100 text-green-800': order.status === 'completed',
                                                            'bg-blue-100 text-blue-800': order.status === 'picked_up'
                                                          }" x-text="order.status.charAt(0).toUpperCase() + order.status.slice(1).replace('_', ' ')"></span>
                                                </td>
                                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500" x-text="new Date(order.created_at).toLocaleDateString()"></td>
                                            </tr>
                                        </template>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('alpine:init', () => {
    Alpine.data('reportManagement', () => ({
        loading: false,
        reportData: null,
        filters: {
            start_date: '',
            end_date: ''
        },
        statusChart: null,
        productChart: null,

        init() {
            // Set default dates (last 30 days)
            const endDate = new Date();
            const startDate = new Date();
            startDate.setDate(startDate.getDate() - 30);

            this.filters.end_date = endDate.toISOString().split('T')[0];
            this.filters.start_date = startDate.toISOString().split('T')[0];
        },

        generateReport() {
            this.loading = true;
            this.reportData = null;

            if (this.statusChart) {
                this.statusChart.destroy();
                this.statusChart = null;
            }

            if (this.productChart) {
                this.productChart.destroy();
                this.productChart = null;
            }

            const params = new URLSearchParams();
            params.append('start_date', this.filters.start_date);
            params.append('end_date', this.filters.end_date);

            fetch(`/api/reports?${params.toString()}`, {
                headers: {
                    'Accept': 'application/json'
                }
            })
            .then(response => {
                if (!response.ok) throw response;
                return response.json();
            })
            .then(data => {
                this.reportData = data;
                this.renderCharts();
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Failed to generate report');
            })
            .finally(() => {
                this.loading = false;
            });
        },

        renderCharts() {
            // Status Distribution Chart
            const statusCtx = document.getElementById('statusChart').getContext('2d');
            this.statusChart = new Chart(statusCtx, {
                type: 'bar',
                data: {
                    labels: Object.keys(this.reportData.status_distribution),
                    datasets: [{
                        label: 'Order Status Distribution',
                        data: Object.values(this.reportData.status_distribution),
                        backgroundColor: [
                            'rgba(107, 114, 128, 0.7)',
                            'rgba(234, 179, 8, 0.7)',
                            'rgba(16, 185, 129, 0.7)',
                            'rgba(59, 130, 246, 0.7)'
                        ],
                        borderColor: [
                            'rgba(107, 114, 128, 1)',
                            'rgba(234, 179, 8, 1)',
                            'rgba(16, 185, 129, 1)',
                            'rgba(59, 130, 246, 1)'
                        ],
                        borderWidth: 1
                    }]
                },
                options: {
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                stepSize: 1
                            }
                        }
                    },
                    responsive: true,
                    plugins: {
                        legend: {
                            display: false
                        }
                    }
                }
            });

            // Revenue by Product Chart
            const productCtx = document.getElementById('productChart').getContext('2d');
            this.productChart = new Chart(productCtx, {
                type: 'pie',
                data: {
                    labels: this.reportData.product_revenue.map(item => item.product_name),
                    datasets: [{
                        label: 'Revenue by Product',
                        data: this.reportData.product_revenue.map(item => item.revenue),
                        backgroundColor: [
                            'rgba(79, 70, 229, 0.7)',
                            'rgba(99, 102, 241, 0.7)',
                            'rgba(129, 140, 248, 0.7)',
                            'rgba(165, 180, 252, 0.7)',
                            'rgba(199, 210, 254, 0.7)'
                        ],
                        borderColor: [
                            'rgba(79, 70, 229, 1)',
                            'rgba(99, 102, 241, 1)',
                            'rgba(129, 140, 248, 1)',
                            'rgba(165, 180, 252, 1)',
                            'rgba(199, 210, 254, 1)'
                        ],
                        borderWidth: 1
                    }]
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: {
                            position: 'right'
                        },
                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    const label = context.label || '';
                                    const value = context.raw || 0;
                                    const total = context.dataset.data.reduce((a, b) => a + b, 0);
                                    const percentage = Math.round((value / total) * 100);
                                    return `${label}: $${value.toFixed(2)} (${percentage}%)`;
                                }
                            }
                        }
                    }
                }
            });
        },

        exportReport(format) {
            if (!this.reportData) return;

            const params = new URLSearchParams();
            params.append('start_date', this.filters.start_date);
            params.append('end_date', this.filters.end_date);
            params.append('format', format);

            window.open(`/reports/export?${params.toString()}`, '_blank');
        }
    }));
});
</script>
@endsection
