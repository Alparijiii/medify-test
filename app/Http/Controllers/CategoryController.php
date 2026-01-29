<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;

class CategoryController extends Controller
{
    public function index(Request $request)
    {
        $query = Category::query();

        if ($request->kode !== null && $request->kode !== '') {
            $query->where('kode', 'LIKE', '%' . $request->kode . '%');
        }

        if ($request->nama !== null && $request->nama !== '') {
            $query->where('nama', 'LIKE', '%' . $request->nama . '%');
        }

        $categories = $query->orderBy('id')->get();

        return view('categories.index', [
            'categories' => $categories
        ]);
    }

    public function create()
    {
        return view('categories.form', [
            'category' => null
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
        ]);

        Category::create([
            'kode' => $this->generateSmartCode($request->nama),
            'nama' => $request->nama,
        ]);

        return redirect('/categories');
    }

    private function generateSmartCode($nama)
    {
        $hurufDepan = strtoupper(substr($nama, 0, 1));
        $digitTahun = substr(date('Y'), -1);
        
        do {
            $random = str_pad(rand(0, 99), 2, '0', STR_PAD_LEFT);
            $finalCode = $hurufDepan . $digitTahun . $random;
            $exists = Category::where('kode', $finalCode)->exists();
        } while ($exists);

        return $finalCode;
    }

    public function edit($id)
    {
        $category = Category::findOrFail($id);

        return view('categories.form', [
            'category' => $category
        ]);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
        ]);

        $category = Category::findOrFail($id);
        $category->update(['nama' => $request->nama]);

        return redirect('/categories');
    }

    public function destroy($id)
    {
        $category = Category::findOrFail($id);
        $category->masterItems()->detach();
        $category->delete();

        return redirect('/categories');
    }

    public function show($id)
    {
        $category = Category::with('masterItems')->findOrFail($id);

        return view('categories.show', [
            'category' => $category,
            'items' => $category->masterItems
        ]);
    }

    public function printPdf($id)
    {
        $category = Category::with('masterItems')->findOrFail($id);

        $printedAt = Carbon::now()->format('d-m-Y H:i:s');

        $pdf = Pdf::loadView('categories.print', [
            'category' => $category,
            'items' => $category->masterItems,
            'printedAt' => $printedAt
        ])->setPaper('A4', 'portrait');

        return $pdf->download(
            'Kategori_' . $category->kode . '.pdf'
        );
    }
}
