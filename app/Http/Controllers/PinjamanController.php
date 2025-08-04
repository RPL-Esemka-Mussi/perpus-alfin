<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Pinjaman;
use App\Models\Student;
use App\Models\Book;

class PinjamanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data_pinjaman = Pinjaman::with(['siswa', 'buku'])->latest()->get();
        return view('pinjaman.index', compact('data_pinjaman'));
    }


    /**
     * Show the form for creating a new resource.
     */
    public function create()
{
    $siswa = Student::all();
    $buku = Book::all();

    return view('pinjaman.create', compact('siswa', 'buku',));
}

public function store(Request $request)
{
    $request->validate([
        'siswa_id' => 'required|exists:students,id',
        'buku_id' => 'required|exists:books,id',
        'tanggal_pinjam' => 'required|date',
    ]);

    $buku = Book::findOrFail($request->buku_id);

    if ($buku->stock <= 0) {
        return back()->with('error', 'Stok buku tidak tersedia.');
    }

    $buku->decrement('stock');

    Pinjaman::create([
        'siswa_id' => $request->siswa_id,
        'buku_id' => $request->buku_id,
        'tanggal_pinjam' => $request->tanggal_pinjam,
        'status' => 'dipinjam',
    ]);

    return redirect()->route('pinjaman.index')->with('success', 'Data peminjaman berhasil disimpan.');
}
public function formPengembalian($id)
{
    $pinjaman = Pinjaman::with(['buku', 'siswa'])->findOrFail($id);
    return view('pinjaman.kembalikan', compact('pinjaman'));
}

public function prosesPengembalian(Request $request, $id)
{
    $pinjaman = Pinjaman::with('buku')->findOrFail($id);

    $tanggalKembali = now();
    $pinjaman->tanggal_kembali = $tanggalKembali;
    $pinjaman->status = 'dikembalikan';

    // Hitung denda (batas waktu 7 hari dari tanggal_pinjam)
    $batas = \Carbon\Carbon::parse($pinjaman->tanggal_pinjam)->addDays(7);
    $terlambat = $tanggalKembali->diffInDays($batas, false); // NEGATIF = terlambat

    if ($terlambat < 0) {
        $hariTerlambat = abs($terlambat);
        $denda = $hariTerlambat * 1000;
        $pinjaman->denda = $denda;
        $pinjaman->save(); // Simpan dendanya

        // Tambahkan stok buku kembali
        $pinjaman->buku->increment('stock');

        return redirect()->route('pinjaman.index')
            ->with('warning', "Dikembalikan terlambat {$hariTerlambat} hari. Denda Rp " . number_format($denda, 0, ',', '.'));
    }

    // Jika tidak terlambat, tetap simpan denda = 0
    $pinjaman->denda = 0;
    $pinjaman->save();

    // Tambahkan stok buku kembali
    $pinjaman->buku->increment('stock');

    return redirect()->route('pinjaman.index')
        ->with('success', 'Pengembalian berhasil tanpa denda.');
}

}