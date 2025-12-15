<?php

namespace App\Http\Controllers;

use App\Http\Requests\CityRequest;
use App\Mail\CitiesMail;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;

class CityController extends Controller
{
    public function index(Request $request)
    {
        $countyId = $request->get('county_id');
        $letter = $request->get('letter');

        try {
            // Get all counties for the dropdown
            $countiesResponse = Http::api()->get('counties');
            
            if ($countiesResponse->failed()) {
                return redirect()
                    ->route('cities.index')
                    ->with('error', 'Nem sikerült betölteni a megyéket.');
            }
            
            $counties = $this->getCounties($countiesResponse);
            $cities = [];
            $letters = [];

            // If county is selected, get available initial letters
            if ($countyId) {
                $lettersResponse = Http::api()->get("counties/{$countyId}/abc");
                
                if ($lettersResponse->successful()) {
                    $lettersData = json_decode($lettersResponse->body(), false);
                    $letters = $lettersData->data ?? [];
                    
                    // Check if selected letter exists in available letters
                    if ($letter && !in_array($letter, $letters)) {
                        // Letter no longer available, reset it
                        $letter = null;
                    }
                }
            }

            // If both county and letter are selected, get cities
            if ($countyId && $letter) {
                $citiesResponse = Http::api()->get("/counties/{$countyId}/cities/names/{$letter}");
                
                if ($citiesResponse->successful()) {
                    $cities = $this->getCities($citiesResponse);
                }
            }

            return view('cities.index', [
                'counties' => $counties,
                'cities' => $cities,
                'letters' => $letters,
                'selectedCountyId' => $countyId,
                'selectedLetter' => $letter,
                'isAuthenticated' => $this->isAuthenticated(),
                'userName' => session('user_name'),
                'email' => session('user_email')
            ]);

        } catch (\Exception $e) {
            return redirect()
                ->route('cities.index')
                ->with('error', "Hiba történt: " . $e->getMessage());
        }
    }

    public function show($id)
    {
        try {
            $response = Http::api()->get("/cities/{$id}");

            if ($response->failed()) {
                $message = $response->json('message') ?? 'A város nem található vagy hiba történt.';
                return redirect()
                    ->route('cities.index')
                    ->with('error', "Hiba: $message");
            }
            
            $city = $this->getCity($response);

            if (!$city) {
                return redirect()
                    ->route('cities.index')
                    ->with('error', "A város adatai nem érhetők el.");
            }

            return view('cities.show', ['entity' => $city]);

        } catch (\Exception $e) {
            return redirect()
                ->route('cities.index')
                ->with('error', "Nem sikerült betölteni a város adatait: " . $e->getMessage());
        }
    }

    public function create()
    {
        try {
            // Get all counties for the dropdown
            $response = Http::api()->get('counties');
            
            if ($response->failed()) {
                return redirect()
                    ->route('cities.index')
                    ->with('error', 'Nem sikerült betölteni a megyéket.');
            }
            
            $counties = $this->getCounties($response);

            return view('cities.create', ['counties' => $counties]);

        } catch (\Exception $e) {
            return redirect()
                ->route('cities.index')
                ->with('error', "Hiba történt: " . $e->getMessage());
        }
    }

    public function store(CityRequest $request)
    {
        if (!$this->isAuthenticated()) {
            return redirect()->route('login')->with('error', 'Csak bejelentkezett felhasználók hozhatnak létre várost.');
        }

        $name = $request->get('name');
        $countyId = $request->get('county_id');
        $zipCode = $request->get('zip_code');

        try {
            $response = Http::api()
                ->withToken($this->token)
                ->post('/cities', [
                    'name' => $name,
                    'county_id' => $countyId,
                    'postal_code' => $zipCode
                ]);

            if ($response->failed()) {
                $message = $response->json('message') ?? 'Nem sikerült létrehozni a várost.';
                return redirect()
                    ->route('cities.index')
                    ->with('error', "Hiba: $message");
            }

            // Get first letter of the city name
            $letter = mb_substr($name, 0, 1);
            
            return redirect()
                ->route('cities.index', ['county_id' => $countyId, 'letter' => $letter])
                ->with('success', "{$name} város sikeresen létrehozva!");

        } catch (\Exception $e) {
            return redirect()
                ->route('cities.index')
                ->with('error', "Nem sikerült kommunikálni az API-val: " . $e->getMessage());
        }
    }

    public function edit($id)
    {
        try {
            $response = Http::api()->get("/cities/{$id}");

            if ($response->failed()) {
                $message = $response->json('message') ?? 'A város nem található vagy hiba történt.';
                return redirect()
                    ->route('cities.index')
                    ->with('error', "Hiba: $message");
            }

            $city = $this->getCity($response);

            if (!$city) {
                return redirect()
                    ->route('cities.index')
                    ->with('error', "A város adatai nem érhetők el.");
            }

            // Get all counties for the dropdown
            $countiesResponse = Http::api()->get('counties');
            
            if ($countiesResponse->failed()) {
                return redirect()
                    ->route('cities.index')
                    ->with('error', 'Nem sikerült betölteni a megyéket.');
            }
            
            $counties = $this->getCounties($countiesResponse);

            return view('cities.edit', [
                'entity' => $city,
                'counties' => $counties
            ]);

        } catch (\Exception $e) {
            return redirect()
                ->route('cities.index')
                ->with('error', "Nem sikerült betölteni a város szerkesztő nézetét: " . $e->getMessage());
        }
    }

    public function update(CityRequest $request, $id)
    {
        if (!$this->isAuthenticated()) {
            return redirect()->route('login')->with('error', 'Csak bejelentkezett felhasználók módosíthatnak várost.');
        }

        $name = $request->get('name');
        $countyId = $request->get('county_id');
        $zipCode = $request->get('zip_code');
        $letter = $request->get('letter');

        try {
            $response = Http::api()
                ->withToken($this->token)
                ->patch("/cities/{$id}", [
                    'name' => $name,
                    'county_id' => $countyId,
                    'postal_code' => $zipCode
                ]);

            if ($response->successful()) {
                // Preserve filter state
                $redirectParams = [];
                if ($countyId) {
                    $redirectParams['county_id'] = $countyId;
                }
                if ($letter) {
                    $redirectParams['letter'] = $letter;
                }
                
                return redirect()
                    ->route('cities.index', $redirectParams)
                    ->with('success', "{$name} város sikeresen frissítve!");
            }

            $errorMessage = $response->json('message') ?? 'Ismeretlen hiba történt.';
            return redirect()
                ->route('cities.index')
                ->with('error', "Hiba történt: $errorMessage");

        } catch (\Exception $e) {
            return redirect()
                ->route('cities.index')
                ->with('error', "Nem sikerült frissíteni: " . $e->getMessage());
        }
    }

    public function destroy(Request $request, $id)
    {
        if (!$this->isAuthenticated()) {
            return redirect()->route('login')->with('error', 'Csak bejelentkezett felhasználók törölhetnek várost.');
        }

        try {
            // Get county_id and letter from request to preserve filter state
            $countyId = $request->get('county_id');
            $letter = $request->get('letter');

            $response = Http::api()
                ->withToken($this->token)
                ->delete("/cities/{$id}");

            if ($response->failed()) {
                $message = $response->json('message') ?? 'Nem sikerült törölni a várost.';
                return redirect()
                    ->route('cities.index')
                    ->with('error', "Hiba: $message");
            }

            // Preserve filter state
            $redirectParams = [];
            if ($countyId) {
                $redirectParams['county_id'] = $countyId;
            }
            if ($letter) {
                $redirectParams['letter'] = $letter;
            }

            return redirect()
                ->route('cities.index', $redirectParams)
                ->with('success', "Város sikeresen törölve!");

        } catch (\Exception $e) {
            return redirect()
                ->route('cities.index')
                ->with('error', "Nem sikerült kommunikálni az API-val: " . $e->getMessage());
        }
    }

    // Helper methods
    private function getCounties($response)
    {
        $responseBody = json_decode($response->body(), false); // objektumként dekódoljuk
        $data = $responseBody->data ?? null;
        $results = [];

        if (!empty($data)) {
            $results = $data ?? [];
        }

        return $results;
    }
    private function getCities($response)
    {
        $responseBody = json_decode($response->body(), false);
        $data = $responseBody->cities ?? null;
        $results = [];

        if (!empty($data)) {
            $results = $data ?? [];
        }

        return $results;
    }

    private function getCity($response)
    {
        $responseBody = json_decode($response->body(), false);
        $data = $responseBody->data ?? null;
        $result = null;

        if (!empty($data)) {
            $result = $data->city ?? null;
        }

        return $result;
    }

    private function appendWithAuth($data) {
        return array_merge($data, ['isAuthenticated' => $this->isAuthenticated(), 'userName' => session('user_name'), 'email' => session('user_email')]);
    }

    public function exportPdf(Request $request)
    {
        $countyId = $request->get('county_id');
        $letter = $request->get('letter');

        try {
            if ($countyId && $letter) {
                $response = Http::api()->get("/counties/{$countyId}/cities/names/{$letter}");
                $cities = $this->getCities($response);
            } else if ($countyId) {
                // Get all cities for the county
                $response = Http::api()->get("/counties/{$countyId}/cities");
                $citiesData = json_decode($response->body(), false);
                $cities = $citiesData->cities ?? [];
            } else {
                $response = Http::api()->get('cities');
                if ($response->failed()) {
                    $message = $response->json('message') ?? 'Ismeretlen hiba történt.';
                    return redirect()
                        ->route('cities.index', ['county_id' => $countyId, 'letter' => $letter])
                        ->with('error', "Hiba történt a lekérdezés során: $message");
                }
                $cities = $this->getCitiesAll($response);
            }

            $pdf = Pdf::loadView('pdf.cities', ['entities' => $cities]);
            return $pdf->download('cities.pdf');
        } catch (\Exception $e) {
            return redirect()
                ->route('cities.index')
                ->with('error', "Nem sikerült generálni a PDF-et: " . $e->getMessage());
        }
    }

    public function exportCsv(Request $request)
    {
        $countyId = $request->get('county_id');
        $letter = $request->get('letter');

        try {
            if ($countyId && $letter) {
                $response = Http::api()->get("/counties/{$countyId}/cities/names/{$letter}");
                $cities = $this->getCities($response);
            } else if ($countyId) {
                // Get all cities for the county
                $response = Http::api()->get("/counties/{$countyId}/cities");
                $citiesData = json_decode($response->body(), false);
                $cities = $citiesData->cities ?? [];
            } else {
                $response = Http::api()->get('cities');
                if ($response->failed()) {
                    $message = $response->json('message') ?? 'Ismeretlen hiba történt.';
                    return redirect()
                        ->route('cities.index')
                        ->with('error', "Hiba történt a lekérdezés során: $message");
                }
                $cities = $this->getCitiesAll($response);
            }

            $csv = "ID,Város Név,Megye ID\n";
            foreach ($cities as $city) {
                $csv .= "{$city->id},{$city->name},{$city->county_id}\n";
            }

            return response($csv)
                ->header('Content-Type', 'text/csv')
                ->header('Content-Disposition', 'attachment; filename="cities.csv"');

        } catch (\Exception $e) {
            return redirect()
                ->route('cities.index')
                ->with('error', "Nem sikerült betölteni a városokat: " . $e->getMessage());
        }
    }

    public function sendMail(Request $request)
    {
        $countyId = $request->get('county_id');
        $letter = $request->get('letter');

        try {
            if ($countyId && $letter) {
                $response = Http::api()->get("/counties/{$countyId}/cities/names/{$letter}");
                $cities = $this->getCities($response);
            } else if ($countyId) {
                // Get all cities for the county
                $response = Http::api()->get("/counties/{$countyId}/cities");
                $citiesData = json_decode($response->body(), false);
                $cities = $citiesData->cities ?? [];
            } else {
                $response = Http::api()->get('/cities');
                $cities = $this->getCitiesAll($response);
            }

            $mailable = new CitiesMail($cities, $countyId, $letter);
            Mail::to('admin@example.com')->send($mailable);

            return redirect()->route('cities.index', ['county_id' => $countyId, 'letter' => $letter])->with('success', 'Email elküldve!');
        } catch (\Exception $e) {
            return redirect()
                ->route('cities.index')
                ->with('error', "Nem sikerült elküldeni az emailt: " . $e->getMessage());
        }
    }

    private function getCitiesAll($response)
    {
        $responseBody = json_decode($response->body(), false);
        $data = $responseBody->data ?? null;
        $results = [];

        if (!empty($data)) {
            $results = $data ?? [];
        }

        return $results;
    }
}
