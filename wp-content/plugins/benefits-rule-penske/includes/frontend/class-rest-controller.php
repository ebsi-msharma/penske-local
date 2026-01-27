<?php
/**
 * Optional REST API support
 */

class Benefits_REST_Controller extends WP_REST_Controller {

    public function __construct() {
        $this->namespace = 'benefits/v1';
        $this->rest_base = 'benefits';
    }

    public function register_routes() {
        register_rest_route($this->namespace, '/' . $this->rest_base, array(
            array(
                'methods' => WP_REST_Server::READABLE,
                'callback' => array($this, 'get_items'),
                'permission_callback' => array($this, 'get_items_permissions_check'),
            ),
        ));

        register_rest_route($this->namespace, '/' . $this->rest_base . '/(?P<id>[\d]+)', array(
            array(
                'methods' => WP_REST_Server::READABLE,
                'callback' => array($this, 'get_item'),
                'permission_callback' => array($this, 'get_item_permissions_check'),
            ),
        ));
    }

    public function get_items($request) {
        $user_id = $request->get_param('user_id') ?: get_current_user_id();

        $orchestrator = new Benefits_Benefit_Orchestrator();
        $benefits = $orchestrator->get_user_benefits($user_id);

        if (is_wp_error($benefits)) {
            return rest_ensure_response($benefits);
        }

        return rest_ensure_response($benefits);
    }

    public function get_item($request) {
        $id = $request->get_param('id');
        
        $db = new Benefits_Rule_DB();
        $rule = $db->get_by_id($id);

        if (!$rule) {
            return new WP_Error('not_found', 'Rule not found', array('status' => 404));
        }

        return rest_ensure_response($rule);
    }

    public function get_items_permissions_check($request) {
        return is_user_logged_in();
    }

    public function get_item_permissions_check($request) {
        return is_user_logged_in();
    }
}

// Register REST routes
add_action('rest_api_init', function() {
    $controller = new Benefits_REST_Controller();
    $controller->register_routes();
});
