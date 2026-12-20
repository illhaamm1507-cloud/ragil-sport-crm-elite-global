<?php

namespace App\Http\Controllers;

use App\Models\Complaint;
use App\Models\Product;
use App\Models\Testimonial;
use Illuminate\Http\Request;

class RetainingController extends Controller
{
    public function testimonials()
    {
        $testimonials = Testimonial::with(['user', 'product'])
            ->where('status', 'approved')
            ->latest()
            ->get();
        $products = Product::where('is_active', true)->orderBy('name')->get();
        return view('retaining.testimonials', compact('testimonials', 'products'));
    }

    public function storeTestimonial(Request $request)
    {
        $data = $request->validate([
            'product_id' => 'nullable|exists:products,id',
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'required|string|min:5|max:500',
        ]);

        Testimonial::create([
            'user_id' => auth()->id(),
            'product_id' => $data['product_id'] ?? null,
            'rating' => $data['rating'],
            'comment' => $data['comment'],
            'status' => 'approved',
        ]);

        return back()->with('success', 'Testimoni berhasil dikirim.');
    }

    public function complaints()
    {
        $user = auth()->user();
        $orders = $user->orders()->get();
        $complaints = Complaint::with('order')->where('user_id', $user->id)->latest()->get();
        return view('retaining.complaints', compact('orders', 'complaints'));
    }

    public function storeComplaint(Request $request)
    {
        $data = $request->validate([
            'order_id' => 'nullable|exists:orders,id',
            'category' => 'required|string|max:60',
            'message' => 'required|string|min:5|max:1000',
        ]);

        Complaint::create([
            'user_id' => auth()->id(),
            'order_id' => $data['order_id'] ?? null,
            'category' => $data['category'],
            'message' => $data['message'],
            'status' => 'open',
        ]);

        return back()->with('success', 'Pengaduan berhasil dikirim dan menunggu tindak lanjut admin.');
    }
}
