(() => {
    "use strict";
    const e = window.React,
        t = window.wc.wcBlocksRegistry,
        o = window.wc.wcSettings,
        a = window.wp.element,
        c = window.wp.htmlEntities,
        n = "cuspay_blocks_update_cart";
    var r;
    const m = "mp_checkout_blocks", d = "woo-cuspay-ticket",
        i = (0, o.getSetting)("woo-cuspay-ticket_data", {}),
        p = (() => {
            let title = i && i.title ? (0, c.decodeEntities)(i.title) : "";
            if (!title || title.trim() === "") {
                title = document.documentElement.lang.startsWith('es')
                    ? "Pago Efectivo"
                    : "Checkout Cash";
            }
            return title;
        })(),
        u = t => {
            (e => {
                const { extensionCartUpdate: t } = wc.blocksCheckout, {
                    eventRegistration: o,
                    emitResponse: c
                } = e, { onPaymentSetup: r, onCheckoutSuccess: i, onCheckoutFail: p } = o;
                (0, a.useEffect)((() => {
                    ((e, t) => {
                        e({ namespace: n, data: { action: "add", gateway: t } })
                    })(t, d);
                    const e = r((() => ({ type: c.responseTypes.SUCCESS })));
                    return () => (((e, t) => {
                        e({ namespace: n, data: { action: "remove", gateway: t } })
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
                { eventRegistration: o, emitResponse: c } = t,
                { onPaymentSetup: r } = o,
                p = ["address_city", "address_federal_unit", "address_zip_code", "address_street_name", "address_street_number", "address_neighborhood", "address_complement"];
            return (0, a.useEffect)((() => {
                const e = r((async () => {
                    var e;
                    const ticketName = document.getElementsByName('cuspay_ticket[name]')[0] ?? document.getElementsByName('cuspay_ticket[nameError]')[0];
                    const ticketContentName = ticketName.value;
                    const nameHelpers = document.querySelector('input-helper-cuspay').querySelector("div");
                    const verifyName = (nameElement) => {
                        if (nameElement === '' || nameElement.length < 2) {
                            document.querySelector('input-name-cuspay').querySelector(".ep-input").classList.add("ep-error");
                            nameHelpers.style.display = 'flex';
                        }
                    }

                    const ticketContentEmail = document.getElementsByName('cuspay_ticket[email]')[0].value;
                    const emailHelpers = document.querySelector('input-email-cuspay').querySelector("input-helper-cuspay").querySelector("div");
                    const verifyEmail = (emailElement) => {
                        if (emailElement === '') {
                            document.querySelector('input-email-cuspay').querySelector(".ep-input").classList.add("ep-error");
                            emailHelpers.style.display = 'flex';
                        }
                    }

                    const ticketContentCellphone = document.getElementsByName('cuspay_ticket[cellphone]')[0].value;
                    const cellphoneType = document.getElementsByName('cuspay_ticket[cellphoneType]')[0].value;
                    const cellphoneHelpers = document.querySelector('input-cellphone-cuspay').querySelector("input-helper-cuspay").querySelector("div");
                    const verifyCellphone = (cellphone) => {

                        if (cellphone === '') {
                            document.querySelector('input-cellphone-cuspay').querySelector(".ep-input").classList.add("ep-error");
                            document.querySelector('input-cellphone-cuspay').querySelector(".ep-input").parentElement.lastChild.classList.add("ep-error");
                            cellphoneHelpers.style.display = 'flex';
                        }
                    }

                    //const person_type_value = document.getElementsByName('cuspay_ticket[person_type]')[1].value;
                    const doc_type = document.getElementsByName('cuspay_ticket[documentType]')[0].value;
                    const documentHelpers = document.querySelector('input-document-cuspay').querySelector("input-helper-cuspay").querySelector("div");
                    const verifyDocument = (ticketContentDocument) => {
                        if (ticketContentDocument === '') {
                            document.querySelector('input-document-cuspay').querySelector(".ep-input").classList.add("ep-error");
                            document.querySelector('input-document-cuspay').querySelector(".ep-input").parentElement.lastChild.classList.add("ep-error");
                            documentHelpers.style.display = 'flex';
                        }
                    }
                    const doc_number = document.getElementsByName('cuspay_ticket[document]').length > 0 ? document.getElementsByName('cuspay_ticket[document]') : document.getElementsByName('documentTypeError');
                    const doc_number_value = doc_number[0].value;

                    const nn = {
                        "cuspay_ticket[name]": ticketContentName,
                        "cuspay_ticket[email]": ticketContentEmail,
                        "cuspay_ticket[cellphone]": ticketContentCellphone,
                        "cuspay_ticket[cellphoneType]": cellphoneType,
                        "cuspay_ticket[identificationtype]": doc_type,
                        "cuspay_ticket[doc_number]": doc_number_value,
                    };
                    var paymentOptionSelected;
                    const paymentselpers = document.querySelector(".ep-checkout-ticket-container").querySelectorAll(".ep-input-radio-radio")[0].parentElement.parentNode.parentNode.parentNode.parentNode.parentNode.parentNode.parentNode.parentNode.querySelector('input-helper-cuspay').querySelector('div');
                    document.querySelector(".ep-checkout-ticket-container").querySelectorAll(".ep-input-radio-radio").forEach((e => {
                        if (e.checked) {
                            paymentOptionSelected = e.value;
                        }
                    }))

                    if (paymentOptionSelected !== '' && paymentOptionSelected !== undefined) {
                        m(paymentselpers, "none")
                        nn["cuspay_ticket[payment_method_id]"] = paymentOptionSelected;
                    } else {
                        m(paymentselpers, "flex")
                    }

                    "" === ticketContentName && verifyName(ticketContentName);
                    "" === ticketContentEmail && verifyEmail(ticketContentEmail);
                    //"" === ticketContentAddress && verifyAddress(ticketContentAddress);
                    "" === ticketContentCellphone && verifyCellphone(ticketContentCellphone);
                    "Type" || "Tipo" === doc_type && verifyDocument(doc_number_value);
                    "" === doc_number_value && verifyDocument(doc_number_value);
                    //"" === ticketContentCountry && verifyCountry(ticketContentCountry);

                    let validation = d(nameHelpers) || d(emailHelpers) || d(documentHelpers) || d(paymentselpers) || d(cellphoneHelpers)
                    function m(e, t) {
                        e && e.style && (e.style.display = t)
                    }

                    function d(e) {
                        return e && "flex" === e.style.display
                    }

                    return "" !== ticketContentName &&
                        //"" !== ticketContentAddress &&
                        "" !== ticketContentEmail &&
                        "" !== ticketContentCellphone &&
                        "" !== doc_number_value &&
                        //"" !== ticketContentCountry &&
                        "" !== paymentOptionSelected &&
                        "Type" || "Tipo" !== doc_type, {
                        type: validation ? c.responseTypes.ERROR : c.responseTypes.SUCCESS,
                        meta: { paymentMethodData: nn }
                    }
                }));
                return () => e()
            }), [c.responseTypes.ERROR, c.responseTypes.SUCCESS, r]), (0, e.createElement)("div", { dangerouslySetInnerHTML: { __html: i.params.content } })
        }, l = {
            name: d,
            label: (0, e.createElement)((t => {
                const { PaymentMethodLabel: o } = t.components;
                const a = (0, c.decodeEntities)(i?.params?.fee_title || "");
                const n = `${p} ${a}`;
                const [showLogo, setShowLogo] = e.useState(true);

                e.useEffect(() => {
                    let timer = setTimeout(() => setShowLogo(false), 15000);

                    const observer = new MutationObserver(() => {
                        const hasClass = document.querySelector('.ep-checkout-ticket-content') !== null;
                        setShowLogo(!hasClass);
                    });

                    observer.observe(document.body, { childList: true, subtree: true });

                    return () => {
                        clearTimeout(timer);
                        observer.disconnect();
                    };
                }, []);

            return (0, e.createElement)("div", {
                style: {
                    display: "flex",
                    alignItems: "center",
                    gap: "6px",
                    width: "100%",
                    maxWidth: "100%",
                    margin: "0 20px 0 0",
                    flexWrap: "wrap",
                },
                className: "cuspay-payment-label-responsive"
            },
                (0, e.createElement)("div", {
                    className: "cuspay-payment-label-texts", 
                    style: {
                        display: "flex",
                        flexDirection: "column"
                
                    }
                },
                    (0, e.createElement)("strong", null, n),
                ),
            );
            }), null),
            content: (0, e.createElement)(u, null),
            edit: (0, e.createElement)(u, null),
            canMakePayment: () => !0,
            ariaLabel: p,
            supports: { features: null !== (r = i?.supports) && void 0 !== r ? r : [] }
        };
    (0, t.registerPaymentMethod)(l)
})();
