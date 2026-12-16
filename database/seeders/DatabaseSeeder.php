<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Role;
use App\Models\User;
use App\Models\Category;
use App\Models\Supplier;
use App\Models\Product;
use App\Models\StockMovement;
use App\Models\CashTransaction;
use App\Enums\RoleEnum;
use App\Enums\StockMovementType;
use App\Enums\CashTransactionType;
use App\Services\TransactionService;
use App\Services\StockService;
use App\Services\CashService;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Roles
        $adminRole = Role::create([
            'name' => RoleEnum::ADMIN->value,
            'display_name' => 'Administrator',
        ]);

        $cashierRole = Role::create([
            'name' => RoleEnum::CASHIER->value,
            'display_name' => 'Kasir',
        ]);

        $ownerRole = Role::create([
            'name' => RoleEnum::OWNER->value,
            'display_name' => 'Owner / Manager',
        ]);

        // 2. Users
        $admin = User::create([
            'role_id' => $adminRole->id,
            'name' => 'Admin Agen Galon & Gas',
            'email' => 'admin@pos.com',
            'password' => Hash::make('password'),
            'is_active' => true,
        ]);

        $cashier = User::create([
            'role_id' => $cashierRole->id,
            'name' => 'Kasir 1',
            'email' => 'kasir@pos.com',
            'password' => Hash::make('password'),
            'is_active' => true,
        ]);

        $owner = User::create([
            'role_id' => $ownerRole->id,
            'name' => 'Owner Agen',
            'email' => 'owner@pos.com',
            'password' => Hash::make('password'),
            'is_active' => true,
        ]);

        // 3. Categories
        $catGalonPabrik = Category::create([
            'name' => 'Galon Pabrikan',
            'slug' => 'galon-pabrikan',
            'description' => 'Air minum galon bermerek (Aqua, Le Minerale, Cleo)',
        ]);

        $catGalonIsiUlang = Category::create([
            'name' => 'Galon Isi Ulang',
            'slug' => 'galon-isi-ulang',
            'description' => 'Air minum isi ulang depot (Mineral / RO)',
        ]);

        $catGas = Category::create([
            'name' => 'Gas LPG',
            'slug' => 'gas-lpg',
            'description' => 'Tabung isi ulang gas LPG subsidi dan non-subsidi',
        ]);

        // 4. Suppliers
        $supAirPabrik = Supplier::create([
            'name' => 'Aglai Gas Galon',
            'phone' => '0123456',
            'email' => 'order@tirtadistribusi.co.id',
            'address' => 'Jl. Candisari No. 27c',
            'contact_person' => 'Agus',
        ]);

        $supDepot = Supplier::create([
            'name' => 'Depot Sumber Air RO & Bahan Galon',
            'phone' => '0812-3456-7890',
            'email' => 'supply@sumberairro.id',
            'address' => 'Jl. Slamet Riyadi No. 120',
            'contact_person' => 'Slamet Riyanto',
        ]);

        $supGas = Supplier::create([
            'name' => 'PT Mitra Energi Gas (Agen Resmi LPG)',
            'phone' => '0271-654321',
            'email' => 'distribusi@mitraenergigas.co.id',
            'address' => 'Kawasan Industri Palur, Karanganyar',
            'contact_person' => 'Agus Setiawan',
        ]);

        // 5. Products (Harga merupakan estimasi pasaran umum, sesuaikan dengan harga agen Anda)
        $productsData = [
            // --- GALON ---
            [
                'category_id' => $catGalonPabrik->id,
                'supplier_id' => $supAirPabrik->id,
                'sku' => 'GLN-001',
                'barcode' => '8996001600011',
                'name' => 'Galon Aqua 19L (Isi / Tukar Galon)',
                'purchase_price' => 17500,
                'selling_price' => 21000,
                'stock' => 60,
                'min_stock' => 15,
                'image' => 'https://placehold.co/400x400/e0f2fe/0369a1?text=Galon+Aqua',
            ],
            [
                'category_id' => $catGalonPabrik->id,
                'supplier_id' => $supAirPabrik->id,
                'sku' => 'GLN-002',
                'barcode' => '8996001600028',
                'name' => 'Galon Le Minerale 15L (Sekali Pakai)',
                'purchase_price' => 18000,
                'selling_price' => 22000,
                'stock' => 50,
                'min_stock' => 15,
                'image' => 'https://placehold.co/400x400/dbeafe/1d4ed8?text=Le+Minerale',
            ],
            [
                'category_id' => $catGalonPabrik->id,
                'supplier_id' => $supAirPabrik->id,
                'sku' => 'GLN-003',
                'barcode' => '8996001600035',
                'name' => 'Galon Cleo 19L (Isi / Tukar Galon)',
                'purchase_price' => 16500,
                'selling_price' => 20000,
                'stock' => 40,
                'min_stock' => 10,
                'image' => 'https://placehold.co/400x400/ffedd5/c2410c?text=Galon+Cleo',
            ],
            [
                'category_id' => $catGalonIsiUlang->id,
                'supplier_id' => $supDepot->id,
                'sku' => 'GLN-004',
                'barcode' => '8996001600042',
                'name' => 'Galon Isi Ulang 19L (Air RO / Mineral)',
                'purchase_price' => 3000,
                'selling_price' => 6000,
                'stock' => 150,
                'min_stock' => 30,
                'image' => 'https://placehold.co/400x400/cffafe/0e7490?text=Isi+Ulang',
            ],

            // --- GAS LPG ---
            [
                'category_id' => $catGas->id,
                'supplier_id' => $supGas->id,
                'sku' => 'GAS-001',
                'barcode' => '8996002700018',
                'name' => 'Gas LPG 3 Kg (Isi / Tukar Tabung)',
                'purchase_price' => 16000,
                'selling_price' => 20000,
                'stock' => 80,
                'min_stock' => 20,
                'image' => 'https://placehold.co/400x400/dcfce7/15803d?text=Gas+3+Kg',
            ],
            [
                'category_id' => $catGas->id,
                'supplier_id' => $supGas->id,
                'sku' => 'GAS-002',
                'barcode' => '8996002700025',
                'name' => 'Gas LPG 12 Kg (Isi / Tukar Tabung)',
                'purchase_price' => 185000,
                'selling_price' => 205000,
                'stock' => 4, // Low stock test!
                'min_stock' => 5,
                'image' => 'https://placehold.co/400x400/fce7f3/be185d?text=Gas+12+Kg',
            ],
        ];

        foreach ($productsData as $pData) {
            $prod = Product::create($pData);

            // Record initial stock movement
            StockMovement::create([
                'product_id' => $prod->id,
                'user_id' => $admin->id,
                'type' => StockMovementType::IN,
                'quantity' => $prod->stock,
                'stock_before' => 0,
                'stock_after' => $prod->stock,
                'reference_type' => 'initial_stock',
                'reference_id' => null,
                'note' => 'Stok awal setup sistem agen galon & gas',
            ]);
        }

        // 6. Initial Cash
        CashTransaction::create([
            'user_id' => $admin->id,
            'type' => CashTransactionType::IN,
            'amount' => 1000000.00,
            'description' => 'Modal kas awal kasir',
            'reference_type' => 'opening_balance',
            'date' => now()->toDateString(),
        ]);

        // 7. Seed Transactions
        $this->seedTransactions($cashier->id);
    }

    private function seedTransactions(int $userId): void
    {
        $transactionService = new TransactionService(new StockService(), new CashService());
        $products = Product::all();
        $methods = ['cash', 'cash', 'cash', 'cash', 'debit', 'qris'];

        for ($i = 6; $i >= 0; $i--) { // 7 hari terakhir
            $date = Carbon::today()->subDays($i);
            $trxCount = rand(4, 8);

            for ($j = 0; $j < $trxCount; $j++) {
                $items = [];
                $total = 0;

                // Ambil 1-3 produk unik per transaksi (mencegah product_id ganda)
                $itemCount = rand(1, min(3, $products->count()));
                $selectedProducts = $products->random($itemCount);

                foreach ($selectedProducts as $selected) {
                    $prod = Product::find($selected->id);
                    if (!$prod || $prod->stock < 1) {
                        continue;
                    }

                    $qty = min(rand(1, 3), $prod->stock);

                    $items[] = [
                        'product_id' => $prod->id,
                        'quantity' => $qty,
                        'discount' => 0,
                    ];
                    $total += $prod->selling_price * $qty;
                }

                if (empty($items)) {
                    continue;
                }

                $method = $methods[array_rand($methods)];
                $paid = $method === 'cash' ? $total + (rand(0, 2) * 5000) : $total;

                Carbon::setTestNow($date->copy()->addHours(rand(7, 20))->addMinutes(rand(0, 59)));

                $trx = $transactionService->processTransaction($userId, $items, $paid, $method);

                // Simulasi 1 transaksi void
                if ($i === 2 && $j === 1) {
                    $transactionService->voidTransaction($trx, $userId);
                }
            }
        }

        Carbon::setTestNow(); // reset waktu
    }
}