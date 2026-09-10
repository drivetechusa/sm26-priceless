<?php

namespace App\Console\Commands;

use App\Models\ApiClient;
use Illuminate\Console\Command;

class CreateApiClient extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'api-clients:create {name : The client website\'s display name} {--email= : Contact email for the client} {--sandbox : Scope this token to the sandbox school\'s fixture data only}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create an API client and issue it a Sanctum token for the public enrollment API';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $client = ApiClient::create([
            'name' => $this->argument('name'),
            'contact_email' => $this->option('email'),
            'active' => true,
            'sandbox' => $this->option('sandbox'),
        ]);

        $token = $client->createToken($client->name, ['read', 'enroll']);

        $kind = $client->sandbox ? 'sandbox ' : '';
        $this->info("API client #{$client->id} ({$client->name}) created as a {$kind}client.");
        $this->newLine();
        $this->warn('Store this token now — it will not be shown again:');
        $this->line($token->plainTextToken);

        return self::SUCCESS;
    }
}
