/* ZENVAN — panel: selector de fotos (galerías) y de PDF con la biblioteca de medios de WordPress */
jQuery(function ($) {
  // ---- Galerías: agregar, quitar y ordenar arrastrando ----
  function sync($gal) {
    var ids = $gal.find('.zv-gal-list li').map(function () { return $(this).data('id'); }).get();
    $gal.find('.zv-gal-input').val(ids.join(','));
  }

  $('.zv-gal-list').sortable({
    items: 'li',
    tolerance: 'pointer',
    placeholder: 'zv-gal-placeholder',
    update: function () { sync($(this).closest('.zv-gal')); }
  });

  $(document).on('click', '.zv-gal-remove', function () {
    var $gal = $(this).closest('.zv-gal');
    $(this).closest('li').remove();
    sync($gal);
  });

  $(document).on('click', '.zv-gal-add', function (e) {
    e.preventDefault();
    var $gal = $(this).closest('.zv-gal');
    var actuales = $gal.find('.zv-gal-input').val().split(',').filter(Boolean).map(Number);
    var frame = wp.media({
      title: 'Elige las fotos',
      button: { text: 'Usar estas fotos' },
      library: { type: 'image' },
      multiple: 'add'
    });
    // Al abrir, las fotos que ya están quedan marcadas
    frame.on('open', function () {
      var sel = frame.state().get('selection');
      actuales.forEach(function (id) {
        var a = wp.media.attachment(id);
        a.fetch();
        sel.add(a);
      });
    });
    frame.on('select', function () {
      var $list = $gal.find('.zv-gal-list').empty();
      frame.state().get('selection').each(function (a) {
        var data = a.toJSON();
        var src = (data.sizes && (data.sizes.thumbnail || data.sizes.medium || data.sizes.full)) ? (data.sizes.thumbnail || data.sizes.medium || data.sizes.full).url : data.url;
        $('<li>').attr('data-id', data.id).data('id', data.id)
          .append($('<img alt="">').attr('src', src))
          .append('<button type="button" class="zv-gal-remove" aria-label="Quitar foto">×</button>')
          .appendTo($list);
      });
      sync($gal);
    });
    frame.open();
  });

  // ---- Archivo PDF ----
  $(document).on('click', '.zv-file-pick', function (e) {
    e.preventDefault();
    var $box = $(this).closest('.zv-file');
    var frame = wp.media({
      title: 'Elige la ficha técnica (PDF)',
      button: { text: 'Usar este PDF' },
      library: { type: 'application/pdf' },
      multiple: false
    });
    frame.on('select', function () {
      var a = frame.state().get('selection').first().toJSON();
      $box.find('.zv-file-input').val(a.id);
      $box.find('.zv-file-name').text(a.filename || a.title);
      $box.find('.zv-file-clear').prop('hidden', false);
    });
    frame.open();
  });

  $(document).on('click', '.zv-file-clear', function () {
    var $box = $(this).closest('.zv-file');
    $box.find('.zv-file-input').val('');
    $box.find('.zv-file-name').text('Sin PDF');
    $(this).prop('hidden', true);
  });
});
