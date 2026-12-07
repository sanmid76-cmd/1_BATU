<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Feedback;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FeedbackController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->input('status', 'all');
        $query = Feedback::with(['report', 'responder'])->orderByDesc('created_at');

        if ($status !== 'all') {
            $query->where('status', $status);
        }

        $feedbacks = $query->get();

        return view('portal.feedbacks.index', compact('feedbacks', 'status'));
    }

    public function reply(Request $request, Feedback $feedback)
    {
        $user = Auth::user();
        if (!$user->hasRole(['admin', 'super_admin'])) {
            abort(403, 'Tanggapan resmi feedback publik hanya dapat dikirim oleh Kepala Keuangan atau Ketua KADIN.');
        }

        $validated = $request->validate([
            'status' => 'required|in:baru,diproses,dijawab,arsip',
            'admin_reply' => 'nullable|string|max:2000',
            'is_public' => 'nullable|boolean',
        ]);

        $feedback->update([
            'status' => $validated['status'],
            'admin_reply' => $validated['admin_reply'],
            'is_public' => $request->boolean('is_public'),
            'replied_by' => $user->id,
            'replied_at' => now(),
        ]);

        AuditLog::record(
            $user->id,
            'REPLY_FEEDBACK',
            'Feedback',
            $feedback->id,
            "Menanggapi feedback tiket {$feedback->ticket_code} (status: {$validated['status']}).",
            $request->ip()
        );

        return back()->with('success', "Tanggapan untuk tiket {$feedback->ticket_code} berhasil disimpan.");
    }

    public function destroy(Request $request, Feedback $feedback)
    {
        $user = Auth::user();
        if (!$user->hasRole(['admin', 'super_admin'])) {
            abort(403);
        }

        $code = $feedback->ticket_code;
        $feedback->delete();
        AuditLog::record($user->id, 'DELETE_FEEDBACK', 'Feedback', null, "Menghapus feedback {$code}.", $request->ip());

        return back()->with('success', "Feedback {$code} berhasil dihapus.");
    }
}
