<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use App\Exports\TemplatePenerimaPulsaExport;
use Maatwebsite\Excel\Facades\Excel;

class TemplateDownloadController extends Controller
{
    /**
     * Download template Excel untuk penerima pulsa (STATIC - from Exports)
     */
    public function downloadTemplate()
    {
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
        }

        return Excel::download(
            new TemplatePenerimaPulsaExport(),
            'template_penerima_pulsa_' . date('Y-m-d') . '.xlsx'
        );
    }
}