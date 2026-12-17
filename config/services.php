<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    |
    | This file is for storing the credentials for third party services such
    | as Mailgun, Postmark, AWS and more. This file provides the de facto
    | location for this type of information, allowing packages to have
    | a conventional file to locate the various service credentials.
    |
    */

    'mailgun' => [
        'domain' => env('MAILGUN_DOMAIN'),
        'secret' => env('MAILGUN_SECRET'),
        'endpoint' => env('MAILGUN_ENDPOINT', 'api.mailgun.net'),
        'scheme' => 'https',
    ],

    'postmark' => [
        'token' => env('POSTMARK_TOKEN'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    'discord' => [
        'token' => env('DISCORD_BOT_TOKEN'),

        /*
         * From the application's "General Information" page in the
         * Discord Developer Portal — used to verify the Ed25519
         * signature on every request sent to the Interactions Endpoint
         * URL. This, not a session or bot connection, is what
         * authorizes those requests.
         */
        'public_key' => env('DISCORD_PUBLIC_KEY'),
    ],

    'google_search_console' => [
        /*
         * A domain property reads "sc-domain:updaz.fr", a URL-prefix
         * property its exact URL, such as "https://www.updaz.fr/".
         */
        'site_url' => env('GOOGLE_SEARCH_CONSOLE_SITE_URL', 'sc-domain:updaz.fr'),

        /*
         * An OAuth client of the Google Cloud project, and the refresh
         * token of an owner of the property who authorized it once.
         * Not a service account: Search Console refuses to add new ones
         * as users ("email not found").
         */
        'client_id' => env('GOOGLE_SEARCH_CONSOLE_CLIENT_ID'),
        'client_secret' => env('GOOGLE_SEARCH_CONSOLE_CLIENT_SECRET'),
        'refresh_token' => env('GOOGLE_SEARCH_CONSOLE_REFRESH_TOKEN'),

        /*
         * Search Console only knows the live site's URLs, even when the
         * report runs locally.
         */
        'public_url' => env('GOOGLE_SEARCH_CONSOLE_PUBLIC_URL', 'https://www.updaz.fr'),
    ],

];
