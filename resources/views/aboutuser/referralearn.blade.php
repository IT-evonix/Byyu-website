@include('layout/header')
<style>
.tooltip2 {
display: none;
}
.show-tooltip {
display: block;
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
                            <div class="heading">
                                Refer now and earn <span  class="aed_amount">AED {{number_format($member['referral_return_amount'],2)}}</span> for each referral
                            </div>

                            <hr>

                            <div class="referearn_boxinner mt-5">
                                <div class="referearn_left">
                                    <div class="referearn_box">
                                        <div class="refer_icons">
                                            <img class="img-fluid" src="{{ENV('APP_URL')}}assets/images/referral/Invite-your-friends.svg" class="img-fluid">
                                        </div>
                                        <div class="refer_now_text">
                                            <p>Invite your friends to byyu's</p>
                                            <small>(Send a referral link to your friend via SMS/ Email/ WhatsApp)</small>
                                        </div>
                                    </div>
                                    <div class="referearn_box">
                                        <div class="refer_icons">
                                            <img class="img-fluid" src="{{ENV('APP_URL')}}assets/images/referral/friends-receive.svg" class="img-fluid">
                                        </div>
                                        <div class="refer_now_text">
                                            <p>Your friends receive</p>
                                            <small>AED <span class="outfitfont"> {{number_format($member['referral_amount'],2)}}</span> off their initial purchase.</small>
                                        </div>
                                    </div>
                                    <div class="referearn_box">
                                        <div class="refer_icons">
                                            <img class="img-fluid " src="{{ENV('APP_URL')}}assets/images/referral/every-friend-purchase.svg" class="img-fluid">
                                        </div>
                                        <div class="refer_now_text">
                                            <p>You get <span style="color: #3A1E14;">AED <span class="outfitfont" style="font-weight:bold;">{{number_format($member['referral_return_amount'],2)}}</span> for every friend that makes a purchase</p>
                                        </div>
                                    </div>  
                                </div>                                    
                                <div class="referearn_right">
                                    <div class="refer_earn_box_inner">
                                        <div class="refer_earn_box">
                                            <div class="refer_code_box">
                                                <div class="refer_heading">Refer code</div> 
                                                <div class="refer_code">{{$member['referral_code']}}</div>
                                            </div>
                                        </div>
                                        <div class="refer_earn_box">
                                            <span><b>{{$member['referral_count']}}</b> Referrals</span>
                                            <span><b>AED {{$member['referral_earned']}}</b> Earned</span>
                                        </div>
                                        <div class="Copied_box">
                                            <a class="red_button" onclick="copyToClipboard('<?php echo $member['referral_code']; ?>')">Copy & Share with friend</a>
                                            <span class="tooltip2">Copied!</span>
                                        </div>
                                    </div>
                                    <!-- <div class="refer_earn_box">
                                        <img src="{{ENV('APP_URL')}}assets/images/referral_img.png" class="img-fluid" style="max-height: 210px;opacity: 0.6;">
                                    </div> -->
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
</main>
@include('layout/footer')

<script>
function copyToClipboard(referral_code) {
// Define the text to be copied
const textToCopy ="{{ENV('APP_URL')}}sharing/referral?code="+referral_code;
// Create a temporary textarea element to hold the text
const textarea = document.createElement('textarea');
textarea.value = textToCopy;
// Make the textarea out of viewport
textarea.style.position = 'absolute';
textarea.style.left = '-9999px';
// Append the textarea to the body
document.body.appendChild(textarea);
// Select the text
textarea.select();
// Copy the text
document.execCommand('copy');
// Remove the textarea from the DOM
document.body.removeChild(textarea);

// Show the tooltip
const tooltip = document.querySelector('.tooltip2');
tooltip.classList.add('show-tooltip');

// Hide the tooltip after 2 seconds
setTimeout(() => {
tooltip.classList.remove('show-tooltip');
}, 2000);

}
</script>
