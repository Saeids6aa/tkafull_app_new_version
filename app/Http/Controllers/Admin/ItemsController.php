<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Item;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\DataTables;

class ItemsController extends Controller
{
    public function index()
    {
        $categories = DB::table('categories')->select('id', 'name')->get();

        return view('dashboard.items.index', compact('categories'));
    }


    public function AjaxDT(Request $request)
    {
        if ($request->ajax()) {

            $items = DB::table('items')
                ->leftJoin('categories', 'categories.id', '=', 'items.category_id');

            // 🔍 فلترة حسب الفئة
            if (!empty($request->category_id)) {
                $items->where('items.category_id', $request->category_id);
            }

            $items = $items->select(
                'items.id',
                'items.name',
                'categories.name as category_name',
                DB::raw("DATE_FORMAT(items.created_at,'%Y-%m-%d') as date")
            )
                ->orderBy('items.id', 'desc')->where('items.isDelete', 0)
                ->get();

            return DataTables::of($items)

                ->addColumn('actions', function ($i) {
                    return '
                    <a href="/dashboard/items/edit/' . $i->id . '" class="Popup">
                        <i class="la la-edit icon-xl text-primary"></i>
                    </a>

                    <a href="/dashboard/items/delete/' . $i->id . '"
                       data-name="' . htmlspecialchars($i->name) . '"
                       class="ConfirmLink">
                        <i class="fa fa-trash text-danger"></i>
                    </a>
                ';
                })

                ->editColumn('name', function ($i) {
                    return "<span class='fw-bold'>$i->name</span>";
                })

                ->editColumn('category_name', function ($i) {
                    return $i->category_name
                        ? "<span class='badge bg-info'>$i->category_name</span>"
                        : "<span class='text-muted'>-</span>";
                })

                ->rawColumns(['actions', 'name', 'category_name'])

                ->make(true);
        }
    }

    public function create()
    {
        $categories = DB::table('categories')->select('id', 'name')->get();

        return view('dashboard.items.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate(
            [
                'name'       => 'required|string|min:3|max:255',
                'category_id' => 'required|exists:categories,id',

            ],
            [
                'name.required' => 'الاسم مطلوب',
                'name.string'   => 'الاسم يجب ان يكون نص',
                'name.min'      => 'الاسم يجب ان يكون علي الاقل 3 احرف',
                'category_id.required' => 'الفئة مطلوبة',
                'category_id.exists'   => 'الفئة المحددة غير موجودة',
            ]
        );

        DB::table('items')->insert([
            'name' => $request->name,
            'category_id' => $request->category_id,
            'created_at' => now(),
        ]);

        return response()->json([
            'status' => 1,
            'msg' => 'تمت إضافة المادة بنجاح'
        ]);
    }

    public function edit($id)
    {
        $item = DB::table('items')->where('id', $id)->first();
        $categories = DB::table('categories')->select('id', 'name')->get();

        return view('dashboard.items.edit', compact('item', 'categories'));
    }

    public function update(Request $request, $id)
    {
        $request->validate(
            [
                'name'        => 'required|string|min:3|max:255|unique:items,name,' . $id,
                'category_id' => 'required|exists:categories,id',
            ],
            [
                'name.required' => 'اسم المادة مطلوب',
                'name.string'   => 'اسم المادة يجب أن يكون نص',
                'name.min'      => 'اسم المادة يجب أن يكون على الأقل 3 أحرف',
                'name.max'      => 'اسم المادة لا يجب أن يتجاوز 255 حرف',
                'name.unique'   => 'اسم المادة موجود مسبقًا',

                'category_id.required' => 'الفئة مطلوبة',
                'category_id.exists'   => 'الفئة المحددة غير موجودة',
            ]
        );

        DB::table('items')->where('id', $id)->update([
            'name'        => $request->name,
            'category_id' => $request->category_id,
            'updated_at'  => now(),
        ]);

        return response()->json([
            'status' => 1,
            'msg'    => 'تم تعديل المادة بنجاح'
        ]);
    }


    function delete($id)
    {
        $item = Item::findOrFail($id);

        $hasTransactions = DB::table('inventory_transactions')
            ->where('item_id', $id)
            ->exists();
        if ($hasTransactions) {
            return response()->json([
                'status' => 0,
                'msg' => 'لا يمكن حذف المادة لأنها موجودة في المخزن'
            ]);
        }
        DB::table('items')->where('id', $id)->update([
            'isDelete' => 1
        ]);

        return response()->json([
            'status' => 1,
            "msg" => "تم حذف المادة\"{$item->name}\"  بنجاح"
        ]);
    }
}
