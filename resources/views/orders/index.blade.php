@extends('layouts.app')

@section('content')
<div class="px-4 sm:px-6 lg:px-8" x-data="orderManagement()" x-init="init()">
    <!-- Header -->
    <div class="sm:flex sm:items-center border-b border-gray-200 pb-5">
        <div class="sm:flex-auto">
            <h1 class="text-2xl font-semibold text-gray-900">Order Management</h1>
            <p class="mt-2 text-sm text-gray-700">Manage all print orders and their status</p>
        </div>
        <div class="mt-4 sm:mt-0 sm:ml-16 sm:flex-none">
            <button @click="createNewOrder()" type="button" class="btn-primary">
                <svg class="-ml-1 mr-2 h-5 w-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M10 3a1 1 0 011 1v5h5a1 1 0 110 2h-5v5a1 1 0 11-2 0v-5H4a1 1 0 110-2h5V4a1 1 0 011-1z" clip-rule="evenodd" />
                </svg>
                New Order
            </button>
        </div>
    </div>

    <!-- Filters -->
    <div class="mt-6 flex flex-col sm:flex-row sm:items-center sm:justify-between">
        <div class="flex flex-col sm:flex-row space-y-4 sm:space-y-0 sm:space-x-4 w-full sm:w-auto">
            <!-- Status Filter -->
            <div class="relative w-full sm:w-48">
                <label for="statusFilter" class="sr-only">Status</label>
                <select id="statusFilter" x-model="filters.status" class="select-input">
                    <option value="">All Statuses</option>
                    @foreach(['pending', 'processing', 'completed', 'picked_up'] as $status)
                    <option value="{{ $status }}">{{ ucfirst(str_replace('_', ' ', $status)) }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Search Input -->
            <div class="relative w-full sm:w-64">
                <label for="searchQuery" class="sr-only">Search</label>
                <div class="relative">
                    <input id="searchQuery" x-model.debounce.500ms="filters.search" type="text" placeholder="Search orders..." class="input-with-icon">
                    <div class="input-icon">
                        <svg class="h-5 w-5 text-gray-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z" clip-rule="evenodd" />
                        </svg>
                    </div>
                </div>
            </div>
        </div>

        <!-- Sort Controls -->
        <div class="mt-4 sm:mt-0">
            <div class="flex items-center">
                <label class="text-sm text-gray-500 mr-2">Sort by:</label>
                <div class="flex items-center">
                    <select x-model="sort.field" class="select-input">
                        <option value="created_at">Date</option>
                        <option value="total_price">Amount</option>
                        <option value="status">Status</option>
                    </select>
                    <button @click="sort.direction = sort.direction === 'asc' ? 'desc' : 'asc'" class="ml-2 text-gray-400 hover:text-gray-500">
                        <svg class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M10 3a1 1 0 01.707.293l3 3a1 1 0 01-1.414 1.414L10 5.414 7.707 7.707a1 1 0 01-1.414-1.414l3-3A1 1 0 0110 3zm-3.707 9.293a1 1 0 011.414 0L10 14.586l2.293-2.293a1 1 0 011.414 1.414l-3 3a1 1 0 01-1.414 0l-3-3a1 1 0 010-1.414z" clip-rule="evenodd" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Loading State -->
    <div x-show="loading" class="mt-8 flex justify-center">
        <div class="animate-spin rounded-full h-12 w-12 border-t-2 border-b-2 border-indigo-500"></div>
    </div>

    <!-- Orders Table -->
    <div class="mt-8 flex flex-col" x-show="!loading">
        <div class="-my-2 -mx-4 overflow-x-auto sm:-mx-6 lg:-mx-8">
            <div class="inline-block min-w-full py-2 align-middle md:px-6 lg:px-8">
                <div class="overflow-hidden shadow ring-1 ring-black ring-opacity-5 md:rounded-lg">
                    <table class="min-w-full divide-y divide-gray-300">
                        <thead class="bg-gray-50">
                            <tr>
                                <th scope="col" class="py-3.5 pl-4 pr-3 text-left text-sm font-semibold text-gray-900 sm:pl-6">Order ID</th>
                                <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Customer</th>
                                <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Items</th>
                                <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Total</th>
                                <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Status</th>
                                <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Created</th>
                                <th scope="col" class="relative py-3.5 pl-3 pr-4 sm:pr-6">
                                    <span class="sr-only">Actions</span>
                                </th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 bg-white">
                            <template x-for="order in orders.data" :key="order.id">
                                <tr class="hover:bg-gray-50">
                                    <td class="whitespace-nowrap py-4 pl-4 pr-3 text-sm font-medium text-gray-900 sm:pl-6" x-text="'#' + order.id"></td>
                                    <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500" x-text="order.user.name"></td>
                                    <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">
                                        <div class="flex items-center">
                                            <span x-text="order.items_count + ' item(s)'" class="mr-2"></span>
                                            <button @click="viewOrder(order)" class="text-indigo-600 hover:text-indigo-900 text-xs">
                                                View details
                                            </button>
                                        </div>
                                    </td>
                                    <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500" x-text="'$' + order.total_price.toFixed(2)"></td>
                                    <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium"
                                              :class="statusClass(order.status)"
                                              x-text="formatStatus(order.status)"></span>
                                    </td>
                                    <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500" x-text="formatDate(order.created_at)"></td>
                                    <td class="relative whitespace-nowrap py-4 pl-3 pr-4 text-right text-sm font-medium sm:pr-6">
                                        <div class="flex items-center space-x-3">
                                            <button @click="viewOrder(order)" class="text-indigo-600 hover:text-indigo-900" title="View">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                                </svg>
                                            </button>
                                            @can('update', new App\Models\Order())
                                            <button @click="editOrder(order)" class="text-indigo-600 hover:text-indigo-900" title="Edit">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                                </svg>
                                            </button>
                                            @endcan
                                            @can('delete', new App\Models\Order())
                                            <button @click="confirmDeleteOrder(order.id)" class="text-red-600 hover:text-red-900" title="Delete">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                </svg>
                                            </button>
                                            @endcan
                                        </div>
                                    </td>
                                </tr>
                            </template>
                            <tr x-show="orders.data.length === 0">
                                <td colspan="7" class="px-6 py-4 text-center text-sm text-gray-500">
                                    No orders found matching your criteria
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <div class="mt-4" x-show="orders.data.length > 0">
                    <div class="flex items-center justify-between">
                        <div class="text-sm text-gray-500">
                            Showing <span x-text="orders.from"></span> to <span x-text="orders.to"></span> of <span x-text="orders.total"></span> orders
                        </div>
                        <div class="flex space-x-2">
                            <button @click="prevPage()" :disabled="!orders.prev_page_url"
                                    :class="{'opacity-50 cursor-not-allowed': !orders.prev_page_url}"
                                    class="px-3 py-1 border rounded-md text-sm">
                                Previous
                            </button>
                            <button @click="nextPage()" :disabled="!orders.next_page_url"
                                    :class="{'opacity-50 cursor-not-allowed': !orders.next_page_url}"
                                    class="px-3 py-1 border rounded-md text-sm">
                                Next
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Order Form Modal -->
    <x-modal title="Order Form" :show="showOrderModal" @close="showOrderModal = false">
        <form id="orderForm" @submit.prevent="submitOrderForm">
            @csrf
            <input type="hidden" name="id" x-model="currentOrder.id">

            <div class="space-y-6">
                <div>
                    <label for="notes" class="block text-sm font-medium text-gray-700">Customer Notes</label>
                    <div class="mt-1">
                        <textarea id="notes" name="notes" x-model="currentOrder.notes" rows="3" class="textarea-input"></textarea>
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Order Items</label>
                    <div class="mt-1 space-y-4">
                        <template x-for="(item, index) in currentOrder.items" :key="index">
                            <div class="flex items-start space-x-4 border border-gray-200 p-4 rounded-lg">
                                <div class="flex-1 space-y-3">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700">Product</label>
                                        <select x-model="item.product_id" @change="updateProductDetails(index)"
                                                name="items[][product_id]" class="select-input">
                                            <option value="">Select Product</option>
                                            @foreach($products as $product)
                                            <option value="{{ $product->id }}"
                                                    data-price="{{ $product->price }}"
                                                    data-estimate="{{ $product->estimate_time }}">
                                                {{ $product->name }} - ${{ number_format($product->price, 2) }}
                                            </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="grid grid-cols-2 gap-4">
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700">Quantity</label>
                                            <input type="number" x-model="item.quantity" name="items[][quantity]"
                                                   min="1" class="input-field">
                                        </div>
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700">File</label>
                                            <input type="file" name="items[][file]" class="file-input">
                                        </div>
                                    </div>
                                    <div x-show="item.product_id" class="text-sm text-gray-500 space-y-1">
                                        <div class="flex items-center">
                                            <svg class="h-4 w-4 mr-1 text-gray-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                                <path d="M8.433 7.418c.155-.103.346-.196.567-.267v1.698a2.305 2.305 0 01-.567-.267C8.07 8.34 8 8.114 8 8c0-.114.07-.34.433-.582zM11 12.849v-1.698c.22.071.412.164.567.267.364.243.433.468.433.582 0 .114-.07.34-.433.582a2.305 2.305 0 01-.567.267z" />
                                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-13a1 1 0 10-2 0v.092a4.535 4.535 0 00-1.676.662C6.602 6.234 6 7.009 6 8c0 .99.602 1.765 1.324 2.246.48.32 1.054.545 1.676.662v1.941c-.391-.127-.68-.317-.843-.504a1 1 0 10-1.51 1.31c.562.649 1.413 1.076 2.353 1.253V15a1 1 0 102 0v-.092a4.535 4.535 0 001.676-.662C13.398 13.766 14 12.991 14 12c0-.99-.602-1.765-1.324-2.246A4.535 4.535 0 0011 9.092V7.151c.391.127.68.317.843.504a1 1 0 101.511-1.31c-.563-.649-1.413-1.076-2.354-1.253V5z" clip-rule="evenodd" />
                                            </svg>
                                            <span x-text="'Price: $' + (item.product_price || '0.00')"></span>
                                        </div>
                                        <div class="flex items-center">
                                            <svg class="h-4 w-4 mr-1 text-gray-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd" />
                                            </svg>
                                            <span x-text="'Est. Time: ' + (item.product_estimate_time || 'N/A')"></span>
                                        </div>
                                    </div>
                                </div>
                                <button type="button" @click="removeItem(index)" class="text-red-500 hover:text-red-700" title="Remove item">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                        <path fill-rule="evenodd" d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm5-1a1 1 0 00-1 1v6a1 1 0 102 0V8a1 1 0 00-1-1z" clip-rule="evenodd" />
                                    </svg>
                                </button>
                            </div>
                        </template>
                        <button type="button" @click="addItem()" class="btn-secondary">
                            <svg xmlns="http://www.w3.org/2000/svg" class="-ml-0.5 mr-1 h-4 w-4" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M10 3a1 1 0 011 1v5h5a1 1 0 110 2h-5v5a1 1 0 11-2 0v-5H4a1 1 0 110-2h5V4a1 1 0 011-1z" clip-rule="evenodd" />
                            </svg>
                            Add Item
                        </button>
                    </div>
                </div>

                <div class="bg-gray-50 p-4 rounded-lg">
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Total Price</label>
                            <div class="mt-1 text-lg font-semibold" x-text="'$' + calculateTotal().toFixed(2)"></div>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Estimated Completion</label>
                            <div class="mt-1 text-lg font-semibold" x-text="calculateEstimate()"></div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="mt-6 flex justify-end space-x-3">
                <button type="button" @click="showOrderModal = false" class="btn-cancel">
                    Cancel
                </button>
                <button type="submit" class="btn-primary" :disabled="processing">
                    <span x-show="!processing">Save Order</span>
                    <span x-show="processing" class="flex items-center">
                        <svg class="animate-spin -ml-1 mr-2 h-4 w-4 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                        Processing...
                    </span>
                </button>
            </div>
        </form>
    </x-modal>

    <!-- Order Detail Modal -->
    <x-modal title="Order Details" :show="showDetailModal" @close="showDetailModal = false" size="xl">
        <div class="flex justify-between items-start mb-4">
            <div>
                <h3 class="text-lg font-medium leading-6 text-gray-900">
                    Order #<span x-text="currentOrder.id"></span>
                </h3>
                <p class="mt-1 text-sm text-gray-500">
                    Created by <span x-text="currentOrder.user.name"></span> on
                    <span x-text="new Date(currentOrder.created_at).toLocaleString()"></span>
                </p>
            </div>
            <div class="flex items-center">
                <span class="px-2.5 py-0.5 rounded-full text-xs font-medium"
                      :class="statusClass(currentOrder.status)"
                      x-text="formatStatus(currentOrder.status)"></span>
            </div>
        </div>

        <div class="space-y-6">
            <div class="bg-white shadow overflow-hidden sm:rounded-lg">
                <div class="px-4 py-5 sm:px-6 border-b border-gray-200">
                    <h3 class="text-lg leading-6 font-medium text-gray-900">
                        Order Summary
                    </h3>
                </div>
                <div class="border-t border-gray-200 px-4 py-5 sm:p-0">
                    <dl class="sm:divide-y sm:divide-gray-200">
                        <div class="py-4 sm:py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
                            <dt class="text-sm font-medium text-gray-500">
                                Customer Notes
                            </dt>
                            <dd class="mt-1 text-sm text-gray-900 sm:mt-0 sm:col-span-2" x-text="currentOrder.notes || 'None'"></dd>
                        </div>
                        <div class="py-4 sm:py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
                            <dt class="text-sm font-medium text-gray-500">
                                Total Price
                            </dt>
                            <dd class="mt-1 text-sm text-gray-900 sm:mt-0 sm:col-span-2" x-text="'$' + parseFloat(currentOrder.total_price).toFixed(2)"></dd>
                        </div>
                        <div class="py-4 sm:py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
                            <dt class="text-sm font-medium text-gray-500">
                                Current Status
                            </dt>
                            <dd class="mt-1 text-sm text-gray-900 sm:mt-0 sm:col-span-2">
                                <span class="px-2.5 py-0.5 rounded-full text-xs font-medium"
                                      :class="statusClass(currentOrder.status)"
                                      x-text="formatStatus(currentOrder.status)"></span>
                            </dd>
                        </div>
                    </dl>
                </div>
            </div>

            <div class="bg-white shadow overflow-hidden sm:rounded-lg">
                <div class="px-4 py-5 sm:px-6 border-b border-gray-200">
                    <h3 class="text-lg leading-6 font-medium text-gray-900">
                        Order Items
                    </h3>
                </div>
                <div class="border-t border-gray-200">
                    <template x-for="(item, index) in currentOrder.items" :key="index">
                        <div class="px-4 py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6 hover:bg-gray-50">
                            <dt class="text-sm font-medium text-gray-500">
                                <div x-text="item.product.name"></div>
                                <div class="text-xs text-gray-400 mt-1" x-text="'$' + item.product.price + ' × ' + item.quantity + ' = $' + (item.product.price * item.quantity).toFixed(2)"></div>
                            </dt>
                            <dd class="mt-1 text-sm text-gray-900 sm:mt-0 sm:col-span-2">
                                <div class="flex justify-between">
                                    <div>
                                        <div x-text="'File: ' + (item.file_path ? item.file_path.split('/').pop() : 'N/A')"></div>
                                        <div class="text-xs text-gray-500 mt-1" x-text="'Est. Time: ' + item.product.estimate_time"></div>
                                    </div>
                                    <div>
                                        <a :href="item.file_path ? '/storage/' + item.file_path : '#'" target="_blank"
                                           class="text-indigo-600 hover:text-indigo-900 text-sm"
                                           :class="{'opacity-50 cursor-not-allowed': !item.file_path}"
                                           x-text="item.file_path ? 'View File' : 'No file'">
                                        </a>
                                    </div>
                                </div>
                            </dd>
                        </div>
                    </template>
                </div>
            </div>
        </div>

        <div class="mt-6 flex justify-end space-x-3">
            <button type="button" @click="showDetailModal = false" class="btn-cancel">
                Close
            </button>
            <button type="button" @click="updateOrderStatus()" class="btn-primary" x-show="canUpdateStatus">
                Update Status
            </button>
        </div>
    </x-modal>

    <!-- Status Update Modal -->
    <x-modal title="Update Order Status" :show="showStatusModal" @close="showStatusModal = false">
        <form id="statusForm" class="space-y-4">
            <div>
                <label class="block text-sm font-medium text-gray-700">Current Status</label>
                <div class="mt-1 px-2.5 py-0.5 inline-flex text-xs font-medium rounded-full"
                     :class="statusClass(currentOrder.status)"
                     x-text="formatStatus(currentOrder.status)"></div>
            </div>
            <div>
                <label for="status" class="block text-sm font-medium text-gray-700">New Status</label>
                <select id="status" name="status" x-model="newStatus" class="select-input">
                    @foreach(['pending', 'processing', 'completed', 'picked_up'] as $status)
                    <option value="{{ $status }}">{{ ucfirst(str_replace('_', ' ', $status)) }}</option>
                    @endforeach
                </select>
            </div>
        </form>

        <div class="mt-6 flex justify-end space-x-3">
            <button type="button" @click="showStatusModal = false" class="btn-cancel">
                Cancel
            </button>
            <button type="button" @click="submitStatusUpdate" class="btn-primary" :disabled="processing">
                <span x-show="!processing">Update</span>
                <span x-show="processing" class="flex items-center">
                    <svg class="animate-spin -ml-1 mr-2 h-4 w-4 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                    Processing...
                </span>
            </button>
        </div>
    </x-modal>

    <!-- Delete Confirmation Modal -->
    <x-modal title="Delete Order" :show="showDeleteModal" @close="showDeleteModal = false" type="danger">
        <div class="sm:flex sm:items-start">
            <div class="mx-auto flex h-12 w-12 flex-shrink-0 items-center justify-center rounded-full bg-red-100 sm:mx-0 sm:h-10 sm:w-10">
                <svg class="h-6 w-6 text-red-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z" />
                </svg>
            </div>
            <div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left">
                <h3 class="text-lg font-medium leading-6 text-gray-900">Delete Order</h3>
                <div class="mt-2">
                    <p class="text-sm text-gray-500">Are you sure you want to delete this order? This action cannot be undone.</p>
                </div>
            </div>
        </div>

        <div class="mt-6 flex justify-end space-x-3">
            <button type="button" @click="showDeleteModal = false" class="btn-cancel">
                Cancel
            </button>
            <form id="deleteForm" method="POST" :action="deleteUrl">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn-danger" :disabled="processing">
                    <span x-show="!processing">Delete</span>
                    <span x-show="processing" class="flex items-center">
                        <svg class="animate-spin -ml-1 mr-2 h-4 w-4 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                        Processing...
                    </span>
                </button>
            </form>
        </div>
    </x-modal>
</div>

<script>
function orderManagement() {
    return {
        loading: true,
        processing: false,
        showOrderModal: false,
        showDetailModal: false,
        showStatusModal: false,
        showDeleteModal: false,
        filters: {
            status: '',
            search: ''
        },
        sort: {
            field: 'created_at',
            direction: 'desc'
        },
        pagination: {
            page: 1,
            perPage: 15
        },
        orders: {
            data: [],
            total: 0,
            from: 0,
            to: 0,
            prev_page_url: null,
            next_page_url: null
        },
        orderModalTitle: 'Create New Order',
        currentOrder: {
            id: null,
            user: { name: '' },
            notes: '',
            status: 'pending',
            total_price: 0,
            items: []
        },
        newStatus: 'pending',
        deleteUrl: '',
        processing: false,

        async init() {
            await this.fetchOrders();

            // Watch for filter changes
            this.$watch('filters', () => {
                this.pagination.page = 1;
                this.fetchOrders();
            }, { deep: true });

            // Watch for sort changes
            this.$watch('sort', () => {
                this.fetchOrders();
            }, { deep: true });
        },

        async fetchOrders() {
            this.loading = true;

            const params = new URLSearchParams({
                page: this.pagination.page,
                status: this.filters.status,
                search: this.filters.search,
                sort_by: this.sort.field,
                sort_direction: this.sort.direction
            });

            try {
                const response = await fetch(`/orders?${params.toString()}`);
                const data = await response.json();
                this.orders = data;
            } catch (error) {
                console.error('Error fetching orders:', error);
                this.$dispatch('notify', {
                    type: 'error',
                    message: 'Failed to load orders'
                });
            } finally {
                this.loading = false;
            }
        },

        nextPage() {
            if (this.orders.next_page_url) {
                this.pagination.page++;
                this.fetchOrders();
            }
        },

        prevPage() {
            if (this.orders.prev_page_url) {
                this.pagination.page--;
                this.fetchOrders();
            }
        },

        viewOrder(order) {
            this.currentOrder = JSON.parse(JSON.stringify(order));
            this.showDetailModal = true;
        },

        editOrder(order) {
            this.currentOrder = JSON.parse(JSON.stringify(order));
            this.showOrderModal = true;
        },

        createNewOrder() {
            this.currentOrder = {
                id: null,
                user: { name: '{{ auth()->user()->name }}' },
                notes: '',
                status: 'pending',
                total_price: 0,
                items: []
            };
            this.showOrderModal = true;
        },

        confirmDeleteOrder(orderId) {
            this.deleteUrl = `/orders/${orderId}`;
            this.showDeleteModal = true;
        },

        addItem() {
            this.currentOrder.items.push({
                product_id: '',
                product_name: '',
                product_price: 0,
                product_estimate_time: '',
                quantity: 1,
                file_path: ''
            });
        },

        removeItem(index) {
            this.currentOrder.items.splice(index, 1);
        },

        updateProductDetails(index) {
            const productId = this.currentOrder.items[index].product_id;
            const product = this.products.find(p => p.id == productId);
            if (product) {
                this.currentOrder.items[index].product_name = product.name;
                this.currentOrder.items[index].product_price = product.price;
                this.currentOrder.items[index].product_estimate_time = product.estimate_time;
            }
        },

        calculateTotal() {
            return this.currentOrder.items.reduce((total, item) => {
                return total + (item.product_price * item.quantity);
            }, 0);
        },

        calculateEstimate() {
            if (this.currentOrder.items.length === 0) return 'N/A';

            const maxTime = this.currentOrder.items.reduce((max, item) => {
                const timeStr = item.product_estimate_time || '';
                const timeValue = parseInt(timeStr) || 0;
                return Math.max(max, timeValue);
            }, 0);

            return maxTime > 0 ? `~${maxTime} minutes` : 'N/A';
        },

        updateOrderStatus() {
            this.newStatus = this.currentOrder.status;
            this.showStatusModal = true;
            this.showDetailModal = false;
        },

        async submitStatusUpdate() {
            this.processing = true;

            try {
                const response = await fetch(`/orders/${this.currentOrder.id}/status`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json',
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({
                        status: this.newStatus
                    })
                });

                if (!response.ok) throw response;

                const data = await response.json();
                this.currentOrder.status = this.newStatus;
                this.showStatusModal = false;
                this.showDetailModal = true;

                // Refresh orders list
                await this.fetchOrders();

                this.$dispatch('notify', {
                    type: 'success',
                    message: 'Order status updated successfully'
                });
            } catch (error) {
                const err = await error.json();
                this.$dispatch('notify', {
                    type: 'error',
                    message: err.message || 'An error occurred'
                });
            } finally {
                this.processing = false;
            }
        },

        async submitOrderForm() {
            this.processing = true;
            const form = document.getElementById('orderForm');
            const formData = new FormData(form);

            // Add items to form data
            this.currentOrder.items.forEach((item, index) => {
                formData.append(`items[${index}][product_id]`, item.product_id);
                formData.append(`items[${index}][quantity]`, item.quantity);
            });

            const url = this.currentOrder.id ? `/orders/${this.currentOrder.id}` : '/orders';
            const method = this.currentOrder.id ? 'PUT' : 'POST';

            try {
                const response = await fetch(url, {
                    method: method,
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json'
                    },
                    body: formData
                });

                if (!response.ok) throw response;

                const data = await response.json();
                this.showOrderModal = false;

                // Refresh orders list
                await this.fetchOrders();

                this.$dispatch('notify', {
                    type: 'success',
                    message: this.currentOrder.id ? 'Order updated successfully' : 'Order created successfully'
                });
            } catch (error) {
                const err = await error.json();
                this.$dispatch('notify', {
                    type: 'error',
                    message: err.message || 'An error occurred'
                });
            } finally {
                this.processing = false;
            }
        },

        statusClass(status) {
            return {
                'bg-gray-100 text-gray-800': status === 'pending',
                'bg-yellow-100 text-yellow-800': status === 'processing',
                'bg-green-100 text-green-800': status === 'completed',
                'bg-blue-100 text-blue-800': status === 'picked_up'
            };
        },

        formatStatus(status) {
            return status.charAt(0).toUpperCase() + status.slice(1).replace('_', ' ');
        },

        formatDate(dateString) {
            return new Date(dateString).toLocaleDateString();
        },

        get canUpdateStatus() {
            return @can('update', new App\Models\Order()) true @else false @endcan;
        }
    };
}
</script>
@endsection
