<?php


namespace Google\Service\DisplayVideo;

class FirstPartyAndPartnerAudience extends \Google\Model
{
  
  public const AUDIENCE_SOURCE_AUDIENCE_SOURCE_UNSPECIFIED = 'AUDIENCE_SOURCE_UNSPECIFIED';
  
  public const AUDIENCE_SOURCE_DISPLAY_VIDEO_360 = 'DISPLAY_VIDEO_360';
  
  public const AUDIENCE_SOURCE_CAMPAIGN_MANAGER = 'CAMPAIGN_MANAGER';
  
  public const AUDIENCE_SOURCE_AD_MANAGER = 'AD_MANAGER';
  
  public const AUDIENCE_SOURCE_SEARCH_ADS_360 = 'SEARCH_ADS_360';
  
  public const AUDIENCE_SOURCE_YOUTUBE = 'YOUTUBE';
  
  public const AUDIENCE_SOURCE_ADS_DATA_HUB = 'ADS_DATA_HUB';
  
  public const AUDIENCE_TYPE_AUDIENCE_TYPE_UNSPECIFIED = 'AUDIENCE_TYPE_UNSPECIFIED';
  
  public const AUDIENCE_TYPE_CUSTOMER_MATCH_CONTACT_INFO = 'CUSTOMER_MATCH_CONTACT_INFO';
  
  public const AUDIENCE_TYPE_CUSTOMER_MATCH_DEVICE_ID = 'CUSTOMER_MATCH_DEVICE_ID';
  
  public const AUDIENCE_TYPE_CUSTOMER_MATCH_USER_ID = 'CUSTOMER_MATCH_USER_ID';
  
  public const AUDIENCE_TYPE_ACTIVITY_BASED = 'ACTIVITY_BASED';
  
  public const AUDIENCE_TYPE_FREQUENCY_CAP = 'FREQUENCY_CAP';
  
  public const AUDIENCE_TYPE_TAG_BASED = 'TAG_BASED';
  
  public const AUDIENCE_TYPE_YOUTUBE_USERS = 'YOUTUBE_USERS';
  
  public const AUDIENCE_TYPE_THIRD_PARTY = 'THIRD_PARTY';
  
  public const AUDIENCE_TYPE_COMMERCE = 'COMMERCE';
  
  public const AUDIENCE_TYPE_LINEAR = 'LINEAR';
  
  public const AUDIENCE_TYPE_AGENCY = 'AGENCY';
  
  public const FIRST_PARTY_AND_PARTNER_AUDIENCE_TYPE_FIRST_PARTY_AND_PARTNER_AUDIENCE_TYPE_UNSPECIFIED = 'FIRST_PARTY_AND_PARTNER_AUDIENCE_TYPE_UNSPECIFIED';
  
  public const FIRST_PARTY_AND_PARTNER_AUDIENCE_TYPE_TYPE_FIRST_PARTY = 'TYPE_FIRST_PARTY';
  
  public const FIRST_PARTY_AND_PARTNER_AUDIENCE_TYPE_TYPE_PARTNER = 'TYPE_PARTNER';
  
  public $activeDisplayAudienceSize;
  
  public $appId;
  
  public $audienceSource;
  
  public $audienceType;
  protected $contactInfoListType = ContactInfoList::class;
  protected $contactInfoListDataType = '';
  
  public $description;
  
  public $displayAudienceSize;
  
  public $displayDesktopAudienceSize;
  
  public $displayMobileAppAudienceSize;
  
  public $displayMobileWebAudienceSize;
  
  public $displayName;
  
  public $firstPartyAndPartnerAudienceId;
  
  public $firstPartyAndPartnerAudienceType;
  
  public $gmailAudienceSize;
  
  public $membershipDurationDays;
  protected $mobileDeviceIdListType = MobileDeviceIdList::class;
  protected $mobileDeviceIdListDataType = '';
  
  public $name;
  
  public $youtubeAudienceSize;

  
  public function setActiveDisplayAudienceSize($activeDisplayAudienceSize)
  {
    $this->activeDisplayAudienceSize = $activeDisplayAudienceSize;
  }
  
  public function getActiveDisplayAudienceSize()
  {
    return $this->activeDisplayAudienceSize;
  }
  
  public function setAppId($appId)
  {
    $this->appId = $appId;
  }
  
  public function getAppId()
  {
    return $this->appId;
  }
  
  public function setAudienceSource($audienceSource)
  {
    $this->audienceSource = $audienceSource;
  }
  
  public function getAudienceSource()
  {
    return $this->audienceSource;
  }
  
  public function setAudienceType($audienceType)
  {
    $this->audienceType = $audienceType;
  }
  
  public function getAudienceType()
  {
    return $this->audienceType;
  }
  
  public function setContactInfoList(ContactInfoList $contactInfoList)
  {
    $this->contactInfoList = $contactInfoList;
  }
  
  public function getContactInfoList()
  {
    return $this->contactInfoList;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setDisplayAudienceSize($displayAudienceSize)
  {
    $this->displayAudienceSize = $displayAudienceSize;
  }
  
  public function getDisplayAudienceSize()
  {
    return $this->displayAudienceSize;
  }
  
  public function setDisplayDesktopAudienceSize($displayDesktopAudienceSize)
  {
    $this->displayDesktopAudienceSize = $displayDesktopAudienceSize;
  }
  
  public function getDisplayDesktopAudienceSize()
  {
    return $this->displayDesktopAudienceSize;
  }
  
  public function setDisplayMobileAppAudienceSize($displayMobileAppAudienceSize)
  {
    $this->displayMobileAppAudienceSize = $displayMobileAppAudienceSize;
  }
  
  public function getDisplayMobileAppAudienceSize()
  {
    return $this->displayMobileAppAudienceSize;
  }
  
  public function setDisplayMobileWebAudienceSize($displayMobileWebAudienceSize)
  {
    $this->displayMobileWebAudienceSize = $displayMobileWebAudienceSize;
  }
  
  public function getDisplayMobileWebAudienceSize()
  {
    return $this->displayMobileWebAudienceSize;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setFirstPartyAndPartnerAudienceId($firstPartyAndPartnerAudienceId)
  {
    $this->firstPartyAndPartnerAudienceId = $firstPartyAndPartnerAudienceId;
  }
  
  public function getFirstPartyAndPartnerAudienceId()
  {
    return $this->firstPartyAndPartnerAudienceId;
  }
  
  public function setFirstPartyAndPartnerAudienceType($firstPartyAndPartnerAudienceType)
  {
    $this->firstPartyAndPartnerAudienceType = $firstPartyAndPartnerAudienceType;
  }
  
  public function getFirstPartyAndPartnerAudienceType()
  {
    return $this->firstPartyAndPartnerAudienceType;
  }
  
  public function setGmailAudienceSize($gmailAudienceSize)
  {
    $this->gmailAudienceSize = $gmailAudienceSize;
  }
  
  public function getGmailAudienceSize()
  {
    return $this->gmailAudienceSize;
  }
  
  public function setMembershipDurationDays($membershipDurationDays)
  {
    $this->membershipDurationDays = $membershipDurationDays;
  }
  
  public function getMembershipDurationDays()
  {
    return $this->membershipDurationDays;
  }
  
  public function setMobileDeviceIdList(MobileDeviceIdList $mobileDeviceIdList)
  {
    $this->mobileDeviceIdList = $mobileDeviceIdList;
  }
  
  public function getMobileDeviceIdList()
  {
    return $this->mobileDeviceIdList;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setYoutubeAudienceSize($youtubeAudienceSize)
  {
    $this->youtubeAudienceSize = $youtubeAudienceSize;
  }
  
  public function getYoutubeAudienceSize()
  {
    return $this->youtubeAudienceSize;
  }
}


class_alias(FirstPartyAndPartnerAudience::class, 'Google_Service_DisplayVideo_FirstPartyAndPartnerAudience');
