<?php

namespace App\Controllers;

use App\Framework\View;

class HomeController
{
    public function home(): void
    {
        View::render('home/index', ['title' => 'Home']);
    }
}