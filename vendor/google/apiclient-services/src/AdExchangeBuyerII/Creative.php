<?php


namespace Google\Service\AdExchangeBuyerII;

class Creative extends \Google\Collection
{
  
  public const DEALS_STATUS_STATUS_UNSPECIFIED = 'STATUS_UNSPECIFIED';
  
  public const DEALS_STATUS_NOT_CHECKED = 'NOT_CHECKED';
  
  public const DEALS_STATUS_CONDITIONALLY_APPROVED = 'CONDITIONALLY_APPROVED';
  
  public const DEALS_STATUS_APPROVED = 'APPROVED';
  
  public const DEALS_STATUS_DISAPPROVED = 'DISAPPROVED';
  
  public const DEALS_STATUS_PENDING_REVIEW = 'PENDING_REVIEW';
  
  public const DEALS_STATUS_STATUS_TYPE_UNSPECIFIED = 'STATUS_TYPE_UNSPECIFIED';
  
  public const OPEN_AUCTION_STATUS_STATUS_UNSPECIFIED = 'STATUS_UNSPECIFIED';
  
  public const OPEN_AUCTION_STATUS_NOT_CHECKED = 'NOT_CHECKED';
  
  public const OPEN_AUCTION_STATUS_CONDITIONALLY_APPROVED = 'CONDITIONALLY_APPROVED';
  
  public const OPEN_AUCTION_STATUS_APPROVED = 'APPROVED';
  
  public const OPEN_AUCTION_STATUS_DISAPPROVED = 'DISAPPROVED';
  
  public const OPEN_AUCTION_STATUS_PENDING_REVIEW = 'PENDING_REVIEW';
  
  public const OPEN_AUCTION_STATUS_STATUS_TYPE_UNSPECIFIED = 'STATUS_TYPE_UNSPECIFIED';
  protected $collection_key = 'vendorIds';
  
  public $accountId;
  
  public $adChoicesDestinationUrl;
  protected $adTechnologyProvidersType = AdTechnologyProviders::class;
  protected $adTechnologyProvidersDataType = '';
  
  public $advertiserName;
  
  public $agencyId;
  
  public $apiUpdateTime;
  
  public $attributes;
  
  public $clickThroughUrls;
  protected $correctionsType = Correction::class;
  protected $correctionsDataType = 'array';
  
  public $creativeId;
  
  public $dealsStatus;
  
  public $declaredClickThroughUrls;
  
  public $detectedAdvertiserIds;
  
  public $detectedDomains;
  
  public $detectedLanguages;
  
  public $detectedProductCategories;
  
  public $detectedSensitiveCategories;
  protected $htmlType = HtmlContent::class;
  protected $htmlDataType = '';
  
  public $impressionTrackingUrls;
  protected $nativeType = NativeContent::class;
  protected $nativeDataType = '';
  
  public $openAuctionStatus;
  
  public $restrictedCategories;
  protected $servingRestrictionsType = ServingRestriction::class;
  protected $servingRestrictionsDataType = 'array';
  
  public $vendorIds;
  
  public $version;
  protected $videoType = VideoContent::class;
  protected $videoDataType = '';

  
  public function setAccountId($accountId)
  {
    $this->accountId = $accountId;
  }
  
  public function getAccountId()
  {
    return $this->accountId;
  }
  
  public function setAdChoicesDestinationUrl($adChoicesDestinationUrl)
  {
    $this->adChoicesDestinationUrl = $adChoicesDestinationUrl;
  }
  
  public function getAdChoicesDestinationUrl()
  {
    return $this->adChoicesDestinationUrl;
  }
  
  public function setAdTechnologyProviders(AdTechnologyProviders $adTechnologyProviders)
  {
    $this->adTechnologyProviders = $adTechnologyProviders;
  }
  
  public function getAdTechnologyProviders()
  {
    return $this->adTechnologyProviders;
  }
  
  public function setAdvertiserName($advertiserName)
  {
    $this->advertiserName = $advertiserName;
  }
  
  public function getAdvertiserName()
  {
    return $this->advertiserName;
  }
  
  public function setAgencyId($agencyId)
  {
    $this->agencyId = $agencyId;
  }
  
  public function getAgencyId()
  {
    return $this->agencyId;
  }
  
  public function setApiUpdateTime($apiUpdateTime)
  {
    $this->apiUpdateTime = $apiUpdateTime;
  }
  
  public function getApiUpdateTime()
  {
    return $this->apiUpdateTime;
  }
  
  public function setAttributes($attributes)
  {
    $this->attributes = $attributes;
  }
  
  public function getAttributes()
  {
    return $this->attributes;
  }
  
  public function setClickThroughUrls($clickThroughUrls)
  {
    $this->clickThroughUrls = $clickThroughUrls;
  }
  
  public function getClickThroughUrls()
  {
    return $this->clickThroughUrls;
  }
  
  public function setCorrections($corrections)
  {
    $this->corrections = $corrections;
  }
  
  public function getCorrections()
  {
    return $this->corrections;
  }
  
  public function setCreativeId($creativeId)
  {
    $this->creativeId = $creativeId;
  }
  
  public function getCreativeId()
  {
    return $this->creativeId;
  }
  
  public function setDealsStatus($dealsStatus)
  {
    $this->dealsStatus = $dealsStatus;
  }
  
  public function getDealsStatus()
  {
    return $this->dealsStatus;
  }
  
  public function setDeclaredClickThroughUrls($declaredClickThroughUrls)
  {
    $this->declaredClickThroughUrls = $declaredClickThroughUrls;
  }
  
  public function getDeclaredClickThroughUrls()
  {
    return $this->declaredClickThroughUrls;
  }
  
  public function setDetectedAdvertiserIds($detectedAdvertiserIds)
  {
    $this->detectedAdvertiserIds = $detectedAdvertiserIds;
  }
  
  public function getDetectedAdvertiserIds()
  {
    return $this->detectedAdvertiserIds;
  }
  
  public function setDetectedDomains($detectedDomains)
  {
    $this->detectedDomains = $detectedDomains;
  }
  
  public function getDetectedDomains()
  {
    return $this->detectedDomains;
  }
  
  public function setDetectedLanguages($detectedLanguages)
  {
    $this->detectedLanguages = $detectedLanguages;
  }
  
  public function getDetectedLanguages()
  {
    return $this->detectedLanguages;
  }
  
  public function setDetectedProductCategories($detectedProductCategories)
  {
    $this->detectedProductCategories = $detectedProductCategories;
  }
  
  public function getDetectedProductCategories()
  {
    return $this->detectedProductCategories;
  }
  
  public function setDetectedSensitiveCategories($detectedSensitiveCategories)
  {
    $this->detectedSensitiveCategories = $detectedSensitiveCategories;
  }
  
  public function getDetectedSensitiveCategories()
  {
    return $this->detectedSensitiveCategories;
  }
  
  public function setHtml(HtmlContent $html)
  {
    $this->html = $html;
  }
  
  public function getHtml()
  {
    return $this->html;
  }
  
  public function setImpressionTrackingUrls($impressionTrackingUrls)
  {
    $this->impressionTrackingUrls = $impressionTrackingUrls;
  }
  
  public function getImpressionTrackingUrls()
  {
    return $this->impressionTrackingUrls;
  }
  
  public function setNative(NativeContent $native)
  {
    $this->native = $native;
  }
  
  public function getNative()
  {
    return $this->native;
  }
  
  public function setOpenAuctionStatus($openAuctionStatus)
  {
    $this->openAuctionStatus = $openAuctionStatus;
  }
  
  public function getOpenAuctionStatus()
  {
    return $this->openAuctionStatus;
  }
  
  public function setRestrictedCategories($restrictedCategories)
  {
    $this->restrictedCategories = $restrictedCategories;
  }
  
  public function getRestrictedCategories()
  {
    return $this->restrictedCategories;
  }
  
  public function setServingRestrictions($servingRestrictions)
  {
    $this->servingRestrictions = $servingRestrictions;
  }
  
  public function getServingRestrictions()
  {
    return $this->servingRestrictions;
  }
  
  public function setVendorIds($vendorIds)
  {
    $this->vendorIds = $vendorIds;
  }
  
  public function getVendorIds()
  {
    return $this->vendorIds;
  }
  
  public function setVersion($version)
  {
    $this->version = $version;
  }
  
  public function getVersion()
  {
    return $this->version;
  }
  
  public function setVideo(VideoContent $video)
  {
    $this->video = $video;
  }
  
  public function getVideo()
  {
    return $this->video;
  }
}


class_alias(Creative::class, 'Google_Service_AdExchangeBuyerII_Creative');
