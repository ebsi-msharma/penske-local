<?php
/**
 * Template manager UI
 */

class Benefits_Templates_UI {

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
        $db = new Benefits_Template_DB();
        $templates = $db->get_all();
        ?>
        <div class="wrap">
            <h1>
                Templates
                <a href="<?php echo admin_url('admin.php?page=benefits-templates&action=new'); ?>" class="page-title-action">
                    Add New
                </a>
            </h1>

            <table class="wp-list-table widefat fixed striped">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Type</th>
                        <th>Status</th>
                        <th>Created</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($templates as $template): ?>
                        <tr>
                            <td><strong><?php echo esc_html($template->name); ?></strong></td>
                            <td><?php echo esc_html($template->type); ?></td>
                            <td>
                                <span class="status-<?php echo esc_attr($template->status); ?>">
                                    <?php echo esc_html(ucfirst($template->status)); ?>
                                </span>
                            </td>
                            <td><?php echo esc_html($template->created_at); ?></td>
                            <td>
                                <a href="<?php echo admin_url('admin.php?page=benefits-templates&action=edit&id=' . $template->id); ?>">
                                    Edit
                                </a> |
                                <a href="#" class="delete-template" data-id="<?php echo $template->id; ?>">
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
            <h1>Add New Template</h1>
            
            <form method="post" id="benefits-template-form">
                <?php wp_nonce_field('save_benefit_template', 'benefits_template_nonce'); ?>
                
                <table class="form-table">
                    <tr>
                        <th><label for="template_name">Name</label></th>
                        <td><input type="text" name="template_name" id="template_name" class="regular-text" required></td>
                    </tr>
                    <tr>
                        <th><label for="template_type">Type</label></th>
                        <td>
                            <select name="template_type" id="template_type" required>
                                <option value="">Select Type</option>
                                <option value="medical">Medical</option>
                                <option value="dental">Dental</option>
                                <option value="vision">Vision</option>
                                <option value="life">Life Insurance</option>
                            </select>
                        </td>
                    </tr>
                    <tr>
                        <th><label for="template_content">Content</label></th>
                        <td>
                            <?php 
                            wp_editor('', 'template_content', array(
                                'textarea_name' => 'template_content',
                                'textarea_rows' => 15
                            ));
                            ?>
                            <p class="description">Use tokens like {{plan_name}}, {{coverage}}, {{premium}}</p>
                        </td>
                    </tr>
                    <tr>
                        <th><label for="template_status">Status</label></th>
                        <td>
                            <select name="template_status" id="template_status">
                                <option value="active">Active</option>
                                <option value="inactive">Inactive</option>
                            </select>
                        </td>
                    </tr>
                </table>

                <p class="submit">
                    <button type="submit" class="button button-primary">Save Template</button>
                    <a href="<?php echo admin_url('admin.php?page=benefits-templates'); ?>" class="button">Cancel</a>
                </p>
            </form>
        </div>
        <?php
    }

    private function display_edit_form() {
        $id = isset($_GET['id']) ? intval($_GET['id']) : 0;
        $db = new Benefits_Template_DB();
        $template = $db->get_by_id($id);

        if (!$template) {
            wp_die('Template not found');
        }
        ?>
        <div class="wrap">
            <h1>Edit Template</h1>
            
            <form method="post" id="benefits-template-form">
                <?php wp_nonce_field('save_benefit_template', 'benefits_template_nonce'); ?>
                <input type="hidden" name="template_id" value="<?php echo $template->id; ?>">
                
                <table class="form-table">
                    <tr>
                        <th><label for="template_name">Name</label></th>
                        <td><input type="text" name="template_name" id="template_name" class="regular-text" value="<?php echo esc_attr($template->name); ?>" required></td>
                    </tr>
                    <tr>
                        <th><label for="template_type">Type</label></th>
                        <td>
                            <select name="template_type" id="template_type" required>
                                <option value="medical" <?php selected($template->type, 'medical'); ?>>Medical</option>
                                <option value="dental" <?php selected($template->type, 'dental'); ?>>Dental</option>
                                <option value="vision" <?php selected($template->type, 'vision'); ?>>Vision</option>
                                <option value="life" <?php selected($template->type, 'life'); ?>>Life Insurance</option>
                            </select>
                        </td>
                    </tr>
                    <tr>
                        <th><label for="template_content">Content</label></th>
                        <td>
                            <?php 
                            wp_editor($template->content, 'template_content', array(
                                'textarea_name' => 'template_content',
                                'textarea_rows' => 15
                            ));
                            ?>
                        </td>
                    </tr>
                    <tr>
                        <th><label for="template_status">Status</label></th>
                        <td>
                            <select name="template_status" id="template_status">
                                <option value="active" <?php selected($template->status, 'active'); ?>>Active</option>
                                <option value="inactive" <?php selected($template->status, 'inactive'); ?>>Inactive</option>
                            </select>
                        </td>
                    </tr>
                </table>

                <p class="submit">
                    <button type="submit" class="button button-primary">Update Template</button>
                    <a href="<?php echo admin_url('admin.php?page=benefits-templates'); ?>" class="button">Cancel</a>
                </p>
            </form>
        </div>
        <?php
    }
}
