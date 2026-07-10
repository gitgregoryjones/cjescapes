(function ($) {
  $(document).on('click', '.cjescapes-select-image', function () {
    const $row = $(this).closest('td');
    const frame = wp.media({ title: 'Select image', multiple: false, library: { type: 'image' } });
    frame.on('select', function () {
      const image = frame.state().get('selection').first().toJSON();
      $row.find('.cjescapes-image-id').val(image.id);
      $row.find('.cjescapes-image-preview').html('<img src="' + image.url + '" alt="" style="max-width:220px;height:auto;">');
    });
    frame.open();
  });
  $(document).on('click', '.cjescapes-remove-image', function () {
    const $row = $(this).closest('td');
    $row.find('.cjescapes-image-id').val('');
    $row.find('.cjescapes-image-preview').empty();
  });
})(jQuery);
