<!-- Footer start -->
@include('includes.left-side-popup')

 @php
    use GuzzleHttp\Client;
    use GuzzleHttp\Exception\RequestException;

    $data = [];
    $loggedInUser = session()->get('userdata', []);

    try {
    $client = new Client(['timeout' => 20]);
    $nodeappUrl = env('NODE_APP_NEW_URL'); // Replace with your API Base URL

    $response = $client->post($nodeappUrl . 'oneapifirst', [
    'json' => [
    'user_id' => $loggedInUser['id'] ?? '',
    'platform'=>'web'
    ]
    ]);

    if ($response->getStatusCode() === 200) {
    $data = json_decode($response->getBody()->getContents(), true);
    }
    } catch (RequestException $e) {
    $errorMessage = $e->getMessage();
    \Log::error('API Request Error: ' . $errorMessage);
    } catch (\Exception $e) {
    $errorMessage = $e->getMessage();
    \Log::error('API General Error: ' . $errorMessage);
    }
	$searchfilterss = [];
	try {
	$client = new Client();
	$response = $client->get($nodeappUrl . 'searchfilters', [
	'query' => [ // :white_check_mark: use query for GET
	'user_id' => '',
	]
	]);
	if ($response->getStatusCode() === 200) {
	$searchfilterss = json_decode($response->getBody()->getContents(), true);
	$searchfilters=$searchfilterss['data'];
	}
	} catch (RequestException $e) {
	\Log::error('API Request Error: ' . $e->getMessage());
	} catch (\Exception $e) {
	\Log::error('API General Error: ' . $e->getMessage());
	}

    $filltercatgory = [];
	try {
	$client = new Client();
	$response = $client->post($nodeappUrl . 'filltercatgory', [
	'query' => [ // :white_check_mark: use query for GET
	'user_id' => '',
	]
	]);
	if ($response->getStatusCode() === 200) {
	$filltercatgorys = json_decode($response->getBody()->getContents(), true);
	$filltercatgory=$filltercatgorys['data'];
	}
	} catch (RequestException $e) {
	\Log::error('API Request Error: ' . $e->getMessage());
	} catch (\Exception $e) {
	\Log::error('API General Error: ' . $e->getMessage());
	}

	@endphp


<footer>
    <div class="footer_firstbox">
        <div class="footer_logo">
            <a href="{{ENV('APP_URL')}}"><img src="{{ asset('assets/images/home/footer-logo.webp') }}" alt="Logo" class="img-fluid"></a>
        </div>
        <div class="footer_contact_list_box">
            <div class="footer_contact_listing">
                <div>
                    <svg width="18" height="18" x="0" y="0" viewBox="0 0 125 125">
                        <g transform="matrix(1.17,0,0,1.17,-10.625000486373892,-10.368979911804182)">
                            <path
                                d="M105.182 97.82H19.818A10.477 10.477 0 0 1 9.353 87.354v-52.72a10.477 10.477 0 0 1 10.465-10.466h85.364a10.477 10.477 0 0 1 10.465 10.466v52.72a10.477 10.477 0 0 1-10.465 10.466zM19.818 28.168a6.472 6.472 0 0 0-6.465 6.466v52.72a6.472 6.472 0 0 0 6.465 6.466h85.364a6.472 6.472 0 0 0 6.465-6.466v-52.72a6.472 6.472 0 0 0-6.465-6.466z"
                                fill="#ffffff" opacity="1" data-original="#000000"></path>
                            <path
                                d="M62.5 72.764a2 2 0 0 1-1.324-.5l-48.2-42.548 2.647-3L62.5 68.1l46.879-41.379 2.647 3-48.2 42.548a1.994 1.994 0 0 1-1.326.495z"
                                fill="#ffffff" opacity="1" data-original="#000000"></path>
                            <path
                                d="m11.888 91.54 32.38-36.895 3.009 2.64-32.38 36.894zM77.825 57.247l3.008-2.64L113.214 91.5l-3.008 2.64z"
                                fill="#ffffff" opacity="1" data-original="#000000"></path>
                        </g>
                    </svg>
                </div>
                <div>
                    <a href="mailto:contact@byyu.com" target="_blank">contact@byyu.com</a>
                </div>
            </div>
            <div class="footer_contact_listing">
                <div>
                    <svg width="18" height="18" x="0" y="0" viewBox="0 0 52 52">
                        <g>
                            <path
                                d="M26 0C11.663 0 0 11.663 0 26c0 4.891 1.359 9.639 3.937 13.762C2.91 43.36 1.055 50.166 1.035 50.237a.996.996 0 0 0 .27.981c.263.253.643.343.989.237l10.306-3.17A25.936 25.936 0 0 0 26 52c14.337 0 26-11.663 26-26S40.337 0 26 0zm0 50a23.94 23.94 0 0 1-12.731-3.651 1 1 0 0 0-.825-.108l-8.999 2.77a991.452 991.452 0 0 1 2.538-9.13c.08-.278.035-.578-.122-.821A23.907 23.907 0 0 1 2 26C2 12.767 12.767 2 26 2s24 10.767 24 24-10.767 24-24 24z"
                                fill="#ffffff" opacity="1" data-original="#000000" class=""></path>
                            <path
                                d="M42.985 32.126c-1.846-1.025-3.418-2.053-4.565-2.803-.876-.572-1.509-.985-1.973-1.218-1.297-.647-2.28-.19-2.654.188a1 1 0 0 0-.125.152c-1.347 2.021-3.106 3.954-3.621 4.058-.595-.093-3.38-1.676-6.148-3.981-2.826-2.355-4.604-4.61-4.865-6.146C20.847 20.51 21.5 19.336 21.5 18c0-1.377-3.212-7.126-3.793-7.707-.583-.582-1.896-.673-3.903-.273a1.01 1.01 0 0 0-.511.273c-.243.243-5.929 6.04-3.227 13.066 2.966 7.711 10.579 16.674 20.285 18.13 1.103.165 2.137.247 3.105.247 5.71 0 9.08-2.873 10.029-8.572a.996.996 0 0 0-.5-1.038zm-12.337 7.385c-10.264-1.539-16.729-11.708-18.715-16.87-1.97-5.12 1.663-9.685 2.575-10.717.742-.126 1.523-.179 1.849-.128.681.947 3.039 5.402 3.143 6.204 0 .525-.171 1.256-2.207 3.293A.996.996 0 0 0 17 22c0 5.236 11.044 12.5 13 12.5 1.701 0 3.919-2.859 5.182-4.722a.949.949 0 0 1 .371.116c.36.181.984.588 1.773 1.104 1.042.681 2.426 1.585 4.06 2.522-.742 3.57-2.816 7.181-10.738 5.991z"
                                fill="#ffffff" opacity="1" data-original="#000000" class=""></path>
                        </g>
                    </svg>
                </div>
                <div>
                    <a href="https://wa.me/971523487661" target="_blank">+971526002611</a>
                </div>
            </div>
            <div class="footer_contact_listing">
                <div>
                    <svg width="18" height="18" x="0" y="0" viewBox="0 0 64 64">
                        <g>
                            <path
                                d="M58.042 46.769c-.044-.055-8.385-7.942-8.439-7.997a5.915 5.915 0 0 0-8.145.983c-4.268 5.352-13.935-4.636-17.745-11.071-2.008-4.475.801-6.219 1.04-6.436 3.34-3.117 2.209-6.593 1.098-8.05l-7.628-8.673C13.358.651 7.096 8.787 6.227 10.29c-7.296 11.39 11.71 31.565 13.22 33.178.818 1 22.082 22.2 33.388 15.109 1.466-.787 9.93-6.747 5.207-11.808zm-.634 3.833c-.393 2.63-4.173 5.408-5.596 6.256C41.666 62.903 22.139 43.35 20.94 42.135c-.287-.301-19.562-20.48-13.034-30.76.897-1.388 3.803-5.055 6.454-5.355a2.896 2.896 0 0 1 2.414.882l7.525 8.555c.2.27 1.852 2.695-.852 5.274-1.522 1.04-3.703 4.127-1.522 8.847a30.031 30.031 0 0 0 2.973 4.282 32.342 32.342 0 0 0 9.3 8.35c4.581 2.325 7.743.26 8.838-1.223 2.685-2.606 5.044-.87 5.246-.715l8.302 7.867a2.91 2.91 0 0 1 .824 2.464z"
                                fill="#ffffff" opacity="1" data-original="#000000"></path>
                        </g>
                    </svg>
                </div>
                <div>
                    <a href="tel:">800 byyu</a>
                </div>
            </div>
        </div>
    </div>
    <div class="footer_secondbox">
        <h4 class="footer_heaingbox">Quick Links</h4>
        <div class="footer_quick_link_mainbox">
            <div class="footer_quick_link_listing">
                <ul>
                    <li><a href="{{ENV('APP_URL')}}">Home</a></li>
                    <li><a href="{{ url('/privacypolicy') }}">Privacy Policy</a></li>
                    <li><a href="{{ url('/termsconditions') }}">Terms & conditions</a></li>
                    <li><a href="{{ url('/faq') }}">FAQ</a></li>
                    <li><a href="{{ url('/contact-us') }}">Contact Us</a></li>
                    <li><a href="{{ url('/blog/') }}">Blog</a></li>
                    <!-- <li><a href="">Corporate Gifts</a></li>
                    <li><a href="">Blog</a></li> -->
                </ul>
            </div>
        </div>
    </div>
    <div class="footer_thirdbox">
        <h4 class="footer_heaingbox">Download App</h4>
        <div class="play_app_store_btn_box">
            <div class="play_store_btn">
                <a href="https://play.google.com/store/apps/details?id=com.byyu&hl=en_IN" target="_blank">
                    <img src="{{ asset('assets/images/home/Play-store.webp') }}" alt="Play store icon"
                        class="img-fluid">
                </a>
            </div>
            <div class="app_store_btn">
                <a href="https://apps.apple.com/in/app/byyu-gifts-flowers-cakes/id6474729123" target="_blank">
                    <img src="{{ asset('assets/images/home/App-store.webp') }}" alt="App store icon" class="img-fluid">
                </a>
            </div>
        </div>
        <div class="footer_social_listing_mainbox">
            <ul>
                <li><a href="https://www.facebook.com/people/byyuae/61552755963187/" target="_blank">
                        <svg width="20" height="20" x="0" y="0" viewBox="0 0 49.652 49.652">
                            <g>
                                <path
                                    d="M24.826 0C11.137 0 0 11.137 0 24.826c0 13.688 11.137 24.826 24.826 24.826 13.688 0 24.826-11.138 24.826-24.826C49.652 11.137 38.516 0 24.826 0zM31 25.7h-4.039v14.396h-5.985V25.7h-2.845v-5.088h2.845v-3.291c0-2.357 1.12-6.04 6.04-6.04l4.435.017v4.939h-3.219c-.524 0-1.269.262-1.269 1.386v2.99h4.56z"
                                    fill="#e6d5c3" opacity="1" data-original="#000000"></path>
                            </g>
                        </svg>
                    </a></li>
                <li><a href="https://x.com/byyu_com" target="_blank">
                        <svg width="20" height="20" x="0" y="0" viewBox="0 0 1227 1227">
                            <g>
                                <path
                                    d="M613.5 0C274.685 0 0 274.685 0 613.5S274.685 1227 613.5 1227 1227 952.315 1227 613.5 952.315 0 613.5 0z"
                                    fill="#e6d5c3" opacity="1" data-original="#000000" class=""></path>
                                <path fill="#8b4a26"
                                    d="m680.617 557.98 262.632-305.288h-62.235L652.97 517.77 470.833 252.692H260.759l275.427 400.844-275.427 320.142h62.239l240.82-279.931 192.35 279.931h210.074L680.601 557.98zM345.423 299.545h95.595l440.024 629.411h-95.595z"
                                    opacity="1" data-original="#ffffff" class=""></path>
                            </g>
                        </svg>
                    </a></li>
                <li><a href="https://www.linkedin.com/company/thebyyu/about/" target="_blank">
                        <svg width="20" height="20" x="0" y="0" viewBox="0 0 152 152">
                            <g>
                                <g data-name="Layer 2">
                                    <path
                                        d="M76 0a76 76 0 1 0 76 76A76 76 0 0 0 76 0zM56.66 111.43a2.57 2.57 0 0 1-2.57 2.57H43.17a2.56 2.56 0 0 1-2.57-2.57V65.64a2.57 2.57 0 0 1 2.57-2.57h10.92a2.57 2.57 0 0 1 2.57 2.57zm-8-52.67A10.38 10.38 0 1 1 59 48.37a10.38 10.38 0 0 1-10.37 10.39zm65.12 52.88a2.36 2.36 0 0 1-2.36 2.36H99.67a2.36 2.36 0 0 1-2.36-2.36V90.16c0-3.21.93-14-8.38-14-7.22 0-8.69 7.42-9 10.75v24.78a2.36 2.36 0 0 1-2.34 2.31H66.25a2.35 2.35 0 0 1-2.36-2.36v-46.2a2.36 2.36 0 0 1 2.36-2.37h11.34A2.37 2.37 0 0 1 80 65.44v4c2.68-4 6.66-7.13 15.13-7.13 18.78 0 18.67 17.54 18.67 27.17z"
                                        data-name="10.linkedin" fill="#e6d5c3" opacity="1" data-original="#000000">
                                    </path>
                                </g>
                            </g>
                        </svg>
                    </a></li>
                <li><a href="https://wa.me/971523487661" target="_blank">
                        <svg width="20" height="20" x="0" y="0" viewBox="0 0 512 512">
                            <g>
                                <path
                                    d="M256 0C114.637 0 0 114.637 0 256s114.637 256 256 256 256-114.637 256-256S397.363 0 256 0zm5.426 405.05c-.004 0 .004 0 0 0h-.063c-25.644-.01-50.843-6.44-73.222-18.644l-81.223 21.301 21.738-79.375c-13.41-23.227-20.465-49.578-20.453-76.574.035-84.453 68.77-153.16 153.223-153.16 40.984.015 79.457 15.968 108.383 44.918 28.93 28.953 44.851 67.437 44.836 108.363-.036 84.457-68.778 153.172-153.22 153.172zm0 0"
                                    fill="#e6d5c3" opacity="1" data-original="#000000" class=""></path>
                                <path
                                    d="M261.477 124.469c-70.247 0-127.375 57.105-127.407 127.3-.007 24.055 6.727 47.481 19.473 67.75l3.027 4.817-12.867 46.98 48.2-12.64 4.652 2.758c19.55 11.601 41.965 17.738 64.816 17.746h.05c70.192 0 127.321-57.11 127.352-127.309.012-34.02-13.222-66.004-37.265-90.066-24.043-24.063-56.02-37.325-90.031-37.336zm74.906 182.035c-3.192 8.937-18.485 17.098-25.84 18.2-6.598.983-14.941 1.394-24.113-1.517-5.563-1.765-12.692-4.12-21.828-8.062-38.403-16.578-63.485-55.234-65.399-57.79-1.914-2.554-15.633-20.753-15.633-39.593 0-18.836 9.89-28.097 13.399-31.926 3.511-3.832 7.66-4.789 10.21-4.789 2.551 0 5.106.024 7.337.133 2.351.117 5.507-.894 8.613 6.57 3.191 7.665 10.848 26.5 11.805 28.415.957 1.917 1.593 4.152.32 6.707-1.277 2.554-5.52 8.066-9.57 13.09-1.7 2.105-3.914 3.98-1.68 7.812 2.23 3.828 9.918 16.363 21.297 26.512 14.625 13.039 26.96 17.078 30.789 18.996 3.824 1.914 6.058 1.593 8.293-.957 2.23-2.555 9.57-11.176 12.12-15.008 2.552-3.832 5.106-3.192 8.614-1.914 3.512 1.273 22.332 10.535 26.16 12.449 3.828 1.918 6.38 2.875 7.336 4.473.961 1.597.961 9.258-2.23 18.199zm0 0"
                                    fill="#e6d5c3" opacity="1" data-original="#000000" class=""></path>
                            </g>
                        </svg>
                    </a></li>
                <li><a href="https://www.instagram.com/byyu.ae/" target="_blank">
                        <svg width="20" height="20" x="0" y="0" viewBox="0 0 512 512">
                            <g>
                                <path
                                    d="M305 256c0 27.063-21.938 49-49 49s-49-21.938-49-49 21.938-49 49-49 49 21.938 49 49zm0 0"
                                    fill="#e6d5c3" opacity="1" data-original="#000000"></path>
                                <path
                                    d="M370.594 169.305a45.546 45.546 0 0 0-10.996-16.903 45.514 45.514 0 0 0-16.903-10.996c-5.18-2.011-12.96-4.406-27.293-5.058-15.504-.707-20.152-.86-59.402-.86-39.254 0-43.902.149-59.402.856-14.332.656-22.118 3.05-27.293 5.062a45.483 45.483 0 0 0-16.903 10.996 45.572 45.572 0 0 0-11 16.903c-2.011 5.18-4.406 12.965-5.058 27.297-.707 15.5-.86 20.148-.86 59.402 0 39.25.153 43.898.86 59.402.652 14.332 3.047 22.114 5.058 27.293a45.563 45.563 0 0 0 10.996 16.903 45.514 45.514 0 0 0 16.903 10.996c5.18 2.015 12.965 4.41 27.297 5.062 15.5.707 20.144.856 59.398.856 39.258 0 43.906-.149 59.402-.856 14.332-.652 22.118-3.047 27.297-5.062a48.68 48.68 0 0 0 27.899-27.899c2.011-5.18 4.406-12.96 5.062-27.293.707-15.504.856-20.152.856-59.402 0-39.254-.149-43.902-.856-59.402-.652-14.332-3.047-22.118-5.062-27.297zM256 331.485c-41.691 0-75.488-33.794-75.488-75.485s33.797-75.484 75.488-75.484c41.688 0 75.484 33.793 75.484 75.484S297.688 331.484 256 331.484zm78.469-136.313c-9.742 0-17.64-7.899-17.64-17.64s7.898-17.641 17.64-17.641 17.64 7.898 17.64 17.64c-.004 9.742-7.898 17.64-17.64 17.64zm0 0"
                                    fill="#e6d5c3" opacity="1" data-original="#000000"></path>
                                <path
                                    d="M256 0C114.637 0 0 114.637 0 256s114.637 256 256 256 256-114.637 256-256S397.363 0 256 0zm146.113 316.605c-.71 15.649-3.199 26.333-6.832 35.684a75.164 75.164 0 0 1-42.992 42.992c-9.348 3.633-20.035 6.117-35.68 6.832-15.675.715-20.683.887-60.605.887-39.926 0-44.93-.172-60.61-.887-15.644-.715-26.331-3.199-35.68-6.832a72.018 72.018 0 0 1-26.038-16.957 72.044 72.044 0 0 1-16.953-26.035c-3.633-9.348-6.121-20.035-6.832-35.68-.723-15.68-.891-20.687-.891-60.609s.168-44.93.887-60.605c.71-15.649 3.195-26.332 6.828-35.684a72.013 72.013 0 0 1 16.96-26.035 72.003 72.003 0 0 1 26.036-16.957c9.352-3.633 20.035-6.117 35.684-6.832C211.07 109.172 216.078 109 256 109s44.93.172 60.605.89c15.649.712 26.332 3.196 35.684 6.825a72.061 72.061 0 0 1 26.04 16.96 72.027 72.027 0 0 1 16.952 26.036c3.637 9.352 6.121 20.035 6.836 35.684.715 15.675.883 20.683.883 60.605s-.168 44.93-.887 60.605zm0 0"
                                    fill="#e6d5c3" opacity="1" data-original="#000000"></path>
                            </g>
                        </svg>
                    </a></li>
                <li><a href="https://www.tiktok.com/notfound" target="_blank">
                        <svg width="20" height="20" x="0" y="0" viewBox="0 0 152 152">
                            <g>
                                <g data-name="Layer 2">
                                    <path
                                        d="M76 0a76 76 0 1 0 76 76A76 76 0 0 0 76 0zm34.26 67.53c-6.78.75-12.59-1.93-18.4-5.35 0 .56.17 17.92-.12 26.2-.29 8.51-3.33 16-10 21.59-14.14 11.87-34.21 5.46-39-12.69-2.6-9.89-.34-18.8 7.42-25.85 4.37-4 9.76-5.78 15.54-6.52 1.24-.16 2.49-.23 3.83-.35V78c-1.7.42-3.42.79-5.11 1.29A23 23 0 0 0 61 80.58a11 11 0 0 0-4 17 12 12 0 0 0 11.47 4.84c4.37-.53 7.11-3.28 8.73-7.23a25 25 0 0 0 1.43-9.76c-.06-16.32-.06-32.63-.09-48.95a4.5 4.5 0 0 1 .07-.5h13.05c1.46 10.92 7 17.84 18.6 18.82z"
                                        data-name="77.TikTok" fill="#e6d5c3" opacity="1" data-original="#000000"></path>
                                </g>
                            </g>
                        </svg>
                    </a></li>
            </ul>
        </div>
		
        <div class="footer_payment_listing_mainbox">
            <ul>
                <li><a>
                        <img src="{{ asset('assets/images/footer_applepay_icon.png') }}" alt="Payment icon"
                            class="img-fluid" loading="lazy">
                    </a></li>
                <li><a>
                        <img src="{{ asset('assets/images/footer_mastercard_icon.png') }}" alt="Payment icon"
                            class="img-fluid" loading="lazy">
                    </a></li>
                <li><a>
                        <img src="{{ asset('assets/images/footer_visa_icon.png') }}" alt="Payment icon"
                            class="img-fluid" loading="lazy">
                    </a></li>
                <li><a>
                        <img src="{{ asset('assets/images/footer_american_icon.png') }}"alt="Payment icon"
                            class="img-fluid" loading="lazy">
                    </a></li>
                <li><a style="padding: 1px 0px 4px 0px;">
                        <img src="{{ asset('assets/images/careem.webp') }}" style="max-height: 30px;max-width: 40px;" alt="Payment icon"
                            class="img-fluid" loading="lazy">
                    </a></li>
                <li><a style="padding: 2px 3px 4px 3px;">
                        <img src="{{ asset('assets/images/tabby.webp') }}" style="max-height: 20px;max-width: 50px;" alt="Payment icon"
                            class="img-fluid" loading="lazy">
                    </a></li>    
            </ul>
        </div>
    </div>
</footer>
<!-- Footer ends  -->
<!-- Hamberger Menu content start -->
 <div class="my_hamberger_mainbox">
    <div class="offcanvas offcanvas-start" tabindex="-1" id="offcanvasExample" aria-labelledby="offcanvasExampleLabel">
        <div class="offcanvas-header">
            <h5 class="offcanvas-title" id="offcanvasExampleLabel">Explore</h5>
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>
        <div class="offcanvas-body">
            <div class="hamberger_search_box">
                <form method="get" action="{{url('search')}}">
                    <div class="hamberger_search_group">
                        <input class="form-control" type="text" name="search_text" id="search_text" placeholder="Search for flowers , cakes , gifts and more">
                        <button type="submit" class="hamberger_search_btn">
                            <svg width="15" height="15" x="0" y="0" viewBox="0 0 511.902 511.902"><g>
                                <path d="M506.806 481.731 368.551 343.474c-.008-.008-.008-.02 0-.027a207.04 207.04 0 0 0 48.903-124.34C423.403 95.262 324.852-4.427 200.948.152 91.809 4.283 4.283 91.809.152 200.948-4.426 324.853 95.264 423.404 219.11 417.451a207.055 207.055 0 0 0 124.335-48.902.021.021 0 0 1 .028 0l138.258 138.257c6.978 6.87 18.205 6.783 25.075-.195 6.795-6.902 6.795-17.979 0-24.88zM39.969 249.076c-13.611-60.757 4.168-120.719 46.279-162.829s102.071-59.89 162.83-46.278c57.484 12.882 115.769 71.162 128.652 128.64 13.619 60.764-4.162 120.733-46.275 162.846s-102.085 59.894-162.849 46.273c-57.478-12.884-115.755-71.173-128.637-128.652z" fill="#3a1e14" opacity="1" data-original="#000000"></path></g>
                            </svg>
                        </button>
                    </div>
                </form>
            </div>
            <div class="hamberger_occation_box">
                <a class="hamberger_occation_listing" onclick="hambergerOffcanvasTwo()">
                    <div class="hamberger_occation_img">
                        <img src="{{ asset('assets/images/home/hamberger-image-1.webp') }}" alt="Occation image" class="img-fluid">
                    </div>
                    <div class="hamberger_occation_ovrlay"></div>
                    <div class="hamberger_occation_content">
                        Celebrate
                    </div>
                </a>
                <a onclick="hambergerOffcanvas()" class="hamberger_occation_listing">
                    <div class="hamberger_occation_img">
                        <img src="{{ asset('assets/images/home/hamberger-image-2.webp') }}" alt="Occation image" class="img-fluid">
                    </div>
                    <div class="hamberger_occation_ovrlay"></div>
                    <div class="hamberger_occation_content">
                        Recipients
                    </div>
                </a>
                <!--a href="{{url('product-delivery-now')}}" class="hamberger_occation_listing"-->
					<a href="{{url('product-list/category_id-0/0/0/ExpressDelivery-1')}}" class="hamberger_occation_listing">
                    <div class="hamberger_occation_img">
                        <img src="{{ asset('assets/images/home/hamberger-image-3.webp') }}" alt="Occation image" class="img-fluid">
                    </div>
                    <div class="hamberger_occation_ovrlay"></div>
                    <div class="hamberger_occation_content">
                        Express Delivery
                    </div>
                </a>
            </div>
            <div class="hamberger_combos_box">
				@foreach($filltercatgory as $fillters)
                <a href="javascript:void(0);" class="hamberger_combos_listing"  onclick="hambergerOffcanvasThree('{{ $fillters['id'] }}')">
                    <div class="hamberger_combos_name">{{$fillters['name']}}</div>
                    <div class="hamberger_combos_icon">
                        <img src="{{ ENV('BUNNY_NET_URL') }}{{ $fillters['image'] }}" alt="{{$fillters['name']}}" class="img-fluid">
                    </div>
                </a>
				@endforeach
            </div>
            <div class="hamberger_reminder_box">
                <a href="{{ url('/coming-soon') }}" class="hamberger_reminder_listing">
                    <div class="hamberger_reminder_img">
                        <img src="{{ asset('assets/images/home/reminder-1.webp') }}" alt="Reminder image" class="img-fluid">
                    </div>
                    <div class="hamberger_reminder_overlay"></div>
                    <div class="hamberger_reminder_content">
                        Corporate Gifts
                    </div>
                </a>
				@if(session()->has('userdata'))
				
                <!--<a href="{{url('login')}}" class="hamberger_reminder_listing">-->
                  <a href="{{ route('specialday') }}" class="hamberger_reminder_listing">
                    <div class="hamberger_reminder_img">
                        <img src="{{ asset('assets/images/home/reminder-2.webp') }}" alt="Reminder image" class="img-fluid">
                    </div>
                    <div class="hamberger_reminder_overlay"></div>
                    <div class="hamberger_reminder_content">
                        Add as Reminder
                    </div>
                </a>
				@else
				 <a href="{{url('login')}}" class="hamberger_reminder_listing">
                    <div class="hamberger_reminder_img">
                        <img src="{{ asset('assets/images/home/reminder-2.webp') }}" alt="Reminder image" class="img-fluid">
                    </div>
                    <div class="hamberger_reminder_overlay"></div>
                    <div class="hamberger_reminder_content">
                        Add as Reminder
                    </div>
                </a>
				
				@endif
            </div>
        </div>
    </div>
    <div class="offcanvus_recipient_mainbox" id="offcanvus_recipient_mainbox_id">
        <div class="offcanvas-header">
            <h5 class="offcanvas-title" id="offcanvasExampleLabel">Recipients</h5>
            <div class="recepient_back_icon" onclick="hambergerOffcanvas()">
                <svg width="25" height="25" x="0" y="0" viewBox="0 0 32 32"><g>
                    <path fill="#3A1E14" fill-rule="evenodd" d="M6.299 16.701a1 1 0 0 1 0-1.414l7.07-7.07a1 1 0 0 1 1.415 1.413L9.42 14.994h15.574a1 1 0 1 1 0 2H9.42l5.364 5.364a1 1 0 0 1-1.414 1.415z" clip-rule="evenodd" opacity="1" data-original="#000000" class=""></path></g>
                </svg>
            </div>
        </div>
        <div class="offcanvas-body">
            <div class="hamberger_range_box">
                <div class="hamberger_wrapper">
                    <div class="hamberger_wrapper_name">Age</div>
                    <div class="hamberger_container">
                        <div class="slider-track"></div>
                        <input type="range" min="0" max="100" value="30" id="slider-1" oninput="slideOne()">
                        <input type="range" min="0" max="100" value="70" id="slider-2" oninput="slideTwo()">
                    </div>
                    <div class="values">
                        <span id="range1">
                        0
                        </span>
                        <span> &dash; </span>
                        <span id="range2">
                        100
                        </span>
                        <span>Years</span>
                    </div>
                </div>
            </div>
            <div class="hamberger_parent_filters_box">
				
                
				@foreach($searchfilters['search_relationship'] as $search_relationship)
				<a href="{{url('product-gift-now')}}?relationship=relationship-{{$search_relationship['id']}}" class="hamberger_parent_filters_listing">
                    <div class="hamberger_parent_filters_icon">
                        <img src="{{ENV('ADMIN_APP_URL')}}{{$search_relationship['icon']}}" alt="{{$search_relationship['relationship_name']}}" class="img-fluid">
                    </div>
                    <div class="hamberger_parent_filters_name">
                        {{$search_relationship['relationship_name']}}
                    </div>
                </a>
				@endforeach
            </div>
        </div>
    </div>
	<div class="offcanvus_recipient_mainbox offcanvus_celebrate_mainbox" id="offcanvus_celebrate_mainbox_id">
        <div class="offcanvas-header">
            <h5 class="offcanvas-title" id="offcanvasExampleLabel">Celebrate</h5>
            <div class="recepient_back_icon" onclick="hambergerOffcanvasTwo()">
                <svg width="25" height="25" x="0" y="0" viewBox="0 0 32 32"><g>
                    <path fill="#3A1E14" fill-rule="evenodd" d="M6.299 16.701a1 1 0 0 1 0-1.414l7.07-7.07a1 1 0 0 1 1.415 1.413L9.42 14.994h15.574a1 1 0 1 1 0 2H9.42l5.364 5.364a1 1 0 0 1-1.414 1.415z" clip-rule="evenodd" opacity="1" data-original="#000000" class=""></path></g>
                </svg>
            </div>
        </div>
        <div class="offcanvas-body">
            <div class="hamberger_parent_filters_box">
				
				@foreach($data['eventsoccasion'] as $events)
                <a href="{{url('event-product-list/specialdays-'.Str::random(30).$events['id'])}}" class="hamberger_parent_filters_listing">
                    <div class="hamberger_parent_filters_icon">
                    <img src="{{ENV('BUNNY_NET_URL')}}{{$events['event_image']}}?height=60" alt="{{$events['event_name']}}" class="img-fluid">
                    </div>
                    <div class="hamberger_parent_filters_name">{{$events['event_name']}}</div>
                </a>
				@endforeach
				
             </div>
        </div>
    </div>
	 
	 

	 <!-- Example category boxes (one per category) -->
	 @foreach($filltercatgory as $fillters)
	 <div class="offcanvus_recipient_mainbox offcanvus_recipient_combos_mainbox"
		  id="{{ $fillters['id'] }}">
		 <div class="offcanvas-header">
            <h5 class="offcanvas-title" id="offcanvasExampleLabel">{{ $fillters['name'] }}</h5>
            <div class="recepient_back_icon" onclick="hambergerOffcanvasThree('{{ $fillters['id'] }}')">
                <svg width="25" height="25" x="0" y="0" viewBox="0 0 32 32"><g>
                    <path fill="#3A1E14" fill-rule="evenodd" d="M6.299 16.701a1 1 0 0 1 0-1.414l7.07-7.07a1 1 0 0 1 1.415 1.413L9.42 14.994h15.574a1 1 0 1 1 0 2H9.42l5.364 5.364a1 1 0 0 1-1.414 1.415z" clip-rule="evenodd" opacity="1" data-original="#000000" class=""></path></g>
                </svg>
            </div>
        </div>
		 <div class="offcanvas-body">
            <div class="hamberger_combos_box hamberger_combos_box_body">
			   @foreach($fillters['categoryList'] as $category)

    @php
       
        $category_slug = \Str::slug($category['title'], '-') . '-' . $category['cat_id'];

        if ($category['parent'] == 0) {
            
            $subcategory_url = url('product-list/' . $category_slug);
        } else {
            
            $parent = collect($fillters['categoryList'])->firstWhere('cat_id', $category['parent']);

            if ($parent) {
                $parent_slug = \Str::slug($parent['title'], '-') . '-' . $parent['cat_id'];
                $subcategory_url = url('product-list/' . $parent_slug . '/' . $category_slug);
            } else {
               
                $subcategory_url = url('product-list/' . $category_slug);
            }
        }
    @endphp

    <a href="{{ $subcategory_url }}" class="hamberger_combos_listing">
        <div class="hamberger_combos_name">{{ $category['title'] }}</div>
        <div class="hamberger_combos_icon">
            <img src="{{ ENV('BUNNY_NET_URL') }}{{ $category['image'] }}?height=60"
                 alt="{{ $category['title'] }}" class="img-fluid">
        </div>
    </a>

@endforeach
            </div>
        </div>
	 </div>
	 @endforeach
	 
	 
	
 </div>
 <!-- Back to top code start  -->
<div id="backToTop" role="button" aria-label="Back to top">
  <svg width="45" height="45" x="0" y="0" viewBox="0 0 32 32">
    <circle r="16" cx="16" cy="16" fill="#ffffff" shape="circle" transform="matrix(0.51,0,0,0.51,7.84,7.84)"></circle>
    <g transform="matrix(1,0,0,1,0,0)"><path d="M16 2a14 14 0 1 0 14 14A14.015 14.015 0 0 0 16 2zm6.707 17.707a1 1 0 0 1-1.414 0L16 14.414l-5.293 5.293a1 1 0 0 1-1.414-1.414l6-6a1 1 0 0 1 1.414 0l6 6a1 1 0 0 1 0 1.414z" data-name="22 top" fill="#8b4a26" opacity="1" data-original="#000000" class=""></path></g>
</svg>
</div>
<script>
  const backToTop = document.getElementById('backToTop');

  window.addEventListener('scroll', () => {
    backToTop.classList.toggle('show', window.scrollY > 300);
  });

  backToTop.addEventListener('click', () => {
    window.scrollTo({
      top: 0,
      behavior: 'smooth'
    });
  });
</script>

<!-- Back to top code ends  -->
<script>
function hambergerOffcanvas() {
  const box = document.getElementById('offcanvus_recipient_mainbox_id');
  box.classList.toggle('hamberger_active');

  // If box is now active, enable outside click close
  if (box.classList.contains('hamberger_active')) {
    document.addEventListener('click', outsideClickHandler);
  } else {
    document.removeEventListener('click', outsideClickHandler);
  }

  function outsideClickHandler(event) {
    // If click is outside the offcanvas and not on the trigger
    if (!box.contains(event.target) && !event.target.closest('.hamberger_occation_listing')) {
      box.classList.remove('hamberger_active');
      document.removeEventListener('click', outsideClickHandler);
    }
  }
}
</script>
<script>
function hambergerOffcanvasTwo() {
  const box = document.getElementById('offcanvus_celebrate_mainbox_id');
  box.classList.toggle('hamberger_active');

  // Add or remove listener depending on state
  if (box.classList.contains('hamberger_active')) {
    document.addEventListener('click', handleOutsideClick);
  } else {
    document.removeEventListener('click', handleOutsideClick);
  }

  function handleOutsideClick(e) {
    // If clicked outside the box
    if (!box.contains(e.target) && !e.target.closest('[onclick="hambergerOffcanvasTwo()"]')) {
      box.classList.remove('hamberger_active');
      document.removeEventListener('click', handleOutsideClick);
    }
  }
}
</script>

<script>
function hambergerOffcanvasThree(catId) {
  const activeBox = document.getElementById(catId);

  // If the clicked box is already active, close it
  if (activeBox.classList.contains('hamberger_active')) {
    activeBox.classList.remove('hamberger_active');
    document.removeEventListener('click', handleOutsideClick);
    return;
  }

  // Close all boxes first
  document.querySelectorAll('.offcanvus_recipient_mainbox').forEach(box => {
    box.classList.remove('hamberger_active');
  });

  // Open the clicked one
  activeBox.classList.add('hamberger_active');

  // Add outside click handler
  document.addEventListener('click', handleOutsideClick);

  function handleOutsideClick(e) {
    if (!activeBox.contains(e.target) && !e.target.closest('.hamberger_combos_listing')) {
      activeBox.classList.remove('hamberger_active');
      document.removeEventListener('click', handleOutsideClick);
    }
  }
}
</script>


<script>
    window.onload = function () {
  slideOne();
  slideTwo();
};
let sliderOne = document.getElementById("slider-1");
let sliderTwo = document.getElementById("slider-2");
let displayValOne = document.getElementById("range1");
let displayValTwo = document.getElementById("range2");
let minGap = 0;
let sliderTrack = document.querySelector(".slider-track");
let sliderMaxValue = document.getElementById("slider-1").max;
function slideOne() {
  if (parseInt(sliderTwo.value) - parseInt(sliderOne.value) <= minGap) {
    sliderOne.value = parseInt(sliderTwo.value) - minGap;
  }
  displayValOne.textContent = sliderOne.value;
  fillColor();
}
function slideTwo() {
  if (parseInt(sliderTwo.value) - parseInt(sliderOne.value) <= minGap) {
    sliderTwo.value = parseInt(sliderOne.value) + minGap;
  }
  displayValTwo.textContent = sliderTwo.value;
  fillColor();
}
function fillColor() {
  percent1 = (sliderOne.value / sliderMaxValue) * 100;
  percent2 = (sliderTwo.value / sliderMaxValue) * 100;
  sliderTrack.style.background = `linear-gradient(to right, #EFDED4 ${percent1}% , #8B4A26 ${percent1}% , #8B4A26 ${percent2}%, #EFDED4 ${percent2}%)`;
}
</script>


</script>
<!-- Hamberger Menu content start -->

<script type="text/javascript">
var app_url = "{{ENV('APP_URL')}}";
var node_app_url = "{{ENV('NODE_APP_URL')}}";
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"
    integrity="sha384-kenU1KFdBIe4zVF0s0G1M5b4hcpxyD9F7jL+jjXkk+Q2h455rYXK/7HAuoJl+0I4" crossorigin="anonymous">
</script>
<link rel="stylesheet" href="{{ENV('APP_URL')}}assets/js/product_slider/owl.carousel.min.css">
<script src="{{ENV('APP_URL')}}assets/js/product_slider/jquery-1.12.4.min.js"></script>
<script src="{{ENV('APP_URL')}}assets/js/product_slider/owl.carousel.min.js"></script>
<script src="{{ENV('APP_URL')}}assets/js/allcommon-script.js"></script>
<script defer src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>

$(function(){
  var $banner = $('.owl-carousel_homebanner');
  $banner.on('initialized.owl.carousel', function(){
    console.log('owl initialized');
    $(this).addClass('is-ready');
  });
  $banner.owlCarousel({
    autoplay: true,
    center: true,
    loop: true,
    nav: false,
    dots: false,
    navigationText: false,
    responsive: {
      0:    { items: 1 },
      600:  { items: 1 },
      1200: { items: 1 },
      1300: { items: 1 }
    }
  });
});

$('.owl-carousel_flower').owlCarousel({
    autoplay: false,
    center: true,
    loop: true,
    nav: true,
    dots: false,
    items: 5,
    navigationText: false,
    responsive: {
        1300: {
            items: 5
        }
    }
});

$('.owl-carousel_similar').owlCarousel({
    autoplay: false,
    center: false,
    loop: true,
    nav: true,
    dots: false,
    items: 5,
    navigationText: false,
    responsive: {
        0: {
            items: 2
        },
        600: {
            items: 3
        },
        1200: {
            items: 5
        },
        1300: {
            items: 5
        }
    }
});

$('.owl-carousel_frequent').owlCarousel({
    autoplay: false,
    center: false,
    loop: true,
    nav: true,
    dots: false,
    items: 6,
    navigationText: false,
    responsive: {
        0: {
            items: 2
        },
        600: {
            items: 3
        },
        1200: {
            items: 5
        },
        1300: {
            items: 5
        }
    }
});

$('.owl-carousel_catlist').owlCarousel({
    autoplay: false,
    center: false,
    loop: false,
    rewind: true,
    nav: true,
    dots: false,
    items: 6,
    navigationText: false,
    URLhashListener: true,
    autoplayHoverPause: true,
    startPosition: 'URLHash',
    responsive: {
        0: {
            items: 3
        },
        600: {
            items: 3
        },
        1200: {
            items: 8
        },
        1300: {
            items: 8
        }
    }
});

$('.owl-home_occasion').owlCarousel({
    autoplay: false,
    center: false,
    loop: true,
    nav: true,
    margin: 10,
    dots: false,
    items: 5,
    navigationText: false,
    responsive: {
        0: {
            items: 4,
            margin: 10,
            center:true
        },
        576: {
            items: 2
        },
        768: {
            items: 3
        },
        992: {
            items: 4
        },
        1200: {
            items: 5
        }
    },
    navText: ["<img src='assets/images/home/left-arrow.svg' alt='left-arrow'>",
        "<img src='assets/images/home/right-arrow.svg' alt='right-arrow'>"
    ]
});

$('.owl-home_product_listing').owlCarousel({
    autoplay: false,
    center: false,
    loop: true,
    nav: true,
    margin: 40,
    dots: false,
    items: 5,
    navigationText: false,
    responsive: {
        0: {
            items: 2,
            center: true,
            margin: 20,
        },
        576: {
            items: 2,
            margin: 20
        },
        768: {
            items: 3,
            margin: 20
        },
        992: {
            items: 4,
            margin: 30
        },
        1200: {
            items: 5,
            margin: 30
        }
    },
    navText: [
        '<img src="{{ asset('assets/images/home/left-arrow.svg') }}" alt="Prev">',
        '<img src="{{ asset('assets/images/home/right-arrow.svg') }}" alt="Next">'
    ]
});

$('.owl-home_testimonials').owlCarousel({
    autoplay: false,
    center: false,
    loop: true,
    nav: false,
    margin: 10,
    dots: true,
    items: 4,
    navigationText: false,
    responsive: {
        0: {
            items: 1
        },
        576: {
            items: 2
        },
        768: {
            items: 2
        },
        992: {
            items: 3
        },
        1200: {
            items: 4
        }
    }
});

$('.owl-home_offers').owlCarousel({
    autoplay: true,
    center: false,
    loop: true,
    nav: false,
    autoplaySpeed: 3000,
    margin: 25,
    dots: false,
    items: 3,
    navigationText: false,
    responsive: {
        0: {
            items: 1
        },
        576: {
            items: 2
        },
        768: {
            items: 2
        },
        992: {
            items: 3
        },
        1200: {
            items: 3
        }
    }
    // navText: ["<img src='assets/images/home/offer-left.svg'>",
    //     "<img src='assets/images/home/offer-right.svg'>"
    // ]
});



$('.owl-page_product_list').owlCarousel({
    autoplay: false,
    center: false,
    loop: true,
    nav: true,
    margin: 50,
    dots: false,
    navigationText: false,
    responsive: {
        0: {
            items: 3,
            center: true
        },
        576: {
            items: 4
        },
        768: {
            items: 5
        },
        992: {
            items: 7
        },
        1200: {
            items: 7
        }
    },
    navText: [
        '<img src="{{ asset('assets/images/home/left-arrow.svg') }}" alt="Prev">',
        '<img src="{{ asset('assets/images/home/right-arrow.svg') }}" alt="Next">'
    ]
});


$('.gobtn').on('click', function() {
    console.log('click');
    var searchtext = $(".search_text").val();
    searchtext = searchtext.replace(/\s+/g, '-').toLowerCase();
    window.location = app_url + 'search?search_text=' + searchtext;
});
</script>
<script>
(function() {
    const showCardsConfig = [{
            width: 1400,
            show: 5
        },
        {
            width: 1200,
            show: 5
        },
        {
            width: 992,
            show: 4
        },
        {
            width: 768,
            show: 3
        },
        {
            width: 576,
            show: 2
        },
        {
            width: 441,
            show: 2
        },
        {
            width: 360,
            show: 2
        }
    ];

    const container = document.getElementById('categoriesMainbox');
    const readMoreBtn = document.getElementById('categoriesReadMore');
    let expanded = false;

    if (!container) return;

    function getCards() {
        return Array.from(container.querySelectorAll('.categories_listing'));
    }

    function getVisibleCount() {
        const w = window.innerWidth;
        for (let cfg of showCardsConfig)
            if (w >= cfg.width) return cfg.show;
        return 1;
    }

    // Improved max-height calculation based on actual rows
    function computeAndSetMaxHeight() {
        const cards = getCards();
        if (!cards.length) {
            container.style.maxHeight = '0px';
            return;
        }

        // only consider visible (not .hidden) cards
        const visibleCards = cards.filter(c => !c.classList.contains('hidden'));
        if (!visibleCards.length) {
            container.style.maxHeight = '0px';
            return;
        }

        const style = getComputedStyle(container);
        const gap = parseFloat(style.gap) || 0;

        // Group cards by their top offset (row)
        const rows = new Map();
        visibleCards.forEach(card => {
            const top = Math.round(card.getBoundingClientRect().top);
            if (!rows.has(top)) rows.set(top, []);
            rows.get(top).push(card);
        });

        // Compute total height by summing tallest card in each row
        let total = 0;
        Array.from(rows.keys()).sort((a, b) => a - b).forEach((top) => {
            const rowCards = rows.get(top);
            let maxRowHeight = 0;

            rowCards.forEach(el => {
                const rect = el.getBoundingClientRect();
                const cs = getComputedStyle(el);
                const marginTop = parseFloat(cs.marginTop) || 0;
                const marginBottom = parseFloat(cs.marginBottom) || 0;
                const fullHeight = rect.height + marginTop + marginBottom;
                if (fullHeight > maxRowHeight) maxRowHeight = fullHeight;
            });

            total += maxRowHeight;
        });

        // Add gaps between rows
        const rowCount = rows.size;
        const gapsTotal = Math.max(0, rowCount - 1) * gap;

        // Set max-height with small buffer
        const finalHeight = Math.ceil(total + gapsTotal + 2);
        container.style.maxHeight = finalHeight + 'px';
    }

    function updateLayout() {
        const cards = getCards();
        const showCount = Math.min(getVisibleCount(), cards.length);

        // When collapsed: visible items = showCount; when expanded: all items visible
        const visibleCount = expanded ? cards.length : showCount;

        // toggle hidden class based on collapsed/expanded state
        cards.forEach((card, i) => card.classList.toggle('hidden', !expanded && i >= showCount));

        // toggle button visibility
        if (cards.length > showCount) {
            readMoreBtn && (readMoreBtn.style.display = 'flex');
        } else {
            readMoreBtn && (readMoreBtn.style.display = 'none');
        }

        // compute and set max-height
        setTimeout(computeAndSetMaxHeight, 40);
    }

    function toggleExpand() {
        expanded = !expanded;
        readMoreBtn.classList.toggle('expanded', expanded);
        updateLayout();
    }

    // Recompute when images load
    function watchImages() {
        container.querySelectorAll('img').forEach(img => {
            if (!img.complete) {
                img.addEventListener('load', () => setTimeout(updateLayout, 40), {
                    once: true
                });
            }
        });
    }

    // Events
    readMoreBtn && readMoreBtn.addEventListener('click', toggleExpand);
    window.addEventListener('resize', updateLayout);

    // ResizeObserver for dynamic layout changes
    if ('ResizeObserver' in window) {
        const ro = new ResizeObserver(() => setTimeout(updateLayout, 30));
        ro.observe(container);
    }

    // Init after DOM + images
    if (document.readyState === 'complete') {
        updateLayout();
        watchImages();
    } else {
        window.addEventListener('load', () => {
            updateLayout();
            watchImages();
        });
        document.addEventListener('DOMContentLoaded', () => {
            updateLayout();
            watchImages();
        });
    }
})();
</script>
<script>
const links = document.querySelectorAll(".header_menubox nav ul li a");

links.forEach((link, index) => {
    link.addEventListener("mouseenter", () => {
        // Hide ::after for current link
        link.classList.add("no-separator");
        // Hide ::after for previous link
        if (links[index - 1]) links[index - 1].classList.add("no-separator");
    });

    link.addEventListener("mouseleave", () => {
        // Restore both separators
        link.classList.remove("no-separator");
        if (links[index - 1]) links[index - 1].classList.remove("no-separator");
    });
});
</script>


{{-- CSRF Token for AJAX requests --}}
<meta name="csrf-token" content="{{ csrf_token() }}">

<!-- BUY-NOW-CART-POPUP-START -->
<script>
// Cart functionality
let cart = [];

// Load existing cart data on page load
document.addEventListener('DOMContentLoaded', function() {
    console.log('Page loaded, initializing cart...');
    loadExistingCartData();
    
    // Also trigger cart display update after a short delay to ensure DOM is ready
    setTimeout(function() {
        console.log('Triggering cart display update...');
        updateCartDisplay();
    }, 1000);
});

function cart_btn() {
     if (window.location.pathname.indexOf('product-details') !== -1 && window.suppressCartPopupOnProductDetails) {
        // Reset the flag so manual opens from header/X still work
        window.suppressCartPopupOnProductDetails = false;
        return;
    }

    var x = document.getElementById("cart_mainbox");
    if (x.className === "cart_mainbox") {
        x.className += " cart_mainbox_open";
        // Fetch fresh cart data when popup opens
        loadCartDataForPopup();
    } else {
        x.className = "cart_mainbox";
    }
}

function sendViewCartGAEvent(cartData) {
    if (typeof gtag !== "function") {
        console.warn("gtag not loaded yet!");
        return;
    }

    gtag("event", "view_cart", {
        currency: "AED", 
         debug_mode: true, // set true if testing in DebugView
   
        value: cartData.reduce((sum, i) => sum + (i.price * i.quantity), 0),
        items: cartData.map(item => ({
            item_id: item.id,
            item_name: item.name,
            price: item.price,
            quantity: item.quantity
        }))
             
    });

    console.log("GA view_cart event sent:", cartData);
}

function loadCartDataForPopup() {
    console.log('Loading fresh cart data for popup...');
    
    @if(session()->has('userdata'))
        // For logged-in users, fetch fresh data from API
        const userId = '{{ session("userdata.id") }}';
        const apiUrl = 'https://www.byyu.com/admin/api/show_cart';
        
        console.log('Fetching fresh cart data for user:', userId);
        
        // Show loading state
        updateCartDisplayWithLoading();
        
        fetch(apiUrl, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({
                user_id: userId,
                device_id: ''
            })
        })
        .then(response => {
            console.log('Fresh cart API response status:', response.status);
            return response.json();
        })
        .then(data => {
            console.log('Fresh cart API response data:', data);
            console.log('API response structure:', {
                status: data.status,
                hasData: !!data.data,
                dataType: typeof data.data,
                dataKeys: data.data ? Object.keys(data.data) : 'no data',
                hasDataData: !!(data.data && data.data.data),
                dataDataType: data.data && data.data.data ? typeof data.data.data : 'no data.data',
                isArray: data.data && data.data.data ? Array.isArray(data.data.data) : false,
                arrayLength: data.data && data.data.data ? data.data.data.length : 0
            });
            
            // Check different possible response structures - based on console logs
            let cartItems = null;
            
            if ((data.status === 1 || data.status === "1") && data.data) {
                // Store API total_items for accurate count
                if (data.data.total_items) {
                    window.lastApiTotalItems = data.data.total_items;
                    console.log('Stored API total_items:', data.data.total_items);
                }
                
                // Based on console logs: cart items are in data.data.data array
                if (data.data.data && Array.isArray(data.data.data)) {
                    cartItems = data.data.data;
                    console.log('Found cart items in data.data.data (from console logs):', cartItems);
                } else if (Array.isArray(data.data)) {
                    cartItems = data.data;
                    console.log('Found cart items in data.data:', cartItems);
                } else if (data.data.cart && Array.isArray(data.data.cart)) {
                    cartItems = data.data.cart;
                    console.log('Found cart items in data.data.cart:', cartItems);
                } else {
                    console.log('No array found in expected locations');
                    console.log('Available keys in data.data:', Object.keys(data.data || {}));
                    console.log('Full data.data:', data.data);
                }
            }
            
            if (cartItems && cartItems.length > 0) {
                console.log('Processing cart items:', cartItems);
                console.log('Total items to process:', cartItems.length);
                
                cart = cartItems.map(item => {
                    console.log('Processing item:', {
                        product_name: item.product_name,
                        varient_id: item.varient_id,
                        product_id: item.product_id,
                        cart_qty: item.cart_qty,
                        qty: item.qty,
                        price: item.price,
                        product_image: item.product_image
                    });
                    
                    // Match CartController logic exactly
                    let imageUrl = item.product_image || '';
                    if (!imageUrl) {
                        imageUrl = '';
                    }
                    
                    return {
                        id: item.varient_id || item.product_id,
                        name: item.product_name || 'Unknown Product',
                        price: parseFloat(item.price || 0),
                        image: '{{ env("BUNNY_NET_URL") }}' + imageUrl,
                        quantity: parseInt(item.qty || item.cart_qty || 1) // Match CartController: qty first
                    };
                });
                
                console.log('Fresh cart loaded successfully:', cart);
                console.log('Cart items count:', cart.length);
                console.log('First cart item details:', cart.length > 0 ? cart[0] : 'No items');
                sendViewCartGAEvent(cart);
                updateCartDisplay();
            } else {
                console.log('No valid cart data found in fresh fetch');
                console.log('Raw API response:', data);
                cart = [];
                updateCartDisplay();
            }
        })
        .catch(error => {
            console.error('Error fetching fresh cart data:', error);
            cart = [];
            updateCartDisplay();
        });
    @else
        // For guest users, try to get cart data from backend first, then localStorage
        console.log('Loading guest cart data for popup');
        
        // First try to get guest cart from backend/session
        fetch('https://www.byyu.com/guest/cart/show', {
            method: 'GET',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        })
        .then(response => response.json())
        .then(data => {
            console.log('Guest cart from backend for popup:', data);
            if (data.status === 1 && data.cart && Array.isArray(data.cart)) {
                cart = data.cart.map(item => {
                    // Handle image URL - add CDN prefix if not already present
                    let imageUrl = item.product_image || '';
                    if (imageUrl && !imageUrl.startsWith('http')) {
                        imageUrl = '{{ env("BUNNY_NET_URL") }}' + imageUrl;
                    }
                    console.log('Processing cart item image:', {
                        original: item.product_image,
                        processed: imageUrl
                    });
                    
                    return {
                        id: item.product_id || item.varient_id,
                        name: item.product_name || 'Unknown Product',
                        price: parseFloat(item.product_price || item.price || 0),
                        image: imageUrl,
                        quantity: parseInt(item.qty || item.quantity || 1)
                    };
                });
                console.log('Guest cart loaded from backend for popup:', cart);
                console.log('Guest cart items count:', cart.length);
                // Also save to localStorage for consistency
                localStorage.setItem('guest_cart', JSON.stringify(cart));
                 sendViewCartGAEvent(cart)
                updateCartDisplay();
            } else {
                // Fallback to localStorage
                const guestCart = localStorage.getItem('guest_cart');
                if (guestCart) {
                    try {
                        cart = JSON.parse(guestCart);
                        console.log('Guest cart loaded from localStorage for popup:', cart);
                        console.log('Guest cart items count:', cart.length);
                        updateCartDisplay();
                    } catch (e) {
                        console.error('Error parsing guest cart from localStorage:', e);
                        cart = [];
                        sendViewCartGAEvent(cart)
                        updateCartDisplay();
                    }
                } else {
                    console.log('No guest cart found for popup');
                    cart = [];
                    updateCartDisplay();
                }
            }
        })
        .catch(error => {
            console.error('Error fetching guest cart from backend for popup:', error);
            // Fallback to localStorage
            const guestCart = localStorage.getItem('guest_cart');
            if (guestCart) {
                try {
                    cart = JSON.parse(guestCart);
                    console.log('Guest cart loaded from localStorage for popup (fallback):', cart);
                    console.log('Guest cart items count:', cart.length);
                    updateCartDisplay();
                } catch (e) {
                    console.error('Error parsing guest cart from localStorage:', e);
                    cart = [];
                    updateCartDisplay();
                }
            } else {
                console.log('No guest cart found for popup');
                cart = [];
                updateCartDisplay();
            }
        });
    @endif
}

function updateCartDisplayWithLoading() {
    const cartItemsContainer = document.getElementById('cart-items');
   // const cartCountElement = document.getElementById('cart-count');
    const cartTotalElement = document.getElementById('cart-total');
    
   // if (cartCountElement) cartCountElement.textContent = '...';
    if (cartTotalElement) cartTotalElement.textContent = '...';
    
    if (cartItemsContainer) {
        cartItemsContainer.innerHTML = `
            <div class="row align-items-center mb-4">
                <div class="col-lg-12 text-center">
                    <p>Loading cart...</p>
                </div>
            </div>
        `;
    }
}

function loadExistingCartData() {
    @if(session()->has('userdata'))
        // For logged-in users, fetch from API
        const userId = '{{ session("userdata.id") }}';
        const apiUrl = 'https://www.byyu.com/admin/api/show_cart';
        
        console.log('Loading cart for logged-in user:', userId);
        console.log('API URL:', apiUrl);
        
        fetch(apiUrl, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({
                user_id: userId,
                device_id: ''
            })
        })
        .then(response => {
            console.log('Cart API response status:', response.status);
            return response.json();
        })
        .then(data => {
            console.log('Cart API response data:', data);
            
            // Based on console logs: cart items are in data.data.data array
            if ((data.status === 1 || data.status === "1") && data.data && data.data.data && Array.isArray(data.data.data)) {
                // Store API total_items for accurate count
                if (data.data.total_items) {
                    window.lastApiTotalItems = data.data.total_items;
                    console.log('Stored API total_items:', data.data.total_items);
                }
                
                console.log('Processing cart items from API:', data.data.data);
                console.log('Total items to process:', data.data.data.length);
                
                cart = data.data.data.map(item => {
                    console.log('Processing cart item:', {
                        product_name: item.product_name,
                        varient_id: item.varient_id,
                        product_id: item.product_id,
                        cart_qty: item.cart_qty,
                        qty: item.qty,
                        price: item.price,
                        product_image: item.product_image
                    });
                    
                    // Match CartController logic exactly
                    let imageUrl = item.product_image || '';
                    if (!imageUrl) {
                        imageUrl = '';
                    }
                    
                    return {
                        id: item.varient_id || item.product_id,
                        name: item.product_name || 'Unknown Product',
                        price: parseFloat(item.price || 0),
                        image: '{{ env("BUNNY_NET_URL") }}' + imageUrl,
                        quantity: parseInt(item.qty || item.cart_qty || 1) // Match CartController: qty first
                    };
                });
                
                console.log('Cart loaded successfully:', cart);
                console.log('Cart items count:', cart.length);
                console.log('First cart item details:', cart.length > 0 ? cart[0] : 'No items');
                updateCartDisplay();
            } else {
                console.log('No valid cart data found, status:', data.status);
                console.log('API response structure:', {
                    status: data.status,
                    hasData: !!data.data,
                    hasDataData: !!(data.data && data.data.data),
                    isArray: data.data && data.data.data ? Array.isArray(data.data.data) : false,
                    availableKeys: data.data ? Object.keys(data.data) : []
                });
                cart = [];
                updateCartDisplay();
            }
        })
        .catch(error => {
            console.error('Error loading cart:', error);
            // Fallback: try localStorage
            const backupCart = localStorage.getItem('logged_in_cart');
            if (backupCart) {
                cart = JSON.parse(backupCart);
                console.log('Loaded from localStorage backup:', cart);
                updateCartDisplay();
            } else {
                cart = [];
                updateCartDisplay();
            }
        });
    @else
        // For guest users, try to get cart data from backend first, then localStorage
        console.log('Loading cart for guest user');
        
        // First try to get guest cart from backend/session
        fetch('https://www.byyu.com/guest/cart/show', {
            method: 'GET',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        })
        .then(response => response.json())
        .then(data => {
            console.log('Guest cart from backend:', data);
            if (data.status === 1 && data.cart && Array.isArray(data.cart)) {
                cart = data.cart.map(item => {
                    // Handle image URL - add CDN prefix if not already present
                    let imageUrl = item.product_image || '';
                    if (imageUrl && !imageUrl.startsWith('http')) {
                        imageUrl = '{{ env("BUNNY_NET_URL") }}' + imageUrl;
                    }
                    console.log('Processing cart item image:', {
                        original: item.product_image,
                        processed: imageUrl
                    });
                    
                    return {
                        id: item.product_id || item.varient_id,
                        name: item.product_name || 'Unknown Product',
                        price: parseFloat(item.product_price || item.price || 0),
                        image: imageUrl,
                        quantity: parseInt(item.qty || item.quantity || 1)
                    };
                });
                console.log('Guest cart loaded from backend:', cart);
                // Also save to localStorage for consistency
                localStorage.setItem('guest_cart', JSON.stringify(cart));
                updateCartDisplay();
            } else {
                // Fallback to localStorage
                const guestCart = localStorage.getItem('guest_cart');
                if (guestCart) {
                    try {
                        cart = JSON.parse(guestCart);
                        console.log('Guest cart loaded from localStorage:', cart);
                        updateCartDisplay();
                    } catch (e) {
                        console.error('Error parsing guest cart from localStorage:', e);
                        cart = [];
                        updateCartDisplay();
                    }
                } else {
                    console.log('No guest cart found in backend or localStorage');
                    cart = [];
                    updateCartDisplay();
                }
            }
        })
        .catch(error => {
            console.error('Error fetching guest cart from backend:', error);
            // Fallback to localStorage
            const guestCart = localStorage.getItem('guest_cart');
            if (guestCart) {
                try {
                    cart = JSON.parse(guestCart);
                    console.log('Guest cart loaded from localStorage (fallback):', cart);
                    updateCartDisplay();
                } catch (e) {
                    console.error('Error parsing guest cart from localStorage:', e);
                    cart = [];
                    updateCartDisplay();
                }
            } else {
                console.log('No guest cart found in localStorage');
                cart = [];
                updateCartDisplay();
            }
        });
    @endif
}
    
function addToCart(productId, productName, price, productImage,delivery) {
    
    var other_message = [];
	var text_message=[];

	$('.other_details_text').each(function () {
    var val = $(this).val();
    if (val && val.trim() !== '') {
		var place=$(this).attr('placeholder');
        other_message.push(val);
		text_message.push(place);
		
    }
});
    console.log('addToCart called:', {productId, productName, price, productImage});
    @if(session()->has('userdata'))
        // For logged-in users, use existing logic
        const existingItem = cart.find(item => item.id === productId);
        
        if (existingItem) {
            existingItem.quantity += 1;
            console.log('Increased quantity for existing item:', existingItem);
        } else {
            const newItem = {
                id: productId,
                name: productName,
                price: parseFloat(price),
                image: productImage.startsWith('http') ? productImage : '{{ env("BUNNY_NET_URL") }}' + productImage,
                quantity: 1,
                message:other_message,
				textname:text_message
            };
            cart.push(newItem);
            console.log('Added new item to cart:', newItem);
        }
        
        console.log('Updated cart:', cart);
        saveCartToBackend();
       
    @else
        // For guest users, use guest cart API
        fetch('https://www.byyu.com/guest/add-to-cart', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({
                product_id: productId,
                product_name: productName,
                product_price: parseFloat(price),
                product_image: productImage,
                quantity: 1,
                //delivery: 'standard'
                delivery:delivery,
                message:other_message,
				textname:text_message
            })
        })
        .then(response => response.json())
        .then(data => {
            console.log('Guest cart API response:', data);
            if (data.status === 1) {
                // Update local cart for display
                const existingItem = cart.find(item => item.id === productId);
                if (existingItem) {
                    existingItem.quantity += 1;
                } else {
                    cart.push({
                        id: productId,
                        name: productName,
                        price: parseFloat(price),
                        image: productImage.startsWith('http') ? productImage : '{{ env("BUNNY_NET_URL") }}' + productImage,
                        quantity: 1,
                        delivery:delivery,
                        message:other_message,
				        textname:text_message
                    });
                }
 // GA4 start
                gtag('event', 'add_to_cart', {
                currency: 'AED',
                value: parseFloat(price),
                platform: 'web',
                items: [{
                    item_id: productId,
                    item_name:  productName,
                    quantity: 1,
                    price: parseFloat(price)
                }],
                page_location: window.location.href,
                debug_mode: true // set true if testing in DebugView
                });
                // GA4 ends
                $('#cart_total_count').text(data.cart_count);

                updateCartDisplay();
                cart_btn(); // Show cart popup

            } else {
                console.error('Failed to add to guest cart:', data.message);
            }
        })
        .catch(error => {
            console.error('Error adding to guest cart:', error);
        });
    @endif
}



// function removeFromCart(productId) {
//     console.log('removeFromCart called:', productId);
//     const originalCart = [...cart]; // Backup for rollback
//     cart = cart.filter(item => item.id !== productId);
//     updateCartDisplay();
    
//     @if(session()->has('userdata'))
//         updateCartInBackend();
//     @else
//         // For guest users, remove via API
//         fetch('{{ route("guest.cart.remove") }}', {
//             method: 'POST',
//             headers: {
//                 'Content-Type': 'application/json',
//                 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
//             },
//             body: JSON.stringify({
//                 product_id: productId
//             })
//         })
//         .then(response => response.json())
//         .then(data => {
//             console.log('Guest cart remove response:', data);
//             if (data.status !== 1) {
//                 console.error('Failed to remove from guest cart:', data.message);
//                 // Revert local change if API failed
//                 cart = originalCart;
//                 updateCartDisplay();
//             }
//         })
//         .catch(error => {
//             console.error('Error removing from guest cart:', error);
//             // Revert local change if API failed
//             cart = originalCart;
//             updateCartDisplay();
//         });
//     @endif
// }

function updateCartDisplay() {
    console.log('updateCartDisplay called, cart:', cart);
    
    const cartItemsContainer = document.getElementById('cart-items');
    //const cartCountElement = document.getElementById('cart-count');
    const cartTotalElement = document.getElementById('cart-total');
    
    // console.log('Cart elements found:', {
    //     itemsContainer: !!cartItemsContainer,
    //     countElement: !!cartCountElement,
    //     totalElement: !!cartTotalElement
    // });
    
    if (!cartItemsContainer || !cartTotalElement) {
        console.error('Cart elements not found!');
        return;
    }
    
    // Update cart count - use API total_items if available, otherwise calculate
    let totalItems;
    if (window.lastApiTotalItems && window.lastApiTotalItems > 0) {
        totalItems = window.lastApiTotalItems;
        console.log('Using API total_items:', totalItems);
    } else {
        totalItems = cart.reduce((sum, item) => sum + item.quantity, 0);
        console.log('Calculated cart count:', totalItems);
    }
    // cartCountElement.textContent = totalItems;
    console.log('Updated cart count:', totalItems);
    
    // Update cart total
    const totalPrice = cart.reduce((sum, item) => sum + (item.price * item.quantity), 0);
    cartTotalElement.textContent = totalPrice.toFixed(0);
    if(totalItems==0)
		{
			console.log('for checkout yes');
			hidePaymentButton();
			
		}
		else
		{
			console.log('for checkout no');
			displaypaymentButton();
			
		}
    console.log('Updated cart total:', totalPrice);
    
    // Update cart items display
    if (cart.length === 0) {
        cartItemsContainer.innerHTML = `
            <div class="row align-items-center mb-4">
                <div class="col-lg-12">
                    <p>Your cart is empty</p>
                </div>
            </div>
        `;
        console.log('Cart is empty, showing empty message');
        $('#checkoutButton').hide();
    } else {
        $('#checkoutButton').show();
        const cartHTML = cart.map(item => `
            <div class="row align-items-center mb-4" id="cart-item-${item.id}">
                <div class="col-lg-12">
                    <div class="m_new_cart_mainbox">
                        <div class="m_new_cart_imgbox">
                            <img src="${item.image}" alt="${item.name}" class="img-fluid" loading="lazy">
                        </div>
                        <div class="m_new_cart_contentbox">
                            <div class="m_new_cart_content_firstbox">${item.name}</div>
                            <div class="m_new_cart_content_secondbox">
                                <div class="qty_whitebox">
                                    <div class="qty_minus" onclick="updateQuantity('${item.id}', -1)">-</div>
                                    <div class="qty_text">${item.quantity}</div>
                                    <div class="qty_plus" onclick="updateQuantity('${item.id}', 1)">+</div>
                                </div>
                                <div class="payment_product_price_box">
                                    AED ${(item.price * item.quantity).toFixed(0)}
                                </div>
                            </div>
                        </div>
                        <div class="m_new_cart_crossbox">
                            <div class="cart_list_close" onclick="removeFromCart('${item.id}')">x</div>
                        </div>
                    </div>
                    
                </div>
            </div>
        `).join('');
        
        cartItemsContainer.innerHTML = cartHTML;
        console.log('Cart items updated, showing', cart.length, 'items');
        console.log('Cart HTML generated:', cartHTML);
        console.log('Cart items container innerHTML set');
    }
}

function saveCartToBackend() {
    @if(session()->has('userdata'))
    
    	var other_message = [];
	var text_message=[];

	$('.other_details_text').each(function () {
    var val = $(this).val();
    if (val && val.trim() !== '') {
		var place=$(this).attr('placeholder');
        other_message.push(val);
		text_message.push(place);
		
    }
});
        // For logged-in users, save to API
        const lastItem = cart[cart.length - 1];
        if (lastItem) {
            const userId = '{{ session("userdata.id") }}';
            const apiUrl = 'https://www.byyu.com/admin/api/add_to_cart';
            
            console.log('Adding item to cart via API:', {
                user_id: userId,
                varient_id: lastItem.id,
                qty: 1
            });
            
            fetch(apiUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({
                    user_id: userId,
                    varient_id: lastItem.id,
                    qty: 1,
                    message:other_message,
					textname:text_message
                })
            })
            .then(response => {
                console.log('Add to cart API response status:', response.status);
                return response.json();
            })
            .then(data => {
                console.log('Item added to cart API response:', data);
                if (data.status === 1 || data.status === "1") {
                 
                 updateCartDisplay();
                 cart_btn(); // Show cart popup
                 $('#cart_total_count').text(data.cart_count);
                    console.log('Successfully added item to backend cart');
                } else {
                    $('#cart_total_count').text(data.cart_count);
                    console.log('Failed to add item to backend cart:', data.message);
                }
            })
            .catch(error => {
                console.error('Error adding to cart:', error);
            });
        }
    @else
        // For guest users, save to localStorage
        localStorage.setItem('guest_cart', JSON.stringify(cart));
        console.log('Guest cart saved to localStorage');
    @endif
}

function updateCartInBackend() {
    @if(session()->has('userdata'))
        // For logged-in users, update via API
        const userId = '{{ session("userdata.id") }}';
        const apiUrl = 'https://www.byyu.com/admin/api/update_cart';
        
        console.log('Updating cart in backend via API:', cart);
        
        fetch(apiUrl, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({
                user_id: userId,
                type:"popup",
                cart_items: cart.map(item => ({
                    varient_id: item.id,
                    qty: item.quantity,
                    price: item.price,
                }))
            })
        })
        .then(response => response.json())
        .then(data => {
            console.log('Cart update API response:', data);
            if (data.status === 1 || data.status === "1") {
               // $('#cart-count').text(data.cart_count);
                $('#cart_total_count').text(data.cart_count);
                console.log('Cart updated successfully in backend');
            } else {
               // $('#cart-count').text(data.cart_count);
                $('#cart_total_count').text(data.cart_count);
                
                console.log('Failed to update cart in backend:', data.message);
            }
        })
        .catch(error => {
            console.error('Error updating cart:', error);
        });
        
        // Also save to localStorage as backup
        localStorage.setItem('logged_in_cart', JSON.stringify(cart));
        console.log('Cart updated in localStorage for logged-in user');
    @else
        // For guest users, update localStorage
        localStorage.setItem('guest_cart', JSON.stringify(cart));
        console.log('Guest cart updated in localStorage');
    @endif
}

// Manual function to refresh cart data (for debugging)
function refreshCartData() {
    console.log('Manually refreshing cart data...');
    loadExistingCartData();
}

// Quantity and remove functions
// function updateQuantity(itemId, change) {
//     console.log('updateQuantity called:', itemId, change);
//     const itemIndex = cart.findIndex(item => item.id == itemId);
//     if (itemIndex !== -1) {
//         cart[itemIndex].quantity += change;
//         if (cart[itemIndex].quantity <= 0) {
//             cart.splice(itemIndex, 1);
//         }
//         updateCartDisplay();
//         updateCartInBackend();
//     }
// }
function updateQuantity(productId, change) {
    console.log('updateQuantity called1:', productId, change);
    const item = cart.find(item => item.id === productId);
    const itemIndex = cart.findIndex(item => item.id == productId);
   @if(session()->has('userdata'))
    if (itemIndex !== -1) {
   @else
    if (item) {
    item.quantity += change;
    if (item.quantity <= 0) {
    removeFromCart(productId);
    return;
    }
   @endif
  
        
        
        
        @if(session()->has('userdata'))
        if (itemIndex !== -1) {
        cart[itemIndex].quantity += change;
        if (cart[itemIndex].quantity <= 0) {
        cart.splice(itemIndex, 1);
        }
        }
        updateCartDisplay();
        updateCartInBackend();
        @else
        updateCartDisplay();
        console.log('updateQuantity called4:', productId, change);
            // For guest users, update via API
            const action = change > 0 ? 'increase' : 'decrease';
            fetch('https://www.byyu.com/guest/update-cart', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({
                    product_id: productId,
                    action: action
                })
            })
            .then(response => response.json())
            .then(data => {
                console.log('Guest cart update response:', data);
                $('#cart_total_count').text(data.cart_count);
                if (data.status !== 1) {
                    console.error('Failed to update guest cart:', data.message);
                    // Revert local change if API failed
                    item.quantity -= change;
                    updateCartDisplay();
                }
            })
            .catch(error => {
                console.error('Error updating guest cart:', error);
                // Revert local change if API failed
                item.quantity -= change;
                updateCartDisplay();
            });
        @endif
    }
}

// function removeFromCart(itemId) {
// window.APP_URL = "{{ config('app.url') }}";
//     // if (confirm('Are you sure you want to remove this item?')) {
//         fetch('https://www.byyu.com/cart/remove', {
//             method: 'POST',
//             headers: {
//                 'Content-Type': 'application/json',
//                 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
//             },
//             body: JSON.stringify({ varient_id: itemId })
//         })
//         .then(res => res.json())
//         .then(data => {
//               gtag("event", "remove_from_cart", {
//                 currency: "AED",
//                 debug_mode: true,
//                 value: removedItem.price * removedItem.quantity,
//                 items: [
//                     {
//                         item_id: removedItem.id,
//                         item_name: removedItem.name,
//                         price: removedItem.price,
//                         quantity: removedItem.quantity
//                     }
//                 ]
//             });
//             if (data.status === 1) {
//                 const itemIndex = cart.findIndex(item => item.id == itemId);
//                 if (itemIndex !== -1) {
//                 cart.splice(itemIndex, 1);
//                 updateCartDisplay();
//                 updateCartInBackend();
//                 $('#cart_total_count').text(data.cart_count);
//                 }

//             } else {
//                 alert('Failed to remove item');
//             }
//         })
//         .catch(err => console.error('Error:', err));
//     //}
// }
function removeFromCart(itemId) {
window.APP_URL = "{{ config('app.url') }}";
    // if (confirm('Are you sure you want to remove this item?')) {
        fetch('https://www.byyu.com/cart/remove', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({ varient_id: itemId })
        })
        .then(res => res.json())
        .then(data => {
            if (data.status === 1) {
                // Update cart count if provided
                if (data.cart_count !== undefined) {
                    $('#cart_total_count').text(data.cart_count);
                }
                
                // Remove from local cart array immediately for instant UI update
                const itemIndex = cart.findIndex(item => item.id == itemId);
                if (itemIndex !== -1) {
                    cart.splice(itemIndex, 1);
                    updateCartDisplay();
                }
                
                // Reload cart from backend in background to ensure sync
                // Only reload if cart popup is currently open
                const cartBox = document.getElementById('cart_mainbox');
                if (cartBox && cartBox.className.includes('cart_mainbox_open')) {
                    setTimeout(() => {
                        loadCartDataForPopup();
                    }, 100);
                }
            } else {
                alert('Failed to remove item');
            }
        })
        .catch(err => console.error('Error:', err));
    //}
}

// Make functions globally available for console debugging
window.refreshCartData = refreshCartData;
window.updateCartDisplay = updateCartDisplay;
window.loadCartDataForPopup = loadCartDataForPopup;
window.addToCart = addToCart;
window.updateQuantity = updateQuantity;
window.removeFromCart = removeFromCart;
window.cart = cart;


function addToCartOnly(){
var x = document.getElementById("cart_mainbox");
if (x.className === "cart_mainbox") {
x.className += " cart_mainbox_open";
// Fetch fresh cart data when popup opens
loadCartDataForPopup();
} else {
x.className = "cart_mainbox";
}
}

</script>    

<!-- Intro Story Video Script Start -->
 <script>
    const video = document.getElementById('byyuVideo');
    const observer = new IntersectionObserver(
    (entries) => {
        entries.forEach(entry => {
        if (entry.isIntersecting) {
            video.play();  // Play when video comes into view
        } else {
            video.pause(); // Pause when scrolled out
        }
        });
    },
    { threshold: 0.5 } // 50% visibility triggers play
    );
    observer.observe(video);
 </script>
 
<!-- Intro Story Video Script End -->
<!-- sooth marquee tag start -->
  <script>
(function() {
  const marqueeContent = document.querySelector('.marquee_content');
  const marquee = document.querySelector('.marquee');

  if (!marqueeContent) return;

  // pixels per second speed — adjust to taste
  const SPEED_PX_PER_SEC = 80; // lower = slower, higher = faster

  // function to (re)calculate sizes and apply animation variables
  function setupMarquee() {
    // Force no animation while measuring
    marqueeContent.removeAttribute('data-animate');

    // ensure all images in marquee are sized (prevent layout shift)
    const imgs = marqueeContent.querySelectorAll('img');
    // Wait for images to have natural sizes if they are still loading
    const loadPromises = Array.from(imgs).map(img => {
      if (img.complete) return Promise.resolve();
      return new Promise(resolve => img.onload = img.onerror = resolve);
    });

    Promise.all(loadPromises).then(() => {
      // total width of the marquee_content (both sets)
      const totalWidth = marqueeContent.scrollWidth;

      // we expect content duplicated: compute single set width
      // if you duplicated content, singleSetWidth = totalWidth / 2
      const singleSetWidth = totalWidth / 2;

      // if something's wrong (no duplication), fallback to singleSetWidth = totalWidth
      const distance = singleSetWidth || totalWidth;

      // duration in seconds to move 'distance' pixels at SPEED_PX_PER_SEC
      const duration = Math.max(5, distance / SPEED_PX_PER_SEC); // min 5s

      // set CSS variables: negative translate is handled in keyframes by multiplying with -1
      // we set --marquee-distance to a px string for calc() in keyframes
      marqueeContent.style.setProperty('--marquee-distance', distance + 'px');
      marqueeContent.style.setProperty('--marquee-duration', duration + 's');

      // enable animation after variables are set
      marqueeContent.setAttribute('data-animate', 'true');
    });
  }

  // initial setup after DOM and a small delay to let fonts/images settle
  window.addEventListener('load', setupMarquee);
  // also on resize
  window.addEventListener('resize', function() {
    // debounce
    clearTimeout(window._marqueeResizeTimer);
    window._marqueeResizeTimer = setTimeout(setupMarquee, 150);
  });

  // If you dynamically change content, call setupMarquee() again
})();
</script>
<script>
// $(document).on("change", ".delivertypefilter", function () {
//     getSubCatData();
// });
function getSubCatData() {
    //alert('hi');
    appendFilterData();
     currentPage = 1;  // reset page number only
     
     $('#productData .product-wrapper').empty();
     
     if ($('input[name="flexRadioDefault"]:checked').length > 0) 
        {
            // alert('hii kalyani');
            loadProducts(currentPage, false);  // append, do NOT clear

        }
        else
        {
            loadFilteredProducts(currentPage);
        }
}

function loadProducts(page, reset = false) {
//$('#productData .product-wrapper').empty();

// alert(page);
    if (isLoading || page > totalPages) return;
    isLoading = true;
    $("#loader").show();

    // if(subCatId==0)
    // {
    //     const checkbox = document.getElementById("subcat");
    //     if (checkbox.checked) {
    //         subCatId(checkbox.value);   // "Option A"
    //     }
    // }
    let selected = [];
    $('.subcat_filter:checked').each(function () {
        selected.push($(this).val());
        console.log($(this).val());
    });
    console.log('CHECK',selected);

     let deliveryType = [];
    $('.DeliveryFilter:checked').each(function () {
        deliveryType.push($(this).val());
    });
    console.log("Collected deliveryType array (before AJAX):", deliveryType);
    console.log(deliveryType);
    // if (selected.length === 0) {
    //     $('#productData .product-wrapper').html('<p>No products found</p>');
    //     $("#loader").hide();
    //     isLoading = false;
    //     window.location.reload();

    // }
     let OccasionFilter=[];
     $('.OccasionFilter:checked').each(function(){
         OccasionFilter.push($(this).val());
     });
	
	let flavourFilter=[];
	$('.FlavoursFilter:checked').each(function(){
		flavourFilter.push($(this).val());
	});
	
	let colorFilter=[]
	$('.ColorsFilter:checked').each(function(){
		colorFilter.push($(this).val());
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
	var sliderFilter1=$('.sliderFilter1').val();
	var sliderFilter2=$('.sliderFilter2').val();
	
	
	console.log('slider1',sliderFilter1);
	console.log('slider2',sliderFilter2);
     console.log('occ',OccasionFilter);
	console.log(flavourFilter);

    $.ajax({
        //url: "{{ route('subCatData') }}",
        url:"https://www.byyu.com/subCatData",
        type: "POST",
        data: {
            subcatId: selected,
            sortid: $('#sortid').val(),
            deliveryType: deliveryType,  
            // discountsortid: $('#discountsortid').val(),
            // pricesortid: $('#pricesortid').val(),
            occasionid: OccasionFilter,
			flavourFilter:flavourFilter,
			colorFilter:colorFilter,
			plantFilter:plantFilter,
			packFilter:packFilter,
			VariantFilter:VariantFilter,
			TypeFilter:TypeFilter,
			sliderFilter1:sliderFilter1,
			sliderFilter2:sliderFilter2,
            // parent: $('#parent').val(),
            _token: "{{ csrf_token() }}",
            page: page
        },
        success: function (response) {
             const $html = $(response);
         console.log('html',$html);
         const products = $html.find('.product_listing_filter');
//             var count = products.length;
            
            // if (reset) {
            //     $('#productData .product-wrapper').html(products);
            // } else {
                $('#productData .product-wrapper').append(products);
           // }

            // update global page values
            currentPage = $(response).find('#currentPage1').val();
            totalPages = $(response).find('#totalPages1').val();

            isLoading = false;
            $("#loader").hide();
        }
    });
}


$(window).on('scroll', function() {
    if (!isLoading && currentPage < totalPages) {
        if ($(window).scrollTop() + $(window).height() >= $(document).height() - 100) {
            loadProducts(Number(currentPage) + Number(1));
        }
    }
});

</script>
 <!-- sooth marquee tag ends  -->
 <!-- filter script for mobile responsive -->
<script>
function toggleFilter() {
    document.getElementById("nr_filter_id").classList.toggle("nr_active");
}
function hidePaymentButton()
	{
		//alert('yes');
		$("#place-order-btn").addClass("disabled-link");
			$("#place-order-btn").removeAttr("href");
			$('#paynmentMessage').show();
	}
	
	function displaypaymentButton()
	{
		$("#place-order-btn").removeClass("disabled-link");
			$("#place-order-btn") .attr("href", "#");
			$('#paynmentMessage').hide();
	}
</script>
{{-- ✅ Performance: Load deferred scripts from header and checkout --}}
@stack('header-scripts')
@stack('scripts')
</body>

</html>