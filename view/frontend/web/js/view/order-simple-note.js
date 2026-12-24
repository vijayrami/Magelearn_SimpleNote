define(
    [
        'uiComponent',
        'Magelearn_SimpleNote/js/action/save-order-simple-note',
        'Magelearn_SimpleNote/js/model/isSimpleNote'
    ],
    function (Component, saveOrderSimpleNote, simpleNoteValidation) {
        'use strict';

        return Component.extend({
            defaults: {
                template: 'Magelearn_SimpleNote/order_simple_note',
                simpleNote: ''
            },

            initObservable: function () {
                this._super().observe(['simpleNote']);

                simpleNoteValidation.setValue(this.simpleNote());

                this.simpleNote.subscribe(function (value) {
                    simpleNoteValidation.setValue(value);
                });

                return this;
            },

            saveSimpleNote: function () {
                return saveOrderSimpleNote.save(this.simpleNote());
            }
        });
    }
);
