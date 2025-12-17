<?php

namespace App\Http\Controllers;

use App\Models\Report;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ReportController extends Controller
{
    // === USER / MAHASISWA ===
    public function index()
    {
        // 1. CEK KEAMANAN: Apakah user belum login (Guest)?
        if (auth()->guest()) {
            // Jika belum login, tendang paksa ke halaman login
            return redirect()->route('login');
        }

        // 2. CEK ROLE: Apakah Admin?
        if (auth()->user()->role === 'admin') {
            return redirect()->route('admin.index');
        }
        
        // 3. Jika sudah login & bukan admin, baru tampilkan dashboard mahasiswa
        $reports = Report::where('user_id', auth()->id())->latest()->get();
        return view('user.home', compact('reports'));
    }

    public function create() { return view('user.create'); }

    public function store(Request $request)
    {
        $request->validate([
            'subject' => 'required',
            'location' => 'required',
            'description' => 'required',
            'image' => 'nullable|image|max:2048'
        ]);

        $path = $request->file('image') ? $request->file('image')->store('bukti', 'public') : null;

        Report::create([
            'user_id' => auth()->id(),
            'subject' => $request->subject,
            'location' => $request->location,
            'description' => $request->description,
            'image' => $path,
            'status' => 'pending'
        ]);

        return redirect()->route('home')->with('success', 'Laporan berhasil dikirim!');
    }

    // === ADMIN ===
    public function adminIndex(Request $request)
    {
        $query = Report::latest();
        
        // Filter Status
        if ($request->has('status') && $request->status != '') {
            $query->where('status', $request->status);
        }

        $reports = $query->get();
        $pending = Report::where('status', 'pending')->count();
        $process = Report::where('status', 'process')->count();
        $completed = Report::where('status', 'completed')->count();

        return view('admin.index', compact('reports', 'pending', 'process', 'completed'));
    }

    public function show(Report $report) { return view('admin.show', compact('report')); }

    public function updateStatus(Request $request, Report $report)
    {
        $report->update([
            'status' => $request->status,
            'admin_feedback' => $request->admin_feedback
        ]);
        return redirect()->route('admin.index')->with('success', 'Status diperbarui!');
    }

    // === HAPUS (Shared) ===
    public function destroy(Report $report)
    {
        // Admin boleh hapus apa saja
        if (auth()->user()->role === 'admin') {
            if ($report->image) Storage::disk('public')->delete($report->image);
            $report->delete();
            return back()->with('success', 'Laporan dihapus Admin.');
        }

        // User hanya boleh hapus punya sendiri & status pending
        if ($report->user_id !== auth()->id() || $report->status !== 'pending') {
            return back()->with('error', 'Tidak bisa dihapus.');
        }

        if ($report->image) Storage::disk('public')->delete($report->image);
        $report->delete();
        return back()->with('success', 'Laporan dibatalkan.');
    }
}