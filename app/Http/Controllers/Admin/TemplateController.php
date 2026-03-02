<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Template;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class TemplateController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $templates = Template::all();
        return view('admin.templates.index', compact('templates'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.templates.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_template' => 'required|string|max:255',
            'file_excel' => 'required|mimes:xlsx,xls,csv|max:2048',
            'deskripsi' => 'nullable|string'
        ]);

        $data = $request->only(['nama_template', 'deskripsi']);
        
        if ($request->hasFile('file_excel')) {
            $file = $request->file('file_excel');
            $fileName = time() . '_' . $file->getClientOriginalName();
            $filePath = $file->storeAs('templates', $fileName, 'public');
            $data['file_excel'] = $filePath;
        }

        Template::create($data);

        return redirect()->route('admin.templates.index')
            ->with('success', 'Template berhasil ditambahkan.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Template $template)
    {
        return view('admin.templates.edit', compact('template'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Template $template)
    {
        $request->validate([
            'nama_template' => 'required|string|max:255',
            'file_excel' => 'nullable|mimes:xlsx,xls,csv|max:2048',
            'deskripsi' => 'nullable|string'
        ]);

        $data = $request->only(['nama_template', 'deskripsi']);
        
        if ($request->hasFile('file_excel')) {
            // Hapus file lama
            if ($template->file_excel && Storage::disk('public')->exists($template->file_excel)) {
                Storage::disk('public')->delete($template->file_excel);
            }
            
            $file = $request->file('file_excel');
            $fileName = time() . '_' . $file->getClientOriginalName();
            $filePath = $file->storeAs('templates', $fileName, 'public');
            $data['file_excel'] = $filePath;
        }

        $template->update($data);

        return redirect()->route('admin.templates.index')
            ->with('success', 'Template berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Template $template)
    {
        // Hapus file
        if ($template->file_excel && Storage::disk('public')->exists($template->file_excel)) {
            Storage::disk('public')->delete($template->file_excel);
        }
        
        $template->delete();

        return redirect()->route('admin.templates.index')
            ->with('success', 'Template berhasil dihapus.');
    }

    /**
     * Download template file
     */
    public function download(Template $template)
{
    if (!$template->file_excel) {
        return redirect()->back()->with('error', 'File tidak ditemukan.');
    }

    $filePath = storage_path('app/public/' . $template->file_excel);
    
    if (!file_exists($filePath)) {
        return redirect()->back()->with('error', 'File fisik tidak ditemukan di storage.');
    }

    return response()->download($filePath, basename($template->file_excel));
}

/**
 * Get the latest template for users
 */
public function getLatestTemplate()
{
    $template = Template::latest()->first();
    return response()->json([
        'exists' => $template ? true : false,
        'template' => $template
    ]);
}

/**
 * Download template for users (public access with auth)
 */
public function userDownload(Template $template)
{
    if (!$template->file_excel) {
        return redirect()->back()->with('error', 'File template tidak ditemukan.');
    }

    $filePath = storage_path('app/public/' . $template->file_excel);
    
    if (!file_exists($filePath)) {
        return redirect()->back()->with('error', 'File fisik tidak ditemukan di storage.');
    }

    return response()->download($filePath, $template->nama_template . '.xlsx');
}

}