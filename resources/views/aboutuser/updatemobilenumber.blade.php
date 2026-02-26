@include('layout.header')
<link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700&display=swap" rel="stylesheet">
<!-- <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" integrity="sha384-rbsA2VBKQhggwzxH7pPCaAqO46MgnOM80zW1RWuH61DGLwZJEdK2Kadq2F9CUG65" crossorigin="anonymous"> -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.3/css/intlTelInput.min.css" />
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/css/intlTelInput.css">
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/js/intlTelInput.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/js/utils.js"></script>
<script src="https://apis.google.com/js/platform.js" async defer></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/flag-icon-css/3.5.0/css/flag-icon.min.css">
<style>
    .hide {
        display: none;
    }
    .error-message {
        color: #8B4A26;
        margin-top: 5px;
        font-size: 14px;
    }
</style>

<main class="middle_box">
    <section class="aboutuser_pages">
        <div class="container">
            <div class="row">
                <div class="col-lg-2">
            
                </div>
                <div class="col-lg-10">
                    <div class="profile_name_heading">
                        <?php
                        $loggedInUser = session()->get('userdata', []);
                        $Username=$loggedInUser['name'];
                        ?>
                        <div class="heading m-0">
                            Welcome<span> {{$Username}}</span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-2">
                    @include('aboutuser/aboutuser-leftmenu')
                </div>
                <div class="col-lg-10">
                    <div class="user_rightside">

                        <div class="row justify-content-end align-items-center h-100">
                            @php $updateField = last(request()->segments()); @endphp
                        
                            <input type="hidden" class="input_text" id="user_id" name="user_id" value="{{$userdata['id']}}">
                            <input type="hidden" id="NODE_APP_URL" value="{{ env('NODE_APP_URL') }}" />
                            <input type="hidden" id="lastid" name="lastid" />
                            <input type="hidden" class="input_text" id="whtsappval" name="whtsappval" value="{{$userdata['whatsapp_flag']}}">

                            @if($updateField == 'mobile')
                            <div class="col-lg-6 d-flex justify-content-center">
                                <img class="updatemobilenumber_img" src="{{ENV('APP_URL')}}assets/images/update-contact.webp" class="img-fluid">
                            </div>
                            <div class="col-lg-6 mt-lg-0 mt-5">
                                <div class="updatenumber">
                                        <div id="otpsuccessmessagephone"></div>
                                        <div class="heading">@if($userdata['user_phone'])Update @else Add @endif Mobile Number</div>
                                        <div class="div">
                                            <div class="input_filed_box">
                                                <div class="label_list2">
                                                    <div class="country_code_dropbox"></div>
                                                    <!-- <label for="">Enter Mobile Number <span style="color: red">*</span></label> -->
                                                    <div class="mobile_number_country_box">
                                                        <div id="phone-container" class="input-group">
                                                            <input
                                                                type="text"
                                                                class="mobile_textbox input_text"
                                                                id="phone"
                                                                formControlName="user_phone"
                                                                name="user_phone"
                                                                value="{{$userdata['user_phone'] ?? ''}}"
                                                                inputmode="numeric"
                                                                oninput="this.value = this.value.replace(/\D+/g, '')"
                                                            />
                                                            <?php $country_code = $userdata['country_code']; $country_code = str_replace('+', '',
                                                            $country_code); ?>
                                                            <input
                                                                type="hidden"
                                                                class="input_text"
                                                                id="country_code"
                                                                name="country_code"
                                                                value="{{ $country_code }}"
                                                            />
                                                        </div>
                                                        <!-- <div class="label_position"><span style="color: red;">*</span></div> -->
                                                        <input type="hidden" name="address_id" value="{{ $data['address_id'] ?? '' }}" />
                                                        <input type="hidden" id="selected_flag_emoji" name="selected_flag_emoji" />
                                                        <?php $user = session()->get('userdata'); // print_r($user);exit; //
                                                        if(isset($data['countrycode']) && !empty($data['countrycode'])) // { // $currentCountryCode =
                                                        $data['countrycode']; // }else{ // $currentCountryCode = $user['country_code']; // }
                                                        $currentCountryCode = $user['country_code']; $currentCountryCode = str_replace('+', '',
                                                        $country_code); ?>
                                                        <input
                                                            type="hidden"
                                                            id="currentcountrycode"
                                                            name="currentcountrycode"
                                                            value="{{ $currentCountryCode }}"
                                                        />
                                                        <input
                                                            type="hidden"
                                                            class="input_text"
                                                            id="flagcode"
                                                            name="flagcode"
                                                            value="{{$userdata['flag_code']}}"
                                                        />
                                                    </div>
                                                </div>
                                                <div class="error-message" id="phone-error"></div>
                                            </div>
                                            <div class="otp-verification-box" style="display: none">
                                                <div class="otp-messagemobile">
                                                    Please enter the OTP to verify your Mobile number:
                                                </div>
                                                <input
                                                    type="text"
                                                    style="width: 180px; margin: 0 20px 0 0"
                                                    class="otp-input input_text"
                                                    placeholder="Enter OTP"
                                                    id="otpValuephone"
                                                    name="otpValuephone"
                                                />
                                                <button class="otp-submit-button red_button" id="submitOtpmobile">Verify OTP</button>
                                            </div>
                                            <div id="otpmessagephone"></div>
                                        </div>
                                        <div class="updatemobilenum">
                                            @if($userdata['user_phone'])
                                            <input type="button" id="btn_mobile" class="red_button" value="Update" />
                                            @else
                                            <input type="button" id="btn_mobile" class="red_button" value="Submit" />
                                            @endif
                                        </div>
                                </div>
                            </div>                            
                            @else
                            <div class="col-lg-6 d-flex justify-content-center">
                                <img class="updatemobilenumber_img" src="{{ENV('APP_URL')}}assets/images/updatemobilenumber.webp" class="img-fluid">
                            </div>
                            
                            <div class="col-lg-6 mt-lg-0 mt-5">
                                <div class="update_email">
                                    <div class="heading">Update Email ID</div>
                                </div>
                                <div class="update_email">
                                    <div class="input_filed_box">
                                        <div class="label_list2">
                                            <div class="country_code_dropbox"> </div>
                                            <!-- <label for="">Update Email ID <span style="color: red">*</span></label> -->
                                            <div class="mobile_number_country_box">
                                            <div id="phone-container" class="input-group">
                                                
                                                <div class="iti--allow-dropdown">
                                                    <input type="text" class="email_textbox input_text" id="email" formControlName="user_email" name="user_email" value="{{$userdata['email'] ?? ''}}">
                                                </div>
                                            </div>
                                            <!-- <div class="label_mobile_position" style="margin: -15px 0 0 0px;"> <span style="color: red;">*</span></div> -->
                                            </div>
                                        </div>
                                    </div>
                                    <div class="error-message" id="email-error"></div>
                                    <div class="otp-verification-boxemail mt-4">
                                        <div class="otp-message" style="">
                                            Please enter the OTP to verify your email:
                                        </div>
                                        <input type="text" class="otp-input input_text" placeholder="Enter OTP" id="otpValue" name="otpValue">
                                        <button class="red_button" id="submitOtpButton">Verify OTP</button>
                                    </div>
                                    <div id="otpmessage"></div>
                                </div>
                                <div class="update_email">
                                    <div class="col-lg-12">
                                        <input type="button" class="red_button" id="btn_email" value="Update">
                                    </div>
                                </div>
                            </div>                            
                            @endif                       
                        
                        </div>
                    </div>                    
                </div>
            </div>
        </div>
        <!-- <div class="profile_leftbox"></div> -->
    </section>
</main>


@include('layout.footer')


<script>
    document.addEventListener('DOMContentLoaded', function () {
        const whomContainer = document.getElementById('whomContainer');
        const radioButtons = document.querySelectorAll('input[name="option"]');

        radioButtons.forEach(radio => {
            radio.addEventListener('change', function () {
                if (this.value === 'Others') {
                    whomContainer.style.display = '';
                } else {
                    whomContainer.style.display = 'none';
                }
            });
        });

        // Initial check to display/hide the "Whom" input based on the pre-selected option
        const selectedOption = document.querySelector('input[name="option"]:checked');
        if (selectedOption && selectedOption.value !== 'Others') {
            whomContainer.style.display = 'none';
        }
    });
</script>
<script>
    const user_id = document.querySelector("#user_id").value;
    console.log('user_id',user_id);

    $(document).ready(function() {

     @if($updateField == 'mobile')
        
        const input = document.querySelector("#phone");

        const errorMsg = document.querySelector("#error-msg");
        const validMsg = document.querySelector("#valid-msg");
        const countryCodeInput = document.querySelector("#country_code");
        const currentcountrycode = document.querySelector("#currentcountrycode").value;
        const flagContainer = document.createElement('div');
        const whtsaval = document.querySelector("#whtsappval").value;
        var whatsappCheckbox = document.getElementById('whatsapp_flag');
        // flagContainer.className = 'flag-container';
        document.querySelector('.country_code_dropbox').appendChild(flagContainer);
        
        const selectedCountryFlagInput = document.querySelector("#selected_country_flag"); // Input to store the selected country flag code

        const dialCodeToCountryCode = {
    "1": "US", "7": "RU", "20": "EG", "27": "ZA", "30": "GR", "31": "NL", "32": "BE", "33": "FR",
    "34": "ES", "36": "HU", "39": "IT", "40": "RO", "41": "CH", "43": "AT", "44": "GB", "45": "DK",
    "46": "SE", "47": "NO", "48": "PL", "49": "DE", "51": "PE", "52": "MX", "53": "CU", "54": "AR",
    "55": "BR", "56": "CL", "57": "CO", "58": "VE", "60": "MY", "61": "AU", "62": "ID", "63": "PH",
    "64": "NZ", "65": "SG", "66": "TH", "81": "JP", "82": "KR", "84": "VN", "86": "CN", "90": "TR",
    "91": "IN", "92": "PK", "93": "AF", "94": "LK", "95": "MM", "98": "IR", "211": "SS", "212": "MA",
    "213": "DZ", "216": "TN", "218": "LY", "220": "GM", "221": "SN", "222": "MR", "223": "ML",
    "224": "GN", "225": "CI", "226": "BF", "227": "NE", "228": "TG", "229": "BJ", "230": "MU",
    "231": "LR", "232": "SL", "233": "GH", "234": "NG", "235": "TD", "236": "CF", "237": "CM",
    "238": "CV", "239": "ST", "240": "GQ", "241": "GA", "242": "CG", "243": "CD", "244": "AO",
    "245": "GW", "246": "IO", "248": "SC", "249": "SD", "250": "RW", "251": "ET", "252": "SO",
    "253": "DJ", "254": "KE", "255": "TZ", "256": "UG", "257": "BI", "258": "MZ", "260": "ZM",
    "261": "MG", "262": "RE", "263": "ZW", "264": "NA", "265": "MW", "266": "LS", "267": "BW",
    "268": "SZ", "269": "KM", "290": "SH", "291": "ER", "297": "AW", "298": "FO", "299": "GL",
    "350": "GI", "351": "PT", "352": "LU", "353": "IE", "354": "IS", "355": "AL", "356": "MT",
    "357": "CY", "358": "FI", "359": "BG", "370": "LT", "371": "LV", "372": "EE", "373": "MD",
    "374": "AM", "375": "BY", "376": "AD", "377": "MC", "378": "SM", "379": "VA", "380": "UA",
    "381": "RS", "382": "ME", "383": "XK", "385": "HR", "386": "SI", "387": "BA", "389": "MK",
    "420": "CZ", "421": "SK", "423": "LI", "500": "FK", "501": "BZ", "502": "GT", "503": "SV",
    "504": "HN", "505": "NI", "506": "CR", "507": "PA", "508": "PM", "509": "HT", "590": "BL",
    "591": "BO", "592": "GY", "593": "EC", "594": "GF", "595": "PY", "596": "MQ", "597": "SR",
    "598": "UY", "599": "CW", "670": "TL", "672": "NF", "673": "BN", "674": "NR", "675": "PG",
    "676": "TO", "677": "SB", "678": "VU", "679": "FJ", "680": "PW", "681": "WF", "682": "CK",
    "683": "NU", "685": "WS", "686": "KI", "687": "NC", "688": "TV", "689": "PF", "690": "TK",
    "691": "FM", "692": "MH", "850": "KP", "852": "HK", "853": "MO", "855": "KH", "856": "LA",
    "880": "BD", "886": "TW", "960": "MV", "961": "LB", "962": "JO", "963": "SY", "964": "IQ",
    "965": "KW", "966": "SA", "967": "YE", "968": "OM", "970": "PS", "971": "AE", "972": "IL",
    "973": "BH", "974": "QA", "975": "BT", "976": "MN", "977": "NP", "992": "TJ", "993": "TM",
    "994": "AZ", "995": "GE", "996": "KG", "998": "UZ"
};

        const getCountryCodeFromDialCode = (dialCode) => {
            return dialCodeToCountryCode[dialCode] || "";
        };
        const currentCountryCodeval = getCountryCodeFromDialCode(currentcountrycode).toLowerCase();

        // flag imoji start
        const updateFlagEmoji = () => {
            // const countryCode = $('#currentcountrycode').val();
            let flagEmoji = '';

            if (currentCountryCodeval) {

                flagEmoji = currentCountryCodeval.toUpperCase().replace(/./g, char => String.fromCodePoint(char.charCodeAt(0) + 127397));
            }
            // $('#flag-icon').text(flagEmoji);
            $('#selected_flag_emoji').val(flagEmoji);

        };
        updateFlagEmoji();

        //flag imoji end

        const errorMap = ["Invalid number", "Invalid country code", "Invalid number", "Invalid number", "Invalid number"];


        // Initialize plugin with separateDialCode option
        const iti = window.intlTelInput(input, {
            initialCountry: currentCountryCodeval,
            separateDialCode: true,
            utilsScript: "https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/js/utils.js"
        });

        const reset = () => {
            input.classList.remove("error");
        };


        const showValid = () => {
            // validMsg.innerHTML = "✓ Valid";
            // validMsg.classList.remove("hide");
            // validMsg.style.color = "green";
        };

        const validateInput = () => {
            reset();
            const phoneNumber = input.value.trim();
            const countryData = iti.getSelectedCountryData();
            const nationalNumber = iti.getNumber(intlTelInputUtils.numberFormat.NATIONAL);

            if (iti.isValidNumber()) {
                showValid();
                console.log('Valid number');
            } else {
                console.log('Invalid number');
                const errorCode = iti.getValidationError();
                // showError(errorMap[errorCode]);
            }
        };

        const updateCountryCode = () => {
            const countryData = iti.getSelectedCountryData();
            countryCodeInput.value = countryData.dialCode;
        };


        const numberLengths = {
            us: 10,
            ae: 9,
            // Add more countries and their expected lengths here
        };

        const getRequiredNumberLength = (countryData) => {
            return numberLengths[countryData.iso2] || 10; // Default to 10 if country is not in the list
        };

        input.addEventListener('input', validateInput);

        input.addEventListener('countrychange', () => {
            input.placeholder = "";
           // reset();
            updateCountryCode();
            validateInput();
            updateFlagEmoji();

            const countryData = iti.getSelectedCountryData();
            const requiredLength = getRequiredNumberLength(countryData);
            const phoneNumber = input.value.trim();
            const numericPhoneNumber = phoneNumber.replace(/\D/g, '');
            const truncatedPhoneNumber = numericPhoneNumber.slice(0, requiredLength);
            // input.value = truncatedPhoneNumber;
            input.value = '';
            countryCodeInput.value = countryCodeInput.value;



             // Update flag emoji
                const countryCode = countryData.iso2.toLowerCase();
                const flagEmoji = countryCode.toUpperCase().replace(/./g, char => String.fromCodePoint(char.charCodeAt(0) + 127397));
                $('#selected_flag_emoji').val(flagEmoji); // Update hidden field with flag emoji

        });

        updateCountryCode();
        input.placeholder = "";
        // updateFlag(currentcountrycode.toLowerCase()); // Set the initial flag

        // Restrict input length based on country-specific phone number length
        input.addEventListener('input', () => {
            const countryData = iti.getSelectedCountryData();
            const phoneNumberLength = input.value.replace(/\D/g, '').length; // Remove non-numeric characters
            const maxLength = getRequiredNumberLength(countryData);

            if (phoneNumberLength > maxLength) {
                input.value = input.value.slice(0, maxLength);
            }
        });
          // Remove spaces from mobile number on page load
          const mobileInput = document.getElementById("phone");
        if (mobileInput.value) {
            mobileInput.value = mobileInput.value.replace(/\s+/g, '');
        }

          $('#btn_mobile').on('click', function() {
            
            
            const flag_code = document.querySelector("#flagcode").value;
            const country_codeval = document.querySelector("#country_code").value;

            updateCountryCode();
            const phoneval = $('#phone').val();

             if (!phoneval || phoneval.trim() === '' ) {
                $('#phone-error').html('Please enter a valid mobile number.');
            }else{
                const phoneformData = {
                    change_type: "mobileno",
                    new_info: phoneval,
                    country_code: country_codeval,
                    user_id:user_id,
                    flag_code:flag_code
                };
                // Send AJAX request
               $.ajax({
                        url: node_app_url+"send_otp",
                        method: "POST",
                        contentType: "application/json",
                        data: JSON.stringify(phoneformData),
                        success: function(response) {
                            $('#lastid').val(response.lastid);

                            // Handle success response
                            if (response.status == '1') {
                                var maskedNumber = "X".repeat(phoneval.length - 2) + phoneval.slice(-2);
                                // alert(whtsaval)

                                var commumode;

                            if (country_codeval == 971) {
                                if(whtsaval == 0){
                                        commumode = "sms";
                                    }else{
                                        commumode = "whatsapp";
                                    }
                                    var otpMessagetwo = `Kindly enter the OTP sent to your sms +${country_codeval} ${maskedNumber}`;
                                    document.querySelector('.otp-messagemobile').textContent = otpMessagetwo;
                                    



                                // whatsappCheckbox.addEventListener('change', function() {


                                    // if (whatsappCheckbox.checked) {
                                    if(whtsaval == 1)    
                                        var otpMessageone = `Kindly enter the OTP sent to your whatsapp +${country_codeval} ${maskedNumber}`;
                                    } else {
                                        var otpMessageone = `Kindly enter the OTP sent to your sms +${country_codeval} ${maskedNumber}`;

                                    }

                                    document.querySelector('.otp-messagemobile').textContent = otpMessageone;

                                    // });

                            // } else {
                            //     commumode = "whatsapp";
                            //     var otpMessagetwo = `Kindly enter the OTP sent to your ${commumode} +${country_codeval} ${maskedNumber}`;

                            //     document.querySelector('.otp-messagemobile').textContent = otpMessagetwo;
                            // }


                                // $('#phone-error').html(`Kindly enter the otp sent to your ${commumode} +${country_codeval} ${maskedNumber}`);
                                $('#phone-error').html(response.message).hide();

                                showOtpVerificationBox();
                                document.getElementById('btn_mobile').style.display = 'none';  

                            } else if (response.status == '0') {


                                $('#phone-error').html(response.message);


                            } else {
                                $('#responsemessage').text(response.message);
                            }
                        },
                        error: function(error) {
                            // Handle error response
                            console.log(error);
                        }
                    });
                    //Send AJAX end
                    $('#submitOtpmobile').on('click', function(e) {
                        e.preventDefault(); // Prevent form submission

                        verifyOtp();
                    });
                    function verifyOtp() {
                        const otpValuephone = $('#otpValuephone').val();
                        const lastid = $('#lastid').val();


                        if (!otpValuephone || otpValuephone.trim() === '') {
                            $('#otpmessagephone').css("color","#8B4A26");
                            $('#otpmessagephone').text("Please enter the OTP");

                            return;
                        }

                        const otpFormData = {
                            otp: otpValuephone,
                            lastid: lastid
                        };
                        console.log(otpFormData)

                        $.ajax({
                            url: node_app_url + "verify_otp_update",
                            method: "POST",
                            contentType: "application/json",
                            data: JSON.stringify(otpFormData),
                            success: function(response) {
                                if (response.status == '1') {
                                    $('#otpmessagephone').css("color","green");
                                    $('#otpmessagephone').text('');
                                    $('#otpmessagephone').text(response.message);
                                    $('.otp-verification-box').hide();
                                    $('#phone-error').hide();
                                    setTimeout(function(){ window.location=app_url + 'userprofile' }, 3000);
                                } else {
                                    $('#otpmessagephone').css("color","#8B4A26");
                                    $('#otpmessagephone').text(response.message);
                                    $('#otpValuephone').val("");

                                }
                            },
                            error: function(error) {
                                console.log(error);
                            }
                        });
                     }

            }

        });

        @endif


    });


       // update email
        const isValidEmail = (email) => {
            const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            return emailPattern.test(email);
        };
        const showOtpVerificationBox = () => {
            $('.otp-verification-box').show();
        };
        const showOtpVerificationBoxemail = () => {
            $('.otp-verification-boxemail').show();
        };
        //update email
        $('#btn_email').on('click', function() {
            
            const emailval = $('#email').val();
            if (!emailval || emailval.trim() === '') {
                $('#email-error').html('Please enter a email address.');
            }else if (!isValidEmail(emailval)) {
                $('#email-error').html('Please enter a valid email address.');
            }else{
                $('#email-error').html('');

                console.log('user_id',user_id);
                const emailformData = {
                    change_type: "email",
                    new_info: emailval,
                    country_code: '',
                    user_id:user_id,
                    flag_code:''
                };
                // Send AJAX request
       
               $.ajax({
                        url: node_app_url +"send_otp",
                        method: "POST",
                        contentType: "application/json",
                        data: JSON.stringify(emailformData),
                        success: function(response) {
                            $('#lastid').val(response.lastid);

                            // Handle success response
                            if (response.status == '1') {
                                document.querySelector('.otp-message').textContent = "OTP has been sent to your registered email id";

                                showOtpVerificationBoxemail();
                                document.getElementById('btn_email').style.display = 'none';
                            } else if (response.status == '0') {
                                $('#email-error').text(response.message);
                                $('.otp-verification-boxemail').hide();
                            } else {
                                $('#responsemessage').text(response.message);
                            }
                        },
                        error: function(error) {
                            // Handle error response
                            console.log(error);
                        }
                    });
                    //Send AJAX end
                    $('#submitOtpButton').on('click', function(e) {
                        e.preventDefault(); // Prevent form submission

                        verifyOtp();
                    });
                    function verifyOtp() {
                        const otpValue = $('#otpValue').val();
                        const emailval = $('#email').val();
                        const lastid = $('#lastid').val();


                        if (!otpValue || otpValue.trim() === '') {
                          $('#otpmessage').css("color","#8B4A26");
                          $('#otpmessage').text("Please enter the OTP");

                            return;
                        }

                        const otpFormData = {
                            otp: otpValue,
                            lastid: lastid
                        };

                        $.ajax({
                            url: node_app_url + "verify_otp_update",
                            method: "POST",
                            contentType: "application/json",
                            data: JSON.stringify(otpFormData),
                            success: function(response) {
                                if (response.status == '1') {
                                    $('#otpmessage').css("color","green");
                                    $('#otpmessage').text("");
                                    $('#otpmessage').text(response.message);
                                    $('.otp-verification-boxemail').hide();
                                    $('#email-error').hide();
                                    $('#otpValue').val("");
                                    setTimeout(function(){ window.location=app_url + 'userprofile' }, 3000);
                                } else {
                                    $('#otpmessage').css("color","#8B4A26");
                                    $('#otpmessage').text(response.message);
                                    $('#otpValue').val("");
                                }
                            },
                            error: function(error) {
                                console.log(error);
                            }
                        });
                     }
                     //verifyotp end


            }

        });

      
</script>
