<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\MenuItem;
use App\Models\MenuOrder;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function displayOrder(Request $request) 
    {
        $orders = Order::with('menus')->get();

        return response()->json([
            'success' => true,
            'orders' => $orders
        ]);
    }

    public function createOrder(Request $request)
    {
         $validated = $request->validate([
        'items' => 'required|array|min:1',
        'items.*.id' => 'required|exists:menu_items,id',
        'items.*.quantity' => 'required|integer|min:1',
        ]);

        $menuItems = MenuItem::whereIn('id', array_column($validated['items'], 'id'))->get();

        $totalPrice = 0;

        foreach ($validated['items'] as $item) {
            $menuItem = $menuItems->firstWhere('id', $item['id']);
            $totalPrice += $menuItem->price * $item['quantity'];
        }

        $order = Order::create([
            'total_price' => $totalPrice,
            'date' => now()->toDateString(),
            'status' => 'pending',
        ]);

        foreach ($validated['items'] as $item) {
            $menuItem = $menuItems->firstWhere('id', $item['id']);
            $order->menus()->attach($menuItem->id, [
                'quantity' => $item['quantity'],
                'price' => $menuItem->price,
            ]);
        }

        $order->load('menus');

        $formattedOrder = [
            'id' => $order->id,
            'total_price' => $order->total_price,
            'date' => $order->date,
            'menus' => $order->menus->map(function ($menu) {
                return [
                    'id' => $menu->id,
                    'name' => $menu->name,
                    'price' => $menu->price,
                    'category' => $menu->category,
                    'quantity' => $menu->pivot->quantity,
                ];
            }),
        ];

        return response()->json([
            'message' => 'Order created successfully',
            'order' => $formattedOrder,
        ]);
    }

    public function updateOrder(Request $request, $id)
    {
        try {
            $validated = $request->validate([
                    'status' => 'nullable|string|in:pending,paid,cancelled',
                    'items' => 'nullable|array',
                    'items.*.id' => 'required_with:items|exists:menu_items,id',
                    'items.*.quantity' => 'required_with:items|min:1',
            ]);

            $order = Order::findOrFail($id);

            if ($request->has('items')) {
                $totalPrice = 0;

                foreach ($validated['items'] as $item) {
                    $menuItem = MenuItem::findOrFail($item['id']);
                    $totalPrice += $menuItem->price * $item['quantity'];

                    MenuOrder::updateOrCreate(
                        [
                            'order_id' => $order->id,
                            'menu_id' => $menuItem->id
                        ],
                        [
                            'quantity' => $item['quantity'],
                            'price' => $menuItem->price
                        ]
                    );
                }

                $currentItemIds = array_column($validated['items'], 'id');
                MenuOrder::where('order_id', $order->id)
                    ->whereNotIn('menu_id', $currentItemIds)
                    ->delete();

                $order->total_price = $totalPrice;
            }

            if ($request->has('status')) {
                $order->status = $validated['status'];
            }

            $order->save();

            $order->load('menus');

            $formattedOrder = [
                'id' => $order->id,
                'status' => $order->status,
                'total_price' => $order->total_price,
                'date' => $order->date,
                'menus' => $order->menus->map(function ($menu) {
                    return [
                        'id' => $menu->id,
                        'name' => $menu->name,
                        'price' => $menu->price,
                        'category' => $menu->category,
                        'quantity' => $menu->pivot->quantity,
                    ];
                }),
            ];

        return response()->json([
            'success' => true,
            'message' => 'Order updated successfully',
            'order' => $formattedOrder,
        ]);

        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Order not found'
            ], 404);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error occured',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
