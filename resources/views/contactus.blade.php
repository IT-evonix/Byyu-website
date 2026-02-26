@include('layout/header')


<div class="middle_box width100 aboutuser_pages">
        <section style="position: relative;">
            <div class="container" style="position: relative; z-index: 5;">
                <div class="row">
                    <div class="col-lg-8">
                        <div class="row">
                            <div class="col-lg-12 verify_text mt-5 mb-3" style="color: #000;">
                               <h1 class="heading">Contact Us</h1>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-lg-12">
                                <div class="contact_list_mainbox">
                                    <div class="contact_list">
                                        <a href="mailto:contact@byyu.com">
                                            <img src="{{ENV('APP_URL')}}assets/images/contact_email.png" class="img-fluid" alt="Email"><br>
                                            Email
                                            <span>contact@byyu.com</span>
                                        </a>
                                    </div>
                                    <div class="contact_list">
                                        <a href="https://api.whatsapp.com/send?phone=971523487661">
                                            <img src="{{ENV('APP_URL')}}assets/images/contact_whatapp.png" class="img-fluid" alt="Whats App"><br>
                                            Whatsapp
                                            <span>+971523487661</span>
                                        </a>
                                    </div>
                                    <div class="contact_list">
                                        <a href="tel:+971526002661">
                                            <img src="{{ENV('APP_URL')}}assets/images/contact_call.png" class="img-fluid" alt="Call"><br>
                                            Contact
                                            <span>800 byyu</span>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <img src="{{ENV('APP_URL')}}assets/images/contact-us.webp" class="img-fluid" alt="Message">
                    </div>
                </div>
            </div>
        </section>
</div>
@include('layout/footer')