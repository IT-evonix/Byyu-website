@include('layout/header')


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
                                Contact Us
                            </div>
                            <hr>
                            <div class="contact_list_mainbox">
                                <div class="contact_list">
                                    <!-- <img src="{{ENV('APP_URL')}}assets/images/contact_email.webp" class="img-fluid"> -->
                                    <a href="mailto:contact@byyu.com">
                                        <div class="contact_iconbox">
                                            <img src="{{ENV('APP_URL')}}assets/images/contact_email.webp" class="img-fluid">
                                        </div>
                                        Email
                                        <span>contact@byyu.com</span>
                                    </a>
                                </div>
                                <div class="contact_list">                                        
                                    <a href="https://api.whatsapp.com/send?phone=971523487661">
                                        <div class="contact_iconbox">
                                            <img src="{{ENV('APP_URL')}}assets/images/contact_whatapp.webp" class="img-fluid">
                                        </div>
                                        Whatsapp
                                        <span class="outfitfont" style="font-weight:500;">+971523487661</span>
                                    </a>
                                </div>
                                <div class="contact_list">
                                    <!-- <img src="{{ENV('APP_URL')}}assets/images/contact_call.webp" class="img-fluid"> -->
                                    <a href="tel:+971526002661">
                                        <div class="contact_iconbox">
                                            <img src="{{ENV('APP_URL')}}assets/images/contact_call.webp" class="img-fluid">
                                        </div>
                                        Contact
                                        <span>800 byyu</span>
                                    </a>
                                </div>
                            </div> 
                        </div>
                    </div>
                </div>
            </div>
        </section>
</main>
@include('layout/footer')