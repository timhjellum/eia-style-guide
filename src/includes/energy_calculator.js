const calculatorMethods = require('./calculatorMethods')

module.exports = function () {
	// select an element unique to this page
	const foodCalculator = document.getElementById('foodCalculator');

	// select document + window
	const calculatorDoc = foodCalculator.ownerDocument;

	calculatorDoc.addEventListener('click', function (event) {
		let matches;
		if (event.target.matches) {
			matches = event.target.matches('input[type=text]') || event.target.matches('button[type=reset]');
		} else {
			matches = event.target.msMatchesSelector('input[type=text]') || event.target.msMatchesSelector('button[type=reset]'); // IE Support
		}

		if (matches) {
			calculatorMethods.clearForm(event);
		}

	}, false);

	calculatorDoc.addEventListener('submit', function (event) {
		let matches;
		if (event.target.matches) {
			matches = event.target.matches('form');
		} else {
			matches = event.target.msMatchesSelector('form'); // IE Support
		}

		if (matches) {
			event.preventDefault()
			calculatorMethods.convertForm(event);
		}
	}, false);
}
