@extends('layouts.app')

@section('content')
<section class="py-16 bg-gray-50">
    <div class="max-w-6xl mx-auto px-6">
        <h1 class="text-3xl md:text-4xl font-bold mb-4">Career</h1>
        <p class="text-gray-700 mb-6">
            Rudra Grow Food Products Ltd offers opportunities for talented professionals who want to grow in the
            natural food ingredients industry, across production, quality, R&amp;D, sales and administration.
        </p>

        <div class="grid md:grid-cols-2 gap-8">
            <div class="bg-white rounded-xl shadow p-6">
                <h2 class="text-lg font-semibold mb-3">Work With Us</h2>
                <p class="text-sm text-gray-700 mb-3">
                    The company encourages a culture of learning, innovation and teamwork, with exposure to
                    international customers and modern processing technologies.
                </p>
                <p class="text-sm text-gray-700">
                    If you are passionate about food ingredients and want to build a long-term career,
                    Rudra Grow can provide the right platform.
                </p>
            </div>

            <div class="bg-white rounded-xl shadow p-6">
                <h2 class="text-lg font-semibold mb-3">Send Your Resume</h2>
                <p class="text-sm text-gray-700 mb-3">
                    Interested candidates can email their resume to the HR department with the desired
                    position in the subject line.
                </p>
                <p class="text-sm text-gray-700 mb-1">
                    Email: <span class="font-semibold">hr@example.com</span>
                </p>
                <p class="text-xs text-gray-500">
                    (Replace with your actual HR email address.)
                </p>
            </div>
        </div>
    </div>
</section>
@endsection
