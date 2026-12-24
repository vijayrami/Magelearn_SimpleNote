define(
    [
        'jquery',
        'Magento_Checkout/js/model/quote',
        'Magento_Checkout/js/model/url-builder',
        'Magento_Checkout/js/model/error-processor',
        'mage/url'
    ],
    function ($, quote, urlBuilder, errorProcessor, urlFormatter) {
        'use strict';

        return {
            /**
             * Save the simple note to the quote.
             *
             * @param {String} simpleNote
             * @returns {Object}
             */
            save: function (simpleNote) {
                var quoteId = quote.getQuoteId();
                var url = urlBuilder.createUrl(
                    '/carts/mine/set-simple-note',
                    {}
                );

                var payload = {
                    cartId: quoteId,
                    simpleNote: {
                        simpleNote: simpleNote == null ? '' : String(simpleNote)
                    }
                };

                var request = $.ajax({
                    url: urlFormatter.build(url),
                    data: JSON.stringify(payload),
                    global: false,
                    contentType: 'application/json',
                    type: 'PUT'
                });

                request.fail(function (response) {
                    errorProcessor.process(response);
                });

                return request;
            }
        };
    }
);
