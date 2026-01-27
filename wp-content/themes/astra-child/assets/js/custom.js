// Accordion functionality
jQuery(document).ready(function($) {
    $('.accordion-header').on('click', function() {
        var accordion = $(this).closest('.accordion');
        
        // Toggle active class
        accordion.toggleClass('active');
        
        // Toggle content visibility
        var content = accordion.find('.accordion-content');
        content.slideToggle(300);
    });
});

 
