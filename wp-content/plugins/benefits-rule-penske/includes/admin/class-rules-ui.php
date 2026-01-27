<?php
/**
 * Rules builder UI
 */

class Benefits_Rules_UI {

    public function display() {
        $action = isset($_GET['action']) ? sanitize_text_field($_GET['action']) : 'list';
        
        switch ($action) {
            case 'new':
                $this->display_new_form();
                break;
            case 'edit':
                $this->display_edit_form();
                break;
            default:
                $this->display_list();
                break;
        }
    }

    private function display_list() {
        $db = new Benefits_Rule_DB();
        $rules = $db->get_all_ordered_by('priority', 'DESC');
        ?>
        <div class="wrap">
            <h1>
                Rules
                <a href="<?php echo admin_url('admin.php?page=benefits-rules&action=new'); ?>" class="page-title-action">
                    Add New
                </a>
            </h1>

            <table class="wp-list-table widefat fixed striped">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Description</th>
                        <th>Priority</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($rules as $rule): ?>
                        <tr>
                            <td><strong><?php echo esc_html($rule->name); ?></strong></td>
                            <td><?php echo esc_html($rule->description); ?></td>
                            <td><?php echo esc_html($rule->priority); ?></td>
                            <td>
                                <span class="status-<?php echo esc_attr($rule->status); ?>">
                                    <?php echo esc_html(ucfirst($rule->status)); ?>
                                </span>
                            </td>
                            <td>
                                <a href="<?php echo admin_url('admin.php?page=benefits-rules&action=edit&id=' . $rule->id); ?>">
                                    Edit
                                </a> |
                                <a href="#" class="delete-rule" data-id="<?php echo $rule->id; ?>">
                                    Delete
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php
    }

    private function display_new_form() {
        ?>
        <div class="wrap">
            <h1>Add New Rule</h1>
            
            <form method="post" id="benefits-rule-form">
                <?php wp_nonce_field('save_benefit_rule', 'benefits_rule_nonce'); ?>
                
                <table class="form-table">
                    <tr>
                        <th><label for="rule_name">Name</label></th>
                        <td><input type="text" name="rule_name" id="rule_name" class="regular-text" required></td>
                    </tr>
                    <tr>
                        <th><label for="rule_description">Description</label></th>
                        <td><textarea name="rule_description" id="rule_description" rows="3" class="large-text"></textarea></td>
                    </tr>
                    <tr>
                        <th><label for="rule_priority">Priority</label></th>
                        <td><input type="number" name="rule_priority" id="rule_priority" value="0"></td>
                    </tr>
                    <tr>
                        <th><label for="rule_status">Status</label></th>
                        <td>
                            <select name="rule_status" id="rule_status">
                                <option value="active">Active</option>
                                <option value="inactive">Inactive</option>
                            </select>
                        </td>
                    </tr>
                    <tr>
                        <th>Conditions</th>
                        <td>
                            <div id="rule-conditions-builder">
                                <!-- Dynamic conditions builder will be loaded here -->
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <th>Actions</th>
                        <td>
                            <div id="rule-actions-builder">
                                <!-- Dynamic actions builder will be loaded here -->
                            </div>
                        </td>
                    </tr>
                </table>

                <p class="submit">
                    <button type="submit" class="button button-primary">Save Rule</button>
                    <a href="<?php echo admin_url('admin.php?page=benefits-rules'); ?>" class="button">Cancel</a>
                </p>
            </form>
        </div>
        <?php
    }

    private function display_edit_form() {
        $id = isset($_GET['id']) ? intval($_GET['id']) : 0;
        $db = new Benefits_Rule_DB();
        $rule = $db->get_by_id($id);

        if (!$rule) {
            wp_die('Rule not found');
        }
        ?>
        <div class="wrap">
            <h1>Edit Rule</h1>
            
            <form method="post" id="benefits-rule-form">
                <?php wp_nonce_field('save_benefit_rule', 'benefits_rule_nonce'); ?>
                <input type="hidden" name="rule_id" value="<?php echo $rule->id; ?>">
                
                <table class="form-table">
                    <tr>
                        <th><label for="rule_name">Name</label></th>
                        <td><input type="text" name="rule_name" id="rule_name" class="regular-text" value="<?php echo esc_attr($rule->name); ?>" required></td>
                    </tr>
                    <tr>
                        <th><label for="rule_description">Description</label></th>
                        <td><textarea name="rule_description" id="rule_description" rows="3" class="large-text"><?php echo esc_textarea($rule->description); ?></textarea></td>
                    </tr>
                    <tr>
                        <th><label for="rule_priority">Priority</label></th>
                        <td><input type="number" name="rule_priority" id="rule_priority" value="<?php echo esc_attr($rule->priority); ?>"></td>
                    </tr>
                    <tr>
                        <th><label for="rule_status">Status</label></th>
                        <td>
                            <select name="rule_status" id="rule_status">
                                <option value="active" <?php selected($rule->status, 'active'); ?>>Active</option>
                                <option value="inactive" <?php selected($rule->status, 'inactive'); ?>>Inactive</option>
                            </select>
                        </td>
                    </tr>
                </table>

                <p class="submit">
                    <button type="submit" class="button button-primary">Update Rule</button>
                    <a href="<?php echo admin_url('admin.php?page=benefits-rules'); ?>" class="button">Cancel</a>
                </p>
            </form>
        </div>
        <?php
    }
}
