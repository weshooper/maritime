$(document).ready(function() {
	$('a[rel="lightbox"]').lightBox({
		imageBlank:		'/images/lightbox/lightbox-blank.gif',
		imageLoading:	'/images/lightbox/lightbox-ico-loading.gif',
		imageBtnClose:	'/images/lightbox/lightbox-btn-close.gif',
		imageBtnPrev:	'/images/lightbox/lightbox-btn-prev.gif',
		imageBtnNext:	'/images/lightbox/lightbox-btn-next.gif'
	});

	$('table tr:odd').addClass('even');

	var $content		= $('div#content'),
		contentHeight	= $content.height(),
		menuHeight		= $('div#menu').height(),
		photosHeight	= $('div#photos').height(),
		maxHeight		= (menuHeight > photosHeight ? menuHeight : photosHeight);

	if (contentHeight < maxHeight) {
		$content.css('height', (contentHeight + (maxHeight - contentHeight)) + 'px');
	}
});