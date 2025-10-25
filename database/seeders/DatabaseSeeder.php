<?php

namespace Database\Seeders;

use App\Models\Branch;
use App\Models\User;
use App\Models\ServiceType;
use App\Models\Customer;
use App\Models\LaundryTransaction;
use App\Models\InventoryItem;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        // Create branches
        Branch::factory()->create(['name' => 'Main Branch', 'location' => 'Downtown']);
        Branch::factory()->create(['name' => 'West Branch', 'location' => 'Suburbs']);

        // Create users
        User::factory()->create([
            'name' => 'Admin',
            'email' => 'admin@example.com',
            'role' => 'admin',
            'branch_id' => 1,
        ]);
        User::factory()->create([
            'name' => 'Staff',
            'email' => 'staff@example.com',
            'role' => 'staff',
            'branch_id' => 1,
        ]);

        // Create service types
        ServiceType::factory()->create(['name' => 'Wash & Fold', 'price' => 100]);
        ServiceType::factory()->create(['name' => 'Dry Cleaning', 'price' => 200]);

        // Create customers
        Customer::factory()->create(['name' => 'John Doe', 'phone' => '1234567890']);
        Customer::factory()->create(['name' => 'Jane Smith', 'phone' => '0987654321']);

        // Create transactions
        LaundryTransaction::factory()->create([
            'user_id' => 2,
            'branch_id' => 1,
            'service_type_id' => 1,
            'customer_id' => 1,
            'customer_name' => 'John Doe',
            'amount' => 100,
            'status' => 'received',
            'created_at' => now(),
        ]);
        LaundryTransaction::factory()->create([
            'user_id' => 2,
            'branch_id' => 1,
            'service_type_id' => 2,
            'customer_id' => 1,
            'customer_name' => 'John Doe',
            'amount' => 200,
            'status' => 'delivered',
            'created_at' => now(),
        ]);

        // Create inventory items
        InventoryItem::factory()->create([
            'branch_id' => 1,
            'name' => 'Detergent',
            'quantity' => 5,
            'unit' => 'kg',
        ]);
        InventoryItem::factory()->create([
            'branch_id' => 1,
            'name' => 'Fabric Softener',
            'quantity' => 15,
            'unit' => 'liters',
        ]);
    }
}

