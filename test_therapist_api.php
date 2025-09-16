<?php

// Simple test script to verify therapist API endpoints
$base_url = 'http://127.0.0.1:8000';

echo "Testing Therapist API Endpoints\n";
echo "================================\n\n";

// Test 1: Get all therapists
echo "1. Testing GET /admin/api/therapists/filtered (all therapists)\n";
$url = $base_url . '/admin/api/therapists/filtered';
$response = file_get_contents($url);
if ($response) {
    $data = json_decode($response, true);
    if ($data && isset($data['success']) && $data['success']) {
        echo "✓ SUCCESS: Retrieved " . count($data['therapists']) . " therapists\n";
        
        // Show sample data
        if (!empty($data['therapists'])) {
            $sample = $data['therapists'][0];
            echo "  Sample therapist: {$sample['full_name']} - {$sample['branch']}\n";
        }
    } else {
        echo "✗ FAILED: Invalid response format\n";
    }
} else {
    echo "✗ FAILED: Could not fetch data\n";
}

echo "\n";

// Test 2: Filter by branch
echo "2. Testing branch filtering (Baguio City)\n";
$url = $base_url . '/admin/api/therapists/filtered?branch=Baguio%20City';
$response = file_get_contents($url);
if ($response) {
    $data = json_decode($response, true);
    if ($data && isset($data['success']) && $data['success']) {
        echo "✓ SUCCESS: Retrieved " . count($data['therapists']) . " therapists from Baguio City\n";
        
        // Verify all therapists are from Baguio City
        $correct_branch = true;
        foreach ($data['therapists'] as $therapist) {
            if ($therapist['branch'] !== 'Baguio City') {
                $correct_branch = false;
                break;
            }
        }
        
        if ($correct_branch) {
            echo "✓ All therapists are from the correct branch\n";
        } else {
            echo "✗ Some therapists are from wrong branch\n";
        }
    } else {
        echo "✗ FAILED: Invalid response format\n";
    }
} else {
    echo "✗ FAILED: Could not fetch data\n";
}

echo "\n";

// Test 3: Filter by specialty
echo "3. Testing specialty filtering (Swedish Massage)\n";
$url = $base_url . '/admin/api/therapists/filtered?specialty=Swedish%20Massage';
$response = file_get_contents($url);
if ($response) {
    $data = json_decode($response, true);
    if ($data && isset($data['success']) && $data['success']) {
        echo "✓ SUCCESS: Retrieved " . count($data['therapists']) . " therapists with Swedish Massage specialty\n";
        
        // Verify all therapists have Swedish Massage specialty
        $correct_specialty = true;
        foreach ($data['therapists'] as $therapist) {
            if (!in_array('Swedish Massage', $therapist['specialties'])) {
                $correct_specialty = false;
                break;
            }
        }
        
        if ($correct_specialty) {
            echo "✓ All therapists have the correct specialty\n";
        } else {
            echo "✗ Some therapists don't have the required specialty\n";
        }
    } else {
        echo "✗ FAILED: Invalid response format\n";
    }
} else {
    echo "✗ FAILED: Could not fetch data\n";
}

echo "\n";

// Test 4: Combined filtering
echo "4. Testing combined filtering (Pampanga + Deep Tissue)\n";
$url = $base_url . '/admin/api/therapists/filtered?branch=Pampanga&specialty=Deep%20Tissue';
$response = file_get_contents($url);
if ($response) {
    $data = json_decode($response, true);
    if ($data && isset($data['success']) && $data['success']) {
        echo "✓ SUCCESS: Retrieved " . count($data['therapists']) . " therapists from Pampanga with Deep Tissue specialty\n";
        
        // Verify filtering criteria
        $correct_filtering = true;
        foreach ($data['therapists'] as $therapist) {
            if ($therapist['branch'] !== 'Pampanga' || !in_array('Deep Tissue', $therapist['specialties'])) {
                $correct_filtering = false;
                break;
            }
        }
        
        if ($correct_filtering) {
            echo "✓ All therapists match both criteria\n";
        } else {
            echo "✗ Some therapists don't match the filtering criteria\n";
        }
    } else {
        echo "✗ FAILED: Invalid response format\n";
    }
} else {
    echo "✗ FAILED: Could not fetch data\n";
}

echo "\nTesting completed!\n";
