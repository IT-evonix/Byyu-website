@include('layout.header')

							<?php
                           if(isset($pagination) && is_array($pagination))
                           {
                                //echo $pagination['current_page']; // 1
                                ?>
                                    <input type="hidden" name="cpage" id="currentPage11" value="<?php echo $pagination['current_page']?>">
                                     <input type="hidden" name="tpage" id="totalPages11" value="<?php echo $pagination['total_pages']?>">
                                <?php
                           }
                           
                        ?>

						
<main class="new_product_listing_page_main">
    <!-- Categories section start -->
    <section class="page_product_listing_section">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-12">
                    <div class="page_product_listing_mainbox">
                        <div class="owl-page_product_list">

                            @if(!empty($categories))
                            @foreach($categories as $key => $category)
                            @php
                            $category_slug = \Str::slug($category['title'],'-').'-'.$category['cat_id'];
							
                            @endphp
							
							
                            <div class="item">
                                <a href="{{ url('product-list/'.$category_slug) }}">
                                    <div class="page_product_listing_list">
                                        <div class="page_product_listing_icon">
                                            <img src="{{ ENV('ADMIN_APP_URL') }}{{ $category['image'] }}"
                                                alt="Category icon" class="img-fluid">
                                        </div>
                                        <h3 class="page_product_listing_heading">{{ $category['title'] }}</h3>
                                    </div>
                                </a>
                            </div>
                            @endforeach
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Categories section ends  -->
    <!-- Sub categories section start  -->
    <section class="aa_sub_categories_section">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="aa_sub_categories_mainbox">
                        <?php $parts = explode('-', request()->route('delivery_id'));
                            
                            if(isset($parts[1]) &&($parts[1]==1))
                            {
                                $nameType="";
                            }
                            else
                            {
                                $nameType="Product Types:";
                            }
                        ?>
                        <!--<div class="aa_sub_categories_heading"><?php echo $nameType?></div>-->
                        <div class="swiper aa_sub_categories_listing_mainbox">
							<div class="swiper-wrapper">
							    
							
                             @foreach($subCategories as $sub)
							<div class="form-check swiper-slide">

								<input 
									class="form-check-input subcat_filter" 
									type="checkbox" 
									onClick="getSubCatData()" 
									name="flexRadioDefault" 
									value="{{ $sub['cat_id'] }}" 
									id="flexRadioDefault1{{ $sub['cat_id'] }}"
									{{ isset($subcatId) && $subcatId == $sub['cat_id'] ? 'checked' : '' }}
								>

								<label class="form-check-label" for="flexRadioDefault1{{  $sub['cat_id'] }}">
									<div class="checkbox_circle">
                                        <svg width="10" height="10" x="0" y="0" viewBox="0 0 254000 254000">
                                            <g transform="matrix(1.4999999999999996,0,0,1.4999999999999996,-63500.02734375,-63499.99999999994)"><g fill="#48b02c"><path d="m96229 162644 89510-89509c2637-2638 6967-2611 9578 0l8642 8642c2611 2611 2611 6968 0 9578l-89509 89510c-2611 2611-6941 2638-9579 0l-8642-8642c-2638-2638-2638-6941 0-9579z" fill="#8b4a26" opacity="1" data-original="#48b02c" class=""></path><path d="m68270 108089 54525 54525c2637 2638 2606 6973 0 9579l-8642 8642c-2606 2605-6973 2605-9579 0l-54525-54525c-2606-2606-2637-6941 0-9579l8642-8642c2638-2637 6941-2637 9579 0z" fill="#8b4a26" opacity="1" data-original="#48b02c"></path></g></g>
                                        </svg>
                                    </div>
									<div class="checkbox_name">{{ $sub['title'] }}</div>
								</label>

							</div>
						@endforeach
						</div>

                            <!-- <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="flexRadioDefault" id="flexRadioDefault2">
                                <label class="form-check-label" for="flexRadioDefault2">
                                    <div class="checkbox_circle"></div>
                                    <div class="checkbox_name">Rose</div>
                                </label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="flexRadioDefault" id="flexRadioDefault3">
                                <label class="form-check-label" for="flexRadioDefault3">
                                    <div class="checkbox_circle"></div>
                                    <div class="checkbox_name">Orchids</div>
                                </label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="flexRadioDefault" id="flexRadioDefault4">
                                <label class="form-check-label" for="flexRadioDefault4">
                                    <div class="checkbox_circle"></div>
                                    <div class="checkbox_name">Mixed Flowers</div>
                                </label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="flexRadioDefault" id="flexRadioDefault5">
                                <label class="form-check-label" for="flexRadioDefault5">
                                    <div class="checkbox_circle"></div>
                                    <div class="checkbox_name">Exotic Flowers</div>
                                </label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="flexRadioDefault" id="flexRadioDefault6">
                                <label class="form-check-label" for="flexRadioDefault6">
                                    <div class="checkbox_circle"></div>
                                    <div class="checkbox_name">Carnations</div>
                                </label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="flexRadioDefault" id="flexRadioDefault7">
                                <label class="form-check-label" for="flexRadioDefault7">
                                    <div class="checkbox_circle"></div>
                                    <div class="checkbox_name">Forever Roses</div>
                                </label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="flexRadioDefault" id="flexRadioDefault8">
                                <label class="form-check-label" for="flexRadioDefault8">
                                    <div class="checkbox_circle"></div>
                                    <div class="checkbox_name">Tulip</div>
                                </label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="flexRadioDefault" id="flexRadioDefault9">
                                <label class="form-check-label" for="flexRadioDefault9">
                                    <div class="checkbox_circle"></div>
                                    <div class="checkbox_name">Flowers & Chocolates</div>
                                </label>
                            </div> -->
                        </div>
                        <div class="swiper_filter_btn_box">
                                <div class="swiper-button-next">
                                    <svg width="20" height="20" x="0" y="0" viewBox="0 0 240.823 240.823">
                                        <g transform="matrix(1.0000000000000007,0,0,1.0000000000000007,-4.263256414560601e-14,-8.526512829121202e-14)">
                                            <path d="M183.189 111.816 74.892 3.555c-4.752-4.74-12.451-4.74-17.215 0-4.752 4.74-4.752 12.439 0 17.179l99.707 99.671-99.695 99.671c-4.752 4.74-4.752 12.439 0 17.191 4.752 4.74 12.463 4.74 17.215 0l108.297-108.261c4.68-4.691 4.68-12.511-.012-17.19z" fill="#8b4a26" opacity="1" data-original="#000000"></path>
                                        </g>
                                    </svg>
                                </div>
                                <div class="swiper-button-prev">
                                    <svg width="20" height="20" x="0" y="0" viewBox="0 0 240.823 240.823">
                                        <g transform="matrix(-1.0000000000000007,-1.224646799147354e-16,1.224646799147354e-16,-1.0000000000000007,240.82249450683605,240.82199144363415)">
                                            <path d="M183.189 111.816 74.892 3.555c-4.752-4.74-12.451-4.74-17.215 0-4.752 4.74-4.752 12.439 0 17.179l99.707 99.671-99.695 99.671c-4.752 4.74-4.752 12.439 0 17.191 4.752 4.74 12.463 4.74 17.215 0l108.297-108.261c4.68-4.691 4.68-12.511-.012-17.19z" fill="#8b4a26" opacity="1" data-original="#000000"></path>
                                        </g>
                                    </svg>
                                </div>
                            </div>
                    </div>
                </div>
            </div>
        </div>
    </section> 
    <!-- Sub categories section ends  -->
    <!-- Filter section start -->
    <!-- <section class="page_product_list_filte_section">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <form class="filterForm" method="get" action="{{ URL::current() }}">
                        <div class="page_product_filter_mainbox">
                            <div class="page_product_filter_leftbox">
                                <div class="page_product_filter_heading">Filters:</div>
                                <div class="page_product_filter_selects">
                                    <div class="form_group">
                                        <select class="form-select" name="pricesortid" id="pricesortid">
                                            <option value="">Price</option>
                                            @if(!empty($filterPrice))
                                            <?php $i=1; ?>
                                            @foreach($filterPrice as $filter)
                                            <option value="{{$filter['id']}}">{{$filter['name']}}</option>
                                            <?php $i=$i+1; ?>
                                            @endforeach
                                            @endif
                                        </select>
                                    </div>
                                    <div class="form_group">
                                        <select class="form-select" name="discountsortid" id="discountsortid">
                                            <option value="">Discount</option>
                                            @if(!empty($filterDiscount))
                                            <?php $i=1; ?>
                                            @foreach($filterDiscount as $filter)
                                            <option value="{{$filter['id']}}">{{$filter['name']}}</option>
                                            <?php $i=$i+1; ?>
                                            @endforeach
                                            @endif
                                        </select>
                                    </div>
                                    <div class="form_group">
                                        <select class="form-select" name="occasionid" id="occasionid">
                                            <option value="">Occasion</option>
                                            @if(!empty($filterOccasion))
                                            <?php $i=1; ?>
                                            @foreach($filterOccasion as $event)
                                            <option value="{{$event['id']}}">{{$event['name']}}</option>
                                            <?php $i=$i+1; ?>
                                            @endforeach
                                            @endif
                                        </select>
                                    </div>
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
                                                    xlink:href="data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAABAAAAAQACAYAAAB/HSuDAAAgAElEQVR4Xuzd3et123XQ8VMvcmoVFKOtWL1QUCnaC0mLKKXNTaLJaauXIvUFKi30quJfIN4VvBEU1BtrL1TSnPiCItEWtBWhTQStoKCi3voSC0kVtIldv/Q86T7PeX6/vedcc805xhyfwKYvz95rzfUZ4zy4v9mxX/eWfxEgQIAAAQIECBAgQIAAAQLbC3zd9k/oAQkQIECAAAECBAgQIECAAIG3BABLQIAAAQIECBAgQIAAAQIECggIAAWG7BEJECBAgAABAgQIECBAgIAAYAcIECBAgAABAgQIECBAgEABAQGgwJA9IgECBAgQIECAAAECBAgQEADsAAECBAgQIECAAAECBAgQKCAgABQYskckQIAAAQIECBAgQIAAAQICgB0gQIAAAQIECBAgQIAAAQIFBASAAkP2iAQIECBAgAABAgQIECBAQACwAwQIECBAgAABAgQIECBAoICAAFBgyB6RAAECBAgQIECAAAECBAgIAHaAAAECBAgQIECAAAECBAgUEBAACgzZIxIgQIAAAQIECBAgQIAAAQHADhAgQIAAAQIECBAgQIAAgQICAkCBIXtEAgQIECBAgAABAgQIECAgANgBAgQIECBAgAABAgQIECBQQEAAKDBkj0iAAAECBAgQIECAAAECBAQAO0CAAAECBAgQIECAAAECBAoICAAFhuwRCRAgQIAAAQIECBAgQICAAGAHCBAgQIAAAQIECBAgQIBAAQEBoMCQPSIBAgQIECBAgAABAgQIEBAA7AABAgQIECBAgAABAgQIECggIAAUGLJHJECAAAECBAgQIECAAAECAoAdIECAAAECBAgQIECAAAECBQQEgAJD9ogECBAgQIAAAQIECBAgQEAAsAMECBAgQIAAAQIECBAgQKCAgABQYMgekQABAgQIECBAgAABAgQICAB2gAABAgQIECBAgAABAgQIFBAQAAoM2SMSIECAAAECBAgQIECAAAEBwA4QIECAAAECBAgQIECAAIECAgJAgSF7RAIECBAgQIAAAQIECBAgIADYAQIECBAgQIAAAQIECBAgUEBAACgwZI9IgAABAgQIECBAgAABAgQEADtAgAABAgQIECBAgAABAgQKCAgABYbsEQkQIECAAAECBAgQIECAgABgBwgQIECAAAECBAgQIECAQAEBAaDAkD0iAQIECBAgQIAAAQIECBAQAOwAAQIECBAgQIAAAQIECBAoICAAFBiyRyRAgAABAgQIECBAgAABAgKAHSBAgAABAgQIECBAgAABAgUEBIACQ/aIBAgQIECAAAECBAgQIEBAALADBAgQIECAAAECBAgQIECggIAAUGDIHpEAAQIECBAgQIAAAQIECAgAdoAAAQIECBAgQIAAAQIECBQQEAAKDNkjEiBAgAABAgQIECBAgAABAcAOECBAgAABAgQIECBAgACBAgICQIEhe0QCBAgQIECAAAECBAgQICAA2AECBAgQIECAAAECBAgQIFBAQAAoMGSPSIAAAQIECBAgQIAAAQIEBAA7QIAAAQIECBAgQIAAAQIECggIAAWG7BEJECBAgAABAgQIECBAgIAAYAcIECBAgAABAgQIECBAgEABAQGgwJA9IgECBAgQIECAAAECBAgQEADsAAECBAgQIECAAAECBAgQKCAgABQYskckQIAAAQIECBAgQIAAAQICgB0gQIAAAQIECBAgQIAAAQIFBASAAkP2iAQIECBAgAABAgQIECBAQACwAwQIECBAgAABAgQIECBAoICAAFBgyB6RAAECBAgQIECAAAECBAgIAHaAAAECBAgQIECAAAECBAgUEBAACgzZIxIgQIAAAQIECBAgQIAAAQHADhAgQIAAAQIECBAgQIAAgQICAkCBIXtEAgQIECBAgAABAgQIECAgANgBAgQIECBAgAABAgQIECBQQEAAKDBkj0iAAAECBAgQIECAAAECBAQAO0CAAAECBAgQIECAAAECBAoICAAFhuwRCRAgQIAAAQIECBAgQICAAGAHCBAgQIAAAQIECBAgQIBAAQEBoMCQPSIBAgQIECBAgAABAgQIEBAA7AABAgQIECBAgAABAgQIECggIAAUGLJHJECAAAECBAgQIECAAAECAoAdIECAAAECBAgQIECAAAECBQQEgAJD9ogECBAgQIAAAQIECBAgQEAAsAMECBAgQIAAAQIECBAgQKCAgABQYMgekQABAgQIECBAgAABAgQICAB2gAABAgQIECBAgAABAgQIFBAQAAoM2SMSIECAAAECBAgQIECAAAEBwA4QIECAAAECBAgQIECAAIECAgJAgSF7RAIECBAgQIAAAQIECBAgIADYAQIECBAgQIAAAQIECBAgUEBAACgwZI9IgAABAgQIECBAgAABAgQEADtAgAABAgQIECBAgAABAgQKCAgABYbsEQkQIECAAAECBAgQIECAgABgBwgQIECAAAECBAgQIECAQAEBAaDAkD0iAQIECBAgQIAAAQIECBAQAOwAAQIECBAgQIAAAQIECBAoICAAFBiyRyRAgAABAgQIECBAgAABAgKAHSBAgAABAgQIECBAgAABAgUEBIACQ/aIBAgQIECAAAECBAgQIEBAALADBAgQIECAAAECBAgQIECggIAAUGDIHpEAAQIECBAgQIAAAQIECAgAdoAAAQIECBAgQIAAAQIECBQQEAAKDNkjEiBAgAABAgQIECBAgAABAcAOECBAgAABAgQIECBAgACBAgICQIEhe0QCBAgQIECAAAECBAgQICAA2AECBAgQIECAAAECBAgQIFBAQAAoMGSPSIAAAQIECBAgQIAAAQIEBAA7QIAAAQIECBAgQIAAAQIECggIAAWG7BEJECBAgAABAgQIECBAgIAAYAcIECBAgAABAgQIECBAgEABAQGgwJA9IgECBAgQIECAAAECBAgQEADsAAECBAgQIECAAAECBAgQKCAgABQYskckQIAAAQIECBAgQIAAAQICgB0gQIAAAQIECBAgQIAAAQIFBASAAkP2iAQIECBAgAABAgQIECBAQACwAwQIECBAgAABAgQIECBAoICAAFBgyB6RAAECBAgQIECAAAECBAgIAHaAAAECBAgQIECAAAECBAgUEBAACgzZIxIgQIAAAQIECBAgQIAAAQHADhAgQIAAAQIECBAgQIAAgQICAkCBIXtEAgQIECBAgAABAgQIECAgANgBAgQIECBAgAABAgQIECBQQEAAKDBkj0iAAAECBAgQIECAAAECBAQAO0CAAAECBAgQIECAAAECBAoICAAFhuwRCRAgQIAAAQIECBAgQICAAGAHCBAgQIAAAQIECBAgQIBAAQEBoMCQPSIBAgQIECBAgAABAgQIEBAA7AABAgQIECBAgAABAgQIECggIAAUGLJHJECAAAECBAgQIECAAAECAoAdIECAAAECBAgQIECAAAECBQQEgAJD9ogECBAgQIAAAQIECBAgQEAAsAMECBAgQIAAAQIECBAgQKCAgABQYMgekQABAgQIECBAgAABAgQICAB2gAABAgQIECBAgAABAgQIFBAQAAoM2SMSIECAAAECBAgQIECAAAEBwA4QIECAAAECBAgQIECAAIECAgJAgSF7RAIECBAgQIAAAQIECBAgIADYAQIECBAgQIAAAQIECBAgUEBAACgwZI9IgAABAgQIECBAgAABAgQEADtAgAABAgQIECBAgAABAgQKCAgABYbsEQkQIECAAAECBAgQIECAgABgBwgQIECAAAECBAgQIECAQAEBAaDAkD0iAQIECBAgQIAAAQIECBAQAOwAAQIECBAgQIAAAQIECBAoICAAFBiyRyRAgAABAgQIECBAgAABAgKAHSBAgAABAgQIECBAgAABAgUEBIACQ/aIBAgQIECAAAECBAgQIEBAALADBAgQIECAAAECBAgQIECggIAAUGDIHpEAAQIECBAgQIAAAQIECAgAdoAAAQIECBAgQIAAAQIECBQQEAAKDNkjEiBAgAABAgQIECBAgAABAcAOECBAgAABAgQIECBAgACBAgICQIEhe0QCBAgQIECAAAECBAgQICAA2AECBAgQIECAAAECBAgQIFBAQAAoMGSPSIAAAQIECBAgQIAAAQIEBAA7QIAAAQIECBAgQIAAAQIECggIAAWG7BEJECBAgAABAgQIECBAgIAAYAcIECBAgAABAgQIECBAgEABAQGgwJA9IgECBAgQIECAAAECBAgQEADsAAECBAgQIECAAAECBAgQKCAgABQYskckQIAAAQIECBAgQIAAAQICgB0gQIAAAQIECBAgQIAAAQIFBASAAkP2iAQIECBAgAABAgQIECBAQACwAwQIECBAgAABAgQIECBAoICAAFBgyB6RAAECBAgQIECAAAECBAgIAHaAAAECBAgQIECAAAECBAgUEBAACgzZIxIgQIAAAQIECBAgQIAAAQHADhAgQIAAAQIECBAgQIAAgQICAkCBIXtEAgQIECBAgAABAgQIECAgANgBAgQIECBAgAABAgQIECBQQEAAKDBkj0iAAAECBAgQIECAAAECBAQAO0CAAAECBAgQIECAAAECBAoICAAFhuwRCRAgQIAAAQIECBAgQICAAGAHCBAgQIAAAQIECBAgQIBAAQEBoMCQPSIBAgQIECBAgAABAgQIEBAA7AABAgQIECBAgAABAgQIECggIAAUGLJHJECAAAECBAgQIECAAAECAoAdIECAAAECBAgQIECAAAECBQQEgAJD9ogECBAgQIAAAQIECBAgQEAAsAMECBAgQIAAAQIECBAgQKCAgABQYMgekQABAgQIECBAgAABAgQICAB2gAABAgQIECBAgAABAgQIFBAQAAoM2SMSIECAAAECBAgQIECAAAEBwA4QIECAAAECBAgQIECAAIECAgJAgSF7RAIECBAgQIAAAQIECBAgIADYAQIECBAgQIAAAQIECBAgUEBAACgwZI9IgAABAgQIECBAgAABAgQEADtAgAABAgQIECBAgAABAgQKCAgABYbsEQkQIECAAAECBAgQIECAgABgBwgQIECAAAECBAgQIECAQAEBAaDAkD0iAQIECBAgQIAAAQIECBAQAOwAAQIECBAgQIAAAQIECBAoICAAFBiyRyRAgAABAgQIECBAgAABAgKAHSBAgAABAgQIECBAgAABAgUEBIACQ/aIBAgQIECAAAECBAgQIEBAALADBAgQIECAAAECBAgQIECggIAAUGDIHpEAAQIECBAgQIAAAQIECAgAdoAAAQIECBAgQIAAAQIECBQQEAAKDNkjEiBAgAABAgQIECBAgAABAcAOECBAgAABAgQIECBAgACBAgICQIEhe0QCBAgQIECAAAECBAgQICAA2AECBAgQIECAAAECBAgQIFBAQAAoMGSPSIAAAQIECBAgQIAAAQIEBAA7QIAAAQIECBAgQIAAAQIECggIAAWG7BEJECBAgAABAgQIECBAgIAAYAcIECBAgAABAgQIECBAgEABAQGgwJA9IgECBAgQIECAAAECBAgQEADsAAECBAgQIECAAAECBAgQKCAgABQYskckQIAAAQIECBAgQIAAAQICgB0gQIAAAQIECBAgQIAAAQIFBASAAkP2iAQIECBAgAABAgQIECBAQACwAwQIECBAgAABAgQIECBAoICAAFBgyB6RAAECBAgQIECAAAECBAgIAHaAQB6Bt4+j/trj9eve+69fPv7r/z5eP3+8vni8fjHPozgpAQIECBAgQIAAAQKzBQSA2eLuR+Axgd96vO27jtcfPF6/63j9zuP1247Xr3rm4//v+N//l+P1H47XvzteP3W8fvp4/c/HbuddBAgQIECAAAECBAjsLiAA7D5hz5dJ4CPHYf/48fqjx+t3DDj4/z+u8W+O16eP1986Xv9xwDVdggABAgQIECBAgACBpAICQNLBOfY2Ak8/6f/+4/VDx+vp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AvkFBID8M4zwBI9GgOxf/gWA/QJASwTw5T/C3zbOQIAAAQIECBAg0C0gAHTT+eBrAvciwA5f/gWAPQPAIxHAl39/5REgQIAAAQIECKQXEADSjzDUAzwXAXb58i8A7BsAXooAvvyH+mvGYQgQIECAAAECBHoFBIBeOZ97TuCd4w8+fbzefu8NO335FwD2DgBvigC+/Pu7jgABAgQIECBAYBsBAWCbUYZ6kFcR4DPHqb7veH051OnOHeYjx8c/d+4S2336w8cTfWGjp/rQ8SyfOl7febw+frx+dqNn8ygECBAgQIAAAQKFBQSAwsO/+NG//bj+54/XVy6+z+zLCwAfFN8tADw94dMvWH778fr3sxfM/QgQIECAAAECBAhcJSAAXCXrursKCAA1AsCu++u5CBAgQIAAAQIECgsIAIWH79G7BAQAAaBrcXyIAAECBAgQIECAwGoBAWD1BNw/m4AAIABk21nnJUCAAAECBAgQIPBVAQHAIhBoExAABIC2jfFuAgQIECBAgAABAkEEBIAgg3CMNAICgACQZlkdlAABAgQIECBAgMCtgABgHwi0CQgAAkDbxng3AQIECBAgQIAAgSACAkCQQThGGgEBQABIs6wOSoAAAQIECBAgQMAvAOwAgX4BAUAA6N8enyRAgAABAgQIECCwUMAvABbiu3VKAQFAAEi5uA5NgAABAgQIECBAQACwAwTaBAQAAaBtY7ybAAECBAgQIECAQBABASDIIBwjjYAAIACkWVYHJUCAAAECBAgQIHArIADYBwJtAgKAANC2Md5NgAABAgQIECBAIIiAABBkEI6RRkAAEADSLKuDEiBAgAABAgQIEPALADtAoF9AABAA+rfHJwkQIECAAAECBAgsFPALgIX4bp1SQAAQAFIurkMTIECAAAECBAgQEADsAIE2AQFAAGjbGO8mQIAAAQIECBAgEERAAAgyCMdIIyAACABpltVBCRAgQIAAAQIECNwKCAD2gUCbgAAgALRtjHcTIECAAAECBAgQCCIgAAQZhGOkERAABIA0y+qgBAgQIECAAAECBPwCwA4Q6BcQAASA/u3xSQIECBAgQIAAAQILBfwCYCG+W6cUEAAEgJSL69AECBAgQIAAAQIEBAA7QKBNQAAQANo2xrsJECBAgAABAgQIBBEQAIIMwjHSCAgAAkCaZXVQAgQIECBAgAABArcCAoB9INAmIAAIAG0b490ECBAgQIAAAQIEgggIAEEG4RhpBAQAASDNsjooAQIECBAgQIAAAb8AsAME+gUEAAGgf3t8kgABAgQIECBAgMBCAb8AWIjv1ikFBAABIOXiOjQBAgQIECBAgAABAcAOEGgTEAAEgLaN8W4CBAgQIECAAAECQQQEgCCDcIw0AgKAAJBmWR2UAAECBAgQIECAwK2AAGAfCLQJCAACQNvGeDcBAgQIECBAgACBIAICQJBBOEYaAQFAAEizrA5KgAABAgQIECBAwC8A7ACBfgEBQADo3x6fJECAAAECBAgQILBQwC8AFuK7dUoBAUAASLm4Dk2AAAECBAgQIEBAALADBNoEBAABoG1jvDuKwDcfB3knymGcgwABAgSGCbx7XOl/DLuaCxHYXEAA2HzAHm+4gAAgAAxfKhecIvCx4y6fnXInNyFAgACBmQLfdtzs8zNv6F4EMgsIAJmn5+wrBAQAAWDF3rnneQEB4LyhKxAgQCCigAAQcSrOFFZAAAg7GgcLKiAACABBV9Ox7ggIAFaEAAECewoIAHvO1VNdJCAAXATrstsKCAACwLbLvfmDCQCbD9jjESBQVkAAKDt6D94jIAD0qPlMZQEBQACovP+Zn10AyDw9ZydAgMDzAgKA7SDQICAANGB5K4FDQAAQAPyDkFNAAMg5N6cmQIDAPQEB4J6QPydwIyAAWAcCbQICgADQtjHeHUVAAIgyCecgQIDAWAEBYKynq20uIABsPmCPN1xAABAAhi+VC04REACmMLsJAQIEpgsIANPJ3TCzgACQeXrOvkJAABAAVuyde54XEADOG7oCAQIEIgoIABGn4kxhBQSAsKNxsKACAoAAEHQ1HeuOgABgRQgQILCngACw51w91UUCAsBFsC67rYAAIABsu9ybP5gAsPmAPR4BAmUFBICyo/fgPQICQI+az1QWEAAEgMr7n/nZBYDM03N2AgQIPC8gANgOAg0CAkADlrcSOAQEAAHAPwg5BQSAnHNzagIECNwTEADuCflzAjcCAoB1INAmIAAIAG0b491RBASAKJNwDgIECIwVEADGerra5gICwOYD9njDBQQAAWD4UrngFAEBYAqzmxAgQGC6gAAwndwNMwsIAJmn5+wrBAQAAWDF3rnneQEB4LyhKxAgQCCigAAQcSrOFFZAAAg7GgcLKiAACABBV9Ox7ggIAFaEAAECewoIAHvO1VNdJCAAXATrstsKCAACwLbLvfmDCQCbD9jjESBQVkAAKDt6D94jIAD0qPlMZQEBQACovP+Zn10AyDw9ZydAgMDzAgKA7SDQICAANGB5K4FDQAAQAPyDkFNAAMg5N6cmQIDAPQEB4J6QPydwIyAAWAcCbQICgADQtjHeHUVAAIgyCecgQIDAWAEBYKynq20uIABsPmCPN1xAABAAhi+VC04REACmMLsJAQIEpgsIANPJ3TCzgACQeXrOvkJAABAAVuyde54XEADOG7oCAQIEIgoIABGn4kxhBQSAsKNxsKACAoAAEHQ1HeuOgABgRQgQILCngACw51w91UUCAsBFsC67rYAAIABsu9ybP5gAsPmAPR4BAmUFBICyo/fgPQICQI+az1QWEAAEgMr7n/nZBYDM03N2AgQIPC8gANgOAg0CAkADlrcSOAQEAAHAPwg5BQSAnHNzagIECNwTEADuCflzAjcCAoB1INAmIAAIAG0b491RBASAKJNwDgIECIwVEADGerra5gICwOYD9njDBQQAAWD4UrngFAEBYAqzmxAgQGC6gAAwndwNMwsIAJmn5+wrBAQAAWDF3rnneQEB4LyhKxAgQCCigAAQcSrOFFZAAAg7GgcLKiAACABBV9Ox7ggIAFaEAAECewoIAHvO1VNdJCAAXATrstsKCAACwLbLvfmDCQCbD9jjESBQVkAAKDt6D94jIAD0qPlMZQEBQACovP+Zn10AyDw9ZydAgMDzAgKA7SDQICAANGB5K4FDQAAQAPyDkFNAAMg5N6cmQIDAPQEB4J6QPydwIyAAWAcCbQICgADQtjHeHUVAAIgyCecgQIDAWAEBYKynq20uIABsPmCPN1xAABAAhi+VC04REACmMLsJAQIEpgsIANPJ3TCzgACQeXrOvkJAABAAVuyde54XEADOG7oCAQIEIgoIABGn4kxhBQSAsKNxsKACAoAAEHQ1HeuOgABgRQgQILCngACw51w91UUCAsBFsC67rYAAIABsu9ybP5gAsPmAPR4BAmUFBICyo/fgPQICQI+az1QWEAAEgMr7n/nZBYDM03N2AgQIPC8gANgOAg0CAkADlrcSOAQEAAHAPwg5BQSAnHNzagIECNwTEADuCflzAjcCAoB1INAmIAAIAG0b491RBASAKJNwDgIECIwVEADGerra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AkDKxXVoAgQIECBAgAABAgKAHSDQJiAACABtG+PdBAgQIECAAAECBIIICABBBuEYaQQEAAEgzbI6KAECBAgQIECAAIFbAQHAPhBoExAABIC2jfFuAgQIECBAgAABAkEEBIAgg3CMNAICgACQZlkdlAABAgQIECBAgIBfANgBAv0CAoAA0L89PkmAAAECBAgQIEBgoYBfACzEd+uUAgKAAJBycR2aAAECBAgQIECAgABgBwi0CQgAAkDbxng3AQIECBAgQIAAgSACAkCQQThGGgEBQABIs6wOSoAAAQIECBAgQOBWQACwDwTaBAQAAaBtY7ybAAECBAgQIECAQBABASDIIBwjjYAAIACkWVYHJUCAAAECBAgQIOAXAHaAQL+AACAA9G+PTxIgQIAAAQIECBBYKOAXAAvx3TqlgAAgAKRcXIcmQIAAAQIECBAgIADYAQJtAgKAANC2Md5NgAABAgQIECBAIIiAABBkEI6RRkAAEADSLKuDEiBAgAABAgQIELgVEADsA4E2AQFAAGjbGO8mQIAAAQIECBAgEERAAAgyCMdIIyAACABpltVBCRAgQIAAAQIECPgFgB0g0C8gAAgA/dvjkwQIECBAgAABAgQWCvgFwEJ8t04pIAAIACkX16EJECBAgAABAgQICAB2gECbgAAgALRtjHcTIECAAAECBAgQCCIgAAQZhGOkERAABIA0y+qgBAgQIECAAAECBG4FBAD7QKBNQAAQANo2xrsJECBAgAABAgQIBBEQAIIMwjHSCAgAAkCaZXVQAgQIECBAgAABAn4BYAcI9AsIAAJA//b4JAECBAgQIECAAIGFAn4BsBDfrVMKCAACQMrFdWgCBAgQIECAAAECAoAdINAmIAAIAG0b490ECBAgQIAAAQIEgggIAEEG4RhpBAQAASDNsjooAQIECBAgQIAAgVsBAcA+EGgTEAAEgLaN8W4CBAgQIECAAAECQQQEgCCDcIw0AgKAAJBmWR2UAAECBAgQIECAgF8A2AEC/QICgADQvz0+SYAAAQIECBAgQGChgF8ALMR365QCAoAAkHJxHZoAAQIECBAgQICAAGAHCLQJCAACQNvGeDcBAgQIECBAgACBIAICQJBBOEYaAQFAAEizrA5KgAABAgQIECBA4FZAALAPBNoEBAABoG1jvJsAAQIECBAgQIBAEAEBIMggHCONgAAgAKRZVgclQIAAAQIECBAg4BcAdoBAv4AAIAD0b49PEiBAgAABAgQIEFgo4BcAC/HdOqWAACAApFxch37rOw6DH+NAgACBToGfOz73vZ2f9TECBAiEERAAwozCQZIICAACQJJVdczXBD52/M+fpUKAAIFOgX91fO7p/w3gXwQIEEgtIACkHp/DLxAQAASABWvnlgMEBIABiC5BoLCAAFB4+B6dwE4CAsBO0/QsMwQEAAFgxp65x3gBAWC8qSsSqCQgAFSatmclsLGAALDxcD3aJQICgABwyWK56OUCAsDlxG5AYGsBAWDr8Xo4AnUEI3qpyAAAIABJREFUBIA6s/akYwQEAAFgzCa5ymwBAWC2uPsR2EtAANhrnp6GQFkBAaDs6D14p4AAIAB0ro6PLRYQABYPwO0JJBcQAJIP0PEJEPhlAQHAJhBoExAABIC2jfHuKAICQJRJOAeBnAICQM65OTUBAq8JCABWgkCbgAAgALRtjHdHERAAokzCOQjkFBAAcs7NqQkQEADsAIFTAgKAAHBqgXx4mYAAsIzejQlsISAAbDFGD0GAgF8A2AECbQICgADQtjHeHUVAAIgyCecgkFNAAMg5N6cmQMAvAOwAgVMCAoAAcGqBfHiZgACwjN6NCWwhIABsMUYPQYCAXwDYAQJtAgKAANC2Md4dRUAAiDIJ5yCQU0AAyDk3pyZAwC8A7ACBUwICgABwaoF8eJmAALCM3o0JbCEgAGwxRg9BgIBfANgBAm0CAoAA0LYx3h1FQACIMgnnIJBTQADIOTenJkDALwDsAIFTAgKAAHBqgXx4mYAAsIzejQlsISAAbDFGD0GAgF8A2AECbQICgADQtjHeHUVAAIgyCecgkFNAAMg5N6cmQMAvAOwAgVMCAoAAcGqBfHiZgACwjN6NCWwhIABsMUYPQYCAXwDYAQJtAgKAANC2Md4dRUAAiDIJ5yCQU0AAyDk3pyZAwC8A7ACBUwICgABwaoF8eJmAALCM3o0JbCEgAGwxRg9BgIBfANgBAm0CAoAA0LYx3h1FQACIMgnnIJBTQADIOTenJkDALwDsAIFTAgKAAHBqgXx4mYAAsIzejQlsISAAbDFGD0GAgF8A2AECbQICgADQtjHeHUVAAIgyCecgkFNAAMg5N6cmQMAvAOwAgVMCAoAAcGqBfHiZgACwjN6NCWwhIABsMUYPQYCAXwDYAQJtAgKAANC2Md4dRUAAiDIJ5yCQU0AAyDk3pyZAwC8A7ACBUwICgABwaoF8eJmAALCM3o0JbCEgAGwxRg9BgIBfANgBAm0CAoAA0LYx3h1FQACIMgnnIJBTQADIOTenJkDALwDsAIFTAgKAAHBqgXx4mYAAsIzejQlsISAAbDFGD0GAgF8A2AECbQICgADQtjHeHUVAAIgyCecgkFNAAMg5N6cmQMAvAOwAgVMCAoAAcGqBfHiZgACwjN6NCWwhIABsMUYPQYCAXwDYAQJtAgKAANC2Md4dRUAAiDIJ5yCQU0AAyDk3pyZAwC8A7ACBUwICgABwaoF8eJmAALCM3o0JbCEgAGwxRg9BgIBfANgBAm0CAoAA0LYx3h1FQACIMgnnIJBTQADIOTenJkDALwDsAIFTAgKAAHBqgXx4mYAAsIzejQlsISAAbDFGD0GAgF8A2AECbQICgADQtjHeHUVAAIgyCecgkFNAAMg5N6cmQMAvAOwAgVMCAoAAcGqBfHiZgACwjN6NCWwhIABsMUYPQYCAXwDYAQJtAgKAANC2Md4dRUAAiDIJ5yCQU0AAyDk3pyZAwC8A7ACBUwICgABwaoF8eJmAALCM3o0JbCEgAGwxRg9BgIBfANgBAm0CAoAA0LYx3h1FQACIMgnnIJBTQADIOTenJkDALwDsAIFTAgKAAHBqgXx4mYAAsIzejQlsISAAbDFGD0GAgF8A2AECbQICgADQtjHeHUVAAIgyCecgkFNAAMg5N6cmQMAvAOwAgVMCAoAAcGqBfHiZgACwjN6NCWwhIABsMUYPQYCAXwDYAQJtAgKAANC2Md4dRUAAiDIJ5yCQU0AAyDk3pyZAwC8A7ACBUwICgABwaoF8eJmAALCM3o0JbCEgAGwxRg9BgIBfANgBAm0CAoAA0LYx3h1FQACIMgnnIJBTQADIOTenJkDALwDsAIFTAgKAAHBqgXx4mYAAsIzejQlsISAAbDFGD0GAgF8A2AECbQICgADQtjHeHUVAAIgyCecgkFNAAMg5N6cmQMAvAOwAgVMCAoAAcGqBfHiZgACwjN6NCWwhIABsMUYPQYCAXwDYAQJtAgKAANC2Md4dRUAAiDIJ5yCQU0AAyDk3pyZAwC8A7ACBUwICgABwaoF8eJmAALCM3o0JbCEgAGwxRg9BgIBfANgBAm0CAoAA0LYx3h1FQACIMgnnIJBTQADIOTenJkDALwDsAIFTAgKAAHBqgXx4mYAAsIzejQlsISAAbDFGD0GAgF8A2AECbQICgADQtjHeHUVAAIgyCecgkFNAAMg5N6cmQMAvAOwAgVMCAoAAcGqBfHiZgACwjN6NCWwhIABsMUYPQYCAXwDYAQJtAgKAANC2Md4dRUAAiDIJ5yCQU0AAyDk3pyZAwC8A7ACBUwICgABwaoF8eJmAALCM3o0JbCEgAGwxRg9BgIBfANgBAm0CAoAA0LYx3h1FQACIMgnnIJBTQADIOTenJkDALwDsAIFTAgKAAHBqgXx4mYAAsIzejQlsISAAbDFGD0GAgF8A2AECbQICgADQtjHeHUVAAIgyCecgkFNAAMg5N6cmQMAvAOwAgVMCAoAAcGqBfHiZgACwjN6NCWwhIABsMUYPQYCAXwDYAQJtAgKAANC2Md4dRUAAiDIJ5yCQU0AAyDk3pyZAwC8A7ACBUwICgABwaoF8eJmAALCM3o0JbCEgAGwxRg9BgIBfANgBAm0CAoAA0LYx3h1FQACIMgnnIJBTQADIOTenJkDALwDsAIFTAgKAAHBqgXx4mYAAsIzejQlsISAAbDFGD0GAgF8A2AECbQICgADQtjHeHUVAAIgyCecgkFNAAMg5N6cmQMAvAOwAgVMCAoAAcGqBfHiZgACwjN6NCWwhIABsMUYPQYCAXwDYAQJtAgKAANC2Md4dRUAAiDIJ5yCQU0AAyDk3pyZAwC8A7ACBUwICgABwaoF8eJmAALCM3o0JbCEgAGwxRg9BgIBfANgBAm0CAoAA0LYx3h1F4JuPg7wT5TDOQYBAOoH/fpz4M+lO7cAECBB4TUAAsBIE2gQEAAGgbWO8mwABAgQIECBAgEAQAQEgyCAcI42AACAApFlWByVAgAABAgQIECBwKyAA2AcCbQICgADQtjHeTYAAAQIECBAgQCCIgAAQZBCOkUZAABAA0iyrgxIgQIAAAQIECBDwCwA7QKBfQAAQAPq3xycJECBAgAABAgQILBTwC4CF+G6dUkAAEABSLq5DEyBAgAABAgQIEBAA7ACBNgEBQABo2xjvJkCAAAECBAgQIBBEQAAIMgjHSCMgAAgAaZbVQQkQIECAAAECBAjcCggA9oFAm4AAIAC0bYx3EyBAgAABAgQIEAgiIAAEGYRjpBEQAASANMvqoAQIECBAgAABAgT8AsAOEOgXEAAEgP7t8UkCBAgQIECAAAECCwX8AmAhvlunFBAABICUi+vQBAgQIECAAAECBAQAO0CgTUAAEADaNsa7CRAgQIAAAQIECAQREACCDMIx0ggIAAJAmmV1UAIECBAgQIAAAQK3AgKAfSDQJiAACABtG+PdBAgQIECAAAECBIIICABBBuEYaQQEAAEgzbI6KAECBAgQIECAAAG/ALADBPoFBAABoH97fJIAAQIECBAgQIDAQgG/AFiI79YpBQQAASDl4jo0AQIECBAgQIAAAQHADhBoExAABIC2jfFuAgQIECBAgAABAkEEBIAgg3CMNAICgACQZlkdlAABAgQIECBAgMCtgABgHwi0CQgAAkDbxng3AQIECBAgQIAAgSACAkCQQThGGgEBQABIs6wOSoAAAQIECBAgQMAvAOwAgX4BAUAA6N8enyRAgAABAgQIECCwUMAvABbiu3VKAQFAAEi5uA5NgAABAgQIECBAQACwAwTaBAQAAaBtY7ybAAECBAgQIECAQBABASDIIBwjjYAAIACkWVYHJUCAAAECBAgQIHArIADYBwJtAgKAANC2Md5NgAABAgQIECBAIIiAABBkEI6RRkAAEADSLKuDEiBAgAABAgQIEPALADtAoF9AABAA+rfHJwkQIECAAAECBAgsFPALgIX4bp1SQAAQAFIurkMTIECAAAECBAgQEADsAIE2AQFAAGjbGO8mQIAAAQIECBAgEERAAAgyCMdIIyAACABpltVBCRAgQIAAAQIECNwKCAD2gUCbgAAgALRtjHcTIECAAAECBAgQCCIgAAQZhGOkERAABIA0y+qgBAgQIECAAAECBPwCwA4Q6BcQAASA/u3xSQIECBAgQIAAAQILBfwCYCG+W6cUEAAEgJSL69AECBAgQIAAAQIEBAA7QKBNQAAQANo2xrsJECBAgAABAgQIBBEQAIIMwjHSCAgAAkCaZXVQAgQIECBAgAABArcCAoB9INAmIAAIAG0b490ECBAgQIAAAQIEgggIAEEG4RhpBAQAASDNsjooAQIECBAgQIAAAb8AsAME+gUEAAGgf3t8kgABAgQIECBAgMBCAb8AWIjv1ikFBAABIOXiOjQBAgQIECBAgAABAcAOEGgTEAAEgLaN8W4CBAgQIECAAAECQQQEgCCDcIw0AgKAAJBmWR2UAAECBAgQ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QACwDwTaBAQAAaBtY7ybAAECBAgQIECAQBABASDIIBwjjYAAIACkWVYHJUCAAAECBAgQIOAXAHaAQL+AACAA9G+PTxIgQIAAAQIECBBYKOAXAAvx3TqlgAAgAKRcXIcmQIAAAQIECBAgIADYAQJtAgKAANC2Md5NgAABAgQIECBAIIiAABBkEI6RRkAAEADSLKuDEiBAgAABAgQIELgVEADsA4E2AQFAAGjbGO8mQIAAAQIECBAgEERAAAgyCMdIIyAACABpltVBCRAgQIAAAQIECPgFgB0g0C8gAAgA/dvjkwQIECBAgAABAgQWCvgFwEJ8t04pIAAIACkX16EJECBAgAABAgQICAB2gECbgAAgALRtjHcTIECAAAECBAgQCCIgAAQZhGOkERAABIA0y+qgBAgQIECAAAECBG4FBAD7QKBNQAAQANo2xrsJECBAgAABAgSNtCCjAAAR2UlEQVQIBBEQAIIMwjHSCAgAAkCaZXVQAgQIECBAgAABAn4BYAcI9AsIAAJA//b4JAECBAgQIECAAIGFAn4BsBDfrVMKfMNx6m9JefLrDv2vj0v/4nWXd2UCBAgQIECAAAECBEYICAAjFF2DAAECBAgQIECAAAECBAgEFxAAgg/I8QgQIECAAAECBAgQIECAwAgBAWCEomsQIECAAAECBAgQIECAAIHgAgJA8AE5HgECBAgQIECAAAECBAgQGCEgAIxQdA0CBAgQIECAAAECBAgQIBBcQAAIPiDHI0CAAAECBAgQIECAAAECIwQEgBGKrkGAAAECBAgQIECAAAECBIILCADBB+R4BAgQIECAAAECBAgQIEBghIAAMELRNQgQIECAAAECBAgQIECAQHABASD4gByPAAECBAgQIECAAAECBAiMEBAARii6BgECBAgQIECAAAECBAgQCC4gAAQfkOMRIECAAAECBAgQIECAAIERAgLACEXXIECAAAECBAgQIECAAAECwQUEgOADcjwCBAgQIECAAAECBAgQIDBCQAAYoegaBAgQIECAAAECBAgQIEAguIAAEHxAjkeAAAECBAgQIECAAAECBEYICAAjFF2DAAECBAgQIECAAAECBAgEFxAAgg/I8QgQIECAAAECBAgQIECAwAgBAWCEomsQIECAAAECBAgQIECAAIHgAgJA8AE5HgECBAgQIECAAAECBAgQGCEgAIxQdA0CBAgQIECAAAECBAgQIBBcQAAIPiDHI0CAAAECBAgQIECAAAECIwQEgBGKrkGAAAECBAgQIECAAAECBIILCADBB+R4BAgQIECAAAECBAgQIEBghIAAMELRNQgQIECAAAECBAgQIECAQHABASD4gByPAAECBAgQIECAAAECBAiMEBAARii6BgECBAgQIECAAAECBAgQCC4gAAQfkOMRIECAAAECBAgQIECAAIERAgLACEXXIECAAAECBAgQIECAAAECwQUEgOADcjwCBAgQIECAAAECBAgQIDBCQAAYoegaBAgQIECAAAECBAgQIEAguIAAEHxAjkeAAAECBAgQIECAAAECBEYICAAjFF2DAAECBAgQIECAAAECBAgEFxAAgg/I8QgQIECAAAECBAgQIECAwAgBAWCEomsQIECAAAECBAgQIECAAIHgAgJA8AE5HgECBAgQIECAAAECBAgQGCEgAIxQdA0CBAgQIECAAAECBAgQIBBcQAAIPiDHI0CAAAECBAgQIECAAAECIwQEgBGKrkGAAAECBAgQIECAAAECBIILCADBB+R4BAgQIECAAAECBAgQIEBghIAAMELRNQgQIECAAAECBAgQIECAQHABASD4gByPAAECBAgQIECAAAECBAiMEBAARii6BgECBAgQIECAAAECBAgQCC4gAAQfkOMRIECAAAECBAgQIECAAIERAgLACEXXIECAAAECBAgQIECAAAECwQUEgOADcjwCBAgQIECAAAECBAgQIDBCQAAYoegaBAgQIECAAAECBAgQIEAguIAAEHxAjkeAAAECBAgQIECAAAECBEYICAAjFF2DAAECBAgQIECAAAECBAgEFxAAgg/I8QgQIECAAAECBAgQIECAwAgBAWCEomsQIECAAAECBAgQIECAAIHgAgJA8AE5HgECBAgQIECAAAECBAgQGCEgAIxQdA0CBAgQIECAAAECBAgQIBBcQAAIPiDHI0CAAAECBAgQIECAAAECIwQEgBGKrkGAAAECBAgQIECAAAECBIILCADBB+R4BAgQIECAAAECBAgQIEBghIAAMELRNQgQIECAAAECBAgQIECAQHABASD4gByPAAECBAgQIECAAAECBAiMEBAARii6BgECBAgQIECAAAECBAgQCC4gAAQfkOMRIECAAAECBAgQIECAAIERAgLACEXXIECAAAECBAgQIECAAAECwQUEgOADcjwCBAgQIECAAAECBAgQIDBCQAAYoegaBAgQIECAAAECBAgQIEAguIAAEHxAjkeAAAECBAgQIECAAAECv9SOHdMAAAAgDPPvGhM7OGqAkPJBoBBwABSKMggQIECAAAECBAgQIECAwLmAA+B8IPUIECBAgAABAgQIECBAgEAh4AAoFGUQIECAAAECBAgQIECAAIFzAQfA+UDqESBAgAABAgQIECBAgACBQsABUCjKIECAAAECBAgQIECAAAEC5wIOgPOB1CNAgAABAgQIECBAgAABAoWAA6BQlEGAAAECBAgQIECAAAECBM4FHADnA6lHgAABAgQIECBAgAABAgQKAQdAoSiDAAECBAgQIECAAAECBAicCzgAzgdSjwABAgQIECBAgAABAgQIFAIOgEJRBgECBAgQIECAAAECBAgQOBdwAJwPpB4BAgQIECBAgAABAgQIECgEHACFogwCBAgQIECAAAECBAgQIHAu4AA4H0g9AgQIECBAgAABAgQIECBQCDgACkUZBAgQIECAAAECBAgQIEDgXMABcD6QegQIECBAgAABAgQIECBAoBBwABSKMggQIECAAAECBAgQIECAwLmAA+B8IPUIECBAgAABAgQIECBAgEAh4AAoFGUQIECAAAECBAgQIECAAIFzAQfA+UDqESBAgAABAgQIECBAgACBQsABUCjKIECAAAECBAgQIECAAAEC5wIOgPOB1CNAgAABAgQIECBAgAABAoWAA6BQlEGAAAECBAgQIECAAAECBM4FHADnA6lHgAABAgQIECBAgAABAgQKAQdAoSiDAAECBAgQIECAAAECBAicCzgAzgdSjwABAgQIECBAgAABAgQIFAIOgEJRBgECBAgQIECAAAECBAgQOBdwAJwPpB4BAgQIECBAgAABAgQIECgEHACFogwCBAgQIECAAAECBAgQIHAu4AA4H0g9AgQIECBAgAABAgQIECBQCDgACkUZBAgQIECAAAECBAgQIEDgXMABcD6QegQIECBAgAABAgQIECBAoBBwABSKMggQIECAAAECBAgQIECAwLmAA+B8IPUIECBAgAABAgQIECBAgEAh4AAoFGUQIECAAAECBAgQIECAAIFzAQfA+UDqESBAgAABAgQIECBAgACBQsABUCjKIECAAAECBAgQIECAAAEC5wIOgPOB1CNAgAABAgQIECBAgAABAoWAA6BQlEGAAAECBAgQIECAAAECBM4FHADnA6lHgAABAgQIECBAgAABAgQKAQdAoSiDAAECBAgQIECAAAECBAicCzgAzgdSjwABAgQIECBAgAABAgQIFAIOgEJRBgECBAgQIECAAAECBAgQOBdwAJwPpB4BAgQIECBAgAABAgQIECgEHACFogwCBAgQIECAAAECBAgQIHAu4AA4H0g9AgQIECBAgAABAgQIECBQCDgACkUZBAgQIECAAAECBAgQIEDgXMABcD6QegQIECBAgAABAgQIECBAoBBwABSKMggQIECAAAECBAgQIECAwLmAA+B8IPUIECBAgAABAgQIECBAgEAh4AAoFGUQIECAAAECBAgQIECAAIFzAQfA+UDqESBAgAABAgQIECBAgACBQsABUCjKIECAAAECBAgQIECAAAEC5wIOgPOB1CNAgAABAgQIECBAgAABAoWAA6BQlEGAAAECBAgQIECAAAECBM4FHADnA6lHgAABAgQIECBAgAABAgQKAQdAoSiDAAECBAgQIECAAAECBAicCzgAzgdSjwABAgQIECBAgAABAgQIFAIOgEJRBgECBAgQIECAAAECBAgQOBdwAJwPpB4BAgQIECBAgAABAgQIECgEHACFogwCBAgQIECAAAECBAgQIHAu4AA4H0g9AgQIECBAgAABAgQIECBQCDgACkUZBAgQIECAAAECBAgQIEDgXMABcD6QegQIECBAgAABAgQIECBAoBBwABSKMggQIECAAAECBAgQIECAwLmAA+B8IPUIECBAgAABAgQIECBAgEAh4AAoFGUQIECAAAECBAgQIECAAIFzAQfA+UDqESBAgAABAgQIECBAgACBQsABUCjKIECAAAECBAgQIECAAAEC5wIOgPOB1CNAgAABAgQIECBAgAABAoWAA6BQlEGAAAECBAgQIECAAAECBM4FHADnA6lHgAABAgQIECBAgAABAgQKAQdAoSiDAAECBAgQIECAAAECBAicCzgAzgdSjwABAgQIECBAgAABAgQIFAIOgEJRBgECBAgQIECAAAECBAgQOBdwAJwPpB4BAgQIECBAgAABAgQIECgEHACFogwCBAgQIECAAAECBAgQIHAu4AA4H0g9AgQIECBAgAABAgQIECBQCDgACkUZBAgQIECAAAECBAgQIEDgXMABcD6QegQIECBAgAABAgQIECBAoBBwABSKMggQIECAAAECBAgQIECAwLmAA+B8IPUIECBAgAABAgQIECBAgEAh4AAoFGUQIECAAAECBAgQIECAAIFzAQfA+UDqESBAgAABAgQIECBAgACBQsABUCjKIECAAAECBAgQIECAAAEC5wIOgPOB1CNAgAABAgQIECBAgAABAoWAA6BQlEGAAAECBAgQIECAAAECBM4FHADnA6lHgAABAgQIECBAgAABAgQKAQdAoSiDAAECBAgQIECAAAECBAicCzgAzgdSjwABAgQIECBAgAABAgQIFAIOgEJRBgECBAgQIECAAAECBAgQOBdwAJwPpB4BAgQIECBAgAABAgQIECgEHACFogwCBAgQIECAAAECBAgQIHAu4AA4H0g9AgQIECBAgAABAgQIECBQCDgACkUZBAgQIECAAAECBAgQIEDgXMABcD6QegQIECBAgAABAgQIECBAoBBwABSKMggQIECAAAECBAgQIECAwLmAA+B8IPUIECBAgAABAgQIECBAgEAh4AAoFGUQIECAAAECBAgQIECAAIFzAQfA+UDqESBAgAABAgQIECBAgACBQsABUCjKIECAAAECBAgQIECAAAEC5wIOgPOB1CNAgAABAgQIECBAgAABAoWAA6BQlEGAAAECBAgQIECAAAECBM4FHADnA6lHgAABAgQIECBAgAABAgQKAQdAoSiDAAECBAgQIECAAAECBAicCzgAzgdSjwABAgQIECBAgAABAgQIFAIOgEJRBgECBAgQIECAAAECBAgQOBdwAJwPpB4BAgQIECBAgAABAgQIECgEHACFogwCBAgQIECAAAECBAgQIHAu4AA4H0g9AgQIECBAgAABAgQIECBQCDgACkUZBAgQIECAAAECBAgQIEDgXMABcD6QegQIECBAgAABAgQIECBAoBBwABSKMggQIECAAAECBAgQIECAwLmAA+B8IPUIECBAgAABAgQIECBAgEAh4AAoFGUQIECAAAECBAgQIECAAIFzAQfA+UDqESBAgAABAgQIECBAgACBQsABUCjKIECAAAECBAgQIECAAAEC5wIOgPOB1CNAgAABAgQIECBAgAABAoWAA6BQlEGAAAECBAgQIECAAAECBM4FHADnA6lHgAABAgQIECBAgAABAgQKAQdAoSiDAAECBAgQIECAAAECBAicCzgAzgdSjwABAgQIECBAgAABAgQIFAIOgEJRBgECBAgQIECAAAECBAgQOBdwAJwPpB4BAgQIECBAgAABAgQIECgEHACFogwCBAgQIECAAAECBAgQIHAu4AA4H0g9AgQIECBAgAABAgQIECBQCDgACkUZBAgQIECAAAECBAgQIEDgXMABcD6QegQIECBAgAABAgQIECBAoBBwABSKMggQIECAAAECBAgQIECAwLmAA+B8IPUIECBAgAABAgQIECBAgEAh4AAoFGUQIECAAAECBAgQIECAAIFzAQfA+UDqESBAgAABAgQIECBAgACBQsABUCjKIECAAAECBAgQIECAAAEC5wIOgPOB1CNAgAABAgQIECBAgAABAoWAA6BQlEGAAAECBAgQIECAAAECBM4FHADnA6lHgAABAgQIECBAgAABAgQKAQdAoSiDAAECBAgQIECAAAECBAicCzgAzgdSjwABAgQIECBAgAABAgQIFAIOgEJRBgECBAgQIECAAAECBAgQOBdwAJwPpB4BAgQIECBAgAABAgQIECgEBpIwvHkkGV4lAAAAAElFTkSuQmCC" />
                                            </defs>
                                        </svg>

                                    </div>
                                    <div>Sort by</div>
                                </div>
                                <div class="form_group">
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
                    </form>
                </div>
            </div>
        </div>
    </section> -->
    <!-- Filter section ends  -->
    <!-- Product list section start  -->
    <section class="aa_product_listing_section">
        <div class="aa_product_listing_mainbox">
            <div class="aa_product_listing_backgroundbox">
                <div class="aa_product_listing_background_left"></div>
                <div class="aa_product_listing_background_right"></div>
            </div>
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="aa_product_listing">
                            <div class="aa_product_listing_leftbox_wraper" id="nr_filter_id">
                                <div class="aa_product_listing_leftbox">
                                    <div class="nr_filter_close_button" onclick="toggleFilter()">
                                        <svg width="16" height="16" x="0" y="0" viewBox="0 0 24 24">
                                            <g transform="matrix(1.4800000000000002,0,0,1.4800000000000002,-5.759714813232424,-5.760405349731439)"><path fill="#3A1E14" fill-rule="evenodd" d="M5 17.586a1 1 0 1 0 1.415 1.415L12 13.414 17.586 19A1 1 0 0 0 19 17.586L13.414 12 19 6.414A1 1 0 0 0 17.585 5L12 10.586 6.414 5A1 1 0 0 0 5 6.414L10.586 12z" clip-rule="evenodd" opacity="1" data-original="#000000"></path></g>
                                        </svg>
                                    </div>
                                    <div class="aa_product_listing_firstbox">
                                        <div class="aa_product_listing_heading">Filters</div>
                                        <div class="aa_product_listing_clear_btnbox">
                                            <div class="aa_product_listing_clear_icon">
                                                <svg width="14" height="14" x="0" y="0" viewBox="0 0 48 48" onclick="clearAll()">
                                                    <g transform="matrix(1.5,0,0,1.5,-11.350001335144032,-12.300000667572025)">
                                                    <path d="M32.5 33c.4.4.4 1 0 1.4-.2.2-.5.3-.7.3s-.5-.1-.7-.3L22.7 26l-8.4 8.4c-.2.2-.5.3-.7.3s-.5-.1-.7-.3c-.4-.4-.4-1 0-1.4l8.4-8.4-8.4-8.4c-.4-.4-.4-1 0-1.4s1-.4 1.4 0l8.4 8.4 8.4-8.4c.4-.4 1-.4 1.4 0s.4 1 0 1.4l-8.4 8.4z" fill="#3a1e14" opacity="1" data-original="#000000"></path></g>
                                                </svg>
                                            </div>
                                            <div class="aa_product_listing_clear_content" >Clear All</div>
                                        </div>
                                    </div>
                                    <div class="aa_product_listing_secondbox">
                                        <div class="hamberger_range_box">
                                            <div class="hamberger_wrapper">
                                                <div class="hamberger_wrapper_name">Price</div>
                                                <div class="hamberger_container">
                                                    <div class="slider-track"></div>
                                                    
                                                    <input type="range" min="0" max="5000" value="0" id="slider-1" oninput="slideOne()" class="sliderFilter1" onchange="getSubCatData()">
                                                    <input type="range" min="0" max="5000" value="3999" id="slider-2" oninput="slideTwo()" class="sliderFilter2" onchange="getSubCatData()">
                                                </div>
                                                <div class="values">
                                                    <span>AED</span>
                                                    <span id="range1">
                                                    0
                                                    </span>
                                                    <span> &dash; </span>
                                                    <span>AED</span>
                                                    <span id="range2">
                                                    100
                                                    </span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="aa_product_listing_all_checkbox_mainbox">
                                    @if(!empty($filters))
                                    @foreach($filters as $filterKey => $filter)
                                        @if(!empty($filter['items']))
                                            <div class="aa_product_listing_checkbox">
                                                <div class="aa_product_checkbox_heading">{{ $filter['title'] }}</div>
                                                <div class="aa_product_listing_checkbox_list">
                                
                                					
                                                    @foreach($filter['items'] as $item)
                                							
                                                        @php
                                							
                                							if($filter['title']=='Type')
                                							{
                                								$value=$item['name'] ?? "";
                                								$name      = $item['name'] ?? ($item['type'] ?? '');
                                							}
                                							else if($filter['title']=='Variants')
                                							{
                                								$value=$item['quantity'].'-'.$item['unit'];
                                								$name      = $item['quantity'].'-'.$item['unit'];
                                							}
                                							else
                                							{
                                                            	$value     = $item['id'] ?? ($item['quantity'] ?? '');
                                								$name      = $item['name'] ?? ($item['type'] ?? '');
                                							}
                                                            
                                                            $unit      = $item['unit'] ?? '';
                                                            $quantity  = $item['quantity'] ?? '';
                                
                                                            $checkboxValue = ($quantity && $unit)
                                                                ? "$quantity-$unit"
                                                                : $value;
                                
                                                            $checkboxId = $filterKey . '_' . ($item['id'] ?? $loop->index);
                                							$option = '';
                                							$deliveryId = (int) last(explode('-', request()->route('delivery_id')));
                                							// Delivery Type Auto-Check Logic
                                							if ($filter['title'] == 'Delivery Type' && request()->route('delivery_id') != 0 && $value ==$deliveryId) {
                                								$option = 'checked';
                                							}
                                					
                                
                                                        @endphp
                                
                                                        <div class="form-check">
                                                            <input class="form-check-input {{ ucfirst($filterKey) }}Filter"
                                                                   type="checkbox"
                                                                   value="{{ $checkboxValue }}"
                                                                   id="{{ $checkboxId }}"
                                                                   onchange="getSubCatData()"
                                                                   data-name="{{ $name }}" {{ $option }}>
                                
                                                            <label class="form-check-label" for="{{ $checkboxId }}">
                                                                {{ ($quantity && $unit) ? "$quantity $unit" : $name }}
                                                            </label>
                                                        </div>
                                
                                                    @endforeach
                                
                                                </div>
                                            </div>
                                
                                        @endif
                                
                                    @endforeach
                                @endif
                                </div>
                                </div>
                                <div class="aa_apply_filter_btn" onclick="toggleFilter()">
                                    Apply Filters
                                </div>
                            </div>
                            	
                            <div class="aa_product_listing_rightbox">
                                <nav class="breadcrumb-wrapper my__bredcrumb_box">
										<a href="{{route('home')}}">Home</a>
										<span class="separator">›</span> 
										@if (!empty(request()->route('delivery_id')))
											Express Delivery
										@elseif (!empty($category_name))
											{{ ucfirst($category_name) }}
										@else
											{{$eventDetailsName['event_name']}}
										@endif
									</nav>
                                <div class="aa_product_listing_right_headingbox">
                                    <!--<div class="nr_filter_iconbox" onclick="toggleFilter()">-->
                                    <!--    <svg width="18" height="18" x="0" y="0" viewBox="0 0 512 512" ><g>-->
                                    <!--        <path d="M16 90.259h243.605c7.342 33.419 37.186 58.508 72.778 58.508s65.436-25.088 72.778-58.508H496c8.836 0 16-7.164 16-16s-7.164-16-16-16h-90.847c-7.356-33.402-37.241-58.507-72.77-58.507-35.548 0-65.419 25.101-72.772 58.507H16c-8.836 0-16 7.164-16 16s7.164 16 16 16zm273.877-15.958.001-.172c.07-23.367 19.137-42.376 42.505-42.376 23.335 0 42.403 18.983 42.504 42.339l.003.235c-.037 23.407-19.091 42.441-42.507 42.441-23.406 0-42.454-19.015-42.507-42.408zM496 421.74h-90.847c-7.357-33.401-37.241-58.507-72.77-58.507-35.548 0-65.419 25.102-72.772 58.507H16c-8.836 0-16 7.163-16 16s7.164 16 16 16h243.605c7.342 33.419 37.186 58.508 72.778 58.508s65.436-25.089 72.778-58.508H496c8.836 0 16-7.163 16-16s-7.164-16-16-16zm-163.617 58.508c-23.406 0-42.454-19.015-42.507-42.408l.001-.058.001-.172c.07-23.367 19.137-42.377 42.505-42.377 23.335 0 42.403 18.983 42.504 42.338l.003.235c-.034 23.41-19.089 42.442-42.507 42.442zM496 240H252.395c-7.342-33.419-37.186-58.507-72.778-58.507S114.181 206.581 106.839 240H16c-8.836 0-16 7.164-16 16 0 8.837 7.164 16 16 16h90.847c7.357 33.401 37.241 58.507 72.77 58.507 35.548 0 65.419-25.102 72.772-58.507H496c8.836 0 16-7.163 16-16 0-8.836-7.164-16-16-16zm-273.877 15.958-.001.172c-.07 23.367-19.137 42.376-42.505 42.376-23.335 0-42.403-18.983-42.504-42.338l-.003-.234c.035-23.41 19.09-42.441 42.507-42.441 23.406 0 42.454 19.014 42.507 42.408z" fill="#8b4a26" opacity="1" data-original="#000000" class=""></path></g>-->
                                    <!--    </svg>-->
                                    <!--</div>-->
                                       <div class="nr_filter_iconbox" onclick="toggleFilter()">
                                        <div>
                                            <svg width="16" height="16" x="0" y="0" viewBox="0 0 24 24">
                                                <g transform="matrix(6.123233995736766e-17,-1,1,6.123233995736766e-17,0,24)">
                                                    <path d="M22.75 19a.75.75 0 0 1-.75.75H10.75V22a.75.75 0 0 1-1.5 0v-6a.75.75 0 0 1 1.5 0v2.25H22a.75.75 0 0 1 .75.75zM22 11.25h-5.25V9a.75.75 0 0 0-1.5 0v6a.75.75 0 0 0 1.5 0v-2.25H22a.75.75 0 0 0 0-1.5zM8 8.75A.75.75 0 0 0 8.75 8V5.75H22a.75.75 0 0 0 0-1.5H8.75V2a.75.75 0 0 0-1.5 0v6c0 .414.336.75.75.75zm-6-3h4v-1.5H2a.75.75 0 0 0 0 1.5zM1.25 19c0 .414.336.75.75.75h6v-1.5H2a.75.75 0 0 0-.75.75zM2 12.75h12v-1.5H2a.75.75 0 0 0 0 1.5z" fill="#8B4A26" opacity="1" data-original="#000000" class=""></path>
                                                </g>
                                            </svg>
                                        </div>
                                        <div>
                                            Filters
                                        </div>
                                    </div>
<!--                                    <h2 class="heading">@if (!empty(request()->route('delivery_id')))Explore - Express Delivery-->
<!--@else Explore - {{ ucfirst($category_name) }} @endif</h2>-->
                                    <h2 class="heading">
                                        @if (!empty(request()->route('delivery_id')))
                                            Explore - Express Delivery
                                        @elseif (!empty($category_name))
                                            Explore - {{ ucfirst($category_name) }}
                                        @else
                                            Explore - Gifts
                                        @endif
                                    </h2>

                                    <form class="filterForm" method="get" action="{{ URL::current() }}">
                                        <div class="page_product_filter_rightbox_new">
                                                <div class="sort_iconbox">
                                                    <svg width="18" height="18" x="0" y="0" viewBox="0 0 32 32">
                                                    <g>
                                                        <path d="M2.304 11.459a.997.997 0 0 0 1.414-.021l2.128-2.194v15.983a1 1 0 1 0 2 0V9.244l2.128 2.194a1 1 0 1 0 1.436-1.393L7.563 6.08a.993.993 0 0 0-1.434 0h-.001l-3.846 3.964a1 1 0 0 0 .022 1.414zM26.88 12.923a1 1 0 0 0-1-1H15.028a1 1 0 1 0 0 2H25.88a1 1 0 0 0 1-1zM23.76 19.073a1 1 0 0 0-1-1h-7.732a1 1 0 1 0 0 2h7.732a1 1 0 0 0 1-1zM15.028 24.227a1 1 0 1 0 0 2h4.612a1 1 0 1 0 0-2zM29 5.773H15.028a1 1 0 1 0 0 2H29a1 1 0 1 0 0-2z" fill="#8B4A26" opacity="1" data-original="#000000" class=""></path>
                                                    </g>
                                                    </svg>
                                                </div>
                                                <div class="form_group">
                                                    <select class="form-select" name="sortid" id="sortid">
                                                        <option value="" data-name="">Sort by</option>
                                                        @if(!empty($filterSort))
                                                        <?php $i=1; ?>
                                                        @foreach($filterSort as $filter)
                                                        <option value="{{$filter['id']}}" data-name="{{$filter['name']}}">{{$filter['name']}}</option>
                                                        <?php $i=$i+1; ?>
                                                        @endforeach
                                                        @endif
                                                    </select>
                                                </div>
                                            </div>
                                    </form>
                                </div>
                                <div class="aa_filter_selected_box" id="selected_box_append">
                                    
                                    <!-- <div class="aa_filter_selected_box_listing">
                                        <div class="aa_filter_selected_box_name">
                                            Birthday
                                        </div>
                                        <div class="aa_filter_selected_box_icon">
                                            <svg width="12" height="12" x="0" y="0" viewBox="0 0 48 48">
                                                <g transform="matrix(1.5,0,0,1.5,-11.350001335144032,-12.300000667572025)">
                                                <path d="M32.5 33c.4.4.4 1 0 1.4-.2.2-.5.3-.7.3s-.5-.1-.7-.3L22.7 26l-8.4 8.4c-.2.2-.5.3-.7.3s-.5-.1-.7-.3c-.4-.4-.4-1 0-1.4l8.4-8.4-8.4-8.4c-.4-.4-.4-1 0-1.4s1-.4 1.4 0l8.4 8.4 8.4-8.4c.4-.4 1-.4 1.4 0s.4 1 0 1.4l-8.4 8.4z" fill="#5C5C5C" opacity="1" data-original="#000000"></path></g>
                                            </svg>
                                        </div>
                                    </div>
                                    <div class="aa_filter_selected_box_listing">
                                        <div class="aa_filter_selected_box_name">
                                            Low to High Price
                                        </div>
                                        <div class="aa_filter_selected_box_icon">
                                            <svg width="12" height="12" x="0" y="0" viewBox="0 0 48 48">
                                                <g transform="matrix(1.5,0,0,1.5,-11.350001335144032,-12.300000667572025)">
                                                <path d="M32.5 33c.4.4.4 1 0 1.4-.2.2-.5.3-.7.3s-.5-.1-.7-.3L22.7 26l-8.4 8.4c-.2.2-.5.3-.7.3s-.5-.1-.7-.3c-.4-.4-.4-1 0-1.4l8.4-8.4-8.4-8.4c-.4-.4-.4-1 0-1.4s1-.4 1.4 0l8.4 8.4 8.4-8.4c.4-.4 1-.4 1.4 0s.4 1 0 1.4l-8.4 8.4z" fill="#5C5C5C" opacity="1" data-original="#000000"></path></g>
                                            </svg>
                                        </div>
                                    </div> -->
                                </div>
                                <div id="productData">
                                    @include('includes.filtered-product-list', ['categoryProducts' => $categoryProducts, 'pagination' =>
                                    $pagination])
                                </div>
                                <!-- Loader start -->
                                <div id="loader" class="text-center py-3" style="display:none;">
                                    <img src="{{ ENV('APP_URL') }}assets/images/xloading.gif" width="40">
                                </div>
                                <!-- Loader ends  -->
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section> 
</main>
@include('layout.footer')
{{-- Scripts --}}
<script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.form/4.3.0/jquery.form.min.js"></script>

<script>
appendFilterData();
let currentPage = {{ $pagination['current_page'] ?? 1 }};
let totalPages = {{ $pagination['total_pages'] ?? 1 }};
let isLoading = false;

function getFormParamsObject() {
  // serialize the form to an object
  const arr = $('.filterForm').serializeArray();
  const obj = {};
  arr.forEach(i => obj[i.name] = i.value);
  return obj;
}

function loadFilteredProducts(page) {
    if (isLoading || page > totalPages) return;
    isLoading = true;
    $('#loader').show();

   let OccasionFilter=[];
    $('.OccasionFilter:checked').each(function(){
        OccasionFilter.push($(this).val());
    });
	
	let deliveryType = [];
    $('.DeliveryFilter:checked').each(function () {
        deliveryType.push($(this).val());
    });
	let flavourFilter=[];
	$('.FlavoursFilter:checked').each(function(){
		flavourFilter.push($(this).val());
	});
	let packFilter=[];
	$('.PacksFilter:checked').each(function(){
		packFilter.push($(this).val());
	});
	let plantFilter=[];
	$('.PlantsFilter:checked').each(function(){
		plantFilter.push($(this).val());
	});
	let VariantFilter=[];
	$('.VariantsFilter:checked').each(function(){
		VariantFilter.push($(this).val());
	});
	let TypeFilter=[];
	$('.TypesFilter:checked').each(function(){
		TypeFilter.push($(this).val());
	});
	console.log(TypeFilter);
    let colorFilter=[]
	$('.ColorsFilter:checked').each(function(){
		colorFilter.push($(this).val());
	});
	var sliderFilter1=$('.sliderFilter1').val();
	var sliderFilter2=$('.sliderFilter2').val();
	
	
		
    const baseUrl = $('.filterForm').attr('action'); // e.g. /product-list/flowers-5
    const params = {
        page: page,
        pricesortid: $('#pricesortid').val(),
        discountsortid: $('#discountsortid').val(),
        sortid: $('#sortid').val(),
        //occasionid: $('#occasionid').val(),
        occasionid:OccasionFilter,
		deliveryType:deliveryType,
		flavourFilter:flavourFilter,
		plantFilter:plantFilter,
		packFilter:packFilter,
		VariantFilter:VariantFilter,
		TypeFilter:TypeFilter,
		sliderFilter1:sliderFilter1,
		sliderFilter2:sliderFilter2,
        colorFilter:colorFilter,
        subcategory_id: $('.subcat:checked').val()
    };

    $.get(baseUrl, params, function(response) {
        // Append only the product cards
        const products = $(response).find('.product_listing_filter');
        if(page === 1) {
            $('#productData .product-wrapper').html(products);
        } else {
            $('#productData .product-wrapper').append(products);
        }

        // Update pagination info from server
        const newTotalPages = $(response).find('#totalPages').val();
        if(newTotalPages) totalPages = parseInt(newTotalPages);

        currentPage = page;
        $('#currentPage').text(currentPage);

        isLoading = false;
        $('#loader').hide();
    }).fail(function() {
        isLoading = false;
        $('#loader').hide();
    });
}

$('.filterForm select').on('change', function() {
    currentPage = 1; // reset pagination
    $('#productData .product-wrapper').empty(); // clear old products
    if ($('input[name="flexRadioDefault"]:checked').length > 0) {
        appendFilterData();
        getSubCatData();
    }
    else
    {
        appendFilterData();
        loadFilteredProducts(currentPage);
    }
    
});

// Infinite scroll
$(window).on('scroll', function() {
    if (!isLoading && currentPage < totalPages) {
        if ($(window).scrollTop() + $(window).height() >= $(document).height() - 100) {
            loadFilteredProducts(Number(currentPage) + Number(1));
        }
    }
});

    function appendFilterData()
    {
        let idData=[];
        let textData=[];
        let type=[];
        var append='';

        $('#selected_box_append').empty();
        //for sort
        let name = $('#sortid option:selected').data('name');
        let sortId=$('#sortid option:selected').val();
        console.log(sortId);
        if(name!='')
        {
            idData.push(sortId);
            textData.push(name);
            type.push('sort');

        }
let sliderFilter1 = $('.sliderFilter1').val();
let sliderFilter2 = $('.sliderFilter2').val();



	
    let rangeText = sliderFilter1 + ' - ' + sliderFilter2;

    // store min-max together
    idData.push(sliderFilter1 + '-' + sliderFilter2);
    textData.push(rangeText);
    type.push('rangeSlider');

				
        //for occasion
        
         $('.OccasionFilter:checked').each(function(){
        idData.push(parseInt($(this).val()));
        textData.push($(this).data('name'));  
        type.push('OccasionFilter');
        });
		$('.DeliveryFilter:checked').each(function () {
        idData.push(parseInt($(this).val()));
        textData.push($(this).data('name'));  
			type.push('DeliveryFilter');
    	});
		$('.FlavoursFilter:checked').each(function () {
        idData.push(parseInt($(this).val()));
        textData.push($(this).data('name'));  
			type.push('FlavoursFilter');
    	});
		$('.ColorsFilter:checked').each(function () {
        idData.push(parseInt($(this).val()));
        textData.push($(this).data('name'));  
			type.push('ColorsFilter');
    	});
		
		
	$('.PacksFilter:checked').each(function(){
		idData.push(parseInt($(this).val()));
        textData.push($(this).data('name'));  
			type.push('PacksFilter');
	});
	
	$('.PlantsFilter:checked').each(function(){
		idData.push(parseInt($(this).val()));
        textData.push($(this).data('name'));  
			type.push('plantFilter');
	});
		

	$('.VariantsFilter:checked').each(function(){
		idData.push(($(this).val()));
        textData.push($(this).data('name'));  
			type.push('VariantsFilter');
	});
	
	$('.TypesFilter:checked').each(function(){
			idData.push(($(this).val()));
        textData.push($(this).data('name'));  
			type.push('TypesFilter');
	});
        console.log('text',textData);
        $.each(textData,function(i,key){
            
        console.log(idData[i]);
        

        append += `
<div class="aa_filter_selected_box_listing">
    <div class="aa_filter_selected_box_name">${textData[i]}</div>
    <div class="aa_filter_selected_box_icon" onclick="removeFilter('${type[i]}', '${idData[i]}')">
        <svg width="12" height="12" viewBox="0 0 48 48">
            <g transform="matrix(1.5,0,0,1.5,-11.350001335144032,-12.300000667572025)">
                <path d="M32.5 33c.4.4.4 1 0 1.4-.2.2-.5.3-.7.3s-.5-.1-.7-.3L22.7 26l-8.4 8.4
                c-.2.2-.5.3-.7.3s-.5-.1-.7-.3c-.4-.4-.4-1 0-1.4l8.4-8.4-8.4-8.4c-.4-.4-.4-1 
                0-1.4s1-.4 1.4 0l8.4 8.4 8.4-8.4c.4-.4 1-.4 1.4 0s.4 1 0 1.4l-8.4 8.4z" 
                fill="#5C5C5C"></path>
            </g>
        </svg>
    </div>
</div>
`;
        });
        $('#selected_box_append').append(append);
    }

  function removeFilter(type, id) {
    console.log("Remove:", type, id);

    if (type === 'sort') {
        // Reset sort dropdown
        $('#sortid').val("");
    } 
    else if (type === 'rangeSlider') {
        // id will be something like "100-500"
        let parts = id.split('-');
        let min = parts[0];
        let max = parts[1];

			// Reset slider values (choose your own default values)
			$('.sliderFilter1').val('0');   // or min default
			$('.sliderFilter2').val('3999');   // or max default

			// If you use a UI slider plugin like jQuery UI / noUiSlider:
			// sliderInstance.set([minDefault, maxDefault]);
		
    }
    else {
        // Remove checkbox selections
        console.log(("." + type + "[value='" + id + "']"));
        $("." + type + "[value='" + id + "']").prop('checked', false);
    }

    getSubCatData(); // refresh the UI
}

	function clearAll()
	{
		//alert('yes');
    	$('input[type="checkbox"]').not('.subcat_filter').prop('checked', false);
		$('.sliderFilter1').val('0');   // or min default
		$('.sliderFilter2').val('3999');   // or max default
		$('#range1').html('0');
		$('#range2').html('3999');
		$('#sortid').val("");
		slideOne();
  		slideTwo();

		getSubCatData();
	}
</script>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css"/>
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
<script>
var swiper = new Swiper(".aa_sub_categories_listing_mainbox", {
    slidesPerView: "auto",
    spaceBetween: 10,
    freeMode: true,
    navigation: {
        nextEl: ".swiper-button-next",
        prevEl: ".swiper-button-prev",
    },
});

</script>
