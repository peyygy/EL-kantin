<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Menu;
use App\Models\Category;
use Illuminate\Validation\Rule;

class AdminMenuController extends Controller
{
    /**
     * Ensure menu belongs to authenticated admin canteen.
     */
    protected function authorizeMenu(Menu $menu): void
    {
        if ($menu->canteen_id !== Auth::user()->canteen_id) {
            abort(403);
        }
    }

    /**
     * Display a listing of menus
     */
    public function index()
    {
        $menus = Menu::where('canteen_id', Auth::user()->canteen_id)
            ->with('category')
            ->paginate(10);

        return view('admin.menus.index', ['menus' => $menus]);
    }

    /**
     * Show the form for creating a new menu
     */
    public function create()
    {
        $categories = Category::where('canteen_id', Auth::user()->canteen_id)
            ->where('status', 'active')
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        return view('admin.menus.create', ['categories' => $categories]);
    }

    /**
     * Store a newly created menu
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'stock_available' => 'required|integer|min:0',
            'category_id' => [
                'required',
                'integer',
                Rule::exists('categories', 'id')->where(function ($query) {
                    $query->where('canteen_id', Auth::user()->canteen_id)
                        ->where('status', 'active');
                }),
            ],
        ]);

        Menu::create([
            'canteen_id' => Auth::user()->canteen_id,
            'category_id' => $validated['category_id'],
            'name' => $validated['name'],
            'description' => $validated['description'] ?? null,
            'price' => $validated['price'],
            'stock_available' => $validated['stock_available'],
            'status' => 'active',
        ]);

        return redirect()->route('admin.menus.index')->with('success', 'Menu berhasil ditambahkan.');
    }

    /**
     * Display the specified menu
     */
    public function show(Menu $menu)
    {
        $this->authorizeMenu($menu);

        return view('admin.menus.show', ['menu' => $menu]);
    }

    /**
     * Show the form for editing the specified menu
     */
    public function edit(Menu $menu)
    {
        $this->authorizeMenu($menu);

        $categories = Category::where('canteen_id', Auth::user()->canteen_id)
            ->where('status', 'active')
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        return view('admin.menus.edit', [
            'menu' => $menu,
            'categories' => $categories,
        ]);
    }

    /**
     * Update the specified menu
     */
    public function update(Request $request, Menu $menu)
    {
        $this->authorizeMenu($menu);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'stock_available' => 'required|integer|min:0',
            'category_id' => [
                'required',
                'integer',
                Rule::exists('categories', 'id')->where(function ($query) {
                    $query->where('canteen_id', Auth::user()->canteen_id)
                        ->where('status', 'active');
                }),
            ],
        ]);

        $menu->update($validated);
        return redirect()->route('admin.menus.index')->with('success', 'Menu berhasil diperbarui.');
    }

    /**
     * Remove the specified menu
     */
    public function destroy(Menu $menu)
    {
        $this->authorizeMenu($menu);

        $menu->delete();
        return redirect()->route('admin.menus.index')->with('success', 'Menu berhasil dihapus.');
    }
}
