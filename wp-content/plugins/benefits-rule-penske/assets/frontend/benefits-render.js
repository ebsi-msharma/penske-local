/**
 * Frontend JavaScript
 * Benefits rendering and interaction
 */

(function($) {
    'use strict';

    var BenefitsRender = {
        
        init: function() {
            this.bindEvents();
        },
        
        bindEvents: function() {
            $(document).on('click', '.load-benefit-detail', this.loadBenefitDetail.bind(this));
            $(document).on('click', '.refresh-benefits', this.refreshBenefits.bind(this));
        },
        
        loadBenefitDetail: function(e) {
            e.preventDefault();
            
            var $button = $(e.currentTarget);
            var benefitType = $button.data('benefit-type');
            var $container = $button.closest('.benefit-card');
            
            $container.addClass('loading');
            
            $.ajax({
                url: benefitsFrontend.ajaxurl,
                type: 'POST',
                data: {
                    action: 'get_benefit_detail',
                    nonce: benefitsFrontend.nonce,
                    benefit_type: benefitType
                },
                success: function(response) {
                    if (response.success) {
                        $container.find('.benefit-card-body').html(response.data.content);
                    } else {
                        alert('Error loading benefit details.');
                    }
                    $container.removeClass('loading');
                },
                error: function() {
                    alert('An error occurred. Please try again.');
                    $container.removeClass('loading');
                }
            });
        },
        
        refreshBenefits: function(e) {
            e.preventDefault();
            
            var $button = $(e.currentTarget);
            $button.prop('disabled', true).text('Refreshing...');
            
            $.ajax({
                url: benefitsFrontend.ajaxurl,
                type: 'POST',
                data: {
                    action: 'refresh_benefits',
                    nonce: benefitsFrontend.nonce
                },
                success: function(response) {
                    if (response.success) {
                        location.reload();
                    } else {
                        alert('Error refreshing benefits.');
                        $button.prop('disabled', false).text('Refresh Benefits');
                    }
                },
                error: function() {
                    alert('An error occurred. Please try again.');
                    $button.prop('disabled', false).text('Refresh Benefits');
                }
            });
        },
        
        showLoading: function($container) {
            var loadingHtml = `
                <div class="benefits-loading">
                    <div class="spinner"></div>
                    <p>Loading benefits...</p>
                </div>
            `;
            $container.html(loadingHtml);
        },
        
        showError: function($container, message) {
            var errorHtml = `
                <div class="benefits-error">
                    <strong>Error:</strong> ${message}
                </div>
            `;
            $container.html(errorHtml);
        }
    };

    $(document).ready(function() {
        BenefitsRender.init();
    });

})(jQuery);
