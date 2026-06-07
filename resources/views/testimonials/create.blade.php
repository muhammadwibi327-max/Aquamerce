@extends('layouts.app')

@section('content')

<div class="max-w-2xl mx-auto py-10">

    <h1 class="text-2xl font-bold mb-6">
        Berikan Testimoni
    </h1>

    <form action="{{ route('testimonials.store') }}"
          method="POST">

        @csrf

        <input type="hidden"
               name="order_id"
               value="{{ $order->id }}">

        <input type="hidden"
               name="product_id"
               value="{{ $order->items->first()->product_id }}">

        <div class="mb-4">
            <label>Rating</label>

            <select name="rating"
                    class="w-full border rounded-lg p-3">

                <option value="5">⭐⭐⭐⭐⭐</option>
                <option value="4">⭐⭐⭐⭐</option>
                <option value="3">⭐⭐⭐</option>
                <option value="2">⭐⭐</option>
                <option value="1">⭐</option>

            </select>
        </div>

        <div class="mb-4">
            <label>Pengalaman Anda</label>

            <textarea
                name="comment"
                rows="5"
                class="w-full border rounded-lg p-3"></textarea>
        </div>

        <button
            class="bg-emerald-600 text-white px-5 py-3 rounded-lg">

            Kirim Testimoni

        </button>

    </form>

</div>

@endsection