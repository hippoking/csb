     // Tooltips
     $(document).ready(function () {
         $('body').tooltip({
             selector: '[data-toggle="tooltip"]'
         });
     });

     // Popovers
     $(document).ready(function () {
         $('body').popover({
             selector: '[data-toggle="popover"]', trigger:'hover', placement:'right'
         });
     });

     // Left sidebar menu
     var Nav = function() {
         return {
             init: init,
             open: open
         };

         function init() {
             $('li.nav').each(function() {
                 var li, a, dropdown;
                 li = $(this);
                 a = li.find('a').eq(0);
                 dropdown = li.find('.sidebar-sub-nav');

                 if (dropdown.length > 0) {
                     a.append('<span class="sidebar-dropdown-arrow"></span>');
                     li.addClass('dropdown');
                     a.bind('click', navClick);
                 }
             });
             var active = $('li.nav.active');
             if (active.is('.dropdown')) {
                 var id = active.attr('id');
                 active.addClass('opened');
                 active.find('.sidebar-sub-nav').show();
             }
         }

         function open(id) {
             var el = $('#' + id),
                 sub = el.find('.sidebar-sub-nav');
             el.addClass('opened');
             sub.slideToggle();
         }

         function navClick(e) {
             e.preventDefault();
             var li = $(this).parents('li');
             if (li.is('.opened')) {
                 closeAll();
             } else {
                 closeAll();
                 li.addClass('opened').find('.sidebar-sub-nav').slideDown();
             }
         }

         function closeAll() {
             var subnav = $('.sidebar-sub-nav');
             subnav.slideUp().parents('li').removeClass('opened');
         }
     }();

     // Launch left sidebar menu function
     $(function() {
         Nav.init();
     });
