<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Role;
use Carbon\Carbon;
use App\Models\User;
use App\Models\Client;
use App\Models\Product;
use App\Models\Licence;
use App\Models\Ticket;
use App\Models\TicketNote;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');

        // Truncate tables
        DB::table('ticket_notes')->truncate();
        DB::table('tickets')->truncate();
        DB::table('licences')->truncate();
        DB::table('products')->truncate();
        DB::table('clients')->truncate();
        DB::table('app_notifications')->truncate();
        DB::table('model_has_roles')->truncate();
        DB::table('users')->truncate();
        DB::table('roles')->truncate();
        DB::table('permissions')->truncate();

        $adminRole = Role::create(['name' => 'admin']);
        $agentRole = Role::create(['name' => 'support_agent']);
        $techRole = Role::create(['name' => 'technicien']);

        // Create Permissions
        $permissions = [
            'view clients', 'create clients', 'edit clients', 'delete clients',
            'view products', 'create products', 'edit products', 'delete products',
            'view licences', 'create licences', 'edit licences', 'delete licences',
            'view tickets', 'create tickets', 'edit tickets', 'delete tickets',
            'view reports', 'view users'
        ];

        foreach ($permissions as $perm) {
            \Spatie\Permission\Models\Permission::create(['name' => $perm]);
        }

        // Assign Permissions to Roles
        $adminRole->givePermissionTo(\Spatie\Permission\Models\Permission::all());
        
        $agentRole->givePermissionTo([
            'view clients',
            'view products',
            'view licences',
            'view tickets', 'create tickets', 'edit tickets'
        ]);

        $techRole->givePermissionTo([
            'view tickets', 'edit tickets'
        ]);

        $password = Hash::make('password');

        $admin = User::create([
            'name' => 'Admin User',
            'email' => 'admin@gcsg.ma',
            'password' => $password,
            'is_active' => true,
        ]);
        $admin->assignRole($adminRole);

        $agent1 = User::create([
            'name' => 'Salma Agent',
            'email' => 'salma@gcsg.ma',
            'password' => $password,
            'is_active' => true,
        ]);
        $agent1->assignRole($agentRole);

        $agent2 = User::create([
            'name' => 'Karim Agent',
            'email' => 'karim@gcsg.ma',
            'password' => $password,
            'is_active' => true,
        ]);
        $agent2->assignRole($agentRole);

        $tech1 = User::create([
            'name' => 'Omar Technicien',
            'email' => 'omar@gcsg.ma',
            'password' => $password,
            'is_active' => true,
        ]);
        $tech1->assignRole($techRole);

        $tech2 = User::create([
            'name' => 'Nadia Technicien',
            'email' => 'nadia@gcsg.ma',
            'password' => $password,
            'is_active' => true,
        ]);
        $tech2->assignRole($techRole);

        $agents = [$agent1->id, $agent2->id];
        $techs = [$tech1->id, $tech2->id];

        // 2. CLIENTS (12 Moroccan companies)
        $clientData = [
            ['name' => 'Hassan El Fassi', 'email' => 'hassan@bmce.ma', 'phone' => '+212600112233', 'company' => 'BMCE Bank', 'address' => 'Casablanca, Morocco'],
            ['name' => 'Mounia Bennis', 'email' => 'm.bennis@chu-ibnsina.ma', 'phone' => '+212611223344', 'company' => 'CHU Ibn Sina', 'address' => 'Rabat, Morocco'],
            ['name' => 'Youssef Alaoui', 'email' => 'y.alaoui@mamounia.com', 'phone' => '+212622334455', 'company' => 'La Mamounia Hotel', 'address' => 'Marrakech, Morocco'],
            ['name' => 'Fatima Zahra', 'email' => 'f.zahra@oncf.ma', 'phone' => '+212633445566', 'company' => 'ONCF', 'address' => 'Rabat, Morocco'],
            ['name' => 'Amine Chraibi', 'email' => 'achraibi@uir.ac.ma', 'phone' => '+212644556677', 'company' => 'Universite Internationale', 'address' => 'Rabat, Morocco'],
            ['name' => 'Sara Mansouri', 'email' => 'sara@royalairmaroc.com', 'phone' => '+212655667788', 'company' => 'Royal Air Maroc', 'address' => 'Casablanca, Morocco'],
            ['name' => 'Rachid Benali', 'email' => 'r.benali@tanger-med.ma', 'phone' => '+212666778899', 'company' => 'Tanger Med Port', 'address' => 'Tanger, Morocco'],
            ['name' => 'Kenza Idrissi', 'email' => 'kenza@cpg.ma', 'phone' => '+212677889900', 'company' => 'Centrale Danone', 'address' => 'Casablanca, Morocco'],
            ['name' => 'Tariq Berrada', 'email' => 'tariq@ocp.ma', 'phone' => '+212688990011', 'company' => 'OCP Group', 'address' => 'Casablanca, Morocco'],
            ['name' => 'Zineb Tazi', 'email' => 'z.tazi@attijariwafa.com', 'phone' => '+212699001122', 'company' => 'Attijariwafa Bank', 'address' => 'Casablanca, Morocco'],
            ['name' => 'Mehdi Lahlou', 'email' => 'mehdi@inwi.ma', 'phone' => '+212600224466', 'company' => 'Inwi', 'address' => 'Casablanca, Morocco'],
            ['name' => 'Leila Kabbaj', 'email' => 'leila@fes-tourisme.ma', 'phone' => '+212611335577', 'company' => 'Fes Tourism Board', 'address' => 'Fes, Morocco'],
        ];

        $clientIds = [];
        foreach ($clientData as $data) {
            $clientIds[] = Client::insertGetId(array_merge($data, [
                'created_at' => Carbon::now()->subMonths(rand(1, 12)),
                'updated_at' => Carbon::now()
            ]));
        }

        // 3. PRODUCTS (6 cybersecurity products)
        $productData = [
            ['name' => 'Kaspersky Endpoint Security', 'type' => 'software', 'price' => 199.99, 'description' => 'Advanced multi-layered protection for endpoints.'],
            ['name' => 'Bitdefender GravityZone', 'type' => 'software', 'price' => 249.50, 'description' => 'Comprehensive enterprise cybersecurity platform.'],
            ['name' => 'Fortinet FortiGate Firewall', 'type' => 'hardware', 'price' => 1200.00, 'description' => 'Next-generation firewall for network security.'],
            ['name' => 'Cisco AnyConnect VPN', 'type' => 'licence', 'price' => 89.99, 'description' => 'Secure enterprise VPN connectivity.'],
            ['name' => 'Symantec Endpoint Protection', 'type' => 'software', 'price' => 175.00, 'description' => 'Threat protection and threat intelligence.'],
            ['name' => 'Sophos Intercept X', 'type' => 'software', 'price' => 210.00, 'description' => 'Advanced endpoint protection with AI.'],
        ];

        $productIds = [];
        foreach ($productData as $data) {
            $productIds[] = Product::insertGetId(array_merge($data, [
                'is_active' => true,
                'created_at' => Carbon::now()->subMonths(6),
                'updated_at' => Carbon::now()
            ]));
        }

        // 4. LICENCES (20 licences)
        // 8 active, 6 expiring_soon, 6 expired
        $licenceConfigs = array_merge(
            array_fill(0, 8, 'active'),
            array_fill(0, 6, 'expiring_soon'),
            array_fill(0, 6, 'expired')
        );

        $licenceIds = [];
        foreach ($licenceConfigs as $status) {
            $purchaseDate = Carbon::now()->subMonths(rand(6, 24));
            
            if ($status === 'active') {
                $expiryDate = Carbon::now()->addMonths(rand(6, 12));
            } elseif ($status === 'expiring_soon') {
                $expiryDate = Carbon::now()->addDays(rand(1, 29));
            } else {
                $expiryDate = Carbon::now()->subDays(rand(1, 60));
            }

            $key = strtoupper(Str::random(4)).'-'.strtoupper(Str::random(4)).'-'.strtoupper(Str::random(4)).'-'.strtoupper(Str::random(4));

            $licenceIds[] = Licence::insertGetId([
                'client_id' => $clientIds[array_rand($clientIds)],
                'product_id' => $productIds[array_rand($productIds)],
                'licence_key' => $key,
                'purchase_date' => $purchaseDate,
                'expiry_date' => $expiryDate,
                'seats' => rand(10, 100),
                'status' => $status,
                'created_at' => $purchaseDate,
                'updated_at' => Carbon::now()
            ]);
        }

        // 5. TICKETS (25 tickets)
        $ticketConfigs = array_merge(
            array_fill(0, 8, 'open'),
            array_fill(0, 7, 'in_progress'),
            array_fill(0, 6, 'resolved'),
            array_fill(0, 4, 'closed')
        );

        $subjects = [
            'Antivirus not updating signatures',
            'VPN connection failed for remote users',
            'Firewall blocking legitimate traffic',
            'Licence activation error on new server',
            'Ransomware alert in accounting department',
            'Slow scan performance on endpoints',
            'Cannot access FortiGate dashboard',
            'Sophos intercepting critical application',
            'Bitdefender installation failing',
            'Cisco AnyConnect profile mismatch'
        ];
        $priorities = ['low', 'medium', 'high', 'critical'];
        $categories = ['technical', 'billing', 'licence', 'general'];

        foreach ($ticketConfigs as $index => $status) {
            $createdAt = Carbon::now()->subDays(rand(1, 90))->subHours(rand(1, 24));
            $resolvedAt = in_array($status, ['resolved', 'closed']) ? (clone $createdAt)->addDays(rand(1, 5)) : null;

            $ticketId = DB::table('tickets')->insertGetId([
                'ticket_number' => 'TKT-' . strtoupper(Str::random(8)),
                'client_id' => $clientIds[array_rand($clientIds)],
                'created_by' => $agents[array_rand($agents)],
                'assigned_to' => in_array($status, ['open']) && rand(0,1) ? null : $techs[array_rand($techs)],
                'licence_id' => rand(0, 1) ? $licenceIds[array_rand($licenceIds)] : null,
                'subject' => $subjects[array_rand($subjects)],
                'description' => 'We are experiencing an issue with our system. Please assist as soon as possible.',
                'priority' => $priorities[array_rand($priorities)],
                'status' => $status,
                'category' => $categories[array_rand($categories)],
                'resolved_at' => $resolvedAt,
                'created_at' => $createdAt,
                'updated_at' => $resolvedAt ?? Carbon::now()
            ]);

            // 6. TICKET NOTES (2 to 4 per ticket)
            $numNotes = rand(2, 4);
            $noteTime = clone $createdAt;
            
            for ($i = 0; $i < $numNotes; $i++) {
                $noteTime->addHours(rand(1, 12));
                
                // Mix of agent and tech users
                $noteUserId = rand(0, 1) ? $agents[array_rand($agents)] : $techs[array_rand($techs)];
                
                $noteTexts = [
                    'Investigating the issue. Logs have been requested from the client.',
                    'Client provided the logs. Analyzing the traffic patterns now.',
                    'Found a misconfiguration in the policy rule. Testing a fix.',
                    'Applied the patch. Monitoring the system for stability.',
                    'The issue seems to be related to the recent Windows update. Applying workaround.',
                    'Please verify if the service is back online.',
                    'Issue resolved after restarting the service.'
                ];

                DB::table('ticket_notes')->insert([
                    'ticket_id' => $ticketId,
                    'user_id' => $noteUserId,
                    'note' => $noteTexts[array_rand($noteTexts)],
                    'type' => 'comment',
                    'is_internal' => rand(0, 3) === 0, // 25% internal
                    'created_at' => $noteTime,
                    'updated_at' => $noteTime
                ]);
            }
        }

        // 7. NOTIFICATIONS (10 notifications for Admin)
        $notifTypes = [
            ['title' => 'Licence Expiring Soon', 'msg' => 'A licence for OCP Group is expiring in 5 days.', 'type' => 'LicenceAlert', 'icon' => 'warning'],
            ['title' => 'Overdue Ticket', 'msg' => 'Ticket TKT-X123 has been open for 48 hours.', 'type' => 'TicketAlert', 'icon' => 'danger'],
            ['title' => 'New Client Registered', 'msg' => 'Inwi has been added to the system.', 'type' => 'System', 'icon' => 'info'],
            ['title' => 'High Priority Ticket', 'msg' => 'A critical ransomware alert ticket was opened.', 'type' => 'TicketAlert', 'icon' => 'danger'],
            ['title' => 'Licence Expired', 'msg' => 'BMCE Bank Kaspersky licence has expired.', 'type' => 'LicenceAlert', 'icon' => 'danger']
        ];

        for ($i = 0; $i < 10; $i++) {
            $notif = $notifTypes[array_rand($notifTypes)];
            $isRead = rand(0, 1);
            $createdAt = Carbon::now()->subDays(rand(1, 10))->subHours(rand(1, 24));
            
            DB::table('app_notifications')->insert([
                'user_id' => $admin->id,
                'title' => $notif['title'],
                'message' => $notif['msg'],
                'type' => $notif['type'],
                'url' => '#',
                'read_at' => $isRead ? (clone $createdAt)->addHours(rand(1, 5)) : null,
                'created_at' => $createdAt,
                'updated_at' => $createdAt
            ]);
        }

        DB::statement('SET FOREIGN_KEY_CHECKS=1;');
    }
}
