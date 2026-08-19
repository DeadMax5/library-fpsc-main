<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use App\Models\AuditLog;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AdminCategoryController extends Controller
{
    public function index()
    {
        $allCategories = Category::withCount('books')
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();
        $categoriesByParent = $allCategories->groupBy(fn ($category) => $category->parent_id ?? 'root');
        foreach ($allCategories as $category) {
            $category->setRelation('children', $categoriesByParent->get($category->id, collect()));
        }
        $categories = $categoriesByParent->get('root', collect());
        return view('admin.categories.index', compact('categories'));
    }

    public function create()
    {
        $parentCategories = Category::orderBy('name')->get();
        return view('admin.categories.create', compact('parentCategories'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'parent_id' => 'nullable|integer|exists:categories,id',
            'is_active' => 'nullable|boolean',
        ]);
        $data['is_active'] = $request->boolean('is_active', true);
        $data['sort_order'] = (int) Category::where('parent_id', $data['parent_id'] ?? null)->max('sort_order') + 1;
        $category = Category::create($data);

        AuditLog::create([
            'user_id' => Auth::id(),
            'user_name' => Auth::user()->full_name ?? Auth::user()->username,
            'action' => 'CREATE_CATEGORY',
            'metadata_json' => [
                'name' => $category->name,
                'id' => $category->id,
                'new' => $category->toArray()
            ]
        ]);
        return redirect()->route('admin.categories.index')->with('success', __('messages.category_created_success'));
    }

    public function edit(Category $category)
    {
        $excludedIds = $this->descendantIds($category);
        $excludedIds[] = $category->id;
        $parentCategories = Category::whereNotIn('id', $excludedIds)->orderBy('name')->get();
        return view('admin.categories.edit', compact('category', 'parentCategories'));
    }

    public function update(Request $request, Category $category)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'parent_id' => 'nullable|integer|exists:categories,id',
            'is_active' => 'nullable|boolean',
        ]);
        $parentId = $data['parent_id'] ?? null;
        if ($parentId && in_array((int) $parentId, $this->descendantIds($category), true)) {
            return back()->withErrors(['parent_id' => 'لا يمكن نقل التصنيف تحت أحد أبنائه.'])->withInput();
        }
        $data['is_active'] = $request->boolean('is_active', true);
        $oldData = $category->toArray();
        if ((int) $category->parent_id !== (int) $parentId) {
            $data['sort_order'] = (int) Category::where('parent_id', $parentId)->max('sort_order') + 1;
        }
        $category->update($data);

        // Calculate Changes
        $changes = $category->getChanges();
        $oldValues = [];
        $newValues = [];

        foreach ($changes as $key => $value) {
            $oldValues[$key] = $oldData[$key] ?? null;
            $newValues[$key] = $value;
        }

        AuditLog::create([
            'user_id' => Auth::id(),
            'user_name' => Auth::user()->full_name ?? Auth::user()->username,
            'action' => 'UPDATE_CATEGORY',
            'metadata_json' => [
                'name' => $category->name,
                'id' => $category->id,
                'old' => $oldValues,
                'new' => $newValues
            ]
        ]);
        return redirect()->route('admin.categories.index')->with('success', __('messages.category_updated_success'));
    }

    public function destroy(Category $category)
    {
        if ($category->books()->count() > 0) {
            return back()->with('error', __('messages.cannot_delete_category'));
        }
        // Log before delete
        AuditLog::create([
            'user_id' => Auth::id(),
            'user_name' => Auth::user()->full_name ?? Auth::user()->username,
            'action' => 'DELETE_CATEGORY',
            'metadata_json' => [
                'name' => $category->name,
                'id' => $category->id,
                'old' => $category->toArray()
            ]
        ]);

        $category->delete();
        return redirect()->route('admin.categories.index')->with('success', __('messages.category_deleted_success'));
    }

    public function reorder(Request $request)
    {
        $data = $request->validate([
            'items' => 'required|array',
            'items.*.id' => 'required|integer|distinct|exists:categories,id',
            'items.*.parent_id' => 'nullable|integer|exists:categories,id',
            'items.*.position' => 'required|integer|min:0',
        ]);

        $items = collect($data['items'])->keyBy('id');
        if ($items->count() !== Category::count()) {
            return response()->json(['message' => 'يجب إرسال جميع التصنيفات.'], 422);
        }

        foreach ($items as $id => $item) {
            $visited = [];
            $parentId = $item['parent_id'] ?? null;
            while ($parentId !== null) {
                if ((int) $parentId === (int) $id || isset($visited[$parentId]) || !$items->has($parentId)) {
                    return response()->json(['message' => 'ترتيب التصنيفات غير صالح.'], 422);
                }
                $visited[$parentId] = true;
                $parentId = $items->get($parentId)['parent_id'] ?? null;
            }
        }

        DB::transaction(function () use ($items) {
            foreach ($items as $id => $item) {
                Category::whereKey($id)->update([
                    'parent_id' => $item['parent_id'] ?? null,
                    'sort_order' => $item['position'],
                ]);
            }
        });

        return response()->json(['message' => 'تم حفظ ترتيب التصنيفات.']);
    }

    private function descendantIds(Category $category): array
    {
        $ids = [];
        $children = $category->children()->get(['id']);
        foreach ($children as $child) {
            $ids[] = $child->id;
            $ids = array_merge($ids, $this->descendantIds($child));
        }
        return $ids;
    }
}
