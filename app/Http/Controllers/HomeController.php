<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class HomeController extends Controller
{
    const BASE_URL = 'https://ipinfo.io';

    public function index(Request $request): ?JsonResponse
    {
        $ip_address = $request->query('ip_address');

        $param = $ip_address ? "$ip_address/json" : 'geo';

        $response = Http::get(self::BASE_URL.'/'.$param);

        $data = $response->json();

        return response()->json($data);
    }
}
