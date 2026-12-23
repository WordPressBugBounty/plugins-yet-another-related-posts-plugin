<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<script type='text/javascript'>
	jQuery(function($){
		$(document.body).on('click', '#yarpp-optin-button', function(){
			var row = $(this).closest('p'),
				buttons = row.find('.button');

			function failed() {
				buttons.removeAttr('disabled');
				$('<span id="yarpp-optin-error" role="alert"></span>')
					.text(<?php echo wp_json_encode( __( 'There is some error. Please refresh the page and try again!', 'yet-another-related-posts-plugin' ) ); ?>)
					.appendTo(row);
			}

			$('#yarpp-optin-error').remove();
			buttons.attr('disabled',true);
			$('#yarpp-optin').attr('checked', true);
			$.ajax({
				type:'POST',
				url : ajaxurl,
				data: {
					action: 'yarpp_optin_<?php echo $optinAction; ?>',
					'_ajax_nonce': $('#yarpp_optin-nonce').val()
				},
				success: function(resp){
					if (resp.trim() === 'ok') {
						yarppRedirectAdmin('ok');
					} else {
						failed();
					}
				},
				error: failed,
				dataType: 'text'
			});
		});
	});

	function yarppRedirectAdmin(resp){
		if (resp === 'ok'){
			window.location.href = 'options-general.php?page=yarpp';
		}
	}
</script>
