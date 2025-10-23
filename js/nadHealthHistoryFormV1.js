$(document).ready(function() {
    $(document).on('change', 'input[name="interested_areas[]"]', function () {
        let vals = $('input[name="interested_areas[]"]:checked').map(function () {
            return $(this).val();
        }).get();
        if (vals.includes('other')) {
            $('.interested_areas_other_div').removeClass('d-none');
        } else {
            $('.interested_areas_other_div').addClass('d-none');
            $('textarea[name="interested_areas_other"]').val('');
        }
    });
    $(document).on('change', 'input[name="use_nad_before[]"]', function () {
        if ($(this).val() == 'never' && $(this).is(':checked')) {
            $('input[name="use_nad_before[]"]').each(function () {
                if ($(this).val() != 'never' && $(this).is(':checked')) {
                    $(this).trigger('click');
                }
            });
            return;
        } else if ($(this).val() != 'never' && $(this).is(':checked')) {
            $('input[name="use_nad_before[]"][value="never"]:checked').trigger('click');
        }
    });
    $(document).on('change', 'select[name="saw_doctor_last_time"]', function () {
        if ($(this).val() == 'more_than_three_year') {
            $('.saw_doctor_last_time_acknowledge_div').removeClass('d-none');
        } else {
            $('.saw_doctor_last_time_acknowledge_div').addClass('d-none');
            $('input[name="saw_doctor_last_time_acknowledge[]"]:checked').trigger('click');
        }
    });
    $(document).on('change', 'input[name="kidney_describe_apply[]"]', function () {
        if ($(this).val() == 'no_problem' && $(this).is(':checked')) {
            $('input[name="kidney_describe_apply[]"]').each(function () {
                if ($(this).val() != 'no_problem' && $(this).is(':checked')) {
                    $(this).trigger('click');
                }
            });
            return;
        } else if ($(this).val() != 'no_problem' && $(this).is(':checked')) {
            $('input[name="kidney_describe_apply[]"][value="no_problem"]:checked').trigger('click');
        }
        let vals = $('input[name="kidney_describe_apply[]"]:checked').map(function () {
            return $(this).val();
        }).get();
        if (!vals.includes('no_problem') && vals.length > 0) { console.log("in ijj");
            $('.more_info_about_kidneys_div').removeClass('d-none');
            $('.more_info_about_kidneys_labs_result_div').removeClass('d-none');
        } else { console.log("in else ijj");
            $('.more_info_about_kidneys_div').addClass('d-none');
            $('input[name="more_info_about_kidneys[]"]:checked').trigger('click');
            $('.more_info_about_kidneys_labs_result_div').addClass('d-none');
            $(".more_info_about_kidneys_labs_result_img_div").addClass('d-none');
            //....new...
            $(".td11").addClass('d-none');
            $(".td22").addClass('d-none');

            $('select[name="more_info_about_kidneys_labs_result"]').val('');
        }
    });
    $(document).on('change', 'input[name="more_info_about_kidneys[]"]', function () {
        let vals = $('input[name="more_info_about_kidneys[]"]:checked').map(function () {
            return $(this).val();
        }).get();
        if (vals.includes('describe')) {
            $('.more_info_about_kidneys_describe_div').removeClass('d-none');
        } else {
            $('.more_info_about_kidneys_describe_div').addClass('d-none');
            $('textarea[name="more_info_about_kidneys_describe"]').val('');
        }
    });
    $(document).on('change', 'select[name="more_info_about_kidneys_labs_result"]', function () {
        if ($(this).val() == 'yes_upload') {
            $('.more_info_about_kidneys_labs_result_img_div').removeClass('d-none');
        } else {
            $('.more_info_about_kidneys_labs_result_img_div').addClass('d-none');
            $('.upload-label-filename').hide();
            $('.upload-label-span').show();
        }
    });
    let html_data = $('label[for="more_info_about_kidneys_labs_result_img_id"]').html();
    $(document).on('change', 'input[name="more_info_about_kidneys_labs_result_img"]', function () {
        $('#more_info_about_kidneys_labs_result_img_error').addClass('d-none');
        $('.more_info_about_kidneys_labs_result_img_div .clear').hide();
        let input = this;
        if (input.files && input.files[0]) {
            var reader = new FileReader();
            var regex = /^([a-zA-Z0-9\s_\\.\-:])+(.jpg|.jpeg|.png|.gif)$/;
            if (regex.test(input.files[0].type)) {
                let filename = input.files[0].name;
                reader.onload = function (e) {
                    $('label[for="more_info_about_kidneys_labs_result_img_id"]').html(filename.toUpperCase());
                    $('.upload-label-span').hide();
                    console.log()
                    $('#previewHolder').removeClass('d-none').attr('src', e.target.result);
                    $('.more_info_about_kidneys_labs_result_img_div .clear').show();
                }
                reader.readAsDataURL(input.files[0]);
            } else {
                $('#more_info_about_kidneys_labs_result_img_error').removeClass('d-none').html('invalid file type, field accepts only jpg, jpeg and png files');
                return;
            }
        } else {
            $('#previewHolder').addClass('d-none').attr('src', '');
            $('.more_info_about_kidneys_labs_result_img_div .clear').hide();
        }
    });
    $(document).on('click', '.more_info_about_kidneys_labs_result_img_image_select', function () {
        $('input[name="more_info_about_kidneys_labs_result_img"]').click();
    });
    $(document).on('click', '.more_info_about_kidneys_labs_result_img_div .clear', function () {
        $('#previewHolder').addClass('d-none');
        $('label[for="more_info_about_kidneys_labs_result_img_id"]').html(html_data);
        $('.upload-label-filename').hide();
        $('.upload-label-span').show();
        $('.more_info_about_kidneys_labs_result_img_div .clear').hide();
        $('input[name="more_info_about_kidneys_labs_result_img"]').val('');
    });
    $(document).on('change', 'select[name="about_liver"]', function () {
        if ($(this).val() == 'other') {
            $('.about_liver_other_div').removeClass('d-none');
        } else {
            $('.about_liver_other_div').addClass('d-none');
            $('textarea[name="about_liver_other"]').val('');
        }
    });
    $(document).on('change', 'input[name="medical_problems[]"]', function () {
        if ($(this).val() == 'none' && $(this).is(':checked')) {
            $('input[name="medical_problems[]"]').each(function () {
                if ($(this).val() != 'none' && $(this).is(':checked')) {
                    $(this).trigger('click');
                }
            });
            return;
        } else if ($(this).val() != 'none' && $(this).is(':checked')) {
            $('input[name="medical_problems[]"][value="none"]:checked').trigger('click');
        }
        let vals = $('input[name="medical_problems[]"]:checked').map(function () {
            return $(this).val();
        }).get();
        if (vals.includes('thyroid')) {
            $('.medical_problems_thyroid_div').removeClass('d-none');
        } else {
            $('.medical_problems_thyroid_div').addClass('d-none');
            $('input[name="medical_problems_thyroid[]"]:checked').trigger('click');
        }
    });
    $(document).on('change', 'input[name="medical_problems_thyroid[]"]', function () {
        let vals = $('input[name="medical_problems_thyroid[]"]:checked').map(function () {
            return $(this).val();
        }).get();
        if (vals.includes('other')) {
            $('.medical_problems_thyroid_other_div').removeClass('d-none');
        } else {
            $('.medical_problems_thyroid_other_div').addClass('d-none');
            $('textarea[name="medical_problems_thyroid_other"]').val('');
        }
    });
    $(document).on('change', 'select[name="taking_medications"]', function () {
        if ($(this).val() == 'yes') {
            $('.taking_medications_details_div').removeClass('d-none');
        } else {
            $('.taking_medications_details_div').addClass('d-none');
            $('textarea[name="taking_medications_details"]').val('');
        }
    });
    $(document).on('change', 'select[name="allergies"]', function () {
        if ($(this).val() == 'yes') {
            $('.allergies_details_div').removeClass('d-none');
        } else {
            $('.allergies_details_div').addClass('d-none');
            $('textarea[name="allergies_details"]').val('');
        }
    });
});