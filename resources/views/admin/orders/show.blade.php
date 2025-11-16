<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Order Details') }} - #{{ $order->id }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @if (session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
                    <span class="block sm:inline">{{ session('success') }}</span>
                </div>
            @endif

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

                <div class="lg:col-span-1 space-y-6">
                    <div class="bg-white shadow sm:rounded-lg p-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4 border-b pb-2">Order Summary</h3>
                        <div class="space-y-2 text-sm">
                            <p><strong>Order ID:</strong> #{{ $order->id }}</p>
                            <p><strong>Customer:</strong> {{ $order->user->name }} ({{ $order->user->email }})</p>
                            <p><strong>Date Placed:</strong> {{ $order->created_at->format('M d, Y H:i A') }}</p>
                            <p><strong>Total Price:</strong> <span class="text-xl font-bold text-green-600">${{ number_format($order->total_price, 2) }}</span></p>
                            <p><strong>Current Status:</strong> 
                                <span class="px-2 inline-flex text-sm leading-5 font-semibold rounded-full 
                                    @if($order->status == 'completed') bg-green-100 text-green-800 
                                    @elseif($order->status == 'cancelled') bg-red-100 text-red-800 
                                    @else bg-yellow-100 text-yellow-800 
                                    @endif">
                                    {{ ucfirst($order->status) }}
                                </span>
                            </p>
                        </div>
                    </div>

                    <div class="bg-white shadow sm:rounded-lg p-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4 border-b pb-2">Update Order Status</h3>
                        
                        <form method="POST" action="{{ route('admin.orders.updateStatus', $order) }}">
                            @csrf
                            @method('PUT')
                            
                            <div class="mt-4">
                                <x-input-label for="status" :value="__('New Status')" />
                                <select id="status" name="status" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                                    @foreach(['pending', 'processing', 'completed', 'shipped', 'cancelled'] as $statusOption)
                                        <option value="{{ $statusOption }}" {{ $order->status == $statusOption ? 'selected' : '' }}>
                                            {{ ucfirst($statusOption) }}
                                        </option>
                                    @endforeach
                                </select>
                                <x-input-error :messages="$errors->get('status')" class="mt-2" />
                            </div>

                            <div class="flex items-center justify-end mt-4">
                                <x-primary-button>
                                    {{ __('Update Status') }}
                                </x-primary-button>
                            </div>
                        </form>
                    </div>
                </div>

                <div class="lg:col-span-2 space-y-6">

                    <div class="bg-white shadow sm:rounded-lg p-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4 border-b pb-2">Shipping Information</h3>
                        <div class="space-y-2 text-sm">
                            <p><strong>Recipient:</strong> {{ $order->shipping_name }}</p>
                            <p><strong>Phone:</strong> {{ $order->shipping_phone }}</p>
                            <p><strong>Address:</strong> {{ $order->shipping_address }}, {{ $order->shipping_city }}</p>
                        </div>
                    </div>

                    <div class="bg-white shadow sm:rounded-lg p-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4 border-b pb-2">Order Items</h3>
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead>
                                    <tr>
                                        <th class="py-3 px-6 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Product Name</th>
                                        <th class="py-3 px-6 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Quantity</th>
                                        <th class="py-3 px-6 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Price/Unit</th>
                                        <th class="py-3 px-6 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Subtotal</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    @foreach ($order->products as $product)
                                        <tr class="hover:bg-gray-50">
                                            <td class="py-4 px-6 whitespace-nowrap text-sm font-medium text-gray-900">
                                                {{ $product->name }}
                                            </td>
                                            <td class="py-4 px-6 whitespace-nowrap text-sm text-gray-500">
                                                {{ $product->pivot->quantity }}
                                            </td>
                                            <td class="py-4 px-6 whitespace-nowrap text-right text-sm text-gray-500">
                                                ${{ number_format($product->pivot->price, 2) }}
                                            </td>
                                            <td class="py-4 px-6 whitespace-nowrap text-right text-sm font-bold text-gray-900">
                                                ${{ number_format($product->pivot->quantity * $product->pivot->price, 2) }}
                                            </td>
                                        </tr>
                                    @endforeach
                                    <tr>
                                        <td colspan="3" class="py-4 px-6 text-right text-base font-semibold text-gray-900">TOTAL:</td>
                                        <td class="py-4 px-6 text-right text-xl font-bold text-green-600">
                                            ${{ number_format($order->total_price, 2) }}
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

            </div>
            
            <div class="mt-6 flex justify-end">
                <a href="{{ route('admin.orders.index') }}" class="text-indigo-600 hover:text-indigo-900 text-sm font-medium">
                    &larr; Back to All Orders
                </a>
            </div>

        </div>
    </div>
</x-app-layout>