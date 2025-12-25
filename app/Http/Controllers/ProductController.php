<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use App\Services\SearchService;
class ProductController extends Controller
{
    public function index(Request $request)
{
    $query = Product::query();
    $search = new SearchService($query, $request);

    $perPage = $request->input('per_page', 10);

    return $search->apply()->paginate($perPage);
}

}
