<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class FaqController extends Controller
{
    public function index()
    {
        $faqs = [
            [
                'question' => 'Apakah ikan yang dijual sehat?',
                'answer' => 'Ya, seluruh ikan diperiksa kondisinya sebelum dikirim kepada pelanggan.'
            ],
            [
                'question' => 'Bagaimana proses pengiriman ikan?',
                'answer' => 'Ikan dikemas menggunakan plastik khusus, oksigen, dan pelindung agar tetap aman selama perjalanan.'
            ],
            [
                'question' => 'Metode pembayaran apa saja yang tersedia?',
                'answer' => 'Kami menerima pembayaran melalui Transfer Bank, DANA, OVO, GoPay, ShopeePay, dan QRIS.'
            ],
            [
                'question' => 'Ekspedisi apa yang digunakan?',
                'answer' => 'Kami bekerja sama dengan J&T Express, JNE, SiCepat, dan Ninja Xpress.'
            ],
            [
                'question' => 'Bagaimana jika ikan mati saat diterima?',
                'answer' => 'Silakan hubungi admin dengan menyertakan video unboxing sebagai bukti untuk proses klaim.'
            ],
            [
                'question' => 'Bagaimana cara memesan?',
                'answer' => 'Pilih produk, masukkan ke keranjang, checkout, isi data pengiriman, lalu konfirmasi pesanan melalui WhatsApp Admin.'
            ]
        ];

        return view('faq.index', compact('faqs'));
    }
}