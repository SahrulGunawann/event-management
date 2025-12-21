<?php


namespace Google\Service\DisplayVideo;

class FirstAndThirdPartyAudience extends \Google\Model
{
  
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
  
  public $firstAndThirdPartyAudienceId;
  
  public $firstAndThirdPartyAudienceType;
  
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
  
  public function setFirstAndThirdPartyAudienceId($firstAndThirdPartyAudienceId)
  {
    $this->firstAndThirdPartyAudienceId = $firstAndThirdPartyAudienceId;
  }
  
  public function getFirstAndThirdPartyAudienceId()
  {
    return $this->firstAndThirdPartyAudienceId;
  }
  
  public function setFirstAndThirdPartyAudienceType($firstAndThirdPartyAudienceType)
  {
    $this->firstAndThirdPartyAudienceType = $firstAndThirdPartyAudienceType;
  }
  
  public function getFirstAndThirdPartyAudienceType()
  {
    return $this->firstAndThirdPartyAudienceType;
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


class_alias(FirstAndThirdPartyAudience::class, 'Google_Service_DisplayVideo_FirstAndThirdPartyAudience');
