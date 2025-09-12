<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class FaqSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $faqs = [
            [
                'question' => 'Where is your exact location?',
                'answer' => 'Hi, We only offer home, hotel, motel, and resort service. No physical spa or store.',
                'is_active' => true,
                'sort_order' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'question' => 'Who is the available therapist?',
                'answer' => 'Hi, thanks for contacting us and trusting our services. We\'re happy to book your massage immediately. You may contact us here: 09995969430 or 091583155181.',
                'is_active' => true,
                'sort_order' => 2,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'question' => 'How much is your massage cost?',
                'answer' => 'Our massage rate is 1000 pesos for 2 hours including transportation fee. Promo: FREE Ventosa, Body Scrub, Ear Candling, Foot Reflexology for every 2 hours massage availed.',
                'is_active' => true,
                'sort_order' => 3,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'question' => 'What are your operating hours?',
                'answer' => 'We are available daily from 8:00 AM to 3:00 AM. Peak hours are 4:00 PM to 11:00 PM, so we recommend booking 2-4 hours in advance.',
                'is_active' => true,
                'sort_order' => 4,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'question' => 'What services do you offer?',
                'answer' => 'We offer Swedish, Shiatsu, Thai, Combination, J4WIN Signature, Couple, and Pre-natal massages. Plus FREE add-ons: Ventosa, Body Scrub, Hot Stone therapy, Foot Reflexology, or Earwax Candling.',
                'is_active' => true,
                'sort_order' => 5,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        DB::table('faqs')->insert($faqs);
    }
}
