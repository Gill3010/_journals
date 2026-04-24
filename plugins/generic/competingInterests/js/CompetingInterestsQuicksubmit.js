$(document).ready(function () {
	let newTextarea = $(`
		<div id="modals-container">
			<div aria-expanded="true" data-modal="ensureAnonymousReview" class="v--modal-overlay scrollable popup-overlay">
				<div class="v--modal-background-click">
				    <div class="v--modal-top-right"></div>
					<div role="dialog" aria-modal="true" class="v--modal-box v--modal v--modal-dialog" style="top: 0px; left: 164px; width: 600px; height: auto;">
						<div class="modal modal--dialog">
							<span tabindex="0"></span>
							<div>
								<div class="modal__header">
									<h2 class="modal__title">${competingInterestsData.competingInterestsPolicyTitle}</h2>
									<button class="modal__closeButton">
										<span aria-hidden="true" class="close">×</span><span class="-screenReader">Close</span>
									</button>
								</div>
								<div class="modal__content popup-content">
									<div>${competingInterestsData.competingInterestsPolicy}</div>
									<div class="modal__footer">
									<button class="pkpButton close"> ${competingInterestsData.ok} </button>
								</div>
							</div>
						<span tabindex="0"></span>
						</div>
				  	</div>
				</div>
			</div>
		</div>
		<div class="section-override">
			<label id="competing_interests_title" for="competingInterests">${competingInterestsData.competingInterestsTitle}</label>
			<p class="pkp_help">${competingInterestsData.competingInterestsHelp}</p>
			<textarea
				id="competingInterests"
				name="competingInterests">${competingInterestsData.competingInterests}</textarea>
		</div>`);

	$('#tagitFields').append(newTextarea);

	if(competingInterestsData.competingInterestsRequired) {
		let required = $(`<span class="req">*</span>`);
		$('#competing_interests_title').append(required);
		$('#competingInterests').attr('required', true);
	}

	$(document).on('click', '#cipolicy-btn', function() {
		$(".popup-overlay, .popup-content").addClass("active");
	});

	$(document).on('click', '.close, .popup-overlay', function(e) {
		$(".popup-overlay, .popup-content").removeClass("active");
		e.preventDefault();
		e.stopPropagation();
	});
});
