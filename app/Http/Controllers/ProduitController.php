<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\ProduitService;
use App\DTOs\Produit\CreateProduitDTO;
use App\Http\Requests\Produit\StoreProduitRequest;
use App\Http\Resources\ProduitResource;
use Illuminate\Http\JsonResponse;

class ProduitController extends Controller
{
public function __construct(
private ProduitService $produitService
) {}

public function index(): JsonResponse
{
$produits = $this->produitService->getAll();

return response()->json($produits, 200);
}

public function show(int $id): JsonResponse
{
$produit = $this->produitService->getById($id);

return response()->json($produit, 200);
}

public function store(StoreProduitRequest $request): JsonResponse
{
$data = $request->validated();

$dto = new CreateProduitDTO(
nom: $data['nom'],
prix: (float) $data['prix'],
quantite: (int) $data['quantite']
);

$produit = $this->produitService->create($dto);

return (new ProduitResource($produit))
->response()->setStatusCode(201);
}
}
