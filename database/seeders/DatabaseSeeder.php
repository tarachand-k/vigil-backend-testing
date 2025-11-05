<?php

namespace Database\Seeders;

use App\Models\AppType;
use App\Models\Client;
use App\Models\ClientApplication;
use App\Models\FileScan;
use App\Models\License;
use App\Models\PasswordHistory;
use App\Models\Server;
use App\Models\ServerPair;
use App\Models\ServerPort;
use App\Models\ServerType;
use App\Models\Service;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        try {
            // Step 2: Create super admin user
            $superAdmin = User::create([
                'name' => 'Super Admin',
                'email' => 'admin@example.com',
                'phone' => '1234567890',
                'role' => 'super_admin',
                'password' => Hash::make('password'),
                'password_changed_at' => now(),
                'password_expires_at' => now()->addDays(45),
                'is_active' => true,
            ]);

            // Step 5: Seed system settings
            $this->call(SystemSettingsSeeder::class);

            // Step 6: Create additional clients (3)
            $clients = $this->createClients($superAdmin->id, 3);

            // Step 7: Create server types and app types
            $serverTypes = $this->createServerTypes($superAdmin->id);
            $appTypes = $this->createAppTypes($superAdmin->id);

            // Step 8: For each client, create full structure
            foreach ($clients as $client) {
                $this->seedClientData($client, $superAdmin, $serverTypes, $appTypes);
            }

            $this->command->info('Test data seeded successfully!');
        } catch (\Exception $e) {
            $this->command->error('Error seeding database: ' . $e->getMessage());
            $this->command->line($e->getTraceAsString());
        }
    }

    /**
     * Create additional clients
     */
    private function createClients(int $superAdminId, int $count): array
    {
        $clients = [];
        for ($i = 0; $i < $count; $i++) {
            $clients[] = Client::create([
                'name' => 'Client ' . ($i + 1),
                'description' => 'Test client ' . ($i + 1),
                'is_active' => true,
                'created_by' => $superAdminId,
            ]);
        }
        return $clients;
    }

    /**
     * Create server types
     */
    private function createServerTypes(int $superAdminId): array
    {
        $types = ['Production', 'Development', 'Testing', 'Staging', 'QA'];
        $serverTypes = [];

        foreach ($types as $type) {
            $serverTypes[] = ServerType::create([
                'name' => $type,
                'description' => $type . ' server environment',
                'is_active' => true,
                'created_by' => $superAdminId,
            ]);
        }

        return $serverTypes;
    }

    /**
     * Create app types
     */
    private function createAppTypes(int $superAdminId): array
    {
        $types = ['Oracle', 'JBoss', 'PostgreSQL', 'Web'];
        $appTypes = [];

        foreach ($types as $type) {
            $appTypes[] = AppType::create([
                'name' => $type,
                'description' => $type . ' application type',
                'is_active' => true,
                'created_by' => $superAdminId,
            ]);
        }

        return $appTypes;
    }

    /**
     * Seed data for a client
     */
    private function seedClientData(Client $client, User $superAdmin, array $serverTypes, array $appTypes): void
    {
        // Create admin user
        $admin = $this->createAdmin($client);

        // Create regular users
        $users = $this->createUsers($client, 3);

        // Create license
        $this->createLicense($client, $superAdmin->id);

        // Create client applications
        $clientApplications = $this->createClientApplications($client, $superAdmin->id, $appTypes);

        // Create servers for each application
        foreach ($clientApplications as $clientApplication) {
            $dcServers = $this->createServers($client, $clientApplication, $admin->id, 'DC', 2, $serverTypes, $appTypes);
            $drServers = $this->createServers($client, $clientApplication, $admin->id, 'DR', 2, $serverTypes, $appTypes);
            $standaloneServers = $this->createServers($client, $clientApplication, $admin->id, 'STANDALONE', 3, $serverTypes, $appTypes);

            // Create server pairs
            $this->createServerPairs($client, $admin->id, $dcServers, $drServers);

            // Create related data for all servers
            $allServers = array_merge($dcServers, $drServers, $standaloneServers);
            foreach ($allServers as $server) {
                $this->createServerPorts($server, $admin->id);
                $this->createFileScans($server, $admin->id);
                $this->createServices($server, $admin->id);
            }
        }
    }

    /**
     * Create admin user for a client
     */
    private function createAdmin(Client $client): User
    {
        $admin = User::create([
            'name' => "Admin for {$client->name}",
            'email' => "admin_{$client->id}@example.com",
            'phone' => '9876543210',
            'role' => 'admin',
            'client_id' => $client->id,
            'password' => Hash::make('password'),
            'password_changed_at' => now(),
            'password_expires_at' => now()->addDays(45),
            'is_active' => true,
        ]);

        PasswordHistory::create([
            'user_id' => $admin->id,
            'password' => $admin->password,
        ]);

        return $admin;
    }

    /**
     * Create regular users for a client
     */
    private function createUsers(Client $client, int $count): array
    {
        $users = [];
        for ($i = 0; $i < $count; $i++) {
            $user = User::create([
                'name' => "User {$i} for {$client->name}",
                'email' => "user_{$i}_{$client->id}@example.com",
                'phone' => '555' . str_pad($i, 4, '0', STR_PAD_LEFT) . $client->id,
                'role' => 'user',
                'client_id' => $client->id,
                'password' => Hash::make('password'),
                'password_changed_at' => now(),
                'password_expires_at' => now()->addDays(45),
                'is_active' => true,
            ]);

            PasswordHistory::create([
                'user_id' => $user->id,
                'password' => $user->password,
            ]);

            $users[] = $user;
        }
        return $users;
    }

    /**
     * Create license for a client
     */
    private function createLicense(Client $client, int $createdBy): License
    {
        return License::create([
            'client_id' => $client->id,
            'license_key' => strtoupper(Str::random(16)),
            'start_date' => now()->subMonth(),
            'end_date' => now()->addYear(),
            'is_valid' => true,
            'created_by' => $createdBy,
        ]);
    }

    /**
     * Create client applications
     */
    private function createClientApplications(Client $client, int $superAdminId, array $appTypes): array
    {
        $applications = [];
        for ($i = 0; $i < 2; $i++) {
            $applications[] = ClientApplication::create([
                'client_id' => $client->id,
                'name' => "Application {$i} for {$client->name}",
                'description' => "Application {$i} description for {$client->name}",
                'is_active' => true,
            ]);
        }
        return $applications;
    }

    /**
     * Create servers for a client and client application
     */
    private function createServers(
        Client            $client,
        ClientApplication $clientApplication,
        int               $createdBy,
        string            $role,
        int               $count,
        array             $serverTypes,
        array             $appTypes
    ): array
    {
        $servers = [];
        for ($i = 0; $i < $count; $i++) {
            $servers[] = Server::create([
                'client_id' => $client->id,
                'client_application_id' => $clientApplication->id,
                'hostname' => strtolower($role) . '-server-' . $i . '-' . $client->id . '-app-' . $clientApplication->id,
                'ip_address' => '192.168.' . $client->id . '.' . (10 + $i),
                'role' => $role,
                'app_type_id' => $appTypes[array_rand($appTypes)]->id,
                'comment' => "$role Server $i for {$client->name} - {$clientApplication->name}",
                'owner_name' => "Server Owner $i",
                'owner_mobile' => "555-" . (1000 + $i),
                'owner_email' => "server-owner-$i@example.com",
                'server_type_id' => $serverTypes[array_rand($serverTypes)]->id,
                'created_by' => $createdBy,
            ]);
        }
        return $servers;
    }

    /**
     * Create server pairs
     */
    private function createServerPairs(Client $client, int $createdBy, array $dcServers, array $drServers): array
    {
        $pairs = [];
        $pairCount = min(count($dcServers), count($drServers));

        for ($i = 0; $i < $pairCount; $i++) {
            $pairs[] = ServerPair::create([
                'client_id' => $client->id,
                'dc_server_id' => $dcServers[$i]->id,
                'dr_server_id' => $drServers[$i]->id,
                'ports_diff_enabled' => (bool)random_int(0, 1),
                'filescan_diff_enabled' => (bool)random_int(0, 1),
                'services_diff_enabled' => (bool)random_int(0, 1),
                'created_by' => $createdBy,
            ]);
        }

        return $pairs;
    }

    /**
     * Create server ports for a server
     */
    private function createServerPorts(Server $server, int $createdBy): array
    {
        $ports = [];
        $commonPorts = [80, 443, 22, 25, 3306, 5432, 27017, 6379, 8080];
        $portTypes = ['TCP', 'UDP', 'TCP/UDP'];

        for ($i = 0; $i < 3; $i++) {
            $port = isset($commonPorts[$i]) ? $commonPorts[$i] : random_int(1000, 9999);

            $ports[] = ServerPort::create([
                'server_id' => $server->id,
                'port_number' => $port,
                'port_type' => $portTypes[array_rand($portTypes)],
                'description' => "Port for " . ['web', 'database', 'app'][random_int(0, 2)] . " service",
                'created_by' => $createdBy,
            ]);
        }

        return $ports;
    }

    /**
     * Create file scans for a server
     */
    private function createFileScans(Server $server, int $createdBy): array
    {
        $scans = [];
        $paths = ['/var/log', '/opt/app', '/etc/nginx', '/usr/local/bin', '/home/admin', '/var/www/html', '/tmp'];

        // Regular file scans
        for ($i = 0; $i < 3; $i++) {
            $scans[] = FileScan::create([
                'server_id' => $server->id,
                'path' => $paths[array_rand($paths)],
                'is_excluded' => random_int(0, 10) < 2, // 20% chance
                'is_critical' => random_int(0, 10) < 3, // 30% chance
                'description' => "File scan for path " . $i,
                'created_by' => $createdBy,
            ]);
        }

        // One critical file scan
        $scans[] = FileScan::create([
            'server_id' => $server->id,
            'path' => '/etc/passwd',
            'is_excluded' => false,
            'is_critical' => true,
            'description' => 'Critical password file',
            'created_by' => $createdBy,
        ]);

        return $scans;
    }

    /**
     * Create services for a server
     */
    private function createServices(Server $server, int $createdBy): array
    {
        $services = [];
        $serviceNames = [
            'nginx', 'apache2', 'mysql', 'postgresql', 'redis', 'mongodb', 'tomcat', 'jboss', 'ssh', 'cron'
        ];
        $serviceTypes = ['systemd', 'supervised'];

        for ($i = 0; $i < 3; $i++) {
            $services[] = Service::create([
                'server_id' => $server->id,
                'name' => $serviceNames[array_rand($serviceNames)],
                'type' => $serviceTypes[array_rand($serviceTypes)],
                'description' => "Service " . ($i + 1) . " for server {$server->hostname}",
                'created_by' => $createdBy,
            ]);
        }

        return $services;
    }

    /**
     * Create system settings
     */
    private function seedSystemSettings(int $superAdminId): void
    {
        // Call the dedicated SystemSettingsSeeder instead of duplicating logic
        $this->call(SystemSettingsSeeder::class);
    }
}
