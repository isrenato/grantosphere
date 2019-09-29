$(document).ready(function () {
    $('.js-remove').on('click', function () {
        $('.js-destroy').trigger('click');
        return false;
    })

    $('.js-image-link').on('click', function (e) {
        e.preventDefault();
        $(this).closest('.js-parent').find('input:file').trigger('click');
    })

    $(".js-thumbnail").change(function () {
        readImg(this);
    });

    if ($('.js-ch-multiple').length > 0) {
        $('.js-ch-multiple').chosen();
    }
})

function readImg(input) {
    if (input.files && input.files[0]) {
        var reader = new FileReader();
        reader.onload = function (e) {
            $(input).closest('.js-parent').find('img').attr('src', e.target.result);
        }
        reader.readAsDataURL(input.files[0]);
    }
}
