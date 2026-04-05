<?php

namespace App\Http\Controllers\Api;

use App\Models\User;
use App\Models\Menu;
use App\Models\Category;
use App\Models\Canteen;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class MenuController extends BaseController
{
    /**
     * Get all menus (Siswa & Admin)
     */
    public function index(Request $request): JsonResponse
    {
        $canteenId = $request->query('canteen_id');
        $categoryId = $request->query('category_id');
        $search = $request->query('search');

        $query = Menu::where('status', 'active');

        if ($canteenId) {
            $query->where('canteen_id', $canteenId);
        }

        if ($categoryId) {
            $query->where('category_id', $categoryId);
        }

        if ($search) {
            $query->where('name', 'like', "%{$search}%")
                ->orWhere('description', 'like', "%{$search}%");
        }

        $menus = $query->with(['canteen', 'category'])
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return $this->sendResponse($menus, 'Menus retrieved successfully');
    }

    /**
     * Get menu by ID (Siswa & Admin)
     */
    public function show($id): JsonResponse
    {
        $menu = Menu::with(['canteen', 'category'])->find($id);

        if (!$menu) {
            return $this->sendError('Menu not found', [], 404);
        }

        return $this->sendResponse($menu, 'Menu detail retrieved');
    }

    /**
     * Create menu (Admin Kantin only)
     */
    public function store(Request $request): JsonResponse
    {
        $user = Auth::guard('api')->user();
        /** @var User|null $user */

        if (!$user) {
            return $this->sendError('Unauthorized', [], 401);
        }

        if (!$user->isAdminKantin() && !$user->isSuperAdmin()) {
            return $this->sendError('Unauthorized', [], 403);
        }

        $validator = Validator::make($request->all(), [
            'canteen_id' => 'required|integer|exists:canteens,id',
            'category_id' => 'required|integer|exists:categories,id',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'image' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'stock_available' => 'required|integer|min:0',
            'stock_warning_level' => 'nullable|integer|min:0',
            'preparation_time' => 'nullable|integer|min:1',
        ]);

        if ($validator->fails()) {
            return $this->sendError('Validation error', $validator->errors(), 422);
        }

        // Check if user can manage this canteen
        if ($user->isAdminKantin() && $user->canteen_id !== (int) $request->canteen_id) {
            return $this->sendError('Unauthorized - You can only manage your canteen', [], 403);
        }

        try {
            $menu = Menu::create($request->all());

            return $this->sendResponse($menu->load(['canteen', 'category']), 'Menu created successfully', 201);
        } catch (\Exception $e) {
            return $this->sendError('Failed to create menu', [$e->getMessage()], 500);
        }
    }

    /**
     * Update menu (Admin Kantin only)
     */
    public function update(Request $request, $id): JsonResponse
    {
        $user = Auth::guard('api')->user();
        /** @var User|null $user */
        $menu = Menu::find($id);

        if (!$user) {
            return $this->sendError('Unauthorized', [], 401);
        }

        if (!$menu) {
            return $this->sendError('Menu not found', [], 404);
        }

        if (!$user->isAdminKantin() && !$user->isSuperAdmin()) {
            return $this->sendError('Unauthorized', [], 403);
        }

        if ($user->isAdminKantin() && $user->canteen_id !== $menu->canteen_id) {
            return $this->sendError('Unauthorized - You can only manage your canteen', [], 403);
        }

        $validator = Validator::make($request->all(), [
            'name' => 'sometimes|string|max:255',
            'description' => 'nullable|string',
            'image' => 'nullable|string',
            'price' => 'sometimes|numeric|min:0',
            'stock_available' => 'sometimes|integer|min:0',
            'status' => 'sometimes|in:active,inactive,out_of_stock',
            'preparation_time' => 'nullable|integer|min:1',
        ]);

        if ($validator->fails()) {
            return $this->sendError('Validation error', $validator->errors(), 422);
        }

        try {
            $menu->update($request->all());

            return $this->sendResponse($menu->load(['canteen', 'category']), 'Menu updated successfully');
        } catch (\Exception $e) {
            return $this->sendError('Failed to update menu', [$e->getMessage()], 500);
        }
    }

    /**
     * Delete menu (Admin Kantin only)
     */
    public function destroy($id): JsonResponse
    {
        $user = Auth::guard('api')->user();
        /** @var User|null $user */
        $menu = Menu::find($id);

        if (!$user) {
            return $this->sendError('Unauthorized', [], 401);
        }

        if (!$menu) {
            return $this->sendError('Menu not found', [], 404);
        }

        if (!$user->isAdminKantin() && !$user->isSuperAdmin()) {
            return $this->sendError('Unauthorized', [], 403);
        }

        if ($user->isAdminKantin() && $user->canteen_id !== $menu->canteen_id) {
            return $this->sendError('Unauthorized - You can only manage your canteen', [], 403);
        }

        try {
            $menu->delete();

            return $this->sendResponse(null, 'Menu deleted successfully');
        } catch (\Exception $e) {
            return $this->sendError('Failed to delete menu', [$e->getMessage()], 500);
        }
    }

    /**
     * Get categories for canteen
     */
    public function getCategories(Request $request): JsonResponse
    {
        $canteenId = $request->query('canteen_id');

        $query = Category::where('status', 'active');

        if ($canteenId) {
            $query->where('canteen_id', $canteenId);
        }

        $categories = $query->orderBy('sort_order')->get();

        return $this->sendResponse($categories, 'Categories retrieved');
    }
}
