<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Chirp;
use Hypervel\Http\Request;

final class ChirpController extends Controller
{
    public function index(Request $request)
    {
        $page = max(1, (int) $request->input('page', 1));
        $chirps = Chirp::query()->with('author')->orderByDesc('id')->paginate(50, ['*'], 'page', $page);

        return response()->json($chirps)->header('Vary', 'Accept-Encoding');
    }

    public function show(int $id)
    {
        $chirp = Chirp::query()->with('author')->find($id);

        return response()->json($chirp ?? ['message' => 'Not found'], $chirp ? 200 : 404)
            ->header('Vary', 'Accept-Encoding');
    }
}
