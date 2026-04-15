<?php

namespace App\Http\Controllers;

use App\Models\CategoryItem;
use App\Models\MasterItem;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class CategoryItemsController extends Controller
{
    public function index()
    {
        return view('category_items.index.index');
    }

    public function search(Request $request)
    {
        $kode = $request->kode;
        $nama = $request->nama;

        $data_search = CategoryItem::query();

        if (! empty($kode)) {
            $data_search = $data_search->where('kode', $kode);
        }
        if (! empty($nama)) {
            $data_search = $data_search->where('nama', 'LIKE', '%'.$nama.'%');
        }

        $data_search = $data_search->select('id', 'kode', 'nama')->orderBy('id', 'desc')->get();

        return json_encode([
            'status' => 200,
            'data' => $data_search,
        ]);
    }

    public function formView($method, $id = 0)
    {
        if ($method == 'new') {
            $category = [];
            $selectedItems = [];
        } else {
            $category = CategoryItem::with('masterItems')->find($id);
            $selectedItems = $category->masterItems->pluck('id')->toArray();
        }

        $masterItems = MasterItem::orderBy('nama')->get();

        $data['category'] = $category;
        $data['method'] = $method;
        $data['masterItems'] = $masterItems;
        $data['selectedItems'] = $selectedItems;

        return view('category_items.form.index', $data);
    }

    public function formSubmit(Request $request, $method, $id = 0)
    {
        if ($method == 'new') {
            $category = new CategoryItem;
            $kode = CategoryItem::count('id');
            $kode = $kode + 1;
            $kode = str_pad($kode, 5, '0', STR_PAD_LEFT);
            sleep(3);
        } else {
            $category = CategoryItem::find($id);
            $kode = $category->kode;
        }

        $category->kode = $kode;
        $category->nama = $request->nama;
        $category->save();

        if ($request->has('master_items')) {
            $category->masterItems()->sync($request->master_items);
        } else {
            $category->masterItems()->sync([]);
        }

        return redirect('category-items');
    }

    public function delete($id)
    {
        $category = CategoryItem::find($id);
        $category->masterItems()->detach();
        $category->delete();

        return redirect('category-items');
    }

    public function singleView($id)
    {
        $category = CategoryItem::with('masterItems')->find($id);

        return view('category_items.single.index', compact('category'));
    }

    public function exportPdf($id)
    {
        $category = CategoryItem::with('masterItems')->find($id);

        $pdf = Pdf::loadView('category_items.single.pdf', compact('category'));

        return $pdf->stream('category-item-'.$category->kode.'.pdf');
    }

    public function downloadPdf($id)
    {
        $category = CategoryItem::with('masterItems')->find($id);

        $pdf = Pdf::loadView('category_items.single.pdf', compact('category'));

        return $pdf->download('category-item-'.$category->kode.'.pdf');
    }
}
