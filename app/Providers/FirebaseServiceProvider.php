<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Kreait\Firebase\Factory;
use Psr\Http\Message\UriInterface;
use GuzzleHttp\Psr7\Uri;

class FirebaseServiceProvider extends ServiceProvider
{
    public function register()
    {
        $this->app->singleton('firebase.database', function ($app) {
            $serviceAccount = base_path('storage/app/firebase/firebase_credentials.json');

            $factory = (new Factory)
                ->withServiceAccount($serviceAccount)
                ->withDatabaseUri('https://kelompok2-mobilep8-default-rtdb.asia-southeast1.firebasedatabase.app'); // ganti sesuai Firebase Anda

            return $factory->createDatabase();
        });
    }
}
