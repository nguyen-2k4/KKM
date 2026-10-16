<?php

namespace Database\Seeders;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // #region Khởi tạo Người dùng (Admin & Khách hàng mẫu)
        $admin = User::firstOrCreate(
            ['email' => 'admin@kkm.vn'],
            [
                'name' => 'Administrator',
                'fullname' => 'Administrator KKM',
                'phone' => '0999999999',
                'address' => 'Trụ sở KKM Cosmetics, TP. Hồ Chí Minh',
                'password' => Hash::make('admin123'),
                'role' => 'admin',
            ]
        );

        $customersData = [
            [
                'email' => 'customer1@example.com',
                'name' => 'Nguyễn Văn An',
                'fullname' => 'Nguyễn Văn An',
                'phone' => '0901234567',
                'address' => '123 Nguyễn Huệ, Quận 1, TP. Hồ Chí Minh',
                'password' => Hash::make('password'),
                'role' => 'customer',
            ],
            [
                'email' => 'customer2@example.com',
                'name' => 'Trần Thị Bình',
                'fullname' => 'Trần Thị Bình',
                'phone' => '0912345678',
                'address' => '456 Cầu Giấy, Quận Cầu Giấy, Hà Nội',
                'password' => Hash::make('password'),
                'role' => 'customer',
            ],
            [
                'email' => 'customer3@example.com',
                'name' => 'Lê Hoàng Cường',
                'fullname' => 'Lê Hoàng Cường',
                'phone' => '0923456789',
                'address' => '789 Lê Duẩn, Quận Hải Châu, Đà Nẵng',
                'password' => Hash::make('password'),
                'role' => 'customer',
            ],
        ];

        $createdCustomers = [];
        foreach ($customersData as $c) {
            $createdCustomers[] = User::firstOrCreate(
                ['email' => $c['email']],
                $c
            );
        }
        // #endregion

        // #region Khởi tạo Dữ liệu Sản phẩm
        $productsData = array (
  0 => 
  array (
    'name' => 'Kem Dưỡng Ẩm Chuyên Sâu Wecure Moisture Cream 50ml',
    'brand' => 'Wecure',
    'category' => 'skin-care',
    'image' => 'kkm_prod_1.jpg',
    'price' => 450000.0,
    'old_price' => 520000.0,
    'rating' => 4.9,
    'review_count' => 128,
    'keywords' => 'kem dưỡng ẩm, wecure, moisture cream, phục hồi da',
    'description' => 'Kem dưỡng ẩm chuyên sâu giúp phục hồi hàng rào bảo vệ da, cấp ẩm suốt 24 giờ.',
    'ingredients' => 'Ceramide NP, Hyaluronic Acid, Centella Asiatica Extract',
    'usage_info' => 'Thoa một lượng vừa đủ lên mặt và cổ sau bước serum.',
    'is_new' => true,
    'is_hot' => true,
  ),
  1 => 
  array (
    'name' => 'Tinh Chất Phục Hồi Pink Rosa Serum 30ml',
    'brand' => 'Pink Rosa',
    'category' => 'skin-care',
    'image' => 'kkm_prod_2.jpg',
    'price' => 620000.0,
    'old_price' => 750000.0,
    'rating' => 4.8,
    'review_count' => 95,
    'keywords' => 'serum, pink rosa, tinh chất, sáng da',
    'description' => 'Serum chiết xuất hoa hồng dưỡng sáng da, làm mờ vết thâm và tăng độ đàn hồi.',
    'ingredients' => 'Niacinamide 5%, Rose Water, Peptide Complex',
    'usage_info' => 'Sử dụng 2-3 giọt mỗi sáng và tối.',
    'is_new' => false,
    'is_hot' => true,
  ),
  2 => 
  array (
    'name' => 'Sữa Rửa Mặt Dịu Nhẹ Rubato Cleansing Gel 150ml',
    'brand' => 'Rubato',
    'category' => 'skin-care',
    'image' => 'kkm_prod_3.jpg',
    'price' => 280000.0,
    'old_price' => 320000.0,
    'rating' => 4.6,
    'review_count' => 64,
    'keywords' => 'sữa rửa mặt, rubato, cleansing gel, sạch sâu',
    'description' => 'Gel rửa mặt độ pH chuẩn 5.5 giúp làm sạch bã nhờn mà không gây khô da.',
    'ingredients' => 'Salicylic Acid 0.5%, Tea Tree Leaf Oil, Panthenol',
    'usage_info' => 'Lấy lượng vừa đủ, tạo bọt nhẹ và massage lên da ướt.',
    'is_new' => true,
    'is_hot' => false,
  ),
  3 => 
  array (
    'name' => 'Nước Hoa Cao Cấp 17Hours Eau De Parfum 50ml',
    'brand' => '17Hours',
    'category' => 'perfume',
    'image' => 'kkm_prod_4.jpg',
    'price' => 1250000.0,
    'old_price' => 1500000.0,
    'rating' => 5.0,
    'review_count' => 210,
    'keywords' => 'nước hoa, 17hours, edp, lưu hương lâu',
    'description' => 'Hương thơm sang trọng quyến rũ với tầng hương hoa nhài và gỗ tuyết tùng lưu hương đến 12h.',
    'ingredients' => 'Alcohol Denat, Parfum (Fragrance), Aqua (Water)',
    'usage_info' => 'Xịt lên các điểm xung huyết như cổ tay, sau tai và cổ.',
    'is_new' => false,
    'is_hot' => true,
  ),
  4 => 
  array (
    'name' => 'Sữa Tắm Dưỡng Thể Pink Rosa Body Wash 400ml',
    'brand' => 'Pink Rosa',
    'category' => 'body-care',
    'image' => 'kkm_prod_5.jpg',
    'price' => 340000.0,
    'old_price' => 400000.0,
    'rating' => 4.7,
    'review_count' => 45,
    'keywords' => 'sữa tắm, pink rosa, body wash, thơm mát',
    'description' => 'Sữa tắm hương hoa hồng giúp da cơ thể mềm mịn và tỏa hương tự nhiên.',
    'ingredients' => 'Shea Butter, Coconut Oil, Rose Extract',
    'usage_info' => 'Tạo bọt với bông tắm và xả sạch với nước ấm.',
    'is_new' => true,
    'is_hot' => false,
  )
);

        $createdProducts = [];
        foreach ($productsData as $p) {
            $createdProducts[] = Product::updateOrCreate(
                ['name' => $p['name']],
                $p
            );
        }
        // #endregion

        // #region Khởi tạo Đơn hàng mẫu & Chi tiết đơn hàng
        if (Order::count() === 0) {
            $customer1 = $createdCustomers[0];
            $customer2 = $createdCustomers[1];

            $order1 = Order::create([
                'user_id' => $customer1->id,
                'customer_name' => $customer1->fullname,
                'customer_phone' => $customer1->phone,
                'customer_email' => $customer1->email,
                'customer_address' => $customer1->address,
                'payment_method' => 'MoMo',
                'total_amount' => 1070000.00,
                'status' => 'Completed',
                'created_at' => now()->subDays(3),
                'customer_note' => 'Giao giờ hành chính giúp em ạ.',
                'shipping_code' => 'GHN123456789',
                'estimated_delivery_date' => now()->subDay(),
                'idempotency_key' => (string) Str::uuid(),
            ]);

            OrderItem::create([
                'order_id' => $order1->id,
                'product_id' => $createdProducts[0]->id,
                'quantity' => 1,
                'price' => 450000.00,
            ]);

            OrderItem::create([
                'order_id' => $order1->id,
                'product_id' => $createdProducts[1]->id,
                'quantity' => 1,
                'price' => 620000.00,
            ]);

            $order2 = Order::create([
                'user_id' => $customer2->id,
                'customer_name' => $customer2->fullname,
                'customer_phone' => $customer2->phone,
                'customer_email' => $customer2->email,
                'customer_address' => $customer2->address,
                'payment_method' => 'COD',
                'total_amount' => 1250000.00,
                'status' => 'Pending',
                'created_at' => now()->subHours(5),
                'customer_note' => 'Gọi trước khi giao 15 phút.',
                'shipping_code' => null,
                'estimated_delivery_date' => now()->addDays(2),
                'idempotency_key' => (string) Str::uuid(),
            ]);

            OrderItem::create([
                'order_id' => $order2->id,
                'product_id' => $createdProducts[3]->id,
                'quantity' => 1,
                'price' => 1250000.00,
            ]);
        }
        // #endregion

        // #region Gọi Seeder Bổ sung (Bài viết Blog)
        $this->call(BlogPostSeeder::class);
        // #endregion
    }
}
