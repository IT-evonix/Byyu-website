@include('layout/header')
<link
          rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/@fancyapps/ui@5.0/dist/fancybox/fancybox.css"
          />
    <style>
      .my-iframe .fancybox__content {
        padding:0;
        margin:1em;
      }
      .header_menubox{
    display: none;
}
.top_header{
    border-bottom: 5px solid #f03613;
}
.middle_box{
    padding: 84px 0 0 0;
}
    </style>
<script src="https://www.google.com/recaptcha/api.js" async defer></script>
<div class="middle_box width100">
    <section>
        <div class="corporate_right">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12 p-0 mb-3">
                        <img src="{{ENV('APP_URL')}}assets/images/corporate_banner.png" class="img-fluid">
                    </div>
                </div>
                <div class="row">
                    <div class="col-lg-12">
                        <div class="corporate_rightinner">
                            <div class="row">
                                <div class="col-lg-12 black_heading mb-2" style="font-size: 23px;">Our Sample Products</div>
                            </div>
                            <div class="row mb-5">
                                <div class="col-4 mb-2 text-center">
                                    <img src="{{ENV('APP_URL')}}assets/images/corporate_product_img1.png" class="img-fluid" style="max-height: 150px; border-radius:15px">
                                </div>
                                <div class="col-4 mb-2 text-center">
                                    <img src="{{ENV('APP_URL')}}assets/images/corporate_product_img2.png" class="img-fluid" style="max-height: 150px; border-radius:15px">
                                </div>
                                <div class="col-4 mb-4 text-center">
                                    <img src="{{ENV('APP_URL')}}assets/images/corporate_product_img3.png" class="img-fluid" style="max-height: 150px; border-radius:15px">
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-lg-12 text-center">
                                    <div class="col-lg-12 cor_input mb-5">
                                        <a href="https://www.thegiftscatalog.com/corporate-gifts-2024" id="submit" style="background-color: #f03613;width: auto;border: 0;color:#fff;padding: 10px 30px;border-radius: 100px;text-decoration:none;"  data-fancybox data-type="iframe" data-custom-class="my-iframe" data-width="900" data-height="800">VIEW CATALOG</a>
                                    </div>
                                </div>
                                
                            </div>
                            <div class="row mb-3">
                                <div class="col-lg-12" style="background-color: #f8f6ea; border-radius: 10px;">
                                    <div class="row" style="align-items: center;">
                                        <div class="col-lg-4 mt-3 mb-3 black_heading text-center" style="line-height: normal;font-size: 22px;">
                                            <span>BRAND THAT</span> <span style="color: #f03613;">TRUST US</span>
                                        </div>
                                        <div class="col-lg-8 text-center mb-3 mt-3">
                                            <img src="{{ENV('APP_URL')}}assets/images/corporate_trustimg_1.png" class="img-fluid" style="max-height: 48px; margin:0 20px">
                                            <img src="{{ENV('APP_URL')}}assets/images/corporate_trustimg_2.png" class="img-fluid" style="max-height: 50px; margin:0 20px">
                                            <img src="{{ENV('APP_URL')}}assets/images/corporate_trustimg_3.png" class="img-fluid" style="max-height: 47px; margin:0 20px">
                                            <img src="{{ENV('APP_URL')}}assets/images/corporate_trustimg_4.png" class="img-fluid" style="max-height: 30px; margin:0 20px">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-lg-12 black_heading mb-3 text-center" style="font-size: 28px;">Benefits to our <span style="color: #f03613;">Partners</span></div>
                            </div>
                            <div class="row">
                                <div class="col-lg-4 mb-3">
                                    <div class="benefits_box">
                                        <div class="bbenefits_icon"><img src="{{ENV('APP_URL')}}assets/images/corporate_ProductCustomization_icon.png" class="img-fluid"></div>
                                        <div class="bbenefits_text">Customization that defines your brand</div>
                                    </div>
                                </div>
                                <div class="col-lg-4 mb-3">
                                    <div class="benefits_box">
                                        <div class="bbenefits_icon"><img src="{{ENV('APP_URL')}}assets/images/corporate_extensive_icon.png" class="img-fluid"></div>
                                        <div class="bbenefits_text">Extensive product Portfolio</div>
                                    </div>
                                </div>
                                <div class="col-lg-4 mb-3">
                                    <div class="benefits_box">
                                        <div class="bbenefits_icon"><img src="{{ENV('APP_URL')}}assets/images/corporate_offer_icon.png" class="img-fluid"></div>
                                        <div class="bbenefits_text">Quality Assurance</div>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-lg-12"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="corporate_left">
            <div class="corporate_leftinner">
                <div class="row">
                    <div class="col-lg-12 black_heading mb-2" style="text-transform: uppercase;font-size: 23px;">Contact Us</div>
                </div>
                <div class="row">
                 
             <div class="col-lg-12">
                @if (session()->has('success'))
                   <div class="alert alert-success">
                @if(is_array(session()->get('success')))
                        <ul>
                            @foreach (session()->get('success') as $message)
                                <li>{{ $message }}</li>
                            @endforeach
                        </ul>
                        @else
                            {{ session()->get('success') }}
                        @endif
                    </div>
                @endif
                @if (count($errors) > 0)
                  @if($errors->any())
                    <div class="alert alert-danger" role="alert">
                      {{$errors->first()}}
                      <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">×</span>
                      </button>
                    </div>
                  @endif
                @endif
                <div class="alert alert-danger d-none" role="alert" id="email-error"></div>
            </div>
                    <form method="post" action="{{route('contactussubmit')}}" onsubmit="return formCheck(this)" style="font-size: 12px;">
                        {{csrf_field()}}
                        <div class="col-lg-12 cor_input">First Name*</div>
                        <div class="col-lg-12 cor_input mb-2"><input type="text" name="firstname" id="firstname" required pattern="[A-Za-z\s]{0,50}"></div>
                        <div class="col-lg-12 cor_input">Last Name*</div>
                        <div class="col-lg-12 cor_input mb-2"><input type="text" name="lastname" id="lastname" required></div>
                        <div class="col-lg-12 cor_input">Email Id*</div>
                        <div class="col-lg-12 cor_input mb-2"><input type="email" name="email" id="emailid" required></div>
                        <div class="col-lg-12 cor_input">Mobile Number*</div>
                        <div class="col-lg-12 cor_input mb-2"><input type="mobileno" name="mobileno" id="mobileno" required></div>
                        <div class="col-lg-12 cor_input">Enter Message*</div>
                        <div class="col-lg-12 cor_input mb-2"><textarea name="message" id="message" required></textarea></div>
                        <!--<div class="col-lg-12 cor_input">Enter the code here*</div>-->
                        <!-- <div class="col-lg-12 cor_input mb-3">
                            <div style="color:#842029;" id="error_msg"></div>
                            <img src="{{$captcha_image}}" id='captchaimg'><br>
                            <br>
                            <input id="captcha_code" name="captcha_code" type="text" required onblur="javascript:validatecaptcha(this.value);">
                            <br>
                            Can't read the image? click <a href='javascript: refreshCaptcha();'>here</a> to refresh.
                        </div> -->
                        <div class="col-lg-12 cor_input mb-3">
                            <div style="color:#842029;" id="error_msg"></div>
                            <div class="g-recaptcha" data-sitekey="6LcOtzYrAAAAADe7xaABqiDvM2BcGSOwb4MBH-Xi"></div>
                        </div>
                        
                        <div class="col-lg-12 cor_input mb-3"><input type="submit" id="submit" value="Submit" style="background-color: #f03613;width: auto;border: 0;color:#fff;padding: 10px 30px;border-radius: 100px;"></div>
                    </form>
                </div>
            </div>
            <div class="corporate_giftimg">
                <img src="{{ENV('APP_URL')}}assets/images/corporate_giftimg.png" class="img-fluid" style="max-height: 400px;">
            </div>
        </div>
        
    </section>
</div>
@include('layout/footer')
<script src="https://cdn.jsdelivr.net/npm/@fancyapps/ui@5.0/dist/fancybox/fancybox.umd.js"></script>
<script>
    function formCheck(form){
        
        var response = grecaptcha.getResponse();
        if (response.length == 0) {
        document.getElementById('error_msg').innerText = "Please verify you are not a robot.";
        return false;
        }
        
        const isValidEmail = (email) => {
            const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            return emailPattern.test(email);
        };
            console.log('on blur');
            var emailval = document.getElementById('emailid').value;
            if (!emailval || emailval.trim() === '') {
                $('#email-error').html('Please enter a email address.');
                $('#email-error').removeClass('d-none');
                return false;
            }else if (!isValidEmail(emailval)) {
                $('#email-error').html('Please enter a valid email address.');
                $('#email-error').removeClass('d-none');
                return false;
            }else{
                $('#email-error').html('');
                $('#email-error').addClass('d-none');
                return true;
            }
        }
        
    $(document).ready(function(){
        
        
        
        
    });
    
    function refreshCaptcha(){
    	$.ajax({
                type: 'GET',
                url: "{{url('refreshcaptcha')}}",
                success: function(result) {
                   $('#captchaimg').attr('src',result);
                },
                error: function(error) {
                    console.error('Error:', error);
                }
            });
    }
    
    function validatecaptcha(captcha_code){
        $.ajax({
            type: 'GET',
            url: "{{url('validatecaptcha')}}",
            data: { captcha_code: captcha_code},
            success: function(result) {
                if(result.success == false){
                    $('#error_msg').removeClass('d-none');
                    $('#error_msg').html(result.message);
                }else{
                    $('#error_msg').addClass('d-none');
                }
                
            },
            error: function(error) {
                console.error('Error:', error);
            }
        });
    }
    
     Fancybox.bind("[data-fancybox]", {
        Html : {
          iframeAttr : {
            allow: "encrypted-media *; autoplay; fullscreen"
          }
        }
      });
      
      
</script>