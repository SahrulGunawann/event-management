<?php


namespace Google\Service\DisplayVideo;

class MobileDeviceIdList extends \Google\Collection
{
  protected $collection_key = 'mobileDeviceIds';
  protected $consentType = Consent::class;
  protected $consentDataType = '';
  
  public $mobileDeviceIds;

  
  public function setConsent(Consent $consent)
  {
    $this->consent = $consent;
  }
  
  public function getConsent()
  {
    return $this->consent;
  }
  
  public function setMobileDeviceIds($mobileDeviceIds)
  {
    $this->mobileDeviceIds = $mobileDeviceIds;
  }
  
  public function getMobileDeviceIds()
  {
    return $this->mobileDeviceIds;
  }
}


class_alias(MobileDeviceIdList::class, 'Google_Service_DisplayVideo_MobileDeviceIdList');
