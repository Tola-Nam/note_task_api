<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Category;
use Illuminate\Support\Facades\Auth;

class CategoryController extends Controller
{
    // 🔒 Require authentication for all actions
    public function __construct()
    {
        $this->middleware('jwt.auth');// or 'auth:api' if you use Passport/JWT
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Only show categories belonging to the logged-in user
        $user = Auth::user();
        $categories = Category::active()->where('user_id', $user->user_id)->get();

        return response()->json($categories);
    }

    public function allCategories(Request $request)
    {
        // 1️⃣ Optional query parameter: ?is_deleted=0 or ?is_deleted=1
        $isDeleted = $request->query('is_deleted'); // Can be null

        // 2️⃣ Build query for all categories
        $query = Category::query(); // no user_id filter

        // 3️⃣ Apply is_deleted filter if provided
        if (!is_null($isDeleted)) {
            $query->where('is_deleted', (int)$isDeleted);
        }

        // 4️⃣ Execute query
        $categories = $query->get();

        // 5️⃣ Return structured response
        return response()->json([
            'total' => $categories->count(),
            'categories' => $categories
        ]);
    }



    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'category_name' => 'required|string|max:255',
        ]);

        $user = Auth::user();

        $category = Category::create([
            'category_name' => $request->category_name,
            'user_id' => $user->user_id,
        ]);

        return response()->json($category, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $user = Auth::user();
        $category = Category::active()
            ->where('user_id', $user->user_id)
            ->find($id);

        if (!$category) {
            return response()->json(['message' => 'Category not found'], 404);
        }

        return response()->json($category);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $category_id)
    {
        $user = Auth::user();
        $category = Category::active()
            ->where('user_id', $user->user_id)
            ->find($category_id);

        if (!$category) {
            return response()->json(['message' => 'Category not found'], 404);
        }

        $request->validate([
            'category_name' => 'sometimes|string|max:255',
        ]);

        $category->update($request->only(['category_name']));

        return response()->json($category);
    }

    /**
     * Soft delete the category (mark as deleted).
     */
    public function destroy(string $category_id)
    {
        $user = Auth::user();
        $category = Category::active()
            ->where('user_id', $user->user_id)
            ->find($category_id);

        if (!$category) {
            return response()->json(['message' => 'Category not found'], 404);
        }

        $category->update(['is_deleted' => true]);

        return response()->json(['message' => 'Category deleted successfully']);
    }
}
