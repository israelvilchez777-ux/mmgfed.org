<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Carbon\Carbon;

class CoopInquiriesController extends Controller
{
    public function store(Request $request)
    {
        try {
            // Validate request
            $validated = $request->validate([
                'name'      => 'required|string|max:255',
                'email'     => 'required|email|max:255',
                'regno'     => 'nullable|string|max:255',
                'address'   => 'nullable|string|max:500',
                'contactp'  => 'nullable|string|max:255',
                'contactn'  => 'nullable|string|max:50',
            ]);

            // Insert into DB (Eloquent or Query Builder)
            DB::table('CoopInquiries')->insert([
                'Name'       => $validated['name'],
                'Email'      => $validated['email'],
                'RegNo'      => $validated['regno'],
                'Address'    => $validated['address'],
                'ContactP'   => $validated['contactp'],
                'ContactN'   => $validated['contactn'],
                'CreatedAt'  => Carbon::now(),
            ]);

            // Send email to admin
            Mail::send([], [], function ($message) use ($validated) {
                $message->to('civ@mmgphil.org')
                    ->subject('New Hospital Cooperative Inquiry')
                    ->setBody("
                        <html><body>
                            <h2>New Inquiry</h2>
                            <p><strong>Name:</strong> {$validated['name']}</p>
                            <p><strong>Email:</strong> {$validated['email']}</p>
                            <p><strong>RegNo:</strong> {$validated['regno']}</p>
                            <p><strong>Address:</strong> {$validated['address']}</p>
                            <p><strong>Contact Person:</strong> {$validated['contactp']}</p>
                            <p><strong>Contact Number:</strong> {$validated['contactn']}</p>
                        </body></html>", 'text/html');
            });

            // Send reply to inquirer
            Mail::send([], [], function ($message) use ($validated) {
                $message->to($validated['email'])
                    ->from('yaelvilchez7@gmail.com', 'MMG Federation')
                    ->subject('Thank you for your inquiry')
                    ->setBody("
                        <html><body>
                            Hi {$validated['name']},<br>
                            Thank you for your inquiry. We will get back to you soon.<br><br>
                            - MMG Federation
                        </body></html>", 'text/html');
            });

            return redirect()->back()->with([
                'ShowToast' => true,
                'Message'   => '✅ Inquiry saved and email sent successfully!'
            ]);

        } catch (\Exception $e) {
            return redirect()->back()->with([
                'ShowToast' => true,
                'Message'   => '❌ Error: ' . $e->getMessage()
            ]);
        }
    }
}
