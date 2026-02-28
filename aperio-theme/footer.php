<?php
/**
 * Aperio Theme — footer.php
 *
 * Outputs the global footer, all inline analytics/utility scripts, and
 * then calls wp_footer() which flushes all scripts enqueued in
 * functions.php (jQuery, Webflow chunks, instant.page, etc.).
 *
 * Every template ends with get_footer() which loads this file.
 */
?>

<!-- ===== Global footer ===== -->
<div class="g--footer"><section class="g--section"><div class="g--container"><div class="w-layout-grid g--footer-grid"><div class="footer--icon"><a href="/" class="w-inline-block"><img src="https://cdn.prod.website-files.com/61717799a852418a278cfa9b/68793d8479790aec5ed95512_close-logo-color-atom.svg" loading="lazy" alt=""></a></div><div class="footer--link-col"><h2 class="footer--link-col-title">Product</h2><div class="footer--links-wrapper"><a href="/product" class="footer--link">Overview</a><a href="/communication" class="footer--link">Communication</a><a href="/automation" class="footer--link">Automation</a><a href="/integrations" class="footer--link">Integrations</a><a href="/reporting" class="footer--link">Reporting</a><a href="/sms" class="footer--link">SMS</a><a href="/calling" class="footer--link">Calling</a><a href="/security" class="footer--link">Security</a><a href="/forms" class="footer--link">Forms</a></div></div><div class="footer--link-col"><h2 class="footer--link-col-title">Pricing &amp; Use Cases</h2><div class="footer--links-wrapper"><a href="/pricing" class="footer--link">Pricing</a><a href="/compare" class="footer--link">Close vs Other CRMs</a><a href="/customers" class="footer--link">Customer Stories</a></div></div><div class="footer--link-col"><h2 class="footer--link-col-title">Resources</h2><div class="footer--links-wrapper"><a href="/blog" class="footer--link">Sales Blog</a><a href="/resources" class="footer--link">Sales Resources</a><a href="/guides" class="footer--link">Sales Guides</a><a href="/webinars" class="footer--link">Webinars</a><a href="/demo" class="footer--link">On-Demand Demo</a><a href="/tools" class="footer--link">Sales Tools</a></div></div><div class="footer--link-col"><h2 class="footer--link-col-title">Company</h2><div class="footer--links-wrapper"><a href="/about" class="footer--link">About</a><a href="/careers" class="footer--link">Careers</a><a href="/partners" class="footer--link">Partner with Close</a><a href="/brand" class="footer--link">Brand Guidelines</a><a href="/tos" class="footer--link">Terms</a><a href="/privacy" class="footer--link">Privacy</a><a href="/gdpr" class="footer--link">GDPR</a><a href="/ccpa" class="footer--link">CCPA</a></div></div><div class="footer--link-col"><h2 class="footer--link-col-title">Get Help</h2><div class="footer--links-wrapper"><a href="tel:18334625673" class="footer--link">+1-833-GO-CLOSE</a><a href="https://help.close.com" class="footer--link">Help Center</a><a href="/api" class="footer--link">API Documentation</a><a href="https://app.close.com/download/" class="footer--link">Download the Close App</a><a href="/changelog" class="footer--link">Product Updates</a><a href="https://status.close.com/" class="footer--link">System Status</a></div></div></div></div></section><div class="g--footer-social"><a href="https://www.linkedin.com/company/close-crm" target="_blank" class="g--footer-social-link w-inline-block"><svg xmlns="http://www.w3.org/2000/svg" width="100%" viewBox="0 0 16 16" fill="none"><g opacity="0.7" clip-path="url(#clip0_168_229)"><path d="M14.8156 0H1.18125C0.528125 0 0 0.515625 0 1.15313V14.8438C0 15.4813 0.528125 16 1.18125 16H14.8156C15.4688 16 16 15.4813 16 14.8469V1.15313C16 0.515625 15.4688 0 14.8156 0ZM4.74687 13.6344H2.37188V5.99687H4.74687V13.6344ZM3.55938 4.95625C2.79688 4.95625 2.18125 4.34062 2.18125 3.58125C2.18125 2.82188 2.79688 2.20625 3.55938 2.20625C4.31875 2.20625 4.93437 2.82188 4.93437 3.58125C4.93437 4.3375 4.31875 4.95625 3.55938 4.95625ZM13.6344 13.6344H11.2625V9.92188C11.2625 9.0375 11.2469 7.89687 10.0281 7.89687C8.79375 7.89687 8.60625 8.8625 8.60625 9.85938V13.6344H6.2375V5.99687H8.5125V7.04063H8.54375C8.85938 6.44063 9.63438 5.80625 10.7875 5.80625C13.1906 5.80625 13.6344 7.3875 13.6344 9.44375V13.6344Z" fill="currentColor"></path></g></svg></a><a href="https://www.youtube.com/channel/UCC7ZkCK3FxZiqMXqI3yvWHw" target="_blank" class="g--footer-social-link w-inline-block"><svg xmlns="http://www.w3.org/2000/svg" width="100%" viewBox="0 0 16 16" fill="none"><g opacity="0.7"><path d="M15.8406 4.79922C15.8406 4.79922 15.6844 3.69609 15.2031 3.21172C14.5938 2.57422 13.9125 2.57109 13.6 2.53359C11.3625 2.37109 8.00313 2.37109 8.00313 2.37109H7.99687C7.99687 2.37109 4.6375 2.37109 2.4 2.53359C2.0875 2.57109 1.40625 2.57422 0.796875 3.21172C0.315625 3.69609 0.1625 4.79922 0.1625 4.79922C0.1625 4.79922 0 6.09609 0 7.38984V8.60234C0 9.89609 0.159375 11.193 0.159375 11.193C0.159375 11.193 0.315625 12.2961 0.79375 12.7805C1.40313 13.418 2.20313 13.3961 2.55938 13.4648C3.84063 13.5867 8 13.6242 8 13.6242C8 13.6242 11.3625 13.618 13.6 13.4586C13.9125 13.4211 14.5938 13.418 15.2031 12.7805C15.6844 12.2961 15.8406 11.193 15.8406 11.193C15.8406 11.193 16 9.89922 16 8.60234V7.38984C16 6.09609 15.8406 4.79922 15.8406 4.79922ZM6.34688 10.0742V5.57734L10.6687 7.83359L6.34688 10.0742Z" fill="currentColor"></path></g></svg></a><a href="https://twitter.com/close" target="_blank" class="g--footer-social-link w-inline-block"><svg xmlns="http://www.w3.org/2000/svg" width="100%" viewBox="0 0 16 16" fill="none"><g opacity="0.7"><path d="M12.2169 1.26953H14.4659L9.55249 6.88519L15.3327 14.5268H10.8068L7.26204 9.89222L3.20598 14.5268H0.955637L6.21097 8.52026L0.666016 1.26953H5.30675L8.51095 5.50575L12.2169 1.26953ZM11.4276 13.1807H12.6737L4.62961 2.54495H3.29232L11.4276 13.1807Z" fill="currentColor"></path></g></svg></a><a href="https://www.facebook.com/closecrm" target="_blank" class="g--footer-social-link w-inline-block"><svg xmlns="http://www.w3.org/2000/svg" width="100%" viewBox="0 0 16 16" fill="none"><g opacity="0.7" clip-path="url(#clip0_168_235)"><path d="M8 0C3.58176 0 0 3.58176 0 8C0 11.7517 2.58304 14.8998 6.06752 15.7645V10.4448H4.41792V8H6.06752V6.94656C6.06752 4.22368 7.29984 2.9616 9.97312 2.9616C10.48 2.9616 11.3546 3.06112 11.7123 3.16032V5.37632C11.5235 5.35648 11.1955 5.34656 10.7882 5.34656C9.47648 5.34656 8.9696 5.84352 8.9696 7.13536V8H11.5827L11.1338 10.4448H8.9696V15.9414C12.9309 15.463 16.0003 12.0902 16.0003 8C16 3.58176 12.4182 0 8 0Z" fill="currentColor"></path></g></svg></a></div></div>

<!-- ===== Inline analytics and utility scripts =====
     CDN scripts (jQuery, Webflow chunks, instant.page, form-validation,
     utm.min.js, modals.min.js) are output by wp_footer() below via the
     wp_enqueue_script() calls in functions.php. -->
<!-- Partnerstack -->
<script type="text/javascript">(function() {var gs = document.createElement('script');gs.src = 'https://js.partnerstack.com/v1/';gs.type = 'text/javascript';gs.async = 'true';gs.onload = gs.onreadystatechange = function() {var rs = this.readyState;if (rs && rs != 'complete' && rs != 'loaded') return;try {growsumo._initialize('pk_fvw9UcLg5UzWzE5GJWUmKtVnqABgEBq4'); if (typeof(growsumoInit) === 'function') {growsumoInit();}} catch (e) {}};var s = document.getElementsByTagName('script')[0];s.parentNode.insertBefore(gs, s);})();</script>

<!-- G2 -->
<script>(function (c, p, d, u, id, i) {
  id = ''; // Optional Custom ID for user in your system
  u = 'https://tracking.g2crowd.com/attribution_tracking/conversions/' + c + '.js?p=' + encodeURI(p) + '&e=' + id;
  i = document.createElement('script');
  i.type = 'application/javascript';
  i.async = true;
  i.src = u;
  d.getElementsByTagName('head')[0].appendChild(i);
}("5010", document.location.href, document));</script>

<script>
  !function(){var analytics=window.analytics=window.analytics||[];if(!analytics.initialize)if(analytics.invoked)window.console&&console.error&&console.error("Segment snippet included twice.");else{analytics.invoked=!0;analytics.methods=["trackSubmit","trackClick","trackLink","trackForm","pageview","identify","reset","group","track","ready","alias","debug","page","once","off","on","addSourceMiddleware","addIntegrationMiddleware","setAnonymousId","addDestinationMiddleware"];analytics.factory=function(e){return function(){var t=Array.prototype.slice.call(arguments);t.unshift(e);analytics.push(t);return analytics}};for(var e=0;e<analytics.methods.length;e++){var key=analytics.methods[e];analytics[key]=analytics.factory(key)}analytics.load=function(key,e){var t=document.createElement("script");t.type="text/javascript";t.async=!0;t.src="https://cdn.segment.com/analytics.js/v1/" + key + "/analytics.min.js";var n=document.getElementsByTagName("script")[0];n.parentNode.insertBefore(t,n);analytics._loadOptions=e};analytics._writeKey="2gl2hp11u7";;analytics.SNIPPET_VERSION="4.15.3";
  analytics.load("2gl2hp11u7");
  analytics.page();
  }}();
</script>

<!-- Segment Event Code -->
<script>
window.addEventListener('load', function(event) {
    var analyticsLinks = document.querySelectorAll('a, button');

    for (var i = 0; i < analyticsLinks.length; i++) {
        analyticsLinks[i].addEventListener('click', function(e) {
            e = e || window.event;
            var target = e.currentTarget || e.target || e.srcElement;
            var text = target.innerText || target.textContent || '';

            analytics.track('Link Clicked', {
                cta_text: text.replace(/  +/g, ' ').replace(/(\r\n|\n|\r)/gm, ""),
                cta_url: target.href,
                cta_id: target.id,
                cta_class: target.className
            });
        });
    }
});
</script>
<!-- Improvement to scrolling performance -->
<script>jQuery.event.special.touchstart={setup:function(e,t,s){this.addEventListener("touchstart",s,{passive:!t.includes("noPreventDefault")})}},jQuery.event.special.touchmove={setup:function(e,t,s){this.addEventListener("touchmove",s,{passive:!t.includes("noPreventDefault")})}},jQuery.event.special.wheel={setup:function(e,t,s){this.addEventListener("wheel",s,{passive:!0})}},jQuery.event.special.mousewheel={setup:function(e,t,s){this.addEventListener("mousewheel",s,{passive:!0})}};</script>

<!-- UTM Cookie Management -->

<!--
<script>function getCookie(e){if(match=document.cookie.match(RegExp(encodeURIComponent(e)+"=([^;]+)")))return decodeURIComponent(match[1])}function setCookie(e,o,t,i,n){if(n){var a=new Date;a.setTime(a.getTime()+24*n*36e5);var m="; expires="+a.toGMTString()}else m="";document.cookie=encodeURIComponent(e)+"="+encodeURIComponent(o)+m+"; domain="+t+"; path="+i}function deleteCookie(e,o,t){document.cookie=encodeURIComponent(e)+"="+(o?";domain="+o:"")+(t?";path="+t:"")+";expires=Thu, 01 Jan 1970 00:00:01 GMT"}function setTLDCookie(e,o,t){setCookie(e,o,window.location.hostname.split(".").slice(-2).join("."),"/",t)}function deleteTLDCookie(e){deleteCookie(e,window.location.hostname.split(".").slice(-2).join("."),"/")}function getUrlParam(e){var o=RegExp("[?&]"+e+"=([^&]*)").exec(window.location.search);return o&&decodeURIComponent(o[1].replace(/\+/g," "))}
  
var utm_names = [
  'utm_campaign',
  'utm_source',
  'utm_medium',
  'utm_content',
  'utm_term',
  'gclid',
];

function getLastTouchCookie(name) {
  return getCookie(name) || getCookie(name + '_last');
}

function deleteLastTouchCookie(name) {
  deleteTLDCookie(name);
  deleteTLDCookie(name + '_last');
}

$(document).ready(function () {
  if (!utm_names.some(getUrlParam)) {
    return;
  }

  var firstTouchCookies = utm_names.map((suffixlessName) => getCookie(suffixlessName + '_first')).filter(cookie => Boolean(cookie));
  if (firstTouchCookies.length === 0) {
    utm_names.forEach(function (suffixlessName) {
      var firstTouchCookieName = suffixlessName + '_first';
      var urlParamValue = getUrlParam(suffixlessName);
      if (urlParamValue) {
        setTLDCookie(firstTouchCookieName, urlParamValue, 36500);
      }
    });
  }

  utm_names.forEach(function (suffixlessName) {
    var urlParamValue = getUrlParam(suffixlessName);
    if (urlParamValue) {
      var lastTouchCookie = getLastTouchCookie(suffixlessName);
      if (lastTouchCookie && (lastTouchCookie !== urlParamValue)) {
        deleteLastTouchCookie(suffixlessName);
      }
      setTLDCookie(suffixlessName + '_last', urlParamValue, 36500);
    } else {
      deleteLastTouchCookie(suffixlessName);
    }
  });
});
</script>

-->

<!-- Translation Selector -->
<script>$(document).ready((function(){let n=window.location.origin,t=window.location.pathname;"/es"!==t.substring(0,3)&&"/pt"!==t.substring(0,3)&&"/de"!==t.substring(0,3)&&"/fr"!==t.substring(0,3)||(t=t.substring(3)),$("#translation-selector").on("change",(function(){let i=$(this).val(),o=n+i+t;window.location.href=o}))}));</script>

<!-- 
  Script to clean up bad segment user IDs as per https://github.com/closeio/webflow-js/issues/10
  TODO: This can all be removed once the BI team is satisfied that we have clean attribution data.
-->
<script>
  (function(window) {
    window.analytics.ready(() => {
      // Working inside of a try-catch block as some analytics features could be blocked
      // or missing due to ad/tracking blockers.
      try {
        const anonId = window.analytics.user().anonymousId();
        const userId = window.analytics.user().id();

        // Bail out if userId is not set or already a "good" id.
        if (!userId || userId.startsWith('user_')) {
          return;
        }

        // If a bad user id is detected, clear it out by resetting.
        // Then restore the original anonymous id.
        window.analytics.reset()
        window.analytics.setAnonymousId(anonId);        
      } catch (err) {
        console.error(err);
      }
    });
  })(window);
</script>

<script>
const accSettings = {
  speed: 300,
  oneOpen: true,
  offsetAnchor: true,
  offsetFromTop: 180,
  scrollTopDelay: 400,
  classes: {
    accordion: 'js-accordion',
    header: 'js-accordion-header',
    item: 'js-accordion-item',
    body: 'js-accordion-body',
    icon: 'js-accordion-icon',
    active: 'active',
  }
};

const prefix = accSettings.classes;

const accordion = (function(){
  const accordionElem = $(`.${prefix.accordion}`);
  const activeClass = prefix.active;

  return {
    init: function(settings) {
      $.extend(accSettings, settings); 

      accordion.setInitialState();

      const $firstItem = $(`.${prefix.item}`).first().addClass(activeClass);
      $firstItem.find(`.${prefix.header} > .${prefix.icon}`).addClass(activeClass);
      $firstItem.find(`> .${prefix.body}`).show();

      accordion.updateImages();

      accordionElem.find(`.${prefix.header}`).on('click', function() {
        accordion.toggle($(this));
        if (accSettings.offsetAnchor && window.innerWidth >= 992) {
          setTimeout(() => {
            $('html').animate({scrollTop: $(this).offset().top - accSettings.offsetFromTop}, accSettings.speed);
          }, accSettings.scrollTopDelay);
        }
      });

      // Handle resize (optional)
      $(window).on('resize', function() {
        accordion.updateImages();
      });
    },

    setInitialState: function() {
      if (window.innerWidth >= 992) {
        $('.accordion-image').hide();
      } else {
        $('.accordion-image').show();
        $('.accordion-image-holder').empty(); // No image cloning on small screens
      }
    },

    toggle: function($header) {
      const $clickedItem = $header.closest(`.${prefix.item}`);

      if (accSettings.oneOpen) {
        accordionElem.find(`.${prefix.item}`).not($clickedItem).each(function() {
          $(this)
            .removeClass(activeClass)
            .find(`> .${prefix.header} > .${prefix.icon}`).removeClass(activeClass);
          $(this).find(`> .${prefix.body}`).slideUp(accSettings.speed);
        });
      }

      $clickedItem.toggleClass(activeClass);
      $header.find(`> .${prefix.icon}`).toggleClass(activeClass);
      $clickedItem.find(`> .${prefix.body}`).stop().slideToggle(accSettings.speed);

      accordion.updateImages();
    },

    updateImages: function() {
      const $holder = $('.accordion-image-holder');

      if (window.innerWidth >= 992) {
        // Desktop behavior
        $('.accordion-image').hide();

        const $activeItem = $(`.${prefix.item}.${activeClass}`);
        const $image = $activeItem.find('.accordion-image');

        if ($image.length) {
          const $clonedImage = $image.clone().show();
          $holder.fadeOut(accSettings.speed, function() {
            $holder.empty().append($clonedImage).fadeIn(accSettings.speed);
          });
        } else {
          $holder.fadeOut(accSettings.speed, function() {
            $holder.empty();
          });
        }
      } else {
        // Mobile behavior
        $('.accordion-image').show();
        $holder.empty().hide();
      }
    }
  }
})();

$(document).ready(function(){
  accordion.init(accSettings);
});
</script>

<?php
/**
 * wp_footer() outputs all footer-enqueued scripts registered in
 * functions.php: jQuery, Webflow schunks, the page-specific bundle,
 * instant.page, form-validation, utm.min.js, and modals.min.js.
 */
wp_footer();
?>
</body>
</html>
