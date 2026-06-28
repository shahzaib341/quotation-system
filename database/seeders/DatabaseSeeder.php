<?php

namespace Database\Seeders;

use App\Models\Customer;
use App\Models\Product;
use App\Models\Quotation;
use App\Models\QuotationItem;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            ['name' => 'Admin User', 'email' => 'admin@example.com'],
            ['name' => 'Test User', 'email' => 'test@example.com'],
        ];

        foreach ($users as $user) {
            User::query()->firstOrCreate(
                ['email' => $user['email']],
                [
                    'name' => $user['name'],
                    'password' => bcrypt('password'),
                    'email_verified_at' => now(),
                ]
            );
        }

        $customers = [
            ['name' => 'Acme Corporation', 'email' => 'contact@acme.com', 'phone' => '+1 555-0101', 'company' => 'Acme Corp', 'address' => "123 Business Ave\nNew York, NY 10001"],
            ['name' => 'Global Tech Ltd', 'email' => 'sales@globaltech.com', 'phone' => '+1 555-0102', 'company' => 'Global Tech', 'address' => "456 Innovation Blvd\nSan Francisco, CA 94102"],
            ['name' => 'Sunrise Retail', 'email' => 'info@sunrise.com', 'phone' => '+1 555-0103', 'company' => 'Sunrise Retail', 'address' => "789 Market St\nChicago, IL 60601"],
            ['name' => 'Blue Ocean Services', 'email' => 'hello@blueocean.com', 'phone' => '+1 555-0104', 'company' => 'Blue Ocean', 'address' => "321 Harbor Rd\nMiami, FL 33101"],
            ['name' => 'Metro Construction', 'email' => 'projects@metro.com', 'phone' => '+1 555-0105', 'company' => 'Metro Construction', 'address' => "654 Builder Lane\nHouston, TX 77001"],
        ];

        foreach ($customers as $data) {
            Customer::query()->firstOrCreate(['email' => $data['email']], $data);
        }

        $products = [
            ['name' => 'Web Development Package', 'sku' => 'WEB-001', 'description' => 'Custom website development', 'unit_price' => 2500.00],
            ['name' => 'Mobile App Development', 'sku' => 'MOB-001', 'description' => 'iOS and Android app development', 'unit_price' => 5000.00],
            ['name' => 'UI/UX Design', 'sku' => 'DES-001', 'description' => 'User interface and experience design', 'unit_price' => 1500.00],
            ['name' => 'SEO Optimization', 'sku' => 'SEO-001', 'description' => 'Search engine optimization service', 'unit_price' => 800.00],
            ['name' => 'Cloud Hosting (Annual)', 'sku' => 'CLD-001', 'description' => 'Annual cloud hosting plan', 'unit_price' => 1200.00],
            ['name' => 'IT Support (Monthly)', 'sku' => 'SUP-001', 'description' => 'Monthly IT support contract', 'unit_price' => 500.00],
            ['name' => 'Database Setup', 'sku' => 'DB-001', 'description' => 'Database design and setup', 'unit_price' => 900.00],
            ['name' => 'Training Session', 'sku' => 'TRN-001', 'description' => 'Staff training session (per day)', 'unit_price' => 350.00],
        ];

        foreach ($products as $data) {
            Product::query()->firstOrCreate(['sku' => $data['sku']], $data);
        }

        if (Quotation::count() === 0) {
            $this->seedQuotations();
        }
    }

    private function seedQuotations(): void
    {
        $quotations = [
            [
                'customer_email' => 'contact@acme.com',
                'number' => 'QT-2026-0001',
                'status' => 'sent',
                'tax_rate' => 10,
                'items' => [
                    ['sku' => 'WEB-001', 'qty' => 1],
                    ['sku' => 'DES-001', 'qty' => 1],
                ],
            ],
            [
                'customer_email' => 'sales@globaltech.com',
                'number' => 'QT-2026-0002',
                'status' => 'accepted',
                'tax_rate' => 10,
                'items' => [
                    ['sku' => 'MOB-001', 'qty' => 1],
                    ['sku' => 'CLD-001', 'qty' => 1],
                ],
            ],
            [
                'customer_email' => 'info@sunrise.com',
                'number' => 'QT-2026-0003',
                'status' => 'draft',
                'tax_rate' => 8,
                'items' => [
                    ['sku' => 'SEO-001', 'qty' => 2],
                    ['sku' => 'SUP-001', 'qty' => 6],
                ],
            ],
            [
                'customer_email' => 'hello@blueocean.com',
                'number' => 'QT-2026-0004',
                'status' => 'sent',
                'tax_rate' => 10,
                'items' => [
                    ['sku' => 'DB-001', 'qty' => 1],
                    ['sku' => 'TRN-001', 'qty' => 3],
                ],
            ],
        ];

        foreach ($quotations as $index => $data) {
            $customer = Customer::where('email', $data['customer_email'])->first();

            $quotation = Quotation::create([
                'customer_id' => $customer->id,
                'quotation_number' => $data['number'],
                'issue_date' => now()->subDays(10 - $index)->toDateString(),
                'expiry_date' => now()->addDays(20 + $index)->toDateString(),
                'status' => $data['status'],
                'tax_rate' => $data['tax_rate'],
                'notes' => 'Thank you for your business.',
            ]);

            foreach ($data['items'] as $itemData) {
                $product = Product::where('sku', $itemData['sku'])->first();
                $qty = $itemData['qty'];

                QuotationItem::create([
                    'quotation_id' => $quotation->id,
                    'product_id' => $product->id,
                    'description' => $product->name,
                    'quantity' => $qty,
                    'unit_price' => $product->unit_price,
                    'line_total' => round($qty * $product->unit_price, 2),
                ]);
            }

            $quotation->recalculateTotals();
        }
    }
}
