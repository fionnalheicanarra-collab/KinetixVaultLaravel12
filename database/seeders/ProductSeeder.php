<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            'Action Figures' => [
                'Shadow Strike Warrior',
                'Cyber Ninja Blade',
                'Dark Knight Sentinel',
                'Flame Dragon Fighter',
                'Thunder Wolf Commander',
                'Steel Armor Guardian',
                'Phantom Assassin',
                'Crimson Samurai',
                'Stormbreaker Hero',
                'Golden Titan Warrior',
            ],

            'Anime Figures' => [
                'Moonlight Swordsman',
                'Blazing Spirit Hero',
                'Scarlet Demon Hunter',
                'Celestial Mage',
                'Silent Ronin',
                'Dragon Soul Warrior',
                'Mystic Academy Student',
                'Eternal Flame Sorcerer',
                'Azure Blade Master',
                'Shadow Realm Traveler',
            ],

            'Model Kits' => [
                'RX Vanguard Mecha',
                'Astra Combat Unit',
                'Titan Strike Gundam',
                'Nova Wing Prototype',
                'Iron Phantom Mobile Suit',
                'Galaxy Defender MK-II',
                'Crimson Assault Mecha',
                'Zero Gravity Fighter',
                'Omega Battle Frame',
                'Hyperion Defense Unit',
            ],

            'Funko Collectibles' => [
                'Space Explorer Vinyl',
                'Retro Hero Pop Figure',
                'Mystic Wizard Vinyl',
                'Cosmic Robot Pop',
                'Neon City Character',
                'Classic Gamer Vinyl',
                'Fantasy Knight Pop',
                'Pixel Adventure Figure',
                'Galaxy Captain Vinyl',
                'Midnight Monster Pop',
            ],

            'Robot Figures' => [
                'Mecha Storm Alpha',
                'Steel Guardian X',
                'Cyber Defender Z',
                'Titan Machine Prime',
                'Robo Knight Ultra',
                'Quantum Battle Droid',
                'Iron Claw Robot',
                'Astro Warrior 09',
                'Neon Mech Commander',
                'Shadow Tech Unit',
            ],

            'Miniature Figures' => [
                'Tiny Forest Guardian',
                'Pocket Dragon Keeper',
                'Mini Space Pilot',
                'Little Samurai Master',
                'Crystal Mage Mini',
                'Desert Explorer Mini',
                'Tiny Battle Champion',
                'Mystic Creature Figure',
                'Miniature Castle Knight',
                'Pocket Robot Buddy',
            ],

            'Premium Statues' => [
                'Eternal Dragon Monument',
                'Golden Warrior Statue',
                'Dark Emperor Display',
                'Celestial Guardian Bust',
                'Phoenix Rising Statue',
                'Legendary Swordmaster',
                'Crystal Armor Champion',
                'Imperial Dragon King',
                'Ancient Titan Sculpture',
                'Divine Battle Hero',
            ],

            'Limited Edition' => [
                'Midnight Collector Edition',
                'Crimson Legend Exclusive',
                'Golden Phoenix Special',
                'Shadow Warrior Deluxe',
                'Cosmic Hero First Edition',
                'Silver Dragon Exclusive',
                'Royal Knight Collector Set',
                'Neon Samurai Limited',
                'Obsidian Titan Edition',
                'Starlight Guardian Exclusive',
            ],

            'Toy Collectibles' => [
                'Adventure Buddy Figure',
                'Turbo Racer Toy',
                'Galaxy Explorer Figure',
                'Dino Battle Champion',
                'Robot Builder Toy',
                'Monster Squad Figure',
                'Space Ranger Collectible',
                'Jungle Quest Explorer',
                'Super Mecha Defender',
                'Fantasy Kingdom Hero',
            ],

            'GECHO Collection' => [
                'GECHO Phantom One',
                'GECHO Crimson Beast',
                'GECHO Shadow Walker',
                'GECHO Iron Guardian',
                'GECHO Cosmic Hunter',
                'GECHO Dragon Knight',
                'GECHO Neon Samurai',
                'GECHO Titan Warrior',
                'GECHO Mystic Ranger',
                'GECHO Omega Commander',
            ],
        ];

        $imageTags = [
            'Action Figures' => 'action,figure,toy',
            'Anime Figures' => 'anime,figure,collectible',
            'Model Kits' => 'gundam,model,robot',
            'Funko Collectibles' => 'vinyl,toy,figure',
            'Robot Figures' => 'robot,mecha,toy',
            'Miniature Figures' => 'miniature,toy,figure',
            'Premium Statues' => 'statue,sculpture,figure',
            'Limited Edition' => 'collectible,figure,toy',
            'Toy Collectibles' => 'toy,collectible,figure',
            'GECHO Collection' => 'robot,collectible,figure',
        ];

        foreach ($products as $categoryName => $names) {

            $category = Category::where('name', $categoryName)->first();

            if (!$category) {
                continue;
            }

            $existingProducts = Product::where(
                'category_id',
                $category->id
            )->orderBy('id')->take(10)->get();

            foreach ($existingProducts as $index => $product) {

                if (!isset($names[$index])) {
                    continue;
                }

                $newName = $names[$index];

                $product->name = $newName;
                $product->slug = Str::slug($newName);

                $product->description = 'A unique collectible from our '
                    . $categoryName
                    . ' collection. Perfect for collectors and enthusiasts.';

                // Assign a category-based image URL
                $product->image = 'https://loremflickr.com/600/600/'
                    . $imageTags[$categoryName]
                    . '?lock=' . $product->id;

                $product->save();
            }
        }

        $this->command->info('Product names and image URLs updated successfully!');
    }
}
