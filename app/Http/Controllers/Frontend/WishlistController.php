<?php

namespace App\Http\Controllers\Frontend;

use App\Models\User;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class WishlistController extends Controller
{
    /**add wishlist */
    public function addwishlist(Request $request)
    {
        if (Auth::check()) {
            $exists = DB::table('wishlist')->where('user_id', Auth::id())->where('model_id', $request->id)->exists();
            if ($exists) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'already on your wishlist'
                ]);
            }

            DB::table('wishlist')->insert([
                'user_id' => Auth::id(),
                'model_type' => Product::class,
                'model_id' => $request->id,
                'collection_name' => 'default',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            return response()->json([
                'status' => 'success',
                'message' => 'Wishlist added success'
            ]);
        } else {
            return response()->json([
                'status' => 'error',
                'message' => 'Please login your account'
            ]);
        }
    }
}
