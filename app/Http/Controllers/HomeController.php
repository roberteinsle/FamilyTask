<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Modules\ModuleRegistry;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/** Home page: a small dashboard built from the widgets of the active modules. */
class HomeController extends Controller
{
    public function __invoke(Request $request, ModuleRegistry $modules): View|RedirectResponse
    {
        /** @var User $user */
        $user = $request->user();
        $member = $user->member()->with('family')->first();

        if ($member === null) {
            return redirect()->route('family.create');
        }

        $widgets = [];
        foreach ($modules->homeWidgets() as $widget) {
            $widgets[] = ['view' => $widget->view(), 'data' => $widget->data($member)];
        }

        return view('home', [
            'me' => $member,
            'family' => $member->family,
            'widgets' => $widgets,
        ]);
    }
}
