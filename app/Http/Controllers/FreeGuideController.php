<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class FreeGuideController extends Controller
{
    public function show(Request $request)
    {
        // Pass a flag to the view if ?download=1 is present
        $shouldDownload = $request->query('download') == '1';
        return view('funnels.free-guide', compact('shouldDownload'));
    }

    public function subscribe(Request $request)
    {
        $request->validate(['email' => 'required|email']);

        // hit the systeme.io API with your key & form ID:
        $response = Http::withHeaders([
            'X-API-Key' => config('services.systemeio.api_key'),
        ])->post(
            'https://api.systeme.io/v1/forms/'
            .config('services.systemeio.form_id')
            .'/subscribe',
            ['email' => $request->email]
        );
        \Log::info('systeme.io subscribe status: '.$response->status());
        \Log::info('systeme.io response body: '.$response->body());

        if (! $response->successful()) {
            return back()->withErrors([
                'email' => 'Sorry, we couldn’t subscribe you. Please try again.',
            ]);
        }

        // now stream the PDF
        $path = storage_path(
            'app/public/10-Common-Mistakes-Beginner-Photographers-Make-And-How-to-Fix-Them.pdf'
        );

        return response()->download(
            $path,
            '10-Common-Mistakes-Beginner-Photographers-Make-And-How-to-Fix-Them.pdf'
        );
    }
}

