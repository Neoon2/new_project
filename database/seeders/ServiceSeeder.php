<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ServiceSeeder extends Seeder
{
    public function run()
    {
        DB::table('services')->insert([
            [
                'name' => 'Swedish Massage',
                'price' => 1000.00,
                'description' => 'A classic relaxing massage therapy using long strokes, kneading, and circular movements. Perfect for first-time clients and those seeking stress relief. 1-hour session.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Shiatsu Massage',
                'price' => 1000.00,
                'description' => 'Traditional Japanese massage therapy applying finger pressure on specific points. Helps relieve stress, tension, and promotes natural healing. 1-hour session.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Thai Massage',
                'price' => 1000.00,
                'description' => 'Ancient healing system combining acupressure, Indian Ayurvedic principles, and assisted yoga postures. Helps improve flexibility and energy flow. 1.5-hour session.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Combination Massage',
                'price' => 1000.00,
                'description' => 'A unique blend of traditional Thai massage techniques with aromatherapy oils. Combines pressure point therapy with smooth, flowing strokes. 1.5-hour session.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'J4Win Signature Massage',
                'price' => 1000.00,
                'description' => 'Our premium signature service combining the best techniques from Swedish, Thai, and aromatherapy massage. Includes hot stone therapy and special focus areas. 2-hour session.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Couple Massage',
                'price' => 1000.00,
                'description' => 'Share a relaxing massage experience with your partner in our specially designed couple\'s room. Includes aromatherapy and choice of Swedish or Thai techniques. 1-hour session.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Pre-natal Massage',
                'price' => 1000.00,
                'description' => 'Specially designed massage for expecting mothers (after first trimester). Helps relieve back pain, reduce swelling, and improve sleep. 1-hour gentle session.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}