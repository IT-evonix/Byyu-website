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
                        <div class="row">
                            <div class="col-lg-12">
                                <div class="heading login_flow_heading">
                                    Show Address
                                </div> 
                                <hr>                        
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-lg-12 mb-4">
                                <div class="row">
                                @if(session('error'))
                                <div class="error-message" style="margin-bottom: 20px;">{{ session('error') }}</div>
                            @endif
                            @if(session('success'))
                                        <div class="success-message" style="margin-bottom: 20px; color: green;">{{ session('success') }}</div>
                                    @endif
                                    @if(!empty($addresses) && count($addresses) > 0)

                                    @foreach($addresses as $index => $address)
                                        <div class="col-lg-6 mb-4">
                                            <div class="current_address_box_list">
                                                <input type="radio" id="{{ $address['address_id'] }}" name="radios" value="all">
                                                <label for="{{ $address['address_id'] }}" class="current_address_box">
                                                    <div class="edit_icon_box">
                                                    <a href="{{ route('deleteaddress', ['id' => $address['address_id']]) }}" class="edit_address_icon">
                                                        <img src="{{ asset('assets/images/profile/delete.webp') }}" class="img-fluid">
                                                    </a>
                                                    <?php $userprofile="userprofile"; ?>
                                                    <a href="{{ route('addressnew', ['addresstype' => 'userprofile', 'id' => $address['address_id']]) }}" class="edit_address_icon">
                                                            <img src="assets/images/profile/edit.webp" class="img-fluid">
                                                        </a>
                                                    </div>
                                                    <p class="addresscard_heading">@if(!empty($address['type'])) {{ $address['whom'] }} @endif {{ $address['type'] }}</p>
                                                    <p><b>Name:</b> <span>{{ $address['receiver_name'] }}</span></p>
                                                    <p><b>Address:</b> <span>{{ $address['city'] }}</span></p> 
                                                    <p><b>Community /Building Name:</b> <span>{{ $address['house_no'] }}</span></p> 
                                                    <p><b>Villa/Apartment Number:</b> <span>{{ $address['building_villa'] }}</span></p> 
                                                    <p><b>Street/Locality Name:</b> <span>{{ $address['society'] }}</span></p> 
                                                    <p><b>Landmark:</b> <span>{{ $address['landmark'] }}</span></p> 
                                                    <p><b> Emirate:</b> <span>{{ $address['cityname'] }}</span></p>
                                                    <p><b>Mobile No:</b>
                                                        <span class="outfitfont">
                                                            @if ($address['country_code'] !== 0)
                                                            {{ $address['country_code'] }}
                                                            @endif {{ $address['receiver_phone'] }}
                                                        </span>       
                                                    </p>
                                                </label>
                                            </div>
                                        </div>
                                    @endforeach
                                    @endif
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-lg-12 text-center mb-5">
                                <?php $userprofile="userprofile"; ?>
                                <a href="{{ url('address-new/' . $userprofile . '/' . $user['id']) }}" class="red_button new_address_btn" style="padding: 9px 20px 9px 40px;">Add Recipients Address</a>&nbsp;

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- <div class="profile_leftbox"></div> -->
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
