<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HomeController extends Controller
{
    /** Days a done task stays visible on the home page. */
    public const DONE_VISIBLE_DAYS = 7;

    public function __invoke(Request $request): View|RedirectResponse
    {
        /** @var User $user */
        $user = $request->user();
        $member = $user->member()->with('family')->first();

        if ($member === null) {
            return redirect()->route('family.create');
        }

        $tasks = $member->family->tasks()->with(['assignee', 'creator', 'completer']);

        return view('home', [
            'me' => $member,
            'family' => $member->family,
            'members' => $member->family->members()->orderBy('name')->get(),
            'openTasks' => (clone $tasks)->whereNull('completed_at')
                ->orderByRaw('due_on is null')->orderBy('due_on')->orderBy('created_at')->get(),
            'doneTasks' => (clone $tasks)->where('completed_at', '>=', now()->subDays(self::DONE_VISIBLE_DAYS))
                ->latest('completed_at')->get(),
        ]);
    }
}
