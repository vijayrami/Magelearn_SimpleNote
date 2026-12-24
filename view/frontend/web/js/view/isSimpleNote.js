define(
    [
        'uiComponent',
        'Magento_Checkout/js/model/payment/additional-validators',
        'Magelearn_SimpleNote/js/model/isSimpleNote'
    ],
    function (Component, additionalValidators, simpleNoteValidation) {
        'use strict';

        var validatorRegistered = false;

        if (!validatorRegistered) {
            additionalValidators.registerValidator(simpleNoteValidation);
            validatorRegistered = true;
        }

        return Component.extend({});
    }
);
