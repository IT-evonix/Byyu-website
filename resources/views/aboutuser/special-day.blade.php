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
                            <button class="red_button" style="float: right;" id="toggleAddForm" type="button">Add</button>
                        </div>                  
                    
                        @if(session('error'))
                                <div class="error-message" style="margin-bottom: 20px;">{{ session('error') }}</div>
                            @endif
                            @if(session('success'))
                            <div class="success-message" style="margin-bottom: 20px; color: #8B4A26;">{{ session('success') }}</div>
                        @endif

                        <!-- Inline form to add/edit special day -->
                        <div id="addFormContainer" style="display: {{ session('error') || isset($editMember['data']) || $errors->any() ? 'block' : 'none' }}; margin-top: 20px; margin-bottom: 30px;">
                            <div class="user_rightside special_day_add">
                                <div class="row">
                                    <div class="col-lg-12">
                                        <div class="heading">
                                            <span id="formTitle">{{ (isset($editMember['data']) || old('id')) ? 'Edit Special Day' : 'Add Special Day' }}</span>
                                        </div>
                                        <hr>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-lg-12">
                                        <form method="POST" action="{{ route('specialdaysubmit') }}" id="specialDayForm">
                                            @csrf
                                            <input type="hidden" name="id" id="formMemberId" value="{{ old('id', $editMember['data']['id'] ?? '') }}">

                                            <?php 
                                            $relationss="";
                                            if(isset($editMember['data']['relation'])){
                                            $rels=array();
                                            foreach($relations['data'] ?? [] as $rel)
                                            {
                                            $rels[]=$rel['name'];   
                                            }
                                            if (in_array($editMember['data']['relation'], $rels)) {
                                            $relationss=$editMember['data']['relation']; 
                                            }else
                                            {
                                            $relationss="Others";
                                            }
                                            }
                                            ?>
                                                        
                                            <fieldset>
                                                <div class="row">
                                                    <div class="userform_data_inner specialdayadd">
                                                        <div class="input_filed_box fullname">
                                                            <div class="label_list2">
                                                                <label for="formName">Full Name <span style="color: red;">*</span></label>
                                                                <input type="text" class="input_text" name="name" id="formName" value="{{ $editMember['data']['name'] ?? old('name') }}" required>
                                                            </div>
                                                            <div class="error-message" id="name-error">
                                                                @error('name')
                                                                    {{ $message }}
                                                                @enderror
                                                            </div>
                                                        </div>
                                                        <div class="input_filed_box">
                                                            <div class="label_list2">
                                                                <label for="formCelebrationName">Select Special Day<span style="color: red;">*</span></label>
                                                                <select class="input_text" name="celebration_name" id="formCelebrationName" required>
                                                                    <option value="" {{ !isset($editMember['data']['celebration_name']) && !old('celebration_name') ? 'selected' : '' }}>Select Special Day</option>
                                                                    @if(isset($celebration_events['data']) && is_array($celebration_events['data']))
                                                                        @foreach ($celebration_events['data'] as $event)
                                                                            @if(isset($event['celebration_name']))
                                                                                <option value="{{ $event['celebration_name'] }}" {{ (isset($editMember['data']) && $editMember['data']['celebration_name'] == $event['celebration_name']) || old('celebration_name') == $event['celebration_name'] ? 'selected' : '' }}>
                                                                                    {{ $event['celebration_name'] }}
                                                                                </option>
                                                                            @endif
                                                                        @endforeach
                                                                    @endif
                                                                </select>
                                                                <div class="error-message" id="celebration_name-error">
                                                                        @error('celebration_name')
                                                                            {{ $message }}
                                                                        @enderror
                                                                    </div>
                                                            </div>
                                                        </div>
                                        
                                                    </div>
                                                    <div class="userform_data_inner select_special_day">
                                                        
                                                        <div class="input_filed_box">
                                                            <div class="label_list2">
                                                                <label for="formDateMonth">Select Month<span style="color: red;">*</span></label>
                                                                <select class="input_text" name="date_month" id="formDateMonth" required>
                                                                    <option disabled {{ !isset($editMember['data']['date_month']) && !old('date_month') ? 'selected' : '' }}>Select</option>
                                                                    <option value="January" {{ (isset($editMember['data']) && $editMember['data']['date_month'] == 'January') || old('date_month') == 'January' ? 'selected' : '' }}>January</option>
                                                                    <option value="February" {{ (isset($editMember['data']) && $editMember['data']['date_month'] == 'February') || old('date_month') == 'February' ? 'selected' : '' }}>February</option>
                                                                    <option value="March" {{ (isset($editMember['data']) && $editMember['data']['date_month'] == 'March') || old('date_month') == 'March' ? 'selected' : '' }}>March</option>
                                                                    <option value="April" {{ (isset($editMember['data']) && $editMember['data']['date_month'] == 'April') || old('date_month') == 'April' ? 'selected' : '' }}>April</option>
                                                                    <option value="May" {{ (isset($editMember['data']) && $editMember['data']['date_month'] == 'May') || old('date_month') == 'May' ? 'selected' : '' }}>May</option>
                                                                    <option value="June" {{ (isset($editMember['data']) && $editMember['data']['date_month'] == 'June') || old('date_month') == 'June' ? 'selected' : '' }}>June</option>
                                                                    <option value="July" {{ (isset($editMember['data']) && $editMember['data']['date_month'] == 'July') || old('date_month') == 'July' ? 'selected' : '' }}>July</option>
                                                                    <option value="August" {{ (isset($editMember['data']) && $editMember['data']['date_month'] == 'August') || old('date_month') == 'August' ? 'selected' : '' }}>August</option>
                                                                    <option value="September" {{ (isset($editMember['data']) && $editMember['data']['date_month'] == 'September') || old('date_month') == 'September' ? 'selected' : '' }}>September</option>
                                                                    <option value="October" {{ (isset($editMember['data']) && $editMember['data']['date_month'] == 'October') || old('date_month') == 'October' ? 'selected' : '' }}>October</option>
                                                                    <option value="November" {{ (isset($editMember['data']) && $editMember['data']['date_month'] == 'November') || old('date_month') == 'November' ? 'selected' : '' }}>November</option>
                                                                    <option value="December" {{ (isset($editMember['data']) && $editMember['data']['date_month'] == 'December') || old('date_month') == 'December' ? 'selected' : '' }}>December</option>
                                                                </select>
                                                                <div class="error-message" id="date_month-error">
                                                                    @error('date_month')
                                                                        {{ $message }}
                                                                    @enderror
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="input_filed_box">
                                                            <div class="label_list2">
                                                                <label for="formDateDay">Date<span style="color:#8B4A26;">*</span></label>
                                                                <select class="input_text outfitfont" name="date_day" id="formDateDay" required>
                                                                    <option disabled selected>Select</option>
                                                                </select>
                                                            </div>
                                                            <div class="error-message hide" id="date-error">Please select a month first.</div>
                                                            <div class="error-message" id="date_day-error">
                                                                @error('date_day')
                                                                    {{ $message }}
                                                                @enderror
                                                            </div>
                                                        </div>
                                                         <div class="input_filed_box Relationship_box">
                                                            <label for="formRelation">Relationship<span style="color: red;">*</span></label>
                                                            <div class="label_list2 relationship_box">                                                        
                                                                <select class="input_text" name="relation" id="formRelation" onchange="relationCheck(this.value)" required>
                                                                    <option value="" disabled {{ !isset($editMember['data']['relation']) && !old('relation') ? 'selected' : '' }}>Select Relation</option>
                                                                    @if(isset($relations['data']) && is_array($relations['data']))
                                                                        @foreach ($relations['data'] as $relation)
                                                                            @if(isset($relation['name']))
                                                                                <option value="{{ $relation['name'] }}" {{ (isset($editMember['data']) && $relationss == $relation['name']) || old('relation') == $relation['name'] ? 'selected' : '' }}>
                                                                                    {{ $relation['name'] }}
                                                                                </option>
                                                                            @endif
                                                                        @endforeach
                                                                    @endif
                                                                </select>
                                                                <input type="text" class="input_text" placeholder="Enter Relation" name="otherrelation" id="formOtherRelation" value="{{ ($relationss == 'Others' && isset($editMember['data']['relation'])) ? $editMember['data']['relation'] : old('otherrelation') }}" style="display:{{ ($relationss == 'Others' || old('relation') == 'Others') ? 'block' : 'none' }}">
                                                            </div> 
                                                            <div class="error-message" id="relation-error">
                                                                @error('relation')
                                                                    {{ $message }}
                                                                @enderror
                                                                @error('otherrelation')
                                                                    {{ $message }}
                                                                @enderror
                                                            </div>
                                                        </div>   
                                                    </div>
                                                </div>
                                            </fieldset>
                                            <fieldset class="form-group mb-4">
                                                <button type="submit" class="red_button" id="submitButton">{{ (isset($editMember['data']) || old('id')) ? 'Update Special Day' : 'Add Special Day' }}</button>
                                                <button type="button" class="red_button" id="cancelButton" style="background: #ccc; margin-left: 10px;">Cancel</button>
                                            </fieldset>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div id="specialDayListing" class="row" style="display: {{ (session('error') || isset($editMember['data']) || $errors->any()) ? 'none' : 'flex' }};">
                            @foreach($member as $data)
                            <div class="col-md-6 mb-3">
                                <div class="specialday_list">
                                    <div class="row">
                                        <div class="col-7">
                                            <div class="special_day_heading">{{ $data['name'] }}</div>
                                                <div class="Relationshiptext">Relationship: <b>{{ $data['relation'] }}</b></div>
                                                <div class="Relationshiptext">Date: <b class="outfitfont">{{ $data['date_day'] }} {{ $data['date_month'] }}</b></div>
                                            <div class="specialday_list_icon mt-3">
                                                <a href="#" class="edit-special-day" data-id="{{ $data['id'] }}">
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
                                                    @php
                                                        $icon = $data['icon'] ?? '';
                                                        $cn = trim($data['celebration_name'] ?? '');
                                                        $celebrationIconMap = [
                                                            'birthday' => 'uploads/search_filter_icon/2025-11-24/new-balloon.png',
                                                            'halloween' => 'uploads/search_filter_icon/2025-11-24/Halloween.png',
                                                            'anniversary' => 'uploads/search_filter_icon/2025-11-24/anniversary_icon.png',
                                                        ];
                                                        $cnLower = strtolower($cn);
                                                        foreach ($celebrationIconMap as $key => $path) {
                                                            if (str_contains($cnLower, $key)) {
                                                                $icon = $path;
                                                                break;
                                                            }
                                                        }
                                                        $cdnBase = 'https://byyu.b-cdn.net//';
                                                        $imgSrc = $icon ? $cdnBase . ltrim($icon, '/') : asset('assets/images/specialdays/cake_icon.png');
                                                        $fallbackSrc = asset('assets/images/specialdays/cake_icon.png');
                                                    @endphp
                                                    <img src="{{ $imgSrc }}" alt="{{ $data['celebration_name'] ?? 'Special Day' }}" class="img-fluid" style="max-height: 100px; max-width: 120px;" onerror="this.onerror=null; this.src='{{ $fallbackSrc }}';">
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

<script>
function relationCheck(val) {
    if(val == 'Others') {
        document.getElementById('formOtherRelation').style.display = 'block';
    } else {
        document.getElementById('formOtherRelation').style.display = 'none';
    }
}

$(document).ready(function() {
    // Toggle form visibility
    $('#toggleAddForm').on('click', function() {
        var $container = $('#addFormContainer');
        var $listing = $('#specialDayListing');
        if ($container.is(':visible')) {
            // Hide form and reset, show listing
            $container.slideUp();
            resetForm();
            $listing.css('display', 'flex');
        } else {
            // Show form for adding, hide listing
            resetForm();
            $('#formTitle').text('Add Special Day');
            $('#submitButton').text('Add Special Day');
            $('#formMemberId').val('');
            $container.slideDown();
            $listing.hide();
        }
    });

    // Cancel button: hide form, show listing
    $('#cancelButton').on('click', function() {
        $('#addFormContainer').slideUp();
        resetForm();
        $('#specialDayListing').css('display', 'flex');
    });

    // Edit button click
    $('.edit-special-day').on('click', function(e) {
        e.preventDefault();
        var memberId = $(this).data('id');
        window.location.href = '{{ route("specialday") }}?edit_id=' + memberId;
    });

    // Update days in month
    function updateDaysInMonth(selectedDay) {
        var month = $('#formDateMonth').val();
        var daysInMonth;

        switch (month) {
            case 'January': case 'March': case 'May': case 'July': case 'August': case 'October': case 'December':
                daysInMonth = 31;
                break;
            case 'April': case 'June': case 'September': case 'November':
                daysInMonth = 30;
                break;
            case 'February':
                daysInMonth = 28;
                break;
            default:
                daysInMonth = 31;
        }

        var $dateDay = $('#formDateDay');
        $dateDay.empty();
        $dateDay.append('<option disabled selected>Select</option>');
        for (var day = 1; day <= daysInMonth; day++) {
            $dateDay.append('<option value="' + day + '">' + day + '</option>');
        }

        if (selectedDay) {
            $dateDay.val(selectedDay);
        }

        $('#date-error').addClass('hide');
    }

    $('#formDateMonth').change(function() {
        updateDaysInMonth();
    });

    $('#formDateDay').focus(function() {
        if ($('#formDateMonth').val() === null || $('#formDateMonth').val() === '') {
            $('#date-error').removeClass('hide');
        } else {
            $('#date-error').addClass('hide');
        }
    });

    // Initialize date day if editing
    @if(isset($editMember['data']) && isset($editMember['data']['date_month']) && isset($editMember['data']['date_day']))
        $('#formDateMonth').trigger('change');
        updateDaysInMonth('{{ $editMember['data']['date_day'] }}');
        // Scroll to form when editing
        $('html, body').animate({
            scrollTop: $('#addFormContainer').offset().top - 100
        }, 500);
    @endif

    // Restore date_month / date_day from validation old() when form shown after validation fail
    @if($errors->any() && old('date_month'))
        $('#formDateMonth').trigger('change');
        updateDaysInMonth('{{ old("date_day", "") }}');
    @endif

    // Show "Others" relation input when old('relation') is Others
    @if(old('relation') === 'Others')
        $('#formOtherRelation').show();
    @endif

    // Scroll to form when validation errors or session error
    @if(session('error') || $errors->any())
        $('html, body').animate({
            scrollTop: $('#addFormContainer').offset().top - 100
        }, 500);
    @endif

    // Client-side validation: prevent submit when month/day/relation empty (avoids loader + redirect)
    $('#specialDayForm').on('submit', function(e) {
        var monthSelect = $('#formDateMonth');
        var daySelect = $('#formDateDay');
        var relationSelect = $('#formRelation');
        var month = monthSelect.val();
        var day = daySelect.val();
        var relation = relationSelect.val();
        var monthOpt = monthSelect.find('option:selected');
        var dayOpt = daySelect.find('option:selected');
        var relationOpt = relationSelect.find('option:selected');

        $('#date_month-error').html('').hide();
        $('#date_day-error').html('').hide();
        $('#relation-error').html('').hide();
        $('#date-error').addClass('hide');

        var isValid = true;

        if (!month || month === '' || monthOpt.is(':disabled') || monthOpt.text().trim() === 'Select') {
            $('#date_month-error').html('The month field is required.').css('display', 'block');
            isValid = false;
        }
        if (!day || day === '' || dayOpt.is(':disabled') || dayOpt.text().trim() === 'Select') {
            $('#date_day-error').html('The day field is required.').css('display', 'block');
            isValid = false;
        }
        if (!month || month === '' || monthOpt.is(':disabled')) {
            $('#date-error').removeClass('hide');
            isValid = false;
        }

        var relationPlaceholder = relationOpt.text().trim().indexOf('Select Relation') === 0 || relationOpt.is(':disabled');
        if (!relation || relation === '' || relationPlaceholder) {
            $('#relation-error').html('The relation field is required.').css('display', 'block');
            isValid = false;
        } else if (relation === 'Others') {
            var otherRelation = $.trim($('#formOtherRelation').val());
            if (!otherRelation) {
                $('#relation-error').html('Please enter your relation.').css('display', 'block');
                isValid = false;
            }
        }

        if (!isValid) {
            e.preventDefault();
            e.stopPropagation();
            $('#addFormContainer').slideDown();
            var firstErr = $('.error-message:visible').first();
            if (firstErr.length) {
                $('html, body').animate({ scrollTop: firstErr.offset().top - 100 }, 500);
            }
            return false;
        }
    });

    // Reset form function
    function resetForm() {
        $('#specialDayForm')[0].reset();
        $('#formMemberId').val('');
        $('#formDateDay').empty().append('<option disabled selected>Select</option>');
        $('#formOtherRelation').hide();
        $('#formTitle').text('Add Special Day');
        $('#submitButton').text('Add Special Day');
        $('.error-message').html('').hide();
    }
});
</script>

