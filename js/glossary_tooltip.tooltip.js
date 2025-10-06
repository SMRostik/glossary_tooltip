
(function ($, Drupal, once) {
  Drupal.behaviors.glossaryTooltip = {
    attach: function (context, settings) {
      //   $('.glossary-word', context).once('glossaryTooltip').each(function () {
      //     var $word = $(this);
      once('glossaryTooltip', '.glossary-word', context).forEach(function (el) {
        var $word = $(el);

        $word.tooltip({
          items: '.glossary-word',
        //   content: function () {
        //     return $(this).data('tooltip');
        //   },
          content: function () {
            var $el  = $(this);
            var text = $el.data('definition-short') || '';
            var url  = $el.data('url') || '#';

            var $wrap = $('<div class="glossary-tooltip-content"></div>');
            $('<div class="glossary-tooltip-text"></div>').text(text).appendTo($wrap);
            var $actions = $('<div class="glossary-tooltip-actions"></div>').appendTo($wrap);
            $('<a class="glossary-tooltip-more" target="_blank" rel="noopener"></a>')
              .attr('href', url)
              .text('See more')
              .appendTo($actions);

            return $wrap;
          },
          position: {
            my: 'center bottom-20',
            at: 'center top',
            using: function (position, feedback) {
              $(this).css(position);
              $('<div>')
              .addClass('arrow')
              .addClass(feedback.vertical)
              .addClass(feedback.horizontal)
              .appendTo(this);
            }
          },
          show: null,
          hide: true,
          open: function (event, ui) {
            ui.tooltip.on('mouseenter', function () {
                console.log('mouseenter tooltip');
              $(this).stop(true).fadeTo(200, 1); 
            });

            ui.tooltip.on('mouseleave', function () {
                console.log('mouseleave tooltip');
              $(this).fadeOut(200, function () {
                $(this).remove();
              });
            });
          },
          close: function (event, ui) {
            if ($(event.toElement).closest('.ui-tooltip').length) {
              event.preventDefault();
            }
          }
        });
      });
    }
  };
})(jQuery, Drupal, once);

