<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\SakuBook;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SakuBookController extends Controller
{
    public function getSakuBookByUser()
    {
        // $user = Auth::user();

        // $sakuBook = SakuBook::where('user_id', $user->id)->first();

        // if (!$sakuBook) {
        //     return response()->json([
        //         'success' => false,
        //         'message' => 'Saku Book not found for the logged in user',
        //         'data' => $sakuBook
        //     ], 404);
        // }
        $sakuBook = SakuBook::all();

        return response()->json([
            'success' => true,
            'message' => 'Get saku book list successfully',
            'data' => $sakuBook
        ], 200);
    }
}
