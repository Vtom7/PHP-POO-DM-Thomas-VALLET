<?php

namespace App\Controllers;

use App\Controllers\AbstractController;
use App\Http\Request;
use App\Http\Response;

class HomeController extends AbstractController
{
    public function index(): Response
    {
        return new Response('Hello HomeController');
    }
}

?>