<?php

namespace App\Http\Controllers;

use App\Models\MasterItem;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MasterItemsController extends Controller
{
    public function index()
    {
        return view('master_items.index.index');
    }

    public function search(Request $request)
    {
        $data_search = MasterItem::query();

        if ($request->kode !== null && $request->kode !== '') {
            $data_search->where('kode', $request->kode);
        }

        if ($request->nama !== null && $request->nama !== '') {
            $data_search->where('nama', 'LIKE', '%' . $request->nama . '%');
        }

        if ($request->hargamin !== null && $request->hargamin !== '') {
            $data_search->where('harga_beli', '>=', $request->hargamin);
        }

        if ($request->hargamax !== null && $request->hargamax !== '') {
            $data_search->where('harga_beli', '<=', $request->hargamax);
        }

        if (
            $request->hargamin !== null && $request->hargamax !== null &&
            $request->hargamin !== '' && $request->hargamax !== '' &&
            $request->hargamin > $request->hargamax
        ) {
            $data_search->whereBetween('harga_beli', [
                $request->hargamax,
                $request->hargamin
            ]);
        }

        $data = $data_search
            ->with('categories')
            ->select(
                'id',
                'kode',
                'nama',
                'jenis',
                'harga_beli',
                'laba',
                'supplier',
                'gambar'
            )
            ->orderBy('id')
            ->get();

        return response()->json([
            'status' => 200,
            'data' => $data
        ]);
    }

    public function formView($method, $id = 0)
    {
        if ($method === 'new') {
            $item = null;
            $selectedCategories = [];
        } else {
            $item = MasterItem::with('categories')->findOrFail($id);
            $selectedCategories = $item->categories->pluck('id')->toArray();
        }

        $categories = Category::orderBy('nama')->get();

        return view('master_items.form.index', [
            'item' => $item,
            'method' => $method,
            'categories' => $categories,
            'selectedCategories' => $selectedCategories
        ]);
    }

    public function singleView($kode)
    {
        $data = MasterItem::with('categories')
            ->where('kode', $kode)
            ->firstOrFail();

        return view('master_items.single.index', [
            'data' => $data
        ]);
    }

    public function formSubmit(Request $request, $method, $id = 0)
    {
        if ($method === 'new') {
            $data_item = new MasterItem();
            $kode = str_pad(MasterItem::count() + 1, 5, '0', STR_PAD_LEFT);
        } else {
            $data_item = MasterItem::findOrFail($id);
            $kode = $data_item->kode;
        }

        if ($request->hasFile('gambar')) {

            if ($method !== 'new' && $data_item->gambar) {
                Storage::disk('public')->delete($data_item->gambar);
            }

            $file = $request->file('gambar');
            $filename = time() . '_' . $file->getClientOriginalName();
            $path = $file->storeAs('master-items', $filename, 'public');

            $data_item->gambar = $path;
        }

        $data_item->nama = $request->nama;
        $data_item->harga_beli = $request->harga_beli;
        $data_item->laba = $request->laba;
        $data_item->kode = $kode;
        $data_item->supplier = $request->supplier;
        $data_item->jenis = $request->jenis;
        $data_item->save();

        // SYNC KATEGORI (MANY TO MANY)
        if ($request->has('categories')) {
            $data_item->categories()->sync($request->categories);
        } else {
            $data_item->categories()->sync([]);
        }

        return redirect('/master-items');
    }

    public function delete($id)
    {
        $item = MasterItem::findOrFail($id);

        if ($item->gambar) {
            Storage::disk('public')->delete($item->gambar);
        }

        $item->categories()->detach();
        $item->delete();

        return redirect('/master-items');
    }

    public function updateRandomData()
    {
        $data = MasterItem::get();

        foreach ($data as $item) {
            $item->kode = str_pad($item->id, 5, '0', STR_PAD_LEFT);
            $item->harga_beli = rand(100, 1000000);
            $item->laba = rand(10, 99);
            $item->supplier = $this->getRandomSupplier();
            $item->jenis = $this->getRandomJenis();
            $item->save();
        }
    }

    private function getRandomSupplier()
    {
        return ['Tokopaedi', 'Bukulapuk', 'TokoBagas', 'E Commurz', 'Blublu'][rand(0, 4)];
    }

    private function getRandomJenis()
    {
        return ['Obat', 'Alkes', 'Matkes', 'Umum', 'ATK'][rand(0, 4)];
    }

    public function exportExcel()
    {
        $items = MasterItem::with('categories')->orderBy('id')->get();

        $filename = 'master-items-' . date('Ymd-His') . '.csv';

        $headers = [
            "Content-Type" => "text/csv",
            "Content-Disposition" => "attachment; filename=\"$filename\"",
        ];

        $callback = function () use ($items) {
            $file = fopen('php://output', 'w');

            fputcsv($file, [
                'No',
                'Nama Kategori',
                'Nama Item',
                'Nama Supplier',
                'Harga',
                'Laba',
                'Harga Jual'
            ]);

            $no = 1;
            foreach ($items as $item) {
                $kategori = $item->categories->pluck('nama')->implode(', ');
                $hargaJual = $item->harga_beli + ($item->harga_beli * $item->laba / 100);

                fputcsv($file, [
                    $no++,
                    $kategori,
                    $item->nama,
                    $item->supplier,
                    $item->harga_beli,
                    $item->laba,
                    $hargaJual
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
