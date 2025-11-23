<?php

namespace App\Http\Controllers;

use App\Models\Filiere;
use Illuminate\Http\Request;
use Throwable;

class FiliereController extends Controller
{
    /**
     * @OA\Get(
     *      path="/api/filiere",
     *      operationId="getFilieresList",
     *      tags={"Filières"},
     *      summary="Obtenir la liste des filières",
     *      description="Retourne la liste de toutes les filières",
     *      @OA\Response(
     *          response=200,
     *          description="Opération réussie",
     *          @OA\JsonContent(
     *              type="array",
     *              @OA\Items(
     *                  @OA\Property(property="code_filiere", type="string", example="INFO-001"),
     *                  @OA\Property(property="label_filiere", type="string", example="Informatique"),
     *                  @OA\Property(property="description_filiere", type="string", example="Filière d'informatique et développement"),
     *                  @OA\Property(property="created_at", type="string", format="date-time"),
     *                  @OA\Property(property="updated_at", type="string", format="date-time")
     *              )
     *          )
     *      )
     * )
     */
    public function index()
    {
        $filieres = Filiere::with('niveaux')->get();
        return response()->json($filieres, 200);
    }

    /**
     * @OA\Post(
     *      path="/api/filiere",
     *      operationId="storeFiliere",
     *      tags={"Filières"},
     *      summary="Créer une nouvelle filière",
     *      description="Crée une filière et retourne un message de confirmation",
     *      @OA\RequestBody(
     *          required=true,
     *          description="Données de la filière à créer",
     *          @OA\JsonContent(
     *              required={"code_filiere","label_filiere","description_filiere"},
     *              @OA\Property(property="code_filiere", type="string", minLength=5, example="INFO-001", description="Code unique de la filière"),
     *              @OA\Property(property="label_filiere", type="string", minLength=5, example="Informatique", description="Libellé de la filière"),
     *              @OA\Property(property="description_filiere", type="string", example="Filière spécialisée en développement informatique", description="Description de la filière")
     *          )
     *      ),
     *      @OA\Response(
     *          response=201,
     *          description="Filière créée avec succès",
     *          @OA\JsonContent(
     *              @OA\Property(property="message", type="string", example="Filière crée avec succès")
     *          )
     *      ),
     *      @OA\Response(
     *          response=422,
     *          description="Erreur de validation",
     *          @OA\JsonContent(
     *              @OA\Property(property="message", type="string", example="Les données fournies sont invalides"),
     *              @OA\Property(property="errors", type="object")
     *          )
     *      ),
     *      @OA\Response(
     *          response=500,
     *          description="Erreur serveur",
     *          @OA\JsonContent(
     *              @OA\Property(property="message", type="string", example="Erreur lors de la création")
     *          )
     *      )
     * )
     */
    public function store(Request $request)
    {
        try {
            $validatedData = $request->validate([
                'code_filiere' => 'required|min:5|string|unique:filiere,code_filiere',
                'label_filiere' => 'required|min:5|string',
            ]);

            $res = Filiere::create($request->all());

            return response()->json(["message" => "Filière crée avec succès"], 201);

        } catch(Throwable $th) {
            return response()->json([
                'message' => $th->getMessage()
            ], 500);
        }
    }

    /**
     * @OA\Delete(
     *      path="/api/filiere/{codeFiliere}",
     *      operationId="deleteFiliere",
     *      tags={"Filières"},
     *      summary="Supprimer une filière",
     *      description="Supprime une filière en utilisant son code",
     *      @OA\Parameter(
     *          name="codeFiliere",
     *          description="Code de la filière à supprimer",
     *          required=true,
     *          in="path",
     *          @OA\Schema(type="string", example="INFO-001")
     *      ),
     *      @OA\Response(
     *          response=200,
     *          description="Filière supprimée avec succès",
     *          @OA\JsonContent(
     *              @OA\Property(property="message", type="string", example="Filière supprimée")
     *          )
     *      ),
     *      @OA\Response(
     *          response=404,
     *          description="Filière non trouvée",
     *          @OA\JsonContent(
     *              @OA\Property(property="message", type="string", example="Filière non trouvée")
     *          )
     *      ),
     *      @OA\Response(
     *          response=500,
     *          description="Erreur serveur",
     *          @OA\JsonContent(
     *              @OA\Property(property="message", type="string", example="Erreur lors de la suppression")
     *          )
     *      )
     * )
     */
    public function destroy(string $codeFiliere)
    {
        try {
            $filiere = Filiere::findOrFail($codeFiliere);
            $filiere->delete();

            return response()->json([
                "message" => "Filière supprimée"
            ], 200);

        } catch(Throwable $th) {
            return response()->json([
                'message' => $th->getMessage()
            ], 500);
        }
    }
}
