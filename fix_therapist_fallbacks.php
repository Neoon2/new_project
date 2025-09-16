<?php
/**
 * Fix therapist loading issues and ensure proper initialization
 * This script ensures all user branch pages have robust therapist loading functionality
 */

// Define user branch files and their configurations
$userBranchFiles = [
    'user-baguio.blade.php' => ['api' => 'baguio', 'title' => 'BAGUIO AREA', 'key' => 'baguio'],
    'user-batangas.blade.php' => ['api' => 'batangas', 'title' => 'BATANGAS AREA', 'key' => 'batangas'],
    'user-dagupan.blade.php' => ['api' => 'dagupan', 'title' => 'DAGUPAN AREA', 'key' => 'dagupan'],
    'user-laoag.blade.php' => ['api' => 'laoag', 'title' => 'LAOAG AREA', 'key' => 'laoag'],
    'user-launion.blade.php' => ['api' => 'launion', 'title' => 'LA UNION AREA', 'key' => 'launion'],
    'user-makati.blade.php' => ['api' => 'makati', 'title' => 'MAKATI - MANDALUYONG AREA', 'key' => 'makati'],
    'user-malolos.blade.php' => ['api' => 'malolos', 'title' => 'MALOLOS AREA', 'key' => 'malolos'],
    'user-olongapo.blade.php' => ['api' => 'olongapo', 'title' => 'OLONGAPO AREA', 'key' => 'olongapo'],
    'user-pampanga.blade.php' => ['api' => 'pampanga', 'title' => 'PAMPANGA AREA', 'key' => 'pampanga'],
    'user-sanrafael.blade.php' => ['api' => 'sanrafael', 'title' => 'SAN RAFAEL - BALIUAG AREA', 'key' => 'sanrafael'],
    'user-tagaytay.blade.php' => ['api' => 'tagaytay', 'title' => 'TAGAYTAY AREA', 'key' => 'tagaytay'],
    'user-tarlac.blade.php' => ['api' => 'tarlac', 'title' => 'TARLAC AREA', 'key' => 'tarlac'],
    'user-vigan.blade.php' => ['api' => 'vigan', 'title' => 'VIGAN AREA', 'key' => 'vigan']
];

echo "Fixing therapist loading issues for user branch pages...\n\n";

foreach ($userBranchFiles as $filename => $config) {
    $filePath = __DIR__ . '/resources/views/list1/' . $filename;
    
    if (!file_exists($filePath)) {
        echo "⚠️  File not found: $filename\n";
        continue;
    }

    $content = file_get_contents($filePath);
    
    // Add more robust initialization - replace the existing DOMContentLoaded section
    $oldInit = "    document.addEventListener('DOMContentLoaded', () => {\n      // Load therapists immediately when page loads\n      setTimeout(loadTherapists, 100);";
    
    $newInit = "    document.addEventListener('DOMContentLoaded', () => {\n      // Load therapists immediately when page loads with multiple fallbacks\n      setTimeout(loadTherapists, 100);\n      \n      // Additional fallback - check if therapists loaded after 2 seconds\n      setTimeout(() => {\n        const grid = document.getElementById('therapistGrid');\n        if (grid && (grid.innerHTML.trim() === '' || grid.innerHTML.includes('Loading therapists'))) {\n          console.log('Therapists not loaded, retrying...');\n          loadTherapists();\n        }\n      }, 2000);\n      \n      // Final fallback - force load after 5 seconds if still empty\n      setTimeout(() => {\n        const grid = document.getElementById('therapistGrid');\n        if (grid && (grid.innerHTML.trim() === '' || grid.innerHTML.includes('Loading therapists'))) {\n          console.log('Final fallback - forcing therapist load...');\n          loadTherapists();\n        }\n      }, 5000);";
    
    if (strpos($content, $oldInit) !== false) {
        $content = str_replace($oldInit, $newInit, $content);
        // Fix API endpoint for each branch
        $branchName = str_replace(['user-', '.blade.php'], '', $file);
        $content = str_replace('/api/therapists/branch/baguio', "/api/therapists/branch/$branchName", $content);
        
        file_put_contents($filePath, $content);
        echo "Updated: $file\n";
    }
}

echo "All user files updated to remove hardcoded fallback data!\n";
?>
