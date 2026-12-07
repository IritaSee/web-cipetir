<?php

namespace App\Http\Controllers;

use App\Models\Complaint;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ComplaintController extends Controller
{
    public function index(): View
    {
        $sampleTicket = Complaint::query()->latest('id')->first();

        $tickets = $sampleTicket ? [
            $sampleTicket->ticket_code => $this->formatTicket($sampleTicket),
        ] : [];

        return view('complaints.index', [
            'initialTickets' => $tickets,
            'defaultTicketCode' => $sampleTicket?->ticket_code ?? '',
        ]);
    }

    public function store(Request $request): JsonResponse|RedirectResponse
    {
        $validated = $request->validate([
            'sender_name' => ['required', 'string', 'max:255'],
            'sender_phone' => ['required', 'string', 'max:50'],
            'category' => ['required', 'string', 'max:100'],
            'subject' => ['required', 'string', 'max:255'],
            'message' => ['required', 'string'],
            'attachment' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:2048'],
        ]);

        $attachmentUrl = null;
        if ($request->hasFile('attachment')) {
            $path = $request->file('attachment')->store('complaints', 'public');
            $attachmentUrl = '/storage/'.$path;
        }

        $complaint = DB::transaction(function () use ($validated, $attachmentUrl): Complaint {
            $year = date('Y');
            $prefix = "CPT-{$year}-";
            $latest = Complaint::query()
                ->where('ticket_code', 'like', "{$prefix}%")
                ->orderByDesc('id')
                ->value('ticket_code');

            $nextNumber = 1;
            if ($latest && preg_match('/-(\d+)$/', $latest, $matches)) {
                $nextNumber = ((int) $matches[1]) + 1;
            }

            $ticketCode = $prefix.str_pad((string) $nextNumber, 3, '0', STR_PAD_LEFT);

            return Complaint::query()->create([
                'ticket_code' => $ticketCode,
                'sender_name' => $validated['sender_name'],
                'sender_phone' => $validated['sender_phone'],
                'category' => $validated['category'],
                'subject' => $validated['subject'],
                'message' => $validated['message'],
                'attachment_url' => $attachmentUrl,
                'status' => 'Menunggu Verifikasi',
            ]);
        });

        if ($request->expectsJson()) {
            return response()->json([
                'ticket' => $this->formatTicket($complaint),
            ], 201);
        }

        return redirect()
            ->route('complaints.index')
            ->with('submittedTicket', $complaint->ticket_code)
            ->with('trackedTicket', $this->formatTicket($complaint));
    }

    public function track(Request $request): JsonResponse|View
    {
        $code = strtoupper(trim((string) $request->query('ticket_code', '')));
        $complaint = $code !== ''
            ? Complaint::query()->where('ticket_code', $code)->first()
            : null;

        if ($request->expectsJson()) {
            if (! $complaint) {
                return response()->json(['found' => false], 404);
            }

            return response()->json([
                'found' => true,
                'ticket' => $this->formatTicket($complaint),
            ]);
        }

        $tickets = $complaint ? [$complaint->ticket_code => $this->formatTicket($complaint)] : [];

        return view('complaints.index', [
            'initialTickets' => $tickets,
            'defaultTicketCode' => $code,
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    private function formatTicket(Complaint $complaint): array
    {
        return [
            'ticket_code' => $complaint->ticket_code,
            'category' => $complaint->category,
            'subject' => $complaint->subject,
            'status' => $complaint->status,
            'updated_at' => $complaint->updated_at?->translatedFormat('d M Y, H:i').' WIB',
            'admin_response' => $complaint->admin_response ?? 'Laporan Anda telah masuk ke sistem pelayanan Desa Cipetir dan sedang menunggu verifikasi perangkat desa terkait.',
        ];
    }
}
