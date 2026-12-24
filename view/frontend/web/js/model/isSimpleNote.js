define(
    [
        'mage/translate',
        'Magento_Ui/js/model/messageList'
    ],
    function ($t, messageList) {
        'use strict';

        var simpleNoteValue = '';
        var validationMessage = $t('Please add your order notes.');

        return {
            setValue: function (value) {
                simpleNoteValue = (
                    value === null || value === undefined
                ) ? '' : String(value);
            },

            validate: function () {
                if (simpleNoteValue.trim() === '') {
                    messageList.addErrorMessage({
                        message: validationMessage
                    });

                    return false;
                }

                return true;
            }
        };
    }
);