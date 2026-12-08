<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Ticket;
use App\Models\TicketLog;
use Illuminate\Http\Request;

class PublicTicketController extends Controller
{
    // 1. Menampilkan halaman utama (Form Aduan + Kotak Lacak Tiket)
    public function index()
    {
        $categories = Category::all();
        return view('public.index', compact('categories'));
    }

    // 2. Menyimpan pengaduan baru & membuat kode tiket otomatis
    public function store(Request $request)
    {
        $validated = $request->validate([
            'reporter_name'    => 'required|string|max:100',
            'reporter_contact' => 'required|string|max:100',
            'agency_name'      => 'required|string|max:150',
            'category_id'      => 'required|exists:categories,id',
            'priority'         => 'required|in:rendah,sedang,tinggi',
            'title'            => 'required|string|max:200',
            'description'      => 'required|string',
            'attachment'       => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        // Upload foto bukti jika ada
        $attachmentPath = null;
        if ($request->hasFile('attachment')) {
            $attachmentPath = $request->file('attachment')->store('attachments', 'public');
        }

        // Generate Kode Tiket Unik: APT-YYYYMMDD-001
        $todayPrefix = 'APT-' . now()->format('Ymd') . '-';
        $todayCount  = Ticket::withTrashed()->whereDate('created_at', today())->count() + 1;
        $ticketCode  = $todayPrefix . str_pad($todayCount, 3, '0', STR_PAD_LEFT);

        // Simpan ke tabel tickets
        $ticket = Ticket::create([
            'category_id'      => $validated['category_id'],
            'ticket_code'      => $ticketCode,
            'reporter_name'    => $validated['reporter_name'],
            'reporter_contact' => $validated['reporter_contact'],
            'agency_name'      => $validated['agency_name'],
            'priority'         => $validated['priority'],
            'title'            => $validated['title'],
            'description'      => $validated['description'],
            'attachment'       => $attachmentPath,
            'status'           => 'menunggu',
        ]);

        // Catat log awal di tabel ticket_logs
        TicketLog::create([
            'ticket_id' => $ticket->id,
            'user_id'   => null,
            'status'    => 'menunggu',
            'note'      => 'Laporan berhasil diterima oleh sistem dan menunggu verifikasi staf teknis Aptika.',
        ]);

        return redirect()->route('ticket.track', ['code' => $ticketCode])
            ->with('success', 'Laporan berhasil dikirim! Simpan Kode Tiket Anda di bawah ini untuk memantau progres.');
    }

    // 3. Halaman Lacak Tiket & Timeline Progres
    public function track(Request $request)
    {
        $code   = trim($request->query('code', ''));
        $ticket = null;

        if ($code !== '') {
            $ticket = Ticket::with(['category', 'logs.user'])
                ->where('ticket_code', strtoupper($code))
                ->first();
        }

        return view('public.track', compact('ticket', 'code'));
    }
}