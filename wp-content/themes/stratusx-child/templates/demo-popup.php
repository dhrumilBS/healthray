<?php
/**
 * Header "Book a Demo" popup (#hrDemoPopup) with the NEW LEAD FORM.
 * Printed by templates/footer.php only on pages whose own popup (#myPopup) holds another form
 * (solution pages, hospital billing, medical college ...). js/script.js (initDemoPopup) opens it from
 * [data-hr-popup="hrDemoPopup"] buttons; elsewhere those buttons open #myPopup. Styles: css/popup.css.
 */
?>
<div class="hr-demo-bg" id="hrDemoPopupBg" hidden></div>
<div class="hr-demo-popup" id="hrDemoPopup" role="dialog" aria-modal="true" aria-labelledby="hrDemoPopupTitle" tabindex="-1" hidden>
	<button type="button" class="hr-demo-close" id="closePopup-demo" aria-label="Close">
		<svg width="24" height="24" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><path d="M19.1723 6.4219C19.6129 5.98127 19.6129 5.26877 19.1723 4.83284C18.7316 4.3969 18.0191 4.39221 17.5832 4.83284L12.0051 10.411L6.42227 4.82815C5.98164 4.38752 5.26914 4.38752 4.8332 4.82815C4.39727 5.26877 4.39258 5.98127 4.8332 6.41721L10.4113 11.9953L4.82852 17.5781C4.38789 18.0188 4.38789 18.7313 4.82852 19.1672C5.26914 19.6031 5.98164 19.6078 6.41758 19.1672L11.9957 13.5891L17.5785 19.1719C18.0191 19.6125 18.7316 19.6125 19.1676 19.1719C19.6035 18.7313 19.6082 18.0188 19.1676 17.5828L13.5895 12.0047L19.1723 6.4219Z"/></svg>
	</button>
	<div class="widget-heading">
		<p class="heading-title" id="hrDemoPopupTitle">Book a free demo</p>
		<p class="description-text">In a 30-minute video call, we show you the software for your hospital, clinic, lab or pharmacy. The demo is free.</p>
	</div>
	<?php echo do_shortcode('[contact-form-7 id="9a13f7a" title="NEW LEAD FORM"]'); ?>
</div>
