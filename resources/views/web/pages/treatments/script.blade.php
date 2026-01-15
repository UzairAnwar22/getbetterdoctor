@section('script')
    <script src="{{ URL::asset('build/libs/inputmask/jquery.inputmask.js') }}"></script>
    <script>

        const showUsageFrequestStepOnTreatments = [4];

        const states = [
            { value: "AL", name: "Alabama" },
            { value: "AK", name: "Alaska" },
            { value: "AZ", name: "Arizona" },
            { value: "AR", name: "Arkansas" },
            { value: "CA", name: "California" },
            { value: "CO", name: "Colorado" },
            { value: "CT", name: "Connecticut" },
            { value: "DE", name: "Delaware" },
            { value: "DC", name: "District Of Columbia" },
            { value: "FL", name: "Florida" },
            { value: "GA", name: "Georgia" },
            { value: "HI", name: "Hawaii" },
            { value: "ID", name: "Idaho" },
            { value: "IL", name: "Illinois" },
            { value: "IN", name: "Indiana" },
            { value: "IA", name: "Iowa" },
            { value: "KS", name: "Kansas" },
            { value: "KY", name: "Kentucky" },
            { value: "LA", name: "Louisiana" },
            { value: "ME", name: "Maine" },
            { value: "MD", name: "Maryland" },
            { value: "MA", name: "Massachusetts" },
            { value: "MI", name: "Michigan" },
            { value: "MN", name: "Minnesota" },
            { value: "MO", name: "Missouri" },
            { value: "MT", name: "Montana" },
            { value: "NE", name: "Nebraska" },
            { value: "NV", name: "Nevada" },
            { value: "NH", name: "New Hampshire" },
            { value: "NJ", name: "New Jersey" },
            { value: "NM", name: "New Mexico" },
            { value: "NY", name: "New York" },
            { value: "NC", name: "North Carolina" },
            { value: "ND", name: "North Dakota" },
            { value: "OH", name: "Ohio" },
            { value: "OK", name: "Oklahoma" },
            { value: "OR", name: "Oregon" },
            { value: "PA", name: "Pennsylvania" },
            { value: "RI", name: "Rhode Island" },
            { value: "SC", name: "South Carolina" },
            { value: "SD", name: "South Dakota" },
            { value: "TN", name: "Tennessee" },
            { value: "TX", name: "Texas" },
            { value: "UT", name: "Utah" },
            { value: "VT", name: "Vermont" },
            { value: "VA", name: "Virginia" },
            { value: "WA", name: "Washington" },
            { value: "WV", name: "West Virginia" },
            { value: "WI", name: "Wisconsin" },
            { value: "WY", name: "Wyoming" }
        ];

        const logo = `<img src="{{ URL::asset("build/images/gbd_Logo-sm.svg") }}" class="d-block fit-content mx-auto"/>`;
        const modalLoader = `<div class="d-flex justify-center items-center p-5" id="modal-loader"><div class="spinner-border" role="status"><span class="visually-hidden">Loading...</span></div></div>`;
        const btnLoader = `<svg aria-hidden="true" role="status" class="inline w-4 h-4 me-3 text-white animate-spin" viewBox="0 0 100 101" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M100 50.5908C100 78.2051 77.6142 100.591 50 100.591C22.3858 100.591 0 78.2051 0 50.5908C0 22.9766 22.3858 0.59082 50 0.59082C77.6142 0.59082 100 22.9766 100 50.5908ZM9.08144 50.5908C9.08144 73.1895 27.4013 91.5094 50 91.5094C72.5987 91.5094 90.9186 73.1895 90.9186 50.5908C90.9186 27.9921 72.5987 9.67226 50 9.67226C27.4013 9.67226 9.08144 27.9921 9.08144 50.5908Z" fill="#E5E7EB"/>
            <path d="M93.9676 39.0409C96.393 38.4038 97.8624 35.9116 97.0079 33.5539C95.2932 28.8227 92.871 24.3692 89.8167 20.348C85.8452 15.1192 80.8826 10.7238 75.2124 7.41289C69.5422 4.10194 63.2754 1.94025 56.7698 1.05124C51.7666 0.367541 46.6976 0.446843 41.7345 1.27873C39.2613 1.69328 37.813 4.19778 38.4501 6.62326C39.0873 9.04874 41.5694 10.4717 44.0505 10.1071C47.8511 9.54855 51.7191 9.52689 55.5402 10.0491C60.8642 10.7766 65.9928 12.5457 70.6331 15.2552C75.2735 17.9648 79.3347 21.5619 82.5849 25.841C84.9175 28.9121 86.7997 32.2913 88.1811 35.8758C89.083 38.2158 91.5421 39.6781 93.9676 39.0409Z" fill="currentColor"/>
        </svg>
        Please wait...`;
        const modalClose = `<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>`;

        function getRandomId() {
            return Math.floor(Math.random() * 1000000);
        }

        $('.btn-cart').on('click', function(e) {
            e.preventDefault();

            let randId = getRandomId();
            const btn = $(this);
            const id = btn.data('id');
            const treatmentid = btn.data('treatmentid');
            const customModal = $('#custom-modal');

            customModal.modal({
                backdrop: 'static',
                keyboard: false
            }).find('.modal-body').html(modalLoader).end().modal('show');

            // Check if user is logged in
            if (is_authLogin()) {
                const user = JSON.parse(localStorage.getItem('user'));
                const modalHeader = `
                    <span class="h3">Welcome Back! ${user?.firstName}</span>
                `;
                const modalBody = `
                    Are you sure you want to continue this process?
                    <br>
                    If this is not your account <b>"${user?.email}"</b>, please <a href="javascript:void(0)" data-id="link-logout-${randId}" class="text-danger">logout</a>.
                `;
                const modalFooter = `
                    <button type="button" class="btn btn-secondary" data-id="button-close-${randId}">Cancel</button>
                    <button type="button" class="btn btn-primary" data-id="button-submit-${randId}">Continue</button>
                `;

                customModal.find('.modal-header').html(modalHeader);
                customModal.find('.modal-body').html(modalBody);
                customModal.find('.modal-footer').html(modalFooter);

                // Event handlers
                customModal.find(`[data-id="button-close-${randId}"]`).on('click', function() {
                    customModal.modal('hide');
                });

                customModal.find(`[data-id="button-submit-${randId}"]`).on('click', function() {
                    startFlow(customModal, user, id , treatmentid);
                });

                customModal.find(`[data-id="link-logout-${randId}"]`).on('click', function() {
                    localStorage.removeItem('user');
                    localStorage.removeItem('userToken');
                    // Call the else block logic after logout
                    showGetStartedModal(randId, customModal, id , treatmentid);
                });

            } else {
                showGetStartedModal(randId, customModal, id , treatmentid);
            }

                // Reset modal and unbind all events on close
                customModal.on('hidden.bs.modal', function() {
                    customModal.find('.modal-header, .modal-body, .modal-footer').empty();
                    customModal.off('hidden.bs.modal');
                    customModal.find('.btn-secondary, .btn-primary').off('click');
                });

                function showGetStartedModal(randId, customModal, id, treatmentid) {
                    setTimeout(() => {
                            const emailInput = `
                                <div class="mb-3">
                                    <label class="form-label" for="email">Email<sup class="text-danger" data-id="label-${randId}">*</sup></label>
                                    <input type="text" name="email" class="form-field" placeholder="e.g. john@example.com" data-id="input-${randId}" autocomplete="off"/>
                                </div>
                            `;
                            customModal.find('.modal-header').html(`<span class="h3">Get Started</span>`);
                            customModal.find('.modal-body').html(emailInput);
                            customModal.find('.modal-footer').html(`
                                <button type="button" class="btn btn-secondary" data-id="button-close-${randId}">Cancel</button>
                                <button type="button" class="btn btn-primary" data-id="button-submit-${randId}">Submit</button>
                            `);

                            // Event handlers
                            customModal.find(`[data-id="button-close-${randId}"]`).on('click', function() {
                                customModal.modal('hide');
                            });

                            customModal.find(`[data-id="button-submit-${randId}"]`).on('click', function() {
                                const modalBtn = $(this);
                                const modalBtnHtml = modalBtn.html();
                                modalBtn.prop('disabled', true).html(btnLoader);
                                customModal.find(`[data-id="button-close-${randId}"]`).prop('disabled', true);

                            const email = customModal.find(`[data-id="input-${randId}"]`).val();
                            checkAccountExists(email).then((checkAccountExistsResponse) => {
                                if (checkAccountExistsResponse?.results?.json?.exist) {
                                    startFlow(customModal, checkAccountExistsResponse?.results?.json?.user, id, treatmentid);
                                } else {
                                    createPatient(email).then((createPatientResponse) => {
                                        if (createPatientResponse?.status) {
                                            startFlow(customModal, createPatientResponse?.results?.json, id, treatmentid);
                                        }
                                    });
                                }
                            }).catch((error) => {
                                console.error("Error checking account existence:", error);
                                modalBtn.prop('disabled', false).html(modalBtnHtml);
                                customModal.find(`[data-id="button-close-${randId}"]`).prop('disabled', false);
                            });
                        });
                    }, 500);
            }
        });

        function calculateTotalAmount(data) {
            const usageFrequency = data?.usageFrequency;
            const dose = usageFrequency?.dose;

            const doctorVisitCharges = data?.doctorVisitWaived ? 0 : parseFloat(data?.doctorVisitCharges);
            const productPrice = dose?.pricePerDose * usageFrequency?.frequencyTimes;
            const shippingFrequencyAmount = productPrice * data?.noOfMonths;

            const netAmount = ((doctorVisitCharges + shippingFrequencyAmount) || '0.00').toFixed(2);

            return {
                doctorVisitCharges: (doctorVisitCharges||'0.00').toFixed(2),
                productPrice: (productPrice||'0.00').toFixed(2),
                shippingFrequencyAmount: (shippingFrequencyAmount||'0.00').toFixed(2),
                netAmount: netAmount
            };
        }



        function startFlow(customModal, user, id, treatmentid){

            if (!id) {
                toast.show('error', 'Select a medication to continue.');
                return;
            }

            if (!treatmentid) {
                toast.show('error', 'Invalid treatmentid.');
                return;
            }

            if (!user) {
                toast.show('error', 'No user associated. Please try again.');
                return;
            }


            customModal.find('.modal-header').html(
                `<span class="h3">Choose Dose</span>`
            )
            customModal.find('.modal-body').html(
                modalLoader
            )

            customModal.find('.modal-footer').html(
                ``)

            // get doses
            const doses = getDoses(id);
            doses.then((getDosesResponse) => {
                if (getDosesResponse
                    ?.status) {

                    const doses =
                        getDosesResponse
                        ?.results?.json;

                    const dosesHtml = generateDosesHtml(doses);
                    customModal.find('.modal-header').html(
                        `
                            ${logo}
                            <button type="button" class="btn-close" data-action="close" aria-label="Close" style="position: absolute;right: 25px;top: 25px;height: 15px;width: 15px;background: #000;z-index: 9999;color: #fff;border-radius: 50%;line-height: 25px;text-align: center;">
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                    <path d="M18 6L6 18M6 6l12 12" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </button>
                        `
                    );
                    const dosesStep = `<div id="step-1">${dosesHtml}</div>`;
                    customModal.find('.modal-body').find('#modal-loader').remove();
                    customModal.find('.modal-body').append(dosesStep)
                    customModal.find('.modal-footer').html('');

                    customModal.find('[data-action="close"]').on('click', function(e){
                        e.preventDefault();
                        customModal.find('.modal-body').find('#step-1').remove();
                        customModal.find('.modal-body').find('#step-2').remove();
                        customModal.find('.modal-body').find('#step-3').remove();
                        customModal.find('.modal-body').find('#step-4').remove();
                        customModal.find('.modal-dialog').removeClass('modal-lg modal-xl');
                        customModal.find('.modal-header').html('');
                        customModal.find('.modal-footer').html('');
                        customModal.find('.modal-body').html('');
                        customModal.modal('hide');
                    });

                    customModal.find('#step-1').find('[data-action="close"]').on('click', function(e){
                        e.preventDefault();
                        customModal.find('.modal-body').find('#step-1').remove();
                        customModal.modal('hide');
                    })

                    customModal.find('#step-1').find('[data-action="next"]').on('click', function(e){
                        e.preventDefault();

                        const dose_id = customModal.find('[name="dose"]:checked').val();
                        if(!dose_id){
                            toast.show('error', "please select Dose");
                            return;
                        }
                        customModal.find('.modal-body').find('#step-1').hide();
                        customModal.find('.modal-body').append(modalLoader);
                        // if hairloss then step 2 skip redirect to step 3

                        const usageFrequesciesResponse = getUsageFrequencies(dose_id);
                        usageFrequesciesResponse.then((usageFrequescies) => {
                            if(showUsageFrequestStepOnTreatments.includes(treatmentid)){
                                customModal.find('.modal-body').find('#modal-loader').remove();
                            }
                            if(usageFrequescies?.status){
                                // console.log(showUsageFrequestStepOnTreatments.includes(treatmentid));
                                if(!showUsageFrequestStepOnTreatments.includes(treatmentid)){
                                    const usageFrequenciesHtml = generateUsageFrequenciesHtml(usageFrequescies?.results?.json);
                                    usageFrequesciesStep = `<div id="step-2" style="display:none">${usageFrequenciesHtml}</div>`;
                                    customModal.find('.modal-body').append(usageFrequesciesStep)
                                    customModal.find('#step-2').find('[data-action="back"]').on('click', function(e){
                                        e.preventDefault();
                                        customModal.find('.modal-body').find('#step-2').remove();
                                        customModal.find('.modal-body').find('#step-1').show();
                                    })
                                    setTimeout(function(){
                                        customModal.find('#step-2').find('[data-action="next"]')[0].click();
                                        customModal.find('.modal-body').find('#modal-loader').remove();
                                    }, 1000)
                                } else {
                                    const usageFrequenciesHtml = generateUsageFrequenciesHtml(usageFrequescies?.results?.json);
                                    usageFrequesciesStep = `<div id="step-2">${usageFrequenciesHtml}</div>`;
                                    customModal.find('.modal-body').append(usageFrequesciesStep)
                                    customModal.find('#step-2').find('[data-action="back"]').on('click', function(e){
                                        e.preventDefault();
                                        customModal.find('.modal-body').find('#step-2').remove();
                                        customModal.find('.modal-body').find('#step-1').show();
                                    })
                                }

                                customModal.find('#step-2').find('[data-action="next"]').on('click', function(e){

                                    e.preventDefault();
                                    const usage_frequency_id = customModal.find('[name="usage_frequency"]:checked').val();
                                    if(!usage_frequency_id){
                                        toast.show('error', "please select frequency");
                                        return;
                                    }

                                    customModal.find('.modal-body').find('#step-2').hide();
                                    customModal.find('.modal-body').append(modalLoader);
                                    const supplyOptionsResponse = getSupplyOptions(usage_frequency_id)

                                    supplyOptionsResponse.then((supplyOptions) => {
                                        customModal.find('.modal-body').find('#modal-loader').remove();
                                        if(supplyOptions?.status){
                                            const supplyOptionsHtml = generateSupplyOptionsHtml(supplyOptions.results.json);

                                            supplyOptionsStep = `<div id="step-3">${supplyOptionsHtml}</div>`;
                                            customModal.find('.modal-body').append(supplyOptionsStep)

                                            customModal.find('#step-3').find('[data-action="back"]').on('click', function(e){
                                                e.preventDefault();
                                                if(!showUsageFrequestStepOnTreatments.includes(treatmentid)){
                                                    customModal.find('.modal-body').find('#step-3').remove();
                                                    customModal.find('.modal-body').find('#step-2').remove();
                                                    customModal.find('.modal-body').find('#step-1').show();
                                                } else {
                                                    customModal.find('.modal-body').find('#step-3').remove();
                                                    customModal.find('.modal-body').find('#step-2').show();
                                                }
                                            })

                                            customModal.find('#step-3').find('[data-action="next"]').on('click', function(e){
                                                e.preventDefault();
                                                const supply_option_id = customModal.find('[name="supply_option"]:checked').val();
                                                if(!supply_option_id){
                                                    toast.show('error', "please select Shipping");
                                                    return;
                                                }
                                                const data = customModal.find('.modal-body').find('#step-3').find('[type="radio"]:checked').data('content');

                                                customModal.find('.modal-body').find('#step-3').hide();
                                                customModal.find('.modal-body').append(modalLoader);

                                                setTimeout(function(){
                                                    customModal.find('.modal-dialog').addClass('modal-lg').removeClass('modal-xl');
                                                    customModal.find('.modal-body').find('#modal-loader').remove();

                                                    if(!user.isCompleted){
                                                        const paitentFormHtml = generatePatientfoForm();
                                                        paitentFormStep = `<div id="step-4">${paitentFormHtml}</div>`;
                                                        customModal.find('.modal-body').append(paitentFormStep);
                                                        renderPatientForm();

                                                        customModal.find('#step-4').find('[data-action="back"]').on('click', function(e){
                                                            e.preventDefault();
                                                            customModal.find('.modal-body').find('#step-4').remove();
                                                            customModal.find('.modal-body').find('#step-3').show();
                                                            customModal.find('.modal-dialog').addClass('modal-md').removeClass('modal-xl modal-lg');
                                                        })


                                                        customModal.find('.modal-body').find('#step-4').find('form').on('submit', function(e){
                                                            e.preventDefault();

                                                            const btn1 = $(this).find('[type="submit"]');
                                                            const btnHtml1 = btn1.html();

                                                            btn1.html(btnLoader)

                                                            const updatePaitentResponse = updatePaitent(user, $(this));

                                                            btn1.prop('disabled', true)
                                                            updatePaitentResponse.then((updatePaitent) => {

                                                                if(updatePaitent && updatePaitent?.status){
                                                                    user = updatePaitent?.results?.json?.user;
                                                                    btn1.prop('disabled', false);
                                                                    btn1.html(btnHtml1);

                                                                    customModal.find('.modal-body').find('#step-4').hide();
                                                                    customModal.find('.modal-body').append(modalLoader);

                                                                    setTimeout(function(){

                                                                        // goto payment checkout form
                                                                        customModal.find('.modal-dialog').addClass('modal-xl').removeClass('modal-lg');
                                                                        customModal.find('.modal-body').find('#modal-loader').remove();
                                                                        const checkoutFormHtml = generateCheckoutForm(user, data);
                                                                        checkoutFormStep = `<div id="step-4">${checkoutFormHtml}</div>`;
                                                                        customModal.find('.modal-body').append(checkoutFormStep);
                                                                        renderPaymentForm();

                                                                        (async function() {
                                                            try {

                                                              const submitButton = customModal.find('.modal-body').find('#payment-form [type="submit"]');
                                                                const paymentErrorMsg = $('#paymet-error');
                                                                submitButton.prop('disabled', true);
                                                                window.addEventListener('message', (event) => {
                                                                    // Always verify the origin to prevent security issues
                                                                    if (event.origin !== 'https://apisandbox.paymentlync.com') {
                                                                        console.log('Invalid origin');
                                                                        return; // Ignore the message if it’s not from the trusted origin
                                                                    }

                                                                    // Handle the received message
                                                                    const data = event?.data;
                                                                    if (data && data.token) {
                                                                        console.log('Token received 2:', data.token);

                                                                        // Set the token in the hidden input field
                                                                        const tokenField = document.getElementById('cctoken');
                                                                        if (tokenField) {
                                                                            tokenField.value = data?.token; // Store the received token in the hidden field
                                                                            submitButton.prop('disabled', false);
                                                                            paymentErrorMsg.css({
                                                                                display: 'none'
                                                                            })
                                                                            paymentErrorMsg.html('')
                                                                        }
                                                                    } else if (data && data?.error) {
                                                                        console.error('Error:', data?.error);
                                                                        paymentErrorMsg.css({
                                                                            display: 'block'
                                                                        })
                                                                        const errorHTML = `<div class="alert-error">
                                                                            <svg xmlns="http://www.w3.org/2000/svg" class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                                                                <circle cx="12" cy="12" r="10" stroke="red" stroke-width="2"/>
                                                                                <line x1="12" y1="8" x2="12" y2="13" stroke="red" stroke-width="2"/>
                                                                                <circle cx="12" cy="17" r="1" fill="red"/>
                                                                            </svg>
                                                                            <span>${data?.error}</span>
                                                                            </div>`;
                                                                        paymentErrorMsg.html(errorHTML)
                                                                        // Handle error (e.g., display error message to the user)
                                                                        submitButton.prop('disabled', true);
                                                                    }

                                                                }, false);

                                                                // const response = await axios.post('{{ route("checkout.payment.create-payment-intent") }}', {
                                                                //     amount: parseFloat(calculateTotalAmount(data).netAmount),
                                                                //     currency: 'usd',
                                                                //     customer: {
                                                                //         email: user.email,
                                                                //         name: user.firstName + ' ' + user.lastName
                                                                //     }
                                                                // });

                                                                // if(response.data.status){
                                                                    // const stripeData = response.data.results.json;
                                                                    // let stripe, card, elements, cardNumberElement, cardExpiryElement, cardCvcElement;

                                                                    // // Initialize Stripe and Elements
                                                                    // function initializeStripeElements() {
                                                                    //     stripe = Stripe(stripeData.pk, {});
                                                                    //     elements = stripe.elements();

                                                                    //     // Create elements
                                                                    //     cardNumberElement = elements.create('cardNumber', {
                                                                    //         placeholder: 'Card Number',
                                                                    //     });
                                                                    //     cardNumberElement.mount('#card-number-element');

                                                                    //     cardExpiryElement = elements.create('cardExpiry', {
                                                                    //         placeholder: 'MM/YY',
                                                                    //     });
                                                                    //     cardExpiryElement.mount('#card-expiry-element');

                                                                    //     cardCvcElement = elements.create('cardCvc', {
                                                                    //         placeholder: 'CVC',
                                                                    //     });
                                                                    //     cardCvcElement.mount('#card-cvc-element');

                                                                    //     // Add event listeners
                                                                    //     cardNumberElement.on('change', setOutcome);
                                                                    //     cardExpiryElement.on('change', setOutcome);
                                                                    //     cardCvcElement.on('change', setOutcome);
                                                                    // }

                                                                    // Handle outcome for element change events
                                                                    // function setOutcome(event) {
                                                                    //     const errorElement = document.querySelector('.card-error');
                                                                    //     if (event.error) {
                                                                    //         if(errorElement) errorElement.textContent = event.error.message;
                                                                    //     } else {
                                                                    //         if(errorElement) errorElement.textContent = '';
                                                                    //     }
                                                                    // }

                                                                    // Function to reset Stripe Elements
                                                                    // function resetStripeElements() {
                                                                    //     // Destroy existing elements
                                                                    //     if (cardNumberElement) cardNumberElement.unmount();
                                                                    //     if (cardExpiryElement) cardExpiryElement.unmount();
                                                                    //     if (cardCvcElement) cardCvcElement.unmount();

                                                                    //     // Reinitialize elements
                                                                    //     initializeStripeElements();
                                                                    // }

                                                                    // initializeStripeElements();

                                                                    customModal.find('.modal-body').find('#payment-form').on('submit', function(e){
                                                                        e.preventDefault();

                                                                        $form = $(this);
                                                                        $btn = $form.find('[type="submit"]');
                                                                        $btnHtml = $btn.html();
                                                                        if(!$form.valid()) return;
                                                                        $btn.html(btnLoader);
                                                                        $btn.prop('disabled', true);

                                                                        let formData = collectPaymentFormData($form);

                                                                        // console.log(formData);
                                                                        // return;

                                                                        const tokenField = document.getElementById('cctoken');
                                                                        const salePayload = {
                                                                            "auto_capture": 1,
                                                                            "customer": {
                                                                                "name": `${user?.firstName} ${user?.lastName}`,
                                                                                "email": `${user?.email}`,
                                                                                "phone": `${user?.phone}`,
                                                                                "create_account": true
                                                                            },
                                                                            "credit_card": {
                                                                                "token": `${tokenField?.value}`,
                                                                                "expiry": (formData?.ccexpiry||'').replace('/', ''),
                                                                                "cvv": formData?.cccvv,
                                                                                "token_type": "fastauth",
                                                                                "save_card": true
                                                                            },
                                                                            "order": {
                                                                                "reference": "",
                                                                                "items": [
                                                                                    {
                                                                                        "name": `${data?.usageFrequency?.dose?.medication?.name} (${data?.usageFrequency?.dose?.doseTitle}) ${data?.usageFrequency?.dose?.medication?.genericForm}`,
                                                                                        "sku": "unreal-candy-coated-chocolate-crispy-quinoa-gems-b",
                                                                                        "product_ref": null,
                                                                                        "desc": `${data?.usageFrequency?.dose?.medication?.name} (${data?.usageFrequency?.dose?.doseTitle}) ${data?.usageFrequency?.dose?.medication?.genericForm}`,
                                                                                        "qty": `${parseInt(data?.usageFrequency?.frequencyTimes*data?.noOfMonths) || '0'}`,
                                                                                        "unit_price": `${parseFloat((data?.usageFrequency?.dose?.pricePerDose)||'0.00').toFixed(2)}`,
                                                                                        "discount_type": "fixed",
                                                                                        "discount_value": 0,
                                                                                        "tax_type": "fixed",
                                                                                        "tax_value": 0,
                                                                                        "final_price": `${parseFloat((data?.usageFrequency?.dose?.pricePerDose*(data?.usageFrequency?.frequencyTimes*data?.noOfMonths) + parseFloat(!data?.doctorVisitWaived ? data?.doctorVisitCharges : 0) ) || '0.00').toFixed(2)}`
                                                                                    }
                                                                                ],
                                                                                "subtotal": `${parseFloat((data?.usageFrequency?.dose?.pricePerDose*(data?.usageFrequency?.frequencyTimes*data?.noOfMonths) + parseFloat(!data?.doctorVisitWaived ? data?.doctorVisitCharges : 0)) || '0.00' ).toFixed(2)}`,
                                                                                "discount_amount": "0.00",
                                                                                "tax_amount": "0.00",
                                                                                "shipping_cost": "0.00",
                                                                                "total_amount": `${parseFloat((data?.usageFrequency?.dose?.pricePerDose*(data?.usageFrequency?.frequencyTimes*data?.noOfMonths) + parseFloat(!data?.doctorVisitWaived ? data?.doctorVisitCharges : 0)) || '0.00').toFixed(2)}`,
                                                                                "net_total": `${parseFloat((data?.usageFrequency?.dose?.pricePerDose*(data?.usageFrequency?.frequencyTimes*data?.noOfMonths) + parseFloat(!data?.doctorVisitWaived ? data?.doctorVisitCharges : 0)) || '0.00' )?.toFixed(2)}`,
                                                                                "recurring": null
                                                                            },
                                                                            "currency": "USD",
                                                                            "shipment": {
                                                                                "shipping_address": {
                                                                                    "line_1": `${formData?.shippingAddress?.address1}`,
                                                                                    "line_2": `${formData?.shippingAddress?.address2}`,
                                                                                    "city": `${formData?.shippingAddress?.city}`,
                                                                                    "state": `${states.find(state => state?.value === formData?.shippingAddress?.state)?.name}`,
                                                                                    "zipcode": `${formData?.shippingAddress?.zipcode}`,
                                                                                    "country": `United States`
                                                                                },
                                                                                // "shipping_method": {
                                                                                //     "id": 4,
                                                                                //     "cost": 0,
                                                                                //     "courier": {
                                                                                //         "name": "FastAuth",
                                                                                //         "description": "FastAuth courier service."
                                                                                //     },
                                                                                //     "currency": {
                                                                                //         "code": "USD",
                                                                                //         "symbol": "$"
                                                                                //     },
                                                                                //     "duration": 10,
                                                                                //     "description": "Estimated 8-10 business days",
                                                                                //     "shippingMethod": "Free Shipping"
                                                                                // }
                                                                            },
                                                                            "billing_address": {
                                                                                "line_1": `${formData?.billingAddress?.address1}`,
                                                                                "line_2": `${formData?.billingAddress?.address2}`,
                                                                                "city": `${formData?.billingAddress?.city}`,
                                                                                "state": `${states.find(state => state?.value === formData?.billingAddress?.state)?.name}`,
                                                                                "zipcode": `${formData?.billingAddress?.zipcode}`,
                                                                                "country": `United States`
                                                                            }
                                                                        };

                                                                        // payment
                                                                        $.ajax({
                                                                            url: 'https://apisandbox.fastauth.net/api/transactions/sale',
                                                                            method: 'POST',
                                                                            contentType: 'application/json',
                                                                            headers: {
                                                                                'X-API-KEY': 'q1wyQ5BnmzfLfSRb37KSH91wq5QgUishKPF8iUsSE3AUb7PuBZYuHSjJIwE9D0vd' // Add the X-API-KEY here
                                                                            },
                                                                            data: JSON.stringify(salePayload),
                                                                            success: function(response) {
                                                                                // Handle success response
                                                                                // console.log('Sale created successfully:', response);
                                                                                if(response?.success){

                                                                                    try{

                                                                                        const checkoutPaymentResponse = checkout($form, data, user, response?.results?.data, $btn, $btnHtml);
                                                                                        checkoutPaymentResponse.then((checkoutPayment) => {
                                                                                            if(checkoutPayment && checkoutPayment?.status){
                                                                                                customModal.find('.modal-dialog').removeClass('modal-lg modal-xl');
                                                                                                const html = successHtml(checkoutPayment?.results?.json);
                                                                                                customModal.find('.modal-body').html(html);

                                                                                                paymentErrorMsg.css({
                                                                                                    display: 'none'
                                                                                                })
                                                                                                paymentErrorMsg.html('');

                                                                                                setTimeout(function(){
                                                                                                    window.location.href = checkoutPayment?.results?.json?.redirectUrl
                                                                                                }, 3000);
                                                                                            } else {
                                                                                                $btn.prop('disabled', false);
                                                                                                $btn.html($btnHtml);
                                                                                                console.log(checkoutPaymentResponse);
                                                                                                // resetStripeElements()

                                                                                                paymentErrorMsg.css({
                                                                                                    display: 'block'
                                                                                                })
                                                                                                const errorHTML = `<div class="alert-error">
                                                                                                <svg xmlns="http://www.w3.org/2000/svg" class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                                                                                    <circle cx="12" cy="12" r="10" stroke="red" stroke-width="2"/>
                                                                                                    <line x1="12" y1="8" x2="12" y2="13" stroke="red" stroke-width="2"/>
                                                                                                    <circle cx="12" cy="17" r="1" fill="red"/>
                                                                                                </svg>
                                                                                                <span>${response?.message || 'Something went wrong please try again'}</span>
                                                                                                </div>`;
                                                                                                paymentErrorMsg.html(errorHTML)
                                                                                            }
                                                                                        })
                                                                                    } catch (error){
                                                                                        $btn.prop('disabled', false);
                                                                                        $btn.html($btnHtml);
                                                                                        console.error('error: ', error);
                                                                                        toast.show('error', JSON.stringify(error))
                                                                                        // resetStripeElements()

                                                                                        paymentErrorMsg.css({
                                                                                            display: 'block'
                                                                                        })
                                                                                        paymentErrorMsg.html(error?.response?.data?.message || 'Something went wrong please try again');
                                                                                    }

                                                                                } else {
                                                                                    console.error('Error creating sale:', response);
                                                                                    submitButton.prop('disabled', false);
                                                                                    submitButton.html($btnHtml);

                                                                                    paymentErrorMsg.css({
                                                                                        display: 'block'
                                                                                    })
                                                                                    const errorHTML = `<div class="alert-error">
                                                                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                                                                        <circle cx="12" cy="12" r="10" stroke="red" stroke-width="2"/>
                                                                                        <line x1="12" y1="8" x2="12" y2="13" stroke="red" stroke-width="2"/>
                                                                                        <circle cx="12" cy="17" r="1" fill="red"/>
                                                                                    </svg>
                                                                                    <span>${response?.message || 'Something went wrong please try again'}</span>
                                                                                    </div>`;
                                                                                    paymentErrorMsg.html(errorHTML)
                                                                                }
                                                                            },
                                                                            error: function(xhr, status, error) {
                                                                                // Handle error response
                                                                                console.error('Error creating sale:', error);
                                                                                submitButton.prop('disabled', false);
                                                                                submitButton.html($btnHtml);

                                                                                paymentErrorMsg.css({
                                                                                    display: 'block'
                                                                                })
                                                                                const errorHTML = `<div class="alert-error">
                                                                                <svg xmlns="http://www.w3.org/2000/svg" class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                                                                    <circle cx="12" cy="12" r="10" stroke="red" stroke-width="2"/>
                                                                                    <line x1="12" y1="8" x2="12" y2="13" stroke="red" stroke-width="2"/>
                                                                                    <circle cx="12" cy="17" r="1" fill="red"/>
                                                                                </svg>
                                                                                <span>${xhr?.responseJSON?.message || 'Something went wrong please try again'}</span>
                                                                                </div>`;
                                                                                paymentErrorMsg.html(errorHTML);
                                                                            }
                                                                        });

                                                                        // const paymentData = {
                                                                        //     payment_method: {
                                                                        //         card: cardNumberElement,
                                                                        //         billing_details: {
                                                                        //             name: formData.cardDetail.cardholdername,
                                                                        //             email: user.email,
                                                                        //             phone: user.phone,
                                                                        //             address: {
                                                                        //                 city: formData?.billingAddress?.city || null,
                                                                        //                 country: formData?.billingAddress?.country || null,
                                                                        //                 line1: formData.billingAddress.address1 || null,
                                                                        //                 line2: formData.billingAddress.address2 || null,
                                                                        //                 postal_code: formData?.billingAddress?.zipcode || null,
                                                                        //                 state: formData?.billingAddress?.state || null
                                                                        //             },
                                                                        //         },
                                                                        //     }
                                                                        // };

                                                                        // stripe.confirmCardPayment(stripeData.ck, paymentData)
                                                                        //     .then(function (result) {
                                                                        //         // Handle the payment result
                                                                        //         if(result.error){
                                                                        //             console.error('Faild to confirm payment:', result?.error);
                                                                        //             toast.show('error', result?.error?.message || 'Something went wrong please try again')
                                                                        //             $btn.prop('disabled', false);
                                                                        //             $btn.html($btnHtml);
                                                                        //             resetStripeElements();
                                                                        //         } else {
                                                                        //             // console.log(result);
                                                                        //             const paymentIntentId = result?.paymentIntent?.id;
                                                                        //             if(paymentIntentId){
                                                                        //                 if(paymentData?.payment_method?.card){
                                                                        //                     delete paymentData.payment_method.card;
                                                                        //                 }

                                                                        //                 try{
                                                                        //                     const checkoutPaymentResponse = checkout($form, data, user, paymentIntentId, $btn, $btnHtml);
                                                                        //                     checkoutPaymentResponse.then((checkoutPayment) => {
                                                                        //                         if(checkoutPayment && checkoutPayment.status){
                                                                        //                             customModal.find('.modal-dialog').removeClass('modal-lg modal-xl');
                                                                        //                             const html = successHtml(checkoutPayment.results.json);
                                                                        //                             customModal.find('.modal-body').html(html);
                                                                        //                             setTimeout(function(){
                                                                        //                                 window.location.href = checkoutPayment.results.json.redirectUrl
                                                                        //                             }, 3000);
                                                                        //                         } else {
                                                                        //                             $btn.prop('disabled', false);
                                                                        //                             $btn.html($btnHtml);
                                                                        //                             console.log(checkoutPaymentResponse);
                                                                        //                             resetStripeElements()
                                                                        //                         }
                                                                        //                     })
                                                                        //                 } catch (error){
                                                                        //                     $btn.prop('disabled', false);
                                                                        //                     $btn.html($btnHtml);
                                                                        //                     console.error('error: ', error);
                                                                        //                     toast.show('error', JSON.stringify(error))
                                                                        //                     resetStripeElements()
                                                                        //                 }

                                                                        //             }
                                                                        //         }
                                                                        //     })


                                                                        return;
                                                                    })

                                                                // }
                                                            } catch (error) {
                                                                console.error('Error fetching config:', error); // Handle the error
                                                            }
                                                        })();



                                                                    }, 1000)

                                                                } else {
                                                                    btn1.prop('disabled', false);
                                                                    btn1.html(btnHtml1);
                                                                }

                                                            })
                                                        })
                                                    } else {

                                                        // goto payment checkout form
                                                        customModal.find('.modal-dialog').addClass('modal-xl').removeClass('modal-lg');
                                                        customModal.find('.modal-body').find('#modal-loader').remove();
                                                        const checkoutFormHtml = generateCheckoutForm(user, data);
                                                        checkoutFormStep = `<div id="step-4">${checkoutFormHtml}</div>`;
                                                        customModal.find('.modal-body').append(checkoutFormStep);
                                                        renderPaymentForm();

                                                        (async function() {
                                                            try {


                                                                // const response = await axios.post('{{ route("checkout.payment.create-payment-intent") }}', {
                                                                //     amount: parseFloat(calculateTotalAmount(data).netAmount),
                                                                //     currency: 'usd',
                                                                //     customer: {
                                                                //         email: user.email,
                                                                //         name: user.firstName + ' ' + user.lastName
                                                                //     }
                                                                // });

                                                                // if(response.data.status){
                                                                    // const stripeData = response.data.results.json;
                                                                    // let stripe, card, elements, cardNumberElement, cardExpiryElement, cardCvcElement;

                                                                    // // Initialize Stripe and Elements
                                                                    // function initializeStripeElements() {
                                                                    //     stripe = Stripe(stripeData.pk, {});
                                                                    //     elements = stripe.elements();

                                                                    //     // Create elements
                                                                    //     cardNumberElement = elements.create('cardNumber', {
                                                                    //         placeholder: 'Card Number',
                                                                    //     });
                                                                    //     cardNumberElement.mount('#card-number-element');

                                                                    //     cardExpiryElement = elements.create('cardExpiry', {
                                                                    //         placeholder: 'MM/YY',
                                                                    //     });
                                                                    //     cardExpiryElement.mount('#card-expiry-element');

                                                                    //     cardCvcElement = elements.create('cardCvc', {
                                                                    //         placeholder: 'CVC',
                                                                    //     });
                                                                    //     cardCvcElement.mount('#card-cvc-element');

                                                                    //     // Add event listeners
                                                                    //     cardNumberElement.on('change', setOutcome);
                                                                    //     cardExpiryElement.on('change', setOutcome);
                                                                    //     cardCvcElement.on('change', setOutcome);
                                                                    // }

                                                                    // // Handle outcome for element change events
                                                                    // function setOutcome(event) {
                                                                    //     const errorElement = document.querySelector('.card-error');
                                                                    //     if (event.error) {
                                                                    //         if(errorElement) errorElement.textContent = event.error.message;
                                                                    //     } else {
                                                                    //         if(errorElement) errorElement.textContent = '';
                                                                    //     }
                                                                    // }

                                                                    // // Function to reset Stripe Elements
                                                                    // function resetStripeElements() {
                                                                    //     // Destroy existing elements
                                                                    //     if (cardNumberElement) cardNumberElement.unmount();
                                                                    //     if (cardExpiryElement) cardExpiryElement.unmount();
                                                                    //     if (cardCvcElement) cardCvcElement.unmount();

                                                                    //     // Reinitialize elements
                                                                    //     initializeStripeElements();
                                                                    // }

                                                                    // initializeStripeElements();

                                                                    // customModal.find('.modal-body').find('#payment-form').find('[type="submit"]').disabled = true
                                                                    const submitButton = customModal.find('.modal-body').find('#payment-form [type="submit"]');
                                                                    const paymentErrorMsg = $('#paymet-error');
                                                                    submitButton.prop('disabled', true);
                                                                    window.addEventListener('message', (event) => {
                                                                        // Always verify the origin to prevent security issues
                                                                        if (event.origin !== 'https://apisandbox.paymentlync.com') {
                                                                            console.log('Invalid origin');
                                                                            return; // Ignore the message if it’s not from the trusted origin
                                                                        }

                                                                        // Handle the received message
                                                                        const data = event?.data;
                                                                        if (data && data?.token) {
                                                                            console.log('Token received 2:', data?.token);

                                                                            // Set the token in the hidden input field
                                                                            const tokenField = document.getElementById('cctoken');
                                                                            if (tokenField) {
                                                                                tokenField.value = data?.token; // Store the received token in the hidden field
                                                                                submitButton.prop('disabled', false);
                                                                                paymentErrorMsg.css({
                                                                                    display: 'none'
                                                                                })
                                                                                paymentErrorMsg.html('')
                                                                            }
                                                                        } else if (data && data?.error) {
                                                                            console.error('Error:', data?.error);
                                                                            paymentErrorMsg.css({
                                                                                display: 'block'
                                                                            })
                                                                            const errorHTML = `<div class="alert-error">
                                                                            <svg xmlns="http://www.w3.org/2000/svg" class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                                                                <circle cx="12" cy="12" r="10" stroke="red" stroke-width="2"/>
                                                                                <line x1="12" y1="8" x2="12" y2="13" stroke="red" stroke-width="2"/>
                                                                                <circle cx="12" cy="17" r="1" fill="red"/>
                                                                            </svg>
                                                                            <span>${data.error}</span>
                                                                            </div>`;
                                                                            paymentErrorMsg.html(errorHTML);
                                                                            // Handle error (e.g., display error message to the user)
                                                                            submitButton.prop('disabled', true);
                                                                        }

                                                                    }, false);

                                                                    customModal.find('.modal-body').find('#payment-form').on('submit', function(e){
                                                                        e.preventDefault();

                                                                        $form = $(this);
                                                                        $btn = $form.find('[type="submit"]');
                                                                        $btnHtml = $btn.html();
                                                                        if(!$form.valid()) return;
                                                                        $btn.html(btnLoader);
                                                                        $btn.prop('disabled', true);

                                                                        let formData = collectPaymentFormData($form);

                                                                        // console.log(formData);
                                                                        // return;

                                                                        const tokenField = document.getElementById('cctoken');
                                                                        const salePayload = {
                                                                            "auto_capture": 1,
                                                                            "customer": {
                                                                                "name": `${user?.firstName} ${user?.lastName}`,
                                                                                "email": `${user?.email}`,
                                                                                "phone": `${user?.phone}`,
                                                                                "create_account": true
                                                                            },
                                                                            "credit_card": {
                                                                                "token": `${tokenField?.value}`,
                                                                                "expiry": (formData?.ccexpiry||'').replace('/', ''),
                                                                                "cvv": formData?.cccvv,
                                                                                "token_type": "fastauth",
                                                                                "save_card": true
                                                                            },
                                                                            "order": {
                                                                                "reference": "",
                                                                                "items": [
                                                                                    {
                                                                                        "name": `${data?.usageFrequency?.dose?.medication?.name} (${data?.usageFrequency?.dose?.doseTitle}) ${data?.usageFrequency?.dose?.medication?.genericForm}`,
                                                                                        "sku": "unreal-candy-coated-chocolate-crispy-quinoa-gems-b",
                                                                                        "product_ref": null,
                                                                                        "desc": `${data?.usageFrequency?.dose?.medication?.name} (${data?.usageFrequency?.dose?.doseTitle}) ${data?.usageFrequency?.dose?.medication?.genericForm}`,
                                                                                        "qty": `${parseInt((data?.usageFrequency?.frequencyTimes*data?.noOfMonths) || 0)}`,
                                                                                        "unit_price": `${parseFloat((data?.usageFrequency?.dose?.pricePerDose) || '0.00').toFixed(2)}`,
                                                                                        "discount_type": "fixed",
                                                                                        "discount_value": 0,
                                                                                        "tax_type": "fixed",
                                                                                        "tax_value": 0,
                                                                                        "final_price": `${parseFloat((data?.usageFrequency?.dose?.pricePerDose*(data?.usageFrequency?.frequencyTimes*data?.noOfMonths) + parseFloat(!data?.doctorVisitWaived ? data?.doctorVisitCharges : 0)) || '0.00' ).toFixed(2)}`
                                                                                    }
                                                                                ],
                                                                                "subtotal": `${parseFloat((data?.usageFrequency?.dose?.pricePerDose*(data?.usageFrequency?.frequencyTimes*data?.noOfMonths) + parseFloat(!data?.doctorVisitWaived ? data?.doctorVisitCharges : 0)) || '0.00').toFixed(2)}`,
                                                                                "discount_amount": "0.00",
                                                                                "tax_amount": "0.00",
                                                                                "shipping_cost": "0.00",
                                                                                "total_amount": `${parseFloat((data?.usageFrequency?.dose?.pricePerDose*(data?.usageFrequency?.frequencyTimes*data?.noOfMonths) + parseFloat(!data?.doctorVisitWaived ? data?.doctorVisitCharges : 0)) || '0.00').toFixed(2)}`,
                                                                                "net_total": `${parseFloat((data?.usageFrequency?.dose?.pricePerDose*(data?.usageFrequency?.frequencyTimes*data?.noOfMonths) + parseFloat(!data?.doctorVisitWaived ? data?.doctorVisitCharges : 0)) || '0.00').toFixed(2)}`,
                                                                                "recurring": null
                                                                            },
                                                                            "currency": "USD",
                                                                            "shipment": {
                                                                                "shipping_address": {
                                                                                    "line_1": `${formData?.shippingAddress?.address1}`,
                                                                                    "line_2": `${formData?.shippingAddress?.address2}`,
                                                                                    "city": `${formData?.shippingAddress?.city}`,
                                                                                    "state": `${states.find(state => state?.value === formData?.shippingAddress?.state)?.name}`,
                                                                                    "zipcode": `${formData?.shippingAddress?.zipcode}`,
                                                                                    "country": `United States`
                                                                                },
                                                                                // "shipping_method": {
                                                                                //     "id": 4,
                                                                                //     "cost": 0,
                                                                                //     "courier": {
                                                                                //         "name": "FastAuth",
                                                                                //         "description": "FastAuth courier service."
                                                                                //     },
                                                                                //     "currency": {
                                                                                //         "code": "USD",
                                                                                //         "symbol": "$"
                                                                                //     },
                                                                                //     "duration": 10,
                                                                                //     "description": "Estimated 8-10 business days",
                                                                                //     "shippingMethod": "Free Shipping"
                                                                                // }
                                                                            },
                                                                            "billing_address": {
                                                                                "line_1": `${formData?.billingAddress?.address1}`,
                                                                                "line_2": `${formData?.billingAddress?.address2}`,
                                                                                "city": `${formData?.billingAddress?.city}`,
                                                                                "state": `${states.find(state => state?.value === formData?.billingAddress?.state)?.name}`,
                                                                                "zipcode": `${formData?.billingAddress?.zipcode}`,
                                                                                "country": `United States`
                                                                            }
                                                                        };

                                                                        // payment
                                                                        $.ajax({
                                                                            url: 'https://apisandbox.fastauth.net/api/transactions/sale',
                                                                            method: 'POST',
                                                                            contentType: 'application/json',
                                                                            headers: {
                                                                                'X-API-KEY': 'q1wyQ5BnmzfLfSRb37KSH91wq5QgUishKPF8iUsSE3AUb7PuBZYuHSjJIwE9D0vd' // Add the X-API-KEY here
                                                                            },
                                                                            data: JSON.stringify(salePayload),
                                                                            success: function(response) {
                                                                                // Handle success response
                                                                                // console.log('Sale created successfully:', response);
                                                                                if(response?.success){

                                                                                    try{

                                                                                        const checkoutPaymentResponse = checkout($form, data, user, response?.results?.data, $btn, $btnHtml);
                                                                                        checkoutPaymentResponse.then((checkoutPayment) => {
                                                                                            if(checkoutPayment && checkoutPayment?.status){
                                                                                                customModal.find('.modal-dialog').removeClass('modal-lg modal-xl');
                                                                                                const html = successHtml(checkoutPayment?.results?.json);
                                                                                                customModal.find('.modal-body').html(html);

                                                                                                paymentErrorMsg.css({
                                                                                                    display: 'none'
                                                                                                })
                                                                                                paymentErrorMsg.html('');

                                                                                                setTimeout(function(){
                                                                                                    window.location.href = checkoutPayment?.results?.json?.redirectUrl
                                                                                                }, 3000);
                                                                                            } else {
                                                                                                $btn.prop('disabled', false);
                                                                                                $btn.html($btnHtml);
                                                                                                console.log(checkoutPaymentResponse);
                                                                                                // resetStripeElements()

                                                                                                paymentErrorMsg.css({
                                                                                                    display: 'block'
                                                                                                })
                                                                                                const errorHTML = `<div class="alert-error">
                                                                                                <svg xmlns="http://www.w3.org/2000/svg" class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                                                                                    <circle cx="12" cy="12" r="10" stroke="red" stroke-width="2"/>
                                                                                                    <line x1="12" y1="8" x2="12" y2="13" stroke="red" stroke-width="2"/>
                                                                                                    <circle cx="12" cy="17" r="1" fill="red"/>
                                                                                                </svg>
                                                                                                <span>${response?.message || 'Something went wrong please try again'}</span>
                                                                                                </div>`;
                                                                                                paymentErrorMsg.html(errorHTML);
                                                                                            }
                                                                                        })
                                                                                    } catch (error){
                                                                                        $btn.prop('disabled', false);
                                                                                        $btn.html($btnHtml);
                                                                                        console.error('error: ', error);
                                                                                        toast.show('error', JSON.stringify(error))
                                                                                        // resetStripeElements()

                                                                                        paymentErrorMsg.css({
                                                                                            display: 'block'
                                                                                        })
                                                                                        const errorHTML = `<div class="alert-error">
                                                                                        <svg xmlns="http://www.w3.org/2000/svg" class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                                                                            <circle cx="12" cy="12" r="10" stroke="red" stroke-width="2"/>
                                                                                            <line x1="12" y1="8" x2="12" y2="13" stroke="red" stroke-width="2"/>
                                                                                            <circle cx="12" cy="17" r="1" fill="red"/>
                                                                                        </svg>
                                                                                        <span>${error?.response?.data?.message || 'Something went wrong please try again'}</span>
                                                                                        </div>`;
                                                                                        paymentErrorMsg.html(errorHTML);
                                                                                    }

                                                                                } else {
                                                                                    console.error('Error creating sale:', response);
                                                                                    submitButton.prop('disabled', false);
                                                                                    submitButton.html($btnHtml);

                                                                                    paymentErrorMsg.css({
                                                                                        display: 'block'
                                                                                    })
                                                                                    const errorHTML = `<div class="alert-error">
                                                                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                                                                        <circle cx="12" cy="12" r="10" stroke="red" stroke-width="2"/>
                                                                                        <line x1="12" y1="8" x2="12" y2="13" stroke="red" stroke-width="2"/>
                                                                                        <circle cx="12" cy="17" r="1" fill="red"/>
                                                                                    </svg>
                                                                                    <span>${response?.message || 'Something went wrong please try again'}</span>
                                                                                    </div>`;
                                                                                    paymentErrorMsg.html(errorHTML);
                                                                                }
                                                                            },
                                                                            error: function(xhr, status, error) {
                                                                                // Handle error response
                                                                                console.error('Error creating sale:', error);
                                                                                submitButton.prop('disabled', false);
                                                                                submitButton.html($btnHtml);

                                                                                paymentErrorMsg.css({
                                                                                    display: 'block'
                                                                                })
                                                                                const errorHTML = `<div class="alert-error">
                                                                                <svg xmlns="http://www.w3.org/2000/svg" class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                                                                    <circle cx="12" cy="12" r="10" stroke="red" stroke-width="2"/>
                                                                                    <line x1="12" y1="8" x2="12" y2="13" stroke="red" stroke-width="2"/>
                                                                                    <circle cx="12" cy="17" r="1" fill="red"/>
                                                                                </svg>
                                                                                <span>${xhr?.responseJSON?.message || 'Something went wrong please try again'}</span>
                                                                                </div>`;
                                                                                paymentErrorMsg.html(errorHTML);
                                                                            }
                                                                        });
                                                                        // console.log(data);
                                                                        // return;

                                                                        // stripe.confirmCardPayment(stripeData.ck, paymentData)
                                                                        //     .then(function (result) {
                                                                        //         // Handle the payment result
                                                                        //         if(result.error){
                                                                        //             console.error('Faild to confirm payment:', result?.error);
                                                                        //             toast.show('error', result?.error?.message || 'Something went wrong please try again')
                                                                        //             $btn.prop('disabled', false);
                                                                        //             $btn.html($btnHtml);
                                                                        //             resetStripeElements()
                                                                        //         } else {
                                                                        //             // console.log(result);
                                                                        //             const paymentIntentId = result?.paymentIntent?.id;
                                                                        //             if(paymentIntentId){
                                                                        //                 if(paymentData?.payment_method?.card){
                                                                        //                     delete paymentData.payment_method.card;
                                                                        //                 }

                                                                        //                 try{
                                                                        //                     const checkoutPaymentResponse = checkout($form, data, user, paymentIntentId, $btn, $btnHtml);
                                                                        //                     checkoutPaymentResponse.then((checkoutPayment) => {
                                                                        //                         if(checkoutPayment && checkoutPayment.status){
                                                                        //                             customModal.find('.modal-dialog').removeClass('modal-lg modal-xl');
                                                                        //                             const html = successHtml(checkoutPayment.results.json);
                                                                        //                             customModal.find('.modal-body').html(html);
                                                                        //                             setTimeout(function(){
                                                                        //                                 window.location.href = checkoutPayment.results.json.redirectUrl
                                                                        //                             }, 3000);
                                                                        //                         } else {
                                                                        //                             $btn.prop('disabled', false);
                                                                        //                             $btn.html($btnHtml);
                                                                        //                             console.log(checkoutPaymentResponse);
                                                                        //                             resetStripeElements()
                                                                        //                         }
                                                                        //                     })
                                                                        //                 } catch (error){
                                                                        //                     $btn.prop('disabled', false);
                                                                        //                     $btn.html($btnHtml);
                                                                        //                     console.error('error: ', error);
                                                                        //                     toast.show('error', JSON.stringify(error))
                                                                        //                     resetStripeElements()
                                                                        //                 }
                                                                        //             }
                                                                        //         }
                                                                        //     })


                                                                        return;
                                                                    })

                                                                // }
                                                            } catch (error) {
                                                                console.error('Error fetching config:', error); // Handle the error
                                                            }
                                                        })();
                                                    }

                                                }, 1000);

                                            })


                                        } else {
                                            customModal.find('.modal-body').find('#step-2').show();
                                        }
                                    })
                                })

                            } else {
                                customModal.find('.modal-body').find('#step-1').show();
                            }
                        });

                    })

                }
            })
        }

        function is_authLogin() {
            const userToken = localStorage.getItem('accessToken');
            const user = JSON.parse(localStorage.getItem('user'));
            return userToken && user?.id ? true : false;
        }

        // Function to check if account exists
        async function checkAccountExists(email) {
            const api = '{{ route('account-exists') }}';
            const method = 'POST';

            try {
                const response = await $.ajax({
                    url: api,
                    method: method,
                    data: {
                        email
                    }
                });

                return await response;
            } catch (error) {
                console.error('Error:', error);
                toast.show('error', error.responseJSON?.message || 'An error occurred while checking the account.');
                return error;
            }
        }

        async function createPatient(email) {
            const api = '{{ route('account.patient.register') }}';
            const method = 'POST';

            try {
                const response = await $.ajax({
                    url: api,
                    method: method,
                    data: {
                        email
                    }
                });

                return await response;
            } catch (error) {
                console.error('Error:', error);
                toast.show('error', error.responseJSON?.message || 'An error occurred while creating the patient.');
                return error;
            }
        }

        async function getDoses(id) {
            const route = '{{ route('medication.get-doses') }}';
            const method = 'GET';

            try {
                const response = await $.ajax({
                    url: route,
                    method: method,
                    data: {
                        medication_id: id
                    }
                });

                return await response;
            } catch (error) {
                console.error('Error:', error);
                toast.show('error', error.responseJSON?.message || 'An error occurred while creating the patient.');
                return error;
            }
        }

        async function getUsageFrequencies(id) {

            const route = '{{ route("medication.doses.get-usage-frequescies") }}';
            const method = 'GET';

            try {
                const response = await $.ajax({
                    url: route,
                    method: method,
                    data: {
                        dose_id: id
                    }
                });

                return await response;
            } catch (error) {
                console.error('Error:', error);
                toast.show('error', error.responseJSON?.message || 'An error occurred while creating the patient.');
                return error;
            }
        }

        async function getSupplyOptions(id) {
            const route = '{{ route("medication.doses.usage-frequencies.get-supply-options") }}';
            const method = 'GET';

            try {
                const response = await $.ajax({
                    url: route,
                    method: method,
                    data: {
                        usage_frequency_id: id
                    }
                });

                return await response;
            } catch (error) {
                console.error('Error:', error);
                toast.show('error', error.responseJSON?.message || 'An error occurred while creating the patient.');
                return error;
            }
        }

        /*function encodeHtmlEntities(str) {
            return str.replace(/'/g, '&#39;').replace(/"/g, '&quot;');
        }*/
        function encodeHtmlEntities(str) {
            return String(str).replace(/[\u00A0-\u9999<>&"'`]/gim, function (i) {
                return '&#' + i.charCodeAt(0) + ';';
            });
        }

        function generateDosesHtml(doses){
            let html = '';
            html += `<p class="mb-3 h4 text-center">Which dose do you prefer, if prescribed?</p>`;

            $.each(doses, function(doseIndex, dose) {

                const doseData = encodeHtmlEntities(JSON.stringify(dose));
                // console.log(doseData);

                html += `<div class="mb-3">
                        <label for="dose-${dose?.id}" class="d-flex btn btn-primary justify-center items-center px-5 py-2">
                            <input type="radio" name="dose" id="dose-${dose?.id}" value="${dose?.id}" class="self-start d-block m-auto"
                            ${dose?.isDefault ? 'checked' : ''} data-content='${doseData}'/>
                            <div class="flex-1">
                                <p class="text-md">${dose?.doseTitle}</p>
                                <p class="text-xs">$${dose?.pricePerDose >= 0 && (dose?.pricePerDose || '0.00').toFixed(2)}</p>
                                ${dose?.isMostPopular ? `<p class="text-xs">(Most Popular)</p>` : ``}
                            </div>
                        </label>
                    </div>`;
            });

            html += `
            <div class="d-flex justify-content-between">
                <button type="button" class="btn btn-secondary d-block" data-action="close">Close</button>
                <button type="button" class="btn btn-primary d-block" data-action="next">Next</button>
            </div>`;

            return html
        }

        function generateUsageFrequenciesHtml(usageFrequencies){
            let html = '';
            html += `<p class="mb-3 h4 text-center">How many times do you anticipate using the medication for sexual activity, if prescribed?</p>`;

            $.each(usageFrequencies, function(usageFrequencyIndex, usageFrequency) {

                const usageFrequencyData = encodeHtmlEntities(JSON.stringify(usageFrequency));

                html += `<div class="mb-3">
                        <label for="usage-frequency-${usageFrequency?.id}" class="d-flex btn btn-primary justify-center items-center px-5 py-2">
                            <input type="radio" name="usage_frequency" id="usage-frequency-${usageFrequency?.id}" value="${usageFrequency?.id}" class="self-start d-block m-auto"
                            ${usageFrequency?.isDefault ? 'checked' : ''} data-content='${usageFrequencyData}'/>
                            <div class="flex-1">
                                <p class="text-md">${usageFrequency?.frequencyTimes} times/${usageFrequency?.frequency}</p>
                                ${usageFrequency?.isMostPopular ? `<p class="text-xs">Most Popular</p>` : ``}
                            </div>
                        </label>
                    </div>`;
            });

            html += `
            <div class="d-flex justify-content-between">
                <button type="button" class="btn btn-primary d-block" data-action="back">Back</button>
                <button type="button" class="btn btn-primary d-block" data-action="next">Next</button>
            </div>`;

            return html
        }

        function generateSupplyOptionsHtml(supplyOptions){

            let html = '';
            html += `<p class="mb-3 h4 text-center">Please select one of the below?</p>`;

            $.each(supplyOptions, function(supplyOptionIndex, supplyOption) {

                const supplyOptionData = encodeHtmlEntities(JSON.stringify(supplyOption));

                html += `<div class="mb-3">
                        <label for="supply-option-${supplyOption?.id}" class="d-flex btn btn-primary justify-center items-center px-5 py-2">
                            <input type="radio" name="supply_option" id="supply-option-${supplyOption?.id}" value="${supplyOption?.id}" class="self-start d-block m-auto"
                            ${supplyOption?.isDefault ? 'checked' : ''} data-content='${supplyOptionData}'/>
                            <div class="flex-1">
                                <p class="text-md">${supplyOption?.noOfMonths || 0} Month Supply</p>
                                <p class="text-xs">(Shipped ${supplyOption?.shippingFrequency || 0})</p>
                                <p class="text-xs">${parseInt(supplyOption?.usageFrequency?.frequencyTimes*supplyOption?.noOfMonths || 0)} X ${supplyOption?.usageFrequency?.dose?.doseTitle} ${supplyOption?.usageFrequency?.dose?.medication?.genericForm}</p>
                                ${supplyOption?.doctorVisitWaived ? `<p class="text-xs">*${(supplyOption?.doctorVisitCharges || '0.00').toFixed(2)} doctor visit Waived</p>` : ``}
                                </div>
                        </label>
                    </div>`;
            });

            html += `
            <div class="d-flex justify-content-between">
                <button type="button" class="btn btn-primary d-block" data-action="back">Back</button>
                <button type="button" class="btn btn-primary d-block" data-action="next">Next</button>
            </div>`;

            return html
        }

        function generatePatientfoForm(){
            return `
            <form action="javascript:void(0)" method="POST" id="patient-form" autocomplete="off">
                    <div class="row">
                        <div class="col-sm-12 col-md-6">
                            <div class="mb-3">
                                <label class="form-label" for="first_name">First Name</label>
                                <input type="text" value="" name="first_name" id="first_name"
                                    class="form-field" placeholder="First Name">
                            </div>
                        </div>
                        <div class="col-sm-12 col-md-6">
                            <div class="mb-3">
                                <label class="form-label" for="last_name">Last Name</label>
                                <input type="text" value="" name="last_name" id="last_name"
                                    class="form-field" placeholder="Last Name">
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-sm-12 col-md-6">
                            <div class="mb-3">
                                <label class="form-label" for="password">Password</label>
                                <input type="password" value="" name="password" id="password"
                                    class="form-field" placeholder="Password">
                            </div>
                        </div>
                        <div class="col-sm-12 col-md-6">
                            <div class="mb-3">
                                <label class="form-label" for="dob">Date of Birth</label>
                                <input type="text" name="dob" id="dob" class="form-field bg-white" placeholder="MM-DD-YYYY" onchange="checkAgeTrashold(this)">
                            </div>
                        </div>
                    </div>

                   <div class="row" id="weightHeightContainer" style="display: none;">
                        <div class="col-sm-12 col-md-6">
                            <div class="mb-3">
                                <label class="form-label" for="weight">Weight</label>
                                <input type="text" name="weight" id="weight" class="form-field" placeholder="0-300" disabled>
                            </div>
                        </div>
                        <div class="col-sm-12 col-md-6">
                            <div class="mb-3">
                                <label class="form-label" for="height">Height (Inches)</label>
                                <input type="text" name="height" id="height" class="form-field" placeholder="0-300 inches" disabled>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-sm-12 col-md-6">
                            <div class="mb-3">
                                <label class="form-label" for="phone_number">Phone Number</label>
                                <input type="hidden" name="phone_type" value="2">
                                <input type="text" name="phone_number"
                                    id="phone_number" class="form-field" placeholder="Phone Number">
                            </div>
                        </div>
                        <div class="col-sm-12 col-md-6">
                            <div class="mb-3">
                                <label class="form-label" for="gender">Gender</label>
                                <select name="gender" id="gender" class="form-select-field">
                                    <option value="1">Male</option>
                                    <option value="2">Female</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-sm-12 col-md-6">
                            <div class="mb-3">
                                <label class="form-label" for="address">Street Address</label>
                                <input type="text" name="address1" id="address" class="form-field"
                                    placeholder="Street address">
                            </div>
                        </div>
                        <div class="col-sm-12 col-md-6">
                            <div class="mb-3">
                                <label class="form-label" for="city">City</label>
                                <input type="text" name="city" id="city" class="form-field" placeholder="City">
                            </div>
                        </div>
                        <div class="col-sm-12 col-md-6">
                            <div class="mb-3">
                                <label class="form-label" for="state">State</label>
                                <select class="form-select-field" id="state" name="state">
                                    <option value="">Select State</option>
                                    `+ (states.map((state) => {
                                        return `<option value="${state?.value}">${state?.name}</option>`;
                                    }).join('')) +`
                                </select>
                            </div>
                        </div>
                        <div class="col-sm-12 col-md-6">
                            <div class="mb-3">
                                <label class="form-label" for="zipcode">Zip/Postal Code</label>
                                <input type="text" name="zipcode" id="zipcode" class="form-field"
                                    placeholder="Zip/Postal Code">
                                <small class="text-muted d-block">
                                    US zip code - 5 or 9 digit format
                                </small>
                            </div>
                        </div>
                        <div class="col-sm-12 col-md-6 d-none">
                            <div class="mb-3">
                                <label class="form-label" for="country">Country</label>
                                <input type="text" name="country" id="country" class="form-field"
                                    placeholder="Country" value="US" readonly>
                                <small class="text-muted d-block">
                                    Please use a 2-letter country code (e.g., US, EG, GB). You can find the full list of
                                    country codes
                                    <a href="https://en.wikipedia.org/wiki/ISO_3166-1_alpha-2#Officially_assigned_code_elements"
                                        target="_blank">here</a>.
                                </small>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-12 d-flex justify-content-between">
                            <button type="button" class="btn btn-primary d-block" data-action="back">
                                Back
                            </button>
                            <button type="submit" class="btn btn-primary d-block">
                               Next
                            </button>

                        </div>
                    </div>
                </form>
            `;
        }

    </script>
    <style>
        .error {
            color: var(--vz-danger);
            margin-top: 4px
        }
    </style>
    <script>
        function renderPatientForm(){

            $.validator.addMethod("regex", function(value, element, regexp) {
                var re = new RegExp(regexp);
                return this.optional(element) || re.test(value);
            }, "Invalid format");

            $('#patient-form').validate({
                rules: {
                    address1: {
                        required: true
                    },
                    city: {
                        required: true
                    },
                    state: {
                        required: true
                    },
                    zipcode: {
                        required: true,
                        zipCodeFormat: true // Custom method for zip code format validation
                    },
                    country: {
                        required: true,
                        countryCodeFormat: true // Custom method for country code format validation
                    },
                    first_name: {
                        required: true,
                        maxlength: 50 // Assuming a maximum length for first name
                    },
                    last_name: {
                        required: true,
                        maxlength: 50 // Assuming a maximum length for last name
                    },
                    password: {
                        required: true
                    },
                    dob: {
                        required: true,
                        regex: /^(0[1-9]|1[0-2])-(0[1-9]|[1-2][0-9]|3[0-1])-(19|20)\d{2}$/
                    },
                    phone_number: {
                        required: true,
                    },
                    gender: {
                        required: true,
                        accept: "0|1|2|9" // Assuming ISO 5218 values
                    }
                },
                messages: {
                    address1: {
                        required: 'address is required'
                    },
                    city: {
                        required: 'City is required'
                    },
                    state: {
                        required: 'State is required'
                    },
                    zipcode: {
                        required: 'Zip/Postal Code is required',
                        zipCodeFormat: 'Invalid zip/postal code format.'
                    },
                    country: {
                        required: 'Country is required',
                        countryCodeFormat: 'Invalid country code format. Use 2-letter codes like "US", "EG", "GB".'
                    },
                    first_name: {
                        required: 'First Name is required',
                        maxlength: 'First Name cannot exceed 50 characters'
                    },
                    last_name: {
                        required: 'Last Name is required',
                        maxlength: 'Last Name cannot exceed 50 characters'
                    },
                    password: {
                        required: 'Password is required'
                    },
                    dob: {
                        required: 'Date of Birth is required',
                        regex: "Please enter a valid date in MM-DD-YYYY format."
                    },
                    phone_number: {
                        required: 'Phone Number is required',
                    },
                    gender: {
                        required: 'Gender is required',
                        accept: 'Please select a valid gender option'
                    }
                }
            });

            // Custom method for zip code format validation
            $.validator.addMethod("zipCodeFormat", function(value, element) {
                // Regex pattern to match US (12345 or 12345-6789) and CA (A1A 1A1) zip/postal codes
                const usOrCaZipRegex = /^\d{5}(-\d{4})?$|^[A-Za-z]\d[A-Za-z] \d[A-Za-z]\d$/;
                return this.optional(element) || usOrCaZipRegex.test(value.trim());
            }, "Please enter a valid zip/postal code format.");



            // Custom method for country code format validation
            $.validator.addMethod("countryCodeFormat", function(value, element) {
                // Regex pattern for 2-letter country code (ISO 3166-1 alpha-2)
                const countryCodeRegex = /^[A-Z]{2}$/;
                return this.optional(element) || countryCodeRegex.test(value.trim());
            }, "Please enter a valid 2-letter country code.");

            $('#phone_number').on('input', function() {
                var formattedPhoneNumber = maskPhoneNumber($(this).val());
                $(this).val(formattedPhoneNumber);
            });

            $('#ZipCode').on('input', function() {
                // console.log(validateZipCode(this.value))
            })

            $(document).ready(function() {
                $('#dob').inputmask("99-99-9999", { placeholder: "MM-DD-YYYY" });
            });
            flatpickr($('[data-provider="flatpickr"]'), {
                maxDate: '{{ date('m/d/Y', strtotime('-12 months')) }}',
                minDate: '{{ date('m/d/Y', strtotime('-100 years')) }}',
                dateFormat: 'm/d/Y'
            });


        }

        function checkAgeTrashold(obj) {
            const ageThreshold = 18; // Adjust as needed
            const dob = moment(obj.value, 'MM-DD-YYYY'); // Ensure format matches input
            const today = moment();

            // Check if dob is valid before calculating age
            if (!dob.isValid()) {
                console.error("Invalid Date Format");
                return;
            }

            const age = today.diff(dob, 'years');
            const weightHeightContainer = $('#weightHeightContainer');

            if (age <= ageThreshold) {
                weightHeightContainer.show();
                weightHeightContainer.find('input').prop('disabled', false);
            } else {
                weightHeightContainer.hide();
                weightHeightContainer.find('input').prop('disabled', true);
            }
        }
        async function updatePaitent(user, form){

            if(!form.valid()) return;

            const route = `{{ route('api.patient.complete-profile') }}`;
            const method = 'POST';
            let formData = collectPatientFormData(form);
            formData['user_id'] = user?.id
            try {
                const response = await $.ajax({
                    url: route,
                    method: method,
                    contentType: 'application/json',
                    dataType: 'json',
                    data: JSON.stringify(formData),
                });

                return await response;
            } catch (error) {
                console.error('Error:', error);
                toast.show('error', error.responseJSON?.message || 'An error occurred while creating the patient.');
                return false;
            }
        }

        function collectPatientFormData($form) {
            var formData = {};
            formData['address'] = {};

            $form.serializeArray().forEach(function(item) {
                if (!$form.find(`[name="${item?.name}"]`).prop('disabled')) {
                    const name = item?.name.toLowerCase();
                    const addressFields = ['country', 'state', 'zipcode', 'city', 'address1', 'address2'];

                    // Check if the name matches any address field
                    if (addressFields.some(field => name.includes(field))) {
                        // Extract the key name for address and add to address object
                        const fieldKey = addressFields.find(field => name.includes(field));
                        formData['address'][fieldKey] = item?.value;
                    } else {
                        // Add to the main formData object
                        formData[name] = item?.value;
                    }
                }
            });

            return formData;
        }

        function generateCheckoutForm(user, data){

            let html = `<form action="javascript:void(0)" method="POST" id="payment-form" autocomplete="off">
                <div class="row">
                    <div class="col-sm-12 col-md-7">
                        <div class="card card-full border-0 p-0 shadow-none">
                            <div class="card-header border-0 p-0">
                                <div class="h5">Payment Detail</div>
                            </div>
                            <div class="card-body border-0 p-0">
                                <div class="row mb-3">
                                    <div class="col-12">
                                        <div class="mb-3">
                                            <label class="form-label" for="CardHolderName">Card Holder Name</label>
                                            <input type="text" name="CardHolderName"
                                                id="CardHolderName" class="form-field" placeholder="Card Holder Name" value="${[user?.firstName, user?.lastName].join(' ')}">
                                        </div>
                                    </div>
                                    <iframe
                                        src="https://apisandbox.paymentlync.com/v2/tokenizer/?css=%23cardNumber%7Bpadding%3A10px%7D"
                                        style="height: 67px; width: 100%;"
                                        frameborder="0"
                                        title="FastAuth Tokenizer">
                                    </iframe>
                                    <input type="hidden" name="cctoken" id="cctoken" />
                                </div>
                                 <div class="row" style="margin-top: -28px;">
                                    <div class="col-6">
                                        <input type="text" name="ccexpiry" id="ccexpiry" class="mb-3" placeholder="MM/YY" value="">
                                    </div>
                                    <div class="col-6">
                                        <input type="text" name="cccvv" id="cccvv" class="mb-3" placeholder="CVV" value="">
                                    </div>
                                    <style>#ccexpiry,#cccvv{padding:10px;background-color:transparent;border: 1px solid var(--secondary);border-radius:0.25rem;width:100%;margin-top:0;font-family:inherit;font-feature-settings:inherit;font-variation-settings:inherit;font-size:100%;font-weight:inherit;line-height:inherit;letter-spacing:inherit;color:inherit;margin:0}#ccexpiry:focus,#cccvv:focus{box-shadow:none;}</style>
                                    <div class="col-12"><p id="paymet-error" class="text-danger mb-3" style="display:none"></p></div>
                                </div>
                                <div class="row">
                                    <div class="col-12">
                                        <div class="h5">Billing Detail</div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-sm-12 col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label" for="billing_address1">Street Address</label>
                                            <input type="text" name="billing_address1" id="billing_address1" class="form-field"
                                                placeholder="Street Address" value="${user?.address?.address1}">
                                        </div>
                                    </div>
                                    <div class="col-sm-12 col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label" for="billing_city">City</label>
                                            <input type="text" name="billing_city" id="billing_city" class="form-field"
                                                placeholder="city" value="${user?.address?.city}">
                                        </div>
                                    </div>
                                    <div class="col-sm-12 col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label" for="billing_state">State/Province</label>
                                            <select class="form-select-field" id="billing_state" name="billing_state">
                                                <option value="">Select State</option>
                                                `+ (states.map((state) => {
                                                    return `<option value="${state?.value}" ${user?.address?.state==state?.value ? 'selected' : ''}>${state?.name}</option>`;
                                                }).join('')) +`
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-sm-12 col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label" for="billing_zipcode">Zip/Postal Code</label>
                                            <input type="text" name="billing_zipcode" id="billing_zipcode" class="form-field"
                                                placeholder="Zip/Postal Code" value="${user?.address?.zip}">
                                            <small class="text-muted d-block">
                                                US zip code - 5 or 9 digit format
                                            </small>
                                        </div>
                                    </div>
                                    <div class="col-sm-12 col-md-6 d-none">
                                        <div class="mb-3">
                                            <label class="form-label" for="billing_country">Country</label>
                                            <input type="text" name="billing_country" id="billing_country" class="form-field"
                                                placeholder="Country" value="US" readonly>
                                            <small class="text-muted d-block">
                                                Please use a 2-letter country code (e.g., US, EG, GB). You can find the full list of
                                                country codes
                                                <a href="https://en.wikipedia.org/wiki/ISO_3166-1_alpha-2#Officially_assigned_code_elements"
                                                    target="_blank">here</a>.
                                            </small>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-12">
                                        <div class="mb-3 d-flex gap-2">
                                            <input type="checkbox" id="same_as_billing_address" value"1" checked>
                                            <label class="form-label" for="same_as_billing_address">Shipping Address same as Billing Address</label>
                                        </div>
                                    </div>
                                </div>
                                <div class="row" id="shippingAddressSection" style="display:none">
                                    <div class="col-12">
                                        <div class="h5">Shipping Detail</div>
                                    </div>
                                    <div class="col-sm-12 col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label" for="shipping_address1">Street Address</label>
                                            <input type="text" name="shipping_address1" id="shipping_address1" class="form-field"
                                                placeholder="Street Address" value="">
                                        </div>
                                    </div>
                                    <div class="col-sm-12 col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label" for="shipping_city">City</label>
                                            <input type="text" name="shipping_city" id="shipping_city" class="form-field"
                                                placeholder="city" value="">
                                        </div>
                                    </div>
                                    <div class="col-sm-12 col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label" for="shipping_state">State/Province</label>
                                            <select class="form-select-field" id="shipping_state" name="shipping_state">
                                                <option value="">Select State</option>
                                                `+ (states.map((state) => {
                                                    return `<option value="${state?.value}">${state?.name}</option>`;
                                                }).join('')) +`
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-sm-12 col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label" for="shipping_zipcode">Zip/Postal Code</label>
                                            <input type="text" name="shipping_zipcode" id="shipping_zipcode" class="form-field"
                                                placeholder="Zip/Postal Code" value="">
                                            <small class="text-muted d-block">
                                                US zip code - 5 or 9 digit format
                                            </small>
                                        </div>
                                    </div>
                                    <div class="col-sm-12 col-md-6 d-none">
                                        <div class="mb-3">
                                            <label class="form-label" for="shipping_country">Country</label>
                                            <input type="text" name="shipping_country" id="shipping_country" class="form-field"
                                                placeholder="Country" value="US" readonly>
                                            <small class="text-muted d-block">
                                                Please use a 2-letter country code (e.g., US, EG, GB). You can find the full list of
                                                country codes
                                                <a href="https://en.wikipedia.org/wiki/ISO_3166-1_alpha-2#Officially_assigned_code_elements"
                                                    target="_blank">here</a>.
                                            </small>
                                        </div>
                                    </div>
                                </div>
                                <p class="text-sm text-gray-700" style="max-width:28rem">
                                    By clicking <span class="font-medium text-black">"Pay"</span>, I agree to the
                                    <a href="{{ route('web.terms-and-conditions') }}"
                                    target="_blank" class="text-blue-600 hover:underline font-medium">Terms and Conditions</a> and acknowledge the
                                    <a href="{{route('web.privacy-policy')}}" target="_blank" class="text-blue-600 hover:underline font-medium">Privacy Policy</a>.
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-12 col-md-5">
                        <div class="card card-full border-0 p-0 shadow-none">
                            <div class="card-header border-0 p-0"><div class="h5">Your Order Summary</div></div>
                            <div class="card-body border-0 p-0">
                                <ul class="list-group">
                                    <li class="list-group-item d-flex justify-between p-2">
                                        <img src="${data?.usageFrequency?.dose?.medication?.image}" style="width: 180px;object-fit: contain;display:block;margin:auto"/>
                                    </li>
                                    <li class="list-group-item d-flex justify-between p-2">
                                        <span class="fw-semibold">Customer Name</span>
                                        <span class="text-end">${[user?.firstName, user?.lastName].join(' ')}</span>
                                    </li>
                                    <li class="list-group-item d-flex justify-between p-2">
                                        <span class="fw-semibold">Customer Email</span>
                                        <span class="text-end">${user?.email}</span>
                                    </li>
                                    <li class="list-group-item d-flex justify-between p-2">
                                        <span class="fw-semibold">Medication</span>
                                        <span class="text-end">${data?.usageFrequency?.dose?.medication?.name} (${data?.usageFrequency?.dose?.doseTitle}) ${data?.usageFrequency?.dose?.medication.genericForm}</span>
                                    </li>
                                    <li class="list-group-item d-flex justify-between p-2">
                                        <span class="fw-semibold">Qty</span>
                                        <span class="text-end">${parseInt(data?.usageFrequency?.frequencyTimes*data?.noOfMonths || 0)}</span>
                                    </li>
                                    <!--<li class="list-group-item d-flex justify-between p-2">
                                        <span class="fw-semibold">Frequency</span>
                                        <span class="text-end">${data?.usageFrequency?.frequencyTimes || 0} times/${data?.usageFrequency?.frequency}</span>
                                    </li>-->
                                    <li class="list-group-item d-flex justify-between p-2">
                                        <span class="fw-semibold">Shipping</span>
                                        <span class="text-end text-capitalize">${data?.shippingFrequency}</span>
                                    </li>
                                    <li class="list-group-item d-flex justify-between p-2">
                                        <span class="fw-semibold">Price Per Dose</span>
                                        <span class="text-end">$${parseFloat(data?.usageFrequency?.dose?.pricePerDose||'0.00').toFixed(2)}</span>
                                    </li>
                                    <li class="list-group-item d-flex justify-between p-2">
                                        <span class="fw-semibold">Amount</span>
                                        <span class="text-end">$${parseFloat((data?.usageFrequency?.dose?.pricePerDose*(data?.usageFrequency?.frequencyTimes*data?.noOfMonths)) || '0.00').toFixed(2)}</span>
                                    </li>
                                    <li class="list-group-item d-flex justify-between p-2">
                                        <span class="fw-semibold">Doctor Visiting Charges</span>
                                        <span class="text-end">$${(data?.doctorVisitCharges || 0).toFixed(2)}</span>
                                    </li>
                                    ${
                                        data?.doctorVisitWaived
                                        ? `
                                            <li class="list-group-item d-flex justify-between p-2">
                                                <span class="fw-semibold">Sub Total</span>
                                                <span class="text-end">$${parseFloat((data?.usageFrequency?.dose?.pricePerDose*(data?.usageFrequency?.frequencyTimes*data?.noOfMonths) + parseFloat(data?.doctorVisitCharges) || '0.00')).toFixed(2)}</span>
                                            </li>
                                            <li class="list-group-item d-flex justify-between p-2">
                                                <span class="fw-semibold">Discount</span>
                                                <span class="text-end">($${(parseFloat(data?.doctorVisitCharges || '0.00')).toFixed(2)})</span>
                                            </li>`
                                        : ``
                                    }
                                    <li class="list-group-item d-flex justify-between p-2">
                                        <span class="fw-semibold">Total</span>
                                        <span class="text-end">$${parseFloat((data?.usageFrequency?.dose?.pricePerDose*(data?.usageFrequency?.frequencyTimes*data?.noOfMonths) + parseFloat(!data?.doctorVisitWaived ? data?.doctorVisitCharges : 0) ) || '0.00').toFixed(2)}</span>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-12">
                        <button type="submit" class="btn btn-primary d-block m-auto" id="submitBtn">
                            Pay $${parseFloat((data?.usageFrequency?.dose?.pricePerDose*(data?.usageFrequency?.frequencyTimes*data?.noOfMonths) + parseFloat(!data?.doctorVisitWaived ? data?.doctorVisitCharges : 0) ) || 0.00).toFixed(2)}
                        </button>
                    </div>
                </div>
            </form>
            `;

            return html;

        }

        function renderPaymentForm(){
            $('#payment-form').validate({
                rules: {
                    address1: {
                        required: true
                    },
                    city: {
                        required: true
                    },
                    state: {
                        required: true
                    },
                    zipcode: {
                        required: true,
                        zipCodeFormat: true // Custom method for zip code format validation
                    },
                    country: {
                        required: true,
                        countryCodeFormat: true // Custom method for country code format validation
                    },
                    CardHolderName: {
                        required: true
                    },
                    cardNo: {
                        required: true,
                    },
                    ccexpiry: {
                        required: true,
                        validExpiryDate: true
                    },
                    cccvv: {
                        required: true
                    }
                },
                messages: {
                    address1: {
                        required: 'Address is required'
                    },
                    city: {
                        required: 'City is required'
                    },
                    state: {
                        required: 'State is required'
                    },
                    zipcode: {
                        required: 'Zip/Postal Code is required',
                        zipCodeFormat: "Invalid zip/postal code format."
                    },
                    country: {
                        required: 'Country is required',
                        countryCodeFormat: "Invalid country code format. Use 2-letter codes like 'US', 'EG', 'GB'."
                    },
                    CardHolderName: {
                        required: 'Card holder name is required'
                    },
                    cardNo: {
                        required: 'Card number is required'
                    },
                    ccexpiry: {
                        required: 'Card expiry date is required',
                        validExpiryDate: 'Card expiry date is invalid'
                    },
                    cccvv: {
                        required: 'CVC is required'
                    },
                }
            });

            $.validator.addMethod("validExpiryDate", function(value, element) {
                const parts = value.split('/');
                if (parts.length === 2) {
                    const month = parseInt(parts[0], 10);
                    const year = parseInt(parts[1], 10);
                    const currentYear = Number(new Date().getFullYear().toString().slice(-2));
                    return !(month > 12 || year < currentYear);
                }
                return false; // Invalid format
            }, "Invalid expiration date");

            $.validator.addMethod("zipCodeFormat", function(value, element) {
                // Regex pattern to match US (12345 or 12345-6789) and CA (A1A 1A1) zip/postal codes
                const usOrCaZipRegex = /^\d{5}(-\d{4})?$|^[A-Za-z]\d[A-Za-z] \d[A-Za-z]\d$/;
                return this.optional(element) || usOrCaZipRegex.test(value.trim());
            }, "Please enter a valid zip/postal code format.");

            // Custom method for country code format validation
            $.validator.addMethod("countryCodeFormat", function(value, element) {
                // Regex pattern for 2-letter country code (ISO 3166-1 alpha-2)
                const countryCodeRegex = /^[A-Z]{2}$/;
                return this.optional(element) || countryCodeRegex.test(value.trim());
            }, "Please enter a valid 2-letter country code.");



            // $('#cardNo').on('input', function() {
            //     var input = $(this).val();
            //     // Remove all spaces from the input
            //     input = input.replace(/\s+/g, '');

            //     // Allow only digits
            //     input = input.replace(/\D/g, '');

            //     // Allow only 16 digits
            //     if (input.length > 16) {
            //         input = input.substring(0, 16);
            //     }

            //     // Add spaces every 4 digits for readability
            //     var formattedNumber = input.replace(/(.{4})/g, '$1 ').trim();
            //     $(this).val(formattedNumber);
            //     $('[name="CardNumber"]').val(formattedNumber.replace(/\s+/, ''))
            // }).on('change', function() {
            //     const cardNo = $(this).val().replace(/\s+/g, '');
            //     $('#cardNo').val(maskCreditCard(cardNo))
            //     $('[name="CardNumber"]').val(cardNo.replace(/\s+/, ''))
            // });

            $('#ccexpiry').inputmask('99/99', {
                placeholder: '',
                showMaskOnHover: false,
            });

            $('#cccvv').inputmask('9999', {
                placeholder: '',
                showMaskOnHover: false,
            });



            $('#phone_number').on('input', function() {
                var formattedPhoneNumber = maskPhoneNumber($(this).val());
                $(this).val(formattedPhoneNumber);
            });



            $('#ZipCode').on('input', function() {
                // console.log(validateZipCode(this.value))
            })

            $('#same_as_billing_address').on('change', function(){
                if($(this).prop('checked')){
                    $('#shippingAddressSection').slideUp();
                } else {
                    $('#shippingAddressSection').slideDown();
                }
            })
        }

        function collectPaymentFormData($form) {
            var formData = {};
            formData['billingAddress'] = {};
            formData['shippingAddress'] = {};
            formData['cardDetail'] = {};

            $form.serializeArray().forEach(function(item) {
                if (!$form.find(`[name="${item.name}"]`).prop('disabled')) {
                    const name = item.name.toLowerCase();
                    const billingAddressField = ['billing_country', 'billing_state', 'billing_zipcode', 'billing_city', 'billing_address1', 'billing_address2'];
                    const shippingAddressField = ['shipping_country', 'shipping_state', 'shipping_zipcode', 'shipping_city', 'shipping_address1', 'shipping_address2'];
                    const cardFields = ['cardexpiry', 'cardholdername', 'cardnumber', 'cvc'];

                    if (billingAddressField.some(field => name.includes(field))) {
                        const fieldKey = billingAddressField.find(field => name.includes(field));
                        formData['billingAddress'][fieldKey.replace('billing_', '')] = item?.value;
                    } else if (shippingAddressField.some(field => name.includes(field))) {
                        const fieldKey = shippingAddressField.find(field => name.includes(field));
                        formData['shippingAddress'][fieldKey.replace('shipping_', '')] = item?.value;
                    } else if (cardFields.some(field => name.includes(field))) {
                        const fieldKey = cardFields.find(field => name.includes(field));
                        formData['cardDetail'][fieldKey] = item?.value;
                    } else {
                        formData[name] = item?.value;
                    }
                }
            });

            // Handle "same as billing address" checkbox
            if ($form.find('#same_as_billing_address').is(':checked')) {
                formData['shippingAddress'] = { ...formData['billingAddress'] };
            }

            return formData;
        }

        // function maskCreditCard(input) {
        //         // Remove all spaces from the input
        //         input = input.replace(/\s+/g, '');

        //         // Allow only digits
        //         input = input.replace(/\D/g, '');

        //         // Allow only 16 digits
        //         if (input.length > 16) {
        //             input = input.substring(0, 16);
        //         }

        //         // Mask the middle digits
        //         var maskedNumber = input.slice(0, 2) + '********' + input.slice(-4);

        //         // Add spaces every 4 digits for readability
        //         var formattedNumber = maskedNumber.replace(/(.{4})/g, '$1').trim();

        //         return formattedNumber;
        //     }

            function maskPhoneNumber(phoneNumber) {
                // Remove all non-digit characters from the phone number
                var cleanNumber = phoneNumber.replace(/\D/g, '');

                if (cleanNumber?.length === 0) return '';

                // Check if the phone number is empty or less than 10 digits
                if (cleanNumber?.length > 0 || cleanNumber?.length < 10) {
                    // Extract the area code, prefix, and line number
                    var areaCode = cleanNumber.substring(0, 3);
                    var prefix = cleanNumber.substring(3, 6);
                    var lineNumber = cleanNumber.substring(6, 10);

                    // Return the masked phone number
                    return `(${areaCode}) ${prefix}-${lineNumber}`
                }
            }
            function validateZipCode(zipCode) {
                // Regex pattern to match US (12345 or 12345-6789) and CA (A1A 1A1) zip/postal codes
                const usOrCaZipRegex = /^\d{5}(-\d{4})?$|^[A-Za-z]\d[A-Za-z] \d[A-Za-z]\d$/;

                // Remove leading and trailing whitespace from zipCode
                zipCode = zipCode.trim();

                // Test the zipCode against the regex pattern
                return usOrCaZipRegex.test(zipCode);
            }


            async function checkout(form, data, user, payment_response, $btn, $btnHtml){

                if(!form.valid()) return;
                const btn = form.find('[type="submit"]');
                let formData = collectPaymentFormData(form);
                const route = `{{ route('checkout.create-order') }}`;
                const method = 'POST';
                formData['customerDetail'] = {
                    name: `${user?.firstName} ${user?.lastName}`,
                    email: user?.email,
                    address: user?.address,
                    patient_id: user?.patient?.patientId,
                };


                const usageFrequency = data?.usageFrequency;
                const medication = usageFrequency?.dose?.medication;
                const dose = usageFrequency?.dose;
                const doctorVisitCharges = parseFloat(data?.doctorVisitWaived ? 0 : (data?.doctorVisitCharges || '0.00')).toFixed(2);
                const productPrice = ((dose?.pricePerDose * usageFrequency?.frequencyTimes) || '0.00').toFixed(2);
                const shippingFrequencyAmount = parseFloat((parseFloat(productPrice)*data?.noOfMonths) || '0.00').toFixed(2)
                const netAmount = (parseFloat(doctorVisitCharges) + parseFloat(shippingFrequencyAmount) || '0.00').toFixed(2);

                const product = {
                    product_id: medication?.id,
                    product_name: medication?.name,
                    product_form: medication?.genericForm,
                    dose_id: dose?.id,
                    dose: `${dose?.doseTitle}`,
                    frequency_times: usageFrequency?.frequencyTimes,
                    frequency: `${usageFrequency?.frequencyTimes} times/${usageFrequency?.frequency}`,
                    frequency_id: usageFrequency?.id,
                    supply_id: data?.id,
                    no_of_months: data?.noOfMonths || 0,
                    shipping_frequency: data?.shippingFrequency || 0,
                    doctor_visit_charges: Number(doctorVisitCharges || 0),
                    doctor_visit_waived: data?.doctorVisitWaived,
                    price: Number(dose?.pricePerDose||0).toFixed(2),
                    amount: Number(productPrice || 0),
                    sub_total: Number(shippingFrequencyAmount || 0),
                    net_amount: Number(netAmount || 0),
                    prescription: {
                        compound_id: usageFrequency?.compoundId,
                        type: usageFrequency?.type,
                        refill: usageFrequency?.refill,
                        quantity: usageFrequency?.quantity,
                        direction: usageFrequency?.direction
                    }
                };

                formData['product'] = {
                    items: [product],
                    amount: product?.net_amount
                };

                formData['md_ques_id'] = medication?.mdQuesId;
                formData['payment_response'] = payment_response;

                try {
                    const response = await $.ajax({
                        url: route,
                        method: method,
                        contentType: 'application/json',
                        dataType: 'json',
                        data: JSON.stringify(formData),
                    });

                    return await response;
                } catch (error) {
                    console.error('Error:', error);
                    toast.show('error', error.responseJSON?.message || 'An error occurred while creating the patient.');
                    $btn.prop('disabled', false);
                    $btn.html($btnHtml);
                    return error;
                }
            }

            function successHtml(data) {
                return `
                    <div class="mb-3 h4 text-center text-success">Order Placed And Payment Successful</div>
                    <p class="text-muted text-center mb-3">
                        Thank you, ${data?.patient?.user?.firstName} ${data?.patient?.user?.lastName}!
                    </p>
                    <p class="text-muted text-center mb-3">
                        Your order <strong>#${data?.order?.orderNo}</strong> has been successfully placed, and your payment has been ${data?.transaction?.statusMessage} with account ${data?.transaction?.cardNumberLast4} $${data?.transaction?.amount}?.
                    </p>
                    <p class="text-muted text-center mb-3">
                        We have sent a confirmation email to <strong>${data?.transaction?.email}</strong>.
                    </p>
                    <p class="text-muted text-center mb-3">
                        We are redirecting in 3s... or <a href="${data?.redirectUrl}" class="text-underline text-primary fw-semibold">click here</a> to redirect.
                    </p>
                `;
            }

    </script>
    <style>
        .alert-error {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 12px 16px;
            background-color: #ffe5e5;
            color: #b00020;
            border: 1px solid #f5c2c2;
            border-radius: 6px;
            font-weight: 500;
        }
        .alert-error .icon {
            width: 20px;
            height: 20px;
        }
    </style>
@endsection
