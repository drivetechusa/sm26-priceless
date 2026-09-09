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
    protected $signature = 'api-clients:create {name : The client website\'s display name} {--email= : Contact email for the client}';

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
        ]);

        $token = $client->createToken($client->name, ['read', 'enroll']);

        $this->info("API client #{$client->id} ({$client->name}) created.");
        $this->newLine();
        $this->warn('Store this token now — it will not be shown again:');
        $this->line($token->plainTextToken);

        return self::SUCCESS;
    }
}
