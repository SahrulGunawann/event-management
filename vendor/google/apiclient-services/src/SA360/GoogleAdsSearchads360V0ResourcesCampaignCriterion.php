<?php


namespace Google\Service\SA360;

class GoogleAdsSearchads360V0ResourcesCampaignCriterion extends \Google\Model
{
  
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
  protected $ageRangeType = GoogleAdsSearchads360V0CommonAgeRangeInfo::class;
  protected $ageRangeDataType = '';
  
  public $bidModifier;
  
  public $criterionId;
  protected $deviceType = GoogleAdsSearchads360V0CommonDeviceInfo::class;
  protected $deviceDataType = '';
  
  public $displayName;
  protected $genderType = GoogleAdsSearchads360V0CommonGenderInfo::class;
  protected $genderDataType = '';
  protected $keywordType = GoogleAdsSearchads360V0CommonKeywordInfo::class;
  protected $keywordDataType = '';
  protected $languageType = GoogleAdsSearchads360V0CommonLanguageInfo::class;
  protected $languageDataType = '';
  
  public $lastModifiedTime;
  protected $locationType = GoogleAdsSearchads360V0CommonLocationInfo::class;
  protected $locationDataType = '';
  protected $locationGroupType = GoogleAdsSearchads360V0CommonLocationGroupInfo::class;
  protected $locationGroupDataType = '';
  
  public $negative;
  
  public $resourceName;
  
  public $status;
  
  public $type;
  protected $userListType = GoogleAdsSearchads360V0CommonUserListInfo::class;
  protected $userListDataType = '';
  protected $webpageType = GoogleAdsSearchads360V0CommonWebpageInfo::class;
  protected $webpageDataType = '';

  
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
  
  public function setCriterionId($criterionId)
  {
    $this->criterionId = $criterionId;
  }
  
  public function getCriterionId()
  {
    return $this->criterionId;
  }
  
  public function setDevice(GoogleAdsSearchads360V0CommonDeviceInfo $device)
  {
    $this->device = $device;
  }
  
  public function getDevice()
  {
    return $this->device;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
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
  
  public function setLanguage(GoogleAdsSearchads360V0CommonLanguageInfo $language)
  {
    $this->language = $language;
  }
  
  public function getLanguage()
  {
    return $this->language;
  }
  
  public function setLastModifiedTime($lastModifiedTime)
  {
    $this->lastModifiedTime = $lastModifiedTime;
  }
  
  public function getLastModifiedTime()
  {
    return $this->lastModifiedTime;
  }
  
  public function setLocation(GoogleAdsSearchads360V0CommonLocationInfo $location)
  {
    $this->location = $location;
  }
  
  public function getLocation()
  {
    return $this->location;
  }
  
  public function setLocationGroup(GoogleAdsSearchads360V0CommonLocationGroupInfo $locationGroup)
  {
    $this->locationGroup = $locationGroup;
  }
  
  public function getLocationGroup()
  {
    return $this->locationGroup;
  }
  
  public function setNegative($negative)
  {
    $this->negative = $negative;
  }
  
  public function getNegative()
  {
    return $this->negative;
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
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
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


class_alias(GoogleAdsSearchads360V0ResourcesCampaignCriterion::class, 'Google_Service_SA360_GoogleAdsSearchads360V0ResourcesCampaignCriterion');
