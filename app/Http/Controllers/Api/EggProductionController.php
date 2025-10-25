<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\EggProduction;

class EggProductionController extends Controller
{
    public function index(Request $request)
    {
        $lineId = $request->query('line_id');
        $date = $request->query('date', now()->toDateString());
        $q = EggProduction::with('line.barn');
        if($lineId) $q->where('line_id',$lineId);
        $q->whereDate('date',$date);
        return response()->json($q->get());
    }

    public function store(Request $request)
    {
        $this->validate($request, [
            'line_id' => 'required|exists:lines,id',
            'date' => 'required|date',
            'eggs_collected' => 'required|integer|min:0'
        ]);
        $prod = EggProduction::updateOrCreate(
            ['line_id' => $request->line_id, 'date' => $request->date],
            array_merge($request->only(['eggs_collected','dead_chickens','note']), ['user_id' => $request->user()->id ?? null])
        );
        return response()->json($prod->load('line.barn'),201);
    }

    public function update(Request $request, EggProduction $production)
    {
        $production->update($request->only(['eggs_collected','dead_chickens','note']));
        return response()->json($production);
    }

    public function destroy(EggProduction $production)
    {
        $production->delete();
        return response()->json(['deleted'=>true]);
    }
}
