<?php
namespace App\Http\Controllers;

use App\Models\HomepageBanner;
use Inertia\Inertia;

class PublicPageController extends Controller
{
    public function home()
    {
        $homepageBanners = HomepageBanner::with(['media'])->get();

        return Inertia::render('Home/Index', [
            'homepageBanners' => $homepageBanners
        ]);
    }
}
