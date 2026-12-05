<?php

namespace App\Http\Controllers;

use App\Models\Receipt;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Gate;
use Symfony\Component\HttpFoundation\Response;

class ReceiptPdfController extends Controller
{
    public function __invoke(Receipt $receipt): Response
    {
        Gate::authorize('view', $receipt);

        $receipt->load('user');

        return Pdf::loadView('pdf.receipt', ['receipt' => $receipt])
            ->setPaper('a5')
            ->download("recibo-{$receipt->number}.pdf");
    }
}
