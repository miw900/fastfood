(function ($) {
    "use strict";

    // Back to top button
    $(window).scroll(function () {
        if ($(this).scrollTop() > 200) {
            $(".back-to-top").fadeIn("slow");
        } else {
            $(".back-to-top").fadeOut("slow");
        }
    });
    $(".back-to-top").click(function () {
        $("html, body").animate({ scrollTop: 0 }, 1500, "easeInOutExpo");
        return false;
    });

    // Sticky Navbar
    $(window).scroll(function () {
        if ($(this).scrollTop() > 0) {
            $(".navbar").addClass("nav-sticky");
        } else {
            $(".navbar").removeClass("nav-sticky");
        }
    });

    // Dropdown on mouse hover
    $(document).ready(function () {
        function toggleNavbarMethod() {
            if ($(window).width() > 992) {
                $(".navbar .dropdown")
                    .on("mouseover", function () {
                        $(".dropdown-toggle", this).trigger("click");
                    })
                    .on("mouseout", function () {
                        $(".dropdown-toggle", this).trigger("click").blur();
                    });
            } else {
                $(".navbar .dropdown").off("mouseover").off("mouseout");
            }
        }
        toggleNavbarMethod();
        $(window).resize(toggleNavbarMethod);
    });

    // Main carousel
    $(".carousel .owl-carousel").owlCarousel({
        autoplay: true,
        animateOut: "fadeOut",
        animateIn: "fadeIn",
        items: 1,
        smartSpeed: 300,
        dots: false,
        loop: true,
        nav: false,
    });

    $(".owl-carousel").owlCarousel({
        autoplay: true,
        animateOut: "fadeOut",
        animateIn: "fadeIn",
        items: 1,
        smartSpeed: 300,
        dots: false,
        loop: true,
        nav: true,
    });


    // Modal Video
    $(document).ready(function () {
        var $videoSrc;
        $(".btn-play").click(function () {
            $videoSrc = $(this).data("src");
        });
        console.log($videoSrc);

        $("#videoModal").on("shown.bs.modal", function (e) {
            $("#video").attr(
                "src",
                $videoSrc + "?autoplay=1&amp;modestbranding=1&amp;showinfo=0"
            );
        });

        $("#videoModal").on("hide.bs.modal", function (e) {
            $("#video").attr("src", $videoSrc);
        });
    });

    // Date and time picker
    $("#date").datetimepicker({
        format: "L",
    });
    $("#time").datetimepicker({
        format: "LT",
    });

    // Related post carousel
    $(".related-slider").owlCarousel({
        autoplay: true,
        dots: false,
        loop: true,
        nav: true,
        navText: [
            '<i class="fa fa-angle-left" aria-hidden="true"></i>',
            '<i class="fa fa-angle-right" aria-hidden="true"></i>',
        ],
        responsive: {
            0: {
                items: 1,
            },
            576: {
                items: 1,
            },
            768: {
                items: 2,
            },
        },
    });

    <script>
                $.ajaxSetup({ headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') } });
            function addItem(menu_id, item, price) {
                $.post({{ route('menu.add') }}, { menu_id: menu_id, item: item, price: price, _token: '{{ csrf_token() }}' }, function(data) { 
                    console.log(data);
                    
                    updateTable(data); 
                });
            }

            function removeItem(menu_id) {
                $.post({{ route('menu.remove') }}, { menu_id: menu_id, _token: '{{ csrf_token() }}' }, function(data) {
                    console.log(data)
                    updateTable(data);
                });
            }

            function updateTable(order) {
                const tableBody = $('#orderTable tbody');
                tableBody.empty();
                let totalPrice = 0;

                $.each(order, function(item, details) {
                    tableBody.append(`
                        <tr>
                            <td>
                                <input type="hidden" name="items[${details.menu_id}][menu_id]" value="${details.menu_id}">
                                <input type="hidden" name="items[${details.menu_id}][name]" value="${details.name}">
                                ${details.name}
                            </td>
                            <td>
                                <input type="hidden" name="items[${details.menu_id}][price]" value="${details.price}">
                                ${details.price}
                            </td>
                            <td>
                                <input type="hidden" name="items[${details.menu_id}][quantity]" value="${details.quantity}">
                                ${details.quantity}
                            </td>
                            <td><button type="button" onclick="removeItem('${details.menu_id}')">Remove</button></td>
                        </tr>
                    `);
                    totalPrice += details.price * details.quantity;
                });

                $('#totalPrice').text(totalPrice);
            }


        </script>
})(jQuery);
