<?php

/**
 * Script to update all user branch pages with enhanced therapist container design
 * and complete JavaScript functionality from user-bataan.blade.php
 */

// Define all user branch files to update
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

// Branch mapping for API calls and area headers
$branchMapping = [
    'user-baguio.blade.php' => ['api' => 'baguio', 'title' => 'BAGUIO AREA', 'data_key' => 'baguio'],
    'user-batangas.blade.php' => ['api' => 'batangas', 'title' => 'BATANGAS AREA', 'data_key' => 'batangas'],
    'user-dagupan.blade.php' => ['api' => 'dagupan', 'title' => 'DAGUPAN AREA', 'data_key' => 'dagupan'],
    'user-laoag.blade.php' => ['api' => 'laoag', 'title' => 'LAOAG AREA', 'data_key' => 'laoag'],
    'user-launion.blade.php' => ['api' => 'launion', 'title' => 'LA UNION AREA', 'data_key' => 'launion'],
    'user-makati.blade.php' => ['api' => 'makati', 'title' => 'MAKATI - MANDALUYONG AREA', 'data_key' => 'makati'],
    'user-malolos.blade.php' => ['api' => 'malolos', 'title' => 'MALOLOS AREA', 'data_key' => 'malolos'],
    'user-olongapo.blade.php' => ['api' => 'olongapo', 'title' => 'OLONGAPO AREA', 'data_key' => 'olongapo'],
    'user-pampanga.blade.php' => ['api' => 'pampanga', 'title' => 'PAMPANGA AREA', 'data_key' => 'pampanga'],
    'user-sanrafael.blade.php' => ['api' => 'sanrafael', 'title' => 'SAN RAFAEL - BALIUAG AREA', 'data_key' => 'sanrafael'],
    'user-tagaytay.blade.php' => ['api' => 'tagaytay', 'title' => 'TAGAYTAY AREA', 'data_key' => 'tagaytay'],
    'user-tarlac.blade.php' => ['api' => 'tarlac', 'title' => 'TARLAC AREA', 'data_key' => 'tarlac'],
    'user-vigan.blade.php' => ['api' => 'vigan', 'title' => 'VIGAN AREA', 'data_key' => 'vigan']
];

// Read the template from user-bataan.blade.php
$templatePath = __DIR__ . '/resources/views/list1/user-bataan.blade.php';
if (!file_exists($templatePath)) {
    die("Template file user-bataan.blade.php not found!\n");
}

$template = file_get_contents($templatePath);

echo "Starting to update user branch pages with enhanced design and functionality...\n\n";

foreach ($userBranchFiles as $filename) {
    $filePath = __DIR__ . '/resources/views/list1/' . $filename;
    
    if (!file_exists($filePath)) {
        echo "⚠️  File not found: $filename\n";
        continue;
    }

    $branchInfo = $branchMapping[$filename];
    
    // Create customized content for this branch
    $customizedContent = $template;
    
    // Replace branch-specific content
    $customizedContent = str_replace('BATAAN AREA', $branchInfo['title'], $customizedContent);
    $customizedContent = str_replace('/api/therapists/branch/bataan', '/api/therapists/branch/' . $branchInfo['api'], $customizedContent);
    $customizedContent = str_replace("'bataan': []", "'" . $branchInfo['data_key'] . "': []", $customizedContent);
    $customizedContent = str_replace('Loading therapists for Bataan...', 'Loading therapists for ' . $branchInfo['title'] . '...', $customizedContent);
    $customizedContent = str_replace('therapistData[\'bataan\']', 'therapistData[\'' . $branchInfo['data_key'] . '\']', $customizedContent);
    $customizedContent = str_replace('updateTherapistList(\'bataan\')', 'updateTherapistList(\'' . $branchInfo['data_key'] . '\')', $customizedContent);
    $customizedContent = str_replace('the Bataan area', 'the ' . $branchInfo['title'], $customizedContent);
    
    // Write the updated content
    if (file_put_contents($filePath, $customizedContent)) {
        echo "✅ Successfully updated: $filename\n";
        echo "   - Applied enhanced therapist container design\n";
        echo "   - Added complete JavaScript functionality\n";
        echo "   - Configured API endpoint: /api/therapists/branch/{$branchInfo['api']}\n";
        echo "   - Set area title: {$branchInfo['title']}\n\n";
    } else {
        echo "❌ Failed to update: $filename\n\n";
    }
}

echo "✅ Update process completed!\n";
echo "\nAll user branch pages now have:\n";
echo "- Enhanced modern therapist card design\n";
echo "- Dynamic API integration for therapist data\n";
echo "- Loading spinners and error handling\n";
echo "- Staggered animations for therapist cards\n";
echo "- Complete JavaScript functionality\n";
echo "- Consistent styling and user experience\n";

?>
