<?php
/**
 * External API handler
 */

class Benefits_API_Manager {

    private $api_config;
    private $timeout;

    public function __construct() {
        include BENEFITS_RULE_ENGINE_PATH . 'config/api-endpoints.php';
        $this->api_config = isset($api_endpoints) ? $api_endpoints : array();
        
        $settings = get_option('benefits_rule_engine_settings', array());
        $this->timeout = isset($settings['api_timeout']) ? $settings['api_timeout'] : 30;
    }

    public function fetch_data($endpoint_key, $params = array()) {
        if (!isset($this->api_config[$endpoint_key])) {
            return new WP_Error('invalid_endpoint', 'Invalid API endpoint');
        }

        $endpoint = $this->api_config[$endpoint_key];
        $url = $this->build_url($endpoint['url'], $params);

        $response = wp_remote_get($url, array(
            'timeout' => $this->timeout,
            'headers' => $this->get_headers($endpoint)
        ));

        if (is_wp_error($response)) {
            return $response;
        }

        $body = wp_remote_retrieve_body($response);
        $data = json_decode($body, true);

        return $data;
    }

    public function post_data($endpoint_key, $data) {
        if (!isset($this->api_config[$endpoint_key])) {
            return new WP_Error('invalid_endpoint', 'Invalid API endpoint');
        }

        $endpoint = $this->api_config[$endpoint_key];

        $response = wp_remote_post($endpoint['url'], array(
            'timeout' => $this->timeout,
            'headers' => $this->get_headers($endpoint),
            'body' => json_encode($data)
        ));

        if (is_wp_error($response)) {
            return $response;
        }

        $body = wp_remote_retrieve_body($response);
        return json_decode($body, true);
    }

    private function build_url($base_url, $params) {
        if (empty($params)) {
            return $base_url;
        }

        return add_query_arg($params, $base_url);
    }

    private function get_headers($endpoint) {
        $headers = array(
            'Content-Type' => 'application/json'
        );

        if (isset($endpoint['auth'])) {
            $headers['Authorization'] = $endpoint['auth'];
        }

        return $headers;
    }
}
