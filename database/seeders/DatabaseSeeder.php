<?php

namespace Database\Seeders;

use App\Models\Driver;
use App\Models\Menu;
use App\Models\Restaurant;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::query()->create([
            'name' => 'Test User',
            'username' => 'testuser',
            'email' => 'test@test.com',
            'password' => Hash::make('password'),
            'phone' => '+1555000100',
            'address' => '123 Main St, Springfield',
        ]);

        $defaultCustomizationOptions = [
            'size' => ['small', 'medium', 'large'],
            'extra_cheese' => [true, false],
            'spice_level' => ['mild', 'medium', 'hot'],
        ];

                $restaurantsData = [
            [
                'name' => "McDonald's KSA",
                'image_url' => 'https://images.unsplash.com/photo-1550547660-d9450f859349?auto=format&fit=crop&w=1200&q=80',
                'location' => 'Riyadh',
                'address' => 'King Fahd Rd, Riyadh',
                'phone' => '+966-11-555-1101',
                'cuisine_type' => 'Fast Food Halal',
                'rating' => 4.5,
                'menus' => [
                    [
                        'name' => 'Big Tasty',
                        'description' => 'Beef burger with special sauce and lettuce.',
                        'price' => 18.0,
                        'image_url' => 'https://images.unsplash.com/photo-1550547660-d9450f859349?auto=format&fit=crop&w=1200&q=80',
                        'customization_options' => [
                            'size' => ['single', 'double'],
                            'extra_cheese' => [true, false],
                            'sauce' => ['classic', 'spicy'],
                        ],
                    ],
                    [
                        'name' => 'McChicken',
                        'description' => 'Crispy chicken burger with mayo and lettuce.',
                        'price' => 14.0,
                        'image_url' => 'https://images.unsplash.com/photo-1550547660-d9450f859349?auto=format&fit=crop&w=1200&q=80',
                        'customization_options' => [
                            'size' => ['single', 'double'],
                            'sauce' => ['mayo', 'spicy_mayo'],
                        ],
                    ],
                    [
                        'name' => 'Fries',
                        'description' => 'Golden fries with a pinch of salt.',
                        'price' => 7.0,
                        'image_url' => 'https://images.unsplash.com/photo-1572802419224-296b0aeee0d9?auto=format&fit=crop&w=1200&q=80',
                        'customization_options' => [
                            'size' => ['small', 'medium', 'large'],
                        ],
                    ],
                    [
                        'name' => 'Apple Pie',
                        'description' => 'Warm apple pie with crispy crust.',
                        'price' => 6.0,
                        'image_url' => 'https://images.unsplash.com/photo-1512058564366-18510be2db19?auto=format&fit=crop&w=1200&q=80',
                        'customization_options' => [
                            'serving' => ['warm'],
                        ],
                    ],
                    [
                        'name' => 'McArabia Chicken',
                        'description' => 'Grilled chicken with garlic sauce in pita.',
                        'price' => 17.0,
                        'image_url' => 'https://images.unsplash.com/photo-1525755662778-989d0524087e?auto=format&fit=crop&w=1200&q=80',
                        'customization_options' => [
                            'spice_level' => ['mild', 'medium'],
                            'sauce' => ['garlic', 'spicy'],
                        ],
                    ],
                    [
                        'name' => 'Nuggets',
                        'description' => 'Crispy chicken nuggets with dip.',
                        'price' => 12.0,
                        'image_url' => 'https://images.unsplash.com/photo-1562967916-eb82221dfb36?auto=format&fit=crop&w=1200&q=80',
                        'customization_options' => [
                            'pieces' => [6, 9],
                            'dip' => ['bbq', 'sweet_chili', 'garlic'],
                        ],
                    ],
                    [
                        'name' => 'Coca-Cola',
                        'description' => 'Chilled soft drink.',
                        'price' => 5.0,
                        'image_url' => 'https://images.unsplash.com/photo-1510627498534-cf7e9002facc?auto=format&fit=crop&w=1200&q=80',
                        'customization_options' => [
                            'size' => ['small', 'medium', 'large'],
                            'ice' => ['regular', 'less'],
                        ],
                    ],
                    [
                        'name' => 'McFlurry',
                        'description' => 'Soft serve with chocolate topping.',
                        'price' => 9.0,
                        'image_url' => 'https://images.unsplash.com/photo-1495147466023-ac5c588e2e94?auto=format&fit=crop&w=1200&q=80',
                        'customization_options' => [
                            'topping' => ['oreo', 'chocolate'],
                        ],
                    ],
                ],
            ],
            [
                'name' => 'AlBaik KSA',
                'image_url' => 'https://images.unsplash.com/photo-1562967916-eb82221dfb36?auto=format&fit=crop&w=1200&q=80',
                'location' => 'Jeddah',
                'address' => 'Corniche Rd, Jeddah',
                'phone' => '+966-12-555-2202',
                'cuisine_type' => 'Fried Chicken Halal',
                'rating' => 4.8,
                'menus' => [
                    [
                        'name' => 'AlBaik Broast',
                        'description' => 'Crispy halal fried chicken with garlic sauce.',
                        'price' => 16.0,
                        'image_url' => 'https://images.unsplash.com/photo-1562967916-eb82221dfb36?auto=format&fit=crop&w=1200&q=80',
                        'customization_options' => [
                            'pieces' => [4, 8],
                            'spice_level' => ['mild', 'medium', 'hot'],
                        ],
                    ],
                    [
                        'name' => 'Spicy Chicken Sandwich',
                        'description' => 'Spicy chicken fillet with pickles.',
                        'price' => 12.0,
                        'image_url' => 'https://images.unsplash.com/photo-1550547660-d9450f859349?auto=format&fit=crop&w=1200&q=80',
                        'customization_options' => [
                            'sauce' => ['garlic', 'spicy'],
                            'extra_cheese' => [true, false],
                        ],
                    ],
                    [
                        'name' => 'Chicken Nuggets',
                        'description' => 'Crispy nuggets with dip.',
                        'price' => 11.0,
                        'image_url' => 'https://images.unsplash.com/photo-1562967916-eb82221dfb36?auto=format&fit=crop&w=1200&q=80',
                        'customization_options' => [
                            'pieces' => [6, 9],
                            'dip' => ['garlic', 'sweet_chili'],
                        ],
                    ],
                    [
                        'name' => 'Coleslaw',
                        'description' => 'Creamy cabbage salad.',
                        'price' => 6.0,
                        'image_url' => 'https://images.unsplash.com/photo-1543353071-873f17a7a088?auto=format&fit=crop&w=1200&q=80',
                        'customization_options' => [
                            'size' => ['small', 'regular'],
                        ],
                    ],
                    [
                        'name' => 'French Fries',
                        'description' => 'Golden fries.',
                        'price' => 7.0,
                        'image_url' => 'https://images.unsplash.com/photo-1572802419224-296b0aeee0d9?auto=format&fit=crop&w=1200&q=80',
                        'customization_options' => [
                            'size' => ['small', 'medium', 'large'],
                        ],
                    ],
                    [
                        'name' => 'Chicken Fillet Wrap',
                        'description' => 'Grilled halal chicken wrap with sauce.',
                        'price' => 10.0,
                        'image_url' => 'https://images.unsplash.com/photo-1525755662778-989d0524087e?auto=format&fit=crop&w=1200&q=80',
                        'customization_options' => [
                            'sauce' => ['garlic', 'spicy'],
                        ],
                    ],
                    [
                        'name' => 'Pepsi',
                        'description' => 'Cold soft drink.',
                        'price' => 5.0,
                        'image_url' => 'https://images.unsplash.com/photo-1510627498534-cf7e9002facc?auto=format&fit=crop&w=1200&q=80',
                        'customization_options' => [
                            'size' => ['small', 'medium', 'large'],
                            'ice' => ['regular', 'less'],
                        ],
                    ],
                    [
                        'name' => 'Ice Cream Cup',
                        'description' => 'Classic vanilla soft serve.',
                        'price' => 6.0,
                        'image_url' => 'https://images.unsplash.com/photo-1495147466023-ac5c588e2e94?auto=format&fit=crop&w=1200&q=80',
                        'customization_options' => [
                            'topping' => ['chocolate', 'caramel'],
                        ],
                    ],
                ],
            ],
            [
                'name' => 'Kudu KSA',
                'image_url' => 'https://images.unsplash.com/photo-1550547660-d9450f859349?auto=format&fit=crop&w=1200&q=80',
                'location' => 'Dammam',
                'address' => 'Prince Mohammed Bin Fahd Rd, Dammam',
                'phone' => '+966-13-555-3303',
                'cuisine_type' => 'Burgers Halal',
                'rating' => 4.4,
                'menus' => [
                    [
                        'name' => 'Kudu Classic Burger',
                        'description' => 'Halal beef burger with fresh toppings.',
                        'price' => 16.0,
                        'image_url' => 'https://images.unsplash.com/photo-1550547660-d9450f859349?auto=format&fit=crop&w=1200&q=80',
                        'customization_options' => [
                            'size' => ['single', 'double'],
                            'extra_cheese' => [true, false],
                            'sauce' => ['classic', 'spicy'],
                        ],
                    ],
                    [
                        'name' => 'Chicken Burger',
                        'description' => 'Crispy chicken burger with mayo.',
                        'price' => 14.0,
                        'image_url' => 'https://images.unsplash.com/photo-1550547660-d9450f859349?auto=format&fit=crop&w=1200&q=80',
                        'customization_options' => [
                            'size' => ['single', 'double'],
                            'sauce' => ['mayo', 'spicy_mayo'],
                        ],
                    ],
                    [
                        'name' => 'Club Sandwich',
                        'description' => 'Grilled chicken sandwich with cheese.',
                        'price' => 15.0,
                        'image_url' => 'https://images.unsplash.com/photo-1504674900247-0877df9cc836?auto=format&fit=crop&w=1200&q=80',
                        'customization_options' => [
                            'bread' => ['white', 'whole_wheat'],
                            'extra_cheese' => [true, false],
                        ],
                    ],
                    [
                        'name' => 'Chicken Caesar Salad',
                        'description' => 'Grilled chicken with Caesar dressing.',
                        'price' => 12.0,
                        'image_url' => 'https://images.unsplash.com/photo-1543353071-873f17a7a088?auto=format&fit=crop&w=1200&q=80',
                        'customization_options' => [
                            'dressing' => ['caesar', 'light'],
                        ],
                    ],
                    [
                        'name' => 'Fries',
                        'description' => 'Crispy golden fries.',
                        'price' => 7.0,
                        'image_url' => 'https://images.unsplash.com/photo-1572802419224-296b0aeee0d9?auto=format&fit=crop&w=1200&q=80',
                        'customization_options' => [
                            'size' => ['small', 'medium', 'large'],
                        ],
                    ],
                    [
                        'name' => 'Chicken Nuggets',
                        'description' => 'Crispy nuggets with dip.',
                        'price' => 11.0,
                        'image_url' => 'https://images.unsplash.com/photo-1562967916-eb82221dfb36?auto=format&fit=crop&w=1200&q=80',
                        'customization_options' => [
                            'pieces' => [6, 9],
                            'dip' => ['bbq', 'sweet_chili'],
                        ],
                    ],
                    [
                        'name' => 'Orange Juice',
                        'description' => 'Fresh squeezed orange juice.',
                        'price' => 6.0,
                        'image_url' => 'https://images.unsplash.com/photo-1464863979621-258859e62245?auto=format&fit=crop&w=1200&q=80',
                        'customization_options' => [
                            'size' => ['small', 'medium'],
                        ],
                    ],
                    [
                        'name' => 'Chocolate Milkshake',
                        'description' => 'Thick chocolate shake.',
                        'price' => 9.0,
                        'image_url' => 'https://images.unsplash.com/photo-1495147466023-ac5c588e2e94?auto=format&fit=crop&w=1200&q=80',
                        'customization_options' => [
                            'size' => ['small', 'medium'],
                        ],
                    ],
                ],
            ],
            [
                'name' => 'Herfy KSA',
                'image_url' => 'https://images.unsplash.com/photo-1550547660-d9450f859349?auto=format&fit=crop&w=1200&q=80',
                'location' => 'Riyadh',
                'address' => 'Olaya St, Riyadh',
                'phone' => '+966-11-555-4404',
                'cuisine_type' => 'Fast Food Halal',
                'rating' => 4.3,
                'menus' => [
                    [
                        'name' => 'Super Herfy Burger',
                        'description' => 'Halal beef burger with cheese and sauce.',
                        'price' => 17.0,
                        'image_url' => 'https://images.unsplash.com/photo-1550547660-d9450f859349?auto=format&fit=crop&w=1200&q=80',
                        'customization_options' => [
                            'size' => ['single', 'double'],
                            'extra_cheese' => [true, false],
                            'sauce' => ['classic', 'spicy'],
                        ],
                    ],
                    [
                        'name' => 'Zinger Chicken',
                        'description' => 'Spicy chicken burger with lettuce.',
                        'price' => 15.0,
                        'image_url' => 'https://images.unsplash.com/photo-1550547660-d9450f859349?auto=format&fit=crop&w=1200&q=80',
                        'customization_options' => [
                            'spice_level' => ['mild', 'medium', 'hot'],
                            'extra_cheese' => [true, false],
                        ],
                    ],
                    [
                        'name' => 'Chicken Shawarma',
                        'description' => 'Halal chicken shawarma wrap.',
                        'price' => 12.0,
                        'image_url' => 'https://images.unsplash.com/photo-1525755662778-989d0524087e?auto=format&fit=crop&w=1200&q=80',
                        'customization_options' => [
                            'sauce' => ['garlic', 'spicy'],
                            'pickles' => [true, false],
                        ],
                    ],
                    [
                        'name' => 'Chicken Tenders',
                        'description' => 'Crispy tenders with dip.',
                        'price' => 12.0,
                        'image_url' => 'https://images.unsplash.com/photo-1562967916-eb82221dfb36?auto=format&fit=crop&w=1200&q=80',
                        'customization_options' => [
                            'pieces' => [3, 6],
                            'dip' => ['bbq', 'garlic'],
                        ],
                    ],
                    [
                        'name' => 'Fries',
                        'description' => 'Golden fries.',
                        'price' => 7.0,
                        'image_url' => 'https://images.unsplash.com/photo-1572802419224-296b0aeee0d9?auto=format&fit=crop&w=1200&q=80',
                        'customization_options' => [
                            'size' => ['small', 'medium', 'large'],
                        ],
                    ],
                    [
                        'name' => 'Coleslaw',
                        'description' => 'Creamy cabbage salad.',
                        'price' => 6.0,
                        'image_url' => 'https://images.unsplash.com/photo-1543353071-873f17a7a088?auto=format&fit=crop&w=1200&q=80',
                        'customization_options' => [
                            'size' => ['small', 'regular'],
                        ],
                    ],
                    [
                        'name' => 'Lemon Mint',
                        'description' => 'Fresh lemon mint drink.',
                        'price' => 5.0,
                        'image_url' => 'https://images.unsplash.com/photo-1464863979621-258859e62245?auto=format&fit=crop&w=1200&q=80',
                        'customization_options' => [
                            'size' => ['small', 'large'],
                            'ice' => ['regular', 'less'],
                        ],
                    ],
                    [
                        'name' => 'Ice Cream Cone',
                        'description' => 'Vanilla cone with soft serve.',
                        'price' => 5.0,
                        'image_url' => 'https://images.unsplash.com/photo-1495147466023-ac5c588e2e94?auto=format&fit=crop&w=1200&q=80',
                        'customization_options' => [
                            'topping' => ['chocolate', 'caramel'],
                        ],
                    ],
                ],
            ],
            [
                'name' => 'Al Tazaj KSA',
                'image_url' => 'https://images.unsplash.com/photo-1562967916-eb82221dfb36?auto=format&fit=crop&w=1200&q=80',
                'location' => 'Madinah',
                'address' => 'Quba Rd, Madinah',
                'phone' => '+966-14-555-5505',
                'cuisine_type' => 'Grilled Chicken Halal',
                'rating' => 4.6,
                'menus' => [
                    [
                        'name' => 'Grilled Chicken Meal',
                        'description' => 'Halal grilled chicken with rice and salad.',
                        'price' => 17.0,
                        'image_url' => 'https://images.unsplash.com/photo-1562967916-eb82221dfb36?auto=format&fit=crop&w=1200&q=80',
                        'customization_options' => [
                            'spice_level' => ['mild', 'medium', 'hot'],
                            'side' => ['rice', 'fries'],
                        ],
                    ],
                    [
                        'name' => 'Chicken Shawarma',
                        'description' => 'Grilled chicken shawarma wrap.',
                        'price' => 12.0,
                        'image_url' => 'https://images.unsplash.com/photo-1525755662778-989d0524087e?auto=format&fit=crop&w=1200&q=80',
                        'customization_options' => [
                            'sauce' => ['garlic', 'spicy'],
                            'pickles' => [true, false],
                        ],
                    ],
                    [
                        'name' => 'Chicken Strips',
                        'description' => 'Crispy chicken strips with dip.',
                        'price' => 12.0,
                        'image_url' => 'https://images.unsplash.com/photo-1562967916-eb82221dfb36?auto=format&fit=crop&w=1200&q=80',
                        'customization_options' => [
                            'pieces' => [3, 6],
                            'dip' => ['garlic', 'sweet_chili'],
                        ],
                    ],
                    [
                        'name' => 'Garlic Sauce',
                        'description' => 'Creamy garlic dip.',
                        'price' => 4.0,
                        'image_url' => 'https://images.unsplash.com/photo-1525351484163-7529414344d8?auto=format&fit=crop&w=1200&q=80',
                        'customization_options' => [
                            'size' => ['small', 'regular'],
                        ],
                    ],
                    [
                        'name' => 'Arabic Salad',
                        'description' => 'Fresh salad with cucumber and tomato.',
                        'price' => 6.0,
                        'image_url' => 'https://images.unsplash.com/photo-1543353071-873f17a7a088?auto=format&fit=crop&w=1200&q=80',
                        'customization_options' => [
                            'dressing' => ['lemon', 'olive_oil'],
                        ],
                    ],
                    [
                        'name' => 'French Fries',
                        'description' => 'Crispy fries.',
                        'price' => 7.0,
                        'image_url' => 'https://images.unsplash.com/photo-1572802419224-296b0aeee0d9?auto=format&fit=crop&w=1200&q=80',
                        'customization_options' => [
                            'size' => ['small', 'medium', 'large'],
                        ],
                    ],
                    [
                        'name' => 'Lemon Mint',
                        'description' => 'Fresh lemon mint drink.',
                        'price' => 5.0,
                        'image_url' => 'https://images.unsplash.com/photo-1464863979621-258859e62245?auto=format&fit=crop&w=1200&q=80',
                        'customization_options' => [
                            'size' => ['small', 'large'],
                            'ice' => ['regular', 'less'],
                        ],
                    ],
                    [
                        'name' => 'Date Cake',
                        'description' => 'Soft date cake slice.',
                        'price' => 6.0,
                        'image_url' => 'https://images.unsplash.com/photo-1512058564366-18510be2db19?auto=format&fit=crop&w=1200&q=80',
                        'customization_options' => [
                            'serving' => ['room_temp', 'warm'],
                        ],
                    ],
                ],
            ],
        ];

        $restaurants = collect($restaurantsData)->map(function (array $data): Restaurant {
            return Restaurant::create([
                'name' => $data['name'],
                'image_url' => $data['image_url'],
                'location' => $data['location'],
                'address' => $data['address'],
                'phone' => $data['phone'],
                'cuisine_type' => $data['cuisine_type'],
                'rating' => $data['rating'],
            ]);
        });

        $restaurants->each(function (Restaurant $restaurant, int $index) use ($restaurantsData, $defaultCustomizationOptions): void {
            $menuItems = $restaurantsData[$index]['menus'];

            foreach ($menuItems as $menu) {
                Menu::create([
                    'restaurant_id' => $restaurant->id,
                    'name' => $menu['name'],
                    'description' => $menu['description'],
                    'image_url' => $menu['image_url'],
                    'price' => $menu['price'],
                    'customization_options' => $menu['customization_options'] ?? $defaultCustomizationOptions,
                    'is_available' => true,
                    'availability_status' => 'available',
                ]);
            }
        });

        $drivers = [
            ['name' => 'Alex Driver', 'phone' => '+1555000001', 'lat' => 37.7749, 'lng' => -122.4194],
            ['name' => 'Jordan Rider', 'phone' => '+1555000002', 'lat' => 37.7849, 'lng' => -122.4094],
            ['name' => 'Sam Courier', 'phone' => '+1555000003', 'lat' => 37.7649, 'lng' => -122.4294],
        ];

        foreach ($drivers as $driver) {
            Driver::create([
                'name' => $driver['name'],
                'phone' => $driver['phone'],
                'vehicle_type' => fake()->randomElement(['bike', 'car', 'scooter']),
                'availability_status' => 'available',
                'is_available' => true,
                'driver_lat' => $driver['lat'],
                'driver_lng' => $driver['lng'],
            ]);
        }
    }
}
