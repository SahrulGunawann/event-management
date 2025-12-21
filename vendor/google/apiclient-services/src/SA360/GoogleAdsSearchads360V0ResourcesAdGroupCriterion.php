<?php


namespace Google\Service\SA360;

class GoogleAdsSearchads360V0ResourcesAdGroupCriterion extends \Google\Collection
{
  
  public const ENGINE_STATUS_UNSPECIFIED = 'UNSPECIFIED';
  
  public const ENGINE_STATUS_UNKNOWN = 'UNKNOWN';
  
  public const ENGINE_STATUS_AD_GROUP_CRITERION_ELIGIBLE = 'AD_GROUP_CRITERION_ELIGIBLE';
  
  public const ENGINE_STATUS_AD_GROUP_CRITERION_INAPPROPRIATE_FOR_CAMPAIGN = 'AD_GROUP_CRITERION_INAPPROPRIATE_FOR_CAMPAIGN';
  
  public const ENGINE_STATUS_AD_GROUP_CRITERION_INVALID_MOBILE_SEARCH = 'AD_GROUP_CRITERION_INVALID_MOBILE_SEARCH';
  
  public const ENGINE_STATUS_AD_GROUP_CRITERION_INVALID_PC_SEARCH = 'AD_GROUP_CRITERION_INVALID_PC_SEARCH';
  
  public const ENGINE_STATUS_AD_GROUP_CRITERION_INVALID_SEARCH = 'AD_GROUP_CRITERION_INVALID_SEARCH';
  
  public const ENGINE_STATUS_AD_GROUP_CRITERION_LOW_SEARCH_VOLUME = 'AD_GROUP_CRITERION_LOW_SEARCH_VOLUME';
  
  public const ENGINE_STATUS_AD_GROUP_CRITERION_MOBILE_URL_UNDER_REVIEW = 'AD_GROUP_CRITERION_MOBILE_URL_UNDER_REVIEW';
  
  public const ENGINE_STATUS_AD_GROUP_CRITERION_PARTIALLY_INVALID = 'AD_GROUP_CRITERION_PARTIALLY_INVALID';
  
  public const ENGINE_STATUS_AD_GROUP_CRITERION_TO_BE_ACTIVATED = 'AD_GROUP_CRITERION_TO_BE_ACTIVATED';
  
  public const ENGINE_STATUS_AD_GROUP_CRITERION_UNDER_REVIEW = 'AD_GROUP_CRITERION_UNDER_REVIEW';
  
  public const ENGINE_STATUS_AD_GROUP_CRITERION_NOT_REVIEWED = 'AD_GROUP_CRITERION_NOT_REVIEWED';
  
  public const ENGINE_STATUS_AD_GROUP_CRITERION_ON_HOLD = 'AD_GROUP_CRITERION_ON_HOLD';
  
  public const ENGINE_STATUS_AD_GROUP_CRITERION_PENDING_REVIEW = 'AD_GROUP_CRITERION_PENDING_REVIEW';
  
  public const ENGINE_STATUS_AD_GROUP_CRITERION_PAUSED = 'AD_GROUP_CRITERION_PAUSED';
  
  public const ENGINE_STATUS_AD_GROUP_CRITERION_REMOVED = 'AD_GROUP_CRITERION_REMOVED';
  
  public const ENGINE_STATUS_AD_GROUP_CRITERION_APPROVED = 'AD_GROUP_CRITERION_APPROVED';
  
  public const ENGINE_STATUS_AD_GROUP_CRITERION_DISAPPROVED = 'AD_GROUP_CRITERION_DISAPPROVED';
  
  public const ENGINE_STATUS_AD_GROUP_CRITERION_SERVING = 'AD_GROUP_CRITERION_SERVING';
  
  public const ENGINE_STATUS_AD_GROUP_CRITERION_ACCOUNT_PAUSED = 'AD_GROUP_CRITERION_ACCOUNT_PAUSED';
  
  public const STATUS_UNSPECIFIED = 'UNSPECIFIED';
  
  public const STATUS_UNKNOWN = 'UNKNOWN';
  
  public const STATUS_ENABLED = 'ENABLED';
  
  public const STATUS_PAUSED = 'PAUSED';
  
  public const STATUS_REMOVED = 'REMOVED';
  
  public const TYPE_UNSPECIFIED = 'UNSPECIFIED';
  
  public const TYPE_UNKNOWN = 'UNKNOWN';
  
  public const TYPE_KEYWORD = 'KEYWORD';
  
  public const TYPE_PLACEMENT = 'PLACEMENT';
  
  public const TYPE_MOBILE_APP_CATEGORY = 'MOBILE_APP_CATEGORY';
  
  public const TYPE_MOBILE_APPLICATION = 'MOBILE_APPLICATION';
  
  public const TYPE_DEVICE = 'DEVICE';
  
  public const TYPE_LOCATION = 'LOCATION';
  
  public const TYPE_LISTING_GROUP = 'LISTING_GROUP';
  
  public const TYPE_AD_SCHEDULE = 'AD_SCHEDULE';
  
  public const TYPE_AGE_RANGE = 'AGE_RANGE';
  
  public const TYPE_GENDER = 'GENDER';
  
  public const TYPE_INCOME_RANGE = 'INCOME_RANGE';
  
  public const TYPE_PARENTAL_STATUS = 'PARENTAL_STATUS';
  
  public const TYPE_YOUTUBE_VIDEO = 'YOUTUBE_VIDEO';
  
  public const TYPE_YOUTUBE_CHANNEL = 'YOUTUBE_CHANNEL';
  
  public const TYPE_USER_LIST = 'USER_LIST';
  
  public const TYPE_PROXIMITY = 'PROXIMITY';
  
  public const TYPE_TOPIC = 'TOPIC';
  
  public const TYPE_LISTING_SCOPE = 'LISTING_SCOPE';
  
  public const TYPE_LANGUAGE = 'LANGUAGE';
  
  public const TYPE_IP_BLOCK = 'IP_BLOCK';
  
  public const TYPE_CONTENT_LABEL = 'CONTENT_LABEL';
  
  public const TYPE_CARRIER = 'CARRIER';
  
  public const TYPE_USER_INTEREST = 'USER_INTEREST';
  
  public const TYPE_WEBPAGE = 'WEBPAGE';
  
  public const TYPE_OPERATING_SYSTEM_VERSION = 'OPERATING_SYSTEM_VERSION';
  
  public const TYPE_APP_PAYMENT_MODEL = 'APP_PAYMENT_MODEL';
  
  public const TYPE_MOBILE_DEVICE = 'MOBILE_DEVICE';
  
  public const TYPE_CUSTOM_AFFINITY = 'CUSTOM_AFFINITY';
  
  public const TYPE_CUSTOM_INTENT = 'CUSTOM_INTENT';
  
  public const TYPE_LOCATION_GROUP = 'LOCATION_GROUP';
  
  public const TYPE_CUSTOM_AUDIENCE = 'CUSTOM_AUDIENCE';
  
  public const TYPE_COMBINED_AUDIENCE = 'COMBINED_AUDIENCE';
  
  public const TYPE_KEYWORD_THEME = 'KEYWORD_THEME';
  
  public const TYPE_AUDIENCE = 'AUDIENCE';
  
  public const TYPE_LOCAL_SERVICE_ID = 'LOCAL_SERVICE_ID';
  
  public const TYPE_BRAND = 'BRAND';
  
  public const TYPE_BRAND_LIST = 'BRAND_LIST';
  
  public const TYPE_LIFE_EVENT = 'LIFE_EVENT';
  protected $collection_key = 'urlCustomParameters';
  
  public $adGroup;
  protected $ageRangeType = GoogleAdsSearchads360V0CommonAgeRangeInfo::class;
  protected $ageRangeDataType = '';
  
  public $bidModifier;
  
  public $cpcBidMicros;
  
  public $creationTime;
  
  public $criterionId;
  
  public $effectiveCpcBidMicros;
  
  public $effectiveLabels;
  
  public $engineId;
  
  public $engineStatus;
  
  public $finalMobileUrls;
  
  public $finalUrlSuffix;
  
  public $finalUrls;
  protected $genderType = GoogleAdsSearchads360V0CommonGenderInfo::class;
  protected $genderDataType = '';
  protected $keywordType = GoogleAdsSearchads360V0CommonKeywordInfo::class;
  protected $keywordDataType = '';
  
  public $labels;
  
  public $lastModifiedTime;
  protected $listingGroupType = GoogleAdsSearchads360V0CommonListingGroupInfo::class;
  protected $listingGroupDataType = '';
  protected $locationType = GoogleAdsSearchads360V0CommonLocationInfo::class;
  protected $locationDataType = '';
  
  public $negative;
  protected $positionEstimatesType = GoogleAdsSearchads360V0ResourcesAdGroupCriterionPositionEstimates::class;
  protected $positionEstimatesDataType = '';
  protected $qualityInfoType = GoogleAdsSearchads360V0ResourcesAdGroupCriterionQualityInfo::class;
  protected $qualityInfoDataType = '';
  
  public $resourceName;
  
  public $status;
  
  public $trackingUrlTemplate;
  
  public $type;
  protected $urlCustomParametersType = GoogleAdsSearchads360V0CommonCustomParameter::class;
  protected $urlCustomParametersDataType = 'array';
  protected $userListType = GoogleAdsSearchads360V0CommonUserListInfo::class;
  protected $userListDataType = '';
  protected $webpageType = GoogleAdsSearchads360V0CommonWebpageInfo::class;
  protected $webpageDataType = '';

  
  public function setAdGroup($adGroup)
  {
    $this->adGroup = $adGroup;
  }
  
  public function getAdGroup()
  {
    return $this->adGroup;
  }
  
  public function setAgeRange(GoogleAdsSearchads360V0CommonAgeRangeInfo $ageRange)
  {
    $this->ageRange = $ageRange;
  }
  
  public function getAgeRange()
  {
    return $this->ageRange;
  }
  public function setBidModifier($bidModifier)
  {
    $this->bidModifier = $bidModifier;
  }
  public function getBidModifier()
  {
    return $this->bidModifier;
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
  
  public function setCriterionId($criterionId)
  {
    $this->criterionId = $criterionId;
  }
  
  public function getCriterionId()
  {
    return $this->criterionId;
  }
  
  public function setEffectiveCpcBidMicros($effectiveCpcBidMicros)
  {
    $this->effectiveCpcBidMicros = $effectiveCpcBidMicros;
  }
  
  public function getEffectiveCpcBidMicros()
  {
    return $this->effectiveCpcBidMicros;
  }
  
  public function setEffectiveLabels($effectiveLabels)
  {
    $this->effectiveLabels = $effectiveLabels;
  }
  
  public function getEffectiveLabels()
  {
    return $this->effectiveLabels;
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
  
  public function setGender(GoogleAdsSearchads360V0CommonGenderInfo $gender)
  {
    $this->gender = $gender;
  }
  
  public function getGender()
  {
    return $this->gender;
  }
  
  public function setKeyword(GoogleAdsSearchads360V0CommonKeywordInfo $keyword)
  {
    $this->keyword = $keyword;
  }
  
  public function getKeyword()
  {
    return $this->keyword;
  }
  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
  }
  
  public function setLastModifiedTime($lastModifiedTime)
  {
    $this->lastModifiedTime = $lastModifiedTime;
  }
  
  public function getLastModifiedTime()
  {
    return $this->lastModifiedTime;
  }
  
  public function setListingGroup(GoogleAdsSearchads360V0CommonListingGroupInfo $listingGroup)
  {
    $this->listingGroup = $listingGroup;
  }
  
  public function getListingGroup()
  {
    return $this->listingGroup;
  }
  
  public function setLocation(GoogleAdsSearchads360V0CommonLocationInfo $location)
  {
    $this->location = $location;
  }
  
  public function getLocation()
  {
    return $this->location;
  }
  
  public function setNegative($negative)
  {
    $this->negative = $negative;
  }
  
  public function getNegative()
  {
    return $this->negative;
  }
  
  public function setPositionEstimates(GoogleAdsSearchads360V0ResourcesAdGroupCriterionPositionEstimates $positionEstimates)
  {
    $this->positionEstimates = $positionEstimates;
  }
  
  public function getPositionEstimates()
  {
    return $this->positionEstimates;
  }
  
  public function setQualityInfo(GoogleAdsSearchads360V0ResourcesAdGroupCriterionQualityInfo $qualityInfo)
  {
    $this->qualityInfo = $qualityInfo;
  }
  
  public function getQualityInfo()
  {
    return $this->qualityInfo;
  }
  
  public function setResourceName($resourceName)
  {
    $this->resourceName = $resourceName;
  }
  
  public function getResourceName()
  {
    return $this->resourceName;
  }
  
  public function setStatus($status)
  {
    $this->status = $status;
  }
  
  public function getStatus()
  {
    return $this->status;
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
  
  public function setUserList(GoogleAdsSearchads360V0CommonUserListInfo $userList)
  {
    $this->userList = $userList;
  }
  
  public function getUserList()
  {
    return $this->userList;
  }
  
  public function setWebpage(GoogleAdsSearchads360V0CommonWebpageInfo $webpage)
  {
    $this->webpage = $webpage;
  }
  
  public function getWebpage()
  {
    return $this->webpage;
  }
}


class_alias(GoogleAdsSearchads360V0ResourcesAdGroupCriterion::class, 'Google_Service_SA360_GoogleAdsSearchads360V0ResourcesAdGroupCriterion');
