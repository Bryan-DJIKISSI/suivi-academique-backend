<?php

namespace App\Http\Controllers;

use App\Models\Niveau;
use App\Models\Ue;
use Illuminate\Http\Request;

class UeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $ue = Ue::all();
        return response()->json($ue, 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
         try {
            $validatedData = $request->validate([
                'code_ue' => 'required|min:5|string|unique:ue,code_ue',
                'label_ue' => 'required|min:5|string',
                'desc_ue' => 'required|min:5|string',
                'code_niveau' => 'required|int|exists:niveau,code_niveau',
            ]);

            $res = Ue::create($request->all());

            return response()->json(["message" => "Ue crée avec succès"], 201);

        }catch(\Throwable $th) {
            return response()->json([
                'message' => $th->getMessage()
            ], 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Niveau $niveau)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Niveau $niveau)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $code_ue)
    {
        try {
            $ue = Ue::findOrFail($code_ue);
            $ue->delete();

            return response()->json([
                "message" => "Suppresion réussie !"
            ], 200);

        } catch(\Throwable $th) {
            return response()->json([
                'message' => "Ue non trouvé"
            ], 404);
        }
    }
}
