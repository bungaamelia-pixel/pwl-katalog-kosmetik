<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCosmeticRequest;
use App\Http\Requests\UpdateCosmeticRequest;
use App\Http\Resources\CosmeticResource;
use App\Models\Cosmetic;

class CosmeticController extends Controller
{
    public function index()
    {
        return CosmeticResource::collection(Cosmetic::latest('id')->get());
    }

    public function show(Cosmetic $cosmetic)
    {
        return new CosmeticResource($cosmetic);
    }

    public function store(StoreCosmeticRequest $request)
    {
        $cosmetic = Cosmetic::create($request->validated());

        return (new CosmeticResource($cosmetic))->response()->setStatusCode(201);
    }

    public function update(UpdateCosmeticRequest $request, Cosmetic $cosmetic)
    {
        $cosmetic->update($request->validated());

        return new CosmeticResource($cosmetic);
    }

    public function destroy(Cosmetic $cosmetic)
    {
        $cosmetic->delete();

        return response()->noContent(); // 204
    }
}