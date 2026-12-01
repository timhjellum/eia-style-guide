const numeral = require('numeral');

exports.convertForm = function(form) {
    let firstValue = 0;
    let initialPosition = 0;
    let noEntries = true;
    // select all child elements of formSection
    const formChildren = form.target.children;

    for (let i = 1; i < 5; i++) {
        // Find first non-blank entry; if multiple entries, clearForm and return false
        if (
            formChildren[i].firstElementChild.value !== null &&
            formChildren[i].firstElementChild.value.length !== 0 &&
            noEntries
        ) {
            initialPosition = i;
            firstValue =
                formChildren[i].firstElementChild.value /
                determineFactor(i, formChildren);
            noEntries = false;
        } else if (formChildren[i].firstElementChild.value.length !== 0) {
            clearForm(form);
            return false;
        }
    }

    if (firstValue === 0) {
        clearForm(form);
        return false;
    }

    for (let j = 1; j < 5; j++) {
        if (j === initialPosition) {
            formChildren[j].firstElementChild.value = formatNumber(
                formChildren[j].firstElementChild.value
            );
        } else {
            formChildren[j].firstElementChild.value = calculateValue(
                firstValue,
                determineFactor(j, formChildren)
            );
        }
    }
    return true;
};

const calculateValue = (exports.calculateValue = function(firstValue, factor) {
    const valueToFormat = '' + firstValue * factor;
    return formatNumber(valueToFormat);
});

function formatNumber(valueToFormat) {
    // sceintific notation if >= 10 digits, regular digits with commas + decimal places otherwise
    return valueToFormat.length > 20 || +valueToFormat < 0.001
        ? numeral(valueToFormat).format('0,0e+0')
        : numeral(valueToFormat).format('0,0.[000]');
}

function determineFactor(position, formChildren) {
    // 1st inputs always / by 1, all other factors are value of hidden lastChild input tag
    return position === 1 ? 1 : formChildren[position].lastElementChild.value;
}

const clearForm = (exports.clearForm = function(form) {
    // select all child elements of formSection
    const formChildren = isFormSelector(form)
        ? form.target.children
        : form.target.parentElement.parentElement.children;

    //set all first inputs in that section to empty string
    for (let i = 1; i < 5; i++) {
        formChildren[i].firstElementChild.value = '';
    }
    return true;
});

function isFormSelector(event) {
    return event.target.matches
        ? event.target.matches('form')
        : event.target.msMatchesSelector('form');
}
