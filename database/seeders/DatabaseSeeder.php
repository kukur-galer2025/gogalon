<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Sale;
use App\Models\Cost;
use App\Models\Asset;
use App\Models\Supply;
use App\Models\History;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        
        // Truncate existing data to start fresh (except users to keep passwords if changed)
        Sale::truncate();
        Cost::truncate();
        Asset::truncate();
        Supply::truncate();
        History::truncate();
        \App\Models\Customer::truncate();
        \App\Models\Category::truncate();

        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        // 1. Users
        $admin = User::create(['name' => 'Admin GO GALON', 'email' => 'admin@gogalon.com', 'password' => bcrypt('password'), 'role' => 'admin']);
        $pemilik = User::create(['name' => 'Pemilik Usaha', 'email' => 'pemilik@gogalon.com', 'password' => bcrypt('password'), 'role' => 'pemilik']);
        $karyawan = User::create(['name' => 'Kasir / Operator', 'email' => 'karyawan@gogalon.com', 'password' => bcrypt('password'), 'role' => 'karyawan']);

        $now = Carbon::now();

        // Categories
        $categories = [
            ['name' => 'Listrik', 'type' => 'cost'],
            ['name' => 'Gaji Karyawan', 'type' => 'cost'],
            ['name' => 'Sewa Tempat', 'type' => 'cost'],
            ['name' => 'Servis Mesin', 'type' => 'cost'],
            ['name' => 'Bahan Baku', 'type' => 'cost'],
            ['name' => 'Transportasi', 'type' => 'cost'],
            ['name' => 'Lainnya', 'type' => 'cost'],
            
            ['name' => 'Mesin Utama', 'type' => 'asset'],
            ['name' => 'Mesin Pendukung', 'type' => 'asset'],
            ['name' => 'Wadah', 'type' => 'asset'],
            ['name' => 'Peralatan', 'type' => 'asset'],
            ['name' => 'Infrastruktur', 'type' => 'asset'],
            ['name' => 'Komponen', 'type' => 'asset'],
            
            ['name' => 'Wadah', 'type' => 'supply'],
            ['name' => 'Filter', 'type' => 'supply'],
            ['name' => 'Membran', 'type' => 'supply'],
            ['name' => 'Kemasan', 'type' => 'supply'],
            ['name' => 'Kebersihan', 'type' => 'supply'],
        ];
        
        $catData = [];
        foreach ($categories as $cat) {
            $catData[] = [
                'name' => $cat['name'],
                'type' => $cat['type'],
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }
        \App\Models\Category::insert($catData);

        // 2. Sales (Data 7 hari terakhir agar chart di Laporan terisi)
        $customers = ['Budi', 'Siti', 'Pak RT', 'Bu Kos', 'Andi', 'Warung Bu Marni', 'Toko Berkah'];
        
        $customerData = [];
        foreach ($customers as $c) {
            $customerData[] = [
                'name' => $c,
                'phone' => '0812' . rand(10000000, 99999999),
                'address' => 'Alamat ' . $c,
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }
        \App\Models\Customer::insert($customerData);

        $salesData = [];
        for ($i = 6; $i >= 0; $i--) {
            // Generate 3-6 transaksi per hari
            $transactionsPerDay = rand(3, 6);
            for ($j = 0; $j < $transactionsPerDay; $j++) {
                $qty = rand(1, 5);
                $price = 5000;
                $date = Carbon::now()->subDays($i);
                
                $salesData[] = [
                    'customer_name' => $customers[array_rand($customers)],
                    'customer_phone' => '0812' . rand(10000000, 99999999),
                    'quantity' => $qty,
                    'price_per_gallon' => $price,
                    'total_price' => $qty * $price,
                    'transaction_date' => $date->format('Y-m-d'),
                    'payment_method' => ['Cash', 'Transfer', 'Hutang'][array_rand(['Cash', 'Transfer', 'Hutang'])],
                    'note' => '',
                    'created_at' => $date,
                    'updated_at' => $date,
                ];
            }
        }
        Sale::insert($salesData);

        // 3. Supplies (Bahan Baku)
        Supply::insert([
            ['name' => 'Tutup Galon Biru', 'category' => 'Kemasan', 'current_stock' => 500, 'min_stock' => 100, 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Tisu Galon', 'category' => 'Kebersihan', 'current_stock' => 150, 'min_stock' => 50, 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Segel Plastik', 'category' => 'Kemasan', 'current_stock' => 80, 'min_stock' => 100, 'created_at' => $now, 'updated_at' => $now], // Menipis
            ['name' => 'Filter Sedimen 10"', 'category' => 'Filter', 'current_stock' => 0, 'min_stock' => 5, 'created_at' => $now, 'updated_at' => $now], // Habis
            ['name' => 'Galon Kosong', 'category' => 'Wadah', 'current_stock' => 45, 'min_stock' => 20, 'created_at' => $now, 'updated_at' => $now],
        ]);

        // 4. Costs (Pengeluaran bulan ini)
        Cost::insert([
            ['category' => 'Listrik', 'description' => 'Tagihan listrik PLN bulanan', 'amount' => 350000, 'cost_date' => $now->copy()->subDays(5)->format('Y-m-d'), 'created_at' => $now, 'updated_at' => $now],
            ['category' => 'Gaji Karyawan', 'description' => 'Gaji mingguan Andi', 'amount' => 400000, 'cost_date' => $now->copy()->subDays(2)->format('Y-m-d'), 'created_at' => $now, 'updated_at' => $now],
            ['category' => 'Bahan Baku', 'description' => 'Beli stok tutup galon 1 karung', 'amount' => 125000, 'cost_date' => $now->copy()->subDays(10)->format('Y-m-d'), 'created_at' => $now, 'updated_at' => $now],
            ['category' => 'Lainnya', 'description' => 'Air minum & Kopi Karyawan', 'amount' => 25000, 'cost_date' => $now->copy()->subDays(1)->format('Y-m-d'), 'created_at' => $now, 'updated_at' => $now],
        ]);

        // 5. Assets (Inventaris)
        Asset::insert([
            ['name' => 'Mesin RO Kapasitas Besar', 'category' => 'Mesin Utama', 'condition' => 'Baik', 'unit' => 1, 'price' => 12000000, 'purchase_date' => '2023-01-15', 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Pompa Air Shimizu', 'category' => 'Mesin Pendukung', 'condition' => 'Perlu Servis', 'unit' => 2, 'price' => 600000, 'purchase_date' => '2023-05-10', 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Tandon Air 5000L', 'category' => 'Infrastruktur', 'condition' => 'Baik', 'unit' => 2, 'price' => 2500000, 'purchase_date' => '2023-01-15', 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Sepeda Motor Roda 3', 'category' => 'Peralatan', 'condition' => 'Rusak', 'unit' => 1, 'price' => 8500000, 'purchase_date' => '2022-11-20', 'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Sikat Galon Elektrik', 'category' => 'Peralatan', 'condition' => 'Baik', 'unit' => 1, 'price' => 850000, 'purchase_date' => '2024-02-12', 'created_at' => $now, 'updated_at' => $now],
        ]);

        // 6. History (Contoh Audit Log)
        History::insert([
            ['user_id' => $admin->id, 'menu' => 'Users', 'action' => 'edit', 'description' => 'Mengubah data user', 'before' => null, 'after' => null, 'created_at' => $now->copy()->subHours(2)],
            ['user_id' => $karyawan->id, 'menu' => 'Sales', 'action' => 'tambah', 'description' => 'Menambahkan transaksi penjualan baru sejumlah 5 Galon (Rp 25.000)', 'before' => null, 'after' => null, 'created_at' => $now->copy()->subHours(1)],
            ['user_id' => $pemilik->id, 'menu' => 'Cost', 'action' => 'tambah', 'description' => 'Mencatat pengeluaran: Listrik', 'before' => null, 'after' => null, 'created_at' => $now->copy()->subMinutes(30)],
            ['user_id' => $admin->id, 'menu' => 'Auth', 'action' => 'login', 'description' => 'Login ke sistem', 'before' => null, 'after' => null, 'created_at' => clone $now],
        ]);
    }
}
