<?php

namespace App\Http\Controllers;

use Takshak\Adash\Models\Page;

class HomeController extends Controller
{
    public function index()
    {
        $pages = Page::active()->get();

        return view('home', compact('pages'));
    }

    public function show(string $slug)
    {
        $page = Page::active()->where('slug', $slug)->firstOrFail();

        return view('pages.show', compact('page'));
    }

    public function dashboard()
    {
        if (auth()->user()->roles->contains('name', 'admin')) {
            return redirect()->route('admin.dashboard');
        } else {
            return redirect()->route('user.dashboard');
        }
    }
}
