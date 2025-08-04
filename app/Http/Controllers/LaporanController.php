<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pinjaman;
use App\Models\Student;
use Barryvdh\DomPDF\Facade\Pdf;


class LaporanController extends Controller
{
    /**
     * Tampilkan halaman laporan dengan filter.
     */
    public function index(Request $request)
    {
        $siswa_id = $request->siswa_id;
        $tanggal_awal = $request->tanggal_awal;
        $tanggal_akhir = $request->tanggal_akhir;

        $query = Pinjaman::with(['siswa', 'buku'])->latest();

        if ($siswa_id) {
            $query->where('siswa_id', $siswa_id);
        }

        if ($tanggal_awal && $tanggal_akhir) {
            $query->whereBetween('tanggal_pinjam', [$tanggal_awal, $tanggal_akhir]);
        }

        $data = $query->get();
        $siswa = Student::all();

        return view('laporan.index', compact('data', 'siswa', 'siswa_id', 'tanggal_awal', 'tanggal_akhir'));
    }

    /**
     * Export PDF dari laporan peminjaman buku.
     */
    public function exportPdf(Request $request)
    {
        $siswa_id = $request->siswa_id;
        $tanggal_awal = $request->tanggal_awal;
        $tanggal_akhir = $request->tanggal_akhir;

        $query = Pinjaman::with(['siswa', 'buku'])->latest();

        if ($siswa_id) {
            $query->where('siswa_id', $siswa_id);
        }

        if ($tanggal_awal && $tanggal_akhir) {
            $query->whereBetween('tanggal_pinjam', [$tanggal_awal, $tanggal_akhir]);
        }

        $data = $query->get();

            $pdf = Pdf::loadView('laporan.pdf', [
            'judul' => 'Laporan Peminjaman Buku',
            'tanggal' => now()->format('d-m-Y'),
            'pinjaman' => $data
        ]);

        return $pdf->download('laporan-peminjaman.pdf');
    }
}
