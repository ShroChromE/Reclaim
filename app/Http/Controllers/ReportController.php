<?php

namespace App\Http\Controllers;

use App\Models\Claim;
use App\Models\Item;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        if (! $user) {
            return redirect()->route('login');
        }

        $tab = $request->query('tab') === 'claims' ? 'claims' : 'items';

        $totalReports    = Item::where('user_id', $user->id)->count();
        $openReports     = Item::where('user_id', $user->id)->where('status', '!=', 'resolved')->count();
        $resolvedReports = Item::where('user_id', $user->id)->where('status', 'resolved')->count();
        $pendingClaims   = Claim::where('user_id', $user->id)->where('status', 'pending')->count();

        $data = compact('tab', 'totalReports', 'openReports', 'resolvedReports', 'pendingClaims');

        if ($tab === 'claims') {
            $data['claims'] = Claim::where('user_id', $user->id)
                ->with(['item', 'reviewer'])
                ->latest()
                ->paginate(10)
                ->withQueryString();
        } else {
            $data['items'] = Item::where('user_id', $user->id)
                ->withCount('claims')
                ->latest('date')
                ->latest('id')
                ->paginate(10)
                ->withQueryString();
        }

        return view('reports.index', $data);
    }
}
