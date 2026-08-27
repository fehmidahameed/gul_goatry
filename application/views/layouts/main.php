<?php
/**
 * Main Layout Template
 * This file wraps all pages with header, sidebar, and footer
 * 
 * Usage in controller:
 * $data['content'] = $this->load->view('dashboard/index', $data, TRUE);
 * $this->load->view('layouts/main', $data);
 */
?>

<?php 
// Ensure $data is defined
if (!isset($data)) {
    $data = array();
}
?>

<?php $this->load->view('templates/header', $data); ?>
<?php $this->load->view('templates/sidebar', $data); ?>

<!-- ============================================ -->
<!-- CONTENT AREA - Page content goes here -->
<!-- ============================================ -->
<?= isset($content) ? $content : '' ?>
<!-- ============================================ -->
<!-- CONTENT AREA ENDS -->
<!-- ============================================ -->

<?php $this->load->view('templates/footer', $data); ?>