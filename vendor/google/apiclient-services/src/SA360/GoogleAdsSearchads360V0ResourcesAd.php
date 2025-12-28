<?php


namespace Google\Service\SA360;

class GoogleAdsSearchads360V0ResourcesAd extends \Google\Collection
{
  
  public const TYPE_UNSPECIFIED = 'UNSPECIFIED';
  
  public const TYPE_UNKNOWN = 'UNKNOWN';
  
  public const TYPE_TEXT_AD = 'TEXT_AD';
  
  public const TYPE_EXPANDED_TEXT_AD = 'EXPANDED_TEXT_AD';
  
  public const TYPE_CALL_ONLY_AD = 'CALL_ONLY_AD';
  
  public const TYPE_EXPANDED_DYNAMIC_SEARCH_AD = 'EXPANDED_DYNAMIC_SEARCH_AD';
  
  public const TYPE_HOTEL_AD = 'HOTEL_AD';
  
  public const TYPE_SHOPPING_SMART_AD = 'SHOPPING_SMART_AD';
  
  public const TYPE_SHOPPING_PRODUCT_AD = 'SHOPPING_PRODUCT_AD';
  
  public const TYPE_VIDEO_AD = 'VIDEO_AD';
  
  public const TYPE_GMAIL_AD = 'GMAIL_AD';
  
  public const TYPE_IMAGE_AD = 'IMAGE_AD';
  
  public const TYPE_RESPONSIVE_SEARCH_AD = 'RESPONSIVE_SEARCH_AD';
  
  public const TYPE_LEGACY_RESPONSIVE_DISPLAY_AD = 'LEGACY_RESPONSIVE_DISPLAY_AD';
  
  public const TYPE_APP_AD = 'APP_AD';
  
  public const TYPE_LEGACY_APP_INSTALL_AD = 'LEGACY_APP_INSTALL_AD';
  
  public const TYPE_RESPONSIVE_DISPLAY_AD = 'RESPONSIVE_DISPLAY_AD';
  
  public const TYPE_LOCAL_AD = 'LOCAL_AD';
  
  public const TYPE_HTML5_UPLOAD_AD = 'HTML5_UPLOAD_AD';
  
  public const TYPE_DYNAMIC_HTML5_AD = 'DYNAMIC_HTML5_AD';
  
  public const TYPE_APP_ENGAGEMENT_AD = 'APP_ENGAGEMENT_AD';
  
  public const TYPE_SHOPPING_COMPARISON_LISTING_AD = 'SHOPPING_COMPARISON_LISTING_AD';
  
  public const TYPE_VIDEO_BUMPER_AD = 'VIDEO_BUMPER_AD';
  
  public const TYPE_VIDEO_NON_SKIPPABLE_IN_STREAM_AD = 'VIDEO_NON_SKIPPABLE_IN_STREAM_AD';
  
  public const TYPE_VIDEO_OUTSTREAM_AD = 'VIDEO_OUTSTREAM_AD';
  
  public const TYPE_VIDEO_TRUEVIEW_DISCOVERY_AD = 'VIDEO_TRUEVIEW_DISCOVERY_AD';
  
  public const TYPE_VIDEO_TRUEVIEW_IN_STREAM_AD = 'VIDEO_TRUEVIEW_IN_STREAM_AD';
  
  public const TYPE_VIDEO_RESPONSIVE_AD = 'VIDEO_RESPONSIVE_AD';
  
  public const TYPE_SMART_CAMPAIGN_AD = 'SMART_CAMPAIGN_AD';
  
  public const TYPE_APP_PRE_REGISTRATION_AD = 'APP_PRE_REGISTRATION_AD';
  
  public const TYPE_DISCOVERY_MULTI_ASSET_AD = 'DISCOVERY_MULTI_ASSET_AD';
  
  public const TYPE_DISCOVERY_CAROUSEL_AD = 'DISCOVERY_CAROUSEL_AD';
  
  public const TYPE_TRAVEL_AD = 'TRAVEL_AD';
  
  public const TYPE_DISCOVERY_VIDEO_RESPONSIVE_AD = 'DISCOVERY_VIDEO_RESPONSIVE_AD';
  
  public const TYPE_MULTIMEDIA_AD = 'MULTIMEDIA_AD';
  protected $collection_key = 'finalUrls';
  
  public $displayUrl;
  protected $expandedDynamicSearchAdType = GoogleAdsSearchads360V0CommonSearchAds360ExpandedDynamicSearchAdInfo::class;
  protected $expandedDynamicSearchAdDataType = '';
  protected $expandedTextAdType = GoogleAdsSearchads360V0CommonSearchAds360ExpandedTextAdInfo::class;
  protected $expandedTextAdDataType = '';
  protected $finalAppUrlsType = GoogleAdsSearchads360V0CommonFinalAppUrl::class;
  protected $finalAppUrlsDataType = 'array';
  
  public $finalMobileUrls;
  
  public $finalUrlSuffix;
  
  public $finalUrls;
  
  public $id;
  
  public $name;
  protected $productAdType = GoogleAdsSearchads360V0CommonSearchAds360ProductAdInfo::class;
  protected $productAdDataType = '';
  
  public $resourceName;
  protected $responsiveSearchAdType = GoogleAdsSearchads360V0CommonSearchAds360ResponsiveSearchAdInfo::class;
  protected $responsiveSearchAdDataType = '';
  protected $textAdType = GoogleAdsSearchads360V0CommonSearchAds360TextAdInfo::class;
  protected $textAdDataType = '';
  
  public $trackingUrlTemplate;
  
  public $type;

  
  public function setDisplayUrl($displayUrl)
  {
    $this->displayUrl = $displayUrl;
  }
  
  public function getDisplayUrl()
  {
    return $this->displayUrl;
  }
  
  public function setExpandedDynamicSearchAd(GoogleAdsSearchads360V0CommonSearchAds360ExpandedDynamicSearchAdInfo $expandedDynamicSearchAd)
  {
    $this->expandedDynamicSearchAd = $expandedDynamicSearchAd;
  }
  
  public function getExpandedDynamicSearchAd()
  {
    return $this->expandedDynamicSearchAd;
  }
  
  public function setExpandedTextAd(GoogleAdsSearchads360V0CommonSearchAds360ExpandedTextAdInfo $expandedTextAd)
  {
    $this->expandedTextAd = $expandedTextAd;
  }
  
  public function getExpandedTextAd()
  {
    return $this->expandedTextAd;
  }
  
  public function setFinalAppUrls($finalAppUrls)
  {
    $this->finalAppUrls = $finalAppUrls;
  }
  
  public function getFinalAppUrls()
  {
    return $this->finalAppUrls;
  }
  
  public function setFinalMobileUrls($finalMobileUrls)
  {
    $this->finalMobileUrls = $finalMobileUrls;
  }
  
  public function getFinalMobileUrls()
  {
    return $this->finalMobileUrls;
  }
  
  public function setFinalUrlSuffix($finalUrlSuffix)
  {
    $this->finalUrlSuffix = $finalUrlSuffix;
  }
  
  public function getFinalUrlSuffix()
  {
    return $this->finalUrlSuffix;
  }
  
  public function setFinalUrls($finalUrls)
  {
    $this->finalUrls = $finalUrls;
  }
  
  public function getFinalUrls()
  {
    return $this->finalUrls;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setProductAd(GoogleAdsSearchads360V0CommonSearchAds360ProductAdInfo $productAd)
  {
    $this->productAd = $productAd;
  }
  
  public function getProductAd()
  {
    return $this->productAd;
  }
  
  public function setResourceName($resourceName)
  {
    $this->resourceName = $resourceName;
  }
  
  public function getResourceName()
  {
    return $this->resourceName;
  }
  
  public function setResponsiveSearchAd(GoogleAdsSearchads360V0CommonSearchAds360ResponsiveSearchAdInfo $responsiveSearchAd)
  {
    $this->responsiveSearchAd = $responsiveSearchAd;
  }
  
  public function getResponsiveSearchAd()
  {
    return $this->responsiveSearchAd;
  }
  
  public function setTextAd(GoogleAdsSearchads360V0CommonSearchAds360TextAdInfo $textAd)
  {
    $this->textAd = $textAd;
  }
  
  public function getTextAd()
  {
    return $this->textAd;
  }
  
  public function setTrackingUrlTemplate($trackingUrlTemplate)
  {
    $this->trackingUrlTemplate = $trackingUrlTemplate;
  }
  
  public function getTrackingUrlTemplate()
  {
    return $this->trackingUrlTemplate;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
}


class_alias(GoogleAdsSearchads360V0ResourcesAd::class, 'Google_Service_SA360_GoogleAdsSearchads360V0ResourcesAd');
