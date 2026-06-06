<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Jas;
use App\Models\Laundry;
use App\Models\Transaksi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use BaconQrCode\Renderer\Image\SvgImageBackEnd;
use BaconQrCode\Renderer\ImageRenderer;
use BaconQrCode\Renderer\RendererStyle\RendererStyle;
use BaconQrCode\Writer;

class TransaksiController extends Controller
{
    public function index(Request $request)
    {
        $transaksi     = Transaksi::forUser()->with(['customer', 'jas', 'admin'])->latest()->paginate(15);
        $totalDipinjam = Transaksi::where('status', 'dipinjam')->count();
        $totalMenunggu = Transaksi::where('status', 'menunggu_ambil')->count();

        $totalTerlambat = Transaksi::where('status', 'dipinjam')
                            ->where('tanggal_kembali', '<=', now()->toDateString())
                            ->count();

        return view('transaksi.index', compact(
            'transaksi', 'totalDipinjam', 'totalMenunggu', 'totalTerlambat'
        ));
    }

    public function create()
    {
        $user      = auth()->user();
        $customers = Customer::orderBy('nama')->get();

        $jasAvaailable = Jas::where('status', 'tersedia')
                            ->where('branch_id', $user->branch_id)
                            ->orderBy('nama')
                            ->get();

        return view('transaksi.create', compact('customers', 'jasAvaailable'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_id'       => 'required|exists:customers,id',
            'jas_id'            => 'required|exists:jas,id',
            'tanggal_sewa'      => 'required|date|after_or_equal:today',
            'tanggal_kembali'   => 'required|date|after:tanggal_sewa',
            'status_pembayaran' => 'required|in:lunas,belum_lunas,dp',
            'catatan'           => 'nullable|string',
        ]);

        $jas = Jas::findOrFail($validated['jas_id']);

        if ($jas->branch_id !== auth()->user()->branch_id) {
            return back()->with('error', 'Jas tidak tersedia untuk cabang Anda.')->withInput();
        }

        if ($jas->status !== 'tersedia') {
            return back()->with('error', 'Jas sudah tidak tersedia.')->withInput();
        }

        $transaksi = DB::transaction(function () use ($validated, $jas) {
            $t = Transaksi::create([
                'no_invoice'        => Transaksi::generateNoInvoice(),
                'customer_id'       => $validated['customer_id'],
                'jas_id'            => $validated['jas_id'],
                'branch_id'         => auth()->user()->branch_id,
                'admin_id'          => auth()->id(),
                'tanggal_sewa'      => $validated['tanggal_sewa'],
                'tanggal_kembali'   => $validated['tanggal_kembali'],
                'harga_per_hari'    => $jas->harga_sewa,
                'total_harga'       => $jas->harga_sewa,
                'status'            => 'menunggu_ambil',
                'status_pembayaran' => $validated['status_pembayaran'],
                'qr_code'           => Transaksi::generateQrCode(),
                'catatan'           => $validated['catatan'] ?? null,
            ]);
            $jas->update(['status' => 'dipinjam']);
            return $t;
        });

        return redirect()->route('transaksi.invoice', $transaksi->id)
            ->with('success', 'Transaksi berhasil dibuat!');
    }

    public function show(Transaksi $transaksi)
    {
        $transaksi->load(['customer', 'jas', 'admin', 'csAmbil', 'csKembali']);
        return view('transaksi.show', compact('transaksi'));
    }

    public function invoice(Transaksi $transaksi)
    {
        $transaksi->load(['customer', 'jas', 'admin', 'csAmbil', 'csKembali']);
        $qrSvg = $this->generateQrSvg($transaksi->qr_code, 110);
        return view('transaksi.invoice', compact('transaksi', 'qrSvg'));
    }

    public function jasAktif(Request $request)
    {
        $query = Transaksi::with(['customer', 'jas'])
            ->whereIn('status', ['menunggu_ambil', 'dipinjam']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        } else {
            $query->orderByRaw("FIELD(status, 'dipinjam', 'menunggu_ambil')");
        }

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('no_invoice', 'like', '%' . $request->search . '%')
                  ->orWhereHas('customer', fn($c) =>
                        $c->where('nama', 'like', '%' . $request->search . '%')
                          ->orWhere('no_hp', 'like', '%' . $request->search . '%')
                  )
                  ->orWhereHas('jas', fn($j) =>
                        $j->where('nama', 'like', '%' . $request->search . '%')
                          ->orWhere('kode', 'like', '%' . $request->search . '%')
                  );
            });
        }

        $jasAktif      = $query->latest()->paginate(20)->withQueryString();
        $totalDipinjam = Transaksi::where('status', 'dipinjam')->count();
        $totalMenunggu = Transaksi::where('status', 'menunggu_ambil')->count();

        $totalTerlambat = Transaksi::where('status', 'dipinjam')
                            ->where('tanggal_kembali', '<=', now()->toDateString())
                            ->count();

        return view('transaksi.jas-aktif', compact(
            'jasAktif', 'totalDipinjam', 'totalMenunggu', 'totalTerlambat'
        ));
    }

    public function konfirmasiAmbil(Transaksi $transaksi)
    {
        if ($transaksi->status !== 'menunggu_ambil') {
            return back()->with('error', 'Status transaksi tidak valid untuk dikonfirmasi pengambilan.');
        }

        $transaksi->update([
            'status'      => 'dipinjam',
            'cs_ambil_id' => auth()->id(),
            'waktu_ambil' => now(),
        ]);

        return back()->with('success', "Jas #{$transaksi->no_invoice} berhasil dikonfirmasi diambil.");
    }

    public function konfirmasiKembali(Request $request, Transaksi $transaksi)
    {
        if ($transaksi->status !== 'dipinjam') {
            return back()->with('error', 'Jas belum berstatus dipinjam, tidak bisa dikembalikan.');
        }

        $validated = $request->validate([
            'status_pembayaran' => 'required|in:lunas,belum_lunas,dp',
            'catatan_kembali'   => 'nullable|string|max:500',
        ]);

        $denda = $transaksi->hitungDenda();

        DB::transaction(function () use ($transaksi, $denda, $validated) {
            $transaksi->update([
                'status'               => 'dikembalikan',
                'cs_kembali_id'        => auth()->id(),
                'waktu_kembali'        => now(),
                'tanggal_dikembalikan' => now()->toDateString(),
                'denda'                => $denda,
                'status_pembayaran'    => $validated['status_pembayaran'],
                'catatan_kembali'      => $validated['catatan_kembali'] ?? null,
            ]);
            $transaksi->jas->update(['status' => 'tersedia']);
        });

        $msg = "Jas #{$transaksi->no_invoice} berhasil dikembalikan.";
        if ($denda > 0) {
            $msg .= ' Denda: Rp ' . number_format($denda, 0, ',', '.');
        }

        return back()->with('success', $msg);
    }

    public function updatePembayaran(Request $request, Transaksi $transaksi)
    {
        $request->validate([
            'status_pembayaran' => 'required|in:lunas,belum_lunas,dp',
        ]);

        if ($transaksi->status !== 'dikembalikan') {
            return back()->with('error', 'Status pembayaran hanya bisa diubah setelah jas dikembalikan.');
        }

        $transaksi->update(['status_pembayaran' => $request->status_pembayaran]);

        return back()->with('success', 'Status pembayaran berhasil diperbarui menjadi ' .
            ucfirst(str_replace('_', ' ', $request->status_pembayaran)) . '.');
    }

    public function masukLaundry(Request $request, Transaksi $transaksi)
    {
        $request->validate([
            'estimasi_selesai' => 'required|date|after:today',
            'catatan_laundry'  => 'nullable|string|max:255',
        ]);

        if ($transaksi->status !== 'dikembalikan') {
            return back()->with('error', 'Jas harus sudah dikembalikan sebelum dimasukkan ke laundry.');
        }

        if ($transaksi->jas->status !== 'tersedia') {
            return back()->with('error', 'Jas sedang tidak dalam status tersedia.');
        }

        $laundryAktif = Laundry::where('jas_id', $transaksi->jas_id)
            ->where('status', 'proses')->exists();

        if ($laundryAktif) {
            return back()->with('error', 'Jas ini sudah ada dalam antrian laundry.');
        }

        DB::transaction(function () use ($request, $transaksi) {
            Laundry::create([
                'jas_id'           => $transaksi->jas_id,
                'transaksi_id'     => $transaksi->id,
                'cs_id'            => auth()->id(),
                'tanggal_masuk'    => now()->toDateString(),
                'estimasi_selesai' => $request->estimasi_selesai,
                'status'           => 'proses',
                'catatan'          => $request->catatan_laundry ?? null,
            ]);
            $transaksi->jas->update(['status' => 'laundry']);
        });

        return back()->with('success', "Jas {$transaksi->jas->nama} berhasil dimasukkan ke laundry.");
    }

    public function batalkan(Transaksi $transaksi)
    {
        if ($transaksi->status !== 'menunggu_ambil') {
            return back()->with('error', 'Transaksi tidak bisa dibatalkan.');
        }

        DB::transaction(function () use ($transaksi) {
            $transaksi->update(['status' => 'dibatalkan']);
            $transaksi->jas->update(['status' => 'tersedia']);
        });

        return redirect()->route('transaksi.index')
            ->with('success', 'Transaksi dibatalkan.');
    }

    public function hitungHarga(Request $request)
    {
        $jas = Jas::findOrFail($request->jas_id);

        return response()->json([
            'harga_per_hari' => $jas->harga_sewa,
            'total'          => $jas->harga_sewa,
        ]);
    }

    private function generateQrSvg(string $text, int $size = 110): string
    {
        $renderer = new ImageRenderer(
            new RendererStyle($size),
            new SvgImageBackEnd()
        );
        return (new Writer($renderer))->writeString($text);
    }
}