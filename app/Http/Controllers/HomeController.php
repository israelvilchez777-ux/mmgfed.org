<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;

class HomeController extends Controller
{
    public function index()    { return view('welcome'); }
    public function about()    { return view('about'); }
    public function board()    { return view('board'); }
    public function fedcis()   { return view('fedcis'); }
    public function scm()      { return view('scm'); }
    public function members()  { return view('members'); }
    public function cmm()      { return view('cmm'); }
    public function ws()       { return view('ws'); }
    public function contact()  { return view('contact'); }

    //controller for members chapter
    public function mmgecc(){return view('pages.members.chapters.mmgecc');}
    public function bohol(){return view('pages.members.chapters.bohol');}
    public function rodiagan(){return view('pages.members.chapters.rodiagan');}
    public function smmg(){return view('pages.members.chapters.smmg');}
    public function aklan(){return view('pages.members.chapters.aklan');}
    public function mcdc(){return view('pages.members.chapters.mcdc');}
    public function bmmg(){return view('pages.members.chapters.bmmg');}
    public function specialty(){return view('pages.members.chapters.specialty');}
    public function bislig(){return view('pages.members.chapters.bislig');}
    public function camsur(){return view('pages.members.chapters.camsur');}
    public function metrodocs(){return view('pages.members.chapters.metrodocs');}
    public function mission(){return view('pages.members.chapters.mission');}
    public function qatar(){return view('pages.members.chapters.qatar');}
    public function qmmg(){return view('pages.members.chapters.qmmg');}
    public function pmmg(){return view('pages.members.chapters.pmmg');}
    public function mmmg(){return view('pages.members.chapters.mmmg');}
    public function zmmg(){return view('pages.members.chapters.zmmg');}
    public function cmmg(){return view('pages.members.chapters.cmmg');}
    public function tagum(){return view('pages.members.chapters.tagum');}
    public function dipolog(){return view('pages.members.chapters.dipolog');}
    public function bupharco(){return view('pages.members.chapters.bupharco');}
    public function albay(){return view('pages.members.chapters.albay');}
    public function pangasinan(){return view('pages.members.chapters.pangasinan');}

    //SCM
    public function products(){return view('pages.scm.products.pro');}


    //Services
    public function magis(){return view('pages.softwares.magis');}
    public function hrms(){return view('pages.softwares.hrms');}
    public function sihay(){return view('pages.softwares.sihay');}
    public function ekunsulta(){return view('pages.softwares.ekunsulta');}
     public function emr(){return view('pages.softwares.epr');}

    //Feedback email receiver and reply
    public function sendFeedback(Request $request)
    {
        $request->validate([
            'Name' => 'required|string|max:255',
            'Email' => 'required|email',
            'Message' => 'required|string',
        ]);

        try {
            $data = [
                'name' => $request->input('Name'),
                'email' => $request->input('Email'),
                'messageContent' => $request->input('Message'),
            ];

            // Send to admin
            Mail::raw("Name: {$data['name']}\nEmail: {$data['email']}\nMessage: {$data['messageContent']}", function ($message) use ($data) {
                $message->from($data['email']);
                $message->to('yaelvilchez7@gmail.com');
                $message->subject('New Feedback from Website');
            });

            // Reply to sender
            Mail::raw("Hello {$data['name']},\n\nThank you for your feedback! We have received your message:\n\n{$data['messageContent']}\n\nWe will get back to you soon.\n\nBest regards,\nYour Website Team", function ($message) use ($data) {
                $message->to($data['email']);
                $message->subject('Thank you for your feedback');
            });

            if ($request->ajax()) {
                return response()->json(['success' => true]);
            }

            Session::flash('success', 'Thank you! Your feedback has been sent successfully.');
        } catch (\Exception $e) {
            Log::error('Feedback send error: ' . $e->getMessage());

            if ($request->ajax()) {
                return response()->json(['success' => false, 'error' => $e->getMessage()], 500);
            }

            Session::flash('error', 'Error sending feedback: ' . $e->getMessage());
        }

        return redirect()->route('home');
    }}

