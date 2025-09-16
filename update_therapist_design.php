<?php

/**
 * Script to update therapist container design across all user branch pages
 * This applies the enhanced styling for better visibility and modern design
 */

$branchFiles = [
    'user-pampanga.blade.php',
    'user-baguio.blade.php', 
    'user-batangas.blade.php',
    'user-dagupan.blade.php',
    'user-laoag.blade.php',
    'user-launion.blade.php',
    'user-makati.blade.php',
    'user-malolos.blade.php',
    'user-olongapo.blade.php',
    'user-sanrafael.blade.php',
    'user-tagaytay.blade.php',
    'user-tarlac.blade.php',
    'user-vigan.blade.php'
];

$basePath = __DIR__ . '/resources/views/list1/';

// Enhanced CSS styles
$enhancedStyles = '    .therapist-container {
      max-width: 1300px;
      margin: 0 auto;
      padding: 24px;
      margin-top: 2rem;
      min-height: 60vh;
      background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
      border-radius: 12px;
      box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
    }

    .therapist-grid {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
      gap: 24px;
      padding: 20px 0;
      min-height: 200px;
    }

    .therapist-card {
      background: white;
      border-radius: 16px;
      padding: 24px;
      box-shadow: 0 8px 25px rgba(0, 0, 0, 0.12);
      border: 2px solid transparent;
      transition: all 0.3s ease;
      position: relative;
      overflow: hidden;
    }
    
    .therapist-card::before {
      content: \'\';
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      height: 4px;
      background: linear-gradient(90deg, #f4811e, #e67300);
    }

    .therapist-card:hover {
      transform: translateY(-8px);
      box-shadow: 0 12px 35px rgba(244, 129, 30, 0.2);
      border-color: #f4811e;
    }

    .therapist-name {
      font-size: 22px;
      font-weight: 700;
      text-align: center;
      margin-bottom: 16px;
      color: #2c3e50;
      text-transform: uppercase;
      letter-spacing: 0.5px;
    }

    .tag {
      background: linear-gradient(135deg, #FFF3E0 0%, #FFE0B2 100%);
      color: #f4811e;
      padding: 6px 14px;
      border-radius: 20px;
      font-size: 12px;
      font-weight: 500;
      border: 1px solid #FFE0B2;
      transition: all 0.2s ease;
    }
    
    .tag:hover {
      background: linear-gradient(135deg, #f4811e 0%, #e67300 100%);
      color: white;
      transform: translateY(-1px);
    }

    .info-group {
      display: flex;
      justify-content: space-between;
      margin-bottom: 12px;
      font-size: 14px;
      color: #555;
      padding: 8px 0;
      border-bottom: 1px solid #f0f0f0;
    }
    
    .info-group:last-of-type {
      border-bottom: none;
      margin-bottom: 16px;
    }
    
    .info-group span:first-child {
      font-weight: 600;
      color: #2c3e50;
    }
    
    .info-group span:last-child {
      font-weight: 500;
      color: #f4811e;
    }

    .book-btn {
      display: block;
      margin: 16px auto 0;
      width: 80%;
      background: linear-gradient(135deg, #f4811e 0%, #e67300 100%);
      color: white;
      border: none;
      padding: 14px 20px;
      border-radius: 25px;
      font-weight: 600;
      font-size: 14px;
      cursor: pointer;
      transition: all 0.3s ease;
      text-transform: uppercase;
      letter-spacing: 0.5px;
      box-shadow: 0 4px 15px rgba(244, 129, 30, 0.3);
    }

    .book-btn:hover {
      background: linear-gradient(135deg, #e67300 0%, #d66300 100%);
      transform: translateY(-2px);
      box-shadow: 0 6px 20px rgba(244, 129, 30, 0.4);
    }
    
    .no-therapists, .error-message {
      text-align: center;
      padding: 40px 20px;
      color: #666;
      font-size: 18px;
      background: white;
      border-radius: 12px;
      box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
      margin: 20px 0;
    }
    
    .no-therapists {
      background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
      border: 2px dashed #dee2e6;
    }
    
    .error-message {
      background: linear-gradient(135deg, #fff5f5 0%, #fed7d7 100%);
      color: #e53e3e;
      border: 2px dashed #feb2b2;
    }
    
    .loading-spinner {
      display: flex;
      justify-content: center;
      align-items: center;
      padding: 40px;
      font-size: 16px;
      color: #666;
    }
    
    .spinner {
      width: 40px;
      height: 40px;
      border: 4px solid #f3f3f3;
      border-top: 4px solid #f4811e;
      border-radius: 50%;
      animation: spin 1s linear infinite;
      margin-right: 10px;
    }
    
    @keyframes spin {
      0% { transform: rotate(0deg); }
      100% { transform: rotate(360deg); }
    }';

echo "Starting therapist design update for all user branch pages...\n";

foreach ($branchFiles as $file) {
    $filePath = $basePath . $file;
    
    if (!file_exists($filePath)) {
        echo "Warning: File not found - $file\n";
        continue;
    }
    
    $content = file_get_contents($filePath);
    
    // Update therapist container styles
    $patterns = [
        // Update therapist-container
        '/\.therapist-container\s*\{[^}]*\}/' => '.therapist-container {
      max-width: 1300px;
      margin: 0 auto;
      padding: 24px;
      margin-top: 2rem;
      min-height: 60vh;
      background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
      border-radius: 12px;
      box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
    }',
        
        // Update therapist-grid
        '/\.therapist-grid\s*\{[^}]*\}/' => '.therapist-grid {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
      gap: 24px;
      padding: 20px 0;
      min-height: 200px;
    }',
        
        // Update therapist-card basic styles
        '/\.therapist-card\s*\{[^}]*\}/' => '.therapist-card {
      background: white;
      border-radius: 16px;
      padding: 24px;
      box-shadow: 0 8px 25px rgba(0, 0, 0, 0.12);
      border: 2px solid transparent;
      transition: all 0.3s ease;
      position: relative;
      overflow: hidden;
    }',
        
        // Update book-btn styles
        '/\.book-btn\s*\{[^}]*\}/' => '.book-btn {
      display: block;
      margin: 16px auto 0;
      width: 80%;
      background: linear-gradient(135deg, #f4811e 0%, #e67300 100%);
      color: white;
      border: none;
      padding: 14px 20px;
      border-radius: 25px;
      font-weight: 600;
      font-size: 14px;
      cursor: pointer;
      transition: all 0.3s ease;
      text-transform: uppercase;
      letter-spacing: 0.5px;
      box-shadow: 0 4px 15px rgba(244, 129, 30, 0.3);
    }'
    ];
    
    foreach ($patterns as $pattern => $replacement) {
        $content = preg_replace($pattern, $replacement, $content);
    }
    
    // Add enhanced styles if not present
    if (!strpos($content, '.therapist-card::before')) {
        $insertPos = strpos($content, '.therapist-card:hover');
        if ($insertPos !== false) {
            $beforeStyles = '
    .therapist-card::before {
      content: \'\';
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      height: 4px;
      background: linear-gradient(90deg, #f4811e, #e67300);
    }
    ';
            $content = substr_replace($content, $beforeStyles, $insertPos, 0);
        }
    }
    
    // Update loading functionality
    $loadingUpdate = 'setTimeout(loadTherapists, 100);';
    if (!strpos($content, $loadingUpdate)) {
        $content = str_replace(
            'document.addEventListener(\'DOMContentLoaded\', function() {',
            'document.addEventListener(\'DOMContentLoaded\', function() {
      // Load therapists immediately when page loads
      setTimeout(loadTherapists, 100);',
            $content
        );
    }
    
    file_put_contents($filePath, $content);
    echo "Updated: $file\n";
}

echo "\nTherapist design update completed for all user branch pages!\n";
echo "Enhanced features applied:\n";
echo "- Modern gradient backgrounds\n";
echo "- Improved card shadows and hover effects\n";
echo "- Better typography and spacing\n";
echo "- Loading states and error handling\n";
echo "- Consistent styling across all branches\n";

?>
