<?php

namespace App\Http\Controllers;

use App\Models\RiskScore;
use App\Services\RiskService;

class RiskController extends Controller
{
    public function index()
    {
        $risks = RiskScore::with('country')
            ->orderByDesc('total_score')
            ->paginate(10);

        $summary = [
            'total' => RiskScore::count(),
            'high' => RiskScore::where('risk_level', 'High')->count(),
            'medium' => RiskScore::where('risk_level', 'Medium')->count(),
            'low' => RiskScore::where('risk_level', 'Low')->count(),
            'average' => round(RiskScore::avg('total_score'), 2),
            'highest' => RiskScore::with('country')
                ->orderByDesc('total_score')
                ->first(),
            'lowest' => RiskScore::with('country')
                ->orderBy('total_score')
                ->first(),
        ];

        return view('risk.index', compact('risks', 'summary'));
    }

    public function sync(RiskService $service)
    {
        $service->sync();

        return redirect()
            ->route('risk.index')
            ->with('success', 'Risk score berhasil diperbarui.');
    }
}