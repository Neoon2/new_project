<?php

// Branch configurations
$branches = [
    'user-batangas.blade.php' => ['api' => 'batangas', 'title' => 'BATANGAS AREA', 'key' => 'batangas'],
    'user-dagupan.blade.php' => ['api' => 'dagupan', 'title' => 'DAGUPAN AREA', 'key' => 'dagupan'],
    'user-laoag.blade.php' => ['api' => 'laoag', 'title' => 'LAOAG AREA', 'key' => 'laoag'],
    'user-launion.blade.php' => ['api' => 'launion', 'title' => 'LA UNION AREA', 'key' => 'launion'],
    'user-makati.blade.php' => ['api' => 'makati', 'title' => 'MAKATI - MANDALUYONG AREA', 'key' => 'makati'],
    'user-malolos.blade.php' => ['api' => 'malolos', 'title' => 'MALOLOS AREA', 'key' => 'malolos'],
    'user-olongapo.blade.php' => ['api' => 'olongapo', 'title' => 'OLONGAPO AREA', 'key' => 'olongapo'],
    'user-sanrafael.blade.php' => ['api' => 'sanrafael', 'title' => 'SAN RAFAEL - BALIUAG AREA', 'key' => 'sanrafael'],
    'user-tagaytay.blade.php' => ['api' => 'tagaytay', 'title' => 'TAGAYTAY AREA', 'key' => 'tagaytay'],
    'user-tarlac.blade.php' => ['api' => 'tarlac', 'title' => 'TARLAC AREA', 'key' => 'tarlac'],
    'user-vigan.blade.php' => ['api' => 'vigan', 'title' => 'VIGAN AREA', 'key' => 'vigan']
];

// Read the template
$template = file_get_contents(__DIR__ . '/resources/views/list1/user-bataan.blade.php');

foreach ($branches as $filename => $config) {
    $filePath = __DIR__ . '/resources/views/list1/' . $filename;
    
    // Customize the template for this branch
    $content = str_replace('BATAAN AREA', $config['title'], $template);
    $content = str_replace('/api/therapists/branch/bataan', '/api/therapists/branch/' . $config['api'], $content);
    $content = str_replace("'bataan': []", "'" . $config['key'] . "': []", $content);
    $content = str_replace('Loading therapists for Bataan...', 'Loading therapists for ' . $config['title'] . '...', $content);
    $content = str_replace('therapistData[\'bataan\']', 'therapistData[\'' . $config['key'] . '\']', $content);
    $content = str_replace('updateTherapistList(\'bataan\')', 'updateTherapistList(\'' . $config['key'] . '\')', $content);
    $content = str_replace('the Bataan area', 'the ' . $config['title'], $content);
    
    // Write the file
    file_put_contents($filePath, $content);
    echo "✅ Updated: $filename with {$config['title']}\n";
}

echo "\n🎉 All user branch pages updated successfully!\n";
?>
