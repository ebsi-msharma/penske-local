<?php

/**
 * Admin menu and dashboard
 */

class Benefits_Rule_Engine_Admin
{

    private $plugin_name;
    private $version;

    public function __construct($plugin_name, $version)
    {
        $this->plugin_name = $plugin_name;
        $this->version = $version;
    }

    public function add_admin_menu()
    {
        add_menu_page(
            'Benefits Rule Engine',
            'Benefits Rules',
            'manage_options',
            'benefits-rule-engine',
            array($this, 'display_dashboard'),
            'dashicons-list-view',
            30
        );

        add_submenu_page(
            'benefits-rule-engine',
            'Rules',
            'Rules',
            'manage_options',
            'benefits-rules',
            array(new Benefits_Rules_UI(), 'display')
        );

        // add_submenu_page(
        //     'benefits-rule-engine',
        //     'Templates',
        //     'Templates',
        //     'manage_options',
        //     'benefits-templates',
        //     array(new Benefits_Templates_UI(), 'display')
        // );

        // add_submenu_page(
        //     'benefits-rule-engine',
        //     'Settings',
        //     'Settings',
        //     'manage_options',
        //     'benefits-settings',
        //     array(new Benefits_Settings(), 'display')
        // );
    }

    public function display_dashboard()
    {
?>
        <div class="wrap">
            <!-- <h1>Benefits Rule Engine Dashboard</h1> -->

            <!-- <div class="benefits-dashboard-widgets">
                <div class="benefits-widget">
                    <h2>Active Rules</h2>
                    <p class="benefits-stat"><?php echo $this->count_active_rules(); ?></p>
                </div>
                
                <div class="benefits-widget">
                    <h2>Total Templates</h2>
                    <p class="benefits-stat"><?php echo $this->count_templates(); ?></p>
                </div>
                
                <div class="benefits-widget">
                    <h2>Recent Executions</h2>
                    <p class="benefits-stat"><?php echo $this->count_recent_logs(); ?></p>
                </div>
            </div> -->

            <div class="benefits-quick-actions">
                <h2>Quick Actions</h2>
                <button type="button" class="button button-primary" id="open-add-rule-modal">
                    Add New Rule
                </button>
                <!-- <a href="<?php echo admin_url('admin.php?page=benefits-templates&action=new'); ?>" class="button">
                    Add New Template
                </a> -->
            </div>

            <!-- Rules Data Table -->
            <div class="benefits-rules-table">
                <h2>All Rules</h2>
                <?php
                $db = new Benefits_Rule_DB();
                $rules = $db->get_all();
                if (!empty($rules)):
                ?>
                    <div>
                        <table id="rules-datatable" class="table table-hover" data-has-rules="true">
                        <thead>
                            <tr>
                                <th>Rule Name</th>
                                <th>Benefit Type</th>
                                <th>RPC</th>
                                <th>BU</th>
                                <th>HPC</th>
                                <th>Division</th>
                                <th>Payroll</th>
                                <th>Location</th>
                                <th>Abbreviation</th>
                                <th>Work Status</th>
                                <th>Status</th>
                                <th>Created Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            foreach ($rules as $rule):
                            ?>
                                <tr>
                                    <td><?php echo esc_html($rule->name); ?></td>
                                    <td><?php echo esc_html($rule->benefit_type); ?></td>
                                    <td><?php echo esc_html($rule->retirement_plan_code); ?></td>
                                    <td><?php echo esc_html($rule->bargaining_unit_code); ?></td>
                                    <td><?php echo esc_html($rule->health_plan_code); ?></td>
                                    <td><?php echo esc_html($rule->division_code); ?></td>
                                    <td><?php echo esc_html($rule->payroll_code); ?></td>
                                    <td><?php echo esc_html($rule->location_code); ?></td>
                                    <td><?php echo esc_html($rule->abbreviation_code); ?></td>
                                    <td><?php echo esc_html($rule->work_status_code); ?></td>
                                    <td>
                                        <span class="status-badge status-<?php echo esc_attr($rule->status); ?>">
                                            <?php echo esc_html(ucfirst($rule->status)); ?>
                                        </span>
                                    </td>
                                    <td><?php echo esc_html(date('M d, Y', strtotime($rule->created_at))); ?></td>
                                    <td class="actions-column">
                                        <button type="button" class="button-icon edit-rule" data-id="<?php echo esc_attr($rule->id); ?>" title="Edit Rule">
                                            <span class="dashicons dashicons-edit"></span>
                                        </button>
                                        <button type="button" class="button-icon delete-rule" data-id="<?php echo esc_attr($rule->id); ?>" title="Delete Rule">
                                            <span class="dashicons dashicons-trash"></span>
                                        </button>
                                    </td>
                                </tr>
                            <?php
                            endforeach;
                            ?>
                        </tbody>
                    </table>
                    </div>
                <?php else: ?>
                    <div class="no-rules-message">
                        <p style="padding: 20px; text-align: center; color: #666;">
                            No rules found. Click "Add New Rule" to create one.
                        </p>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Add New Rule Modal -->
        <div id="add-rule-modal" class="benefits-modal" style="display: none;">
            <div class="benefits-modal-overlay"></div>
            <div class="benefits-modal-content">
                <div class="benefits-modal-header">
                    <h2>Add New Rule</h2>
                    <button type="button" class="benefits-modal-close" id="close-add-rule-modal">&times;</button>
                </div>
                <div class="benefits-modal-body">
                    <form id="add-rule-form" method="post">
                        <?php wp_nonce_field('add_benefit_rule', 'benefit_rule_nonce'); ?>

                        <table class="form-table">
                            <tr>
                                <th><label for="rule_name">Rule Name <span class="required">*</span></label></th>
                                <td>
                                    <input type="text" name="rule_name" id="rule_name" class="regular-text" required>
                                    <p class="description">Enter a descriptive name for this rule</p>
                                </td>
                            </tr>
                            <tr>
                                <th><label for="rule_description">Description</label></th>
                                <td>
                                    <textarea name="rule_description" id="rule_description" rows="3" class="large-text"></textarea>
                                    <p class="description">Describe what this rule does</p>
                                </td>
                            </tr>
                            <!-- <tr>
                                <th><label for="rule_priority">Priority</label></th>
                                <td>
                                    <input type="number" name="rule_priority" id="rule_priority" value="0" min="0" max="999">
                                    <p class="description">Higher priority rules are evaluated first</p>
                                </td>
                            </tr> -->
                            <tr>
                                <th><label for="rule_status">Status</label></th>
                                <td>
                                    <select name="rule_status" id="rule_status">
                                        <option value="active">Active</option>
                                        <option value="inactive">Inactive</option>
                                    </select>
                                </td>
                            </tr>

                            <!-- Rule Conditions Section -->

                            <tr>
                                <th colspan="2">
                                    <h3 style="margin: 20px 0 10px;">Rule Conditions</h3>
                                </th>
                            </tr>
                            <tr>
                                <th><label>Benefits With</label></th>
                                <td>
                                    <div id="modal-rule-actions">
                                        <div class="action-row">
                                            <select name="actions[0][type]" class="action-type">
                                                <option value="">Select Action</option>
                                                <option value="medical">Medical</option>
                                                <option value="dental">Dental</option>
                                                <option value="vision">Vision</option>
                                                <!-- <option value="redirect">Redirect</option> -->
                                            </select>

                                            <!-- <input type="text" name="actions[0][value]" placeholder="Action Value" class="action-value"> -->
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <th><label for="rpc">Retirement Plan Code (rpc)</label></th>
                                <td>
                                    <input type="text" name="be_rpc" id="be_rpc" class="regular-text" placeholder="e.g. 01, 02, 03, 05…88">
                                    <p class="description">Enter retirement plan code</p>
                                </td>
                            </tr>
                            <tr>
                                <th><label for="bu">Bargaining Unit (bu)</label></th>
                                <td>
                                    <input type="text" name="be_bu" id="be_bu" class="regular-text" placeholder="e.g. NONE, AIAM0289, AIAM0701…ZIBT0856">
                                    <p class="description">Enter bargaining unit code</p>
                                </td>
                            </tr>
                            <tr>
                                <th><label for="hpc">Health Plan Code (hpc)</label></th>
                                <td>
                                    <input type="text" name="be_hpc" id="be_hpc" class="regular-text" placeholder="e.g. 01, 02, 03, 04, 05…TF">
                                    <p class="description">Enter health plan code</p>
                                </td>
                            </tr>
                            <tr>
                                <th><label for="div">Division Code (div)</label></th>
                                <td>
                                    <input type="text" name="be_division" id="be_division" class="regular-text" placeholder="e.g. PTL or PL">
                                    <p class="description">Enter division code</p>
                                </td>
                            </tr>
                            <tr>
                                <th><label for="pay">Payroll Name (pay)</label></th>
                                <td>
                                    <input type="text" name="be_pay" id="be_pay" class="regular-text" placeholder="e.g. PJ PTL & PL (Bi-Weekly)">
                                    <p class="description">Enter payroll name</p>
                                </td>
                            </tr>
                            <tr>
                                <th><label for="loc">Location Code (loc)</label></th>
                                <td>
                                    <input type="text" name="be_loc" id="be_loc" class="regular-text" placeholder="e.g. 0243, 0324, 1006…">
                                    <p class="description">Enter location code (first 4 digits)</p>
                                </td>
                            </tr>
                            <tr>
                                <th><label for="abb">Abbreviated Title (abb)</label></th>
                                <td>
                                    <input type="text" name="be_abb" id="be_abb" class="regular-text" placeholder="e.g. RENTAL REP">
                                    <p class="description">Enter abbreviated job title</p>
                                </td>
                            </tr>
                            <tr>
                                <th><label for="st">Work State (st)</label></th>
                                <td>
                                    <input type="text" name="be_st" id="be_st" class="regular-text" placeholder="e.g. AA, AE, AK, AL…WY">
                                    <p class="description">Enter work state code</p>
                                </td>
                            </tr>

                        </table>
                    </form>
                </div>
                <div class="benefits-modal-footer">
                    <button type="button" class="button button-primary" id="save-rule-btn">Save Rule</button>
                    <button type="button" class="button" id="cancel-rule-btn">Cancel</button>
                </div>
            </div>
        </div>
<?php
    }

    public function enqueue_styles()
    {
        // Enqueue Bootstrap CSS
        wp_enqueue_style(
            'bootstrap',
            'https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css',
            array(),
            '5.3.2'
        );

        // Enqueue DataTables Bootstrap CSS
        wp_enqueue_style(
            'datatables-bootstrap',
            'https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css',
            array('bootstrap'),
            '1.13.7'
        );

        // Enqueue DataTables Responsive CSS
        wp_enqueue_style(
            'datatables-responsive',
            'https://cdn.datatables.net/responsive/2.5.0/css/responsive.bootstrap5.min.css',
            array('datatables-bootstrap'),
            '2.5.0'
        );

        wp_enqueue_style(
            $this->plugin_name,
            BENEFITS_RULE_ENGINE_URL . 'assets/admin/admin.css',
            array('datatables-responsive'),
            $this->version
        );
    }

    public function enqueue_scripts()
    {
        // Enqueue Bootstrap JS
        wp_enqueue_script(
            'bootstrap-bundle',
            'https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js',
            array('jquery'),
            '5.3.2',
            true
        );

        // Enqueue DataTables JS
        wp_enqueue_script(
            'datatables',
            'https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js',
            array('jquery'),
            '1.13.7',
            true
        );

        // Enqueue DataTables Bootstrap JS
        wp_enqueue_script(
            'datatables-bootstrap',
            'https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js',
            array('datatables'),
            '1.13.7',
            true
        );

        // Enqueue DataTables Responsive JS
        wp_enqueue_script(
            'datatables-responsive',
            'https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js',
            array('datatables-bootstrap'),
            '2.5.0',
            true
        );

        // Enqueue DataTables Responsive Bootstrap JS
        wp_enqueue_script(
            'datatables-responsive-bootstrap',
            'https://cdn.datatables.net/responsive/2.5.0/js/responsive.bootstrap5.min.js',
            array('datatables-responsive'),
            '2.5.0',
            true
        );

        wp_enqueue_script(
            $this->plugin_name,
            BENEFITS_RULE_ENGINE_URL . 'assets/admin/admin.js',
            array('datatables-responsive-bootstrap'),
            $this->version,
            true
        );

        wp_localize_script($this->plugin_name, 'benefitsAdmin', array(
            'ajaxurl' => admin_url('admin-ajax.php'),
            'nonce' => wp_create_nonce('benefits_admin_nonce')
        ));
    }

    private function count_active_rules()
    {
        $db = new Benefits_Rule_DB();
        return count($db->get_by_status('active'));
    }

    private function count_templates()
    {
        $db = new Benefits_Template_DB();
        return count($db->get_all());
    }

    private function count_recent_logs()
    {
        $db = new Benefits_Log_DB();
        return count($db->get_recent(7));
    }
}
