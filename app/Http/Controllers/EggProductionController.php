<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\EggProduction;
use App\Models\Barn;

class EggProductionController extends Controller
{
    public function index(Request $request)
    {
        $today = now()->toDateString();
        $productions = EggProduction::whereDate('date',$today)->with('line.barn','user')->get();
        $barns = Barn::with('lines')->get();
        return view('egg_productions.index', compact('productions','barns'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'line_id' => 'required|exists:lines,id',
            'date' => 'required|date',
            'eggs_collected' => 'required|integer|min:0',
            'dead_chickens' => 'nullable|integer|min:0',
            'note' => 'nullable|string'
        ]);
        $data['user_id'] = $request->user()->id ?? null;
        EggProduction::updateOrCreate(
            ['line_id' => $data['line_id'], 'date' => $data['date']],
            $data
        );
        return redirect()->route('egg-productions.index')->with('success','Data produksi disimpan.');
    }
}
