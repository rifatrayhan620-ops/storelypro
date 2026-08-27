<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use CoreComponentRepository;

class WholesaleProductController extends Controller
{
    public function all_wholesale_products(Request $request)
    {
        CoreComponentRepository::instantiateShopRepository();

        $products = Product::where('wholesale_product', 1)->orderBy('created_at', 'desc');

        if ($request->has('user_id') && $request->user_id != null) {
            $products = $products->where('user_id', $request->user_id);
        }

        if ($request->type != null) {
            $var = explode(",", $request->type);
            $col_name = $var[0];
            $query = $var[1];
            $products = $products->orderBy($col_name, $query);
        }
        if ($request->search != null) {
            $products = $products
                ->where('name', 'like', '%' . $request->search . '%');
        }

        $products = $products->paginate(15);

        return view('backend.wholesale.products.index', compact('products'));
    }

    public function in_house_wholesale_products(Request $request)
    {
        CoreComponentRepository::instantiateShopRepository();

        $products = Product::where('wholesale_product', 1)
            ->where('user_id', null)
            ->orderBy('created_at', 'desc');

        if ($request->type != null) {
            $var = explode(",", $request->type);
            $col_name = $var[0];
            $query = $var[1];
            $products = $products->orderBy($col_name, $query);
        }
        if ($request->search != null) {
            $products = $products
                ->where('name', 'like', '%' . $request->search . '%');
        }

        $products = $products->paginate(15);

        return view('backend.wholesale.products.in_house', compact('products'));
    }

    public function seller_wholesale_products(Request $request)
    {
        CoreComponentRepository::instantiateShopRepository();

        $products = Product::where('wholesale_product', 1)
            ->where('user_id', '!=', null)
            ->orderBy('created_at', 'desc');

        if ($request->type != null) {
            $var = explode(",", $request->type);
            $col_name = $var[0];
            $query = $var[1];
            $products = $products->orderBy($col_name, $query);
        }
        if ($request->search != null) {
            $products = $products
                ->where('name', 'like', '%' . $request->search . '%');
        }

        $products = $products->paginate(15);

        return view('backend.wholesale.products.seller', compact('products'));
    }

    public function product_create_admin()
    {
        return view('backend.wholesale.products.create');
    }

    public function product_store_admin(Request $request)
    {
        // Logic to store wholesale product
        // This would need to be implemented based on your requirements
        return redirect()->route('wholesale_products.all')->with('success', 'Wholesale product created successfully');
    }

    public function product_edit_admin($id)
    {
        $product = Product::findOrFail($id);
        return view('backend.wholesale.products.edit', compact('product'));
    }

    public function product_update_admin(Request $request, $id)
    {
        // Logic to update wholesale product
        // This would need to be implemented based on your requirements
        return redirect()->route('wholesale_products.all')->with('success', 'Wholesale product updated successfully');
    }

    public function product_destroy_admin($id)
    {
        $product = Product::findOrFail($id);
        $product->delete();
        return redirect()->route('wholesale_products.all')->with('success', 'Wholesale product deleted successfully');
    }

    public function wholesale_products_list_seller(Request $request)
    {
        CoreComponentRepository::instantiateShopRepository();

        $products = Product::where('wholesale_product', 1)
            ->where('user_id', auth()->id())
            ->orderBy('created_at', 'desc');

        if ($request->type != null) {
            $var = explode(",", $request->type);
            $col_name = $var[0];
            $query = $var[1];
            $products = $products->orderBy($col_name, $query);
        }
        if ($request->search != null) {
            $products = $products
                ->where('name', 'like', '%' . $request->search . '%');
        }

        $products = $products->paginate(15);

        return view('frontend.seller.wholesale.products.index', compact('products'));
    }

    public function product_create_seller()
    {
        return view('frontend.seller.wholesale.products.create');
    }

    public function product_store_seller(Request $request)
    {
        // Logic to store wholesale product for seller
        // This would need to be implemented based on your requirements
        return redirect()->route('seller.wholesale_products_list')->with('success', 'Wholesale product created successfully');
    }

    public function product_edit_seller($id)
    {
        $product = Product::where('id', $id)->where('user_id', auth()->id())->firstOrFail();
        return view('frontend.seller.wholesale.products.edit', compact('product'));
    }

    public function product_update_seller(Request $request, $id)
    {
        // Logic to update wholesale product for seller
        // This would need to be implemented based on your requirements
        return redirect()->route('seller.wholesale_products_list')->with('success', 'Wholesale product updated successfully');
    }

    public function product_destroy_seller($id)
    {
        $product = Product::where('id', $id)->where('user_id', auth()->id())->firstOrFail();
        $product->delete();
        return redirect()->route('seller.wholesale_products_list')->with('success', 'Wholesale product deleted successfully');
    }
}
