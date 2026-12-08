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

        $query = Ticket::with('category')->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('ticket_code', 'ilike', "%{$search}%")
                  ->orWhere('title', 'ilike', "%{$search}%")
                  ->orWhere('agency_name', 'ilike', "%{$search}%");
            });
        }

        $tickets    = $query->get();
        $categories = Category::all();

        return view('admin.dashboard', compact('stats', 'tickets', 'categories'));
    }

    public function showTicket(Ticket $ticket)
    {
        $ticket->load(['category', 'logs.user']);
        return view('admin.ticket-detail', compact('ticket'));
    }

    public function updateTicket(Request $request, Ticket $ticket)
    {
        $validated = $request->validate([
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
        $validated = $request->validate([
            'name'        => 'required|string|max:100|unique:categories,name',
            'description' => 'nullable|string',
        ]);

        Category::create($validated);
        return back()->with('success', 'Kategori layanan baru berhasil ditambahkan.');
    }

    public function updateCategory(Request $request, Category $category)
    {
        $validated = $request->validate([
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
        $tickets  = Ticket::with('category')->latest()->get();
        $filename = 'rekap-tiket-aptika-' . now()->format('Ymd-His') . '.csv';

        $headers = [
            'Content-Type'        => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ];

        $callback = function () use ($tickets) {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['Kode Tiket', 'Tanggal', 'Pelapor', 'Kontak', 'OPD/Instansi', 'Kategori', 'Judul Kendala', 'Urgensi', 'Status']);

            foreach ($tickets as $t) {
                fputcsv($file, [
                    $t->ticket_code,
                    $t->created_at->format('Y-m-d H:i'),
                    $t->reporter_name,
                    $t->reporter_contact,
                    $t->agency_name,
                    $t->category->name ?? '-',
                    $t->title,
                    strtoupper($t->priority),
                    strtoupper($t->status),
                ]);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}