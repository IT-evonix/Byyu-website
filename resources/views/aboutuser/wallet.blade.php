@include('layout/header')
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/2.1.3/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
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
                            Wallet
                        </div>
                        <div class="row mb-3">
                            <div class="col-lg-12">
                                <div class="row">
                                    <div class="col-lg-12">
                                        <div class="wallet_box">
                                            <div class="row">
                                                <div class="col-lg-6">
                                                    <div class="available_balance_box">
                                                        <span>Available Balance:</span>  <span style="font-family: 'Outfit-Medium'; color: #3A1E14;">{{ number_format($wallet['total_wallet_amount'],2) }} AED</span>
                                                    </div>
                                                    <div class="available_balance_box">
                                                        Wallet: <span style="font-family: 'Outfit-Medium">{{ number_format($wallet['cash_wallet_amount'],2) }}</span>  AED &nbsp;&nbsp;&nbsp;&nbsp;
                                                        Rewards: <span style="font-family: 'Outfit-Medium">{{ number_format($wallet['reward_wallet_amount'],2) }}</span>  AED
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>                     
                        <div class="row">
                            <div class="col-lg-12 mb-3">                        
                                <ul class="nav nav-pills wallet_tabbing mb-3" id="pills-tab" role="tablist">
                                    <li class="nav-item" role="presentation">
                                        <button class="nav-link active" id="pills-home-tab" data-bs-toggle="pill" data-bs-target="#pills-all" type="button" role="tab" aria-controls="pills-all" aria-selected="true">All</button>
                                    </li>
                                    <li class="nav-item" role="presentation">
                                        <button class="nav-link" id="pills-profile-tab" data-bs-toggle="pill" data-bs-target="#pills-pending" type="button" role="tab" aria-controls="pills-profile" aria-selected="false">Pending and Expiring</button>
                                    </li>
                                </ul>
                                <div class="tab-content" id="pills-tabContent">
                                    <div class="tab-pane fade show active" id="pills-all" role="tabpanel" aria-labelledby="pills-all-tab">
                                        <div class="row">
                                            <!-- @foreach($wallet['all_wallet_details'] as $data)
                                            <div class="col-lg-12 col-sm-6 mb-3">
                                                <div class="wallet_strip_box">
                                                    <div class="row">
                                                        @if($data['wallet_type'] == 'Deduction')
                                                        <div class="col-lg-12" style="color: #8B4A26; font-family: 'Raleway-Medium'; font-size: 18px;">Deduction</div>
                                                            @elseif($data['wallet_type'] == 'Cash Wallet' && $data['wallet_dis_name'] == 'NULL')
                                                        <div class="col-lg-12" style="color: #3A1E14; font-family: 'Raleway-Medium'; font-size: 18px;">Refund</div>
                                                            @elseif($data['wallet_type'] == 'Cash Wallet' && $data['wallet_dis_name'] != 'NULL')
                                                        <div class="col-lg-12" style="color: #3A1E14; font-family: 'Raleway-Medium'; font-size: 18px;">{{$data['wallet_dis_name']}}</div>
                                                            @elseif($data['wallet_type'] == 'Reward Wallet' && $data['wallet_dis_name'] != 'NULL')
                                                        <div class="col-lg-12" style="color: #3A1E14; font-family: 'Raleway-Medium'; font-size: 18px;">{{$data['wallet_dis_name']}}</div>
                                                        @endif
                                                    </div>
                                                    <div class="row">
                                                        <div class="col-lg-4">
                                                            Amount: <span style="{{ $data['wallet_type'] == 'Deduction' ? 'color: #8B4A26;' : 'color: #8B4A26; ' }}"><b>{{ number_format($data['wallet_amount'],2) }} AED</b></span>
                                                        </div>
                                                        <div class="col-lg-4">
                                                            Wallet Type: <span style="color: #3A1E14;font-family: 'Outfit-Medium';">{{ $data['wallet_type'] }}</span>
                                                        </div>
                                                        @if($data['cart_id'])
                                                            <div class="col-lg-4">
                                                                Order id: <span style="color: #3A1E14;font-family: 'Outfit-Medium';">{{ $data['cart_id'] }}</span>
                                                            </div>
                                                        @endif
                                                    
                                                        @if($data['wallet_type'] == 'Deduction')
                                                            <div class="col-lg-4">
                                                                Deduction Date: <span style="color: #3A1E14;font-family: 'Outfit-Medium';">{{date("d-m-Y", strtotime($data['created_at']))}}</span>
                                                            </div>
                                                        @endif
                                                    
                                                        @if($data['wallet_type'] == 'Reward Wallet' && $data['wallet_dis_name'] != 'NULL')
                                                            <div class="col-lg-4">
                                                                Expiry Date: <span style="color: #3A1E14;font-family: 'Outfit-Medium';">{{date("d-m-Y", strtotime($data['wallet_expiry_date']))}}</span>
                                                            </div>
                                                        @endif
                                                    
                                                        @if($data['wallet_type'] == 'Cash Wallet' && $data['wallet_dis_name'] != 'Refund')
                                                            <div class="col-lg-4">
                                                                Date: <span style="color: #3A1E14;font-family: 'Outfit-Medium';">{{date("d-m-Y", strtotime($data['created_at']))}}</span>
                                                            </div>
                                                        @endif
                                                    
                                                        @if($data['wallet_type'] == 'Cash Wallet' && $data['wallet_dis_name'] == 'Refund')
                                                            <div class="col-lg-4">
                                                                Refund Date: <span style="color: #3A1E14;font-family: 'Outfit-Medium';">{{date("d-m-Y", strtotime($data['created_at']))}}</span>
                                                            </div>
                                                        @endif                        
                                                    </div>
                                                </div>
                                            </div>
                                            @endforeach -->
                                            <div id="walletContainer">
                                                @foreach($wallet['all_wallet_details'] as $key => $data)
                                                    <div class="wallet_record" style="{{ $key >= 10 ? 'display:none;' : '' }}">
                                                        <div class="wallet_strip_box">
                                                            @if($data['wallet_type'] == 'Deduction')
                                                                <div class="col-lg-12" style="color:#8B4A26; font-family:'Raleway-Medium';font-size:18px;">Deduction</div>
                                                            @elseif($data['wallet_type'] == 'Cash Wallet' && $data['wallet_dis_name'] == 'NULL')
                                                                <div class="col-lg-12" style="color:#3A1E14; font-family:'Raleway-Medium';font-size:18px;">Refund</div>
                                                            @elseif($data['wallet_type'] == 'Cash Wallet' && $data['wallet_dis_name'] != 'NULL')
                                                                <div class="col-lg-12" style="color:#3A1E14; font-family:'Raleway-Medium';font-size:18px;">{{ $data['wallet_dis_name'] }}</div>
                                                            @elseif($data['wallet_type'] == 'Reward Wallet' && $data['wallet_dis_name'] != 'NULL')
                                                                <div class="col-lg-12" style="color:#3A1E14; font-family:'Raleway-Medium';font-size:18px;">{{ $data['wallet_dis_name'] }}</div>
                                                            @endif
                                                            <div class="row">
                                                                <div class="col-lg-4">
                                                                    Amount: <span style="{{ $data['wallet_type'] == 'Deduction' ? 'color: #8B4A26;' : 'color: #8B4A26;' }}"><b class="outfitfont">{{ number_format($data['wallet_amount'],2) }} AED</b></span>
                                                                </div>
                                                                <div class="col-lg-4">
                                                                    Wallet Type: <span style="color: #3A1E14;font-family: 'Outfit-Medium';">{{ $data['wallet_type'] }}</span>
                                                                </div>
                                                                @if($data['cart_id'])
                                                                    <div class="col-lg-4">
                                                                        Order id: <span style="color: #3A1E14;font-family: 'Outfit-Medium';">{{ $data['cart_id'] }}</span>
                                                                    </div>
                                                                @endif
                                                                @if($data['wallet_type'] == 'Deduction')
                                                                    <div class="col-lg-4">
                                                                        Deduction Date: <span style="color: #3A1E14;font-family: 'Outfit-Medium';">{{ date("d-m-Y", strtotime($data['created_at'])) }}</span>
                                                                    </div>
                                                                @endif
                                                                @if($data['wallet_type'] == 'Reward Wallet' && $data['wallet_dis_name'] != 'NULL')
                                                                    <div class="col-lg-4">
                                                                        Expiry Date: <span style="color: #3A1E14;font-family: 'Outfit-Medium';">{{ date("d-m-Y", strtotime($data['wallet_expiry_date'])) }}</span>
                                                                    </div>
                                                                @endif
                                                                @if($data['wallet_type'] == 'Cash Wallet' && $data['wallet_dis_name'] != 'Refund')
                                                                    <div class="col-lg-4">
                                                                        Date: <span style="color: #3A1E14;font-family: 'Outfit-Medium';">{{ date("d-m-Y", strtotime($data['created_at'])) }}</span>
                                                                    </div>
                                                                @endif
                                                                @if($data['wallet_type'] == 'Cash Wallet' && $data['wallet_dis_name'] == 'Refund')
                                                                    <div class="col-lg-4">
                                                                        Refund Date: <span style="color: #3A1E14;font-family: 'Outfit-Medium';">{{ date("d-m-Y", strtotime($data['created_at'])) }}</span>
                                                                    </div>
                                                                @endif
                                                            </div>
                                                        </div>
                                                    </div>
                                                @endforeach
                                            </div>

                                            @if(count($wallet['all_wallet_details']) > 10)
                                                <div class="text-center mt-3">
                                                    <button id="viewMoreBtn" class="red_button">View More</button>
                                                </div>
                                            @endif

                                        </div>                            
                                    </div>
                                    <div class="tab-pane fade" id="pills-pending" role="tabpanel" aria-labelledby="pills-pending-tab">
                                        @foreach($wallet['pending_expiry_wallet_details'] as $data)
                                            <div class="wallet_strip_pending">
                                                <div class="wallet_strip">
                                                    <div class="row">
                                                        @if($data['wallet_type'] == 'Deduction')
                                                            <div class="col-lg-12" style="color: #8B4A26; font-family: 'Raleway-Medium'; font-size: 18px;">Deduction</div>
                                                                @elseif($data['wallet_type'] == 'Cash Wallet' && $data['wallet_dis_name'] == 'NULL')
                                                            <div class="col-lg-12" style="color: #3A1E14; font-family: 'Raleway-Medium'; font-size: 18px;">Refund</div>
                                                                @elseif($data['wallet_type'] == 'Cash Wallet' && $data['wallet_dis_name'] != 'NULL')
                                                            <div class="col-lg-12" style="color: #3A1E14; font-family: 'Raleway-Medium'; font-size: 18px;">{{$data['wallet_dis_name']}}</div>
                                                                @elseif($data['wallet_type'] == 'Reward Wallet')
                                                            <div class="col-lg-12" style="color: #3A1E14; font-family: 'Raleway-Medium'; font-size: 18px;">{{$data['wallet_name']}}</div>
                                                        @endif
                                                    </div>
                                                    <div class="row">
                                                        <div class="col-lg-4">
                                                            Amount: <span style="{{ $data['wallet_type'] == 'Deduction' ? 'color: #8B4A26;' : 'color: #8B4A26;' }}"><b>{{ number_format($data['wallet_amount'],2) }} AED</b></span>
                                                        </div>
                                                        <div class="col-lg-4">
                                                            Wallet Type: <span style="color: #000;font-family: 'Outfit-Medium';">{{ $data['wallet_type'] }}</span>
                                                        </div>
                                                        @if($data['cart_id'])
                                                            <div class="col-lg-4">
                                                                Order id: <span style="color: #000;">{{ $data['cart_id'] }}</span>
                                                            </div>
                                                        @endif
                                                        
                                                        @if($data['wallet_type'] == 'Deduction')
                                                            <div class="col-lg-4">
                                                                Deduction Date: <span style="color: #000;">{{date("d-m-Y", strtotime($data['created_at']))}}</span>
                                                            </div>
                                                        @endif
                                                        
                                                        @if($data['wallet_type'] == 'Cash Wallet' && $data['wallet_dis_name'] != 'Refund')
                                                            <div class="col-lg-4">
                                                                Date: <sapn style="color: #000;">{{date("d-m-Y", strtotime($data['created_at']))}}</sapn>
                                                            </div>
                                                        @endif
                                                        
                                                        @if($data['wallet_type'] == 'Cash Wallet' && $data['wallet_dis_name'] == 'Refund')
                                                            <div class="col-lg-4">
                                                                Refund Date: <span style="color: #000;">{{date("d-m-Y", strtotime($data['created_at']))}}</span>
                                                            </div>
                                                        @endif
                                                        
                                                        @if($data['wallet_type'] == 'Reward Wallet')
                                                            <div class="col-lg-4">
                                                                Expiry Date: <span style="color: #000;font-family: 'Outfit-Medium';">{{date("d-m-Y", strtotime($data['wallet_expiry_date']))}}</span>
                                                            </div>
                                                        @endif                        
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach                            
                                    </div>
                                </div>    

                            </div>
                        </div>  
                    </div>
                </div>
            </div>
        </div>
        <div class="profile_leftbox"></div>
    </section>
</main>
@include('layout/footer')


<script>
document.addEventListener("DOMContentLoaded", function() {
    let itemsToShow = 10;
    const allItems = document.querySelectorAll(".wallet_record");
    const btn = document.getElementById("viewMoreBtn");

    if (btn) {
        btn.addEventListener("click", function() {
            let hiddenItems = Array.from(allItems).filter(item => item.style.display === "none");
            let showNext = hiddenItems.slice(0, 10); // show next 10

            showNext.forEach(item => {
                item.style.display = "block";
            });

            if (hiddenItems.length <= 10) {
                btn.style.display = "none"; // hide button when all shown
            }
        });
    }
});
</script>
