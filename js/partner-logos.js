/**
 * Centralized Partner Logos Configuration
 * Single source of truth for all partner logos across the website
 *
 * EDIT THIS FILE TO:
 * - Add new partners
 * - Update partner logo URLs
 * - Remove partners
 * - Change partner categories
 *
 * All pages reference partners by their key (e.g., 'insajder', 'qpr')
 * and pull the logo URL from this file automatically.
 */

const PARTNERS = {
    // ==========================================
    // MEDIA PARTNERS
    // ==========================================
    'insajder': {
        name: 'Insajder',
        logo: 'https://appworks.mpanel.app/image/cache/original/files/images/insajder-logo-generic-removebg-preview.png?crop=true',
        w: 471, h: 138,
        url: '#',
        category: 'media',
        featured: true // Shows on homepage
    },
    'politika': {
        name: 'Politika',
        logo: 'https://app-works.app/images/Politika.png',
        w: 291, h: 98,
        url: '#',
        category: 'media',
        featured: true
    },
    'dan': {
        name: 'DAN',        logo: 'https://appworks.mpanel.app/image/cache/original/files/images/dan-logo-white.png?crop=true',
        w: 190, h: 77,
        url: '#',
        category: 'media',
        featured: true
    },
    'vecer': {
        name: 'Večer',
        logo: 'https://appworks.mpanel.app/image/cache/original/files/images/images-13-removebg-preview.png?crop=true',
        w: 421, h: 120,
        url: '#',
        category: 'media',
        featured: true
    },
    'media24': {
        name: 'Media 24',
        logo: 'https://appworks.mpanel.app/image/cache/original/files/images/logo-white.png?crop=true',
        w: 684, h: 212,
        url: '#',
        category: 'media',
        featured: true
    },
    'hrt': {
        name: 'HRT',
        logo: 'https://appworks.mpanel.app/image/cache/original/files/images/hrvatska-radiotelevizija-logo.png?crop=true',
        w: 960, h: 474,
        url: '#',
        category: 'media',
        featured: true
    },
    'rts': {
        name: 'RTS',
        logo: 'https://appworks.mpanel.app/image/cache/original/files/images/radio-televizija-srbije-logo.png?crop=true',
        w: 1200, h: 875,
        url: '#',
        category: 'media',
        featured: true
    },
    'ringier': {
        name: 'Ringier',
        logo: 'https://appworks.mpanel.app/image/cache/original/files/images/images-24-removebg-preview.png?crop=true',
        w: 659, h: 148,
        url: '#',
        category: 'media',
        featured: true
    },
    'n1': {
        name: 'N1',
        logo: 'https://appworks.mpanel.app/image/cache/original/files/images/unnamed-8-removebg-preview.png?crop=true',
        w: 401, h: 263,
        url: '#',
        category: 'media',
        featured: true
    },
    'dpg': {
        name: 'DPG Media',
        logo: 'https://appworks.mpanel.app/image/cache/original/files/images/dpgmediaog-removebg-preview-1768490527.png?crop=true',
        w: 437, h: 170,
        url: '#',
        category: 'media',
        featured: true
    },
    'euronews': {
        name: 'Euronews',        logo: 'https://appworks.mpanel.app/image/cache/original/files/images/images-23-removebg-preview.png?crop=true',
        w: 447, h: 303,
        url: '#',
        category: 'media',
        featured: true
    },
    'danas': {
        name: 'Danas',
        logo: 'https://appworks.mpanel.app/image/cache/original/files/images/donacije-removebg-preview.png?crop=true',
        w: 441, h: 142,
        url: '#',
        category: 'media',
        featured: true
    },
    'hanza-media': {
        name: 'Hanza Media',        logo: 'https://appworks.mpanel.app/image/cache/original/files/images/1707230054179-removebg-preview-1.png?crop=true',
        w: 159, h: 89,
        url: '#',
        category: 'media',
        featured: true
    },
    'nova-s': {
        name: 'Nova S',
        logo: 'https://appworks.mpanel.app/image/cache/original/files/images/logo-nova-rs-2-725x408-removebg-preview.png?crop=true',
        w: 378, h: 375,
        url: '#',
        category: 'media',
        featured: true
    },
    'rtcg': {
        name: 'RTCG',
        logo: 'https://appworks.mpanel.app/image/cache/original/files/images/channels4-profile-2-removebg-preview-1768488596.png?crop=true',
        w: 436, h: 158,
        url: '#',
        category: 'media',
        featured: true
    },
    'wmg': {
        name: 'WMG',
        logo: 'https://appworks.mpanel.app/image/cache/original/files/images/images-16-removebg-preview.png?crop=true',
        w: 153, h: 56,
        url: '#',
        category: 'media',
        featured: true
    },
    'tanjug': {
        name: 'Tanjug',
        logo: 'https://appworks.mpanel.app/image/cache/original/files/images/header-logo.png?crop=true',
        w: 236, h: 88,
        url: '#',
        category: 'media',
        featured: true
    },
    'sat': {
        name: 'SAT Media',
        logo: 'https://appworks.mpanel.app/image/cache/original/files/images/unnamed-4-1-removebg-preview.png?crop=true',
        w: 278, h: 135,
        url: '#',
        category: 'media',
        featured: true
    },
    'krik': {
        name: 'KRIK',
        logo: 'https://appworks.mpanel.app/image/cache/original/files/images/krik-logo-white.png?crop=true',
        w: 219, h: 93,
        url: '#',
        category: 'media',
        featured: true
    },
    'dnevnik': {
        name: 'Dnevnik',
        logo: 'https://appworks.mpanel.app/image/cache/original/files/images/images-15-removebg-preview.png?crop=true',
        w: 600, h: 84,
        url: '#',
        category: 'media',
        featured: false
    },
    'mozzart': {
        name: 'Mozzart',        logo: 'https://appworks.mpanel.app/image/cache/original/files/images/idwdlqqdwb-logos.png?crop=true',
        w: 820, h: 78,        url: 'https://www.mozzartsport.com/',
        category: 'media',
        featured: false
    },
    'hrvatski-telekom': {
        name: 'tportal',        logo: 'https://appworks.mpanel.app/image/cache/original/files/images/2592668-removebg-preview.png?crop=true',
        w: 359, h: 146,        url: 'https://www.tportal.hr/',
        category: 'media',
        featured: false
    },
    'fraktura': {
        name: 'Fraktura',
        logo: 'https://appworks.mpanel.app/image/cache/original/files/images/fraktura-logo-crni-525-x120.png?crop=true',
        w: 525, h: 120,
        url: '#',
        category: 'media',
        featured: false
    },
    'ipsos': {
        name: 'IPSOS',
        logo: 'https://app-works.app/images/appworksPartners/Media/IPSOS.png',
        w: 300, h: 274,
        url: '#',
        category: 'media',
        featured: false
    },
    'fonet': {
        name: 'FONET',
        logo: 'https://appworks.mpanel.app/image/cache/original/files/images/fonet-logo-removebg-preview.png?crop=true',
        w: 483, h: 133,
        url: '#',
        category: 'media',
        featured: false
    },
    'oslobodjenje': {
        name: 'Oslobođenje',
        logo: 'https://app-works.app/images/appworksPartners/Media/Oslobodjenje.png',
        w: 1139, h: 395,
        url: '#',
        category: 'media',
        featured: false
    },
    'financial-afrik': {
        name: 'Financial Afrik',
        logo: 'https://appworks.mpanel.app/image/cache/original/files/images/financialafrik-logo.png?crop=true',
        w: 2560, h: 419,
        url: '#',
        category: 'media',
        featured: false
    },
    'newsmax': {
        name: 'Newsmax',
        logo: 'https://app-works.app/images/appworksPartners/Media/newsmax.png',
        w: 3840, h: 915,
        url: '#',
        category: 'media',
        featured: false
    },
    'geopoetika': {
        name: 'Geopoetika',
        logo: 'https://appworks.mpanel.app/image/cache/original/files/images/geopoetika-logo-footer.png?crop=true',
        w: 129, h: 47,
        url: '#',
        category: 'media',
        featured: false
    },
    'motus-media': {
        name: 'Motus Media',
        logo: 'https://appworks.mpanel.app/image/cache/original/files/images/motus-media-grupa-logo-removebg-preview.png?crop=true',
        w: 139, h: 112,
        url: '#',
        category: 'media',
        featured: false
    },
    'fena': {
        name: 'FENA',
        logo: 'https://appworks.mpanel.app/image/cache/original/files/images/no-image-removebg-preview.png?crop=true',
        w: 524, h: 186,
        url: '#',
        category: 'media',
        featured: false
    },
    'boom93': {
        name: 'Boom 93',
        logo: 'https://appworks.mpanel.app/image/cache/original/files/images/boom93-social-removebg-preview.png?crop=true',
        w: 690, h: 362,
        url: '#',
        category: 'media',
        featured: false
    },
    'anem': {
        name: 'ANEM',
        logo: 'https://appworks.mpanel.app/image/cache/original/files/images/anem-logo-12-removebg-preview.png?crop=true',
        w: 398, h: 205,
        url: '#',
        category: 'media',
        featured: false
    },
    'pc-press': {
        name: 'PC Press',
        logo: 'https://app-works.app/images/appworksPartners/Media/PC Press.png',
        w: 512, h: 512,
        url: '#',
        category: 'media',
        featured: false
    },
    'tocka': {
        name: 'Točka',
        logo: 'https://appworks.mpanel.app/image/cache/original/files/images/images-20-removebg-preview.png?crop=true',
        w: 224, h: 49,
        url: '#',
        category: 'media',
        featured: false
    },
    'telesport': {
        name: 'Telesport',
        logo: 'https://appworks.mpanel.app/image/cache/original/files/images/logotelesoprtwhite-382x235-1trans.png?crop=true',
        w: 382, h: 235,
        url: '#',
        category: 'media',
        featured: false
    },

    // ==========================================
    // SPORTS PARTNERS
    // ==========================================
    'qpr': {
        name: 'Queens Park Rangers',
        logo: 'https://app-works.app/images/appworksPartners/Featured/QPR.png',
        w: 1200, h: 1200,
        url: '#',
        category: 'sports',
        featured: true
    },
    'esake': {
        name: 'ESAKE',
        logo: 'https://appworks.mpanel.app/image/cache/original/files/images/stoiximan-gbl-logo-extreme-vertical-white-rgb2.png?crop=true',
        w: 1638, h: 1518,
        url: '#',
        category: 'sports',
        featured: true
    },
    'fk-partizan': {
        name: 'FK Partizan',
        logo: 'https://appworks.mpanel.app/image/cache/original/files/images/fk-partizan-logo.png?crop=true',
        w: 400, h: 586,
        url: '#',
        category: 'sports',
        featured: true
    },
    'hks': {
        name: 'HKS',
        logo: 'https://app-works.app/images/appworksPartners/Featured/HKS.png',
        w: 2560, h: 1438,
        url: '#',
        category: 'sports',
        featured: true
    },
    'pao': {
        name: 'Panathinaikos',
        logo: 'https://app-works.app/images/appworksPartners/Featured/PAO.png',
        w: 1200, h: 1200,
        url: '#',
        category: 'sports',
        featured: true
    },
    'leeds': {
        name: 'Leeds United',
        logo: 'https://app-works.app/images/appworksPartners/Featured/Leeds.png',
        w: 1200, h: 1473,
        url: '#',
        category: 'sports',
        featured: true
    },
    'peristeri': {
        name: 'Peristeri',
        logo: 'https://appworks.mpanel.app/image/cache/original/files/images/8akygu1764154144.png?crop=true',
        w: 512, h: 512,
        url: '#',
        category: 'sports',
        featured: false
    },
    'savez-skolski-sport': {
        name: 'Savez za školski sport',
        logo: 'https://app-works.app/images/appworksPartners/Sports/Savez za skolski sport.png',
        w: 151, h: 153,
        url: '#',
        category: 'sports',
        featured: false
    },
    'futsal-partizan': {
        name: 'Futsal Partizan',
        logo: 'https://app-works.app/images/appworksPartners/Sports/futsal-partizan-logo.png',
        w: 585, h: 720,
        url: '#',
        category: 'sports',
        featured: false
    },

    // ==========================================
    // NEW MEDIA PARTNERS (January 2026)
    // ==========================================
    'italpress': {
        name: 'Italpress',
        logo: 'https://appworks.mpanel.app/image/cache/original/files/images/italpress-logo-vector-removebg-preview-1768552125.png?crop=true',
        w: 600, h: 160,
        url: '#',
        category: 'media',
        featured: true
    },
    'star': {
        name: 'Star',
        logo: 'https://appworks.mpanel.app/image/cache/original/files/images/images-20-removebg-preview-1.png?crop=true',
        w: 197, h: 68,
        url: '#',
        category: 'media',
        featured: true
    },
    'rtv-budva': {
        name: 'RTV Budva',        logo: 'https://appworks.mpanel.app/image/cache/original/files/images/logo-rtb-1-removebg-preview-1.png?crop=true',
        w: 594, h: 420,
        url: '#',
        category: 'media',
        featured: false
    },
    'varadzinske': {
        name: 'Varaždinske',
        logo: 'https://appworks.mpanel.app/image/cache/original/files/images/logo-invert.png?crop=true',
        w: 360, h: 102,
        url: '#',
        category: 'media',
        featured: false
    },
    'riportal': {
        name: 'Riportal',
        logo: 'https://appworks.mpanel.app/image/cache/original/files/images/riportal-logo-removebg-preview.png?crop=true',
        w: 354, h: 114,
        url: '#',
        category: 'media',
        featured: false
    },
    'infovranjske': {
        name: 'InfoVranjske',
        logo: 'https://appworks.mpanel.app/image/cache/original/files/images/logo-infovranjske-xx-x-153.png?crop=true',
        w: 301, h: 153,
        url: '#',
        category: 'media',
        featured: false
    },
    'radio-magnum': {
        name: 'Radio Magnum',
        logo: 'https://appworks.mpanel.app/image/cache/original/files/images/magnum-logo-7.png?crop=true',
        w: 325, h: 62,
        url: '#',
        category: 'media',
        featured: false
    },
    'novi-tednik': {
        name: 'Novi Tednik',        logo: 'https://appworks.mpanel.app/image/cache/original/files/images/images-18.png?crop=true',
        w: 737, h: 271,
        url: '#',
        category: 'media',
        featured: false
    },
    'novski': {
        name: 'Novski',
        logo: 'https://appworks.mpanel.app/image/cache/original/files/images/novski-vrh-logo.png?crop=true',
        w: 272, h: 90,
        url: '#',
        category: 'media',
        featured: false
    },
    'star-gr': {
        name: 'Star Channel Greece',
        logo: 'https://appworks.mpanel.app/image/cache/original/files/images/star-channel-greece-logosvg.png?crop=true',
        w: 2560, h: 1066,
        url: '#',
        category: 'media',
        featured: false
    },
    'dnevno-hr': {
        name: 'Dnevno HR',
        logo: 'https://app-works.app/images/appworksPartners/Media/Dnevno Hr.png',
        w: 512, h: 113,
        url: '#',
        category: 'media',
        featured: false
    },
    'ora-de-sibiu': {
        name: 'Ora De Sibiu',
        logo: 'https://app-works.app/images/appworksPartners/Media/Ora De Sibiu.png',
        w: 1094, h: 408,
        url: '#',
        category: 'media',
        featured: false
    },
    'zagreb-info': {
        name: 'Zagreb Info',
        logo: 'https://app-works.app/images/appworksPartners/Media/Zagreb Info.png',
        w: 240, h: 59,
        url: '#',
        category: 'media',
        featured: false
    },

    // ==========================================
    // ADDED 2026-07-29
    // ==========================================
    'superliga': {
        name: 'Superliga Srbije',
        logo: 'https://appworks.mpanel.app/image/cache/original/files/images/msls-logo-v.png?crop=true',
        w: 407, h: 525,
        url: 'https://www.superliga.rs/',
        category: 'sports',
        featured: true
    },
    'crta': {
        name: 'CRTA',        logo: 'https://appworks.mpanel.app/image/cache/original/files/images/channels4-banner-removebg-preview.png?crop=true',
        w: 345, h: 173,
        url: 'https://crta.rs/',
        category: 'media',
        featured: true
    },
    'balkantrip': {
        name: 'Balkan Trip',        logo: 'https://appworks.mpanel.app/image/cache/original/files/images/balkan-trip.png?crop=true',
        w: 230, h: 130,
        url: 'https://balkantrip.tv/',
        category: 'media',
        featured: true
    },
    'srna': {
        name: 'SRNA',        logo: 'https://appworks.mpanel.app/image/cache/original/files/images/share-image-removebg-preview-1.png?crop=true',
        w: 308, h: 259,
        url: 'https://www.srna.rs/',
        category: 'media',
        featured: true
    },
    'sam': {
        name: 'SAM',
        logo: 'https://appworks.mpanel.app/image/cache/original/files/images/sam-15-godina-logo.png?crop=true',
        w: 61, h: 90,
        url: 'https://www.sam.org.rs/',
        category: 'media',
        featured: true
    },

    // ==========================================
    // ADDED 2026-12-02
    // `plate: true` puts the logo on a white tile (see buildLogoImg in
    // partner-loader.js): BIRN, Demagog and Kanal 77 are dark artwork on
    // transparent and vanish on #200A24. The artwork itself is not altered.
    // ==========================================
    'anp': {
        name: 'ANP',
        logo: 'https://appworks.mpanel.app/image/cache/original/files/images/logo-blauw-wit-fea3bjpg-1200x630-1.png?crop=true',
        w: 1200, h: 630,
        url: 'https://www.anp.nl/',
        category: 'media',
        featured: true
    },
    'belga': {
        name: 'Belga',
        logo: 'https://appworks.mpanel.app/image/cache/original/files/images/belga-cmyk.png?crop=true',
        w: 400, h: 196,
        url: 'https://www.belga.be/',
        category: 'media',
        featured: true
    },
    'ritzau': {
        name: 'Ritzau',
        logo: 'https://appworks.mpanel.app/image/cache/original/files/images/ritzau-logo-symbol-1.png?crop=true',
        w: 918, h: 196,
        url: 'https://ritzau.com/',
        category: 'media',
        featured: true
    },
    'bhrt': {
        name: 'BHRT',
        logo: 'https://appworks.mpanel.app/image/cache/original/files/images/logo-of-bhrt-1998-svg.png?crop=true',
        w: 1280, h: 427,
        url: 'https://www.bhrt.ba/',
        category: 'media',
        featured: true
    },
    'birn': {
        name: 'BIRN',
        logo: 'https://appworks.mpanel.app/image/cache/original/files/images/birn-logo-700x479.png?crop=true',
        w: 700, h: 479,
        url: 'https://birn.eu.com/',
        category: 'media',
        plate: true,
        featured: true
    },
    'demagog': {
        name: 'Demagog',
        logo: 'https://appworks.mpanel.app/image/cache/original/files/images/demagog-cele-logo-2022.png?crop=true',
        w: 2000, h: 750,
        url: 'https://demagog.cz/',
        category: 'media',
        plate: true,
        featured: true
    },
    'kanal77': {
        name: 'Kanal 77',
        logo: 'https://appworks.mpanel.app/image/cache/original/files/images/samohitovi.png?crop=true',
        w: 512, h: 512,
        url: 'https://kanal77.mk/',
        category: 'media',
        plate: true,
        featured: true
    },
    'rtnk': {
        name: 'RTV Nikšić',
        logo: 'https://appworks.mpanel.app/image/cache/original/files/images/rtnk-logopng.png?crop=true',
        w: 503, h: 386,
        url: 'https://rtnk.me/',
        category: 'media',
        featured: true
    },
    'mhf': {
        name: 'Macedonian Handball Federation',
        logo: 'https://appworks.mpanel.app/image/cache/original/files/images/images-30.png?crop=true',
        w: 250, h: 316,
        url: 'https://macedoniahandball.com.mk/',
        category: 'sports',
        featured: true
    },
};

// ==========================================
// HELPER FUNCTIONS
// ==========================================

/**
 * Get partner data by key
 * @param {string} key - Partner identifier key (e.g., 'insajder', 'qpr')
 * @returns {object|null} - Partner object or null if not found
 */
function getPartner(key) {
    return PARTNERS[key] || null;
}

/**
 * Get partner logo URL by key
 * @param {string} key - Partner identifier key
 * @returns {string} - Full URL to partner logo, or empty string if not found
 */
function getPartnerLogo(key) {
    return PARTNERS[key]?.logo || '';
}

/**
 * Get partner name by key
 * @param {string} key - Partner identifier key
 * @returns {string} - Partner display name
 */
function getPartnerName(key) {
    return PARTNERS[key]?.name || '';
}

/**
 * Get all partners
 * @returns {object} - All partners object
 */
function getAllPartners() {
    return PARTNERS;
}

/**
 * Get partners by category
 * @param {string} category - Category name ('media', 'sports', 'featured', or 'all')
 * @returns {object} - Filtered partners object
 */
function getPartnersByCategory(category) {
    if (category === 'featured') {
        // Return only featured partners (homepage)
        return Object.fromEntries(
            Object.entries(PARTNERS).filter(([key, data]) => data.featured === true)
        );
    } else if (category === 'media' || category === 'sports') {
        // Return partners by category
        return Object.fromEntries(
            Object.entries(PARTNERS).filter(([key, data]) => data.category === category)
        );
    }

    // Return all partners
    return PARTNERS;
}

/**
 * Intrinsic size attributes for a partner, or '' when the entry has none.
 *
 * Kept as a helper rather than inlined twice because the two renderers below
 * build their markup as strings. js/partner-loader.js does the same job on real
 * DOM nodes in buildLogoImg(); that is the path every page actually uses, and
 * the reasoning for why width/height matter here is written up there.
 */
function dimAttrs(partner) {
    return (partner.w && partner.h) ? ` width="${partner.w}" height="${partner.h}"` : '';
}

/**
 * Render partner logo as HTML
 * @param {string} key - Partner key
 * @param {string} cssClass - Optional CSS classes for the img tag
 * @returns {string} - HTML img tag
 */
function renderPartnerLogo(key, cssClass = 'max-h-16 w-auto object-contain') {
    const partner = PARTNERS[key];
    if (!partner) return '';

    return `<img loading="lazy" decoding="async" src="${partner.logo}" alt="${partner.name}" class="${cssClass}"${dimAttrs(partner)}>`;
}

/**
 * Render partner as clickable link with logo
 * @param {string} key - Partner key
 * @param {string} imgClass - CSS classes for the img tag
 * @param {string} linkClass - CSS classes for the anchor tag
 * @returns {string} - HTML anchor tag with img
 */
function renderPartnerLink(key, imgClass = 'max-h-16 w-auto object-contain', linkClass = '') {
    const partner = PARTNERS[key];
    if (!partner) return '';

    return `
        <a href="${partner.url}" target="_blank" class="${linkClass}">
            <img loading="lazy" decoding="async" src="${partner.logo}" alt="${partner.name}" class="${imgClass}"${dimAttrs(partner)}>
        </a>
    `;
}

// ==========================================
// EXPORTS
// ==========================================

// Export for use in other scripts
if (typeof module !== 'undefined' && module.exports) {
    module.exports = {
        PARTNERS,
        getPartner,
        getPartnerLogo,
        getPartnerName,
        getAllPartners,
        getPartnersByCategory,
        renderPartnerLogo,
        renderPartnerLink
    };
}
