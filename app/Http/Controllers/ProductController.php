<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Carbon\Carbon;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        // dd('helo');
        $today = Carbon::now()->toDateString();
        $weekday = Carbon::now()->format('D');

        $products = Product::with('sizes')->get();
        // filter products based on scheduled days and date range
        $filtered = $products->filter(function ($product) use ($today, $weekday) {

            //If product not schedulable also want show
            if (!$product->is_schedulable) {
                return true;
            }
            //convert allowed_days JSON into array
            $allowedDays = json_decode($product->allowed_days, true);

            //check date range in between start_date and end_date with today 
            $inDateRange = ($today >= $product->start_date && $today <= $product->end_date);

            //check weekday the allowed days for showing 
            $dayMatch = in_array($weekday, $allowedDays);

            return $inDateRange && $dayMatch;
        });

        return response()->json($filtered->values());
            
        }
}
