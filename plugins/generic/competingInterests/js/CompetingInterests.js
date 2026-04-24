$(document).ready(function () {
	let noneProvided = $('.none_provided').val();

	let competingInterestValElems = $('.competing_interests_key');
	let anyValueSet = false;
	competingInterestValElems.each(function() {
		if($(this).val() === "") {
			anyValueSet = true;
		}
	}, anyValueSet);

	competingInterestValElems.each(function() {
		let key = $(this).val();
		let compInt = $(`#competingInterests-competingInterests-control-${key.replace('@', '')}`);

		compInt.on('change', function () {
			setData(compInt.val(), key);
		});

		let timeout;
		compInt.on('keyup', function () {
			clearTimeout(timeout);
			timeout = setTimeout(function () {
				setData(compInt.val(), key);
			}, 500);
		});
	});

	function setData(val, key) {
		let competingInterestsNotRequired = $('.competing_interests_not_required').val();
		let primaryLocale = $('.primary_locale').val();
		let elem;

		if(val === "") {
			if (!competingInterestsNotRequired && key === primaryLocale && !anyValueSet) {
				let competingInterestsErrorMessage = $('.error_message').val();
				elem = $(`
					<div class="submissionWizard__reviewPanel__item__value">
						<div class="pkpNotification submissionWizard__reviewEmptyWarning pkpNotification--warning"><span aria-hidden="true" class="fa fa-exclamation-triangle pkpIcon--inline"></span>
							${competingInterestsErrorMessage}
						</div>
					</div>
				`);
			} else {
				elem = $(`
				<div class="submissionWizard__reviewPanel__item">
					<div class="submissionWizard__reviewPanel__item__value">
						${noneProvided}
					</div>
				</div>
			`);
			}
		} else {
			elem = $(`
				<div class="submissionWizard__reviewPanel__item">
					<div class="submissionWizard__reviewPanel__item__value">
						${val}
					</div>
				</div>
			`);
		}

		$(`.competingInterests-${key}`).html(elem);

		return true;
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
