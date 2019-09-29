$(document).ready(function () {
    $('.js-remove').on('click', function () {
        $('.js-destroy').trigger('click');
        return false;
    })
})
