<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Testimonial;
use Illuminate\Http\Request;

class TestimonialController extends Controller
{
    public function index(Request $request)
    {
        $testimonials = Testimonial::with(['user', 'product'])
            ->latest()
            ->paginate(10);

        $query = Testimonial::with('user')->latest();
    
        if ($request->has('status') && in_array($request->status, ['pending', 'approved', 'rejected'])) {
            $query->where('status', $request->status);
        }
        
        $testimonials = $query->paginate(10);
        return view('admin.testimonials.index', compact('testimonials'));
    }

    public function approve(Testimonial $testimonial)
    {
        $testimonial->update([
            'status' => 'approved'
        ]);

        return back()->with('success', 'Testimonial disetujui');
    }

    public function reject(Testimonial $testimonial)
    {
        $testimonial->update([
            'status' => 'rejected'
        ]);

        return back()->with('success', 'Testimonial ditolak');
    }
}