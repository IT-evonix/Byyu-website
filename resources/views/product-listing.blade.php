@include('layout.header')
<script>
    function filter_menu() {
        var x = document.getElementById("filter_menu_box");
        if (x.className === "occassion_menu_box") {
            x.className += " occassion_menu_open";
        } else {
            x.className = "occassion_menu_box";
        }
    }
</script>
<main class="new_event_product_main new_filter_page_main">
    <div class="middle_box width100">
        <section class="new_occation_section">
            <div class="container-fluid" style="position: relative;">
                    <!-- MIDDLE-CONTENT-START -->
                    <div class="about_listing_rightbox">
                        <form class="filterForm" method="get" action="{{URL::current()}}"> 
                            <div>
                                <div class="row maincategory_box new_maincategory_box" style="position: relative;">
                                    <div class="col-lg-12">
                                        <div class="container" style="position: relative;z-index: 5;">
                                            <div class="row">
                                                <div class="col-lg-12 text-center">
                                                    <!--<h1 class="black_heading" style="font-size: 25px">-->
                                                    <!--    @if(!empty(Request::get('search_text'))) {{ucfirst(str_replace('-', ' ', Request::get('search_text')))}} @endif-->
                                                    <!--    @if(!empty(Request::get('occasion_name'))) {{ucfirst(Request::get('occasion_name'))}} @endif-->
                                                    <!--</h1>-->
                                                    
                                                     <h1 class="black_heading" style="font-size: 25px">
                                                        @if(!empty(Request::get('search_text'))) {{ucfirst(str_replace('-', ' ', Request::get('search_text')))}} @endif
                                                        @if(!empty(Request::get('occasion_name'))) {{ucfirst(Request::get('occasion_name'))}} @endif
                                                        @if(empty(Request::get('search_text')) && empty(Request::get('occasion_name'))) Products @endif
                                                    </h1>
                                                    @php  
                                                    //$category_url = explode('/',URL::current());
                                                    //$category_id = end($category_url); 
                                                    $catId = 0;
                                                    $query_cat_id = Request::get('category_id');
                                                    if(!empty($query_cat_id)){
                                                        $catDataArr = explode('-',$query_cat_id);
                                                        $catId = $catDataArr[1];
                                                    }
                                                    @endphp
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-lg-12 new_occasion_slider_mainbox">
                                                    <div class="owl-page_product_list">
                                                        @php $subcategories = array();$cid =""; @endphp
                                                        @if(!empty($categories))
                                                        @foreach($categories as $index=>$category)
                                                        @php
                                                            //echo "<pre>";print_r($category);"</pre>";
                                                            $category_slug = \Str::slug($category['title'],'-').'-'.$category['cat_id'];
                                                            if($catId != 0){
                                                                if($catId == $category['cat_id']){
                                                                    $cid =$category['cat_id'];
                                                                    $subcategories = !empty($category['subcategory'])?$category['subcategory']:[];
                                                                }
                                                            }else{
                                                               // if($index == 0){
                                                               //     $cid =$category['cat_id'];
                                                               //     $subcategories = !empty($category['subcategory'])?$category['subcategory']:[];
                                                               // }
                                                            }
                                                        @endphp
                                                                <div class="item">
                                                                    <div class="new_occasion_slider_listing">
                                                                        <input type="radio" name="cattitle" class="cattitle" id="cattitle_{{$category['cat_id']}}" data-category-id="{{$category['cat_id']}}" @if($cid == $category['cat_id']) checked="checked" @endif />
                                                                        <label for="cattitle_{{$category['cat_id']}}">
                                                                            <div class="new_occasion_slider_icon">
                                                                                <!--<img src="{{ENV('ADMIN_APP_URL')}}{{$category['image']}}" class="img-fluid">-->
                                                                                  <img src="{{ENV('ADMIN_APP_URL')}}{{$category['image']}}" class="img-fluid" alt="{{$category['title'] ?? 'Category'}}">
                                                                            </div>
                                                                            <div class="page_product_listing_heading">
                                                                                {{$category['title']}}
                                                                            </div>
                                                                        </label>
                                                                    </div>
                                                                </div>
                                                        @endforeach    
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>
                                        </div>                                
                                    </div>
                                </div>
                            </div>
                            <div class="row @if($catId == 0) d-none  @endif sub-cat-main">
                            <div class="col-lg-12">
                                <div class="container">
                                    <div class="row" style="align-items: center;">
                                        <div class="col-lg-1 pt-1 pb-1" style="font-family: Metropolis-Bold;">BY TYPES:</div>
                                            @if(!empty($categories))
                                            @foreach($categories as $index=>$category)
                                            @php $category_slug = \Str::slug($category['title'],'-').'-'.$category['cat_id']; @endphp
                                            @if(!empty($category['subcategory']))
                                                <div class="col-lg-10 subcat_list @if($cid == $category['cat_id']) @else d-none @endif" id="subcat_list_{{$category['cat_id']}}" >
                                                @foreach($category['subcategory'] as $subcategory)
                                                    <div class="new_by_type_listing">
                                                        <input type="radio" name="subcat" class="subcat" id="sub{{$subcategory['cat_id']}}" value="{{$subcategory['cat_id']}}">
                                                        <label for="sub{{$subcategory['cat_id']}}">{{$subcategory['title']}}</label>
                                                    </div>
                                                @endforeach
                                                </div>
                                            @endif
                                            @endforeach
                                            @endif
                                    </div>
                                </div>
                            </div>
                            </div>
                            <input type="hidden" name="search_text" value="@if(!empty(Request::get('search_text'))) {{ucfirst(Request::get('search_text'))}} @endif">
                            <input type="hidden" value="<?php echo @$data_arr['occasion_id'];?>" name="occasion_id">
                            <input type="hidden" value="@if(!empty(Request::get('gender_id'))) {{Request::get('gender_id')}} @else {{@$data_arr['gender_id']}}  @endif" name="gender_id">
                            <input type="hidden" value="@if(!empty(Request::get('relationship_id'))) {{Request::get('relationship_id')}} @else {{@$data_arr['relationship_id']}}  @endif" name="relationship_id">
                            <input type="hidden" value="<?php echo @$data_arr['min_age'];?>" name="min_age">
                            <input type="hidden" value="<?php echo @$data_arr['max_age'];?>" name="max_age">
                            <input type="hidden" value="{{$cid}}" name="cat_id" id="cat_id">
                            <input type="hidden" value="{{ ($cid == '')? "":'parent'}}" name="cat_type" id="cat_type">
                            <div class="page_product_list_filte_section">
                                <div class="row">
                                    <div class="col-lg-12">
                                        <div class="container">
                                            <div class="row">
                                                <div class="col-lg-12">
                                                    <div class="page_product_filter_mainbox">
                                                        <div class="page_product_filter_leftbox">
                                                            <div class="page_product_filter_heading" style='display:none'>Filters:</div>
                                                                <div class="page_product_filter_selects filter_select">
                                                                <!--<select class="form-select" name="pricesortid" id="pricesortid">-->
                                                                <!--    <option value="">Price</option>-->
                                                                <!--    @if(!empty($filterPrice))-->
                                                                <!--    <?php $i=1; ?>-->
                                                                <!--    @foreach($filterPrice as $filter)-->
                                                                <!--    <option value="{{$filter['id']}}">{{$filter['name']}}</option>-->
                                                                <!--    <?php $i=$i+1; ?>-->
                                                                <!--    @endforeach-->
                                                                <!--    @endif-->
                                                                <!--</select>-->
                                                                <!--<select class="form-select" name="discountsortid" id="discountsortid">-->
                                                                <!--    <option value="">Discount</option>-->
                                                                <!--    @if(!empty($filterDiscount))-->
                                                                <!--    <?php $i=1; ?>-->
                                                                <!--    @foreach($filterDiscount as $filter)-->
                                                                <!--        <option value="{{$filter['id']}}">{{$filter['name']}}</option>-->
                                                                <!--    <?php $i=$i+1; ?>-->
                                                                <!--    @endforeach-->
                                                                <!--    @endif                    -->
                                                                <!--</select>-->
                                                                @php
                                                                $occasion_id = explode('-',@$data_arr['occasion_id']);
                                                                @endphp
                                                                <select class="form-select" name="occasionid" id="occasionid" style='display:none'>
                                                                    <option value="">Occasion</option>
                                                                    @if(!empty($filterOcassion))
                                                                    <?php $i=1; 
                                                                    ?>
                                                                    @foreach($filterOcassion as $filter)
                                                                        <option value="{{$filter['id']}}" @if(!empty($occasion_id[1]) && $filter['id'] == trim($occasion_id[1])) selected @endif>{{$filter['name']}}</option>
                                                                    <?php $i=$i+1; ?>
                                                                    @endforeach
                                                                    @endif                    
                                                                </select>
                                                            </div>
                                                        </div>
                                                        <div class="page_product_filter_rightbox">
                                                            <div class="page_product_filter_heading">
                                                                <div>
                                                                    <svg width="18" height="18" viewBox="0 0 18 18" fill="none"
                                                                        xmlns="http://www.w3.org/2000/svg"
                                                                        xmlns:xlink="http://www.w3.org/1999/xlink">
                                                                        <rect width="18" height="18" fill="url(#pattern0_681_19)" />
                                                                        <defs>
                                                                            <pattern id="pattern0_681_19" patternContentUnits="objectBoundingBox"
                                                                                width="1" height="1">
                                                                                <use xlink:href="#image0_681_19" transform="scale(0.000976562)" />
                                                                            </pattern>
                                                                            <image id="image0_681_19" width="1024" height="1024"
                                                                                preserveAspectRatio="none"
                                                                                xlink:href="data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAABAAAAAQACAYAAAB/HSuDAAAgAElEQVR4Xuzd3et123XQ8VMvcmoVFKOtWL1QUCnaC0mLKKXNTaLJaauXIvUFKi30quJfIN4VvBEU1BtrL1TSnPiCItEWtBWhTQStoKCi3voSC0kVtIldv/Q86T7PeX6/vedcc805xhyfwKYvz95rzfUZ4zy4v9mxX/eWfxEgQIAAAQIECBAgQIAAAQLbC3zd9k/oAQkQIECAAAECBAgQIECAAIG3BABLQIAAAQIECBAgQIAAAQIECggIAAWG7BEJECBAgAABAgQIECBAgIAAYAcIECBAgAABAgQIECBAgEABAQGgwJA9IgECBAgQIECAAAECBAgQEADsAAECBAgQIECAAAECBAgQKCAgABQYskckQIAAAQIECBAgQIAAAQICgB0gQIAAAQIECBAgQIAAAQIFBASAAkP2iAQIECBAgAABAgQIECBAQACwAwQIECBAgAABAgQIECBAoICAAFBgyB6RAAECBAgQIECAAAECBAgIAHaAAAECBAgQIECAAAECBAgUEBAACgzZIxIgQIAAAQIECBAgQIAAAQHADhAgQIAAAQIECBAgQIAAgQICAkCBIXtEAgQIECBAgAABAgQIECAgANgBAgQIECBAgAABAgQIECBQQEAAKDBkj0iAAAECBAgQIECAAAECBAQAO0CAAAECBAgQIECAAAECBAoICAAFhuwRCRAgQIAAAQIECBAgQICAAGAHCBAgQIAAAQIECBAgQIBAAQEBoMCQPSIBAgQIECBAgAABAgQIEBAA7AABAgQIECBAgAABAgQIECggIAAUGLJHJECAAAECBAgQIECAAAECAoAdIECAAAECBAgQIECAAAECBQQEgAJD9ogECBAgQIAAAQIECBAgQEAAsAMECBAgQIAAAQIECBAgQKCAgABQYMgekQABAgQIECBAgAABAgQICAB2gAABAgQIECBAgAABAgQIFBAQAAoM2SMSIECAAAECBAgQIECAAAEBwA4QIECAAAECBAgQIECAAIECAgJAgSF7RAIECBAgQIAAAQIECBAgIADYAQIECBAgQIAAAQIECBAgUEBAACgwZI9IgAABAgQIECBAgAABAgQEADtAgAABAgQIECBAgAABAgQKCAgABYbsEQkQIECAAAECBAgQIECAgABgBwgQIECAAAECBAgQIECAQAEBAaDAkD0iAQIECBAgQIAAAQIECBAQAOwAAQIECBAgQIAAAQIECBAoICAAFBiyRyRAgAABAgQIECBAgAABAgKAHSBAgAABAgQIECBAgAABAgUEBIACQ/aIBAgQIECAAAECBAgQIEBAALADBAgQIECAAAECBAgQIECggIAAUGDIHpEAAQIECBAgQIAAAQIECAgAdoAAAQIECBAgQIAAAQIECBQQEAAKDNkjEiBAgAABAgQIECBAgAABAcAOECBAgAABAgQIECBAgACBAgICQIEhe0QCBAgQIECAAAECBAgQICAA2AECBAgQIECAAAECBAgQIFBAQAAoMGSPSIAAAQIECBAgQIAAAQIEBAA7QIAAAQIECBAgQIAAAQIECggIAAWG7BEJECBAgAABAgQIECBAgIAAYAcIECBAgAABAgQIECBAgEABAQGgwJA9IgECBAgQIECAAAECBAgQEADsAAECBAgQIECAAAECBAgQKCAgABQYskckQIAAAQIECBAgQIAAAQICgB0gQIAAAQIECBAgQIAAAQIFBASAAkP2iAQIECBAgAABAgQIECBAQACwAwQIECBAgAABAgQIECBAoICAAFBgyB6RAAECBAgQIECAAAECBAgIAHaAAAECBAgQIECAAAECBAgUEBAACgzZIxIgQIAAAQIECBAgQIAAAQHADhAgQIAAAQIECBAgQIAAgQICAkCBIXtEAgQIECBAgAABAgQIECAgANgBAgQIECBAgAABAgQIECBQQEAAKDBkj0iAAAECBAgQIECAAAECBAQAO0CAAAECBAgQIECAAAECBAoICAAFhuwRCRAgQIAAAQIECBAgQICAAGAHCBAgQIAAAQIECBAgQIBAAQEBoMCQPSIBAgQIECBAgAABAgQIEBAA7AABAgQIECBAgAABAgQIECggIAAUGLJHJECAAAECBAgQIECAAAECAoAdIECAAAECBAgQIECAAAECBQQEgAJD9ogECBAgQIAAAQIECBAgQEAAsAMECBAgQIAAAQIECBAgQKCAgABQYMgekQABAgQIECBAgAABAgQICAB2gAABAgQIECBAgAABAgQIFBAQAAoM2SMSIECAAAECBAgQIECAAAEBwA4QIECAAAECBAgQIECAAIECAgJAgSF7RAIECBAgQIAAAQIECBAgIADYAQIECBAgQIAAAQIECBAgUEBAACgwZI9IgAABAgQIECBAgAABAgQEADtAgAABAgQIECBAgAABAgQKCAgABYbsEQkQIECAAAECBAgQIECAgABgBwgQIECAAAECBAgQIECAQAEBAaDAkD0iAQIECBAgQIAAAQIECBAQAOwAAQIECBAgQIAAAQIECBAoICAAFBiyRyRAgAABAgQIECBAgAABAgKAHSBAgAABAgQIECBAgAABAgUEBIACQ/aIBAgQIECAAAECBAgQIEBAALADBAgQIECAAAECBAgQIECggIAAUGDIHpEAAQIECBAgQIAAAQIECAgAdoAAAQIECBAgQIAAAQIECBQQEAAKDNkjEiBAgAABAgQIECBAgAABAcAOECBAgAABAgQIECBAgACBAgICQIEhe0QCBAgQIECAAAECBAgQICAA2AECBAgQIECAAAECBAgQIFBAQAAoMGSPSIAAAQIECBAgQIAAAQIEBAA7QIAAAQIECBAgQIAAAQIECggIAAWG7BEJECBAgAABAgQIECBAgIAAYAcIECBAgAABAgQIECBAgEABAQGgwJA9IgECBAgQIECAAAECBAgQEADsAAECBAgQIECAAAECBAgQKCAgABQYskckQIAAAQIECBAgQIAAAQICgB0gQIAAAQIECBAgQIAAAQIFBASAAkP2iAQIECBAgAABAgQIECBAQACwAwQIECBAgAABAgQIECBAoICAAFBgyB6RAAECBAgQIECAAAECBAgIAHaAAAECBAgQIECAAAECBAgUEBAACgzZIxIgQIAAAQIECBAgQIAAAQHADhAgQIAAAQIECBAgQIAAgQICAkCBIXtEAgQIECBAgAABAgQIECAgANgBAgQIECBAgAABAgQIECBQQEAAKDBkj0iAAAECBAgQIECAAAECBAQAO0CAAAECBAgQIECAAAECBAoICAAFhuwRCRAgQIAAAQIECBAgQICAAGAHCBAgQIAAAQIECBAgQIBAAQEBoMCQPSIBAgQIECBAgAABAgQIEBAA7AABAgQIECBAgAABAgQIECggIAAUGLJHJECAAAECBAgQIECAAAECAoAdIECAAAECBAgQIECAAAECBQQEgAJD9ogECBAgQIAAAQIECBAgQEAAsAMECBAgQIAAAQIECBAgQKCAgABQYMgekQABAgQIECBAgAABAgQICAB2gAABAgQIECBAgAABAgQIFBAQAAoM2SMSIECAAAECBAgQIECAAAEBwA4QIECAAAECBAgQIECAAIECAgJAgSF7RAIECBAgQIAAAQIECBAgIADYAQIECBAgQIAAAQIECBAgUEBAACgwZI9IgAABAgQIECBAgAABAgQEADtAgAABAgQIECBAgAABAgQKCAgABYbsEQkQIECAAAECBAgQIECAgABgBwgQIECAAAECBAgQIECAQAEBAaDAkD0iAQIECBAgQIAAAQIECBAQAOwAAQIECBAgQIAAAQIECBAoICAAFBiyRyRAgAABAgQIECBAgAABAgKAHSBAgAABAgQIECBAgAABAgUEBIACQ/aIBAgQIECAAAECBAgQIEBAALADBAgQIECAAAECBAgQIECggIAAUGDIHpEAAQIECBAgQIAAAQIECAgAdoAAAQIECBAgQIAAAQIECBQQEAAKDNkjEiBAgAABAgQIECBAgAABAcAOECBAgAABAgQIECBAgACBAgICQIEhe0QCBAgQIECAAAECBAgQICAA2AECBAgQIECAAAECBAgQIFBAQAAoMGSPSIAAAQIECBAgQIAAAQIEBAA7QIAAAQIECBAgQIAAAQIECggIAAWG7BEJECBAgAABAgQIECBAgIAAYAcIECBAgAABAgQIECBAgEABAQGgwJA9IgECBAgQIECAAAECBAgQEADsAAECBAgQIECAAAECBAgQKCAgABQYskckQIAAAQIECBAgQIAAAQICgB0gQIAAAQIECBAgQIAAAQIFBASAAkP2iAQIECBAgAABAgQIECBAQACwAwQIECBAgAABAgQIECBAoICAAFBgyB6RAAECBAgQIECAAAECBAgIAHaAAAECBAgQIECAAAECBAgUEBAACgzZIxIgQIAAAQIECBAgQIAAAQHADhAgQIAAAQIECBAgQIAAgQICAkCBIXtEAgQIECBAgAABAgQIECAgANgBAgQIECBAgAABAgQIECBQQEAAKDBkj0iAAAECBAgQIECAAAECBAQAO0CAAAECBAgQIECAAAECBAoICAAFhuwRCRAgQIAAAQIECBAgQICAAGAHCBAgQIAAAQIECBAgQIBAAQEBoMCQPSIBAgQIECBAgAABAgQIEBAA7AABAgQIECBAgAABAgQIECggIAAUGLJHJECAAAECBAgQIECAAAECAoAdIECAAAECBAgQIECAAAECBQQEgAJD9ogECBAgQIAAAQIECBAgQEAAsAMECBAgQIAAAQIECBAgQKCAgABQYMgekQABAgQIECBAgAABAgQICAB2gAABAgQIECBAgAABAgQIFBAQAAoM2SMSIECAAAECBAgQIECAAAEBwA4QIECAAAECBAgQIECAAIECAgJAgSF7RAIECBAgQIAAAQIECBAgIADYAQIECBAgQIAAAQIECBAgUEBAACgwZI9IgAABAgQIECBAgAABAgQEADtAgAABAgQIECBAgAABAgQKCAgABYbsEQkQIECAAAECBAgQIECAgABgBwgQIECAAAECBAgQIECAQAEBAaDAkD0iAQIECBAgQIAAAQIECBAQAOwAAQIECBAgQIAAAQIECBAoICAAFBiyRyRAgAABAgQIECBAgAABAgKAHSBAgAABAgQIECBAgAABAgUEBIACQ/aIBAgQIECAAAECBAgQIEBAALADBAgQIECAAAECBAgQIECggIAAUGDIHpEAAQIECBAgQIAAAQIECAgAdoAAAQIECBAgQIAAAQIECBQQEAAKDNkjEiBAgAABAgQIECBAgAABAcAOECBAgAABAgQIECBAgACBAgICQIEhe0QCBAgQIECAAAECBAgQICAA2AECBAgQIECAAAECBAgQIFBAQAAoMGSPSIAAAQIECBAgQIAAAQIEBAA7QIAAAQIECBAgQIAAAQIECggIAAWG7BEJECBAgAABAgQIECBAgIAAYAcIECBAgAABAgQIECBAgEABAQGgwJA9IgECBAgQIECAAAECBAgQEADsAAECBAgQIECAAAECBAgQKCAgABQYskckQIAAAQIECBAgQIAAAQICgB0gQIAAAQIECBAgQIAAAQIFBASAAkP2iAQIECBAgAABAgQIECBAQACwAwQIECBAgAABAgQIECBAoICAAFBgyB6RAAECBAgQIECAAAECBAgIAHaAQB6Bt4+j/trj9eve+69fPv7r/z5eP3+8vni8fjHPozgpAQIECBAgQIAAAQKzBQSA2eLuR+Axgd96vO27jtcfPF6/63j9zuP1247Xr3rm4//v+N//l+P1H47XvzteP3W8fvp4/c/HbuddBAgQIECAAAECBAjsLiAA7D5hz5dJ4CPHYf/48fqjx+t3DDj4/z+u8W+O16eP1986Xv9xwDVdggABAgQIECBAgACBpAICQNLBOfY2Ak8/6f/+4/VDx+vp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AvkFBID8M4zwBI9GgOxf/gWA/QJASwTw5T/C3zbOQIAAAQIECBAg0C0gAHTT+eBrAvciwA5f/gWAPQPAIxHAl39/5REgQIAAAQIECKQXEADSjzDUAzwXAXb58i8A7BsAXooAvvyH+mvGYQgQIECAAAECBHoFBIBeOZ97TuCd4w8+fbzefu8NO335FwD2DgBvigC+/Pu7jgABAgQIECBAYBsBAWCbUYZ6kFcR4DPHqb7veH051OnOHeYjx8c/d+4S2336w8cTfWGjp/rQ8SyfOl7febw+frx+dqNn8ygECBAgQIAAAQKFBQSAwsO/+NG//bj+54/XVy6+z+zLCwAfFN8tADw94dMvWH778fr3sxfM/QgQIECAAAECBAhcJSAAXCXrursKCAA1AsCu++u5CBAgQIAAAQIECgsIAIWH79G7BAQAAaBrcXyIAAECBAgQIECAwGoBAWD1BNw/m4AAIABk21nnJUCAAAECBAgQIPBVAQHAIhBoExAABIC2jfFuAgQIECBAgAABAkEEBIAgg3CMNAICgACQZlkdlAABAgQIECBAgMCtgABgHwi0CQgAAkDbxng3AQIECBAgQIAAgSACAkCQQThGGgEBQABIs6wOSoAAAQIECBAgQMAvAOwAgX4BAUAA6N8enyRAgAABAgQIECCwUMAvABbiu3VKAQFAAEi5uA5NgAABAgQIECBAQACwAwTaBAQAAaBtY7ybAAECBAgQIECAQBABASDIIBwjjYAAIACkWVYHJUCAAAECBAgQIHArIADYBwJtAgKAANC2Md5NgAABAgQIECBAIIiAABBkEI6RRkAAEADSLKuDEiBAgAABAgQIEPALADtAoF9AABAA+rfHJwkQIECAAAECBAgsFPALgIX4bp1SQAAQAFIurkMTIECAAAECBAgQEADsAIE2AQFAAGjbGO8mQIAAAQIECBAgEERAAAgyCMdIIyAACABpltVBCRAgQIAAAQIECNwKCAD2gUCbgAAgALRtjHcTIECAAAECBAgQCCIgAAQZhGOkERAABIA0y+qgBAgQIECAAAECBPwCwA4Q6BcQAASA/u3xSQIECBAgQIAAAQILBfwCYCG+W6cUEAAEgJSL69AECBAgQIAAAQIEBAA7QKBNQAAQANo2xrsJECBAgAABAgQIBBEQAIIMwjHSCAgAAkCaZXVQAgQIECBAgAABArcCAoB9INAmIAAIAG0b490ECBAgQIAAAQIEgggIAEEG4RhpBAQAASDNsjooAQIECBAgQIAAAb8AsAME+gUEAAGgf3t8kgABAgQIECBAgMBCAb8AWIjv1ikFBAABIOXiOjQBAgQIECBAgAABAcAOEGgTEAAEgLaN8W4CBAgQIECAAAECQQQEgCCDcIw0AgKAAJBmWR2UAAECBAgQIECAwK2AAGAfCLQJCAACQNvGeDcBAgQIECBAgACBIAICQJBBOEYaAQFAAEizrA5KgAABAgQIECBAwC8A7ACBfgEBQADo3x6fJECAAAECBAgQILBQwC8AFuK7dUoBAUAASLm4Dk2AAAECBAgQIEBAALADBNoEBAABoG1jvDuKwDcfB3knymGcgwABAgSGCbx7XOl/DLuaCxHYXEAA2HzAHm+4gAAgAAxfKhecIvCx4y6fnXInNyFAgACBmQLfdtzs8zNv6F4EMgsIAJmn5+wrBAQAAWDF3rnneQEB4LyhKxAgQCCigAAQcSrOFFZAAAg7GgcLKiAACABBV9Ox7ggIAFaEAAECewoIAHvO1VNdJCAAXATrstsKCAACwLbLvfmDCQCbD9jjESBQVkAAKDt6D94jIAD0qPlMZQEBQACovP+Zn10AyDw9ZydAgMDzAgKA7SDQICAANGB5K4FDQAAQAPyDkFNAAMg5N6cmQIDAPQEB4J6QPydwIyAAWAcCbQICgADQtjHeHUVAAIgyCecgQIDAWAEBYKynq20uIABsPmCPN1xAABAAhi+VC04REACmMLsJAQIEpgsIANPJ3TCzgACQeXrOvkJAABAAVuyde54XEADOG7oCAQIEIgoIABGn4kxhBQSAsKNxsKACAoAAEHQ1HeuOgABgRQgQILCngACw51w91UUCAsBFsC67rYAAIABsu9ybP5gAsPmAPR4BAmUFBICyo/fgPQICQI+az1QWEAAEgMr7n/nZBYDM03N2AgQIPC8gANgOAg0CAkADlrcSOAQEAAHAPwg5BQSAnHNzagIECNwTEADuCflzAjcCAoB1INAmIAAIAG0b491RBASAKJNwDgIECIwVEADGerra5gICwOYD9njDBQQAAWD4UrngFAEBYAqzmxAgQGC6gAAwndwNMwsIAJmn5+wrBAQAAWDF3rnneQEB4LyhKxAgQCCigAAQcSrOFFZAAAg7GgcLKiAACABBV9Ox7ggIAFaEAAECewoIAHvO1VNdJCAAXATrstsKCAACwLbLvfmDCQCbD9jjESBQVkAAKDt6D94jIAD0qPlMZQEBQACovP+Zn10AyDw9ZydAgMDzAgKA7SDQICAANGB5K4FDQAAQAPyDkFNAAMg5N6cmQIDAPQEB4J6QPydwIyAAWAcCbQICgADQtjHeHUVAAIgyCecgQIDAWAEBYKynq20uIABsPmCPN1xAABAAhi+VC04REACmMLsJAQIEpgsIANPJ3TCzgACQeXrOvkJAABAAVuyde54XEADOG7oCAQIEIgoIABGn4kxhBQSAsKNxsKACAoAAEHQ1HeuOgABgRQgQILCngACw51w91UUCAsBFsC67rYAAIABsu9ybP5gAsPmAPR4BAmUFBICyo/fgPQICQI+az1QWEAAEgMr7n/nZBYDM03N2AgQIPC8gANgOAg0CAkADlrcSOAQEAAHAPwg5BQSAnHNzagIECNwTEADuCflzAjcCAoB1INAmIAAIAG0b491RBASAKJNwDgIECIwVEADGerra5gICwOYD9njDBQQAAWD4UrngFAEBYAqzmxAgQGC6gAAwndwNMwsIAJmn5+wrBAQAAWDF3rnneQEB4LyhKxAgQCCigAAQcSrOFFZAAAg7GgcLKiAACABBV9Ox7ggIAFaEAAECewoIAHvO1VNdJCAAXATrstsKCAACwLbLvfmDCQCbD9jjESBQVkAAKDt6D94jIAD0qPlMZQEBQACovP+Zn10AyDw9ZydAgMDzAgKA7SDQICAANGB5K4FDQAAQAPyDkFNAAMg5N6cmQIDAPQEB4J6QPydwIyAAWAcCbQICgADQtjHeHUVAAIgyCecgQIDAWAEBYKynq20uIABsPmCPN1xAABAAhi+VC04REACmMLsJAQIEpgsIANPJ3TCzgACQeXrOvkJAABAAVuyde54XEADOG7oCAQIEIgoIABGn4kxhBQSAsKNxsKACAoAAEHQ1HeuOgABgRQgQILCngACw51w91UUCAsBFsC67rYAAIABsu9ybP5gAsPmAPR4BAmUFBICyo/fgPQICQI+az1QWEAAEgMr7n/nZBYDM03N2AgQIPC8gANgOAg0CAkADlrcSOAQEAAHAPwg5BQSAnHNzagIECNwTEADuCflzAjcCAoB1INAmIAAIAG0b491RBASAKJNwDgIECIwVEADGerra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AkDKxXVoAgQIECBAgAABAgKAHSDQJiAACABtG+PdBAgQIECAAAECBIIICABBBuEYaQQEAAEgzbI6KAECBAgQIECAAIFbAQHAPhBoExAABIC2jfFuAgQIECBAgAABAkEEBIAgg3CMNAICgACQZlkdlAABAgQIECBAgIBfANgBAv0CAoAA0L89PkmAAAECBAgQIEBgoYBfACzEd+uUAgKAAJBycR2aAAECBAgQIECAgABgBwi0CQgAAkDbxng3AQIECBAgQIAAgSACAkCQQThGGgEBQABIs6wOSoAAAQIECBAgQOBWQACwDwTaBAQAAaBtY7ybAAECBAgQIECAQBABASDIIBwjjYAAIACkWVYHJUCAAAECBAgQIOAXAHaAQL+AACAA9G+PTxIgQIAAAQIECBBYKOAXAAvx3TqlgAAgAKRcXIcmQIAAAQIECBAgIADYAQJtAgKAANC2Md5NgAABAgQIECBAIIiAABBkEI6RRkAAEADSLKuDEiBAgAABAgQIELgVEADsA4E2AQFAAGjbGO8mQIAAAQIECBAgEERAAAgyCMdIIyAACABpltVBCRAgQIAAAQIECPgFgB0g0C8gAAgA/dvjkwQIECBAgAABAgQWCvgFwEJ8t04pIAAIACkX16EJECBAgAABAgQICAB2gECbgAAgALRtjHcTIECAAAECBAgQCCIgAAQZhGOkERAABIA0y+qgBAgQIECAAAECBG4FBAD7QKBNQAAQANo2xrsJECBAgAABAgQIBBEQAIIMwjHSCAgAAkCaZXVQAgQIECBAgAABAn4BYAcI9AsIAAJA//b4JAECBAgQIECAAIGFAn4BsBDfrVMKCAACQMrFdWgCBAgQIECAAAECAoAdINAmIAAIAG0b490ECBAgQIAAAQIEgggIAEEG4RhpBAQAASDNsjooAQIECBAgQIAAgVsBAcA+EGgTEAAEgLaN8W4CBAgQIECAAAECQQQEgCCDcIw0AgKAAJBmWR2UAAECBAgQIECAgF8A2AEC/QICgADQvz0+SYAAAQIECBAgQGChgF8ALMR365QCAoAAkHJxHZoAAQIECBAgQICAAGAHCLQJCAACQNvGeDcBAgQIECBAgACBIAICQJBBOEYaAQFAAEizrA5KgAABAgQIECBA4FZAALAPBNoEBAABoG1jvJsAAQIECBAgQIBAEAEBIMggHCONgAAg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gAABAgT8AsAOEOgXEAAEgP7t8UkCBAgQIECAAAECCwX8AmAhvlunFBAABICUi+vQBAgQIECAAAECBAQAO0CgTUAAEADaNsa7CRAgQIAAAQIECAQREACCDMIx0ggIAAJAmmV1UAIECBAgQIAAAQK3AgKAfSDQJiAACABtG+PdBAgQIECAAAECBIIICABBBuEYaQQEAAEgzbI6KAECBAgQIECAAAG/ALADBPoFBAABoH97fJIAAQIECBAgQIDAQgG/AFiI79YpBQQAASDl4jo0AQIECBAgQIAAAQHADhBoExAABIC2jfFuAgQIECBAgAABAkEEBIAgg3CMNAICgACQZlkdlAABAgQIECBAgMCtgABgHwi0CQgAAkDbxng3AQIECBAgQIAAgSACAkCQQThGGgEBQABIs6wOSoAAAQIECBAgQMAvAOwAgX4BAUAA6N8enyRAgAABAgQIECCwUMAvABbiu3VKAQFAAEi5uA5NgAABAgQIECBAQACwAwTaBAQAAaBtY7ybAAECBAgQIECAQBABASDIIBwjjYAAIACkWVYHJUCAAAECBAgQIHArIADYBwJtAgKAANC2Md5NgAABAgQIECBAIIiAABBkEI6RRkAAEADSLKuDEiBAgAABAgQIEPALADtAoF9AABAA+rfHJwkQIECAAAECBAgsFPALgIX4bp1SQAAQAFIurkMTIECAAAECBAgQEADsAIE2AQFAAGjbGO8mQIAAAQIECBAgEERAAAgyCMdIIyAACABpltVBCRAgQIAAAQIECNwKCAD2gUCbgAAgALRtjHcTIECAAAECBAgQCCIgAAQZhGOkERAABIA0y+qgBAgQIECAAAECBPwCwA4Q6BcQAASA/u3xSQIECBAgQIAAAQILBfwCYCG+W6cUEAAEgJSL69AECBAgQIAAAQIEBAA7QKBNQAAQANo2xrsJECBAgAABAgQIBBEQAIIMwjHSCAgAAkCaZXVQAgQIECBAgAABArcCAoB9INAmIAAIAG0b490ECBAgQIAAAQIEgggIAEEG4RhpBAQAASDNsjooAQIECBAgQIAAAb8AsAME+gUEAAGgf3t8kgABAgQIECBAgMBCAb8AWIjv1ikFBAABIOXiOjQBAgQIECBAgAABAcAOEGgTEAAEgLaN8W4CBAgQIECAAAECQQQEgCCDcIw0AgKAAJBmWR2UAAECBAgQIECAwK2AAGAfCLQJCAACQNvGeDcBAgQIECBAgACBIAICQJBBOEYaAQFAAEizrA5KgAABAgQIECBAwC8A7ACBfgEBQADo3x6fJECAAAECBAgQILBQwC8AFuK7dUoBAUAASLm4Dk2AAAECBAgQIEBAALADBNoEBAABoG1jvJsAAQIECBAgQIBAEAEBIMggHCONgAAgAKRZVgclQIAAAQIECBAgcCsgANgHAm0CAoAA0LYx3k2AAAECBAgQIEAgiIAAEGQQjpFGQAAQANIsq4MSIECAAAECBAgQ8AsAO0CgX0AAEAD6t8cnCRAgQIAAAQIECCwU8AuAhfhunVJAABAAUi6uQxMgQIAAAQIECBAQAOwAgTYBAUAAaNsY7yZAgAABAgQIECAQREAACDIIx0gjIAAIAGmW1UEJECBAgAABAgQI3AoIAPaBQJuAACAAtG2MdxMgQIAAAQIECBAIIiAABBmEY6QREAAEgDTL6qAECBAgQIAAAQIE/ALADhDoFxAABID+7fFJAgQIECBAgAABAgsF/AJgIb5bpxQQAASAlIvr0AQIECBAgAABAgQEADtAoE1AABAA2jbGuwkQIECAAAECBAgEERAAggzCMdIICAACQJpldVACBAgQIECAAAECtwICgH0g0CYgAAgAbRvj3QQIECBAgAABAgSCCAgAQQbhGGkEBAABIM2yOigBAgQIECBAgAABvwCwAwT6BQQAAaB/e3ySAAECBAgQIECAwEIBvwBYiO/WKQUEAAEg5eI6NAECBAgQIECAAAEBwA4QaBMQAASAto3xbgIECBAgQIAAAQJBBASAIINwjDQCAoAAkGZZHfR9At94/E/fyYRAAoHPH2f8zwnO6YgECBAgkFBAAEg4NEdeKiAACABLF9DNuwU+dnzys92f9kEC8wR+8LjVX5t3O3ciQIAAgUoCAkClaXvWEQICgAAwYo9cY76AADDf3B37BASAPjefIkCAAIEHBASAB5C8hcCNgAAgAPgHIqeAAJBzbhVPLQBUnLpnJkCAwCQBAWAStNtsIyAACADbLHOxBxEAig088eMKAImH5+gECBCILiAARJ+Q80UTEAAEgGg76TyPCQgAjzl513oBAWD9DJyAAAEC2woIANuO1oNdJCAACAAXrZbLXiwgAFwM7PLDBASAYZQuRIAAAQKvCwgAdoJAm4AAIAC0bYx3RxEQAKJMwjnuCQgA94T8OQECBAh0CwgA3XQ+WFRAABAAiq5++scWANKPsMwDCABlRu1BCRAgMF9AAJhv7o65BQQAASD3Btc9vQBQd/bZnlwAyDYx5yVAgEAiAQEg0bAcNYSAACAAhFhEh2gWEACayXxgkYAAsAjebQkQIFBBQACoMGXPOFJAABAARu6Ta80TEADmWbvTOQEB4JyfTxMgQIDACwICgPUg0CYgAAgAbRvj3VEEBIAok3COewICwD0hf06AAAEC3QICQDedDxYVEAAEgKKrn/6xBYD0IyzzAAJAmVF7UAIECMwXEADmm7tjbgEBQADIvcF1Ty8A1J19ticXALJNzHkJECCQSEAASDQsRw0hIAAIACEW0SGaBQSAZjIfWCQgACyCd1sCBAhUEBAAKkzZM44UEAAEgJH75FrzBASAedbudE5AADjn59MECBAg8IKAAGA9CLQJCAACQNvGeHcUAQEgyiSc456AAHBPyJ8TIECAQLeAANBN54NFBQQAAaDo6qd/bAEg/QjLPIAAUGbUHpQAAQLzBQSA+ebumFtAABAAcm9w3dMLAHVnn+3JBYBsE3NeAgQIJBIQABINy1FDCAgAAkCIRXSIZgEBoJnMBxYJCACL4N2WAAECFQQEgApT9owjBQQAAWDkPrnWPAEBYJ61O50TEADO+fk0AQIECLwgIABYDwJtAgKAANC2Md4dRUAAiDIJ57gnIADcE/LnBAgQINAtIAB00/lgUQEBQAAouvrpH1sASD/CMg8gAJQZtQclQIDAfAEBYL65O+YWEAAEgNwbXPf0AkDd2Wd7cgEg28SclwABAokEBIBEw3LUEAICgAAQYhEdollAAGgm84FFAgLAIni3JUCAQAUBAaDClD3jSAEBQAAYuU+uNU9AAJhn7U7nBASAc34+TYAAAQIvCAgA1oNAm4AAIAC0bYx3RxEQAKJMwjnuCQgA94T8OQECBAh0CwgA3XQ+WFRAABAAiq5++scWANKPsMwDCABlRu1BCRAgMF9AAJhv7o65BQQAASD3Btc9vQBQd/bZnlwAyDYx5yVAgEAiAQEg0bAcNYSAACAAhFhEh2gWEACayXxgkYAAsAjebQkQIFBBQACoMGXPOFJAABAARu6Ta80TEADmWbvTOQEB4JyfTxMgQIDACwICgPUg0CYgAAgAbRvj3VEEBIAok3COewICwD0hf06AAAEC3QICQDedDxYVEAAEgKKrn/6xBYD0IyzzAAJAmVF7UAIECMwXEADmm7tjbgEBQADIvcF1Ty8A1J19ticXALJNzHkJECCQSEAASDQsRw0hIAAIACEW0SGaBQSAZjIfWCQgACyCd1sCBAhUEBAAKkzZM44UEAAEgJH75FrzBASAedbudE5AADjn59MECBAg8IKAAGA9CLQJCAACQNvGeHcUAQEgyiSc456AAHBPyJ8TIECAQLeAANBN54NFBQQAAaDo6qd/bAEg/QjLPIAAUGbUHpQAAQLzBQSA+ebumFtAABAAcm9w3dMLAHVnn+3JBYBsE3NeAgQIJBIQABINy1FDCAgAAkCIRXSIZgEBoJnMBxYJCACL4N2WAAECFQQEgApT9owjBQQAAWDkPrnWPAEBYJ61O50TEADO+fk0AQIECLwgIABYDwJtAgKAANC2Md4dRUAAiDIJ57gnIADcE/LnBAgQINAtIAB00/lgUQEBQAAouvrpH1sASD/CMg8gAJQZtQclQIDAfAEBYL65O+YWEAAEgNwbXPf0AkDd2Wd7cgEg28SclwABAokEBIBEw3LUEAICgAAQYhEdollAAGgm84FFAgLAIni3JUCAQAUBAaDClD3jSAEBQAAYuU+uNU9AAJhn7U7nBASAc34+TYAAAQIvCAgA1oNAm4AAIAC0bYx3RxEQAKJMwjnuCQgA94T8OQECBAh0CwgA3XQ+WFRAABAAiq5++scWANKPsMwDCABlRu1BCRAgMF9AAJhv7o65BQQAASD3Btc9vQBQd/bZnlwAyDYx5yVAgEAiAQEg0bAcNYSAACAAhFhEh2gWEACayXxgkYAAsAjebQkQIFBBQACoMGXPOFJAABAARu6Ta80TEADmWbvTOQEB4JyfTxMgQIDACwICgPUg0CYgAAgAbRvj3VEEBIAok3COewICwD0hf06AAAEC3QICQDedDxYVEAAEgKKrn/6xBYD0IyzzAAJAmVF7UAIECMwXEADmm7tjbgEBQADIvcF1Ty8A1J19ticXALJNzHkJECCQSEAASDQsRw0hIAAIACEW0SGaBQSAZjIfWCQgACyCd1sCBAhUEBAAKkzZM44UEAAEgJH75FrzBASAedbudE5AADjn59MECBAg8IKAAGA9CLQJCAACQNvGeHcUAQEgyiSc456AAHBPyJ8TIECAQLeAANBN54NFBQQAAaDo6qd/bAEg/QjLPIAAUGbUHpQAAQLzBQSA+ebumFtAABAAcm9w3dMLAHVnn+3JBYBsE3NeAgQIJBIQABINy1FDCAgAAkCIRXSIZgEBoJnMBxYJCACL4N2WAAECFQQEgApT9owjBQQAAWDkPrnWPAEBYJ61O50TEADO+fk0AQIECLwgIABYDwJtAgKAANC2Md4dRUAAiDIJ57gnIADcE/LnBAgQINAtIAB00/lgUQEBQAAouvrpH1sASD/CMg8gAJQZtQclQIDAfAEBYL65O+YWEAAEgNwbXPf0AkDd2Wd7cgEg28SclwABAokEBIBEw3LUEAICgAAQYhEdollAAGgm84FFAgLAIni3JUCAQAUBAaDClD3jSAEBQAAYuU+uNU9AAJhn7U7nBASAc34+TYAAAQIvCAgA1oNAm4AAIAC0bYx3RxEQAKJMwjnuCQgA94T8OQECBAh0CwgA3XQ+WFRAABAAiq5++sf+6PEE76Z/Cg9QQeCHj4f8mxUe1DMSIECAwHwBAWC+uTvmFhAABIDcG+z0BAgQIECAAAECZQUEgLKj9+CdAgKAANC5Oj5GgAABAgQIECBAYK2AALDW393zCQgAAkC+rXViAgQIECBAgAABAoeAAGANCLQJCAACQNvGeDcBAgQIECBAgACBIAICQJBBOEYaAQFAAEizrA5KgAABAgQIECBA4FZAALAPBNoEBAABoG1jvJsAAQIECBAgQIBAEAEBIMggHCONgAAgAKRZVgclQIAAAQIECBAg4BcAdoBAv4AAIAD0b49PEiBAgAABAgQIEFgo4BcAC/HdOqWAACAApFxchyZAgAABAgQIECAgANgBAm0CAoAA0LYx3k2AAAECBAgQIEAgiIAAEGQQjpFGQAAQANIsq4MSIECAAAECBAgQuBUQAOwDgTYBAUAAaNsY7yZAgAABAgQIECAQREAACDIIx0gjIAAIAGmW1UEJECBAgAABAgQI+AWAHSDQLyAACAD92+OTBAgQIECAAAECBBYK+AXAQny3TikgAAgAKRfXoQkQIECAAAECBAgIAHaAQJuAACAAtG2MdxMgQIAAAQIECBAIIiAABBmEY6QREAAEgDTL6qAECBAgQIAAAQIEbgUEAPtAoE1AABAA2jbGuwkQIECAAAECBAgEERAAggzCMdIICAACQJpldVACBAgQIECAAAECfgFgBwj0CwgAAkD/9vgkAQIECBAgQIAAgYUCfgGwEN+tUwoIAAJAysV1aAIECBAgQIAAAQICgB0g0CYgAAgAbRvj3QQIECBAgAABAgSCCAgAQQbhGGkEBAABIM2yOigBAgQIECBAgACBWwEBwD4QaBMQAASAto3xbgIECBAgQIAAAQJBBASAIINwjDQCAoAAkGZZHZQAAQIECBAgQICAXwDYAQL9AgKAANC/PT5JgAABAgQIECBAYKGAXwAsxHfrlAICgACQcnEdmgABAgQIECBAgIAAYAcItAkIAAJA28Z4NwECBAgQIECAAIEgAgJAkEE4RhoBAUAASLOsDkqAAAECBAgQIEDgVkAAsA8E2gQEAAGgbWO8mwABAgQIECBAgEAQAQEgyCAcI42AACAApFlWByVAgAABAgQIECDgFwB2gEC/gAAgAPRvj08SIECAAAECBAgQWCjgFwAL8d06pYAAIACkXFyHJkCAAAECBAgQICAA2AECbQICgADQtjHeTYAAAQIECBAgQCCIgAAQZBCOkUZAABAA0iyrgxIgQIAAAQIECBC4FRAA7AOBNgEBQABo2xjvJkCAAAECBAgQIBBEQAAIMgjHSCMgAAgAaZbVQQkQIECAAAECBAj4BYAdINAvIAAIAP3b45MECBAgQIAAAQIEFgr4BcBCfLdOKSAACAApF9ehCRAgQIAAAQIECAgAdoBAm4AAIAC0bYx3EyBAgAABAgQIEAgiIAAEGYRjpBEQAASANMvqoAQIECBAgAABAgRuBQQA+0CgTUAAEADaNsa7CRAgQIAAAQIECAQREACCDMIx0ggIAAJAmmV1UAIECBAgQIAAAQJ+AWAHCPQLCAACQP/2+CQBAgQIECBAgACBhQJ+AbAQ361TCggAAkDKxXVoAgQIECBAgAABAgKAHSDQJiAACABtG+PdBAgQIECAAAECBIIICABBBuEYaQQEAAEgzbI6KAECBAgQIECAAIFbAQHAPhBoExAABIC2jfFuAgQIECBAgAABAkEEBIAgg3CMNAICgACQZlkdlAABAgQIECBAgIBfANgBAv0CAoAA0L89PkmAAAECBAgQIEBgoYBfACzEd+uUAgKAAJBycR2aAAECBAgQIECAgABgBwi0CQgAAkDbxng3AQIECBAgQIAAgSACAkCQQThGGgEBQABIs6wOSoAAAQIECBAgQOBWQACwDwTaBAQAAaBtY7ybAAECBAgQIECAQBABASDIIBwjjYAAIACkWVYHJUCAAAECBAgQIOAXAHaAQL+AACAA9G+PTxIgQIAAAQIECBBYKOAXAAvx3TqlgAAgAKRcXIcmQIAAAQIECBAgIADYAQJtAgKAANC2Md5NgAABAgQIECBAIIiAABBkEI6RRkAAEADSLKuDEiBAgAABAgQIELgVEADsA4E2AQFAAGjbGO8mQIAAAQIECBAgEERAAAgyCMdIIyAACABpltVBCRAgQIAAAQIECPgFgB0g0C8gAAgA/dvjkwQIECBAgAABAgQWCvgFwEJ8t04pIAAIACkX16EJECBAgAABAgQICAB2gECbgAAgALRtjHcTIECAAAECBAgQCCIgAAQZhGOkERAABIA0y+qgBAgQIECAAAECBG4FBAD7QKBNQAAQANo2xrsJECBAgAABAgSNtCCjAAAR2UlEQVQIBBEQAIIMwjHSCAgAAkCaZXVQAgQIECBAgAABAn4BYAcI9AsIAAJA//b4JAECBAgQIECAAIGFAn4BsBDfrVMKfMNx6m9JefLrDv2vj0v/4nWXd2UCBAgQIECAAAECBEYICAAjFF2DAAECBAgQIECAAAECBAgEFxAAgg/I8QgQIECAAAECBAgQIECAwAgBAWCEomsQIECAAAECBAgQIECAAIHgAgJA8AE5HgECBAgQIECAAAECBAgQGCEgAIxQdA0CBAgQIECAAAECBAgQIBBcQAAIPiDHI0CAAAECBAgQIECAAAECIwQEgBGKrkGAAAECBAgQIECAAAECBIILCADBB+R4BAgQIECAAAECBAgQIEBghIAAMELRNQgQIECAAAECBAgQIECAQHABASD4gByPAAECBAgQIECAAAECBAiMEBAARii6BgECBAgQIECAAAECBAgQCC4gAAQfkOMRIECAAAECBAgQIECAAIERAgLACEXXIECAAAECBAgQIECAAAECwQUEgOADcjwCBAgQIECAAAECBAgQIDBCQAAYoegaBAgQIECAAAECBAgQIEAguIAAEHxAjkeAAAECBAgQIECAAAECBEYICAAjFF2DAAECBAgQIECAAAECBAgEFxAAgg/I8QgQIECAAAECBAgQIECAwAgBAWCEomsQIECAAAECBAgQIECAAIHgAgJA8AE5HgECBAgQIECAAAECBAgQGCEgAIxQdA0CBAgQIECAAAECBAgQIBBcQAAIPiDHI0CAAAECBAgQIECAAAECIwQEgBGKrkGAAAECBAgQIECAAAECBIILCADBB+R4BAgQIECAAAECBAgQIEBghIAAMELRNQgQIECAAAECBAgQIECAQHABASD4gByPAAECBAgQIECAAAECBAiMEBAARii6BgECBAgQIECAAAECBAgQCC4gAAQfkOMRIECAAAECBAgQIECAAIERAgLACEXXIECAAAECBAgQIECAAAECwQUEgOADcjwCBAgQIECAAAECBAgQIDBCQAAYoegaBAgQIECAAAECBAgQIEAguIAAEHxAjkeAAAECBAgQIECAAAECBEYICAAjFF2DAAECBAgQIECAAAECBAgEFxAAgg/I8QgQIECAAAECBAgQIECAwAgBAWCEomsQIECAAAECBAgQIECAAIHgAgJA8AE5HgECBAgQIECAAAECBAgQGCEgAIxQdA0CBAgQIECAAAECBAgQIBBcQAAIPiDHI0CAAAECBAgQIECAAAECIwQEgBGKrkGAAAECBAgQIECAAAECBIILCADBB+R4BAgQIECAAAECBAgQIEBghIAAMELRNQgQIECAAAECBAgQIECAQHABASD4gByPAAECBAgQIECAAAECBAiMEBAARii6BgECBAgQIECAAAECBAgQCC4gAAQfkOMRIECAAAECBAgQIECAAIERAgLACEXXIECAAAECBAgQIECAAAECwQUEgOADcjwCBAgQIECAAAECBAgQIDBCQAAYoegaBAgQIECAAAECBAgQIEAguIAAEHxAjkeAAAECBAgQIECAAAECBEYICAAjFF2DAAECBAgQIECAAAECBAgEFxAAgg/I8QgQIECAAAECBAgQIECAwAgBAWCEomsQIECAAAECBAgQIECAAIHgAgJA8AE5HgECBAgQIECAAAECBAgQGCEgAIxQdA0CBAgQIECAAAECBAgQIBBcQAAIPiDHI0CAAAECBAgQIECAAAECIwQEgBGKrkGAAAECBAgQIECAAAECBIILCADBB+R4BAgQIECAAAECBAgQIEBghIAAMELRNQgQIECAAAECBAgQIECAQHABASD4gByPAAECBAgQIECAAAECBAiMEBAARii6BgECBAgQIECAAAECBAgQCC4gAAQfkOMRIECAAAECBAgQIECAAIERAgLACEXXIECAAAECBAgQIECAAAECwQUEgOADcjwCBAgQIECAAAECBAgQIDBCQAAYoegaBAgQIECAAAECBAgQIEAguIAAEHxAjkeAAAECBAgQIECAAAECv9SOHdMAAAAgDPPvGhM7OGqAkPJBoBBwABSKMggQIECAAAECBAgQIECAwLmAA+B8IPUIECBAgAABAgQIECBAgEAh4AAoFGUQIECAAAECBAgQIECAAIFzAQfA+UDqESBAgAABAgQIECBAgACBQsABUCjKIECAAAECBAgQIECAAAEC5wIOgPOB1CNAgAABAgQIECBAgAABAoWAA6BQlEGAAAECBAgQIECAAAECBM4FHADnA6lHgAABAgQIECBAgAABAgQKAQdAoSiDAAECBAgQIECAAAECBAicCzgAzgdSjwABAgQIECBAgAABAgQIFAIOgEJRBgECBAgQIECAAAECBAgQOBdwAJwPpB4BAgQIECBAgAABAgQIECgEHACFogwCBAgQIECAAAECBAgQIHAu4AA4H0g9AgQIECBAgAABAgQIECBQCDgACkUZBAgQIECAAAECBAgQIEDgXMABcD6QegQIECBAgAABAgQIECBAoBBwABSKMggQIECAAAECBAgQIECAwLmAA+B8IPUIECBAgAABAgQIECBAgEAh4AAoFGUQIECAAAECBAgQIECAAIFzAQfA+UDqESBAgAABAgQIECBAgACBQsABUCjKIECAAAECBAgQIECAAAEC5wIOgPOB1CNAgAABAgQIECBAgAABAoWAA6BQlEGAAAECBAgQIECAAAECBM4FHADnA6lHgAABAgQIECBAgAABAgQKAQdAoSiDAAECBAgQIECAAAECBAicCzgAzgdSjwABAgQIECBAgAABAgQIFAIOgEJRBgECBAgQIECAAAECBAgQOBdwAJwPpB4BAgQIECBAgAABAgQIECgEHACFogwCBAgQIECAAAECBAgQIHAu4AA4H0g9AgQIECBAgAABAgQIECBQCDgACkUZBAgQIECAAAECBAgQIEDgXMABcD6QegQIECBAgAABAgQIECBAoBBwABSKMggQIECAAAECBAgQIECAwLmAA+B8IPUIECBAgAABAgQIECBAgEAh4AAoFGUQIECAAAECBAgQIECAAIFzAQfA+UDqESBAgAABAgQIECBAgACBQsABUCjKIECAAAECBAgQIECAAAEC5wIOgPOB1CNAgAABAgQIECBAgAABAoWAA6BQlEGAAAECBAgQIECAAAECBM4FHADnA6lHgAABAgQIECBAgAABAgQKAQdAoSiDAAECBAgQIECAAAECBAicCzgAzgdSjwABAgQIECBAgAABAgQIFAIOgEJRBgECBAgQIECAAAECBAgQOBdwAJwPpB4BAgQIECBAgAABAgQIECgEHACFogwCBAgQIECAAAECBAgQIHAu4AA4H0g9AgQIECBAgAABAgQIECBQCDgACkUZBAgQIECAAAECBAgQIEDgXMABcD6QegQIECBAgAABAgQIECBAoBBwABSKMggQIECAAAECBAgQIECAwLmAA+B8IPUIECBAgAABAgQIECBAgEAh4AAoFGUQIECAAAECBAgQIECAAIFzAQfA+UDqESBAgAABAgQIECBAgACBQsABUCjKIECAAAECBAgQIECAAAEC5wIOgPOB1CNAgAABAgQIECBAgAABAoWAA6BQlEGAAAECBAgQIECAAAECBM4FHADnA6lHgAABAgQIECBAgAABAgQKAQdAoSiDAAECBAgQIECAAAECBAicCzgAzgdSjwABAgQIECBAgAABAgQIFAIOgEJRBgECBAgQIECAAAECBAgQOBdwAJwPpB4BAgQIECBAgAABAgQIECgEHACFogwCBAgQIECAAAECBAgQIHAu4AA4H0g9AgQIECBAgAABAgQIECBQCDgACkUZBAgQIECAAAECBAgQIEDgXMABcD6QegQIECBAgAABAgQIECBAoBBwABSKMggQIECAAAECBAgQIECAwLmAA+B8IPUIECBAgAABAgQIECBAgEAh4AAoFGUQIECAAAECBAgQIECAAIFzAQfA+UDqESBAgAABAgQIECBAgACBQsABUCjKIECAAAECBAgQIECAAAEC5wIOgPOB1CNAgAABAgQIECBAgAABAoWAA6BQlEGAAAECBAgQIECAAAECBM4FHADnA6lHgAABAgQIECBAgAABAgQKAQdAoSiDAAECBAgQIECAAAECBAicCzgAzgdSjwABAgQIECBAgAABAgQIFAIOgEJRBgECBAgQIECAAAECBAgQOBdwAJwPpB4BAgQIECBAgAABAgQIECgEHACFogwCBAgQIECAAAECBAgQIHAu4AA4H0g9AgQIECBAgAABAgQIECBQCDgACkUZBAgQIECAAAECBAgQIEDgXMABcD6QegQIECBAgAABAgQIECBAoBBwABSKMggQIECAAAECBAgQIECAwLmAA+B8IPUIECBAgAABAgQIECBAgEAh4AAoFGUQIECAAAECBAgQIECAAIFzAQfA+UDqESBAgAABAgQIECBAgACBQsABUCjKIECAAAECBAgQIECAAAEC5wIOgPOB1CNAgAABAgQIECBAgAABAoWAA6BQlEGAAAECBAgQIECAAAECBM4FHADnA6lHgAABAgQIECBAgAABAgQKAQdAoSiDAAECBAgQIECAAAECBAicCzgAzgdSjwABAgQIECBAgAABAgQIFAIOgEJRBgECBAgQIECAAAECBAgQOBdwAJwPpB4BAgQIECBAgAABAgQIECgEHACFogwCBAgQIECAAAECBAgQIHAu4AA4H0g9AgQIECBAgAABAgQIECBQCDgACkUZBAgQIECAAAECBAgQIEDgXMABcD6QegQIECBAgAABAgQIECBAoBBwABSKMggQIECAAAECBAgQIECAwLmAA+B8IPUIECBAgAABAgQIECBAgEAh4AAoFGUQIECAAAECBAgQIECAAIFzAQfA+UDqESBAgAABAgQIECBAgACBQsABUCjKIECAAAECBAgQIECAAAEC5wIOgPOB1CNAgAABAgQIECBAgAABAoWAA6BQlEGAAAECBAgQIECAAAECBM4FHADnA6lHgAABAgQIECBAgAABAgQKAQdAoSiDAAECBAgQIECAAAECBAicCzgAzgdSjwABAgQIECBAgAABAgQIFAIOgEJRBgECBAgQIECAAAECBAgQOBdwAJwPpB4BAgQIECBAgAABAgQIECgEHACFogwCBAgQIECAAAECBAgQIHAu4AA4H0g9AgQIECBAgAABAgQIECBQCDgACkUZBAgQIECAAAECBAgQIEDgXMABcD6QegQIECBAgAABAgQIECBAoBBwABSKMggQIECAAAECBAgQIECAwLmAA+B8IPUIECBAgAABAgQIECBAgEAh4AAoFGUQIECAAAECBAgQIECAAIFzAQfA+UDqESBAgAABAgQIECBAgACBQsABUCjKIECAAAECBAgQIECAAAEC5wIOgPOB1CNAgAABAgQIECBAgAABAoWAA6BQlEGAAAECBAgQIECAAAECBM4FHADnA6lHgAABAgQIECBAgAABAgQKAQdAoSiDAAECBAgQIECAAAECBAicCzgAzgdSjwABAgQIECBAgAABAgQIFAIOgEJRBgECBAgQIECAAAECBAgQOBdwAJwPpB4BAgQIECBAgAABAgQIECgEHACFogwCBAgQIECAAAECBAgQIHAu4AA4H0g9AgQIECBAgAABAgQIECBQCDgACkUZBAgQIECAAAECBAgQIEDgXMABcD6QegQIECBAgAABAgQIECBAoBBwABSKMggQIECAAAECBAgQIECAwLmAA+B8IPUIECBAgAABAgQIECBAgEAh4AAoFGUQIECAAAECBAgQIECAAIFzAQfA+UDqESBAgAABAgQIECBAgACBQsABUCjKIECAAAECBAgQIECAAAEC5wIOgPOB1CNAgAABAgQIECBAgAABAoWAA6BQlEGAAAECBAgQIECAAAECBM4FHADnA6lHgAABAgQIECBAgAABAgQKAQdAoSiDAAECBAgQIECAAAECBAicCzgAzgdSjwABAgQIECBAgAABAgQIFAIOgEJRBgECBAgQIECAAAECBAgQOBdwAJwPpB4BAgQIECBAgAABAgQIECgEBpIwvHkkGV4lAAAAAElFTkSuQmCC" />
                                                                        </defs>
                                                                    </svg>
                                                                </div>
                                                                <div class="white_sort_by">Sort by</div>
                                                            </div>
                                                            <select class="form-select" name="sortid" id="sortid">
                                                                <option value="">Sort</option>
                                                                @if(!empty($filterSort))
                                                                <?php $i=1; ?> 
                                                                @foreach($filterSort as $filter)
                                                                <option value="{{$filter['id']}}">{{$filter['name']}}</option>
                                                                <?php $i=$i+1; ?>
                                                                @endforeach
                                                                @endif
                                                            </select>
                                                        </div>
                                                    </div>


                                                    <!-- <div class="row" style="align-items: center;">
                                                        <div class="col-lg-2" style="font-size: 13px;text-transform: uppercase;font-weight: bold;">Filters:</div>
                                                        <div class="col-lg-10 filter_select">
                                                            <select name="pricesortid" id="pricesortid">
                                                                <option value="">Price</option>
                                                                @if(!empty($filterPrice))
                                                                <?php $i=1; ?>
                                                                @foreach($filterPrice as $filter)
                                                                <option value="{{$filter['id']}}">{{$filter['name']}}</option>
                                                                <?php $i=$i+1; ?>
                                                                @endforeach
                                                                @endif
                                                            </select>
                                                            <select name="discountsortid" id="discountsortid">
                                                                <option value="">Discount</option>
                                                                @if(!empty($filterDiscount))
                                                                <?php $i=1; ?>
                                                                @foreach($filterDiscount as $filter)
                                                                    <option value="{{$filter['id']}}">{{$filter['name']}}</option>
                                                                <?php $i=$i+1; ?>
                                                                @endforeach
                                                                @endif                    
                                                            </select>
                                                            @php
                                                            $occasion_id = explode('-',@$data_arr['occasion_id']);
                                                            @endphp
                                                            <select name="occasionid" id="occasionid">
                                                                <option value="">Occasion</option>
                                                                @if(!empty($filterOcassion))
                                                                <?php $i=1; 
                                                                ?>
                                                                @foreach($filterOcassion as $filter)
                                                                    <option value="{{$filter['id']}}" @if(!empty($occasion_id[1]) && $filter['id'] == trim($occasion_id[1])) selected @endif>{{$filter['name']}}</option>
                                                                <?php $i=$i+1; ?>
                                                                @endforeach
                                                                @endif                    
                                                            </select>
                                                        </div>
                                                    </div> -->
                                                </div>
                                                <!-- <div class="col-5">
                                                    <div class="row" style="align-items: center;">
                                                        <div class="col-lg-12">
                                                            <div class="sort_box">
                                                                <img src="{{ENV('APP_URL')}}assets/images/sort_icon.png" class="img-fluid" style="max-height: 11px;">
                                                                <span>SORT BY:</span>
                                                                <select class="form-select" name="sortid" id="sortid">
                                                                    <option value="">Sort</option>
                                                                    @if(!empty($filterSort))
                                                                    <?php $i=1; ?> 
                                                                    @foreach($filterSort as $filter)
                                                                    <option value="{{$filter['id']}}">{{$filter['name']}}</option>
                                                                    <?php $i=$i+1; ?>
                                                                    @endforeach
                                                                    @endif
                                                                </select>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div> -->
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </form>
                        <div class="row my_new_filterbox  pt-4">
                            <div class="col-lg-12">
                            <h2 class="heading text-center mb-3">
                                @if(!empty(Request::get('search_text'))) {{ucfirst(str_replace('-', ' ', Request::get('search_text')))}} @endif
                                @if(!empty(Request::get('occasion_name'))) {{ucfirst(Request::get('occasion_name'))}} @endif
                            </h2>
                            </div>
                        </div>
                        @if(!empty($didYouMean) && $didYouMean !== str_replace('-', ' ', Request::get('search_text', '')))
                        <!-- <div class="alert alert-info mb-3" role="alert">
                            Did you mean <strong>{{ ucfirst($didYouMean) }}</strong>? Showing results for your correction.
                        </div> -->
                        <div class="row" role="alert">
                            <div class="col-lg-12 mb-5" style="display: flex;justify-content: center;">
                                <div style="padding: 10px 50px;border-radius: 100px; color:#8b4a26">Did you mean <strong>{{ ucfirst($didYouMean) }}</strong>? Showing results for your correction.</div>
                            </div>
                        </div>
                        @endif
                        <div id="productData">
                            @include('includes.filtered-product-list', ['categoryProducts' => $categoryProducts, 'didYouMean' => $didYouMean ?? null])
                        </div>
                    </div>
                    <!-- MIDDLE-CONTENT-END -->
            </div>
        </section>
</div>
</main>
@include('layout.footer')
<script src="https://code.jquery.com/jquery-3.5.1.min.js" integrity="sha256-9/aliU8dGd2tb6OSsuzixeV4y/faTqgFtohetphbbj0=" crossorigin="anonymous"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.form/4.3.0/jquery.form.min.js" integrity="sha384-qlmct0AOBiA2VPZkMY3+2WqkHtIQ9lSdAsAn5RUJD/3vA5MKDgSGcdmIv4ycVxyn" crossorigin="anonymous"></script>  
<script type="text/javascript">
    $(document).ready(function(){
        $('.cattitle').on('click',function(){
            var ctid = $(this).attr('id');
            $(this).attr('checked',true);
            console.log('on click',$(this));
            var cat_id = $(this).data('category-id');
            $('#cat_id').val(cat_id);
            $('#cat_type').val('parent');
            $('.sub-cat-main').removeClass('d-none');
            $('.subcat_list').addClass('d-none');
            $('#subcat_list_'+cat_id).removeClass('d-none');
            var form = $('.filterForm');
            var target = "#productData";
            form.ajaxSubmit({
                  target: target,
                  data: { pricesortid: $('#pricesortid:selected').val(),discountsortid: $('#discountsortid:selected').val(),sortid: $('#sortid:selected').val(),'occasionid': $('#occasionid:selected').val()}
            });
        });
        $('.subcat').on('change',function(){
            var cat_id = $(this).data('category-id');
            $('#cat_id').val($(this).val());
            $('#cat_type').val('sub');
            var form = $('.filterForm');
            var target = "#productData";
            form.ajaxSubmit({
                  target: target,
                  data: { pricesortid: $('#pricesortid:selected').val(),discountsortid: $('#discountsortid:selected').val(),sortid: $('#sortid:selected').val(),'occasionid': $('#occasionid:selected').val()}
            });
        });
        $('#pricesortid,#discountsortid,#sortid,#occasionid').on('change',function(){
            var form = $('.filterForm');
            var target = "#productData";
            form.ajaxSubmit({
                  target: target,
                  data: { pricesortid: $('#pricesortid:selected').val(),discountsortid: $('#discountsortid:selected').val(),sortid: $('#sortid:selected').val(),'occasionid': $('#occasionid:selected').val()}
            });
        });
    });
</script>
