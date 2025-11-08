<?php

namespace App\Http\Controllers;

class HomeController extends Controller
{
    public function index()
    {
        return view('pages.app.home');
    }

    public function todoDetail()
    {
        return view('pages.app.transactions.detail');
    }

    public function transactionDetail()
    {
        return view('pages.app.transactions.detail');
    }
}
