<?php
/**
 * Icon Setup Helper Script
 * This script helps you set up basic icons using your existing logo
 * Run this script once to create the necessary icon files
 */

// Configuration
$sourceImage = 'images/bright-future-logo.png';
$iconsDir = 'images/icons/';
$baseUrl = 'https://www.brightfuturesms.com';

// Check if source image exists
if (!file_exists($sourceImage)) {
    die("Error: Source image '$sourceImage' not found!\n");
}

// Create icons directory if it doesn't exist
if (!is_dir($iconsDir)) {
    if (!mkdir($iconsDir, 0755, true)) {
        die("Error: Could not create icons directory '$iconsDir'\n");
    }
    echo "✅ Created icons directory: $iconsDir\n";
}

// Required icon sizes and names
$iconSizes = [
    'favicon-16x16.png' => 16,
    'favicon-32x32.png' => 32,
    'favicon-96x96.png' => 96,
    'apple-touch-icon.png' => 180,
    'apple-touch-icon-152x152.png' => 152,
    'apple-touch-icon-120x120.png' => 120,
    'apple-touch-icon-76x76.png' => 76,
    'android-chrome-192x192.png' => 192,
    'android-chrome-512x512.png' => 512,
    'icon-192x192.png' => 192,
    'icon-512x512.png' => 512,
    'og-image.jpg' => 1200, // This will be 1200x630 for Open Graph
    'twitter-card.jpg' => 1200 // This will be 1200x600 for Twitter
];

echo "🚀 Setting up icons for Bright Future School Management System\n";
echo "📁 Source image: $sourceImage\n";
echo "📁 Target directory: $iconsDir\n\n";

// Function to resize image
function resizeImage($source, $destination, $width, $height = null) {
    if ($height === null) {
        $height = $width; // Square by default
    }
    
    // Get image info
    $imageInfo = getimagesize($source);
    if (!$imageInfo) {
        return false;
    }
    
    $sourceWidth = $imageInfo[0];
    $sourceHeight = $imageInfo[1];
    $sourceType = $imageInfo[2];
    
    // Create source image resource
    switch ($sourceType) {
        case IMAGETYPE_JPEG:
            $sourceImage = imagecreatefromjpeg($source);
            break;
        case IMAGETYPE_PNG:
            $sourceImage = imagecreatefrompng($source);
            break;
        case IMAGETYPE_GIF:
            $sourceImage = imagecreatefromgif($source);
            break;
        default:
            return false;
    }
    
    if (!$sourceImage) {
        return false;
    }
    
    // Create destination image
    $destImage = imagecreatetruecolor($width, $height);
    
    // Preserve transparency for PNG
    if ($sourceType == IMAGETYPE_PNG) {
        imagealphablending($destImage, false);
        imagesavealpha($destImage, true);
        $transparent = imagecolorallocatealpha($destImage, 255, 255, 255, 127);
        imagefilledrectangle($destImage, 0, 0, $width, $height, $transparent);
    }
    
    // Resize image
    imagecopyresampled($destImage, $sourceImage, 0, 0, 0, 0, $width, $height, $sourceWidth, $sourceHeight);
    
    // Save image
    $result = false;
    $extension = pathinfo($destination, PATHINFO_EXTENSION);
    
    switch (strtolower($extension)) {
        case 'jpg':
        case 'jpeg':
            $result = imagejpeg($destImage, $destination, 90);
            break;
        case 'png':
            $result = imagepng($destImage, $destination, 9);
            break;
    }
    
    // Clean up
    imagedestroy($sourceImage);
    imagedestroy($destImage);
    
    return $result;
}

// Process each icon size
$successCount = 0;
$totalCount = count($iconSizes);

foreach ($iconSizes as $filename => $size) {
    $destination = $iconsDir . $filename;
    
    // Special handling for Open Graph images
    if (strpos($filename, 'og-image') !== false) {
        $result = resizeImage($sourceImage, $destination, 1200, 630);
    } elseif (strpos($filename, 'twitter-card') !== false) {
        $result = resizeImage($sourceImage, $destination, 1200, 600);
    } else {
        $result = resizeImage($sourceImage, $destination, $size);
    }
    
    if ($result) {
        echo "✅ Created: $filename ({$size}x" . (strpos($filename, 'og-image') !== false ? '630' : (strpos($filename, 'twitter-card') !== false ? '600' : $size)) . ")\n";
        $successCount++;
    } else {
        echo "❌ Failed: $filename\n";
    }
}

echo "\n📊 Results: $successCount/$totalCount icons created successfully\n";

if ($successCount > 0) {
    echo "\n🎉 Icon setup completed!\n";
    echo "📁 Icons are now available in: $iconsDir\n";
    echo "🌐 Full URLs will be: $baseUrl/$iconsDir[filename]\n";
    
    echo "\n📝 Next steps:\n";
    echo "1. Test your favicon by visiting: $baseUrl\n";
    echo "2. Test social media sharing by sharing your URL on Facebook/Twitter\n";
    echo "3. Check mobile devices for proper app icons\n";
    
    echo "\n🔧 To use these icons, update your SEO configuration:\n";
    echo "In assets/seo-meta.php, change:\n";
    echo "'default_image' => 'images/icons/og-image.jpg',\n";
} else {
    echo "\n❌ No icons were created. Please check:\n";
    echo "1. Source image exists: $sourceImage\n";
    echo "2. Icons directory is writable: $iconsDir\n";
    echo "3. PHP GD extension is enabled\n";
}

echo "\n📖 For more details, see: ICON_SETUP_GUIDE.md\n";
?>
