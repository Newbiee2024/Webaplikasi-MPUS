<?php

namespace App\Http\Controllers;

use App\Models\Template;
use Illuminate\Support\Facades\Auth;

class UserTemplateController extends Controller
{
    /**
     * Display list of templates for users
     */
    public function index()
    {
        $templates = Template::latest()->get();
        return view('user.templates.index', compact('templates'));
    }

    /**
     * Download template for user
     */
    public function download($id)
    {
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
        }

        $template = Template::findOrFail($id);
        
        if (!$template->file_excel) {
            return redirect()->back()->with('error', 'File template tidak ditemukan.');
        }

        $filePath = storage_path('app/public/' . $template->file_excel);
        
        if (!file_exists($filePath)) {
            return redirect()->back()->with('error', 'File fisik tidak ditemukan di storage.');
        }


        return response()->download($filePath, $template->nama_template . '.xlsx');
    }

    /**
     * Get latest template info (for AJAX)
     */
    public function getLatest()
    {
        $template = Template::latest()->first();
        
        return response()->json([
            'success' => true,
            'exists' => $template ? true : false,
            'template' => $template ? [
                'id' => $template->id,
                'nama_template' => $template->nama_template,
                'deskripsi' => $template->deskripsi,
                'created_at' => $template->created_at->format('d/m/Y H:i'),
                'file_exists' => $template->file_excel ? true : false,
                'download_url' => $template->file_excel ? route('user.templates.download', $template->id) : null
            ] : null
        ]);
    }
}