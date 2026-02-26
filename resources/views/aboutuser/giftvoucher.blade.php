@include('layout/header')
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


<main class="middle_box ">
    <section class="aboutuser_pages gift_voucher_main">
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
                        <div class="row justipy-content-center">
                            <div class="col-lg-12">
                                <div class="heading">
                                    Gift Voucher
                                </div>
                                <hr>
                                <div class="gift_voucher_box">
                                    @if (session()->has('error'))
                                        <div class="alert alert-danger">
                                            {{session()->get('error')}}
                                        </div>
                                    @endif
                                    @if (session()->has('message'))
                                        <div class="alert alert-success">
                                            {{session()->get('message')}}
                                        </div>
                                    @endif
                                    <form method="post" action="{{route('redeemgiftvoucher')}}">
                                        @csrf
                                        <div class="giftvoucher_img_box">
                                            <div class="row">
                                                <div class="col-lg-12 mb-2" style="">Enter Gift Voucher</div>
                                            </div>
                                            <div class="row">
                                                <div class="col-lg-12 mb-3"><input type="text" name="gift_code" id="" style="border-radius: 100px;border:1px solid #ccc;padding:6px 10px;text-align:center; width:80%;font-family:Outfit-Light" required></div>
                                            </div>
                                            <div class="row">
                                                <div class="col-lg-12"><input type="submit" value="Apply" class="red_button" name="" id="" style="width: 90px;text-align: center;padding: 8px 0;font-family: 'Raleway-Medium';cursor:pointer"></div>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                            <!-- <div class="col-lg-4 text-center"><img class="giftvoucherimg img-fluid" src="{{ENV('APP_URL')}}assets/images/giftvoucher/gift-voucher_main.webp" class="img-fluid"></div> -->
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>

@include('layout/footer')

<script>
    function goto_edit_address(address_id) {
        // Add your JavaScript code to handle address edit navigation
        console.log('Edit address:', address_id);
    }

    function goto_map_address() {
        // Add your JavaScript code to handle adding a new address
        console.log('Go to add new address');
    }
</script>
