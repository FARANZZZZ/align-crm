<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Lead;
use App\Models\Customer;
use App\Models\Deal;
use App\Models\Task;
use App\Models\Note;
use Illuminate\Database\Seeder;

class CrmSeeder extends Seeder
{
    public function run(): void
    {
        // Create a demo user (or use the first existing one)
        $user = User::firstOrCreate(
            ['email' => 'demo@crm.test'],
            [
                'name' => 'Demo User',
                'password' => bcrypt('password'),
                'email_verified_at' => now(),
            ]
        );

        // --- Leads ---
        $leadsData = [
            ['name' => 'Ayesha Khan', 'email' => 'ayesha@brightretail.com', 'phone' => '0300-1234567', 'company' => 'Bright Retail', 'source' => 'Website', 'status' => 'new'],
            ['name' => 'Bilal Ahmed', 'email' => 'bilal@nexatech.pk', 'phone' => '0321-9876543', 'company' => 'NexaTech Solutions', 'source' => 'Referral', 'status' => 'contacted'],
            ['name' => 'Sara Malik', 'email' => 'sara@urbanstyle.pk', 'phone' => '0333-4455667', 'company' => 'Urban Style', 'source' => 'LinkedIn', 'status' => 'qualified'],
            ['name' => 'Hamza Raza', 'email' => 'hamza@digitalwave.pk', 'phone' => '0345-1122334', 'company' => 'Digital Wave', 'source' => 'Cold Call', 'status' => 'lost'],
            ['name' => 'Fatima Sheikh', 'email' => 'fatima@greenfoods.pk', 'phone' => '0301-9988776', 'company' => 'Green Foods Co.', 'source' => 'Website', 'status' => 'new'],
        ];

        $leads = collect($leadsData)->map(fn ($data) => Lead::create($data + ['user_id' => $user->id]));

        // --- Convert 2 leads into customers ---
        $customer1 = Customer::create([
            'user_id' => $user->id,
            'lead_id' => $leads[1]->id, // Bilal
            'name' => $leads[1]->name,
            'email' => $leads[1]->email,
            'phone' => $leads[1]->phone,
            'company' => $leads[1]->company,
        ]);
        $leads[1]->update(['status' => 'converted']);

        $customer2 = Customer::create([
            'user_id' => $user->id,
            'lead_id' => $leads[2]->id, // Sara
            'name' => $leads[2]->name,
            'email' => $leads[2]->email,
            'phone' => $leads[2]->phone,
            'company' => $leads[2]->company,
        ]);
        $leads[2]->update(['status' => 'converted']);

        // --- A few standalone customers (not from leads) ---
        $customer3 = Customer::create([
            'user_id' => $user->id,
            'name' => 'Imran Qureshi',
            'email' => 'imran@qureshilogistics.pk',
            'phone' => '0312-5566778',
            'company' => 'Qureshi Logistics',
        ]);

        $customer4 = Customer::create([
            'user_id' => $user->id,
            'name' => 'Nadia Iqbal',
            'email' => 'nadia@sunrisebakery.pk',
            'phone' => '0322-3344556',
            'company' => 'Sunrise Bakery',
        ]);

        $customers = collect([$customer1, $customer2, $customer3, $customer4]);

        // --- Deals ---
        $dealsData = [
            ['customer' => $customer1, 'title' => 'Website Redesign Package', 'value' => 250000, 'stage' => 'negotiation', 'expected_close_date' => now()->addDays(10)],
            ['customer' => $customer1, 'title' => 'Monthly SEO Retainer', 'value' => 45000, 'stage' => 'proposal', 'expected_close_date' => now()->addDays(20)],
            ['customer' => $customer2, 'title' => 'E-commerce Platform Build', 'value' => 600000, 'stage' => 'new', 'expected_close_date' => now()->addDays(30)],
            ['customer' => $customer3, 'title' => 'Fleet Management Software', 'value' => 800000, 'stage' => 'won', 'expected_close_date' => now()->subDays(5)],
            ['customer' => $customer3, 'title' => 'Logistics Dashboard Add-on', 'value' => 120000, 'stage' => 'negotiation', 'expected_close_date' => now()->addDays(15)],
            ['customer' => $customer4, 'title' => 'POS System Setup', 'value' => 90000, 'stage' => 'lost', 'expected_close_date' => now()->subDays(2)],
            ['customer' => $customer4, 'title' => 'Branding & Packaging Design', 'value' => 75000, 'stage' => 'proposal', 'expected_close_date' => now()->addDays(12)],
        ];

        $deals = collect($dealsData)->map(fn ($data) => Deal::create([
            'user_id' => $user->id,
            'customer_id' => $data['customer']->id,
            'title' => $data['title'],
            'value' => $data['value'],
            'stage' => $data['stage'],
            'expected_close_date' => $data['expected_close_date'],
        ]));

        // --- Tasks (mix of leads, customers, deals) ---
        Task::create(['user_id' => $user->id, 'title' => 'Follow up on proposal', 'due_date' => now()->addDays(2), 'taskable_type' => Deal::class, 'taskable_id' => $deals[1]->id]);
        Task::create(['user_id' => $user->id, 'title' => 'Send contract for signature', 'due_date' => now()->addDays(1), 'taskable_type' => Deal::class, 'taskable_id' => $deals[0]->id]);
        Task::create(['user_id' => $user->id, 'title' => 'Initial discovery call', 'due_date' => now()->addDays(3), 'taskable_type' => Lead::class, 'taskable_id' => $leads[0]->id]);
        Task::create(['user_id' => $user->id, 'title' => 'Check in after onboarding', 'due_date' => now()->addDays(5), 'taskable_type' => Customer::class, 'taskable_id' => $customer3->id]);
        Task::create(['user_id' => $user->id, 'title' => 'Send Q3 invoice', 'due_date' => now()->subDays(1), 'completed' => true, 'taskable_type' => Customer::class, 'taskable_id' => $customer1->id]);

        // --- Notes ---
        Note::create(['user_id' => $user->id, 'body' => 'Client is price-sensitive, offered a 10% discount on the retainer.', 'notable_type' => Deal::class, 'notable_id' => $deals[1]->id]);
        Note::create(['user_id' => $user->id, 'body' => 'Prefers WhatsApp over email for quick updates.', 'notable_type' => Customer::class, 'notable_id' => $customer1->id]);
        Note::create(['user_id' => $user->id, 'body' => 'Referred by an existing client — warm lead.', 'notable_type' => Lead::class, 'notable_id' => $leads[1]->id]);
        Note::create(['user_id' => $user->id, 'body' => 'Deal lost to a competitor offering a lower price point.', 'notable_type' => Deal::class, 'notable_id' => $deals[5]->id]);

        $this->command->info('CRM sample data seeded. Login: demo@crm.test / password');
    }
}
