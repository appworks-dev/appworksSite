/*
 * Google Analytics (GA4, G-LNLW0CSSLT) for every page. One file, so the rules
 * below live in one place instead of in an inline block on each page.
 *
 * Two things it does beyond the stock gtag snippet. See
 * docs/TRAFFIC-ANALYSIS-2026-12-07.md for the data behind both.
 *
 * 1. Production only. The tag used to fire wherever a copy of the site ran:
 *    app-works.dev, appworks.mpanel.app and localhost made up ~9% of all
 *    recorded sessions. Elsewhere gtag() is a no-op, so callers such as
 *    contact.js need no guard.
 *
 * 2. Suspected bots are LABELLED, not dropped. Each visit sets the user
 *    property `suspected_bot` to the reason, or to "no". Labelling keeps the
 *    data and lets us check the rule before trusting it; filter on it in
 *    reports. It needs a user-scoped custom dimension named suspected_bot in
 *    GA Admin -> Custom definitions, or GA will not show it.
 *      webdriver - the browser says it is automated (Puppeteer, Playwright,
 *                  Selenium and Lighthouse runs)
 *      ua        - the user agent names a headless browser or a crawler
 *      screen    - a screen size that, on this site, came only from bots:
 *                  1280x1200 (~1,450 sessions, 0 engaged), 800x600 (the
 *                  headless default) and four more with near-zero engagement
 *    These do not catch everything: the Amsterdam/Dublin link scanners use a
 *    normal 1920x1080 Chrome. The report-side filter in the analysis doc
 *    is still needed for those.
 */
(function () {
    var MEASUREMENT_ID = 'G-LNLW0CSSLT';
    var PRODUCTION_HOSTS = ['app-works.app', 'www.app-works.app'];
    var BOT_SCREENS = ['1280x1200', '800x600', '1024x2160', '1366x900', '1800x1125', '1366x1366'];

    window.dataLayer = window.dataLayer || [];

    if (PRODUCTION_HOSTS.indexOf(window.location.hostname) === -1) {
        window.gtag = function () {};
        return;
    }

    window.gtag = function () { window.dataLayer.push(arguments); };

    var reason = 'no';
    if (navigator.webdriver === true) {
        reason = 'webdriver';
    } else if (/HeadlessChrome|Lighthouse|PhantomJS|bot\b|crawler|spider/i.test(navigator.userAgent)) {
        reason = 'ua';
    } else if (window.screen && BOT_SCREENS.indexOf(screen.width + 'x' + screen.height) !== -1) {
        reason = 'screen';
    }

    gtag('js', new Date());
    gtag('set', 'user_properties', { suspected_bot: reason });
    gtag('config', MEASUREMENT_ID);

    var tag = document.createElement('script');
    tag.async = true;
    tag.src = 'https://www.googletagmanager.com/gtag/js?id=' + MEASUREMENT_ID;
    document.head.appendChild(tag);
})();
