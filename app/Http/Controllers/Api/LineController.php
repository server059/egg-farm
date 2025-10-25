<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Line;
use Illuminate\Http\Request;

class LineController extends Controller
{
    public function index(Request $request)
    {
        $barnId = $request->query('barn_id');
        $q = Line::query();
        if($barnId) $q->where('barn_id',$barnId);
        return response()->json($q->get());
    }
}
