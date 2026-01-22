<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Tenants;
use App\Models\Payments;
use Carbon\Carbon;

class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        // Create a demo user (landlord)
        $user = User::firstOrCreate(
            ['email' => 'landlord@tenantbook.com'],
            [
                'name' => 'Jane Landlord',
                'password' => bcrypt('password'),
            ]
        );

        // Create demo tenants
        $tenants = [
            [
                'name' => 'John Smith',
                'email' => 'john.smith@email.com',
                'phone' => '(555) 123-4567',
                'property_unit' => 'Flat 4B',
                'rent_amount' => 15000,
                'due_date' => 1,
                'security_deposit' => 30000,
                'lease_start' => '2023-01-01',
                'lease_end' => '2024-12-31',
            ],
            [
                'name' => 'Sarah Johnson',
                'email' => 'sarah.j@email.com',
                'phone' => '(555) 234-5678',
                'property_unit' => 'House #12',
                'rent_amount' => 20000,
                'due_date' => 5,
                'security_deposit' => 40000,
                'lease_start' => '2023-03-01',
                'lease_end' => '2024-12-31',
            ],
            [
                'name' => 'Michael Chen',
                'email' => 'mchen@email.com',
                'phone' => '(555) 345-6789',
                'property_unit' => 'Apt 2A',
                'rent_amount' => 12000,
                'due_date' => 10,
                'security_deposit' => 24000,
                'lease_start' => '2023-02-15',
                'lease_end' => '2024-12-31',
            ],
            [
                'name' => 'Emily Rodriguez',
                'email' => 'emily.r@email.com',
                'phone' => '(555) 456-7890',
                'property_unit' => 'Studio 5C',
                'rent_amount' => 18000,
                'due_date' => 1,
                'security_deposit' => 36000,
                'lease_start' => '2023-04-01',
                'lease_end' => '2024-12-31',
            ],
        ];

        foreach ($tenants as $tenantData) {
            $tenant = Tenants::firstOrCreate(
                [
                    'email' => $tenantData['email'],
                    'user_id' => $user->id
                ],
                $tenantData + ['user_id' => $user->id]
            );

            // Create payment history for each tenant
            $months = ['2023-08', '2023-09', '2023-10'];
            foreach ($months as $index => $month) {
                $rentMonth = Carbon::parse($month . '-01');
                $paymentDate = $rentMonth->copy()->addDays($tenant->due_date - 1);
                
                // Make some payments late
                $isLate = rand(0, 10) > 7;
                if ($isLate) {
                    $paymentDate->addDays(rand(3, 10));
                }

                Payments::firstOrCreate(
                    [
                        'tenant_id' => $tenant->id,
                        'rent_month' => $rentMonth->format('Y-m-d'),
                    ],
                    [
                        'amount' => $tenant->rent_amount,
                        'payment_date' => $paymentDate->format('Y-m-d'),
                        'payment_method' => ['cash', 'bank', 'bkash'][rand(0, 2)],
                        'status' => 'completed',
                        'receipt_sent' => true,
                        'notes' => $isLate ? 'Late payment' : null,
                    ]
                );
            }
        }

        $this->command->info('Demo data seeded successfully!');
        $this->command->info('Login credentials:');
        $this->command->info('Email: landlord@tenantbook.com');
        $this->command->info('Password: password');
    }
}
