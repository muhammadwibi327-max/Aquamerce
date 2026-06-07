@extends('layouts.app')

@section('content')
<section class="bg-slate-50 min-h-screen py-16">
    <div class="max-w-4xl mx-auto px-4">

        <div class="text-center mb-12">
            <span class="bg-emerald-100 text-emerald-700 px-4 py-2 rounded-full text-sm font-semibold">
                Bantuan
            </span>

            <h1 class="mt-4 text-4xl font-extrabold text-gray-900">
                Frequently Asked Questions
            </h1>

            <p class="mt-4 text-gray-600">
                Temukan jawaban dari pertanyaan yang paling sering diajukan pelanggan Aquamerce.
            </p>
        </div>

        <div class="space-y-4">
            @foreach($faqs as $faq)
                <details class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5">
                    <summary class="cursor-pointer font-semibold text-gray-900">
                        {{ $faq['question'] }}
                    </summary>

                    <p class="mt-4 text-gray-600 leading-relaxed">
                        {{ $faq['answer'] }}
                    </p>
                </details>
            @endforeach
        </div>

    </div>
</section>
@endsection