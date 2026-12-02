$(document).ready(function () {
    $('#nama').on('input', function () {
        $('#previewNama').text($(this).val().trim() || '-');
    });
});