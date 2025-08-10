<?php

namespace App\Http\Controllers;

use App\Models\MenuItem;
use Illuminate\Http\Request;

class MenuItemController extends Controller
{
    public function displayMenu(Request $request)
    {
        $category = $request->query('category');

        if ($category) {
            $menuItems = MenuItem::where('category', $category)->get();
        } else {
            $menuItems = MenuItem::all();
        }

        return response()->json([
            'success' => true,
            'data' => $menuItems
        ]);
    }

    public function createMenu(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'category' => 'required|string|max:255',
        ], [
            'name.required' => 'Name is required',
            'price.required' => 'Price is required',
            'category.required' => 'Category is required',
        ]);

        $menuItem = MenuItem::create($validated);

        return response()->json([
            'success' => true,
            'data' => $menuItem,
            'message' => 'Menu Item added successfully'
        ], 201);
    } 

    public function updateMenu(Request $request, $id)
    {
        try {
            $menuItem = MenuItem::findOrFail($id);

            $validated = $request->validate([
                'name' => 'string|max:255',
                'price' => 'numeric|min:0',
                'category' => 'string|max:255',
            ]);

            $menuItem->update($validated);

            return response()->json([
                'success' => true,
                'data' => $menuItem,
                'message' => 'Menu Item updated successfully'
            ]);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Menu item not found'
            ], 404);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error occured',
            ]);
        }
    }

    public function removeMenu(Request $request, $id)
    {
        $menuItem = MenuItem::findOrFail($id);
        $menuItem->delete();

        return response()->json([
            'success' => true,
            'message' => 'Menu item deleted successfully'
        ]);
    }
}