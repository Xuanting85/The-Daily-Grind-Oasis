$(document).ready(function () {
    current_url = location.href;
    $(".nav-link").each(function () {
        if ($(this).prop("href") === current_url) {
            $(this).parent().addClass("active");
        } else {
            $(this).parent().removeClass("active");
        }
    });

    $(".footer-links").each(function () {
        if ($(this).prop("href") === current_url) {
            $(this).addClass("active");
        } else {
            $(this).removeClass("active");
        }
    });
});