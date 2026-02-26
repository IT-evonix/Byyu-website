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
                        <div class="heading">
                            Special Days
                            <a class="red_button" style="float: right;" id="addButton" href="{{ route('specialdayadd', ['id' => 0]) }}">Add</a>
                        </div>                  
                    
                        @if(session('error'))
                                <div class="error-message" style="margin-bottom: 20px;">{{ session('error') }}</div>
                            @endif
                            @if(session('success'))
                            <div class="success-message" style="margin-bottom: 20px; color: #8B4A26;">{{ session('success') }}</div>
                        @endif

                        <!-- Hidden form to add special day -->
                        <div class="row mb-4 pb-2" id="specialDayForm" style="display: none;">
                            <div class="col-12">
                                <form>
                                    <div class="form-group">
                                        <label for="name">Name</label>
                                        <input type="text" class="form-control" id="name" placeholder="Enter name">

                                    </div>
                                    <div class="form-group">
                                        <label for="relationship">Relationship</label>
                                        <input type="text" class="form-control" id="relationship" placeholder="Enter relationship">
                                    </div>
                                    <div class="form-group">
                                        <label for="date">Date</label>
                                        <input type="date" class="form-control " id="date">
                                    </div>
                                    <button type="submit" class="btn btn-primary">Submit</button>
                                </form>
                            </div>
                        </div>

                        <div class="row">
                            @foreach($member as $data)
                            <div class="col-md-6 mb-3">
                                <div class="specialday_list">
                                    <div class="row">
                                        <div class="col-7">
                                            <div class="special_day_heading">{{ $data['name'] }}</div>
                                                <div class="Relationshiptext">Relationship: <b>{{ $data['relation'] }}</b></div>
                                                <div class="Relationshiptext">Date: <b class="outfitfont">{{ $data['date_day'] }} {{ $data['date_month'] }}</b></div>
                                            <div class="specialday_list_icon mt-3">
                                                <a href="{{ route('specialdayadd', ['id' => $data['id']]) }}">
                                                    <span><img src="{{ asset('assets/images/special_days/edit.webp') }}" class="img-fluid"></span>
                                                </a>
                                                <a href="{{ route('deletemember', ['id' => $data['id']]) }}">
                                                    <span><img src="{{ asset('assets/images/special_days/delete.webp') }}" class="img-fluid"></span>
                                                </a>
                                            </div>
                                        </div>
                                        <div class="col-5">
                                            <div class="row">
                                                <div class="col-lg-12 text-center mb-2 mt-2" style="min-height: 110px;display: flex;align-items: center;justify-content: center;">
                                                    <img src="https://byyu.b-cdn.net/{{ $data['icon'] }}" class="img-fluid" style="max-height: 100px; max-width: 120px;">
                                                </div>
                                                <div class="nextdays text-center outfitfont">{{ $data['nextdays'] }}</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- <div class="profile_leftbox"></div> -->
    </section>
</main>

@include('layout/footer')


