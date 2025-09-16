<?php

namespace Database\Seeders;

use App\Models\Therapist;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TherapistSeeder extends Seeder
{
    /**
     * Run the database seeder.
     */
    public function run(): void
    {
        // Clear existing data
        Therapist::truncate();
        
        $therapists = [
            // Baguio Area Therapists
            ['first_name' => 'Mae', 'last_name' => 'Santos', 'role' => 'Senior Therapist', 'specialties' => ['Swedish Massage', 'Ventosa', 'J4win Signature Massage'], 'experience' => 4, 'branch' => 'Baguio City', 'status' => 'Available', 'is_active' => true],
            ['first_name' => 'Ivy', 'last_name' => 'Cruz', 'role' => 'Massage Therapist', 'specialties' => ['Shiatsu Massage', 'Aromatherapy', 'Body Scrub'], 'experience' => 3, 'branch' => 'Baguio City', 'status' => 'Available', 'is_active' => true],
            ['first_name' => 'Kaycee', 'last_name' => 'Reyes', 'role' => 'Massage Therapist', 'specialties' => ['Swedish Massage', 'Deep Tissue', 'Aromatherapy'], 'experience' => 3, 'branch' => 'Baguio City', 'status' => 'Available', 'is_active' => true],
            ['first_name' => 'Snow', 'last_name' => 'Garcia', 'role' => 'Massage Therapist', 'specialties' => ['Swedish Massage', 'Deep Tissue', 'Aromatherapy'], 'experience' => 3, 'branch' => 'Baguio City', 'status' => 'Available', 'is_active' => true],
            ['first_name' => 'Zoey', 'last_name' => 'Mendoza', 'role' => 'Massage Therapist', 'specialties' => ['Swedish Massage', 'Deep Tissue', 'Aromatherapy'], 'experience' => 3, 'branch' => 'Baguio City', 'status' => 'Available', 'is_active' => true],
            ['first_name' => 'Kim', 'last_name' => 'Torres', 'role' => 'Massage Therapist', 'specialties' => ['Swedish Massage', 'Deep Tissue', 'Aromatherapy'], 'experience' => 3, 'branch' => 'Baguio City', 'status' => 'Available', 'is_active' => true],
            ['first_name' => 'Thea', 'last_name' => 'Ramos', 'role' => 'Massage Therapist', 'specialties' => ['Swedish Massage', 'Deep Tissue', 'Aromatherapy'], 'experience' => 3, 'branch' => 'Baguio City', 'status' => 'Available', 'is_active' => true],
            ['first_name' => 'Jam', 'last_name' => 'Flores', 'role' => 'Massage Therapist', 'specialties' => ['Swedish Massage', 'Deep Tissue', 'Aromatherapy', 'Body Scrub'], 'experience' => 3, 'branch' => 'Baguio City', 'status' => 'Available', 'is_active' => true],
            ['first_name' => 'Step', 'last_name' => 'Villanueva', 'role' => 'Senior Therapist', 'specialties' => ['Swedish Massage', 'Deep Tissue', 'Aromatherapy', 'Ventosa'], 'experience' => 4, 'branch' => 'Baguio City', 'status' => 'Available', 'is_active' => true],
            ['first_name' => 'Sam', 'last_name' => 'Aquino', 'role' => 'Massage Therapist', 'specialties' => ['Swedish Massage', 'Deep Tissue', 'Aromatherapy', 'Body Scrub'], 'experience' => 3, 'branch' => 'Baguio City', 'status' => 'Available', 'is_active' => true],
            ['first_name' => 'Zhaira', 'last_name' => 'Morales', 'role' => 'Senior Therapist', 'specialties' => ['Swedish Massage', 'Deep Tissue', 'Ventosa', 'Shiatsu Massage'], 'experience' => 4, 'branch' => 'Baguio City', 'status' => 'Available', 'is_active' => true],
            ['first_name' => 'Jane', 'last_name' => 'Castillo', 'role' => 'Senior Therapist', 'specialties' => ['Swedish Massage', 'Deep Tissue', 'Ventosa', 'Shiatsu Massage'], 'experience' => 4, 'branch' => 'Baguio City', 'status' => 'Available', 'is_active' => true],
            ['first_name' => 'Nessa', 'last_name' => 'Rivera', 'role' => 'Senior Therapist', 'specialties' => ['Swedish Massage', 'Deep Tissue', 'Ventosa', 'Shiatsu Massage'], 'experience' => 4, 'branch' => 'Baguio City', 'status' => 'Available', 'is_active' => true],
            
            // Pampanga Area Therapists
            ['first_name' => 'Aya', 'last_name' => 'Santos', 'role' => 'Senior Therapist', 'specialties' => ['Swedish Massage', 'Ventosa', 'J4win Signature Massage'], 'experience' => 4, 'branch' => 'Pampanga', 'status' => 'Available', 'is_active' => true],
            ['first_name' => 'Snow', 'last_name' => 'Cruz', 'role' => 'Massage Therapist', 'specialties' => ['Shiatsu Massage', 'Aromatherapy', 'Body Scrub'], 'experience' => 3, 'branch' => 'Pampanga', 'status' => 'Available', 'is_active' => true],
            ['first_name' => 'Heart', 'last_name' => 'Reyes', 'role' => 'Massage Therapist', 'specialties' => ['Swedish Massage', 'Deep Tissue', 'Aromatherapy'], 'experience' => 3, 'branch' => 'Pampanga', 'status' => 'Available', 'is_active' => true],
            ['first_name' => 'Shaine', 'last_name' => 'Garcia', 'role' => 'Massage Therapist', 'specialties' => ['Swedish Massage', 'Deep Tissue', 'Aromatherapy'], 'experience' => 3, 'branch' => 'Pampanga', 'status' => 'Available', 'is_active' => true],
            ['first_name' => 'Kaycee', 'last_name' => 'Mendoza', 'role' => 'Massage Therapist', 'specialties' => ['Swedish Massage', 'Deep Tissue', 'Aromatherapy'], 'experience' => 3, 'branch' => 'Pampanga', 'status' => 'Available', 'is_active' => true],
            ['first_name' => 'Barbie', 'last_name' => 'Torres', 'role' => 'Massage Therapist', 'specialties' => ['Swedish Massage', 'Deep Tissue', 'Aromatherapy'], 'experience' => 3, 'branch' => 'Pampanga', 'status' => 'Available', 'is_active' => true],
            ['first_name' => 'Cyril', 'last_name' => 'Ramos', 'role' => 'Massage Therapist', 'specialties' => ['Swedish Massage', 'Deep Tissue', 'Ventosa'], 'experience' => 3, 'branch' => 'Pampanga', 'status' => 'Available', 'is_active' => true],
            
            // Bataan Area Therapists
            ['first_name' => 'Bianca', 'last_name' => 'Santos', 'role' => 'Senior Therapist', 'specialties' => ['Swedish Massage', 'Hot Stone', 'J4win Signature Massage'], 'experience' => 5, 'branch' => 'Bataan', 'status' => 'Available', 'is_active' => true],
            ['first_name' => 'Lovely', 'last_name' => 'Cruz', 'role' => 'Senior Therapist', 'specialties' => ['Shiatsu Massage', 'Aromatherapy', 'Body Scrub', 'J4win Signature Massage'], 'experience' => 4, 'branch' => 'Bataan', 'status' => 'Available', 'is_active' => true],
            ['first_name' => 'Shiela', 'last_name' => 'Reyes', 'role' => 'Massage Therapist', 'specialties' => ['Deep Tissue', 'Thai Massage', 'Combination Massage', 'Body Scrub'], 'experience' => 3, 'branch' => 'Bataan', 'status' => 'Available', 'is_active' => true],
            ['first_name' => 'Sofia', 'last_name' => 'Garcia', 'role' => 'Senior Therapist', 'specialties' => ['Swedish Massage', 'Ventosa', 'Foot Reflexology', 'J4win Signature Massage'], 'experience' => 6, 'branch' => 'Bataan', 'status' => 'Available', 'is_active' => true],
            ['first_name' => 'Mary', 'last_name' => 'Mendoza', 'role' => 'Senior Therapist', 'specialties' => ['Swedish Massage', 'Deep Tissue', 'Combination Massage', 'Thai Massage'], 'experience' => 4, 'branch' => 'Bataan', 'status' => 'Available', 'is_active' => true],
            ['first_name' => 'Andrea', 'last_name' => 'Torres', 'role' => 'Senior Therapist', 'specialties' => ['Shiatsu Massage', 'Hot Stone', 'Body Scrub', 'J4win Signature Massage'], 'experience' => 5, 'branch' => 'Bataan', 'status' => 'Available', 'is_active' => true],
            ['first_name' => 'John', 'last_name' => 'Ramos', 'role' => 'Senior Therapist', 'specialties' => ['Deep Tissue', 'Thai Massage'], 'experience' => 7, 'branch' => 'Bataan', 'status' => 'Available', 'is_active' => true],
            
            // Tagaytay Area Therapists
            ['first_name' => 'Nikka', 'last_name' => 'Santos', 'role' => 'Senior Therapist', 'specialties' => ['Swedish Massage', 'Hot Stone', 'J4win Signature Massage'], 'experience' => 5, 'branch' => 'Tagaytay', 'status' => 'Available', 'is_active' => true],
            ['first_name' => 'Grasya', 'last_name' => 'Cruz', 'role' => 'Senior Therapist', 'specialties' => ['Shiatsu Massage', 'Aromatherapy', 'Body Scrub', 'J4win Signature Massage'], 'experience' => 4, 'branch' => 'Tagaytay', 'status' => 'Available', 'is_active' => true],
            ['first_name' => 'Dely', 'last_name' => 'Reyes', 'role' => 'Massage Therapist', 'specialties' => ['Deep Tissue', 'Thai Massage', 'Combination Massage', 'Body Scrub'], 'experience' => 3, 'branch' => 'Tagaytay', 'status' => 'Available', 'is_active' => true],
            ['first_name' => 'Yumi', 'last_name' => 'Garcia', 'role' => 'Senior Therapist', 'specialties' => ['Swedish Massage', 'Ventosa', 'Foot Reflexology', 'J4win Signature Massage'], 'experience' => 6, 'branch' => 'Tagaytay', 'status' => 'Available', 'is_active' => true],
            ['first_name' => 'Lyn', 'last_name' => 'Mendoza', 'role' => 'Senior Therapist', 'specialties' => ['Swedish Massage', 'Deep Tissue', 'Combination Massage', 'Thai Massage'], 'experience' => 4, 'branch' => 'Tagaytay', 'status' => 'Available', 'is_active' => true],
            ['first_name' => 'Nicole', 'last_name' => 'Torres', 'role' => 'Senior Therapist', 'specialties' => ['Shiatsu Massage', 'Hot Stone', 'Body Scrub', 'J4win Signature Massage'], 'experience' => 5, 'branch' => 'Tagaytay', 'status' => 'Available', 'is_active' => true],
            ['first_name' => 'Clark', 'last_name' => 'Ramos', 'role' => 'Senior Therapist', 'specialties' => ['Deep Tissue', 'Thai Massage'], 'experience' => 7, 'branch' => 'Tagaytay', 'status' => 'Available', 'is_active' => true],
            
            // San Rafael - Baliuag Area Therapists
            ['first_name' => 'Bianca', 'last_name' => 'Flores', 'role' => 'Senior Therapist', 'specialties' => ['Swedish Massage', 'Hot Stone', 'J4win Signature Massage'], 'experience' => 5, 'branch' => 'San Rafael - Baliuag', 'status' => 'Available', 'is_active' => true],
            ['first_name' => 'Lovely', 'last_name' => 'Villanueva', 'role' => 'Senior Therapist', 'specialties' => ['Shiatsu Massage', 'Aromatherapy', 'Body Scrub', 'J4win Signature Massage'], 'experience' => 4, 'branch' => 'San Rafael - Baliuag', 'status' => 'Available', 'is_active' => true],
            ['first_name' => 'Shiela', 'last_name' => 'Aquino', 'role' => 'Massage Therapist', 'specialties' => ['Deep Tissue', 'Thai Massage', 'Combination Massage', 'Body Scrub'], 'experience' => 3, 'branch' => 'San Rafael - Baliuag', 'status' => 'Available', 'is_active' => true],
            ['first_name' => 'Sofia', 'last_name' => 'Morales', 'role' => 'Senior Therapist', 'specialties' => ['Swedish Massage', 'Ventosa', 'Foot Reflexology', 'J4win Signature Massage'], 'experience' => 6, 'branch' => 'San Rafael - Baliuag', 'status' => 'Available', 'is_active' => true],
            ['first_name' => 'Mary', 'last_name' => 'Castillo', 'role' => 'Senior Therapist', 'specialties' => ['Swedish Massage', 'Deep Tissue', 'Combination Massage', 'Thai Massage'], 'experience' => 4, 'branch' => 'San Rafael - Baliuag', 'status' => 'Available', 'is_active' => true],
            ['first_name' => 'Andrea', 'last_name' => 'Rivera', 'role' => 'Senior Therapist', 'specialties' => ['Shiatsu Massage', 'Hot Stone', 'Body Scrub', 'J4win Signature Massage'], 'experience' => 5, 'branch' => 'San Rafael - Baliuag', 'status' => 'Available', 'is_active' => true],
            ['first_name' => 'John', 'last_name' => 'Dela Cruz', 'role' => 'Senior Therapist', 'specialties' => ['Deep Tissue', 'Thai Massage'], 'experience' => 7, 'branch' => 'San Rafael - Baliuag', 'status' => 'Available', 'is_active' => true],
            
            // Other Branches - Standard Therapists
            ['first_name' => 'Mitch', 'last_name' => 'Santos', 'role' => 'Senior Therapist', 'specialties' => ['Swedish Massage', 'Deep Tissue', 'Aromatherapy'], 'experience' => 5, 'branch' => 'Tarlac', 'status' => 'Available', 'is_active' => true],
            ['first_name' => 'Mitch', 'last_name' => 'Cruz', 'role' => 'Senior Therapist', 'specialties' => ['Swedish Massage', 'Deep Tissue', 'Aromatherapy'], 'experience' => 5, 'branch' => 'La Union', 'status' => 'Available', 'is_active' => true],
            ['first_name' => 'Mitch', 'last_name' => 'Reyes', 'role' => 'Senior Therapist', 'specialties' => ['Swedish Massage', 'Deep Tissue', 'Aromatherapy'], 'experience' => 5, 'branch' => 'Vigan', 'status' => 'Available', 'is_active' => true],
            ['first_name' => 'Mitch', 'last_name' => 'Garcia', 'role' => 'Senior Therapist', 'specialties' => ['Swedish Massage', 'Deep Tissue', 'Aromatherapy'], 'experience' => 5, 'branch' => 'Dagupan', 'status' => 'Available', 'is_active' => true],
            ['first_name' => 'Mitch', 'last_name' => 'Mendoza', 'role' => 'Senior Therapist', 'specialties' => ['Swedish Massage', 'Deep Tissue', 'Aromatherapy'], 'experience' => 5, 'branch' => 'Laoag', 'status' => 'Available', 'is_active' => true],
            ['first_name' => 'Mitch', 'last_name' => 'Torres', 'role' => 'Senior Therapist', 'specialties' => ['Swedish Massage', 'Deep Tissue', 'Aromatherapy'], 'experience' => 5, 'branch' => 'Makati - Mandaluyong', 'status' => 'Available', 'is_active' => true],
            ['first_name' => 'Mitch', 'last_name' => 'Ramos', 'role' => 'Senior Therapist', 'specialties' => ['Swedish Massage', 'Deep Tissue', 'Aromatherapy'], 'experience' => 5, 'branch' => 'Malolos', 'status' => 'Available', 'is_active' => true],
            ['first_name' => 'Mitch', 'last_name' => 'Flores', 'role' => 'Senior Therapist', 'specialties' => ['Swedish Massage', 'Deep Tissue', 'Aromatherapy'], 'experience' => 5, 'branch' => 'Olongapo', 'status' => 'Available', 'is_active' => true],
            ['first_name' => 'Mitch', 'last_name' => 'Villanueva', 'role' => 'Senior Therapist', 'specialties' => ['Swedish Massage', 'Deep Tissue', 'Aromatherapy'], 'experience' => 5, 'branch' => 'Batangas', 'status' => 'Available', 'is_active' => true]
        ];

        foreach ($therapists as $therapistData) {
            Therapist::create($therapistData);
        }
    }
}
