<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Testimonial;

class AdminTestimonialController extends Controller
{
    public function index()
    {
        $testimonials = Testimonial::with([
            'user',
            'product'
        ])->latest()->get();

        return view(
            'admin.testimonials.index',
            compact('testimonials')
        );
    }

    public function approve(Testimonial $testimonial)
    {
        $testimonial->update([
            'status' => 'approved'
        ]);

        return back()
            ->with('success','Testimoni berhasil disetujui.');
    }

    public function reject(Testimonial $testimonial)
    {
        $testimonial->update([
            'status' => 'rejected'
        ]);

        return back()
            ->with('success','Testimoni berhasil ditolak.');
    }
}