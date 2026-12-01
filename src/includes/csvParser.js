module.exports = function (csv) {
    var output = [];

    function parseField(remainingText) {
        var ret = {
            remainingText: "",
            field: "",
            endOfLine: false
        },
            fieldParsed = false,
            i = 0,
            startsWithQuote = remainingText[0] === "\"";

        if (startsWithQuote) {
            i++;
        }

        while (!fieldParsed && i < remainingText.length) {
            if (remainingText[i] === "\"" && !startsWithQuote) {
                // Invalid format
                throw 'Invalid format. Fields not surrounded by double-quotes cannot contain double-quotes';
            }
            else if (startsWithQuote && remainingText[i] === "\"") {
                if (i === (remainingText.length - 1) || remainingText[i + 1] === "\n" || (remainingText[i + 1] === "\r" && remainingText[i + 2] === "\n")) {
                    // end of row or file
                    ret.endOfLine = true;
                    fieldParsed = true;
                    if ((remainingText[i + 1] === "\r" && remainingText[i + 2] === "\n")) {
                        i++;
                    }
                    i++;
                }
                else if (remainingText[i + 1] === "\"") {
                    // Handle escaped double-quotes
                    ret.field += "\"";
                    i++;
                }
                else if (remainingText[i + 1] === ",") {
                    // end of field
                    fieldParsed = true;
                    i++;
                }
                else {
                    // Invalid format
                    throw 'Invalid format. Unescaped double-quote detected.';
                }
            }
            else if (!startsWithQuote && remainingText[i] === ",") {
                // end of field, not enclosed by quotes
                fieldParsed = true;
            }
            else if (!startsWithQuote && (remainingText[i] === "\n" || (remainingText[i] === "\r" && remainingText[i + 1] === "\n"))) {
                // end of row, not enclosed by quotes
                ret.endOfLine = true;
                if ((remainingText[i] === "\r" && remainingText[i + 1] === "\n")) {
                    i++;
                }
                fieldParsed = true;
            }
            else {
                // nothing special
                ret.field += remainingText[i];
            }

            i++;
        }
        ret.remainingText = remainingText.substr(i);
        return ret;
    }

    var remainingCSV = csv, parsedField;

    output.push([]);

    while (remainingCSV.length > 0) {
        parsedField = parseField(remainingCSV);

        output[output.length - 1].push(parsedField.field);

        if (parsedField.endOfLine) {
            output.push([]);
        }
        remainingCSV = parsedField.remainingText;
    }

    return output;
};