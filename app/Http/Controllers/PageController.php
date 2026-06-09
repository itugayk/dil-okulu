<?php

namespace App\Http\Controllers;

use App\Models\BlogPost;
use App\Models\Instructor;
use App\Models\Package;
use App\Models\Program;
use App\Models\Testimonial;

class PageController extends Controller
{
    public function home()
    {
        return view('pages.home', [
            'featuredPrograms' => Program::active()->where('is_featured', true)->orderBy('sort_order')->get(),
            'packages' => Package::active()->orderBy('sort_order')->get(),
            'instructors' => Instructor::active()->orderBy('sort_order')->take(4)->get(),
            'testimonials' => Testimonial::active()->where('is_featured', true)->orderBy('sort_order')->take(3)->get(),
            'posts' => BlogPost::published()->latest('published_at')->take(3)->get(),
        ]);
    }

    public function programs()
    {
        return view('pages.programs', [
            'programs' => Program::active()->orderBy('sort_order')->get()->groupBy('language'),
        ]);
    }

    public function packages()
    {
        return view('pages.packages', [
            'packages' => Package::active()->orderBy('sort_order')->get(),
        ]);
    }

    public function levelTest()
    {
        return view('pages.level-test');
    }

    public function instructors()
    {
        return view('pages.instructors', [
            'instructors' => Instructor::active()->orderBy('sort_order')->get(),
        ]);
    }

    public function testimonials()
    {
        return view('pages.testimonials', [
            'testimonials' => Testimonial::active()->orderBy('sort_order')->get(),
        ]);
    }

    public function blog()
    {
        return view('pages.blog', [
            'posts' => BlogPost::published()->latest('published_at')->paginate(9),
        ]);
    }

    public function blogShow(BlogPost $post)
    {
        abort_unless($post->is_published, 404);

        return view('pages.blog-show', [
            'post' => $post,
            'related' => BlogPost::published()->where('id', '!=', $post->id)->latest('published_at')->take(3)->get(),
        ]);
    }

    public function register()
    {
        return view('pages.register');
    }

    public function contact()
    {
        return view('pages.contact');
    }
}
