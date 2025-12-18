<?php

namespace App\Http\Controllers;

use App\Models\TopUpRequest;
use App\Models\User;
use Illuminate\Http\Request;

class TopUpController extends Controller
{
    public function index()
    {
        $topups = TopUpRequest::with('user')->orderByDesc('created_at')->get();
        return view('topup.index', compact('topups'));
    }

    public function approve($id)
    {
        $topup = TopUpRequest::findOrFail($id);
        if ($topup->status !== 'pending') {
            return response()->json(['status' => false, 'message' => 'Top up sudah diproses.'], 400);
        }

        // Tambah saldo user
        $user = User::find($topup->id_users);
        $user->saldo += $topup->amount;
        $user->save();

        $topup->status = 'approved';
        $topup->save();

        return response()->json(['status' => true, 'message' => 'Top up disetujui.']);
    }

    public function reject($id)
    {
        $topup = TopUpRequest::findOrFail($id);
        if ($topup->status !== 'pending') {
            return response()->json(['status' => false, 'message' => 'Top up sudah diproses.'], 400);
        }

        $topup->status = 'rejected';
        $topup->save();

        return response()->json(['status' => true, 'message' => 'Top up ditolak.']);
    }


    // TopupController.php
    public function handleAction(Request $request)
    {
        $topup = TopupRequest::findOrFail($request->id);
        $topup->status = $request->action; // 'approved' atau 'rejected'
        $topup->save();

        return response()->json(['success' => true, 'status' => $topup->status]);
    }

    public function destroy($id)
    {
        $topup = TopupRequest::find($id);

        if (!$topup) {
            return response()->json(['message' => 'Data tidak ditemukan.'], 404);
        }

        $topup->delete();

        return response()->json(['message' => 'Data berhasil dihapus.']);
    }
}
