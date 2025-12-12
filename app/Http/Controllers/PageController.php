<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class PageController extends Controller
{
    public function home()
    {
        return view('home');
    }
    public function login()
    {
        return view('login');
    }
     public function signin()
    {
        return view('signin');
    }
     public function signinnext()
    {
        return view('signinnext');
    }
     public function forgotpass()
    {
        return view('forgotpass');
    }
     public function otpsent()
    {
        return view('otpsent');
    }
    public function dashboard()
    {
        return view('dashboard');
    }
    public function dashstudent()
    {
        return view('dashstudent');
    }
     public function announcements()
    {
        return view('announcements_studs');
    }
     public function announcements_studs()
    {
        return view('announcements');
    }
     public function announcepost_students()
    {
        return view('announcepost_students');
    }
     public function announcepost()
    {
        return view('announcepost');
    }
    public function reportsadmin()
    {
        return view('reportsadmin');
    }
    public function reportstudents()
    {
        return view('reportstudents');
    }
    public function reportsadmin1()
    {
        return view('reportsadmin1');
    }
    public function reportsadmin2()
    {
        return view('reportsadmin2');
    }
    public function notes() 
    {
        $notes = \App\Models\Note::all();
        return view('notes', compact('notes'));
    }
    public function reportsadmin3()
    {
        return view('reportsadmin3');
    }
    public function reportsadmin5()
    {
        return view('reportsadmin5');
    }
    public function reportsadmin6()
    {
        return view('reportsadmin6');
    }
    public function reportsadmin7()
    {
        return view('reportsadmin7');
    }
    public function reportsadmin8()
    {
        return view('reportsadmin8');
    }
     public function reportsstudents8()
    {
        return view('reportsstudents8');
    }
    public function settingsadminmain()
    {
        return view('settingstudentsmain');
    }
    public function settingstudentsmain()
    {
        return view('settingsadminmain');
    }
    public function settingsadmin1()
    {
        return view('settingsadmin1');
    }
    public function settingstudent1()
    {
        return view('settingstudent1');
    }
    public function submissionadmin1()
    {
        return view('submissionadmin1');
    }
}