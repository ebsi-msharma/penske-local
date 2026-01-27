/**
 * Rules Builder JavaScript
 * Dynamic rule UI for conditions and actions
 */

(function($) {
    'use strict';

    var RuleBuilder = {
        
        conditionCount: 0,
        actionCount: 0,
        
        init: function() {
            this.bindEvents();
            this.loadExistingData();
        },
        
        bindEvents: function() {
            $(document).on('click', '.add-condition', this.addCondition.bind(this));
            $(document).on('click', '.remove-condition', this.removeCondition.bind(this));
            $(document).on('click', '.add-action', this.addAction.bind(this));
            $(document).on('click', '.remove-action', this.removeAction.bind(this));
        },
        
        addCondition: function(e) {
            e.preventDefault();
            
            var html = `
                <div class="condition-row" data-condition-id="${this.conditionCount}">
                    <select name="conditions[${this.conditionCount}][field]" required>
                        <option value="">Select Field</option>
                        <option value="user.role">User Role</option>
                        <option value="user.department">Department</option>
                        <option value="user.location">Location</option>
                        <option value="meta.employee_id">Employee ID</option>
                        <option value="meta.hire_date">Hire Date</option>
                    </select>
                    
                    <select name="conditions[${this.conditionCount}][operator]" required>
                        <option value="equals">Equals</option>
                        <option value="not_equals">Not Equals</option>
                        <option value="greater_than">Greater Than</option>
                        <option value="less_than">Less Than</option>
                        <option value="contains">Contains</option>
                        <option value="in">In</option>
                    </select>
                    
                    <input type="text" name="conditions[${this.conditionCount}][value]" placeholder="Value" required>
                    
                    <button type="button" class="remove-condition">Remove</button>
                </div>
            `;
            
            $('#rule-conditions-builder').append(html);
            this.conditionCount++;
        },
        
        removeCondition: function(e) {
            e.preventDefault();
            $(e.target).closest('.condition-row').fadeOut(300, function() {
                $(this).remove();
            });
        },
        
        addAction: function(e) {
            e.preventDefault();
            
            var html = `
                <div class="action-row" data-action-id="${this.actionCount}">
                    <select name="actions[${this.actionCount}][type]" required>
                        <option value="">Select Action</option>
                        <option value="show_template">Show Template</option>
                        <option value="assign_benefit">Assign Benefit</option>
                        <option value="send_notification">Send Notification</option>
                        <option value="redirect">Redirect</option>
                    </select>
                    
                    <input type="text" name="actions[${this.actionCount}][value]" placeholder="Action Value" required>
                    
                    <button type="button" class="remove-action">Remove</button>
                </div>
            `;
            
            $('#rule-actions-builder').append(html);
            this.actionCount++;
        },
        
        removeAction: function(e) {
            e.preventDefault();
            $(e.target).closest('.action-row').fadeOut(300, function() {
                $(this).remove();
            });
        },
        
        loadExistingData: function() {
            // Load existing rule data if editing
            // This would be populated from PHP when editing
        }
    };

    $(document).ready(function() {
        if ($('#rule-conditions-builder').length || $('#rule-actions-builder').length) {
            RuleBuilder.init();
            
            // Add initial condition/action buttons
            if ($('#rule-conditions-builder').length && $('#rule-conditions-builder').children().length === 0) {
                $('#rule-conditions-builder').append('<button type="button" class="button add-condition">Add Condition</button>');
            }
            
            if ($('#rule-actions-builder').length && $('#rule-actions-builder').children().length === 0) {
                $('#rule-actions-builder').append('<button type="button" class="button add-action">Add Action</button>');
            }
        }
    });

})(jQuery);
