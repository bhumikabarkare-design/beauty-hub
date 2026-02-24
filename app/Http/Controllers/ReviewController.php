<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Review;
use App\Models\Product;


class ReviewController extends Controller
{
    public function store(Request $request, $productId)
    {
    $request->validate([
        'rating' => 'required|integer|min:1|max:5',
        'review' => 'required',
        'image'  => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
    ]);

    $imageName = null;

    if($request->hasFile('image')) {
        $image = $request->file('image');
        $imageName = time().'_'.$image->getClientOriginalName();
        $image->move(public_path('uploads/reviews'), $imageName);
    }

    \App\Models\Review::create([
        'user_id' => auth()->id(),
        'product_id' => $productId,
        'rating' => $request->rating,
        'review' => $request->review,
        'image' => $imageName
    ]);

    return back()->with('success','Review Added!');
    }
}
