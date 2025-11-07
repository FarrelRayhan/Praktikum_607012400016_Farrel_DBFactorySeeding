<?php
namespace App\Http\Controllers;

use App\Models\Perpustakaan;
use Illuminate\Http\Request;

class PerpustakaanController extends Controller
{
    public function index()
    {
        $data = Perpustakaan::with('bukus')->get();
        return response()->json($data);
    }

    public function show($id)
    {
        $data = Perpustakaan::with('bukus')->findOrFail($id);
        return response()->json($data);
    }
}
