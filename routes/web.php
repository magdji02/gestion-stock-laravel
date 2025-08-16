<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('dashboard');
})->name('dashboard');

Route::get('/facture/{id}/pdf', function ($id) {
    $facture = \App\Models\Facture::with('items.produit')->findOrFail($id);
    
    try {
        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('pdf.facture', compact('facture'));
        return $pdf->download('facture-' . $facture->numero_facture . '.pdf');
    } catch (\Exception $e) {
        // Fallback: afficher la vue HTML si PDF ne fonctionne pas
        return view('pdf.facture', compact('facture'));
    }
})->name('facture.pdf');

// Route de test pour WhatsApp
Route::get('/test-whatsapp/{id}/{numero}', function ($id, $numero) {
    $facture = \App\Models\Facture::with('items.produit')->findOrFail($id);
    
    // Formatter le numéro
    $numeroClean = preg_replace('/[^0-9]/', '', $numero);
    if (substr($numeroClean, 0, 1) === '0') {
        $numeroClean = '221' . substr($numeroClean, 1);
    }
    if (!str_starts_with($numeroClean, '221') && strlen($numeroClean) >= 8) {
        $numeroClean = '221' . $numeroClean;
    }
    
    // Message court
    $message = "🧾 FACTURE #{$facture->numero_facture}\n";
    $message .= "📅 {$facture->date_facture->format('d/m/Y')}\n";
    $message .= "👤 {$facture->client_nom}\n";
    $message .= "💰 TOTAL: " . number_format($facture->total, 0, ',', ' ') . " FCFA\n\n";
    $message .= "📄 PDF: " . url('/facture/' . $facture->id . '/pdf') . "\n";
    $message .= "📞 +221 708 607 050";
    
    $whatsappUrl = "https://wa.me/{$numeroClean}?text=" . urlencode($message);
    
    return response()->json([
        'numero_input' => $numero,
        'numero_formate' => $numeroClean,
        'message_length' => strlen($message),
        'whatsapp_url' => $whatsappUrl,
        'message' => $message
    ]);
})->name('test.whatsapp');

Route::post('/logout', function () {
    return redirect()->route('dashboard');
})->name('logout');
