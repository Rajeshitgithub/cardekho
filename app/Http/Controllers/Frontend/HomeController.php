<?php

namespace App\Http\Controllers\Frontend;

use App\Models\Banner;
use App\Models\Vehicle;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class HomeController extends Controller
{
   public function index()
{
    $bannerData = Banner::get();

    $suvData = Vehicle::where('body_type', 'suv')->get();
    $hatchback = Vehicle::where('body_type', 'hatchback')->get();

    $sedanVehicles = Vehicle::where('body_type', 'Sedan')->get();
    $muvVehicles = Vehicle::where('body_type', 'MUV')->get();
    $luxuryVehicles = Vehicle::where('body_type', 'Luxury')->get();

    $latest = Vehicle::where('status', 'latest')->get();

    return view('frontend.page.home', compact(
        'bannerData',
        'suvData',
        'hatchback',
        'sedanVehicles',
        'muvVehicles',
        'luxuryVehicles',
        'latest'
    ));
}



}
