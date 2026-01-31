<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    
    //Fonction index
    public function index(){
        $titrePage = "Accueil";
        return view('pages.index', compact('titrePage'));
    }

    //Fonction services
    public function services(){
        $titrePage = "Services";
        return view('pages.services', compact('titrePage'));
    }

    //Fonction actualites
    public function actualites(){
        $titrePage = "Actualités";
        return view('pages.actualites', compact('titrePage'));
    }

    //Fonction a-propos
    public function apropos(){
        $titrePage = "A Propos";
        return view('pages.a-propos', compact('titrePage'));
    }

    //Fonction contact
    public function contact(){
        $titrePage = "Contact";
        return view('pages.contact', compact('titrePage'));
    }
}
