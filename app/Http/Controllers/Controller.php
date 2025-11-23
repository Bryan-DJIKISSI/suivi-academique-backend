<?php

namespace App\Http\Controllers;

/**
 * @OA\Info(
 *      version="1.0.0",
 *      title="API Suivi Académique",
 *      description="Documentation de l'API pour le suivi académique des filières et étudiants",
 *      @OA\Contact(
 *          email="contact@suivi-academique.com"
 *      )
 * )
 *
 * @OA\Server(
 *      url=L5_SWAGGER_CONST_HOST,
 *      description="Serveur API"
 * )
 *
 * @OA\Tag(
 *     name="Filières",
 *     description="Endpoints pour la gestion des filières"
 * )
 */
abstract class Controller
{
    //
}
