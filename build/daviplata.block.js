(() => {
    "use strict";
    const e = window.React,
        t = window.wc.wcBlocksRegistry,
        o = window.wc.wcSettings,
        a = window.wp.element,
        c = window.wp.htmlEntities,
        n = "cuspay_blocks_update_cart";
    var r;
    const m = "mp_checkout_blocks", d = "woo-cuspay-daviplata",
        i = (0, o.getSetting)("woo-cuspay-daviplata_data", {}),
        p = "DaviPlata",
        u = t => {
            (e => {
                const {extensionCartUpdate: t} = wc.blocksCheckout, {
                    eventRegistration: o,
                    emitResponse: c
                } = e, {onPaymentSetup: r, onCheckoutSuccess: i, onCheckoutFail: p} = o;
                (0, a.useEffect)((() => {
                    ((e, t) => {
                        e({namespace: n, data: {action: "add", gateway: t}})
                    })(t, d);
                    const e = r((() => ({type: c.responseTypes.SUCCESS})));
                    return () => (((e, t) => {
                        e({namespace: n, data: {action: "remove", gateway: t}})
                    })(t, d), e())
                }), [r]), (0, a.useEffect)((() => {
                    const e = i((async e => {
                        const t = e.processingResponse;
                        return {
                            type: c.responseTypes.SUCCESS,
                            messageContext: c.noticeContexts.PAYMENTS,
                            message: t.paymentDetails.message
                        }
                    }));
                    return () => e()
                }), [i]), (0, a.useEffect)((() => {
                    const e = p((e => {
                        const t = e.processingResponse;
                        return {
                            type: c.responseTypes.FAIL,
                            messageContext: c.noticeContexts.PAYMENTS,
                            message: t.paymentDetails.message
                        }
                    }));
                    return () => e()
                }), [p])
            })(t);
            const M = (0, a.useRef)(null),
                {eventRegistration: o, emitResponse: c} = t,
                {onPaymentSetup: r} = o,
                p = ["address_city", "address_federal_unit", "address_zip_code", "address_street_name", "address_street_number", "address_neighborhood", "address_complement"];
            return (0, a.useEffect)((() => {
                const e = r((async () => {
                    var e;
                    const daviplataName = document.getElementsByName('cuspay_daviplata[name]')[0]??document.getElementsByName('cuspay_daviplata[nameError]')[0];
                    const daviplataContentName = daviplataName.value;
                    const nameHelpers =  document.querySelector('input-helper-cuspay').querySelector("div");
                    const verifyName = (nameElement) => {
                        if (nameElement === '') {
                            document.querySelector('input-name-cuspay').querySelector(".ep-input").classList.add("ep-error");
                            nameHelpers.style.display = 'flex';
                        }
                    }
                    const daviplataContentEmail = document.getElementsByName('cuspay_daviplata[email]')[0].value;
                    const emailHelpers =  document.querySelector('input-email-cuspay').querySelector("input-helper-cuspay").querySelector("div");
                    const verifyEmail = (emailElement) => {
                        if (emailElement === '') {
                            document.querySelector('input-email-cuspay').querySelector(".ep-input").classList.add("ep-error");
                            emailHelpers.style.display = 'flex';
                        }
                    }

                    const daviplataContentCellphone  = document.getElementsByName('cuspay_daviplata[cellphone]')[0].value;
                    const cellphoneType = document.getElementsByName('cuspay_daviplata[cellphoneType]')[0].value;
                    const cellphoneHelpers =  document.querySelector('input-cellphone-cuspay').querySelector("input-helper-cuspay").querySelector("div");
                    const verifyCellphone = (cellphone) => {
                        if (cellphone === '') {
                            document.querySelector('input-cellphone-cuspay').querySelector(".ep-input").classList.add("ep-error");
                            document.querySelector('input-cellphone-cuspay').querySelector(".ep-input").parentElement.lastChild.classList.add("ep-error");
                            cellphoneHelpers.style.display = 'flex';
                        }
                    }

                    //const person_type_value = document.getElementsByName('cuspay_daviplata[person_type]')[1].value;
                    const doc_type = document.getElementsByName('cuspay_daviplata[documentType]')[0].value;
                    const documentHelpers =  document.querySelector('input-document-cuspay').querySelector("input-helper-cuspay").querySelector("div");
                    const verifyDocument = (daviplataContentDocument) => {
                        if (daviplataContentDocument === '') {
                            document.querySelector('input-document-cuspay').querySelector(".ep-input").classList.add("ep-error");
                            document.querySelector('input-document-cuspay').querySelector(".ep-input").parentElement.lastChild.classList.add("ep-error");
                            documentHelpers.style.display = 'flex';
                        }
                    }
                    const doc_number = document.getElementsByName('cuspay_daviplata[document]').length>0?document.getElementsByName('cuspay_daviplata[document]'):document.getElementsByName('documentTypeError');
                    const doc_number_value = doc_number[0].value;

                    const nn = {
                        "cuspay_daviplata[name]": daviplataContentName,
                        "cuspay_daviplata[email]": daviplataContentEmail,
                        "cuspay_daviplata[cellphoneType]": cellphoneType,
                        "cuspay_daviplata[cellphone]": daviplataContentCellphone,
                        "cuspay_daviplata[identificationtype]": doc_type,
                        "cuspay_daviplata[doc_number]": doc_number_value,
                    };

                    "" === daviplataContentName && verifyName(daviplataContentName);
                    "" === daviplataContentEmail && verifyEmail(daviplataContentEmail);
                   // "" === daviplataContentAddress && verifyAddress(daviplataContentAddress);
                    "" === daviplataContentCellphone && verifyCellphone(daviplataContentCellphone);
                    "Type"||"Tipo" === doc_type && verifyDocument(doc_number_value);
                    "" === doc_number_value && verifyDocument(doc_number_value);
                   // "" === daviplataContentCountry && verifyCountry(daviplataContentCountry);
                    let validation = d(nameHelpers)|| d(emailHelpers)|| d(cellphoneHelpers)||d(documentHelpers)
                    function m(e, t) {
                        e && e.style && (e.style.display = t)
                    }

                    function d(e) {

                        return e && "flex" === e.style.display
                    }

                    return "" !== daviplataContentName &&
                    //"" !== daviplataContentAddress &&
                    "" !==  daviplataContentEmail &&
                    "" !== daviplataContentCellphone &&
                    "" !== doc_number_value &&
                    //"" !== daviplataContentCountry &&
                    "Type"||"Tipo" !== doc_type,{
                        type:validation  ? c.responseTypes.ERROR : c.responseTypes.SUCCESS,
                        meta: {paymentMethodData: nn}
                    }
                }));
                return () => e()
            }), [c.responseTypes.ERROR, c.responseTypes.SUCCESS, r]), (0, e.createElement)("div", {dangerouslySetInnerHTML: {__html: i.params.content}})
        }, l = {
            name: d,
            label: (0, e.createElement)((() => {
                const n = `${p}`;
                return (0, e.createElement)("div", {
                    style: {
                        display: "flex",
                        alignItems: "center",
                        gap: "10px",
                        width: "100%",
                        maxWidth: "100%",
                        margin: "0 20px 0 0",
                    },
                    className: "cuspay-payment-label-responsive"
                },
                    // Texto
                    (0, e.createElement)("div", {
                        className: "cuspay-payment-label-texts",
                        style: {
                            display: "flex",
                            flexDirection: "column"
                        }
                    },
                        (0, e.createElement)("strong", null, n),
                    )
                );
            }), null),
            content: (0, e.createElement)(u, null),
            edit: (0, e.createElement)(u, null),
            canMakePayment: () => !0,
            ariaLabel: p,
            supports: {features: null !== (r = i?.supports) && void 0 !== r ? r : []}
        };
    (0, t.registerPaymentMethod)(l)
})();