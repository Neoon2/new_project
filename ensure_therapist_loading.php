<?php

/**
 * Ensure robust therapist loading on all user branch pages
 */

$userBranchFiles = [
    'user-baguio.blade.php',
    'user-batangas.blade.php', 
    'user-dagupan.blade.php',
    'user-laoag.blade.php',
    'user-launion.blade.php',
    'user-makati.blade.php',
    'user-malolos.blade.php',
    'user-olongapo.blade.php',
    'user-pampanga.blade.php',
    'user-sanrafael.blade.php',
    'user-tagaytay.blade.php',
    'user-tarlac.blade.php',
    'user-vigan.blade.php'
];

echo "Ensuring robust therapist loading for all user branch pages...\n\n";

foreach ($userBranchFiles as $filename) {
    $filePath = __DIR__ . '/resources/views/list1/' . $filename;
    
    if (!file_exists($filePath)) {
        echo "⚠️  File not found: $filename\n";
        continue;
    }

    $content = file_get_contents($filePath);
    
    // Add robust initialization with multiple fallbacks
    $oldPattern = "      setTimeout(loadTherapists, 100);";
    $newPattern = "      setTimeout(loadTherapists, 100);\n      \n      // Additional fallback - retry if not loaded after 2 seconds\n      setTimeout(() => {\n        const grid = document.getElementById('therapistGrid');\n        if (grid && (grid.innerHTML.trim() === '' || grid.innerHTML.includes('Loading therapists'))) {\n          console.log('Therapists not loaded, retrying...');\n          loadTherapists();\n        }\n      }, 2000);\n      \n      // Final fallback - force load after 5 seconds if still empty\n      setTimeout(() => {\n        const grid = document.getElementById('therapistGrid');\n        if (grid && (grid.innerHTML.trim() === '' || grid.innerHTML.includes('Loading therapists'))) {\n          console.log('Final fallback - forcing therapist load...');\n          loadTherapists();\n        }\n      }, 5000);";
    
    if (strpos($content, $oldPattern) !== false && strpos($content, 'Additional fallback') === false) {
        $content = str_replace($oldPattern, $newPattern, $content);
        file_put_contents($filePath, $content);
        echo "✅ Enhanced initialization for $filename\n";
    } else if (strpos($content, 'Additional fallback') !== false) {
        echo "✅ $filename already has enhanced initialization\n";
    } else {
        echo "⚠️  Could not find initialization pattern in $filename\n";
    }
}

echo "\n✅ Therapist loading enhancement completed!\n";
echo "All user branch pages now have multiple fallback mechanisms for reliable therapist loading.\n";

?>
