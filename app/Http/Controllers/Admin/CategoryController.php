<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Yajra\Datatables\Datatables;

class CategoryController extends Controller
{
    /**
     * Display list of categories.
     */
    public function index(Request $request)
    {
        return view('admin.category.list');
    }

    /**
     * Fetch DataTable records for categories.
     */
    public function getCategoryDatatable(Request $request)
    {
        $data = DB::table('categories')->orderBy('sort_order', 'asc')->orderBy('id', 'desc')->get();

        return Datatables::of($data)
            ->addIndexColumn()
            ->editColumn('code', function ($model) {
                return $model->code ? e($model->code) : '-';
            })
            ->editColumn('status', function ($model) {
                $checked = ($model->status == '1') ? 'checked' : '';
                return '<div class="container">
                            <div class="row text-center">
                                <div class="col-md-12 offset-md-3">
                                    <div class="form-check form-switch">
                                        <input class="form-check-input"
                                            type="checkbox"
                                            role="switch"
                                            id="flexSwitchCheckChecked_' . $model->id . '" ' . $checked . '
                                            data-href="' . route('category-status-change', ['id' => base64_encode($model->id)]) . '"
                                            onchange="changeStatusCategory(this)">
                                    </div>
                                </div>
                            </div>
                        </div>';
            })
            ->addColumn('action', function ($model) {
                $edit = '<a href="' . route('category-edit', ['id' => base64_encode($model->id)]) . '"><span class="badge rounded-pill text-bg-primary" title="Edit"><i class="fa fa-edit"></i> Edit</span></a> ';
                $delete = '<a href="' . route('category-delete', ['id' => base64_encode($model->id)]) . '" onclick="return confirm(\'Are you sure you want to delete this category?\')"><span class="badge rounded-pill text-bg-danger" title="Delete"><i class="fa fa-trash"></i> Delete</span></a>';

                return '<div class="action-btns">' . $edit . $delete . '</div>';
            })
            ->editColumn('created_at', function ($model) {
                return $model->created_at ? date('d M, Y', strtotime($model->created_at)) : '-';
            })
            ->rawColumns(['status', 'action'])
            ->make(true);
    }

    /**
     * Show form to add a new category.
     */
    public function create(Request $request)
    {
        return view('admin.category.add');
    }

    /**
     * Store a newly created category in database.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name'       => 'required|string|max:255|unique:categories,name',
            'code'       => 'nullable|string|max:50',
            'sort_order' => 'nullable|integer|min:0',
            'status'     => 'required|in:0,1',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput($request->all())
                ->with('error_msg', 'Something went wrong, please check your input.');
        }

        Category::create([
            'name'       => trim($request->name),
            'code'       => $request->code ? strtoupper(trim($request->code)) : null,
            'sort_order' => $request->filled('sort_order') ? (int) $request->sort_order : 0,
            'status'     => $request->status,
        ]);

        return redirect()->route('categories')->with('success', 'Category added successfully.');
    }

    /**
     * Show form to edit an existing category.
     */
    public function edit($id)
    {
        $id = base64_decode($id);
        $model = Category::where('id', $id)->first();

        if (!$model) {
            return redirect()->back()->with('error_msg', 'Invalid Category!');
        }

        return view('admin.category.edit', compact('model', 'id'));
    }

    /**
     * Update an existing category.
     */
    public function update(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'id'         => 'required|integer|exists:categories,id',
            'name'       => 'required|string|max:255|unique:categories,name,' . $request->id,
            'code'       => 'nullable|string|max:50',
            'sort_order' => 'nullable|integer|min:0',
            'status'     => 'required|in:0,1',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput($request->all())
                ->with('error_msg', 'Something went wrong, please check your input.');
        }

        Category::where('id', $request->id)->update([
            'name'       => trim($request->name),
            'code'       => $request->code ? strtoupper(trim($request->code)) : null,
            'sort_order' => $request->filled('sort_order') ? (int) $request->sort_order : 0,
            'status'     => $request->status,
            'updated_at' => now(),
        ]);

        return redirect()->route('categories')->with('success', 'Category updated successfully.');
    }

    /**
     * Delete a category.
     */
    public function delete($id)
    {
        $id = base64_decode($id);
        $model = Category::where('id', $id)->first();

        if (!empty($model)) {
            $model->delete();
            return redirect()->route('categories')->with('success', 'Category deleted successfully.');
        }

        return redirect()->back()->withErrors('Sorry! No category details found.');
    }

    /**
     * Toggle category status via AJAX switch.
     */
    public function statusChange(Request $request, $id)
    {
        $id = base64_decode($id);
        $input = $request->all();

        Category::where('id', $id)->update([
            'status'     => $input['status'],
            'updated_at' => now(),
        ]);

        return response()->json([
            'status' => 200,
            'msg'    => 'Category status updated successfully.',
        ]);
    }
}
