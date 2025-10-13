<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;

class FrontendController extends Controller
{
    /**
     * Retrieves the view for the index page of the frontend.
     *
     * @return \Illuminate\Contracts\View\View
     */
    public function index()
    {
        return view('frontend.index');
    }

    /**
     * Show books browsing page
     *
     * @return \Illuminate\Contracts\View\View
     */
    public function books()
    {
        return view('frontend.books.index');
    }

    /**
     * Show reviews page
     *
     * @return \Illuminate\Contracts\View\View
     */
    public function reviews()
    {
        return view('frontend.reviews.index');
    }

    /**
     * Show about page
     *
     * @return \Illuminate\Contracts\View\View
     */
    public function about()
    {
        return view('frontend.about');
    }

    /**
     * Show contact page
     *
     * @return \Illuminate\Contracts\View\View
     */
    public function contact()
    {
        return view('frontend.contact');
    }


    public function faq()
    {
        return view('frontend.faq');
    }

    /**
     * Show communities page
     *
     * @return \Illuminate\Contracts\View\View
     */
    public function communities()
    {
        return view('frontend.communities.index');
    }
}
