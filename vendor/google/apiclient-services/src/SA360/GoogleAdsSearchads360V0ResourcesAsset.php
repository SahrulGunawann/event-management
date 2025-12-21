<?php


namespace Google\Service\SA360;

class GoogleAdsSearchads360V0ResourcesAsset extends \Google\Collection
{
  
  public const ENGINE_STATUS_UNSPECIFIED = 'UNSPECIFIED';
  
  public const ENGINE_STATUS_UNKNOWN = 'UNKNOWN';
  
  public const ENGINE_STATUS_SERVING = 'SERVING';
  
  public const ENGINE_STATUS_SERVING_LIMITED = 'SERVING_LIMITED';
  
  public const ENGINE_STATUS_DISAPPROVED = 'DISAPPROVED';
  
  public const ENGINE_STATUS_DISABLED = 'DISABLED';
  
  public const ENGINE_STATUS_REMOVED = 'REMOVED';
  
  public const STATUS_UNSPECIFIED = 'UNSPECIFIED';
  
  public const STATUS_UNKNOWN = 'UNKNOWN';
  
  public const STATUS_ENABLED = 'ENABLED';
  
  public const STATUS_REMOVED = 'REMOVED';
  
  public const STATUS_ARCHIVED = 'ARCHIVED';
  
  public const STATUS_PENDING_SYSTEM_GENERATED = 'PENDING_SYSTEM_GENERATED';
  
  public const TYPE_UNSPECIFIED = 'UNSPECIFIED';
  
  public const TYPE_UNKNOWN = 'UNKNOWN';
  
  public const TYPE_YOUTUBE_VIDEO = 'YOUTUBE_VIDEO';
  
  public const TYPE_MEDIA_BUNDLE = 'MEDIA_BUNDLE';
  
  public const TYPE_IMAGE = 'IMAGE';
  
  public const TYPE_TEXT = 'TEXT';
  
  public const TYPE_LEAD_FORM = 'LEAD_FORM';
  
  public const TYPE_BOOK_ON_GOOGLE = 'BOOK_ON_GOOGLE';
  
  public const TYPE_PROMOTION = 'PROMOTION';
  
  public const TYPE_CALLOUT = 'CALLOUT';
  
  public const TYPE_STRUCTURED_SNIPPET = 'STRUCTURED_SNIPPET';
  
  public const TYPE_SITELINK = 'SITELINK';
  
  public const TYPE_PAGE_FEED = 'PAGE_FEED';
  
  public const TYPE_DYNAMIC_EDUCATION = 'DYNAMIC_EDUCATION';
  
  public const TYPE_MOBILE_APP = 'MOBILE_APP';
  
  public const TYPE_HOTEL_CALLOUT = 'HOTEL_CALLOUT';
  
  public const TYPE_CALL = 'CALL';
  
  public const TYPE_PRICE = 'PRICE';
  
  public const TYPE_CALL_TO_ACTION = 'CALL_TO_ACTION';
  
  public const TYPE_DYNAMIC_REAL_ESTATE = 'DYNAMIC_REAL_ESTATE';
  
  public const TYPE_DYNAMIC_CUSTOM = 'DYNAMIC_CUSTOM';
  
  public const TYPE_DYNAMIC_HOTELS_AND_RENTALS = 'DYNAMIC_HOTELS_AND_RENTALS';
  
  public const TYPE_DYNAMIC_FLIGHTS = 'DYNAMIC_FLIGHTS';
  
  public const TYPE_DISCOVERY_CAROUSEL_CARD = 'DISCOVERY_CAROUSEL_CARD';
  
  public const TYPE_DYNAMIC_TRAVEL = 'DYNAMIC_TRAVEL';
  
  public const TYPE_DYNAMIC_LOCAL = 'DYNAMIC_LOCAL';
  
  public const TYPE_DYNAMIC_JOBS = 'DYNAMIC_JOBS';
  
  public const TYPE_LOCATION = 'LOCATION';
  
  public const TYPE_HOTEL_PROPERTY = 'HOTEL_PROPERTY';
  protected $collection_key = 'urlCustomParameters';
  protected $callAssetType = GoogleAdsSearchads360V0CommonUnifiedCallAsset::class;
  protected $callAssetDataType = '';
  protected $callToActionAssetType = GoogleAdsSearchads360V0CommonCallToActionAsset::class;
  protected $callToActionAssetDataType = '';
  protected $calloutAssetType = GoogleAdsSearchads360V0CommonUnifiedCalloutAsset::class;
  protected $calloutAssetDataType = '';
  
  public $creationTime;
  
  public $engineStatus;
  
  public $finalMobileUrls;
  
  public $finalUrlSuffix;
  
  public $finalUrls;
  
  public $id;
  protected $imageAssetType = GoogleAdsSearchads360V0CommonImageAsset::class;
  protected $imageAssetDataType = '';
  
  public $lastModifiedTime;
  protected $locationAssetType = GoogleAdsSearchads360V0CommonUnifiedLocationAsset::class;
  protected $locationAssetDataType = '';
  protected $mobileAppAssetType = GoogleAdsSearchads360V0CommonMobileAppAsset::class;
  protected $mobileAppAssetDataType = '';
  
  public $name;
  protected $pageFeedAssetType = GoogleAdsSearchads360V0CommonUnifiedPageFeedAsset::class;
  protected $pageFeedAssetDataType = '';
  
  public $resourceName;
  protected $sitelinkAssetType = GoogleAdsSearchads360V0CommonUnifiedSitelinkAsset::class;
  protected $sitelinkAssetDataType = '';
  
  public $status;
  protected $textAssetType = GoogleAdsSearchads360V0CommonTextAsset::class;
  protected $textAssetDataType = '';
  
  public $trackingUrlTemplate;
  
  public $type;
  protected $urlCustomParametersType = GoogleAdsSearchads360V0CommonCustomParameter::class;
  protected $urlCustomParametersDataType = 'array';
  protected $youtubeVideoAssetType = GoogleAdsSearchads360V0CommonYoutubeVideoAsset::class;
  protected $youtubeVideoAssetDataType = '';

  
  public function setCallAsset(GoogleAdsSearchads360V0CommonUnifiedCallAsset $callAsset)
  {
    $this->callAsset = $callAsset;
  }
  
  public function getCallAsset()
  {
    return $this->callAsset;
  }
  
  public function setCallToActionAsset(GoogleAdsSearchads360V0CommonCallToActionAsset $callToActionAsset)
  {
    $this->callToActionAsset = $callToActionAsset;
  }
  
  public function getCallToActionAsset()
  {
    return $this->callToActionAsset;
  }
  
  public function setCalloutAsset(GoogleAdsSearchads360V0CommonUnifiedCalloutAsset $calloutAsset)
  {
    $this->calloutAsset = $calloutAsset;
  }
  
  public function getCalloutAsset()
  {
    return $this->calloutAsset;
  }
  
  public function setCreationTime($creationTime)
  {
    $this->creationTime = $creationTime;
  }
  
  public function getCreationTime()
  {
    return $this->creationTime;
  }
  
  public function setEngineStatus($engineStatus)
  {
    $this->engineStatus = $engineStatus;
  }
  
  public function getEngineStatus()
  {
    return $this->engineStatus;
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
  
  public function setImageAsset(GoogleAdsSearchads360V0CommonImageAsset $imageAsset)
  {
    $this->imageAsset = $imageAsset;
  }
  
  public function getImageAsset()
  {
    return $this->imageAsset;
  }
  
  public function setLastModifiedTime($lastModifiedTime)
  {
    $this->lastModifiedTime = $lastModifiedTime;
  }
  
  public function getLastModifiedTime()
  {
    return $this->lastModifiedTime;
  }
  
  public function setLocationAsset(GoogleAdsSearchads360V0CommonUnifiedLocationAsset $locationAsset)
  {
    $this->locationAsset = $locationAsset;
  }
  
  public function getLocationAsset()
  {
    return $this->locationAsset;
  }
  
  public function setMobileAppAsset(GoogleAdsSearchads360V0CommonMobileAppAsset $mobileAppAsset)
  {
    $this->mobileAppAsset = $mobileAppAsset;
  }
  
  public function getMobileAppAsset()
  {
    return $this->mobileAppAsset;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setPageFeedAsset(GoogleAdsSearchads360V0CommonUnifiedPageFeedAsset $pageFeedAsset)
  {
    $this->pageFeedAsset = $pageFeedAsset;
  }
  
  public function getPageFeedAsset()
  {
    return $this->pageFeedAsset;
  }
  
  public function setResourceName($resourceName)
  {
    $this->resourceName = $resourceName;
  }
  
  public function getResourceName()
  {
    return $this->resourceName;
  }
  
  public function setSitelinkAsset(GoogleAdsSearchads360V0CommonUnifiedSitelinkAsset $sitelinkAsset)
  {
    $this->sitelinkAsset = $sitelinkAsset;
  }
  
  public function getSitelinkAsset()
  {
    return $this->sitelinkAsset;
  }
  
  public function setStatus($status)
  {
    $this->status = $status;
  }
  
  public function getStatus()
  {
    return $this->status;
  }
  
  public function setTextAsset(GoogleAdsSearchads360V0CommonTextAsset $textAsset)
  {
    $this->textAsset = $textAsset;
  }
  
  public function getTextAsset()
  {
    return $this->textAsset;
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
  
  public function setUrlCustomParameters($urlCustomParameters)
  {
    $this->urlCustomParameters = $urlCustomParameters;
  }
  
  public function getUrlCustomParameters()
  {
    return $this->urlCustomParameters;
  }
  
  public function setYoutubeVideoAsset(GoogleAdsSearchads360V0CommonYoutubeVideoAsset $youtubeVideoAsset)
  {
    $this->youtubeVideoAsset = $youtubeVideoAsset;
  }
  
  public function getYoutubeVideoAsset()
  {
    return $this->youtubeVideoAsset;
  }
}


class_alias(GoogleAdsSearchads360V0ResourcesAsset::class, 'Google_Service_SA360_GoogleAdsSearchads360V0ResourcesAsset');
