<?php

declare(strict_types=1);

namespace OursPrivacy\Batch\BatchCreateParams\Event;

use OursPrivacy\Batch\BatchCreateParams\Event\DefaultProperties\IsBot;
use OursPrivacy\Core\Attributes\Optional;
use OursPrivacy\Core\Concerns\SdkModel;
use OursPrivacy\Core\Contracts\BaseModel;

/**
 * These properties are used throughout the Ours app to pass known values onto destinations.
 *
 * @phpstan-import-type IsBotVariants from \OursPrivacy\Batch\BatchCreateParams\Event\DefaultProperties\IsBot
 * @phpstan-import-type IsBotShape from \OursPrivacy\Batch\BatchCreateParams\Event\DefaultProperties\IsBot
 *
 * @phpstan-type DefaultPropertiesShape = array{
 *   _efTransactionID?: string|null,
 *   activeDuration?: float|null,
 *   adID?: string|null,
 *   adTouchAdID?: string|null,
 *   adTouchAdsetID?: string|null,
 *   adTouchCampaignID?: string|null,
 *   adTouchPlatform?: string|null,
 *   adTouchSource?: string|null,
 *   adct?: string|null,
 *   admitadUid?: string|null,
 *   adsetID?: string|null,
 *   affiliatlyV3?: string|null,
 *   alart?: string|null,
 *   aleid?: string|null,
 *   axwrt?: string|null,
 *   basisCid?: string|null,
 *   beeswaxAuctionID?: string|null,
 *   browserLanguage?: string|null,
 *   browserName?: string|null,
 *   browserVersion?: string|null,
 *   campaignID?: string|null,
 *   clickid?: string|null,
 *   clid?: string|null,
 *   cpuArchitecture?: string|null,
 *   currentURL?: string|null,
 *   dclid?: string|null,
 *   deviceModel?: string|null,
 *   deviceType?: string|null,
 *   deviceVendor?: string|null,
 *   duration?: float|null,
 *   encoding?: string|null,
 *   engineName?: string|null,
 *   engineVersion?: string|null,
 *   epik?: string|null,
 *   fbc?: string|null,
 *   fbclid?: string|null,
 *   fbp?: string|null,
 *   fv?: bool|null,
 *   gadCampaignid?: string|null,
 *   gadSource?: string|null,
 *   gbraid?: string|null,
 *   gcRefID?: string|null,
 *   gclid?: string|null,
 *   graid?: string|null,
 *   grclid?: string|null,
 *   host?: string|null,
 *   iframe?: bool|null,
 *   imRef?: string|null,
 *   ip?: string|null,
 *   irclickid?: string|null,
 *   isBot?: IsBotShape|null,
 *   katalysOfferID?: string|null,
 *   katalysPublisherID?: string|null,
 *   katalysTransactionID?: string|null,
 *   liFatID?: string|null,
 *   msclkid?: string|null,
 *   ndclid?: string|null,
 *   newS?: bool|null,
 *   obClickID?: string|null,
 *   oppref?: string|null,
 *   osName?: string|null,
 *   osVersion?: string|null,
 *   oursAd?: string|null,
 *   pageHash?: float|null,
 *   pathname?: string|null,
 *   qclid?: string|null,
 *   rdtCid?: string|null,
 *   receivedAt?: string|null,
 *   referrer?: string|null,
 *   referringDomain?: string|null,
 *   renshuUid?: string|null,
 *   sacid?: string|null,
 *   sccid?: string|null,
 *   screenHeight?: float|null,
 *   screenWidth?: float|null,
 *   sessionCount?: float|null,
 *   sid?: string|null,
 *   sr?: string|null,
 *   title?: string|null,
 *   ttclid?: string|null,
 *   ttdImpressionID?: string|null,
 *   twclid?: string|null,
 *   uafvl?: string|null,
 *   userAgent?: string|null,
 *   utmCampaign?: string|null,
 *   utmContent?: string|null,
 *   utmID?: string|null,
 *   utmMedium?: string|null,
 *   utmName?: string|null,
 *   utmSource?: string|null,
 *   utmTerm?: string|null,
 *   version?: string|null,
 *   viantClickID?: string|null,
 *   viantImpressionID?: string|null,
 *   wbraid?: string|null,
 *   webview?: bool|null,
 *   ylpcid?: string|null,
 * }
 */
final class DefaultProperties implements BaseModel
{
    /** @use SdkModel<DefaultPropertiesShape> */
    use SdkModel;

    /**
     * The Everflow affiliate Click (Transaction) ID, captured from the `_ef_transaction_id` URL parameter. Ex: ef_click_abc123 Leading and trailing whitespace is removed before validation.
     */
    #[Optional('_ef_transaction_id', nullable: true)]
    public ?string $_efTransactionID;

    /**
     * The total time in milliseconds this tab has been visible since the page loaded.
     */
    #[Optional(nullable: true)]
    public ?float $activeDuration;

    /**
     * The ad id detected in the session. This is set by the web sdk automatically. Leading and trailing whitespace is removed before validation.
     */
    #[Optional('ad_id', nullable: true)]
    public ?string $adID;

    /**
     * The platform ad id resolved by the Ours server for this event. Ex: 120212 Non-string input is converted to text before validation; clients should send a string. Leading and trailing whitespace is removed before validation.
     */
    #[Optional('ad_touch_ad_id', nullable: true)]
    public ?string $adTouchAdID;

    /**
     * The platform ad set or ad group id resolved by the Ours server for this event. Ex: 120211 Non-string input is converted to text before validation; clients should send a string. Leading and trailing whitespace is removed before validation.
     */
    #[Optional('ad_touch_adset_id', nullable: true)]
    public ?string $adTouchAdsetID;

    /**
     * The platform campaign id resolved by the Ours server for this event. Ex: 120210 Non-string input is converted to text before validation; clients should send a string. Leading and trailing whitespace is removed before validation.
     */
    #[Optional('ad_touch_campaign_id', nullable: true)]
    public ?string $adTouchCampaignID;

    /**
     * The ad platform resolved by the Ours server from the ad tag, ad ids, and click ids on this event. Ex: meta, google Non-string input is converted to text before validation; clients should send a string. Leading and trailing whitespace is removed before validation.
     */
    #[Optional('ad_touch_platform', nullable: true)]
    public ?string $adTouchPlatform;

    /**
     * Which signal the Ours server used to resolve the ad touch: ours_ad, url_ids, gad_campaignid, utm_id, or click_id. Non-string input is converted to text before validation; clients should send a string. Leading and trailing whitespace is removed before validation.
     */
    #[Optional('ad_touch_source', nullable: true)]
    public ?string $adTouchSource;

    /**
     * The AdRoll Click ID (adct) from the landing URL. Ex: adct123 Leading and trailing whitespace is removed before validation.
     */
    #[Optional(nullable: true)]
    public ?string $adct;

    /**
     * The Admitad (Mitgo) affiliate Click ID. Ex: admitad_uid_abc123 Leading and trailing whitespace is removed before validation.
     */
    #[Optional('admitad_uid', nullable: true)]
    public ?string $admitadUid;

    /**
     * The adset id detected in the session. This is set by the web sdk automatically. Leading and trailing whitespace is removed before validation.
     */
    #[Optional('adset_id', nullable: true)]
    public ?string $adsetID;

    /**
     * The raw Affiliatly tracking cookie value (affiliatly_v3), set by the Affiliatly script when a visitor lands from an affiliate link. Web-only. Ex: id_hash=abc&id_user=123&aff_uid=45 Leading and trailing whitespace is removed before validation.
     */
    #[Optional('affiliatly_v3', nullable: true)]
    public ?string $affiliatlyV3;

    /**
     * The AppLovin alart query parameter. Ex: alart123 Leading and trailing whitespace is removed before validation.
     */
    #[Optional(nullable: true)]
    public ?string $alart;

    /**
     * The AppLovin aleid query parameter. Ex: aleid123 Leading and trailing whitespace is removed before validation.
     */
    #[Optional(nullable: true)]
    public ?string $aleid;

    /**
     * The AppLovin pixel cookie value (_axwrt). Web-only. Leading and trailing whitespace is removed before validation.
     */
    #[Optional(nullable: true)]
    public ?string $axwrt;

    /**
     * The Basis DSP Click ID. Ex: basis_cid123 Leading and trailing whitespace is removed before validation.
     */
    #[Optional('basis_cid', nullable: true)]
    public ?string $basisCid;

    /**
     * The Beeswax (FreeWheel Buyer Cloud) auction ID, captured from the `{{AUCTION_ID}}` macro on creative click URLs. Ex: bx-auc-abc123 Leading and trailing whitespace is removed before validation.
     */
    #[Optional('beeswax_auction_id', nullable: true)]
    public ?string $beeswaxAuctionID;

    /**
     * The language of the browser, lowercased. Ex: en-us Leading and trailing whitespace is removed before validation.
     */
    #[Optional('browser_language', nullable: true)]
    public ?string $browserLanguage;

    /**
     * The name of the browser. Ex: Chrome Leading and trailing whitespace is removed before validation.
     */
    #[Optional('browser_name', nullable: true)]
    public ?string $browserName;

    /**
     * The version of the browser. Ex: 114.0 Leading and trailing whitespace is removed before validation.
     */
    #[Optional('browser_version', nullable: true)]
    public ?string $browserVersion;

    /**
     * The campaign id detected in the session. This is set by the web sdk automatically. Leading and trailing whitespace is removed before validation.
     */
    #[Optional('campaign_id', nullable: true)]
    public ?string $campaignID;

    /**
     * The Click ID. Ex: clickid123 Leading and trailing whitespace is removed before validation.
     */
    #[Optional(nullable: true)]
    public ?string $clickid;

    /**
     * The Generic Click ID. Ex: clid123 Leading and trailing whitespace is removed before validation.
     */
    #[Optional(nullable: true)]
    public ?string $clid;

    /**
     * The architecture of the CPU. Ex: amd64 Leading and trailing whitespace is removed before validation.
     */
    #[Optional('cpu_architecture', nullable: true)]
    public ?string $cpuArchitecture;

    /**
     * The full url (including query params) of the current page Leading and trailing whitespace is removed before validation.
     */
    #[Optional('current_url', nullable: true)]
    public ?string $currentURL;

    /**
     * The DoubleClick Click ID. Ex: dclid123 Leading and trailing whitespace is removed before validation.
     */
    #[Optional(nullable: true)]
    public ?string $dclid;

    /**
     * The model of the device. Ex: iPhone Leading and trailing whitespace is removed before validation.
     */
    #[Optional('device_model', nullable: true)]
    public ?string $deviceModel;

    /**
     * The type of device the user is using. Ex: mobile Leading and trailing whitespace is removed before validation.
     */
    #[Optional('device_type', nullable: true)]
    public ?string $deviceType;

    /**
     * The vendor of the device. Ex: Apple Leading and trailing whitespace is removed before validation.
     */
    #[Optional('device_vendor', nullable: true)]
    public ?string $deviceVendor;

    /**
     * The time in milliseconds since the previous event on this page, or since the web SDK loaded for the first event. Restarts when a hidden tab becomes visible again.
     */
    #[Optional(nullable: true)]
    public ?float $duration;

    /**
     * The browser's encoding. Ex: UTF-8 Leading and trailing whitespace is removed before validation.
     */
    #[Optional(nullable: true)]
    public ?string $encoding;

    /**
     * The name of the browser engine. Ex: Blink Leading and trailing whitespace is removed before validation.
     */
    #[Optional('engine_name', nullable: true)]
    public ?string $engineName;

    /**
     * The version of the browser engine. Ex: 114.0 Leading and trailing whitespace is removed before validation.
     */
    #[Optional('engine_version', nullable: true)]
    public ?string $engineVersion;

    /**
     * The Pinterest Click ID. Ex: epik456 Leading and trailing whitespace is removed before validation.
     */
    #[Optional(nullable: true)]
    public ?string $epik;

    /**
     * Facebook Click ID with prefix format for Conversions API tracking. Ex: fb.1.1554763741205.AbCdEfGhIjKlMnOpQrStUvWxYz1234567890 Leading and trailing whitespace is removed before validation.
     */
    #[Optional(nullable: true)]
    public ?string $fbc;

    /**
     * Raw Facebook Click ID query parameter without prefix from ad clicks. Ex: AbCdEfGhIjKlMnOpQrStUvWxYz1234567890 Leading and trailing whitespace is removed before validation.
     */
    #[Optional(nullable: true)]
    public ?string $fbclid;

    /**
     * Facebook Browser ID parameter for identifying browsers and attributing events. Ex: fb.1.1554763741205.1098115397 Leading and trailing whitespace is removed before validation.
     */
    #[Optional(nullable: true)]
    public ?string $fbp;

    /**
     * Deprecated.
     */
    #[Optional(nullable: true)]
    public ?bool $fv;

    /**
     * The Google Ads campaign id that Google auto-tagging appends to ad clicks. Ex: 21780011223 Non-string input is converted to text before validation; clients should send a string. Leading and trailing whitespace is removed before validation.
     */
    #[Optional('gad_campaignid', nullable: true)]
    public ?string $gadCampaignid;

    /**
     * The Google Ad Source. Ex: google Leading and trailing whitespace is removed before validation.
     */
    #[Optional('gad_source', nullable: true)]
    public ?string $gadSource;

    /**
     * The Google Braid ID. Ex: gbraid123 Leading and trailing whitespace is removed before validation.
     */
    #[Optional(nullable: true)]
    public ?string $gbraid;

    /**
     * The Growth Channel tracking ID, captured from the `gc_ref_id` URL parameter. Advertisers add `?gc_ref_id={TRACKING_ID}` to their Growth Channel landing URLs. Sent as `ref_id` on Growth Channel postbacks. Ex: gc_ref_abc123 Leading and trailing whitespace is removed before validation.
     */
    #[Optional('gc_ref_id', nullable: true)]
    public ?string $gcRefID;

    /**
     * The Google Click ID. Ex: gclid123 Leading and trailing whitespace is removed before validation.
     */
    #[Optional(nullable: true)]
    public ?string $gclid;

    /**
     * The Gravity attribution ID, captured from the `graid` URL parameter on the landing page. Gravity resolves it to the campaign, publisher, and ad IDs server-side. Ex: graid-abc123 Leading and trailing whitespace is removed before validation.
     */
    #[Optional(nullable: true)]
    public ?string $graid;

    /**
     * The Gravity click ID, captured from the `grclid` URL parameter that Gravity (trygravity.com) appends to ad click-through URLs on the landing page. Ex: grclid-abc123 Leading and trailing whitespace is removed before validation.
     */
    #[Optional(nullable: true)]
    public ?string $grclid;

    /**
     * The host of the current page. Ex: example.com Leading and trailing whitespace is removed before validation.
     */
    #[Optional(nullable: true)]
    public ?string $host;

    /**
     * Whether the user is in an iframe. Ex: true.
     */
    #[Optional(nullable: true)]
    public ?bool $iframe;

    /**
     * The Impact Click ID reference. Ex: im_ref123 Leading and trailing whitespace is removed before validation.
     */
    #[Optional('im_ref', nullable: true)]
    public ?string $imRef;

    /**
     * The IP address of the user. Ex: 127.0.0.1 Leading and trailing whitespace is removed before validation.
     */
    #[Optional(nullable: true)]
    public ?string $ip;

    /**
     * The Impact Click ID. Ex: irclickid123 Leading and trailing whitespace is removed before validation.
     */
    #[Optional(nullable: true)]
    public ?string $irclickid;

    /**
     * Any JSON value: string, number, boolean, array, object, or null.
     *
     * @var IsBotVariants|null $isBot
     */
    #[Optional('is_bot', union: IsBot::class, nullable: true)]
    public string|float|bool|array|null $isBot;

    /**
     * The Katalys offer ID. The Web SDK stores the `offer_id` landing-page parameter under this name only when the link also carries `publisher_id`. Ex: 1001 Leading and trailing whitespace is removed before validation.
     */
    #[Optional('katalys_offer_id', nullable: true)]
    public ?string $katalysOfferID;

    /**
     * The Katalys publisher (affiliate) ID, captured from the `publisher_id` landing-page parameter on Katalys links. Sent to Katalys as `aff_id`. Ex: 2002 Leading and trailing whitespace is removed before validation.
     */
    #[Optional('katalys_publisher_id', nullable: true)]
    public ?string $katalysPublisherID;

    /**
     * The Katalys click (transaction) ID. The Web SDK stores the `transaction_id` landing-page parameter under this name only when the link also carries `publisher_id`, so another network's `transaction_id` is not captured. Ex: ka_tx_abc123 Leading and trailing whitespace is removed before validation.
     */
    #[Optional('katalys_transaction_id', nullable: true)]
    public ?string $katalysTransactionID;

    /**
     * The LinkedIn Click ID. Ex: li_fat_id123 Leading and trailing whitespace is removed before validation.
     */
    #[Optional('li_fat_id', nullable: true)]
    public ?string $liFatID;

    /**
     * The Microsoft Click ID. Ex: msclkid123 Leading and trailing whitespace is removed before validation.
     */
    #[Optional(nullable: true)]
    public ?string $msclkid;

    /**
     * The NextDoor Click ID. Ex: ndclid123 Leading and trailing whitespace is removed before validation.
     */
    #[Optional(nullable: true)]
    public ?string $ndclid;

    /**
     * Deprecated.
     */
    #[Optional('new_s', nullable: true)]
    public ?bool $newS;

    /**
     * The Outbrain click ID, captured from the `ob_click_id` URL parameter (Outbrain `{{ob_click_id}}` macro) on the landing page. Ex: ob_click_abc123 Leading and trailing whitespace is removed before validation.
     */
    #[Optional('ob_click_id', nullable: true)]
    public ?string $obClickID;

    /**
     * The OpenAI Ads privacy-preserving reference, captured from the `oppref` URL parameter on landing pages (the OpenAI Pixel also stores it in a `__oppref` cookie). Sent to OpenAI Ads on Conversions API events for attribution. Ex: oppref_abc Leading and trailing whitespace is removed before validation.
     */
    #[Optional(nullable: true)]
    public ?string $oppref;

    /**
     * The name of the operating system. Ex: Windows Leading and trailing whitespace is removed before validation.
     */
    #[Optional('os_name', nullable: true)]
    public ?string $osName;

    /**
     * The version of the operating system. Ex: 10.0 Leading and trailing whitespace is removed before validation.
     */
    #[Optional('os_version', nullable: true)]
    public ?string $osVersion;

    /**
     * The Ours ad tag from the ours_ad query parameter, as platform.campaign.adset.ad. Ex: meta.120210.120211.120212 Non-string input is converted to text before validation; clients should send a string. Leading and trailing whitespace is removed before validation.
     */
    #[Optional('ours_ad', nullable: true)]
    public ?string $oursAd;

    /**
     * A random set of numbers for the page load.
     */
    #[Optional('page_hash', nullable: true)]
    public ?float $pageHash;

    /**
     * The pathname of the current page. Ex: /home Leading and trailing whitespace is removed before validation.
     */
    #[Optional(nullable: true)]
    public ?string $pathname;

    /**
     * The Quora Click ID. Ex: qclid123 Leading and trailing whitespace is removed before validation.
     */
    #[Optional(nullable: true)]
    public ?string $qclid;

    /**
     * The Reddit Click ID. Ex: rdt_cid123 Leading and trailing whitespace is removed before validation.
     */
    #[Optional('rdt_cid', nullable: true)]
    public ?string $rdtCid;

    /**
     * The time an Ours server received the event, in ISO 8601 UTC.
     */
    #[Optional('received_at', nullable: true)]
    public ?string $receivedAt;

    /**
     * The referrer URL of the current page Leading and trailing whitespace is removed before validation.
     */
    #[Optional(nullable: true)]
    public ?string $referrer;

    /**
     * The referring domain of the current page Leading and trailing whitespace is removed before validation.
     */
    #[Optional('referring_domain', nullable: true)]
    public ?string $referringDomain;

    /**
     * The Renshu click ID. The Web SDK stores the `uid` landing-page parameter under this name. Sent as `uid` on Renshu postbacks. Ex: rs_click_abc123 Leading and trailing whitespace is removed before validation.
     */
    #[Optional('renshu_uid', nullable: true)]
    public ?string $renshuUid;

    /**
     * The StackAdapt Tracking ID. Ex: sacid123 Leading and trailing whitespace is removed before validation.
     */
    #[Optional(nullable: true)]
    public ?string $sacid;

    /**
     * The Snapchat Click ID. Ex: sccid123 Leading and trailing whitespace is removed before validation.
     */
    #[Optional(nullable: true)]
    public ?string $sccid;

    /**
     * The height of the screen. Ex: 1080.
     */
    #[Optional('screen_height', nullable: true)]
    public ?float $screenHeight;

    /**
     * The width of the screen. Ex: 1920.
     */
    #[Optional('screen_width', nullable: true)]
    public ?float $screenWidth;

    /**
     * The number of sessions the user has had. Ex: 3.
     */
    #[Optional(nullable: true)]
    public ?float $sessionCount;

    /**
     * The session ID as assigned automatically by the web SDK. This is required for session replay Leading and trailing whitespace is removed before validation.
     */
    #[Optional(nullable: true)]
    public ?string $sid;

    /**
     * The screen resolution as width x height in pixels. Ex: 1920x1080 Leading and trailing whitespace is removed before validation.
     */
    #[Optional(nullable: true)]
    public ?string $sr;

    /**
     * The title of the current page Leading and trailing whitespace is removed before validation.
     */
    #[Optional(nullable: true)]
    public ?string $title;

    /**
     * The TikTok Click ID. Ex: ttclid123 Leading and trailing whitespace is removed before validation.
     */
    #[Optional(nullable: true)]
    public ?string $ttclid;

    /**
     * The Trade Desk impression ID, captured from a configured ttd_impression_id URL parameter using the %%TTD_IMPRESSIONID%% creative macro. Sent as imp on conversions. Leading and trailing whitespace is removed before validation.
     */
    #[Optional('ttd_impression_id', nullable: true)]
    public ?string $ttdImpressionID;

    /**
     * The Twitter Click ID. Ex: twclid123 Leading and trailing whitespace is removed before validation.
     */
    #[Optional(nullable: true)]
    public ?string $twclid;

    /**
     * The browser brands and full versions from User-Agent Client Hints, as brand;version pairs separated by |. Leading and trailing whitespace is removed before validation.
     */
    #[Optional(nullable: true)]
    public ?string $uafvl;

    /**
     * The user agent of the browser Leading and trailing whitespace is removed before validation.
     */
    #[Optional('user_agent', nullable: true)]
    public ?string $userAgent;

    /**
     * The UTM Campaign. The web SDK automatically captures this from the query params. Leading and trailing whitespace is removed before validation.
     */
    #[Optional('utm_campaign', nullable: true)]
    public ?string $utmCampaign;

    /**
     * The UTM Content. The web SDK automatically captures this from the query params. Leading and trailing whitespace is removed before validation.
     */
    #[Optional('utm_content', nullable: true)]
    public ?string $utmContent;

    /**
     * The UTM ID. The web SDK automatically captures this from the query params. Non-string input is converted to text before validation; clients should send a string. Leading and trailing whitespace is removed before validation.
     */
    #[Optional('utm_id', nullable: true)]
    public ?string $utmID;

    /**
     * The UTM Medium. The web SDK automatically captures this from the query params. Leading and trailing whitespace is removed before validation.
     */
    #[Optional('utm_medium', nullable: true)]
    public ?string $utmMedium;

    /**
     * The UTM Name. The web SDK automatically captures this from the query params. Leading and trailing whitespace is removed before validation.
     */
    #[Optional('utm_name', nullable: true)]
    public ?string $utmName;

    /**
     * The UTM Source. The web SDK automatically captures this from the query params. Leading and trailing whitespace is removed before validation.
     */
    #[Optional('utm_source', nullable: true)]
    public ?string $utmSource;

    /**
     * The UTM Term. The web SDK automatically captures this from the query params. Leading and trailing whitespace is removed before validation.
     */
    #[Optional('utm_term', nullable: true)]
    public ?string $utmTerm;

    /**
     * The SDK version (e.g., web SDK or ingest-sdk-* via generated SDK headers) Leading and trailing whitespace is removed before validation.
     */
    #[Optional(nullable: true)]
    public ?string $version;

    /**
     * The Viant (Adelphic) Click ID, captured from the `viant_click_id` URL parameter (Viant `${ADELPHIC_CLICKID}` macro). Sent as `xid` on Viant postbacks. Ex: viant_click_abc123 Leading and trailing whitespace is removed before validation.
     */
    #[Optional('viant_click_id', nullable: true)]
    public ?string $viantClickID;

    /**
     * The Viant (Adelphic) Impression ID, captured from the `viant_impression_id` URL parameter (Viant `${ADELPHIC_IMPRESSIONID}` macro). Sent as `imp_id` on Viant postbacks for post-view attribution. Ex: viant_imp_abc123 Leading and trailing whitespace is removed before validation.
     */
    #[Optional('viant_impression_id', nullable: true)]
    public ?string $viantImpressionID;

    /**
     * The WBRAID Identifier. The web SDK automatically captures this from the query params. Leading and trailing whitespace is removed before validation.
     */
    #[Optional(nullable: true)]
    public ?string $wbraid;

    /**
     * Whether the user is in a webview. Ex: true.
     */
    #[Optional(nullable: true)]
    public ?bool $webview;

    /**
     * The Yelp Click ID from the landing URL, sent unchanged and unhashed.
     */
    #[Optional(nullable: true)]
    public ?string $ylpcid;

    public function __construct()
    {
        $this->initialize();
    }

    /**
     * Construct an instance from the required parameters.
     *
     * You must use named parameters to construct any parameters with a default value.
     *
     * @param IsBotShape|null $isBot
     */
    public static function with(
        ?string $_efTransactionID = null,
        ?float $activeDuration = null,
        ?string $adID = null,
        ?string $adTouchAdID = null,
        ?string $adTouchAdsetID = null,
        ?string $adTouchCampaignID = null,
        ?string $adTouchPlatform = null,
        ?string $adTouchSource = null,
        ?string $adct = null,
        ?string $admitadUid = null,
        ?string $adsetID = null,
        ?string $affiliatlyV3 = null,
        ?string $alart = null,
        ?string $aleid = null,
        ?string $axwrt = null,
        ?string $basisCid = null,
        ?string $beeswaxAuctionID = null,
        ?string $browserLanguage = null,
        ?string $browserName = null,
        ?string $browserVersion = null,
        ?string $campaignID = null,
        ?string $clickid = null,
        ?string $clid = null,
        ?string $cpuArchitecture = null,
        ?string $currentURL = null,
        ?string $dclid = null,
        ?string $deviceModel = null,
        ?string $deviceType = null,
        ?string $deviceVendor = null,
        ?float $duration = null,
        ?string $encoding = null,
        ?string $engineName = null,
        ?string $engineVersion = null,
        ?string $epik = null,
        ?string $fbc = null,
        ?string $fbclid = null,
        ?string $fbp = null,
        ?bool $fv = null,
        ?string $gadCampaignid = null,
        ?string $gadSource = null,
        ?string $gbraid = null,
        ?string $gcRefID = null,
        ?string $gclid = null,
        ?string $graid = null,
        ?string $grclid = null,
        ?string $host = null,
        ?bool $iframe = null,
        ?string $imRef = null,
        ?string $ip = null,
        ?string $irclickid = null,
        string|float|bool|array|null $isBot = null,
        ?string $katalysOfferID = null,
        ?string $katalysPublisherID = null,
        ?string $katalysTransactionID = null,
        ?string $liFatID = null,
        ?string $msclkid = null,
        ?string $ndclid = null,
        ?bool $newS = null,
        ?string $obClickID = null,
        ?string $oppref = null,
        ?string $osName = null,
        ?string $osVersion = null,
        ?string $oursAd = null,
        ?float $pageHash = null,
        ?string $pathname = null,
        ?string $qclid = null,
        ?string $rdtCid = null,
        ?string $receivedAt = null,
        ?string $referrer = null,
        ?string $referringDomain = null,
        ?string $renshuUid = null,
        ?string $sacid = null,
        ?string $sccid = null,
        ?float $screenHeight = null,
        ?float $screenWidth = null,
        ?float $sessionCount = null,
        ?string $sid = null,
        ?string $sr = null,
        ?string $title = null,
        ?string $ttclid = null,
        ?string $ttdImpressionID = null,
        ?string $twclid = null,
        ?string $uafvl = null,
        ?string $userAgent = null,
        ?string $utmCampaign = null,
        ?string $utmContent = null,
        ?string $utmID = null,
        ?string $utmMedium = null,
        ?string $utmName = null,
        ?string $utmSource = null,
        ?string $utmTerm = null,
        ?string $version = null,
        ?string $viantClickID = null,
        ?string $viantImpressionID = null,
        ?string $wbraid = null,
        ?bool $webview = null,
        ?string $ylpcid = null,
    ): self {
        $self = new self;

        null !== $_efTransactionID && $self['_efTransactionID'] = $_efTransactionID;
        null !== $activeDuration && $self['activeDuration'] = $activeDuration;
        null !== $adID && $self['adID'] = $adID;
        null !== $adTouchAdID && $self['adTouchAdID'] = $adTouchAdID;
        null !== $adTouchAdsetID && $self['adTouchAdsetID'] = $adTouchAdsetID;
        null !== $adTouchCampaignID && $self['adTouchCampaignID'] = $adTouchCampaignID;
        null !== $adTouchPlatform && $self['adTouchPlatform'] = $adTouchPlatform;
        null !== $adTouchSource && $self['adTouchSource'] = $adTouchSource;
        null !== $adct && $self['adct'] = $adct;
        null !== $admitadUid && $self['admitadUid'] = $admitadUid;
        null !== $adsetID && $self['adsetID'] = $adsetID;
        null !== $affiliatlyV3 && $self['affiliatlyV3'] = $affiliatlyV3;
        null !== $alart && $self['alart'] = $alart;
        null !== $aleid && $self['aleid'] = $aleid;
        null !== $axwrt && $self['axwrt'] = $axwrt;
        null !== $basisCid && $self['basisCid'] = $basisCid;
        null !== $beeswaxAuctionID && $self['beeswaxAuctionID'] = $beeswaxAuctionID;
        null !== $browserLanguage && $self['browserLanguage'] = $browserLanguage;
        null !== $browserName && $self['browserName'] = $browserName;
        null !== $browserVersion && $self['browserVersion'] = $browserVersion;
        null !== $campaignID && $self['campaignID'] = $campaignID;
        null !== $clickid && $self['clickid'] = $clickid;
        null !== $clid && $self['clid'] = $clid;
        null !== $cpuArchitecture && $self['cpuArchitecture'] = $cpuArchitecture;
        null !== $currentURL && $self['currentURL'] = $currentURL;
        null !== $dclid && $self['dclid'] = $dclid;
        null !== $deviceModel && $self['deviceModel'] = $deviceModel;
        null !== $deviceType && $self['deviceType'] = $deviceType;
        null !== $deviceVendor && $self['deviceVendor'] = $deviceVendor;
        null !== $duration && $self['duration'] = $duration;
        null !== $encoding && $self['encoding'] = $encoding;
        null !== $engineName && $self['engineName'] = $engineName;
        null !== $engineVersion && $self['engineVersion'] = $engineVersion;
        null !== $epik && $self['epik'] = $epik;
        null !== $fbc && $self['fbc'] = $fbc;
        null !== $fbclid && $self['fbclid'] = $fbclid;
        null !== $fbp && $self['fbp'] = $fbp;
        null !== $fv && $self['fv'] = $fv;
        null !== $gadCampaignid && $self['gadCampaignid'] = $gadCampaignid;
        null !== $gadSource && $self['gadSource'] = $gadSource;
        null !== $gbraid && $self['gbraid'] = $gbraid;
        null !== $gcRefID && $self['gcRefID'] = $gcRefID;
        null !== $gclid && $self['gclid'] = $gclid;
        null !== $graid && $self['graid'] = $graid;
        null !== $grclid && $self['grclid'] = $grclid;
        null !== $host && $self['host'] = $host;
        null !== $iframe && $self['iframe'] = $iframe;
        null !== $imRef && $self['imRef'] = $imRef;
        null !== $ip && $self['ip'] = $ip;
        null !== $irclickid && $self['irclickid'] = $irclickid;
        null !== $isBot && $self['isBot'] = $isBot;
        null !== $katalysOfferID && $self['katalysOfferID'] = $katalysOfferID;
        null !== $katalysPublisherID && $self['katalysPublisherID'] = $katalysPublisherID;
        null !== $katalysTransactionID && $self['katalysTransactionID'] = $katalysTransactionID;
        null !== $liFatID && $self['liFatID'] = $liFatID;
        null !== $msclkid && $self['msclkid'] = $msclkid;
        null !== $ndclid && $self['ndclid'] = $ndclid;
        null !== $newS && $self['newS'] = $newS;
        null !== $obClickID && $self['obClickID'] = $obClickID;
        null !== $oppref && $self['oppref'] = $oppref;
        null !== $osName && $self['osName'] = $osName;
        null !== $osVersion && $self['osVersion'] = $osVersion;
        null !== $oursAd && $self['oursAd'] = $oursAd;
        null !== $pageHash && $self['pageHash'] = $pageHash;
        null !== $pathname && $self['pathname'] = $pathname;
        null !== $qclid && $self['qclid'] = $qclid;
        null !== $rdtCid && $self['rdtCid'] = $rdtCid;
        null !== $receivedAt && $self['receivedAt'] = $receivedAt;
        null !== $referrer && $self['referrer'] = $referrer;
        null !== $referringDomain && $self['referringDomain'] = $referringDomain;
        null !== $renshuUid && $self['renshuUid'] = $renshuUid;
        null !== $sacid && $self['sacid'] = $sacid;
        null !== $sccid && $self['sccid'] = $sccid;
        null !== $screenHeight && $self['screenHeight'] = $screenHeight;
        null !== $screenWidth && $self['screenWidth'] = $screenWidth;
        null !== $sessionCount && $self['sessionCount'] = $sessionCount;
        null !== $sid && $self['sid'] = $sid;
        null !== $sr && $self['sr'] = $sr;
        null !== $title && $self['title'] = $title;
        null !== $ttclid && $self['ttclid'] = $ttclid;
        null !== $ttdImpressionID && $self['ttdImpressionID'] = $ttdImpressionID;
        null !== $twclid && $self['twclid'] = $twclid;
        null !== $uafvl && $self['uafvl'] = $uafvl;
        null !== $userAgent && $self['userAgent'] = $userAgent;
        null !== $utmCampaign && $self['utmCampaign'] = $utmCampaign;
        null !== $utmContent && $self['utmContent'] = $utmContent;
        null !== $utmID && $self['utmID'] = $utmID;
        null !== $utmMedium && $self['utmMedium'] = $utmMedium;
        null !== $utmName && $self['utmName'] = $utmName;
        null !== $utmSource && $self['utmSource'] = $utmSource;
        null !== $utmTerm && $self['utmTerm'] = $utmTerm;
        null !== $version && $self['version'] = $version;
        null !== $viantClickID && $self['viantClickID'] = $viantClickID;
        null !== $viantImpressionID && $self['viantImpressionID'] = $viantImpressionID;
        null !== $wbraid && $self['wbraid'] = $wbraid;
        null !== $webview && $self['webview'] = $webview;
        null !== $ylpcid && $self['ylpcid'] = $ylpcid;

        return $self;
    }

    /**
     * The Everflow affiliate Click (Transaction) ID, captured from the `_ef_transaction_id` URL parameter. Ex: ef_click_abc123 Leading and trailing whitespace is removed before validation.
     */
    public function withEfTransactionID(?string $_efTransactionID): self
    {
        $self = clone $this;
        $self['_efTransactionID'] = $_efTransactionID;

        return $self;
    }

    /**
     * The total time in milliseconds this tab has been visible since the page loaded.
     */
    public function withActiveDuration(?float $activeDuration): self
    {
        $self = clone $this;
        $self['activeDuration'] = $activeDuration;

        return $self;
    }

    /**
     * The ad id detected in the session. This is set by the web sdk automatically. Leading and trailing whitespace is removed before validation.
     */
    public function withAdID(?string $adID): self
    {
        $self = clone $this;
        $self['adID'] = $adID;

        return $self;
    }

    /**
     * The platform ad id resolved by the Ours server for this event. Ex: 120212 Non-string input is converted to text before validation; clients should send a string. Leading and trailing whitespace is removed before validation.
     */
    public function withAdTouchAdID(?string $adTouchAdID): self
    {
        $self = clone $this;
        $self['adTouchAdID'] = $adTouchAdID;

        return $self;
    }

    /**
     * The platform ad set or ad group id resolved by the Ours server for this event. Ex: 120211 Non-string input is converted to text before validation; clients should send a string. Leading and trailing whitespace is removed before validation.
     */
    public function withAdTouchAdsetID(?string $adTouchAdsetID): self
    {
        $self = clone $this;
        $self['adTouchAdsetID'] = $adTouchAdsetID;

        return $self;
    }

    /**
     * The platform campaign id resolved by the Ours server for this event. Ex: 120210 Non-string input is converted to text before validation; clients should send a string. Leading and trailing whitespace is removed before validation.
     */
    public function withAdTouchCampaignID(?string $adTouchCampaignID): self
    {
        $self = clone $this;
        $self['adTouchCampaignID'] = $adTouchCampaignID;

        return $self;
    }

    /**
     * The ad platform resolved by the Ours server from the ad tag, ad ids, and click ids on this event. Ex: meta, google Non-string input is converted to text before validation; clients should send a string. Leading and trailing whitespace is removed before validation.
     */
    public function withAdTouchPlatform(?string $adTouchPlatform): self
    {
        $self = clone $this;
        $self['adTouchPlatform'] = $adTouchPlatform;

        return $self;
    }

    /**
     * Which signal the Ours server used to resolve the ad touch: ours_ad, url_ids, gad_campaignid, utm_id, or click_id. Non-string input is converted to text before validation; clients should send a string. Leading and trailing whitespace is removed before validation.
     */
    public function withAdTouchSource(?string $adTouchSource): self
    {
        $self = clone $this;
        $self['adTouchSource'] = $adTouchSource;

        return $self;
    }

    /**
     * The AdRoll Click ID (adct) from the landing URL. Ex: adct123 Leading and trailing whitespace is removed before validation.
     */
    public function withAdct(?string $adct): self
    {
        $self = clone $this;
        $self['adct'] = $adct;

        return $self;
    }

    /**
     * The Admitad (Mitgo) affiliate Click ID. Ex: admitad_uid_abc123 Leading and trailing whitespace is removed before validation.
     */
    public function withAdmitadUid(?string $admitadUid): self
    {
        $self = clone $this;
        $self['admitadUid'] = $admitadUid;

        return $self;
    }

    /**
     * The adset id detected in the session. This is set by the web sdk automatically. Leading and trailing whitespace is removed before validation.
     */
    public function withAdsetID(?string $adsetID): self
    {
        $self = clone $this;
        $self['adsetID'] = $adsetID;

        return $self;
    }

    /**
     * The raw Affiliatly tracking cookie value (affiliatly_v3), set by the Affiliatly script when a visitor lands from an affiliate link. Web-only. Ex: id_hash=abc&id_user=123&aff_uid=45 Leading and trailing whitespace is removed before validation.
     */
    public function withAffiliatlyV3(?string $affiliatlyV3): self
    {
        $self = clone $this;
        $self['affiliatlyV3'] = $affiliatlyV3;

        return $self;
    }

    /**
     * The AppLovin alart query parameter. Ex: alart123 Leading and trailing whitespace is removed before validation.
     */
    public function withAlart(?string $alart): self
    {
        $self = clone $this;
        $self['alart'] = $alart;

        return $self;
    }

    /**
     * The AppLovin aleid query parameter. Ex: aleid123 Leading and trailing whitespace is removed before validation.
     */
    public function withAleid(?string $aleid): self
    {
        $self = clone $this;
        $self['aleid'] = $aleid;

        return $self;
    }

    /**
     * The AppLovin pixel cookie value (_axwrt). Web-only. Leading and trailing whitespace is removed before validation.
     */
    public function withAxwrt(?string $axwrt): self
    {
        $self = clone $this;
        $self['axwrt'] = $axwrt;

        return $self;
    }

    /**
     * The Basis DSP Click ID. Ex: basis_cid123 Leading and trailing whitespace is removed before validation.
     */
    public function withBasisCid(?string $basisCid): self
    {
        $self = clone $this;
        $self['basisCid'] = $basisCid;

        return $self;
    }

    /**
     * The Beeswax (FreeWheel Buyer Cloud) auction ID, captured from the `{{AUCTION_ID}}` macro on creative click URLs. Ex: bx-auc-abc123 Leading and trailing whitespace is removed before validation.
     */
    public function withBeeswaxAuctionID(?string $beeswaxAuctionID): self
    {
        $self = clone $this;
        $self['beeswaxAuctionID'] = $beeswaxAuctionID;

        return $self;
    }

    /**
     * The language of the browser, lowercased. Ex: en-us Leading and trailing whitespace is removed before validation.
     */
    public function withBrowserLanguage(?string $browserLanguage): self
    {
        $self = clone $this;
        $self['browserLanguage'] = $browserLanguage;

        return $self;
    }

    /**
     * The name of the browser. Ex: Chrome Leading and trailing whitespace is removed before validation.
     */
    public function withBrowserName(?string $browserName): self
    {
        $self = clone $this;
        $self['browserName'] = $browserName;

        return $self;
    }

    /**
     * The version of the browser. Ex: 114.0 Leading and trailing whitespace is removed before validation.
     */
    public function withBrowserVersion(?string $browserVersion): self
    {
        $self = clone $this;
        $self['browserVersion'] = $browserVersion;

        return $self;
    }

    /**
     * The campaign id detected in the session. This is set by the web sdk automatically. Leading and trailing whitespace is removed before validation.
     */
    public function withCampaignID(?string $campaignID): self
    {
        $self = clone $this;
        $self['campaignID'] = $campaignID;

        return $self;
    }

    /**
     * The Click ID. Ex: clickid123 Leading and trailing whitespace is removed before validation.
     */
    public function withClickid(?string $clickid): self
    {
        $self = clone $this;
        $self['clickid'] = $clickid;

        return $self;
    }

    /**
     * The Generic Click ID. Ex: clid123 Leading and trailing whitespace is removed before validation.
     */
    public function withClid(?string $clid): self
    {
        $self = clone $this;
        $self['clid'] = $clid;

        return $self;
    }

    /**
     * The architecture of the CPU. Ex: amd64 Leading and trailing whitespace is removed before validation.
     */
    public function withCPUArchitecture(?string $cpuArchitecture): self
    {
        $self = clone $this;
        $self['cpuArchitecture'] = $cpuArchitecture;

        return $self;
    }

    /**
     * The full url (including query params) of the current page Leading and trailing whitespace is removed before validation.
     */
    public function withCurrentURL(?string $currentURL): self
    {
        $self = clone $this;
        $self['currentURL'] = $currentURL;

        return $self;
    }

    /**
     * The DoubleClick Click ID. Ex: dclid123 Leading and trailing whitespace is removed before validation.
     */
    public function withDclid(?string $dclid): self
    {
        $self = clone $this;
        $self['dclid'] = $dclid;

        return $self;
    }

    /**
     * The model of the device. Ex: iPhone Leading and trailing whitespace is removed before validation.
     */
    public function withDeviceModel(?string $deviceModel): self
    {
        $self = clone $this;
        $self['deviceModel'] = $deviceModel;

        return $self;
    }

    /**
     * The type of device the user is using. Ex: mobile Leading and trailing whitespace is removed before validation.
     */
    public function withDeviceType(?string $deviceType): self
    {
        $self = clone $this;
        $self['deviceType'] = $deviceType;

        return $self;
    }

    /**
     * The vendor of the device. Ex: Apple Leading and trailing whitespace is removed before validation.
     */
    public function withDeviceVendor(?string $deviceVendor): self
    {
        $self = clone $this;
        $self['deviceVendor'] = $deviceVendor;

        return $self;
    }

    /**
     * The time in milliseconds since the previous event on this page, or since the web SDK loaded for the first event. Restarts when a hidden tab becomes visible again.
     */
    public function withDuration(?float $duration): self
    {
        $self = clone $this;
        $self['duration'] = $duration;

        return $self;
    }

    /**
     * The browser's encoding. Ex: UTF-8 Leading and trailing whitespace is removed before validation.
     */
    public function withEncoding(?string $encoding): self
    {
        $self = clone $this;
        $self['encoding'] = $encoding;

        return $self;
    }

    /**
     * The name of the browser engine. Ex: Blink Leading and trailing whitespace is removed before validation.
     */
    public function withEngineName(?string $engineName): self
    {
        $self = clone $this;
        $self['engineName'] = $engineName;

        return $self;
    }

    /**
     * The version of the browser engine. Ex: 114.0 Leading and trailing whitespace is removed before validation.
     */
    public function withEngineVersion(?string $engineVersion): self
    {
        $self = clone $this;
        $self['engineVersion'] = $engineVersion;

        return $self;
    }

    /**
     * The Pinterest Click ID. Ex: epik456 Leading and trailing whitespace is removed before validation.
     */
    public function withEpik(?string $epik): self
    {
        $self = clone $this;
        $self['epik'] = $epik;

        return $self;
    }

    /**
     * Facebook Click ID with prefix format for Conversions API tracking. Ex: fb.1.1554763741205.AbCdEfGhIjKlMnOpQrStUvWxYz1234567890 Leading and trailing whitespace is removed before validation.
     */
    public function withFbc(?string $fbc): self
    {
        $self = clone $this;
        $self['fbc'] = $fbc;

        return $self;
    }

    /**
     * Raw Facebook Click ID query parameter without prefix from ad clicks. Ex: AbCdEfGhIjKlMnOpQrStUvWxYz1234567890 Leading and trailing whitespace is removed before validation.
     */
    public function withFbclid(?string $fbclid): self
    {
        $self = clone $this;
        $self['fbclid'] = $fbclid;

        return $self;
    }

    /**
     * Facebook Browser ID parameter for identifying browsers and attributing events. Ex: fb.1.1554763741205.1098115397 Leading and trailing whitespace is removed before validation.
     */
    public function withFbp(?string $fbp): self
    {
        $self = clone $this;
        $self['fbp'] = $fbp;

        return $self;
    }

    /**
     * Deprecated.
     */
    public function withFv(?bool $fv): self
    {
        $self = clone $this;
        $self['fv'] = $fv;

        return $self;
    }

    /**
     * The Google Ads campaign id that Google auto-tagging appends to ad clicks. Ex: 21780011223 Non-string input is converted to text before validation; clients should send a string. Leading and trailing whitespace is removed before validation.
     */
    public function withGadCampaignid(?string $gadCampaignid): self
    {
        $self = clone $this;
        $self['gadCampaignid'] = $gadCampaignid;

        return $self;
    }

    /**
     * The Google Ad Source. Ex: google Leading and trailing whitespace is removed before validation.
     */
    public function withGadSource(?string $gadSource): self
    {
        $self = clone $this;
        $self['gadSource'] = $gadSource;

        return $self;
    }

    /**
     * The Google Braid ID. Ex: gbraid123 Leading and trailing whitespace is removed before validation.
     */
    public function withGbraid(?string $gbraid): self
    {
        $self = clone $this;
        $self['gbraid'] = $gbraid;

        return $self;
    }

    /**
     * The Growth Channel tracking ID, captured from the `gc_ref_id` URL parameter. Advertisers add `?gc_ref_id={TRACKING_ID}` to their Growth Channel landing URLs. Sent as `ref_id` on Growth Channel postbacks. Ex: gc_ref_abc123 Leading and trailing whitespace is removed before validation.
     */
    public function withGcRefID(?string $gcRefID): self
    {
        $self = clone $this;
        $self['gcRefID'] = $gcRefID;

        return $self;
    }

    /**
     * The Google Click ID. Ex: gclid123 Leading and trailing whitespace is removed before validation.
     */
    public function withGclid(?string $gclid): self
    {
        $self = clone $this;
        $self['gclid'] = $gclid;

        return $self;
    }

    /**
     * The Gravity attribution ID, captured from the `graid` URL parameter on the landing page. Gravity resolves it to the campaign, publisher, and ad IDs server-side. Ex: graid-abc123 Leading and trailing whitespace is removed before validation.
     */
    public function withGraid(?string $graid): self
    {
        $self = clone $this;
        $self['graid'] = $graid;

        return $self;
    }

    /**
     * The Gravity click ID, captured from the `grclid` URL parameter that Gravity (trygravity.com) appends to ad click-through URLs on the landing page. Ex: grclid-abc123 Leading and trailing whitespace is removed before validation.
     */
    public function withGrclid(?string $grclid): self
    {
        $self = clone $this;
        $self['grclid'] = $grclid;

        return $self;
    }

    /**
     * The host of the current page. Ex: example.com Leading and trailing whitespace is removed before validation.
     */
    public function withHost(?string $host): self
    {
        $self = clone $this;
        $self['host'] = $host;

        return $self;
    }

    /**
     * Whether the user is in an iframe. Ex: true.
     */
    public function withIframe(?bool $iframe): self
    {
        $self = clone $this;
        $self['iframe'] = $iframe;

        return $self;
    }

    /**
     * The Impact Click ID reference. Ex: im_ref123 Leading and trailing whitespace is removed before validation.
     */
    public function withImRef(?string $imRef): self
    {
        $self = clone $this;
        $self['imRef'] = $imRef;

        return $self;
    }

    /**
     * The IP address of the user. Ex: 127.0.0.1 Leading and trailing whitespace is removed before validation.
     */
    public function withIP(?string $ip): self
    {
        $self = clone $this;
        $self['ip'] = $ip;

        return $self;
    }

    /**
     * The Impact Click ID. Ex: irclickid123 Leading and trailing whitespace is removed before validation.
     */
    public function withIrclickid(?string $irclickid): self
    {
        $self = clone $this;
        $self['irclickid'] = $irclickid;

        return $self;
    }

    /**
     * Any JSON value: string, number, boolean, array, object, or null.
     *
     * @param IsBotShape|null $isBot
     */
    public function withIsBot(string|float|bool|array|null $isBot): self
    {
        $self = clone $this;
        $self['isBot'] = $isBot;

        return $self;
    }

    /**
     * The Katalys offer ID. The Web SDK stores the `offer_id` landing-page parameter under this name only when the link also carries `publisher_id`. Ex: 1001 Leading and trailing whitespace is removed before validation.
     */
    public function withKatalysOfferID(?string $katalysOfferID): self
    {
        $self = clone $this;
        $self['katalysOfferID'] = $katalysOfferID;

        return $self;
    }

    /**
     * The Katalys publisher (affiliate) ID, captured from the `publisher_id` landing-page parameter on Katalys links. Sent to Katalys as `aff_id`. Ex: 2002 Leading and trailing whitespace is removed before validation.
     */
    public function withKatalysPublisherID(?string $katalysPublisherID): self
    {
        $self = clone $this;
        $self['katalysPublisherID'] = $katalysPublisherID;

        return $self;
    }

    /**
     * The Katalys click (transaction) ID. The Web SDK stores the `transaction_id` landing-page parameter under this name only when the link also carries `publisher_id`, so another network's `transaction_id` is not captured. Ex: ka_tx_abc123 Leading and trailing whitespace is removed before validation.
     */
    public function withKatalysTransactionID(
        ?string $katalysTransactionID
    ): self {
        $self = clone $this;
        $self['katalysTransactionID'] = $katalysTransactionID;

        return $self;
    }

    /**
     * The LinkedIn Click ID. Ex: li_fat_id123 Leading and trailing whitespace is removed before validation.
     */
    public function withLiFatID(?string $liFatID): self
    {
        $self = clone $this;
        $self['liFatID'] = $liFatID;

        return $self;
    }

    /**
     * The Microsoft Click ID. Ex: msclkid123 Leading and trailing whitespace is removed before validation.
     */
    public function withMsclkid(?string $msclkid): self
    {
        $self = clone $this;
        $self['msclkid'] = $msclkid;

        return $self;
    }

    /**
     * The NextDoor Click ID. Ex: ndclid123 Leading and trailing whitespace is removed before validation.
     */
    public function withNdclid(?string $ndclid): self
    {
        $self = clone $this;
        $self['ndclid'] = $ndclid;

        return $self;
    }

    /**
     * Deprecated.
     */
    public function withNewS(?bool $newS): self
    {
        $self = clone $this;
        $self['newS'] = $newS;

        return $self;
    }

    /**
     * The Outbrain click ID, captured from the `ob_click_id` URL parameter (Outbrain `{{ob_click_id}}` macro) on the landing page. Ex: ob_click_abc123 Leading and trailing whitespace is removed before validation.
     */
    public function withObClickID(?string $obClickID): self
    {
        $self = clone $this;
        $self['obClickID'] = $obClickID;

        return $self;
    }

    /**
     * The OpenAI Ads privacy-preserving reference, captured from the `oppref` URL parameter on landing pages (the OpenAI Pixel also stores it in a `__oppref` cookie). Sent to OpenAI Ads on Conversions API events for attribution. Ex: oppref_abc Leading and trailing whitespace is removed before validation.
     */
    public function withOppref(?string $oppref): self
    {
        $self = clone $this;
        $self['oppref'] = $oppref;

        return $self;
    }

    /**
     * The name of the operating system. Ex: Windows Leading and trailing whitespace is removed before validation.
     */
    public function withOsName(?string $osName): self
    {
        $self = clone $this;
        $self['osName'] = $osName;

        return $self;
    }

    /**
     * The version of the operating system. Ex: 10.0 Leading and trailing whitespace is removed before validation.
     */
    public function withOsVersion(?string $osVersion): self
    {
        $self = clone $this;
        $self['osVersion'] = $osVersion;

        return $self;
    }

    /**
     * The Ours ad tag from the ours_ad query parameter, as platform.campaign.adset.ad. Ex: meta.120210.120211.120212 Non-string input is converted to text before validation; clients should send a string. Leading and trailing whitespace is removed before validation.
     */
    public function withOursAd(?string $oursAd): self
    {
        $self = clone $this;
        $self['oursAd'] = $oursAd;

        return $self;
    }

    /**
     * A random set of numbers for the page load.
     */
    public function withPageHash(?float $pageHash): self
    {
        $self = clone $this;
        $self['pageHash'] = $pageHash;

        return $self;
    }

    /**
     * The pathname of the current page. Ex: /home Leading and trailing whitespace is removed before validation.
     */
    public function withPathname(?string $pathname): self
    {
        $self = clone $this;
        $self['pathname'] = $pathname;

        return $self;
    }

    /**
     * The Quora Click ID. Ex: qclid123 Leading and trailing whitespace is removed before validation.
     */
    public function withQclid(?string $qclid): self
    {
        $self = clone $this;
        $self['qclid'] = $qclid;

        return $self;
    }

    /**
     * The Reddit Click ID. Ex: rdt_cid123 Leading and trailing whitespace is removed before validation.
     */
    public function withRdtCid(?string $rdtCid): self
    {
        $self = clone $this;
        $self['rdtCid'] = $rdtCid;

        return $self;
    }

    /**
     * The time an Ours server received the event, in ISO 8601 UTC.
     */
    public function withReceivedAt(?string $receivedAt): self
    {
        $self = clone $this;
        $self['receivedAt'] = $receivedAt;

        return $self;
    }

    /**
     * The referrer URL of the current page Leading and trailing whitespace is removed before validation.
     */
    public function withReferrer(?string $referrer): self
    {
        $self = clone $this;
        $self['referrer'] = $referrer;

        return $self;
    }

    /**
     * The referring domain of the current page Leading and trailing whitespace is removed before validation.
     */
    public function withReferringDomain(?string $referringDomain): self
    {
        $self = clone $this;
        $self['referringDomain'] = $referringDomain;

        return $self;
    }

    /**
     * The Renshu click ID. The Web SDK stores the `uid` landing-page parameter under this name. Sent as `uid` on Renshu postbacks. Ex: rs_click_abc123 Leading and trailing whitespace is removed before validation.
     */
    public function withRenshuUid(?string $renshuUid): self
    {
        $self = clone $this;
        $self['renshuUid'] = $renshuUid;

        return $self;
    }

    /**
     * The StackAdapt Tracking ID. Ex: sacid123 Leading and trailing whitespace is removed before validation.
     */
    public function withSacid(?string $sacid): self
    {
        $self = clone $this;
        $self['sacid'] = $sacid;

        return $self;
    }

    /**
     * The Snapchat Click ID. Ex: sccid123 Leading and trailing whitespace is removed before validation.
     */
    public function withSccid(?string $sccid): self
    {
        $self = clone $this;
        $self['sccid'] = $sccid;

        return $self;
    }

    /**
     * The height of the screen. Ex: 1080.
     */
    public function withScreenHeight(?float $screenHeight): self
    {
        $self = clone $this;
        $self['screenHeight'] = $screenHeight;

        return $self;
    }

    /**
     * The width of the screen. Ex: 1920.
     */
    public function withScreenWidth(?float $screenWidth): self
    {
        $self = clone $this;
        $self['screenWidth'] = $screenWidth;

        return $self;
    }

    /**
     * The number of sessions the user has had. Ex: 3.
     */
    public function withSessionCount(?float $sessionCount): self
    {
        $self = clone $this;
        $self['sessionCount'] = $sessionCount;

        return $self;
    }

    /**
     * The session ID as assigned automatically by the web SDK. This is required for session replay Leading and trailing whitespace is removed before validation.
     */
    public function withSid(?string $sid): self
    {
        $self = clone $this;
        $self['sid'] = $sid;

        return $self;
    }

    /**
     * The screen resolution as width x height in pixels. Ex: 1920x1080 Leading and trailing whitespace is removed before validation.
     */
    public function withSr(?string $sr): self
    {
        $self = clone $this;
        $self['sr'] = $sr;

        return $self;
    }

    /**
     * The title of the current page Leading and trailing whitespace is removed before validation.
     */
    public function withTitle(?string $title): self
    {
        $self = clone $this;
        $self['title'] = $title;

        return $self;
    }

    /**
     * The TikTok Click ID. Ex: ttclid123 Leading and trailing whitespace is removed before validation.
     */
    public function withTtclid(?string $ttclid): self
    {
        $self = clone $this;
        $self['ttclid'] = $ttclid;

        return $self;
    }

    /**
     * The Trade Desk impression ID, captured from a configured ttd_impression_id URL parameter using the %%TTD_IMPRESSIONID%% creative macro. Sent as imp on conversions. Leading and trailing whitespace is removed before validation.
     */
    public function withTtdImpressionID(?string $ttdImpressionID): self
    {
        $self = clone $this;
        $self['ttdImpressionID'] = $ttdImpressionID;

        return $self;
    }

    /**
     * The Twitter Click ID. Ex: twclid123 Leading and trailing whitespace is removed before validation.
     */
    public function withTwclid(?string $twclid): self
    {
        $self = clone $this;
        $self['twclid'] = $twclid;

        return $self;
    }

    /**
     * The browser brands and full versions from User-Agent Client Hints, as brand;version pairs separated by |. Leading and trailing whitespace is removed before validation.
     */
    public function withUafvl(?string $uafvl): self
    {
        $self = clone $this;
        $self['uafvl'] = $uafvl;

        return $self;
    }

    /**
     * The user agent of the browser Leading and trailing whitespace is removed before validation.
     */
    public function withUserAgent(?string $userAgent): self
    {
        $self = clone $this;
        $self['userAgent'] = $userAgent;

        return $self;
    }

    /**
     * The UTM Campaign. The web SDK automatically captures this from the query params. Leading and trailing whitespace is removed before validation.
     */
    public function withUtmCampaign(?string $utmCampaign): self
    {
        $self = clone $this;
        $self['utmCampaign'] = $utmCampaign;

        return $self;
    }

    /**
     * The UTM Content. The web SDK automatically captures this from the query params. Leading and trailing whitespace is removed before validation.
     */
    public function withUtmContent(?string $utmContent): self
    {
        $self = clone $this;
        $self['utmContent'] = $utmContent;

        return $self;
    }

    /**
     * The UTM ID. The web SDK automatically captures this from the query params. Non-string input is converted to text before validation; clients should send a string. Leading and trailing whitespace is removed before validation.
     */
    public function withUtmID(?string $utmID): self
    {
        $self = clone $this;
        $self['utmID'] = $utmID;

        return $self;
    }

    /**
     * The UTM Medium. The web SDK automatically captures this from the query params. Leading and trailing whitespace is removed before validation.
     */
    public function withUtmMedium(?string $utmMedium): self
    {
        $self = clone $this;
        $self['utmMedium'] = $utmMedium;

        return $self;
    }

    /**
     * The UTM Name. The web SDK automatically captures this from the query params. Leading and trailing whitespace is removed before validation.
     */
    public function withUtmName(?string $utmName): self
    {
        $self = clone $this;
        $self['utmName'] = $utmName;

        return $self;
    }

    /**
     * The UTM Source. The web SDK automatically captures this from the query params. Leading and trailing whitespace is removed before validation.
     */
    public function withUtmSource(?string $utmSource): self
    {
        $self = clone $this;
        $self['utmSource'] = $utmSource;

        return $self;
    }

    /**
     * The UTM Term. The web SDK automatically captures this from the query params. Leading and trailing whitespace is removed before validation.
     */
    public function withUtmTerm(?string $utmTerm): self
    {
        $self = clone $this;
        $self['utmTerm'] = $utmTerm;

        return $self;
    }

    /**
     * The SDK version (e.g., web SDK or ingest-sdk-* via generated SDK headers) Leading and trailing whitespace is removed before validation.
     */
    public function withVersion(?string $version): self
    {
        $self = clone $this;
        $self['version'] = $version;

        return $self;
    }

    /**
     * The Viant (Adelphic) Click ID, captured from the `viant_click_id` URL parameter (Viant `${ADELPHIC_CLICKID}` macro). Sent as `xid` on Viant postbacks. Ex: viant_click_abc123 Leading and trailing whitespace is removed before validation.
     */
    public function withViantClickID(?string $viantClickID): self
    {
        $self = clone $this;
        $self['viantClickID'] = $viantClickID;

        return $self;
    }

    /**
     * The Viant (Adelphic) Impression ID, captured from the `viant_impression_id` URL parameter (Viant `${ADELPHIC_IMPRESSIONID}` macro). Sent as `imp_id` on Viant postbacks for post-view attribution. Ex: viant_imp_abc123 Leading and trailing whitespace is removed before validation.
     */
    public function withViantImpressionID(?string $viantImpressionID): self
    {
        $self = clone $this;
        $self['viantImpressionID'] = $viantImpressionID;

        return $self;
    }

    /**
     * The WBRAID Identifier. The web SDK automatically captures this from the query params. Leading and trailing whitespace is removed before validation.
     */
    public function withWbraid(?string $wbraid): self
    {
        $self = clone $this;
        $self['wbraid'] = $wbraid;

        return $self;
    }

    /**
     * Whether the user is in a webview. Ex: true.
     */
    public function withWebview(?bool $webview): self
    {
        $self = clone $this;
        $self['webview'] = $webview;

        return $self;
    }

    /**
     * The Yelp Click ID from the landing URL, sent unchanged and unhashed.
     */
    public function withYlpcid(?string $ylpcid): self
    {
        $self = clone $this;
        $self['ylpcid'] = $ylpcid;

        return $self;
    }
}
