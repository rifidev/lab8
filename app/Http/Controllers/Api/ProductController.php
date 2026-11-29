<?php
namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use App\Http\Requests\ProductStoreRequest;
use App\Http\Requests\ProductUpdateRequest;
use App\Http\Resources\ProductResource;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;
class ProductController extends Controller
{
    // GET /api/products
    // Lister, filtrer, trier et paginer les produits
    public function index(Request $request): JsonResponse
    {
        $query = Product::query();
        // Filtrage par nom
        if ($request->filled("name")) {
            $query->where("name", "like", "%" . $request->input("name") . "%");
        }
        // Colonnes autorisées pour le tri
        $allowedSorts = ["id", "name", "price", "quantity", "created_at"];
        $sort = $request->input("sort", "id");
        $direction = strtolower($request->input("direction", "asc"));
        if (!in_array($sort, $allowedSorts, true)) {
            $sort = "id";
        }
        if (!in_array($direction, ["asc", "desc"], true)) {
            $direction = "asc";
        }
        // Pagination de 10 produits par page
        $products = $query->orderBy($sort, $direction)->paginate(10);
        return ProductResource::collection($products)->response();
    }

    // POST /api/products
    // Créer un nouveau produit
    public function store(ProductStoreRequest $request): JsonResponse
    {
        $product = Product::create($request->validated());

        return new ProductResource($product)->response()->setStatusCode(201);
    }
    // GET /api/products/{product}
    // Consulter un produit
    public function show(Product $product): JsonResponse
    {
        return new ProductResource($product)->response();
    }
    // PUT/PATCH /api/products/{product}
    // Modifier un produit
    public function update(
        ProductUpdateRequest $request,
        Product $product,
    ): JsonResponse {
        $product->update($request->validated());
        return new ProductResource($product->fresh())->response();
    }
    // DELETE /api/products/{product}
    // Supprimer un produit
    public function destroy(Product $product): Response
    {
        $product->delete();
        return response()->noContent();
    }
}
