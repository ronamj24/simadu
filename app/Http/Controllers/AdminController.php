<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Ticket;
use App\Models\TicketLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    public function dashboard(Request $request)
    {
        $stats = [
            'total'    => Ticket::count(),
            'menunggu' => Ticket::where('status', 'menunggu')->count(),
            'diproses' => Ticket::where('status', 'diproses')->count(),
            'selesai'  => Ticket::where('status', 'selesai')->count(),
        ];

        $query = Ticket::with('category')
            ->orderByRaw("CASE status WHEN 'menunggu' THEN 1 WHEN 'diproses' THEN 2 WHEN 'selesai' THEN 3 ELSE 4 END ASC")
            ->orderByRaw("CASE priority WHEN 'tinggi' THEN 1 WHEN 'sedang' THEN 2 WHEN 'rendah' THEN 3 ELSE 4 END ASC")
            ->latest();

        if ($request->filled('status')) {
            $query->where('status',$request->status);
        }
        if ($request->filled('priority')) {
            $query->where('priority',$request->priority);
        }
        if ($request->filled('category_id')) {
            $query->where('category_id',$request->category_id);
        }
        if ($request->filled('search')) {
            $search =$request->search;
            $query->where(function ($q) use ($search) {
                $q->where('ticket_code', 'ilike', "\%{$search}%")
                  ->orWhere('title', 'ilike', "%{$search}%")
                  ->orWhere('agency_name', 'ilike', "%{$search}%");
            });
        }

        $tickets    = $query->get();$categories = Category::all();

        return view('admin.dashboard', compact('stats', 'tickets', 'categories'));
    }

    public function showTicket(Ticket $ticket)
    {
        $ticket->load(['category', 'logs.user']);
        return view('admin.ticket-detail', compact('ticket'));
    }

    public function updateTicket(Request $request, Ticket$ticket)
    {
        $validated =$request->validate([
            'status'   => 'required|in:menunggu,diproses,selesai',
            'priority' => 'required|in:rendah,sedang,tinggi',
            'note'     => 'required|string',
        ]);

        $ticket->update([
            'status'   => $validated['status'],
            'priority' => $validated['priority'],
        ]);

        TicketLog::create([
            'ticket_id' => $ticket->id,
            'user_id'   => Auth::id(),
            'status'    => $validated['status'],
            'note'      => $validated['note'],
        ]);

        return back()->with('success', 'Status tiket dan catatan tindak lanjut berhasil diperbarui!');
    }

    public function destroyTicket(Ticket $ticket)
    {
        $ticket->delete();
        return redirect()->route('admin.dashboard')->with('success', 'Tiket berhasil diarsipkan (Soft Delete).');
    }

    public function categories()
    {
        $categories = Category::withCount('tickets')->latest()->get();
        return view('admin.categories', compact('categories'));
    }

    public function storeCategory(Request $request)
    {
        $validated =$request->validate([
            'name'        => 'required|string|max:100|unique:categories,name',
            'description' => 'nullable|string',
        ]);

        Category::create($validated);
        return back()->with('success', 'Kategori layanan baru berhasil ditambahkan.');
    }

    public function updateCategory(Request $request, Category$category)
    {
        $validated =$request->validate([
            'name'        => 'required|string|max:100|unique:categories,name,' . $category->id,
            'description' => 'nullable|string',
        ]);

        $category->update($validated);
        return back()->with('success', 'Kategori layanan berhasil diperbarui.');
    }

    public function destroyCategory(Category $category)
    {
        $category->delete();
        return back()->with('success', 'Kategori layanan berhasil dihapus.');
    }

    public function exportCsv()
    {
        $filename = 'laporan-simadu-' . now('Asia/Jakarta')->format('Ymd-His') . '.csv';

        return response()->streamDownload(function () {
            $file = fopen('php://output', 'w');
            fwrite($file, "\xEF\xBB\xBF");

            $safe = fn ($v) => preg_match('/^\s*([=+\-@]|\d+$)/', (string)$v) ? "\t" . $v : (string)$v;
            $write = fn (array$row) => fputcsv($file,$row, ';', '"', '');

            $write(['No', 'Kode Tiket', 'Tanggal & Waktu Lapor', 'Nama Pelapor', 'Kontak Pelapor', 'Asal OPD / Instansi', 'Kategori Layanan', 'Judul Kendala', 'Deskripsi Kendala', 'Tingkat Urgensi', 'Status Penanganan', 'Catatan Tindak Lanjut Terakhir']);

            $tickets = \App\Models\Ticket::with(['category', 'logs'])
                ->orderBy('created_at', 'asc')->orderBy('id', 'asc')->get();

            foreach ($tickets as $i =>$t) {
                $write([$i + 1,
                    $t->ticket_code,$t->created_at?->timezone('Asia/Jakarta')->format('d/m/Y H:i'),
                    $safe($t->reporter_name),
                    $safe($t->reporter_contact),
                    $safe($t->agency_name),
                    $safe($t->category->name ?? '-'),
                    $safe($t->title),
                    $safe($t->description),
                    ucfirst($t->priority),
                    ucfirst($t->status),
                    $safe($t->logs->sortByDesc('id')->first()->note ?? '-'),
                ]);
            }
            fclose($file);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }
}