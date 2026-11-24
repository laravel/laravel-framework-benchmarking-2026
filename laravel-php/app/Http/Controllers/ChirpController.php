<?php

namespace App\Http\Controllers;

use App\Http\Resources\ChirpResource;
use App\Models\Chirp;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class ChirpController extends Controller
{
    public function index(): AnonymousResourceCollection
    {
        return ChirpResource::collection(
            Chirp::with('author')->orderByDesc('id')->paginate(50)
        );
    }

    public function show(Chirp $chirp): ChirpResource
    {
        return new ChirpResource($chirp->load('author'));
    }
}
