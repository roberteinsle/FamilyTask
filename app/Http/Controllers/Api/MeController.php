<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\FamilyResource;
use App\Http\Resources\MemberResource;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class MeController extends Controller
{
    public function __invoke(Request $request): JsonResponse
    {
        /** @var User $user */
        $user = $request->user();
        $member = $user->member()->with('family')->first();

        return response()->json([
            'data' => [
                'email' => $user->email,
                'locale' => $user->locale,
                'member' => $member ? new MemberResource($member) : null,
                'family' => $member ? new FamilyResource($member->family) : null,
            ],
        ]);
    }
}
