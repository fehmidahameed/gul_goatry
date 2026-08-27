<?php
if (!function_exists('get_product_image_url')) {
    function get_product_image_url($product) {
        $CI =& get_instance();
        
        if (empty($product->image)) {
            return base_url('assets/images/face2.jpg');
        }
        
        // Try different paths
        $paths = array(
            FCPATH . 'uploads/' . $product->image,
            FCPATH . 'uploads/products/' . basename($product->image),
            FCPATH . 'uploads/' . str_replace('products/', '', $product->image)
        );
        
        foreach ($paths as $path) {
            if (file_exists($path) && is_file($path)) {
                return base_url('uploads/' . $product->image);
            }
        }
        
        return base_url('assets/images/face2.jpg');
    }
}

if (!function_exists('product_has_image')) {
    function product_has_image($product) {
        if (empty($product->image)) {
            return false;
        }
        
        $paths = array(
            FCPATH . 'uploads/' . $product->image,
            FCPATH . 'uploads/products/' . basename($product->image),
            FCPATH . 'uploads/' . str_replace('products/', '', $product->image)
        );
        
        foreach ($paths as $path) {
            if (file_exists($path) && is_file($path)) {
                return true;
            }
        }
        
        return false;
    }
}