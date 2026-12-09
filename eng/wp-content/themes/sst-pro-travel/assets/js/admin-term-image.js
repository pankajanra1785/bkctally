(function ($) {
	'use strict';
	var frame;

	function refreshRemove($wrap) {
		var id = $wrap.find('#sst_term_image_id').val();
		$wrap.find('.sst-term-remove-img').toggle(!!id);
	}

	$(document).on('click', '.sst-term-upload-img', function (e) {
		e.preventDefault();
		var $wrap = $(this).closest('.term-image-wrap');
		var $input = $wrap.find('#sst_term_image_id');
		var $prev = $wrap.find('#sst-term-image-preview');

		if (frame) {
			frame.open();
			return;
		}

		frame = wp.media({
			title: 'Select image',
			button: { text: 'Use this image' },
			multiple: false
		});

		frame.on('select', function () {
			var attachment = frame.state().get('selection').first().toJSON();
			$input.val(attachment.id);
			var url = attachment.sizes && attachment.sizes.thumbnail ? attachment.sizes.thumbnail.url : attachment.url;
			$prev.html('<img src="' + url + '" alt="" style="max-width:120px;height:auto;border-radius:6px;" />');
			refreshRemove($wrap);
		});

		frame.open();
	});

	$(document).on('click', '.sst-term-remove-img', function (e) {
		e.preventDefault();
		var $wrap = $(this).closest('.term-image-wrap');
		$wrap.find('#sst_term_image_id').val('');
		$wrap.find('#sst-term-image-preview').empty();
		refreshRemove($wrap);
	});
})(jQuery);
