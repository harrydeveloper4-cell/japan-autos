<?php

namespace Database\Seeders;

use App\Models\Car;
use App\Models\CarImage;
use App\Models\Order;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $admin = User::create([
            'name' => 'Admin User',
            'email' => 'admin@marinatrader.com',
            'password' => Hash::make('password123'),
            'role' => 'admin',
            'phone' => '+92 300 1234567',
            'address' => 'Main Office, Karachi, Pakistan',
            'email_verified_at' => now(),
        ]);

        $seller1 = User::create([
            'name' => 'Ahmed Seller',
            'email' => 'seller1@marinatrader.com',
            'password' => Hash::make('password123'),
            'role' => 'seller',
            'phone' => '+92 300 1111111',
            'address' => 'DHA Phase 6, Lahore, Pakistan',
            'email_verified_at' => now(),
        ]);

        $seller2 = User::create([
            'name' => 'Sara Khan',
            'email' => 'seller2@marinatrader.com',
            'password' => Hash::make('password123'),
            'role' => 'seller',
            'phone' => '+92 300 2222222',
            'address' => 'Clifton, Karachi, Pakistan',
            'email_verified_at' => now(),
        ]);

        $buyer1 = User::create([
            'name' => 'Ali Buyer',
            'email' => 'buyer1@marinatrader.com',
            'password' => Hash::make('password123'),
            'role' => 'buyer',
            'phone' => '+92 300 3333333',
            'address' => 'Gulberg, Islamabad, Pakistan',
            'email_verified_at' => now(),
        ]);

        $buyer2 = User::create([
            'name' => 'Fatima Raza',
            'email' => 'buyer2@marinatrader.com',
            'password' => Hash::make('password123'),
            'role' => 'buyer',
            'phone' => '+92 300 4444444',
            'address' => 'Model Town, Lahore, Pakistan',
            'email_verified_at' => now(),
        ]);

        $carImages = [
            [
                'https://images.unsplash.com/photo-1552519507-da3b142c6e3d?w=800&q=80',
                'https://images.unsplash.com/photo-1494976388531-d1058494cdd8?w=800&q=80',
                'https://images.unsplash.com/photo-1503376780353-7e6692767b70?w=800&q=80',
            ],
            [
                'https://images.unsplash.com/photo-1555215695-3004980ad54e?w=800&q=80',
                'https://images.unsplash.com/photo-1617814076367-b759c7d7e738?w=800&q=80',
            ],
            [
                'https://images.unsplash.com/photo-1606664515524-ed2f786a0bd6?w=800&q=80',
                'https://images.unsplash.com/photo-1603584173870-7f23fdae1b7a?w=800&q=80',
            ],
            [
                'https://images.unsplash.com/photo-1619767886558-efdc259cde1a?w=800&q=80',
                'https://images.unsplash.com/photo-1580273916550-e323be2ae537?w=800&q=80',
            ],
            [
                'https://images.unsplash.com/photo-1617531653332-bd46c24f2068?w=800&q=80',
                'https://images.unsplash.com/photo-1609521263047-f8f205293f24?w=800&q=80',
            ],
            [
                'https://images.unsplash.com/photo-1549317661-bd32c8ce0db2?w=800&q=80',
                'https://images.unsplash.com/photo-1612825173281-9a185ce499b4?w=800&q=80',
            ],
            [
                'https://images.unsplash.com/photo-1583121274602-3e2820c69888?w=800&q=80',
                'https://images.unsplash.com/photo-1471478331149-c72f17e33c73?w=800&q=80',
            ],
            [
                'https://images.unsplash.com/photo-1492144534655-ae79c964c9d7?w=800&q=80',
                'https://images.unsplash.com/photo-1544636331-e26879cd4d9b?w=800&q=80',
            ],
            [
                'https://images.unsplash.com/photo-1542282088-fe8426682b8f?w=800&q=80',
                'https://images.unsplash.com/photo-1502877338535-766e1452684a?w=800&q=80',
            ],
            [
                'https://images.unsplash.com/photo-1553440569-bcc63803a83d?w=800&q=80',
                'https://images.unsplash.com/photo-1615465061699-244408e974d5?w=800&q=80',
            ],
            [
                'https://images.unsplash.com/photo-1618843479313-40f8afb4b4d8?w=800&q=80',
                'https://images.unsplash.com/photo-1617788138017-80ad40651399?w=800&q=80',
            ],
            [
                'https://images.unsplash.com/photo-1542362567-b07e54358753?w=800&q=80',
                'https://images.unsplash.com/photo-1493238792000-8113da705763?w=800&q=80',
            ],
            [
                'https://images.unsplash.com/photo-1605559424843-9e4c228bf1c2?w=800&q=80',
                'https://images.unsplash.com/photo-1619405399517-d7fce0f13302?w=800&q=80',
            ],
            [
                'https://images.unsplash.com/photo-1609952542675-b94c99e0dd65?w=800&q=80',
                'https://images.unsplash.com/photo-1621135802920-133df287f89c?w=800&q=80',
            ],
            [
                'https://images.unsplash.com/photo-1568844293986-8d0400bd4745?w=800&q=80',
                'https://images.unsplash.com/photo-1566473664562-6c3280b022e3?w=800&q=80',
            ],
        ];

        $carsData = [
            ['user_id' => $seller1->id, 'make' => 'Toyota', 'model' => 'Camry', 'year' => 2021, 'price' => 3250000, 'mileage' => 18500, 'fuel_type' => 'Petrol', 'transmission' => 'Automatic', 'color' => 'White', 'featured' => true, 'views' => 342],
            ['user_id' => $seller1->id, 'make' => 'Honda', 'model' => 'Civic', 'year' => 2022, 'price' => 4100000, 'mileage' => 9200, 'fuel_type' => 'Petrol', 'transmission' => 'CVT', 'color' => 'Black', 'featured' => true, 'views' => 518],
            ['user_id' => $seller2->id, 'make' => 'Nissan', 'model' => 'Sunny', 'year' => 2020, 'price' => 2200000, 'mileage' => 32000, 'fuel_type' => 'Petrol', 'transmission' => 'Automatic', 'color' => 'Silver', 'featured' => false, 'views' => 189],
            ['user_id' => $seller1->id, 'make' => 'BMW', 'model' => '3 Series', 'year' => 2019, 'price' => 7800000, 'mileage' => 45000, 'fuel_type' => 'Petrol', 'transmission' => 'Automatic', 'color' => 'Blue', 'featured' => true, 'views' => 892],
            ['user_id' => $seller2->id, 'make' => 'Mercedes-Benz', 'model' => 'C Class', 'year' => 2020, 'price' => 9500000, 'mileage' => 28000, 'fuel_type' => 'Petrol', 'transmission' => 'Automatic', 'color' => 'White', 'featured' => true, 'views' => 1205],
            ['user_id' => $seller1->id, 'make' => 'Audi', 'model' => 'A4', 'year' => 2021, 'price' => 8200000, 'mileage' => 15000, 'fuel_type' => 'Petrol', 'transmission' => 'Automatic', 'color' => 'Grey', 'featured' => true, 'views' => 643],
            ['user_id' => $seller2->id, 'make' => 'Suzuki', 'model' => 'Swift', 'year' => 2022, 'price' => 1650000, 'mileage' => 12000, 'fuel_type' => 'Petrol', 'transmission' => 'Manual', 'color' => 'Red', 'featured' => false, 'views' => 267],
            ['user_id' => $seller1->id, 'make' => 'Toyota', 'model' => 'Corolla', 'year' => 2021, 'price' => 2800000, 'mileage' => 22000, 'fuel_type' => 'Petrol', 'transmission' => 'Automatic', 'color' => 'Silver', 'featured' => false, 'views' => 412],
            ['user_id' => $seller2->id, 'make' => 'Hyundai', 'model' => 'Elantra', 'year' => 2020, 'price' => 2500000, 'mileage' => 38000, 'fuel_type' => 'Petrol', 'transmission' => 'Automatic', 'color' => 'Black', 'featured' => false, 'views' => 156],
            ['user_id' => $seller1->id, 'make' => 'Kia', 'model' => 'Sportage', 'year' => 2022, 'price' => 6200000, 'mileage' => 8500, 'fuel_type' => 'Petrol', 'transmission' => 'Automatic', 'color' => 'White', 'featured' => true, 'views' => 734],
            ['user_id' => $seller2->id, 'make' => 'Honda', 'model' => 'City', 'year' => 2021, 'price' => 2350000, 'mileage' => 19500, 'fuel_type' => 'Petrol', 'transmission' => 'CVT', 'color' => 'Grey', 'featured' => false, 'views' => 298],
            ['user_id' => $seller1->id, 'make' => 'Toyota', 'model' => 'Land Cruiser', 'year' => 2018, 'price' => 18500000, 'mileage' => 65000, 'fuel_type' => 'Diesel', 'transmission' => 'Automatic', 'color' => 'Black', 'featured' => true, 'views' => 1543],
            ['user_id' => $seller2->id, 'make' => 'Range Rover', 'model' => 'Evoque', 'year' => 2019, 'price' => 12500000, 'mileage' => 52000, 'fuel_type' => 'Diesel', 'transmission' => 'Automatic', 'color' => 'White', 'featured' => false, 'views' => 987],
            ['user_id' => $seller1->id, 'make' => 'Honda', 'model' => 'HR-V', 'year' => 2021, 'price' => 3900000, 'mileage' => 14000, 'fuel_type' => 'Hybrid', 'transmission' => 'CVT', 'color' => 'Blue', 'featured' => false, 'views' => 389],
            ['user_id' => $seller2->id, 'make' => 'Toyota', 'model' => 'Prius', 'year' => 2020, 'price' => 3100000, 'mileage' => 28000, 'fuel_type' => 'Hybrid', 'transmission' => 'CVT', 'color' => 'Silver', 'featured' => false, 'views' => 276],
        ];

        $cars = [];
        foreach ($carsData as $idx => $data) {
            $descriptions = [
                "Excellent condition, single hand used, all original documents available. First owner, non-accidental, comprehensive service history at authorized dealership. Brand new tyres, recently serviced. Ready to drive.",
                "Almost brand new car with very low mileage. Fully loaded variant with all features. Bumper to bumper original paint. No scratches, no accidents. TV, navigation, leather seats, sunroof included.",
                "Well maintained family car. Lady driven mostly on highways. Fuel efficient and reliable. All taxes paid up to date. Original book and file complete. Serious buyers contact please.",
            ];

            $car = Car::create(array_merge($data, [
                'description' => $descriptions[array_rand($descriptions)],
                'status' => 'available',
            ]));
            $cars[] = $car;

            $imgs = $carImages[$idx] ?? $carImages[0];
            foreach ($imgs as $i => $imgPath) {
                CarImage::create([
                    'car_id' => $car->id,
                    'image_path' => $imgPath,
                    'is_primary' => ($i === 0),
                    'sort_order' => $i,
                ]);
            }
        }

        Order::create([
            'car_id' => $cars[0]->id,
            'buyer_id' => $buyer1->id,
            'seller_id' => $seller1->id,
            'price_at_purchase' => $cars[0]->price,
            'message' => 'I am interested in this Toyota Camry. Can we arrange a test drive this weekend?',
            'status' => 'pending',
        ]);

        Order::create([
            'car_id' => $cars[2]->id,
            'buyer_id' => $buyer2->id,
            'seller_id' => $seller2->id,
            'price_at_purchase' => $cars[2]->price,
            'message' => 'Is this car still available? What is the final price?',
            'status' => 'approved',
        ]);

        Order::create([
            'car_id' => $cars[6]->id,
            'buyer_id' => $buyer1->id,
            'seller_id' => $seller2->id,
            'price_at_purchase' => $cars[6]->price,
            'message' => 'Please share more pictures. I want to see interior.',
            'status' => 'completed',
        ]);

        Order::create([
            'car_id' => $cars[10]->id,
            'buyer_id' => $buyer2->id,
            'seller_id' => $seller1->id,
            'price_at_purchase' => $cars[10]->price,
            'message' => 'I would like to visit and inspect the car personally.',
            'status' => 'rejected',
        ]);
    }
}
