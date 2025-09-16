<?php

// Script to update all user branch files to use dynamic therapist data

$branchFiles = [
    'user-baguio.blade.php' => 'baguio',
    'user-bataan.blade.php' => 'bataan',
    'user-batangas.blade.php' => 'batangas',
    'user-dagupan.blade.php' => 'dagupan',
    'user-laoag.blade.php' => 'laoag',
    'user-launion.blade.php' => 'launion',
    'user-makati.blade.php' => 'makati',
    'user-malolos.blade.php' => 'malolos',
    'user-olongapo.blade.php' => 'olongapo',
    'user-pampanga.blade.php' => 'pampanga',
    'user-sanrafael.blade.php' => 'sanrafael',
    'user-tagaytay.blade.php' => 'tagaytay',
    'user-tarlac.blade.php' => 'tarlac',
    'user-vigan.blade.php' => 'vigan'
];

$dynamicTherapistScript = '
  <script>
    let therapistData = {
      \'san-fernando\': []
    };

    // Load therapists dynamically from API
    async function loadTherapists() {
      try {
        const response = await fetch(\'/api/therapists/branch/BRANCH_NAME\');
        const data = await response.json();
        
        if (data.success && data.therapists) {
          therapistData[\'san-fernando\'] = data.therapists;
          // Re-render therapists after loading data
          updateTherapistList(\'san-fernando\');
        }
      } catch (error) {
        console.error(\'Error loading therapists:\', error);
        // Fallback to static data if API fails
        therapistData[\'san-fernando\'] = [{
          name: \'MS. THERAPIST\',
          rating: 4.5,
          specialties: [\'Swedish Massage\', \'Deep Tissue\', \'Aromatherapy\'],
          experience: \'3 YRS\',
          branch: \'BRANCH_DISPLAY_NAME\'
        }];
        // Re-render with fallback data
        updateTherapistList(\'san-fernando\');
      }
    }

    // Load therapists when page loads
    document.addEventListener(\'DOMContentLoaded\', loadTherapists);
';

foreach ($branchFiles as $filename => $branchName) {
    $filePath = __DIR__ . '/resources/views/list1/' . $filename;
    
    if (file_exists($filePath)) {
        echo "Processing: $filename\n";
        
        $content = file_get_contents($filePath);
        
        // Replace the therapistData object with dynamic loading
        $pattern = '/const therapistData = \{[\s\S]*?\};/';
        $replacement = str_replace('BRANCH_NAME', $branchName, $dynamicTherapistScript);
        $replacement = str_replace('BRANCH_DISPLAY_NAME', strtoupper($branchName), $replacement);
        
        $newContent = preg_replace($pattern, $replacement, $content);
        
        if ($newContent !== $content) {
            file_put_contents($filePath, $newContent);
            echo "✓ Updated: $filename\n";
        } else {
            echo "- No changes needed: $filename\n";
        }
    } else {
        echo "✗ File not found: $filename\n";
    }
}

echo "\nAll user branch files have been processed!\n";
