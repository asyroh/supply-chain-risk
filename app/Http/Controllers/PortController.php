<?php

namespace App\Http\Controllers;

use App\Models\Port;
use App\Services\PortService;
use App\Models\Country;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class PortController extends Controller
{
    protected PortService $portService;

    public function __construct(PortService $portService)
    {
        $this->portService = $portService;
    }

    /**
     * Display ports.
     */
    public function index(): View
    {
        $ports = Port::with('country')
            ->orderBy('country_id')
            ->orderBy('port_name')
            ->paginate(15);

        $totalPorts = Port::count();

        $activePorts = Port::where('status', 'Active')->count();

        $inactivePorts = Port::where('status', '!=', 'Active')->count();

        $countries = Country::orderBy('country_name')->get();

        $mapPorts = Port::with('country')
            ->whereNotNull('latitude')
            ->whereNotNull('longitude')
            ->get();

       return view('ports.index', compact(
            'ports',
            'totalPorts',
            'activePorts',
            'inactivePorts',
            'countries',
            'mapPorts'
        ));
    }

    /**
     * Synchronize ports.
     */
    public function sync(): RedirectResponse
    {
        try {

            $result = $this->portService->sync();

            return redirect()
                ->route('ports.index')
                ->with('success', $result);

        } catch (\Throwable $e) {

            return redirect()
                ->route('ports.index')
                ->with('error', 'Failed to synchronize ports: '.$e->getMessage());

        }
    }
}