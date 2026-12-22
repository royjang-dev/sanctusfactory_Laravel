<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;
use Symfony\Component\HttpFoundation\Response;

/**
 * Picks the public site theme: "classic" (Phase 1, the old Gnuboard look) or "modern" (Phase 2).
 * The default comes from the "theme" setting; ?theme=modern / ?theme=classic previews the other one
 * for the rest of the visit. Modern views live in resources/views/modern and override classic views
 * with the same name; anything not redesigned yet falls back to the classic view.
 */
class UseSiteTheme
{
    public const THEMES = ['classic', 'modern'];

    public function handle(Request $request, Closure $next): Response
    {
        if (in_array($request->query('theme'), self::THEMES, true)) {
            $request->session()->put('theme', $request->query('theme'));
        }

        $theme = $request->session()->get('theme') ?? $this->defaultTheme();
        if (! in_array($theme, self::THEMES, true)) {
            $theme = 'classic';
        }

        $finder = View::getFinder();
        $modern = resource_path('views/modern');
        $paths = array_values(array_diff($finder->getPaths(), [$modern]));
        $finder->setPaths($theme === 'modern' ? [$modern, ...$paths] : $paths);
        $finder->flush();
        View::share('theme', $theme);

        return $next($request);
    }

    private function defaultTheme(): string
    {
        try {
            return setting('theme')['public'] ?? 'classic';
        } catch (QueryException) {
            return 'classic'; // database not migrated yet
        }
    }
}
