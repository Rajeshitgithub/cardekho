<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Vehicle;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Yajra\DataTables\Facades\DataTables;

class ModelController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $data = Vehicle::get();

        return view('admin.page.model.index', compact('data'));
    }
    public function create()
    {
        return view('admin.page.model.create');
    }
    /**
     * Store a newly created resource in storage.
     */


    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name'              => 'required|string|max:255|unique:vehicles,name',
            'status'            => 'nullable|in:upcoming,latest,popular',
            'body_type'         => 'nullable|string|max:255',
            'meta_title'        => 'nullable|string|max:255',
            'meta_keywords'     => 'nullable|string',
            'meta_description'  => 'nullable|string',
            'description'       => 'nullable|string',
            'launch_year'       => 'nullable|integer|min:1900|max:' . (date('Y') + 5),
            'image'             => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'min_price'         => 'nullable|numeric|min:0',
            'max_price'         => 'nullable|numeric|gt:min_price',
        ], [
            'max_price.gt' => 'Maximum price must be greater than minimum price',
        ]);

        if ($validator->fails()) {
            return redirect()
                ->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            $data = $request->except('image');

            // Checkbox handling (VERY IMPORTANT)
            $data['is_featured'] = $request->has('is_featured');
            $data['is_active']   = $request->has('is_active');

            // Slug
            $data['slug'] = Str::slug($request->name);

            // Image Upload
            if ($request->hasFile('image')) {
                $image = $request->file('image');
                $imageName = time() . '_' . Str::slug($request->name) . '.' . $image->getClientOriginalExtension();
                $data['image'] = $image->storeAs('vehicles', $imageName, 'public');
            }

            Vehicle::create($data);

            return redirect()
                ->route('vehicles.index')
                ->with('success', 'Vehicle model created successfully');
        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->with('error', 'Something went wrong: ' . $e->getMessage());
        }
    }


    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $vehicle = Vehicle::findOrFail($id);
        return view('admin.page.model.edit', compact('vehicle'));
    }


    /**
     * Update the specified resource in storage.
     */


    public function update(Request $request, $id)
    {
        $vehicle = Vehicle::findOrFail($id);

        $request->validate([
            'name'              => 'required|string|max:255|unique:vehicles,name,' . $vehicle->id,
            'status'            => 'nullable|in:upcoming,latest,popular',
            'body_type'         => 'nullable|string|max:255',
            'meta_title'        => 'nullable|string|max:255',
            'meta_keywords'     => 'nullable|string',
            'meta_description'  => 'nullable|string',
            'description'       => 'nullable|string',
            'launch_year'       => 'nullable|integer|min:1900|max:' . (date('Y') + 5),
            'image'             => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'min_price'         => 'nullable|numeric|min:0',
            'max_price'         => 'nullable|numeric|gt:min_price',
        ], [
            'max_price.gt' => 'Maximum price must be greater than minimum price',
        ]);

        $data = $request->except('image');

        // Checkbox handling
        $data['is_featured'] = $request->has('is_featured');
        $data['is_active']   = $request->has('is_active');

        // Update slug if name changed
        if ($vehicle->name !== $request->name) {
            $data['slug'] = Str::slug($request->name);
        }

        // Image update
        if ($request->hasFile('image')) {

            // Delete old image
            if ($vehicle->image && Storage::disk('public')->exists($vehicle->image)) {
                Storage::disk('public')->delete($vehicle->image);
            }

            $image = $request->file('image');
            $imageName = time() . '_' . Str::slug($request->name) . '.' . $image->getClientOriginalExtension();
            $data['image'] = $image->storeAs('vehicles', $imageName, 'public');
        }

        $vehicle->update($data);

        return redirect()
            ->route('vehicles.index')
            ->with('success', 'Vehicle model updated successfully');
    }


    /**
     * Remove the specified resource from storage.
     */


    public function destroy($id)
    {
        try {
            $vehicle = Vehicle::findOrFail($id);

            // Delete image if exists
            if ($vehicle->image && Storage::disk('public')->exists($vehicle->image)) {
                Storage::disk('public')->delete($vehicle->image);
            }

            $vehicle->delete();

            return redirect()
                ->route('vehicles.index')
                ->with('success', 'Vehicle model deleted successfully');
        } catch (\Exception $e) {
            return redirect()
                ->route('vehicles.index')
                ->with('error', 'Failed to delete vehicle: ' . $e->getMessage());
        }
    }
}
