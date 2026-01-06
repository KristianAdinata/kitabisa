<?php

namespace App\Http\Controllers\Api; // Pastikan namespace ini benar

use App\Http\Controllers\Controller;
use App\Models\Campaign;
use App\Models\Donation;
use Illuminate\Http\JsonResponse;

class ReportController extends Controller
{
    public function index(): JsonResponse
    {
        // Menghitung data nyata dari dashboard Anda
        $totalDonation = Donation::where('status', 'paid')->sum('amount') ?? 0;
        $activeCampaigns = Campaign::count();
        
        return response()->json([
            'status' => 'success',
            'data' => [
                'total_donasi' => "Rp " . number_format($totalDonation, 0, ',', '.'),
                'jumlah_campaign' => $activeCampaigns,
                'sumber_data' => 'Kitabisa API Official'
            ]
        ]);
    }
}