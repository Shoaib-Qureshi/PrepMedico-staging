(function ($) {
	"use strict";

	const shareButton = document.querySelector('.share-button');
	const shareDialog = document.querySelector('.share-dialog');
	const closeButton = document.querySelector('.close-button');

	if(shareButton) {
		shareButton.addEventListener('click', event => {
			if (navigator.share) {

				const title = document.querySelector('.windows-share-title').innerHTML;
				const permalink = document.querySelector('.windows-share-permalink').innerHTML;

				navigator.share({
					title: title,
					url: permalink
				}).then(() => {
					console.log('Thanks for sharing!');
				})
					.catch(console.error);
			} else {
				shareDialog.classList.add('is-open');
			}
		});
	}
	if(closeButton) {
		closeButton.addEventListener('click', event => {
			shareDialog.classList.remove('is-open');
		});
	}

})(jQuery);