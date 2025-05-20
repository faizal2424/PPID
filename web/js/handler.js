$(document).on('click', '.openModal', function () {
    let modal = $('#modal');
    let title = $(this).data('title');
    modal.find('.modal-header h5').html(title);
    $('#modal').modal('show')
        .find('#modalContent')
        .load($(this).attr('value'));
});
