<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ProductResource;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    public function index(Request $request)
    {
        $searchTerm = (string) $request->input('q');

        $autocomplete = $request->boolean('autocomplete');

        if ($autocomplete) {
            return $this->autocomplete($searchTerm);
        }

        $products = Product::query()
            // The storefront's ProductCard needs the first image and the brand name.
            ->with(['brand', 'productImage'])
            ->when($searchTerm, function ($q, $searchTerm) {
                $q->where(function ($sub) use ($searchTerm) {
                    $sub->where('name', 'like', "%{$searchTerm}%")
                        ->orWhereHas('brand', function ($brand) use ($searchTerm) {
                            $brand->where('name', 'like', "%{$searchTerm}%");
                        });
                });
            })
            ->paginate(10)
            ->withQueryString();

        return ProductResource::collection($products);
    }

    public function autocomplete(string $searchTerm): JsonResponse
    {

        if (strlen($searchTerm) < 2) {
            return response()->json([]);
        }

        return response()->json(
            Product::query()
                ->where(function ($sub) use ($searchTerm) {
                    $sub->where('name', 'like', "%{$searchTerm}%")
                        ->orWhereHas('brand', function ($brand) use ($searchTerm) {
                            $brand->where('name', 'like', "%{$searchTerm}%");
                        });
                })
                ->select('id', 'name', 'slug')
                ->limit(5)
                ->get()
                // name is translatable; return it in the request's language.
                ->map(fn($p) => ['id' => $p->id, 'name' => $p->name, 'slug' => $p->slug])
        );

    }
}
