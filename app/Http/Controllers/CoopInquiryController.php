<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CoopInquiry;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
class CoopInquiryController extends Controller
{

public function store(Request $request)
{
    // 1️⃣ Validate input
    $validated = $request->validate([
        'HosName'      => 'required|string|max:255',
        'Email'     => 'required|email|max:255',
        'RegNo'     => 'nullable|string|max:255',
        'Address'   => 'nullable|string|max:255',
        'ContactP'  => 'nullable|string|max:255',
        'ContactN'  => 'nullable|string|max:255',
    ]);

    // 2️⃣ Save to database
    $id = DB::table('coopinquiries')->insertGetId([
        'HosName'      => $validated['HosName'],
        'Email'     => $validated['Email'],
        'RegNo'     => $validated['RegNo'] ?? '',
        'Address'   => $validated['Address'] ?? '',
        'ContactP'  => $validated['ContactP'] ?? '',
        'ContactN'  => $validated['ContactN'] ?? '',
    ]);

    // 3️⃣ Send email notification to YOU
    Mail::raw(
        "📌 New Inquiry Received\n\n" .
        "HosName: {$validated['HosName']}\n" .
        "Email: {$validated['Email']}\n" .
        "Reg No: {$validated['RegNo']}\n" .
        "Address: {$validated['Address']}\n" .
        "Contact Person: {$validated['ContactP']}\n" .
        "Contact Number: {$validated['ContactN']}\n",
        function ($message) {
            $message->to('medicalmissiongroupfederation@gmail.com')
                    ->subject('New Inquiry Notification');
        }
    );

    // 4️⃣ Send auto-response to the inquirer
    Mail::raw(
        "Dear {$validated['HosName']},\n\n" .
        "Thank you for reaching out to us. We have received your inquiry and will respond as soon as possible.\n\n" .
        "Best regards,\nMedical Mission Group Federation",
        function ($message) use ($validated) {
            $message->to($validated['Email'])
                    ->subject('We have received your inquiry');
        }
    );

    return redirect()->back()->with('success', 'Your inquiry has been sent successfully!');
}
}
