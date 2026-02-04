<?php

namespace App\Http\Controllers;

use App\Models\Report;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ReportController extends Controller
{
    // === BAGIAN USER (MAHASISWA) ===
    public function index()
    {
        if (auth()->guest()) return redirect('/login');
        if (auth()->user()->role === 'admin') return redirect()->route('admin.index');
        if (auth()->user()->role === 'teknisi') return redirect()->route('teknisi.index');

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

    // === BAGIAN ADMIN ===
    public function adminIndex(Request $request)
    {
        $query = Report::latest();
        if ($request->has('status') && $request->status != '') {
            $query->where('status', $request->status);
        }
        $reports = $query->get();
        
        $pending = Report::where('status', 'pending')->count();
        $process = Report::where('status', 'process')->count();
        $completed = Report::where('status', 'completed')->count();

        return view('admin.index', compact('reports', 'pending', 'process', 'completed'));
    }

    public function show(Report $report)
    {
        // Ambil teknisi & cek kesibukan
        $technicians = User::where('role', 'teknisi')->get()->map(function($tech) {
            $isBusy = Report::where('technician_id', $tech->id)
                            ->where('status', 'process')
                            ->exists();
            $tech->is_busy = $isBusy;
            return $tech;
        });

        return view('admin.show', compact('report', 'technicians'));
    }

    public function updateStatus(Request $request, Report $report)
    {
        $data = [
            'status' => $request->status,
            'admin_feedback' => $request->admin_feedback
        ];

        // Jika Admin menugaskan teknisi
        if ($request->has('technician_id') && $request->technician_id != '') {
            $data['technician_id'] = $request->technician_id;
            if($request->status == 'pending') {
                $data['status'] = 'process'; // Otomatis process
            }
        }

        $report->update($data);
        return redirect()->back()->with('success', 'Status laporan diperbarui!');
    }

    // === FITUR CETAK (HANYA PRINT/PDF) ===
    public function print(Request $request)
    {
        $query = Report::latest();
        if ($request->status) {
            $query->where('status', $request->status);
        }
        $reports = $query->get();
        return view('admin.print', compact('reports'));
    }

    // === BAGIAN TEKNISI ===
    public function technicianIndex()
    {
        $reports = Report::where('technician_id', auth()->id())
                         ->where('status', '!=', 'completed')
                         ->latest()->get();
                         
        $history = Report::where('technician_id', auth()->id())
                         ->where('status', 'completed')
                         ->latest()->get();

        return view('teknisi.index', compact('reports', 'history'));
    }

    public function completeJob(Report $report)
    {
        if ($report->technician_id !== auth()->id()) abort(403);
        $report->update(['status' => 'completed']);
        return back()->with('success', 'Pekerjaan selesai!');
    }

    // === HAPUS ===
    public function destroy(Report $report)
    {
        if (auth()->user()->role === 'admin') {
            if ($report->image) Storage::disk('public')->delete($report->image);
            $report->delete();
            return back()->with('success', 'Laporan dihapus Admin.');
        }

        if ($report->user_id !== auth()->id() || $report->status !== 'pending') {
            return back()->with('error', 'Tidak bisa dihapus.');
        }

        if ($report->image) Storage::disk('public')->delete($report->image);
        $report->delete();
        return back()->with('success', 'Laporan dibatalkan.');
    }
}