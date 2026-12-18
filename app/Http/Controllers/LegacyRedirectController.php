<?php

namespace App\Http\Controllers;

use App\Support\LegacyUrl;
use Illuminate\Http\Request;

/** 301-redirects every URL of the old Gnuboard site to its new address. */
class LegacyRedirectController extends Controller
{
    public function __invoke(Request $request)
    {
        $target = LegacyUrl::resolve($request->path(), $request->query());

        abort_if($target === null, 404);

        return redirect($target, 301);
    }
}
