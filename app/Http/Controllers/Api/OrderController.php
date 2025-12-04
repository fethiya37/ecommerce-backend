<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer.name' => ['required', 'string', 'max:255'],
            'customer.phone' => ['required', 'string', 'max:50'],
            'customer.email' => ['nullable', 'email', 'max:255'],
            'customer.address' => ['nullable', 'string'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.product_id' => ['required', 'integer', 'exists:products,id'],
            'items.*.product_variant_id' => ['nullable', 'integer', 'exists:product_variants,id'],
            'items.*.quantity' => ['required', 'integer', 'min:1'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ]);

        $order = DB::transaction(function () use ($validated) {
            $customerData = $validated['customer'];

            $customer = Customer::firstOrNew([
                'phone' => $customerData['phone'],
            ]);

            $customer->name = $customerData['name'];
            $customer->email = $customerData['email'] ?? $customer->email;
            $customer->address = $customerData['address'] ?? $customer->address;
            $customer->save();

            $order = Order::create([
                'customer_id' => $customer->id,
                'status' => Order::STATUS_PENDING,
                'total_amount' => 0,
                'notes' => $validated['notes'] ?? null,
            ]);

            $total = 0;

            foreach ($validated['items'] as $item) {
                $product = Product::findOrFail($item['product_id']);
                $variant = null;

                if (!empty($item['product_variant_id'])) {
                    $variant = ProductVariant::where('product_id', $product->id)
                        ->where('id', $item['product_variant_id'])
                        ->firstOrFail();
                }

                $unitPrice = $variant && $variant->price !== null
                    ? $variant->price
                    : $product->price;

                $quantity = $item['quantity'];
                $lineTotal = $unitPrice * $quantity;

                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $product->id,
                    'product_variant_id' => $variant?->id,
                    'quantity' => $quantity,
                    'unit_price' => $unitPrice,
                    'line_total' => $lineTotal,
                ]);

                $total += $lineTotal;
            }

            $order->update([
                'total_amount' => $total,
            ]);

            return $order->load('customer', 'items.product', 'items.variant');
        });

        return response()->json([
            'data' => $order,
        ], 201);
    }
}
