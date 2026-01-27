(function($) {
    'use strict';

    $(document).ready(function() {
        
        // Initialize DataTables with responsive Bootstrap styling
        if ($('#rules-datatable').length && $('#rules-datatable').data('has-rules')) {
            $('#rules-datatable').DataTable({
                responsive: true,
                pageLength: 10,
                order: [[11, 'desc']], // Sort by Created Date column
                columnDefs: [
                    { 
                        orderable: false, 
                        targets: -1, // Disable sorting on Actions column (last column)
                        className: 'text-center'
                    },
                    {
                        responsivePriority: 1,
                        targets: 0 // Rule Name always visible
                    },
                    {
                        responsivePriority: 2,
                        targets: -1 // Actions always visible
                    }
                ],
                language: {
                    search: 'Search Rules:',
                    lengthMenu: 'Show _MENU_ rules per page',
                    info: 'Showing _START_ to _END_ of _TOTAL_ rules',
                    infoEmpty: 'No rules available',
                    infoFiltered: '(filtered from _MAX_ total rules)',
                    zeroRecords: 'No matching rules found'
                }
            });
        }
        
        // Modal functionality
        $('#open-add-rule-modal').on('click', function() {
            $('#add-rule-modal').fadeIn(300);
            $('body').css('overflow', 'hidden');
        });
        
        $('#close-add-rule-modal, #cancel-rule-btn, .benefits-modal-overlay').on('click', function() {
            $('#add-rule-modal').fadeOut(300);
            $('body').css('overflow', 'auto');
            $('#add-rule-form')[0].reset();
        });
        
        // Add condition in modal
        var conditionCount = 1;
        $('.add-condition-modal').on('click', function(e) {
            e.preventDefault();
            
            var html = `
                <div class="condition-row">
                    <select name="conditions[${conditionCount}][field]" class="condition-field">
                        <option value="">Select Field</option>
                        <option value="rpc">rpc - Retirement Plan Code (e.g. 01, 02, 03, 05…88)</option>
                        <option value="bu">bu - Bargaining Unit (e.g. NONE, AIAM0289, AIAM0701…ZIBT0856)</option>
                        <option value="hpc">hpc - Health Plan Code (e.g. 01, 02, 03, 04, 05…TF)</option>
                        <option value="div">div - Division Code (e.g. PTL or PL)</option>
                        <option value="pay">pay - Payroll Name (e.g. PJ PTL & PL (Bi-Weekly))</option>
                        <option value="loc">loc - Location Code (e.g. 0243, 0324, 1006…)</option>
                        <option value="abb">abb - Abbreviated Title (e.g. RENTAL REP)</option>
                        <option value="st">st - Work State (e.g. AA, AE, AK, AL…WY)</option>
                    </select>
                    
                    <select name="conditions[${conditionCount}][operator]" class="condition-operator">
                        <option value="equals">Equals</option>
                        <option value="not_equals">Not Equals</option>
                        <option value="greater_than">Greater Than</option>
                        <option value="less_than">Less Than</option>
                        <option value="contains">Contains</option>
                        <option value="in">In</option>
                    </select>
                    
                    <input type="text" name="conditions[${conditionCount}][value]" placeholder="Value" class="condition-value">
                    
                    <button type="button" class="remove-condition-modal">Remove</button>
                </div>
            `;
            
            $('#modal-rule-conditions').append(html);
            conditionCount++;
        });
        
        // Remove condition in modal
        $(document).on('click', '.remove-condition-modal', function(e) {
            e.preventDefault();
            $(this).closest('.condition-row').fadeOut(300, function() {
                $(this).remove();
            });
        });
        
        // Add action in modal
        var actionCount = 1;
        $('.add-action-modal').on('click', function(e) {
            e.preventDefault();
            
            var html = `
                <div class="action-row">
                    <select name="actions[${actionCount}][type]" class="action-type">
                        <option value="">Select Action</option>
                        <option value="show_template">Show Template</option>
                        <option value="assign_benefit">Assign Benefit</option>
                        <option value="send_notification">Send Notification</option>
                        <option value="redirect">Redirect</option>
                    </select>
                    
                    <input type="text" name="actions[${actionCount}][value]" placeholder="Action Value" class="action-value">
                    
                    <button type="button" class="remove-action-modal">Remove</button>
                </div>
            `;
            
            $('#modal-rule-actions').append(html);
            actionCount++;
        });
        
        // Remove action in modal
        $(document).on('click', '.remove-action-modal', function(e) {
            e.preventDefault();
            $(this).closest('.action-row').fadeOut(300, function() {
                $(this).remove();
            });
        });
        
        // Save rule from modal
        $('#save-rule-btn').on('click', function() {
            var $btn = $(this);
            var $form = $('#add-rule-form');
            
            // Basic validation
            if (!$('#rule_name').val()) {
                alert('Please enter a rule name');
                return;
            }
            
            $btn.prop('disabled', true).text('Saving...');
            
            var formData = $form.serialize();
            formData += '&action=save_benefit_rule&nonce=' + benefitsAdmin.nonce;
            
            $.ajax({
                url: benefitsAdmin.ajaxurl,
                type: 'POST',
                data: formData,
                success: function(response) {
                    if (response.success) {
                        alert('Rule saved successfully!');
                        $('#add-rule-modal').fadeOut(300);
                        $('body').css('overflow', 'auto');
                        $form[0].reset();
                        location.reload();
                    } else {
                        alert('Error: ' + (response.data || 'Unknown error'));
                    }
                    $btn.prop('disabled', false).text('Save Rule');
                },
                error: function() {
                    alert('An error occurred. Please try again.');
                    $btn.prop('disabled', false).text('Save Rule');
                }
            });
        });
        
        // Edit rule handler
        $(document).on('click', '.edit-rule', function(e) {
            e.preventDefault();
            
            var ruleId = $(this).data('id');
            
            // You can open the modal with pre-filled data or redirect to edit page
            // For now, let's redirect to the edit page
            window.location.href = 'admin.php?page=benefits-rules&action=edit&id=' + ruleId;
        });
        
        // Delete rule handler
        $(document).on('click', '.delete-rule', function(e) {
            e.preventDefault();
            
            if (!confirm('Are you sure you want to delete this rule?')) {
                return;
            }
            
            var ruleId = $(this).data('id');
            var row = $(this).closest('tr');
            var table = $('#rules-datatable').DataTable();
            
            $.ajax({
                url: benefitsAdmin.ajaxurl,
                type: 'POST',
                data: {
                    action: 'delete_benefit_rule',
                    nonce: benefitsAdmin.nonce,
                    rule_id: ruleId
                },
                success: function(response) {
                    if (response.success) {
                        // Remove from DataTable
                        table.row(row).remove().draw();
                        alert('Rule deleted successfully!');
                    } else {
                        alert('Error: ' + response.data);
                    }
                },
                error: function() {
                    alert('An error occurred. Please try again.');
                }
            });
        });
        
        // Delete template handler
        $('.delete-template').on('click', function(e) {
            e.preventDefault();
            
            if (!confirm('Are you sure you want to delete this template?')) {
                return;
            }
            
            var templateId = $(this).data('id');
            var row = $(this).closest('tr');
            
            $.ajax({
                url: benefitsAdmin.ajaxurl,
                type: 'POST',
                data: {
                    action: 'delete_benefit_template',
                    nonce: benefitsAdmin.nonce,
                    template_id: templateId
                },
                success: function(response) {
                    if (response.success) {
                        row.fadeOut(400, function() {
                            $(this).remove();
                        });
                    } else {
                        alert('Error: ' + response.data);
                    }
                },
                error: function() {
                    alert('An error occurred. Please try again.');
                }
            });
        });
        
        // Rule form submission
        $('#benefits-rule-form').on('submit', function(e) {
            e.preventDefault();
            
            var formData = $(this).serialize();
            formData += '&action=save_benefit_rule&nonce=' + benefitsAdmin.nonce;
            
            $.ajax({
                url: benefitsAdmin.ajaxurl,
                type: 'POST',
                data: formData,
                success: function(response) {
                    if (response.success) {
                        alert('Rule saved successfully!');
                        window.location.href = 'admin.php?page=benefits-rules';
                    } else {
                        alert('Error: ' + response.data);
                    }
                },
                error: function() {
                    alert('An error occurred. Please try again.');
                }
            });
        });
        
        // Token insertion in template editor
        $('.token-list li').on('click', function() {
            var token = $(this).text();
            
            // Insert token into WordPress editor
            if (typeof tinymce !== 'undefined') {
                var editor = tinymce.get('template_content');
                if (editor && !editor.isHidden()) {
                    editor.insertContent(token);
                } else {
                    insertAtCursor($('#template_content')[0], token);
                }
            } else {
                insertAtCursor($('#template_content')[0], token);
            }
        });
        
        function insertAtCursor(field, text) {
            if (field.selectionStart || field.selectionStart === 0) {
                var startPos = field.selectionStart;
                var endPos = field.selectionEnd;
                field.value = field.value.substring(0, startPos) + text + field.value.substring(endPos, field.value.length);
                field.selectionStart = startPos + text.length;
                field.selectionEnd = startPos + text.length;
            } else {
                field.value += text;
            }
        }
        
    });

})(jQuery);
