<style>
    /* Fixed advertisement card */
    .fixed-ad-card {
        position: fixed;
        left: 7px;
        bottom: 35px;
        z-index: 999999;
        box-sizing: border-box;
        width: 108px;
        padding: 8px 5px 6px;
        border: 2px solid #e71b45;
        border-radius: 9px;
        background: #090909;
        color: #fff;
        text-align: center;
        font-family: Arial, sans-serif;
        line-height: 1.2;
        box-shadow:
            0 0 0 2px rgba(255, 255, 255, .55),
            0 4px 10px rgba(0, 0, 0, .55);
    }

    .fixed-ad-card .ad-name {
        color: #ff5774;
        font-size: 14px;
        font-weight: 900;
    }

    .fixed-ad-card .ad-subtitle {
        margin-top: 2px;
        color: #fff;
        font-size: 12px;
        font-weight: 800;
    }

    .fixed-ad-card .ad-divider {
        height: 2px;
        margin: 5px 0;
        border: 0;
        background: #df1741;
    }

    .fixed-ad-card .ad-label {
        color: #fff0a0;
        font-size: 12px;
        font-weight: 800;
    }

    .fixed-ad-card .ad-rate {
        margin: 1px 0 4px;
        color: #fff;
        font-size: 14px;
        font-weight: 900;
    }

    .fixed-ad-card .ad-whatsapp {
        display: block;
        margin-top: 7px;
        padding: 6px 1px;
        border-radius: 6px;
        background: #df103e;
        color: #fff;
        font-size: 10px;
        font-weight: 900;
        line-height: 1.2;
        text-decoration: none;
        white-space: nowrap;
        box-shadow: 0 2px 5px rgba(223, 16, 62, .4);
    }

    .fixed-ad-card .ad-whatsapp:hover {
        background: #b90931;
    }

    .footer-whatsapp-button {
        position: fixed;
        right: 12px;
        bottom: 105px;
        z-index: 999999;
        display: block;
    }

    .footer-whatsapp-button img {
        display: block;
        width: 82px;
        height: 82px;
        object-fit: contain;
        filter: drop-shadow(0 4px 8px rgba(0, 0, 0, .4));
    }

    .footer-refresh-button {
        position: fixed;
        right: 22px;
        bottom: 40px;
        z-index: 999999;
        display: flex;
        align-items: center;
        justify-content: center;
        width: 58px;
        height: 58px;
        padding: 0;
        border: 2px solid #1565c0;
        border-radius: 50%;
        background: #fff;
        box-shadow: 0 4px 15px rgba(0, 0, 0, .35);
        cursor: pointer;
    }

    .footer-refresh-button:hover {
        background: #edf5ff;
    }

    .ad-whatsapp:focus-visible,
    .footer-whatsapp-button:focus-visible,
    .footer-refresh-button:focus-visible {
        outline: 3px solid #ffca28;
        outline-offset: 4px;
    }
</style>

<footer class="px-4 py-8 text-white bg-[#406e83] shadow md:px-8">
    <div class="max-w-7xl mx-auto text-center">

        <ul class="flex flex-wrap items-center justify-center gap-5 text-base font-bold">
            <li>
                <a class="text-white hover:underline"
                   href="{{ route('chart') }}">
                    Chart
                </a>
            </li>

            <li>
                <a class="text-white hover:underline"
                   href="{{ route('privacy-policy') }}">
                    Privacy Policy
                </a>
            </li>

            <li>
                <a class="text-white hover:underline"
                   href="{{ route('terms-conditions') }}">
                    Terms &amp; Conditions
                </a>
            </li>

            <li>
                <a class="text-white hover:underline"
                   target="_blank"
                   rel="noopener noreferrer"
                   href="https://wa.me/917082270272">
                    Connect
                </a>
            </li>
        </ul>

        <hr class="my-3 border-white/70">

        <p class="text-sm md:text-base leading-relaxed text-white font-semibold">
            This website does not promote, support, or encourage any kind of
            gambling, betting, or Satta activities.
            All content available on this website is purely for entertainment
            and informational purposes only.
            Satta/Gambling may be illegal in your region.
            Users are advised to check their local laws before accessing
            any such content.
            We are not responsible for any financial loss or legal consequences.
        </p>

        <hr class="my-3 border-white/70">

        <p class="text-sm md:text-base font-bold text-white">
            © {{ date('Y') }} Super-7-Satta.com™ — All Rights Reserved.
        </p>

    </div>
</footer>

{{-- PLAY Now की जगह screenshot जैसा Fixed Card --}}
<aside class="fixed-ad-card" aria-label="SK Bhai contact">

    <div class="ad-name">SK BHAI</div>

    <div class="ad-subtitle">KHAIWAL</div>

    <hr class="ad-divider">

    <div class="ad-label">जोड़ी रेट</div>
    <div class="ad-rate">10 के 9600</div>

    <div class="ad-label">हरफ रेट</div>
    <div class="ad-rate">100 के 960</div>

    <a href="https://wa.me/917082270272"
       target="_blank"
       rel="noopener noreferrer"
       class="ad-whatsapp"
       aria-label="Contact SK Bhai on WhatsApp">
        WHATSAPP NOW
    </a>

</aside>

{{-- Fixed WhatsApp Button --}}
<a href="https://api.whatsapp.com/send/?phone=917082270272&text&type=phone_number&app_absent=0"
   target="_blank"
   rel="noopener noreferrer"
   class="footer-whatsapp-button"
   aria-label="Contact us on WhatsApp">

    <img src="{{ asset('wapp.webp') }}"
         alt="WhatsApp"
         width="82"
         height="82">

</a>

{{-- Fixed Refresh Button --}}
<button type="button"
        onclick="window.location.reload();"
        title="Refresh page"
        aria-label="Refresh this page"
        class="footer-refresh-button">

    <svg xmlns="http://www.w3.org/2000/svg"
         width="30"
         height="30"
         viewBox="0 0 24 24"
         aria-hidden="true">

        <path fill="#1565C0"
              d="M17.65 6.35A7.958 7.958 0 0012 4c-4.42 0-7.99 3.58-7.99 8s3.57 8 7.99 8c3.73 0 6.84-2.56 7.73-6h-2.08A5.99 5.99 0 0112 18c-3.31 0-6-2.69-6-6s2.69-6 6-6c1.66 0 3.14.69 4.22 1.78L13 11h7V4l-2.35 2.35z" />

    </svg>

</button>
