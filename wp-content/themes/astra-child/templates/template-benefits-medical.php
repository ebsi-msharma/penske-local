<?php
/**
 * Template Name: Benefits Medical Template
 * Description: Template for displaying medical benefits data from API
 */

get_header();

// API Configuration - Change this URL to your actual API endpoint
$api_url = 'https://jsonplaceholder.typicode.com/posts';

// Fetch data from API
$response = wp_remote_get($api_url);
$data = array();
$error_message = '';

if (is_wp_error($response)) {
    $error_message = $response->get_error_message();
} else {
    $body = wp_remote_retrieve_body($response);
    $data = json_decode($body, true);
    
    if (json_last_error() !== JSON_ERROR_NONE) {
        $error_message = 'Error decoding API response';
    }
}
?>

<div class="container my-5">
    <div class="row">
        <div class="col-12">
            <h1 class="page-title mb-4"><?php the_title(); ?></h1>
            
            <?php if ($error_message): ?>
                <!-- Error Message -->
                <div class="alert alert-danger" role="alert">
                    <strong>Error!</strong> <?php echo esc_html($error_message); ?>
                </div>
            <?php elseif (!empty($data)): ?>
                <!-- API Data -->
                <div class="row">
                    <?php 
                    // Limit to first 10 items for demo purposes
                    $items = array_slice($data, 0, 10);
                    foreach ($items as $item): 
                        $title = $item['title'] ?? $item['name'] ?? 'Item ' . $item['id'];
                        $description = $item['body'] ?? $item['description'] ?? 'No description available';
                        $id = $item['id'] ?? '';
                    ?>
                        <div class="col-md-6 col-lg-4 mb-4">
                            <div class="card h-100 shadow-sm">
                                <div class="card-body">
                                    <h5 class="card-title"><?php echo esc_html($title); ?></h5>
                                    <p class="card-text"><?php echo esc_html($description); ?></p>
                                </div>
                                <div class="card-footer text-muted">
                                    <small>ID: <?php echo esc_html($id); ?></small>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="alert alert-info" role="alert">
                    No data available.
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php get_footer(); ?>
