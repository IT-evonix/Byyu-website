<script>
//   HOMEPAGE-DOWNLOADAPP-START
function downloadapp2() {
      var x = document.getElementById("downloadapp_box");
      if (x.className === "downloadapp_box") {
          x.className += " downloadapp_open";
      } else {
          x.className = "downloadapp_box";
      }
  }
//   HOMEPAGE-DOWNLOADAPP-START
</script>

<section class="header_menubox">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12" style="position: relative;">
                        <span onclick="mainmenu()" class="toggle_menu"><img loading="lazy" src="{{ENV('BUNNY_NET_URL')}}assets/images/toggle_menu.png?width=50&height=50" alt="toggle_menu" style="max-height:16px" class="img-fluid"></span>
                        <div class="menu_mainbox" id="menu_mainbox">
                            <span onclick="mainmenu()" class="toggle_menu toggle_menu_close"><img loading="lazy" src="{{ENV('BUNNY_NET_URL')}}assets/images/toggle_close.png?width=50&height=50" alt="toggle_menu" style="max-height:16px" class="img-fluid"></span>
                            <ul>
                                <li class="sub_menu_text">
                                    <a href="#">Flowers</a>
                                    <div class="sub_menubox">
                                        <div class="row">
                                            <div class="col-lg-3">
                                                <div class="submenu_list">
                                                    <div class="row">
                                                        <div class="col-lg-12 submenu_headig">By Occasion</div>
                                                        <div class="col-lg-12">                                                        
                                                            <a href="{{url('event-product-list/specialdays-'.Str::random(30).'1?category_id=category-5')}}">Birthday</a>
                                                            <a href="{{url('event-product-list/specialdays-'.Str::random(30).'2?category_id=category-5')}}">Anniversary</a>
                                                            <a href="{{url('event-product-list/specialdays-'.Str::random(30).'15?category_id=category-5')}}">Getwell Soon</a>
                                                            <a href="{{url('event-product-list/specialdays-'.Str::random(30).'40?category_id=category-5')}}">Condolence</a>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-lg-3">
                                                <div class="submenu_list">
                                                    <div class="row">
                                                        <div class="col-lg-12 submenu_headig">By Recipient</div>
                                                        <div class="col-lg-6">                                                        
                                                            <a href="{{url('product-gift-now?relationship_id=relationship-6')}}">Wife</a>
                                                            <a href="{{url('product-gift-now?relationship_id=relationship-5')}}">Husband</a>
                                                            <a href="{{url('product-gift-now?gender_id=gender-1')}}">Her</a>
                                                            <a href="{{url('product-gift-now?gender_id=gender-2')}}">Him</a>
                                                        </div>
                                                        <div class="col-lg-6">                                                        
                                                            <a href="{{url('product-gift-now?relationship_id=relationship-19')}}">Boyfriend</a>
                                                            <a href="{{url('product-gift-now?relationship_id=relationship-19')}}">Girlfriend</a>
                                                            <a href="{{url('product-gift-now?relationship_id=relationship-2')}}">Mother</a>
                                                            <a href="{{url('product-gift-now?relationship_id=relationship-1')}}">Father</a>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-lg-3">
                                                <div class="submenu_list">
                                                    <div class="row">
                                                        <div class="col-lg-12 submenu_headig">By Type</div>
                                                        <div class="col-lg-6">                                                        
                                                            <a href="{{url('product-list/flowers-5?subcategory_id=subcategory-23')}}">Roses</a>
                                                            <a href="{{url('product-list/flowers-5?subcategory_id=subcategory-27')}}">Carnations</a>
                                                            <a href="{{url('product-list/flowers-5?subcategory_id=subcategory-26')}}">Exotic</a>
                                                            <a href="{{url('product-list/flowers-5?subcategory_id=subcategory-11')}}">Lilies</a>
                                                            
                                                        </div>
                                                        <div class="col-lg-6">                                                        
                                                            <a href="{{url('product-list/flowers-5?subcategory_id=subcategory-24')}}">Orchids</a>
                                                            <a href="{{url('product-list/flowers-5?subcategory_id=subcategory-107')}}">Tulips</a>
                                                            <a href="{{url('product-list/flowers-5?subcategory_id=subcategory-25')}}">Mixed</a>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            
                                            <div class="col-lg-3"></div>
                                        </div>
                                        <div class="sub_menubox_cornerimg"><img loading="lazy" src="{{ENV('BUNNY_NET_URL')}}assets/images/sub_menubox_flower.png?width=300&height=300" class="img-fluid"></div>
                                    </div>
                                </li>
                                <li class="sub_menu_text">
                                    <a href="#">Cakes</a>
                                    <div class="sub_menubox">
                                        <div class="row">
                                            <div class="col-lg-3">
                                                <div class="submenu_list">
                                                    <div class="row">
                                                        <div class="col-lg-12 submenu_headig">By Occasion</div>
                                                        <div class="col-lg-12">                                                        
                                                            <a href="{{url('event-product-list/specialdays-'.Str::random(30).'1?category_id=category-8')}}">Birthday</a>
                                                            <a href="{{url('event-product-list/specialdays-'.Str::random(30).'2?category_id=category-8')}}">Anniversary</a>
                                                            <a href="{{url('event-product-list/specialdays-'.Str::random(30).'15?category_id=category-8')}}">Getwell Soon</a>
                                                            <a href="{{url('event-product-list/specialdays-'.Str::random(30).'40?category_id=category-8')}}">Condolence</a>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-lg-3">
                                                <div class="submenu_list">
                                                    <div class="row">
                                                        <div class="col-lg-12 submenu_headig">By Speciality</div>
                                                        <div class="col-lg-12">                                                        
                                                            <a href="{{url('search?search_text=icecream-cake&category_id=category-8')}}">Icecream Cake</a>
                                                            <a href="{{url('search?search_text=sugarfree-cake&category_id=category-8')}}">Sugarfree Cake</a>
                                                            <a href="{{url('search?search_text=egg-cake&category_id=category-8')}}">Egg Cake</a>
                                                            <a href="{{url('search?search_text=gluten-free-cake&category_id=category-8')}}">Gluten Free Cake</a>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-lg-3">
                                                <div class="submenu_list">
                                                    <div class="row">
                                                        <div class="col-lg-12 submenu_headig">By Type</div>
                                                        <div class="col-lg-12">                                                        
                                                            <a href="{{url('search?search_text=cup-cakes&category_id=category-8')}}">Cup Cakes</a>
                                                            <a href="{{url('search?search_text=photo-cakes&category_id=category-8')}}">Photo Cakes</a>
                                                            <a href="{{url('search?search_text=eggless-cakes&category_id=category-8')}}">Eggless cakes</a>
                                                            <a href="{{url('search?search_text=half-kg-cakes&category_id=category-8')}}">Half Kg Cakes</a>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-lg-3">
                                                <div class="submenu_list" style="background-image: none;">
                                                    <div class="row">
                                                        <div class="col-lg-12 submenu_headig">By Flavor</div>
                                                        <div class="col-lg-12">                                                        
                                                            <a href="{{url('search?search_text=chocolate&category_id=category-8')}}">Chocolate</a>
                                                            <a href="{{url('search?search_text=black-forest&category_id=category-8')}}">Blackforest</a>
                                                            <a href="{{url('search?search_text=red-valvet&category_id=category-8')}}">Red Valvet</a>
                                                            <a href="{{url('search?search_text=mango&category_id=category-8')}}">Mango</a>
                                                            <a href="{{url('search?search_text=cheesecake&category_id=category-8')}}">Cheesecake</a>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-lg-3"></div>
                                        </div>
                                        <div class="sub_menubox_cornerimg"><img loading="lazy" src="{{ENV('BUNNY_NET_URL')}}assets/images/sub_menubox_cake.png?width=300&height=300" class="img-fluid"></div>
                                    </div>
                                </li>
                                <li class="sub_menu_text">
                                    <a href="#">Combo</a>
                                    <div class="sub_menubox">
                                        <div class="row">
                                            <div class="col-lg-3">
                                                <div class="submenu_list">
                                                    <div class="row">
                                                        <div class="col-lg-12 submenu_headig">Flowers</div>
                                                        <div class="col-lg-12">                                                        
                                                            <a href="{{url('product-list/combos-20?subcategory_id=subcategory-55#slide8')}}">Flowers & Cake</a>
                                                            <a href="{{url('product-list/combos-20?subcategory_id=subcategory-56#slide8')}}">Flowers & Chocolate</a>
                                                            <a href="{{url('product-list/combos-20?subcategory_id=subcategory-75#slide8')}}">Flowers & Perfumes</a>
                                                            <a href="{{url('product-list/combos-20?subcategory_id=subcategory-59#slide8')}}">Flowers & Dry fruit</a>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-lg-3">
                                                <div class="submenu_list">
                                                    <div class="row">
                                                        <div class="col-lg-12 submenu_headig">Chocolate</div>
                                                        <div class="col-lg-12">                                                        
                                                            <a href="{{url('product-list/combos-20?subcategory_id=subcategory-104#slide8')}}">Chocolate & Fruit</a>
                                                            <a href="{{url('product-list/combos-20?subcategory_id=subcategory-105#slide8')}}">Chocolate & Perfume</a>
                                                            <a href="{{url('product-list/combos-20?subcategory_id=subcategory-106#slide8')}}">Chocolate & Cake</a>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            
                                        </div>
                                        <div class="sub_menubox_cornerimg"><img loading="lazy" src="{{ENV('BUNNY_NET_URL')}}assets/images/sub_menubox_combo.png?width=300&height=300" class="img-fluid"></div>
                                    </div>
                                </li>
                                <li class="sub_menu_text">
                                    <a href="#">Birthday</a>
                                    <div class="sub_menubox">
                                        <div class="row">
                                            <div class="col-lg-3">
                                                <div class="submenu_list">
                                                    <div class="row">
                                                        <div class="col-lg-12 submenu_headig">Gift Type</div>
                                                        <div class="col-lg-12">                                                        
                                                            <a href="{{url('event-product-list/specialdays-'.Str::random(30).'1?category_id=category-5')}}">Birthday Flower</a>
                                                            <a href="{{url('event-product-list/specialdays-'.Str::random(30).'1?category_id=category-8')}}">Birthday Cake</a>
                                                            <a href="{{url('event-product-list/specialdays-'.Str::random(30).'1?category_id=category-7')}}">Birthday Chocolate</a>
                                                            <a href="{{url('event-product-list/specialdays-'.Str::random(30).'1?category_id=category-18')}}">Birthday Plant</a>
                                                            <a href="{{url('event-product-list/specialdays-'.Str::random(30).'1?category_id=category-77')}}">Gift Hampers</a>
                                                            <a href="{{url('event-product-list/specialdays-'.Str::random(30).'1?category_id=category-86')}}">Perfumes</a>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-lg-3">
                                                <div class="submenu_list">
                                                    <div class="row">
                                                        <div class="col-lg-12 submenu_headig">Bundle of Joy</div>
                                                        <div class="col-lg-12">                                                        
                                                            <a href="{{url('product-list/combos-20#slide8')}}">Birthday Combos</a>
                                                            <a href="{{url('product-list/combos-20?subcategory_id=subcategory-55#slide8')}}">Flower and Cakes</a>
                                                            <a href="{{url('product-list/combos-20?subcategory_id=subcategory-56#slide8')}}">Flower and Chocolate</a>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-lg-3">
                                                <div class="submenu_list">
                                                    <div class="row">
                                                        <div class="col-lg-12 submenu_headig">Birthday Cakes</div>
                                                        <div class="col-lg-6">                                                        
                                                            <a href="{{url('event-product-list/specialdays-'.Str::random(30).'1?category_id=category-8')}}">All</a>
                                                            <a href="{{url('search?search_text=chocolate&category_id=category-8')}}">Chocolate</a>
                                                            <a href="{{url('search?search_text=black-forest&category_id=category-8')}}">Blackforest</a>
                                                            <a href="{{url('search?search_text=red-valvet&category_id=category-8')}}">Red Valvet</a>
                                                            <a href="{{url('search?search_text=mango&category_id=category-8')}}">Mango</a>
                                                        </div>
                                                        <div class="col-lg-6">                                                        
                                                            <a href="{{url('search?search_text=cheesecake&category_id=category-8')}}">Cheesecake</a>
                                                            <a href="{{url('search?search_text=cup-cakes&category_id=category-8')}}">Cup Cakes</a>
                                                            <a href="{{url('search?search_text=photo-cakes&category_id=category-8')}}">Photo Cakes</a>
                                                            <a href="{{url('search?search_text=eggless-cakes&category_id=category-8')}}">Eggless cakes</a>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-lg-3">
                                                <div class="submenu_list" style="background-image: none;">
                                                    <div class="row">
                                                        <div class="col-lg-12 submenu_headig">Recipient</div>
                                                        <div class="col-lg-6">                                                        
                                                            <a href="{{url('product-gift-now?relationship_id=relationship-6&occasion_id=occasion-1')}}">Wife</a>
                                                            <a href="{{url('product-gift-now?relationship_id=relationship-5&occasion_id=occasion-1')}}">Husband</a>
                                                            <a href="{{url('product-gift-now?gender_id=gender-1&occasion_id=occasion-1')}}">Her</a>
                                                            <a href="{{url('product-gift-now?gender_id=gender-2&occasion_id=occasion-1')}}">Him</a>
                                                        </div>
                                                        <div class="col-lg-6">                                                        
                                                            <a href="{{url('product-gift-now?relationship_id=relationship-19&occasion_id=occasion-1')}}">Boyfriend</a>
                                                            <a href="{{url('product-gift-now?relationship_id=relationship-19&occasion_id=occasion-1')}}">Girlfriend</a>
                                                            <a href="{{url('product-gift-now?relationship_id=relationship-2&occasion_id=occasion-1')}}">Mother</a>
                                                            <a href="{{url('product-gift-now?relationship_id=relationship-1&occasion_id=occasion-1')}}">Father</a>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="sub_menubox_cornerimg"><img loading="lazy" src="{{ENV('BUNNY_NET_URL')}}assets/images/sub_menubox_birthday.png?width=300&height=300" class="img-fluid"></div>
                                    </div>
                                </li>
                                <li class="sub_menu_text">
                                    <a href="#">Anniversary</a>
                                    <div class="sub_menubox">
                                        <div class="row">
                                            <div class="col-lg-3">
                                                <div class="submenu_list">
                                                    <div class="row">
                                                        <div class="col-lg-12 submenu_headig">Gift Type</div>
                                                        <div class="col-lg-12">                                                        
                                                            <a href="{{url('event-product-list/specialdays-'.Str::random(30).'2?category_id=category-5')}}">Anniversary Flower</a>
                                                            <a href="{{url('event-product-list/specialdays-'.Str::random(30).'2?category_id=category-8')}}">Anniversary Cake </a>
                                                            <a href="{{url('event-product-list/specialdays-'.Str::random(30).'2?category_id=category-7')}}">Anniversary Chocolate</a>
                                                            <a href="{{url('event-product-list/specialdays-'.Str::random(30).'2?category_id=category-18')}}">Anniversary Plant</a>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-lg-3">
                                                <div class="submenu_list">
                                                    <div class="row">
                                                        <div class="col-lg-12 submenu_headig">Bundle of Joy</div>
                                                        <div class="col-lg-12">                                                        
                                                            <a href="{{url('product-list/combos-20#slide8')}}">Combos</a>
                                                            <a href="{{url('product-list/combos-20?subcategory_id=subcategory-55#slide8')}}">Flower and Cakes</a>
                                                            <a href="{{url('product-list/combos-20?subcategory_id=subcategory-56#slide8')}}">Flower and Chocolate</a>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                             <div class="col-lg-4">
                                                <div class="submenu_list" style="background-image: none;">
                                                    <div class="row">
                                                        <div class="col-lg-12 submenu_headig">Anniversary Cake</div>
                                                        <div class="col-lg-6">                                                        
                                                            <a href="{{url('event-product-list/specialdays-'.Str::random(30).'2?category_id=category-8')}}">All</a>
                                                            <a href="{{url('search?search_text=chocolate&category_id=category-8')}}">Chocolate</a>
                                                            <a href="{{url('search?search_text=black-forest&category_id=category-8')}}">Blackforest</a>
                                                            <a href="{{url('search?search_text=red-valvet&category_id=category-8')}}">Red Valvet</a>
                                                            <a href="{{url('search?search_text=mango&category_id=category-8')}}">Mango</a>
                                                        </div>
                                                        <div class="col-lg-6">                                                        
                                                            <a href="{{url('search?search_text=cheesecake&category_id=category-8')}}">Cheesecake</a>
                                                            <a href="{{url('search?search_text=cup-cakes&category_id=category-8')}}">Cup Cakes</a>
                                                            <a href="{{url('search?search_text=photo-cakes&category_id=category-8')}}">Photo Cakes</a>
                                                            <a href="{{url('search?search_text=eggless-cakes&category_id=category-8')}}">Eggless cakes</a>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="sub_menubox_cornerimg"><img loading="lazy" src="{{ENV('BUNNY_NET_URL')}}assets/images/sub_menubox_anniversary.png?width=300&height=300" class="img-fluid"></div>
                                    </div>
                                </li>
                                
                                <li class="sub_menu_text">
                                    <a href="#">Explore Gifts</a>
                                    <div class="sub_menubox">
                                        <div class="row">
                                            <div class="col-lg-3">
                                                <div class="submenu_list">
                                                    <div class="row">
                                                        <div class="col-lg-12 submenu_headig">Food Gifts</div>
                                                        <div class="col-lg-12">                                                        
                                                            <a href="{{url('product-list/chocolates-7')}}">Chocolate</a>
                                                            <a href="{{url('product-list/dry-fruits-17')}}">Dry Fruit</a>
                                                            <a href="{{url('product-list/dry-fruits-17?subcategory_id=subcategory-47')}}">Dates</a>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-lg-3">
                                                <div class="submenu_list">
                                                    <div class="row">
                                                        <div class="col-lg-12 submenu_headig">Plants</div>
                                                        <div class="col-lg-12">                                                        
                                                            <a href="{{url('search?search_text=indoor-plants')}}">Indoor Plants</a>
                                                            <a href="{{url('search?search_text=flowering-plants')}}">Flowering Plants</a>
                                                            <a href="{{url('search?search_text=bamboo')}}">Bamboo</a>
                                                            <a href="{{url('search?search_text=bonsai-plants')}}">Bonsai Plants</a>
                                                            <a href="{{url('search?search_text=dish-garden')}}">Dish Garden</a>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-lg-3">
                                                <div class="submenu_list">
                                                    <div class="row">
                                                        <div class="col-lg-12 submenu_headig">Perfume</div>
                                                        <div class="col-lg-12">                                                        
                                                            <a href="{{url('search?search_text=air-freshner')}}">Air Freshner</a>
                                                            <a href="{{url('search?search_text=men\'s-perfume')}}">Men's Perfume</a>
                                                            <a href="{{url('search?search_text=women\'s-perfume')}}">Women's Perfume</a>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-lg-3">
                                                <div class="submenu_list" style="background-image: none;">
                                                    <div class="row">
                                                        <div class="col-lg-12 submenu_headig">Candles</div>
                                                        <div class="col-lg-12">                                                        
                                                            <a href="{{url('product-list/candles-84#slide9')}}">Scented Candles</a>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="sub_menubox_cornerimg"><img loading="lazy" src="{{ENV('BUNNY_NET_URL')}}assets/images/sub_menubox_combo.png?width=300&height=300" class="img-fluid"></div>
                                    </div>
                                </li>
                            </ul>
                        </div>                        
                    </div>
                </div>
            </div>
</section>
<div class="downloadapp_box" id="downloadapp_box">
                            <div class="downloadapp_heading" onclick="downloadapp2()">Download App</div>
                            <div class="downloadapp_buttonbox">
                                <div class="downloadapp_closebtn" onclick="downloadapp2()">x</div>
                                <a href="https://play.google.com/store/apps/details?id=com.byyu" target="_blank">
                                    <!-- <img loading="lazy" src="https://byyu.b-cdn.net/images/other_images/playstore_icon.png" class="img-fluid"> -->
                                    <img loading="lazy" src="{{ENV('BUNNY_NET_URL')}}assets/images/playstore_icon.png?height=58" class="img-fluid" alt="playstore icon1">
                                </a>
                                <a href="https://apps.apple.com/us/app/byyu-gifts-flowers-cakes/id6474729123" target="_blank">
                                    <img loading="lazy" src="{{ENV('BUNNY_NET_URL')}}assets/images/appstore_icon.png?height=58" class="img-fluid" alt="appstore icon1">
                                </a>
                                
                            </div>
                            
</div>