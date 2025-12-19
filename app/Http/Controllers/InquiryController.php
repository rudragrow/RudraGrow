<?php

namespace App\Http\Controllers;

use App\Models\Inquiry;
use Illuminate\Http\Request;

class InquiryController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'name'    => 'required|string|max:255',
            'email'   => 'required|email',
            'company' => 'nullable|string|max:255',
            'message' => 'required|string|max:2000',
        ]);

        Inquiry::create($data);

        return back()->with('success', 'Thank you! We will contact you shortly.');
    }
}

