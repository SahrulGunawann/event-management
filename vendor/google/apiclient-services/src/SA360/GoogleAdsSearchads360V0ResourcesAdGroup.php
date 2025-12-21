<?php


namespace Google\Service\SA360;

class GoogleAdsSearchads360V0ResourcesAdGroup extends \Google\Collection
{
  
  public const AD_ROTATION_MODE_UNSPECIFIED = 'UNSPECIFIED';
  
  public const AD_ROTATION_MODE_UNKNOWN = 'UNKNOWN';
  
  public const AD_ROTATION_MODE_OPTIMIZE = 'OPTIMIZE';
  
  public const AD_ROTATION_MODE_ROTATE_FOREVER = 'ROTATE_FOREVER';
  
  public const ENGINE_STATUS_UNSPECIFIED = 'UNSPECIFIED';
  
  public const ENGINE_STATUS_UNKNOWN = 'UNKNOWN';
  
  public const ENGINE_STATUS_AD_GROUP_ELIGIBLE = 'AD_GROUP_ELIGIBLE';
  
  public const ENGINE_STATUS_AD_GROUP_EXPIRED = 'AD_GROUP_EXPIRED';
  
  public const ENGINE_STATUS_AD_GROUP_REMOVED = 'AD_GROUP_REMOVED';
  
  public const ENGINE_STATUS_AD_GROUP_DRAFT = 'AD_GROUP_DRAFT';
  
  public const ENGINE_STATUS_AD_GROUP_PAUSED = 'AD_GROUP_PAUSED';
  
  public const ENGINE_STATUS_AD_GROUP_SERVING = 'AD_GROUP_SERVING';
  
  public const ENGINE_STATUS_AD_GROUP_SUBMITTED = 'AD_GROUP_SUBMITTED';
  
  public const ENGINE_STATUS_CAMPAIGN_PAUSED = 'CAMPAIGN_PAUSED';
  
  public const ENGINE_STATUS_ACCOUNT_PAUSED = 'ACCOUNT_PAUSED';
  
  public const STATUS_UNSPECIFIED = 'UNSPECIFIED';
  
  public const STATUS_UNKNOWN = 'UNKNOWN';
  
  public const STATUS_ENABLED = 'ENABLED';
  
  public const STATUS_PAUSED = 'PAUSED';
  
  public const STATUS_REMOVED = 'REMOVED';
  
  public const TYPE_UNSPECIFIED = 'UNSPECIFIED';
  
  public const TYPE_UNKNOWN = 'UNKNOWN';
  
  public const TYPE_SEARCH_STANDARD = 'SEARCH_STANDARD';
  
  public const TYPE_DISPLAY_STANDARD = 'DISPLAY_STANDARD';
  
  public const TYPE_SHOPPING_PRODUCT_ADS = 'SHOPPING_PRODUCT_ADS';
  
  public const TYPE_SHOPPING_SHOWCASE_ADS = 'SHOPPING_SHOWCASE_ADS';
  
  public const TYPE_HOTEL_ADS = 'HOTEL_ADS';
  
  public const TYPE_SHOPPING_SMART_ADS = 'SHOPPING_SMART_ADS';
  
  public const TYPE_VIDEO_BUMPER = 'VIDEO_BUMPER';
  
  public const TYPE_VIDEO_TRUE_VIEW_IN_STREAM = 'VIDEO_TRUE_VIEW_IN_STREAM';
  
  public const TYPE_VIDEO_TRUE_VIEW_IN_DISPLAY = 'VIDEO_TRUE_VIEW_IN_DISPLAY';
  
  public const TYPE_VIDEO_NON_SKIPPABLE_IN_STREAM = 'VIDEO_NON_SKIPPABLE_IN_STREAM';
  
  public const TYPE_VIDEO_OUTSTREAM = 'VIDEO_OUTSTREAM';
  
  public const TYPE_SEARCH_DYNAMIC_ADS = 'SEARCH_DYNAMIC_ADS';
  
  public const TYPE_SHOPPING_COMPARISON_LISTING_ADS = 'SHOPPING_COMPARISON_LISTING_ADS';
  
  public const TYPE_PROMOTED_HOTEL_ADS = 'PROMOTED_HOTEL_ADS';
  
  public const TYPE_VIDEO_RESPONSIVE = 'VIDEO_RESPONSIVE';
  
  public const TYPE_VIDEO_EFFICIENT_REACH = 'VIDEO_EFFICIENT_REACH';
  
  public const TYPE_SMART_CAMPAIGN_ADS = 'SMART_CAMPAIGN_ADS';
  
  public const TYPE_TRAVEL_ADS = 'TRAVEL_ADS';
  protected $collection_key = 'labels';
  
  public $adRotationMode;
  
  public $cpcBidMicros;
  
  public $creationTime;
  
  public $effectiveLabels;
  
  public $endDate;
  
  public $engineId;
  
  public $engineStatus;
  
  public $finalUrlSuffix;
  
  public $id;
  
  public $labels;
  
  public $languageCode;
  
  public $lastModifiedTime;
  
  public $name;
  
  public $resourceName;
  
  public $startDate;
  
  public $status;
  protected $targetingSettingType = GoogleAdsSearchads360V0CommonTargetingSetting::class;
  protected $targetingSettingDataType = '';
  
  public $trackingUrlTemplate;
  
  public $type;

  
  public function setAdRotationMode($adRotationMode)
  {
    $this->adRotationMode = $adRotationMode;
  }
  
  public function getAdRotationMode()
  {
    return $this->adRotationMode;
  }
  
  public function setCpcBidMicros($cpcBidMicros)
  {
    $this->cpcBidMicros = $cpcBidMicros;
  }
  
  public function getCpcBidMicros()
  {
    return $this->cpcBidMicros;
  }
  
  public function setCreationTime($creationTime)
  {
    $this->creationTime = $creationTime;
  }
  
  public function getCreationTime()
  {
    return $this->creationTime;
  }
  
  public function setEffectiveLabels($effectiveLabels)
  {
    $this->effectiveLabels = $effectiveLabels;
  }
  
  public function getEffectiveLabels()
  {
    return $this->effectiveLabels;
  }
  
  public function setEndDate($endDate)
  {
    $this->endDate = $endDate;
  }
  
  public function getEndDate()
  {
    return $this->endDate;
  }
  
  public function setEngineId($engineId)
  {
    $this->engineId = $engineId;
  }
  
  public function getEngineId()
  {
    return $this->engineId;
  }
  
  public function setEngineStatus($engineStatus)
  {
    $this->engineStatus = $engineStatus;
  }
  
  public function getEngineStatus()
  {
    return $this->engineStatus;
  }
  
  public function setFinalUrlSuffix($finalUrlSuffix)
  {
    $this->finalUrlSuffix = $finalUrlSuffix;
  }
  
  public function getFinalUrlSuffix()
  {
    return $this->finalUrlSuffix;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
  }
  
  public function setLanguageCode($languageCode)
  {
    $this->languageCode = $languageCode;
  }
  
  public function getLanguageCode()
  {
    return $this->languageCode;
  }
  
  public function setLastModifiedTime($lastModifiedTime)
  {
    $this->lastModifiedTime = $lastModifiedTime;
  }
  
  public function getLastModifiedTime()
  {
    return $this->lastModifiedTime;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setResourceName($resourceName)
  {
    $this->resourceName = $resourceName;
  }
  
  public function getResourceName()
  {
    return $this->resourceName;
  }
  
  public function setStartDate($startDate)
  {
    $this->startDate = $startDate;
  }
  
  public function getStartDate()
  {
    return $this->startDate;
  }
  
  public function setStatus($status)
  {
    $this->status = $status;
  }
  
  public function getStatus()
  {
    return $this->status;
  }
  
  public function setTargetingSetting(GoogleAdsSearchads360V0CommonTargetingSetting $targetingSetting)
  {
    $this->targetingSetting = $targetingSetting;
  }
  
  public function getTargetingSetting()
  {
    return $this->targetingSetting;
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


class_alias(GoogleAdsSearchads360V0ResourcesAdGroup::class, 'Google_Service_SA360_GoogleAdsSearchads360V0ResourcesAdGroup');
