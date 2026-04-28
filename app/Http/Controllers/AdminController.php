<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;

class AdminController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        //
        if ($request->ajax()) {
            $products = Product::get();
            return DataTables::of($products)
                ->addIndexColumn()
                ->make(true);
        }
        return view('layouts.admin.admin_product');
    }

    /**
     * Show the form for creating a new resource.
     */

    public function category(Request $request){
        if ($request->ajax()) {
            $category = Category::get();
            return DataTables::of($category)
                ->addIndexColumn()
                ->make(true);
        }
        return view('layouts.admin.categories');
    }

    public function lowStock(Request $request){
        if ($request->ajax()) {
            $category = Category::where('current_stock','<','10');
            return DataTables::of($category)
                ->addIndexColumn()
                ->make(true);
        }
        return view('layouts.admin.low_stock_products');
    }
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
