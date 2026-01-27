<?php
/**
 * Frontend user context builder
 */

class Benefits_Context_Builder {

    public function build_context() {
        $context = array();

        // User data
        $context['user'] = $this->get_user_context();

        // Session data
        $context['session'] = $this->get_session_context();

        // Request data
        $context['request'] = $this->get_request_context();

        // Custom meta
        $context['meta'] = $this->get_user_meta_context();

        return apply_filters('benefits_context', $context);
    }

    private function get_user_context() {
        $user = wp_get_current_user();
        
        if (!$user || $user->ID === 0) {
            return array();
        }

        return array(
            'id' => $user->ID,
            'username' => $user->user_login,
            'email' => $user->user_email,
            'role' => $user->roles[0] ?? '',
            'display_name' => $user->display_name
        );
    }

    private function get_session_context() {
        return array(
            'ip' => $_SERVER['REMOTE_ADDR'] ?? '',
            'user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? '',
            'timestamp' => current_time('timestamp')
        );
    }

    private function get_request_context() {
        return array(
            'page_id' => get_the_ID(),
            'page_type' => get_post_type(),
            'is_mobile' => wp_is_mobile()
        );
    }

    private function get_user_meta_context() {
        $user_id = get_current_user_id();
        
        if (!$user_id) {
            return array();
        }

        return array(
            'employee_id' => get_user_meta($user_id, 'employee_id', true),
            'department' => get_user_meta($user_id, 'department', true),
            'location' => get_user_meta($user_id, 'location', true),
            'hire_date' => get_user_meta($user_id, 'hire_date', true)
        );
    }
}
