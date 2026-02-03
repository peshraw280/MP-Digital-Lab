<?php

namespace App\Http\Controllers;

use App\Models\HeroSection;
use App\Models\Work;
use App\Models\Service;
use App\Models\AboutSection;
use App\Models\AboutReason;
use App\Models\Client;
use App\Models\Portfolio;
use App\Models\Contact;

class HomeController extends Controller
{
    public function index()
    {
        $hero = HeroSection::first();
        $works = Work::all();
        $services = Service::all();
        $aboutSection = AboutSection::first();
        $aboutReasons = AboutReason::all();
        $clients = Client::all(); // fetch clients
        $portfolios = Portfolio::all(); // <-- NEW
         $contact = Contact::first();
         

       return view('home', compact(
            'hero', 
            'works', 
            'services', 
            'aboutSection', 
            'aboutReasons', 
            'clients', 
            'portfolios', 
            'contact'
        ));
    }
}
