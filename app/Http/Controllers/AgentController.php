<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AgentController extends Controller
{
     public function index()
    {
        return response()->json(Agent::all());
    }

    public function show($id)
    {
        return response()->json(
            Agent::with(['diplomes', 'enfants', 'conjoints'])->findOrFail($id)
        );
    }

    public function store(Request $request)
    {
        $agent = Agent::create($request->all());

        return response()->json([
            'message' => 'Agent créé avec succès',
            'data' => $agent
        ]);
    }

    public function update(Request $request, $id)
    {
        $agent = Agent::findOrFail($id);
        $agent->update($request->all());

        return response()->json([
            'message' => 'Agent mis à jour',
            'data' => $agent
        ]);
    }

    public function destroy($id)
    {
        Agent::findOrFail($id)->delete();

        return response()->json([
            'message' => 'Agent supprimé'
        ]);
    }
}
