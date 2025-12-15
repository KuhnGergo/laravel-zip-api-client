<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Mail;
use App\Mail\MakersMail;
class MakerController extends Controller
{
    public function exportPdf(Request $request)
    {
        $response = Http::api()->get('/makers');
        $makers = $this->getMakers($response);

        $pdf = Pdf::loadView('pdf.makers', ['entities' => $makers]);

        return $pdf->download('makers.pdf');
    }

    private function getMakers($response)
    {
        $responseBody = json_decode($response->body(), false);
        $data = $responseBody->data ?? null;
        $results = [];

        if (!empty($data)) {
            $results = $data->makers ?? [];
        }

        return $results;
    }

    public function exportCsv(Request $request)
    {
        $needle = $request->get('needle');

        try {
            $url = $needle ? "makers?needle=" . urlencode($needle) : "makers";
            $response = Http::api()->get($url);

            if ($response->failed()) {
                $message = $response->json('message') ?? 'Ismeretlen hiba történt.';
                return redirect()
                    ->route('makers.index')
                    ->with('error', "Hiba történt a lekérdezés során: $message");
            }

            $makers = $this->getMakers($response);

            $csv = "ID,Név\n";
            foreach ($makers as $maker) {
                $csv .= "{$maker->id},{$maker->name}\n";
            }

            return response($csv)
                ->header('Content-Type', 'text/csv')
                ->header('Content-Disposition', 'attachment; filename="makers.csv"');
        } catch (\Exception $e) {
            return redirect()
                ->route('makers.index')
                ->with('error', "Nem sikerült betölteni a gyártókat: " . $e->getMessage());
        }
    }
    
    public function sendMail()
    {
        $response = Http::api()->get('/makers');
        $makers = $this->getMakers($response);

        $mailable = new MakersMail();

        $mailable->makers = $makers;

        Mail::to('admin@example.com')->send($mailable);

        return redirect()->route('makers.index')->with('success', 'Email elküldve!');
    }
}


