<?php

namespace App\Http\Controllers;

use App\Models\Download;
use Illuminate\Http\Request;

class DownloadController extends Controller
{
    public function index()
    {
        $downloads = Download::all();
        return view('download.index', compact('downloads'));
    }

    public function create()
    {
        return view('download.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'tanggal' => 'required|date',
            'pemesan' => 'required',
            'uraian_detil' => 'required'
        ]);

        Download::create($request->all());

        // PERBAIKAN: ganti 'download.index' dengan 'admin.download.index'
        return redirect()->route('admin.download.index')
            ->with('success', 'Data download berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $download = Download::findOrFail($id);
        return view('download.edit', compact('download'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'tanggal' => 'required|date',
            'pemesan' => 'required',
            'uraian_detil' => 'required'
        ]);

        $download = Download::findOrFail($id);
        $download->update($request->all());

        // PERBAIKAN: ganti 'download.index' dengan 'admin.download.index'
        return redirect()->route('admin.download.index')
            ->with('success', 'Data download berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $download = Download::findOrFail($id);
        $download->delete();

        // PERBAIKAN: ganti 'download.index' dengan 'admin.download.index'
        return redirect()->route('admin.download.index')
            ->with('success', 'Data download berhasil dihapus.');
    }

    public function toggleStatus($id)
    {
        $download = Download::findOrFail($id);
        $download->status_download = !$download->status_download;
        $download->save();

        return redirect()->back()->with('success', 'Status download berhasil diperbarui.');
    }
}