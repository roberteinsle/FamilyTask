<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\FamilyRequest;
use App\Http\Resources\FamilyResource;
use App\Models\User;
use App\Services\Family\FamilyService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class FamilyController extends Controller
{
    public function __construct(private FamilyService $families) {}

    public function show(Request $request): FamilyResource
    {
        /** @var User $user */
        $user = $request->user();

        return new FamilyResource($this->families->memberOf($user)->family);
    }

    public function store(FamilyRequest $request): JsonResponse
    {
        /** @var User $user */
        $user = $request->user();
        $family = $this->families->create($user, $request->string('family_name')->toString(), $request->string('name')->toString());

        return (new FamilyResource($family))->response()->setStatusCode(201);
    }

    public function update(Request $request): FamilyResource
    {
        $data = $request->validate(['name' => ['required', 'string', 'max:100']]);

        /** @var User $user */
        $user = $request->user();

        return new FamilyResource($this->families->rename($user, $data['name']));
    }
}
