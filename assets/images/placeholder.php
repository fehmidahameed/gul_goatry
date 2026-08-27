<?php
// Create placeholder images for products
$categories = ['dairy', 'meat', 'wool', 'livestock', 'leather', 'processed'];
$colors = ['#4B49AC', '#28a745', '#ffc107', '#dc3545', '#17a2b8', '#6f42c1'];

foreach ($categories as $index => $category) {
    $img = imagecreate(300, 300);
    $bg = imagecolorallocate($img, 220, 220, 220);
    $text_color = imagecolorallocate($img, 100, 100, 100);
    
    // Draw border
    $border = imagecolorallocate($img, 75, 73, 172);
    imagerectangle($img, 0, 0, 299, 299, $border);
    
    // Add text
    imagestring($img, 5, 100, 140, strtoupper($category), $text_color);
    imagestring($img, 3, 80, 160, 'Product Image', $text_color);
    
    // Save
    imagejpeg($img, "uploads/$category/placeholder.jpg");
    imagedestroy($img);
}
echo "Placeholder images created!";
?>