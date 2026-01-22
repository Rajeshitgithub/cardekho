<?php
namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\CarLead;

class CarLeadController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'name'      => 'required|string|max:100',
            'phone'     => 'required|digits_between:10,12',
            'email'     => 'required|email',
            'budget'    => 'nullable|string',
            'body_type' => 'nullable|string',
            'brand'     => 'nullable|string',
            'model'     => 'nullable|string',
        ]);

        CarLead::create($request->only([
            'name',
            'phone',
            'email',
            'budget',
            'body_type',
            'brand',
            'model',
        ]));

        return back()->with('success', 'Submitted successfully!');
    }
}
