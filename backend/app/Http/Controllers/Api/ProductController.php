<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\FacetResource;
use App\Http\Resources\ProductResource;
use App\Models\Product;
use Illuminate\Http\Request;
use App\Models\AttributeValue;
use App\Models\Category;


class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with(['brand', 'category', 'productImage']);

        $query->when($request->filled('ids'), function ($q) use ($request) {
            $q->whereIn('id', (array) $request->ids);
        });

        $query->when($request->filled('category'), function ($q) use ($request) {
            $categories = (array) $request->category;

            $parentIds = Category::whereIn('slug', $categories)->pluck('id');
            $childIds = Category::whereIn('parent_id', $parentIds)->pluck('id');

            $q->whereIn('category_id', $parentIds->merge($childIds));
        });

        $query->when($request->filled('brand'), function ($q) use ($request) {
            $q->whereIn('brand_id', (array) $request->brand);
        });

        $query->when($request->filled('min_price'), function ($q) use ($request) {
            $q->where('price', '>=', $request->min_price);
        });

        $query->when($request->filled('max_price'), function ($q) use ($request) {
            $q->where('price', '<=', $request->max_price);
        });

        $query->when($request->boolean('in_stock'), function ($q) {
            $q->whereHas('productVariant', function ($variantQuery) {
                $variantQuery->where('stock', '>', 0);
            });
        });

        $query->when($request->filled('q'), function ($q) use ($request) {
            $q->where('text_search');
        });

        
        $filteredProductIds = (clone $query)->pluck('products.id');
        

        $facets = AttributeValue::with('attribute')->withCount([
            'product as product_count' => function ($q) use ($filteredProductIds) {
                $q->whereIn('products.id', $filteredProductIds);
            }
        ])->get();

        
        $query->when($request->filled('attribute_values'), function ($q) use ($request) {
            $q->whereHas('attributeValue', function ($attributeQuery) use ($request) {
                $attributeQuery->whereIn('attribute_values.id', $request->input('attribute_values'));
            });
        });
   
        
        if ($request->sort === 'price_asc') {
            $query->orderBy('price', 'asc');
        } elseif ($request->sort === 'price_desc') {
            $query->orderBy('price', 'desc');
        } else {
            $query->latest();
        }
        
        $products = $query->paginate(20)->withQueryString();


        return ProductResource::collection($products)->additional([
            'facets' => FacetResource::collection($facets)
        ]);
    }
    
    public function store(Request $request)
    {
        // 
    }


    public function show(string $slug)
    {
        $product = Product::where('slug', $slug)
            ->with('brand', 'category', 'productImage', 'productVariant')
            ->firstOrFail();

        return new ProductResource($product);
    }


    public function update(Request $request, string $id)
    {
        //
    }


    public function destroy(string $id)
    {
        //
    }

    public function compare(Request $request)
    {
        $validated = $request->validate([
            'ids' => 'required|array|min:2|max:4',
            'ids.*' => 'required|int|distinct|exists:products,id'
        ]);

        $products = Product::with([
            'brand',
            'category', 
            'productImage', 
            'productVariant', 
            'attributeValue.attribute'
        ])
            ->whereIn('id', $validated['ids'])
            ->get();

        return ProductResource::collection($products);
    }
}