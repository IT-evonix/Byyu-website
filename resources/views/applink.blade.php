@include('layout.header')

{{-- iOS Universal Links Meta Tags --}}
@if(isset($iosBundleId) && !empty($iosBundleId))
<meta name="apple-itunes-app" content="app-id={{ $iosBundleId }}">
@endif
<meta property="al:ios:app_name" content="BYYU">
<meta property="al:ios:url" content="{{ url('/applink') }}">
<meta property="al:android:package" content="{{ $androidPackage ?? 'com.byyu' }}">
<meta property="al:android:url" content="https://byyu.com/applink">
<meta property="al:web:url" content="{{ url('/applink') }}">

<style>
    .applink-container {
        min-height: 70vh;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 40px 20px;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    }
    .applink-card {
        background: white;
        border-radius: 20px;
        padding: 40px;
        max-width: 500px;
        width: 100%;
        box-shadow: 0 20px 60px rgba(0,0,0,0.3);
        text-align: center;
    }
    .applink-logo {
        width: 120px;
        height: 120px;
        margin: 0 auto 30px;
        border-radius: 25px;
        background: #f8f9fa;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 48px;
    }
    .applink-title {
        font-size: 32px;
        font-weight: bold;
        color: #333;
        margin-bottom: 10px;
    }
    .applink-subtitle {
        color: #666;
        margin-bottom: 40px;
        font-size: 16px;
    }
    .applink-buttons {
        display: flex;
        flex-direction: column;
        gap: 15px;
    }
    .applink-btn {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 12px;
        padding: 16px 24px;
        border-radius: 12px;
        text-decoration: none;
        font-weight: 600;
        font-size: 16px;
        transition: all 0.3s ease;
        border: 2px solid transparent;
    }
    .applink-btn-android {
        background: #000;
        color: white;
    }
    .applink-btn-android:hover {
        background: #333;
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(0,0,0,0.2);
    }
    .applink-btn-ios {
        background: #007AFF;
        color: white;
    }
    .applink-btn-ios:hover {
        background: #0056CC;
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(0,122,255,0.3);
    }
    .applink-btn-disabled {
        background: #e9ecef;
        color: #6c757d;
        cursor: not-allowed;
        opacity: 0.6;
    }
    .applink-icon {
        font-size: 24px;
    }
    .applink-fallback {
        margin-top: 30px;
        padding-top: 30px;
        border-top: 1px solid #e9ecef;
        color: #666;
        font-size: 14px;
    }
    .applink-fallback a {
        color: #667eea;
        text-decoration: none;
    }
    .applink-loading {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        margin-bottom: 20px;
    }
    .spinner {
        border: 3px solid #f3f3f3;
        border-top: 3px solid #667eea;
        border-radius: 50%;
        width: 30px;
        height: 30px;
        animation: spin 1s linear infinite;
    }
    @keyframes spin {
        0% { transform: rotate(0deg); }
        100% { transform: rotate(360deg); }
    }
</style>

<script>
(function() {
    // Auto-redirect logic
    const platform = @json($platform ?? 'android');
    const androidIntentUrl = @json($androidIntentUrl ?? '');
    const androidStoreLink = @json($androidStoreLink ?? '');
    const iosStoreLink = @json($iosStoreLink ?? '');
    const iosUniversalLink = @json($iosUniversalLink ?? url('/applink'));
    
    // Detect if we're on mobile
    const isMobile = /Android|webOS|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini/i.test(navigator.userAgent);
    const isAndroid = /Android/i.test(navigator.userAgent);
    const isIOS = /iPhone|iPad|iPod/i.test(navigator.userAgent);
    
    // Function to try opening app, then fallback to store
    function tryOpenApp() {
        if (isAndroid && androidIntentUrl) {
            // Android: Try intent URL (opens app if installed, otherwise Play Store)
            try {
                window.location.href = androidIntentUrl;
            } catch(e) {
                // Fallback to Play Store
                if (androidStoreLink) {
                    window.location.href = androidStoreLink;
                }
            }
        } else if (isIOS) {
            // iOS: Universal Links work automatically, but we can try custom scheme as fallback
            // First, try universal link (works if app installed)
            const universalLink = iosUniversalLink || 'https://byyu.com/applink';
            
            // Try opening with custom scheme (byyu://)
            const customScheme = 'byyu://applink';
            const iframe = document.createElement('iframe');
            iframe.style.display = 'none';
            iframe.src = customScheme;
            document.body.appendChild(iframe);
            
            // If app doesn't open in 2 seconds, redirect to App Store
            setTimeout(function() {
                document.body.removeChild(iframe);
                if (iosStoreLink) {
                    window.location.href = iosStoreLink;
                } else {
                    // Show download buttons
                    document.getElementById('applink-loading').style.display = 'none';
                    document.getElementById('applink-buttons').style.display = 'flex';
                }
            }, 2000);
        } else {
            // Desktop: Show download buttons
            document.getElementById('applink-loading').style.display = 'none';
            document.getElementById('applink-buttons').style.display = 'flex';
        }
    }
    
    // Auto-trigger on page load for mobile devices
    if (isMobile) {
        // Small delay to ensure page is loaded
        setTimeout(tryOpenApp, 500);
    } else {
        // Desktop: Show buttons immediately
        document.getElementById('applink-loading').style.display = 'none';
        document.getElementById('applink-buttons').style.display = 'flex';
    }
    
    // Manual trigger function (for buttons)
    window.openApp = function(platform) {
        if (platform === 'android' && androidIntentUrl) {
            window.location.href = androidIntentUrl;
        } else if (platform === 'ios' && iosStoreLink) {
            window.location.href = iosStoreLink;
        }
    };
})();
</script>

<main class="applink-container">
    <div class="applink-card">
        <div class="applink-logo">
            🎁
        </div>
        <h1 class="applink-title">Opening BYYU App...</h1>
        <p class="applink-subtitle">Redirecting to the app or download page</p>
        
        <div id="applink-loading" class="applink-loading">
            <div class="spinner"></div>
            <span>Opening app...</span>
        </div>
        
        <div id="applink-buttons" class="applink-buttons" style="display: none;">
            @if(!empty($androidStoreLink))
                <a href="javascript:void(0)" onclick="openApp('android')" class="applink-btn applink-btn-android">
                    <span class="applink-icon">🤖</span>
                    <span>Download for Android</span>
                </a>
            @else
                <div class="applink-btn applink-btn-disabled">
                    <span class="applink-icon">🤖</span>
                    <span>Android App Coming Soon</span>
                </div>
            @endif
            
            @if(!empty($iosStoreLink))
                <a href="javascript:void(0)" onclick="openApp('ios')" class="applink-btn applink-btn-ios">
                    <span class="applink-icon">🍎</span>
                    <span>Download for iOS</span>
                </a>
            @else
                <div class="applink-btn applink-btn-disabled">
                    <span class="applink-icon">🍎</span>
                    <span>iOS App Coming Soon</span>
                </div>
            @endif
        </div>
        
        @if(empty($androidStoreLink) && empty($iosStoreLink))
            <div class="applink-fallback">
                <p>App links are not configured yet. Please contact support.</p>
                <p><a href="{{ url('/') }}">Continue Shopping on Website</a></p>
            </div>
        @else
            <div class="applink-fallback">
                <p>Detected Platform: <strong>{{ ucfirst($platform) }}</strong></p>
                <p>If the app didn't open automatically, use the buttons above.</p>
                <p><a href="{{ url('/') }}">Continue Shopping on Website</a></p>
            </div>
        @endif
    </div>
</main>

@include('layout.footer')
