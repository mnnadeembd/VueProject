<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Vendor;
use Illuminate\Http\Request;

class VendorController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $vendors = Vendor::all();
        return response()->json(compact('vendors'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try {
            $vendor = Vendor::create($request->all());
            return response()->json($request->all());
        } catch (\Throwable $th) {
            return response()->json($th->getMessage());
        }
    }
    /**
     * Display the specified resource.
     */

    public function show($id)
    {
        return response()->json(
            Vendor::find($id)
        );
    }
    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        try {
            $vendor = Vendor::find($id);
            $vendor->name = $request->vendor['name'];
            $vendor->email = $request->vendor['email'];
            $vendor->phone = $request->vendor['phone'];
            $vendor->address = $request->vendor['address'];
            $vendor->save();
        } catch (\Throwable $th) {
            return response()->json(["err" => $th->getMessage()], 200);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $vendor = Vendor::find($id);
        if (!$vendor) {
            return response()->json(['message' => 'Vendor not found'], 404);
        }
        $vendor->delete();
        return response()->json(["success" => "Vendor deleted successfully."], 200);
    }
}
